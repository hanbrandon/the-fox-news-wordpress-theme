<?php
/** Newspaper front page, populated from the site's own posts. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
$headlines = get_posts( array( 'numberposts' => 7, 'post_status' => 'publish', 'ignore_sticky_posts' => true ) );
$categories = gawoori_editorial_categories( 4 );
$shown_ids = wp_list_pluck( $headlines, 'ID' );
?>
<main id="primary" class="newspaper-home">
	<?php if ( $headlines ) : ?>
	<section class="newspaper-lead-grid newspaper-container" aria-label="<?php esc_attr_e( '주요 기사', 'gawoori' ); ?>">
		<div class="newspaper-lead"><?php gawoori_newspaper_card( $headlines[0], 'lead' ); ?></div>
		<aside class="newspaper-briefs" aria-label="<?php esc_attr_e( '최신 기사', 'gawoori' ); ?>"><?php foreach ( array_slice( $headlines, 1, 4 ) as $item ) { gawoori_newspaper_card( $item, 'brief' ); } ?></aside>
		<aside class="newspaper-lead-side" aria-label="<?php esc_attr_e( '더 많은 기사', 'gawoori' ); ?>"><?php foreach ( array_slice( $headlines, 5, 2 ) as $item ) { gawoori_newspaper_card( $item, 'side' ); } ?></aside>
	</section>
	<?php else : ?><p class="newspaper-container newspaper-empty"><?php esc_html_e( '아직 게시된 글이 없습니다.', 'gawoori' ); ?></p><?php endif; ?>
	<?php foreach ( $categories as $section_index => $category ) : ?>
		<?php
		$section_posts = get_posts( array( 'numberposts' => 2 === $section_index ? 1 : 4, 'category' => $category->term_id, 'post_status' => 'publish', 'post__not_in' => $shown_ids ) );
		$shown_ids = array_merge( $shown_ids, wp_list_pluck( $section_posts, 'ID' ) );
		if ( ! $section_posts ) { continue; }
		?>
		<section class="newspaper-category-section">
			<div class="newspaper-container">
				<header class="newspaper-section-heading"><h2><a href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php echo esc_html( $category->name ); ?></a></h2><a class="newspaper-view-all" href="<?php echo esc_url( get_category_link( $category ) ); ?>"><?php esc_html_e( 'View all »', 'gawoori' ); ?></a></header>
				<?php if ( 3 === $section_index ) : ?>
					<div class="newspaper-carousel" role="region" aria-roledescription="<?php esc_attr_e( '슬라이드', 'gawoori' ); ?>" aria-label="<?php echo esc_attr( $category->name ); ?>">
						<div class="newspaper-carousel-track"><?php foreach ( $section_posts as $item ) { gawoori_newspaper_card( $item, 'cover' ); } ?></div>
						<?php if ( count( $section_posts ) > 1 ) : ?><button class="newspaper-carousel-prev" aria-label="<?php esc_attr_e( '이전 기사', 'gawoori' ); ?>">‹</button><button class="newspaper-carousel-next" aria-label="<?php esc_attr_e( '다음 기사', 'gawoori' ); ?>">›</button><?php endif; ?>
					</div>
				<?php else : ?>
					<div class="<?php echo 2 === $section_index ? 'newspaper-spotlight' : 'newspaper-four-columns'; ?>"><?php foreach ( $section_posts as $item ) { gawoori_newspaper_card( $item, 2 === $section_index ? 'spotlight' : 'grid' ); } ?></div>
				<?php endif; ?>
			</div>
		</section>
	<?php endforeach; ?>
	<?php gawoori_render_ad_slot( 'gawoori-ad-content', 'gawoori-ad--feed newspaper-container', '728 × 90' ); ?>
	<section class="newspaper-latest newspaper-container">
		<header class="newspaper-section-heading"><h2><?php esc_html_e( 'Latest posts', 'gawoori' ); ?></h2></header>
		<div class="newspaper-content-grid"><div class="newspaper-latest-list">
			<?php $latest = new WP_Query( array( 'post_type' => 'post', 'post_status' => 'publish', 'posts_per_page' => 6, 'ignore_sticky_posts' => true, 'post__not_in' => $shown_ids, 'paged' => max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) ) ) ); ?>
			<?php while ( $latest->have_posts() ) : $latest->the_post(); $shown_ids[] = get_the_ID(); gawoori_newspaper_card( get_post(), 'list' ); endwhile; ?>
			<nav class="newspaper-pagination" aria-label="<?php esc_attr_e( '글 목록 페이지', 'gawoori' ); ?>"><?php echo wp_kses_post( paginate_links( array( 'total' => $latest->max_num_pages, 'current' => max( 1, get_query_var( 'paged' ), get_query_var( 'page' ) ), 'prev_text' => '←', 'next_text' => '→' ) ) ); ?></nav>
			<?php wp_reset_postdata(); ?>
		</div><?php gawoori_newspaper_sidebar( $shown_ids ); ?></div>
	</section>
</main>
<?php get_footer(); ?>
