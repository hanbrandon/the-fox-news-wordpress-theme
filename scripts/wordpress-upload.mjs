import { readFile, writeFile } from 'node:fs/promises';
import { existsSync } from 'node:fs';
import { loadEnvFile } from 'node:process';
import { resolve } from 'node:path';

async function main() {
  if (existsSync('.env')) loadEnvFile('.env');
  const { WP_BASE_URL, WP_USERNAME, WP_APPLICATION_PASSWORD } = process.env;
  if (!WP_BASE_URL || !WP_USERNAME || !WP_APPLICATION_PASSWORD) {
    throw new Error('.env에 WP_BASE_URL, WP_USERNAME, WP_APPLICATION_PASSWORD를 입력하세요.');
  }
  const site = new URL(WP_BASE_URL);
  if (site.protocol !== 'https:' || site.username || site.password || site.search || site.hash) {
    throw new Error('WP_BASE_URL에는 인증정보 없는 HTTPS 사이트 주소를 입력하세요.');
  }
  const root = `${site.href.replace(/\/$/, '')}/wp-json/wp/v2/`;
  const authorization = `Basic ${Buffer.from(`${WP_USERNAME}:${WP_APPLICATION_PASSWORD}`).toString('base64')}`;
  async function request(path, options = {}) {
    const response = await fetch(root + path, {
      ...options,
      headers: { Authorization: authorization, ...options.headers },
      redirect: 'error',
      signal: AbortSignal.timeout(30000),
    });
    const data = await response.json();
    if (!response.ok) throw new Error(`WordPress HTTP ${response.status}: ${data.code || 'request_failed'}`);
    return data;
  }
  const json = (value) => ({ method: 'POST', headers: { 'Content-Type': 'application/json' }, body: JSON.stringify(value) });
  const user = await request('users/me?context=edit&_fields=id,name');
  if (process.argv[2] === '--check') {
    const [categories, tags, schema] = await Promise.all([
      request('categories?per_page=100&_fields=id,name,slug'),
      request('tags?per_page=100&_fields=id,name,slug'),
      request('posts', { method: 'OPTIONS' }),
    ]);
    console.log(JSON.stringify({ user, categories, tags, writableMeta: Object.keys(schema.schema?.properties?.meta?.properties || {}) }, null, 2));
    return;
  }
  const [metadataPath, contentPath, imagePath] = process.argv.slice(2);
  if (!metadataPath || !contentPath || !imagePath) {
    throw new Error('사용법: node scripts/wordpress-upload.mjs metadata.json content.html image.png 또는 --check');
  }
  const metadata = JSON.parse(await readFile(metadataPath, 'utf8'));
  const content = await readFile(contentPath, 'utf8');
  if (!metadata.title || !/^[a-z0-9]+(?:-[a-z0-9]+)*$/.test(metadata.slug || '') || !content.trim()) {
    throw new Error('글 제목, 영문 slug, 본문을 확인하세요.');
  }
  if (!/^[a-z0-9-]+\.png$/.test(metadata.image_filename || '')) throw new Error('영문 PNG 이미지 파일명이 필요합니다.');
  const receiptPath = resolve(`${metadataPath}.uploaded.json`);
  const receipt = existsSync(receiptPath) ? JSON.parse(await readFile(receiptPath, 'utf8')) : { site: site.href, slug: metadata.slug };
  if (receipt.site !== site.href || receipt.slug !== metadata.slug) throw new Error('기존 업로드 기록의 사이트 또는 slug가 다릅니다.');
  const saveReceipt = () => writeFile(receiptPath, JSON.stringify(receipt, null, 2) + '\n');
  if (!receipt.postId) {
    const existing = await request(`posts?slug=${encodeURIComponent(metadata.slug)}&status=draft,publish,pending,private,future&context=edit&_fields=id,status`);
    if (existing.length) throw new Error(`같은 slug의 글이 이미 있습니다(ID ${existing[0].id}). 중복 업로드를 중단합니다.`);
    if (!receipt.mediaId) {
      const image = await readFile(imagePath);
      if (!image.subarray(0, 8).equals(Buffer.from([137, 80, 78, 71, 13, 10, 26, 10]))) throw new Error('PNG 이미지가 아닙니다.');
      const media = await request('media', {
        method: 'POST',
        headers: { 'Content-Type': 'image/png', 'Content-Disposition': `attachment; filename="${metadata.image_filename}"` },
        body: image,
      });
      if (!Number.isInteger(media.id) || !media.source_url) throw new Error('이미지 업로드 응답을 확인할 수 없습니다.');
      receipt.mediaId = media.id;
      receipt.imageUrl = media.source_url;
      await saveReceipt();
    }
    await request(`media/${receipt.mediaId}`, json({
      title: metadata.image_title,
      alt_text: metadata.image_alt,
      description: metadata.image_description,
    }));
    const post = await request('posts', json({
      title: metadata.title,
      slug: metadata.slug,
      content,
      excerpt: metadata.excerpt,
      status: 'draft',
      author: user.id,
      featured_media: receipt.mediaId,
      ...(metadata.categories ? { categories: metadata.categories } : {}),
      ...(metadata.tags ? { tags: metadata.tags } : {}),
      ...(metadata.wp_meta ? { meta: metadata.wp_meta } : {}),
    }));
    if (!Number.isInteger(post.id)) throw new Error('글 생성 응답을 확인할 수 없습니다.');
    receipt.postId = post.id;
    await saveReceipt();
  }
  const post = await request(`posts/${receipt.postId}?context=edit&_fields=id,status,title,content,featured_media,link,meta`);
  let media = await request(`media/${receipt.mediaId}?context=edit&_fields=id,source_url,alt_text,media_details`);
  if (media.alt_text !== metadata.image_alt) {
    media = await request(`media/${receipt.mediaId}`, json({ alt_text: metadata.image_alt }));
  }
  if (post.status !== 'draft' || post.title.raw !== metadata.title || post.content.raw.trim() !== content.trim() || post.featured_media !== media.id || media.alt_text !== metadata.image_alt) {
    throw new Error(`초안 검증 실패. 기록된 글 ID ${receipt.postId}를 확인하세요. 자동 재생성하지 않습니다.`);
  }
  for (const [key, value] of Object.entries(metadata.wp_meta || {})) {
    if (post.meta?.[key] !== value) throw new Error(`SEO 메타데이터 검증 실패: ${key}`);
  }
  receipt.status = post.status;
  receipt.editUrl = `${site.href.replace(/\/$/, '')}/wp-admin/post.php?post=${post.id}&action=edit`;
  receipt.previewUrl = `${site.href.replace(/\/$/, '')}/?p=${post.id}&preview=true`;
  receipt.verifiedAt = new Date().toISOString();
  await saveReceipt();
  console.log(JSON.stringify({ ...receipt, imageWidth: media.media_details?.width, imageHeight: media.media_details?.height, seoMetadata: metadata.wp_meta ? '저장 및 검증 완료' : '별도 파일에 준비됨. 플러그인 연동 확인 후 저장 필요.' }, null, 2));
}

main().catch((error) => {
  console.error(error.message);
  process.exitCode = 1;
});
