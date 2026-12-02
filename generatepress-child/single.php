<?php
/** Newspaper article with a full-width title and feature photograph. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="newspaper-single newspaper-container">
	<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class( 'newspaper-article' ); ?>>
		<header class="newspaper-article-header">
			<?php gawoori_newspaper_meta( get_the_ID() ); ?>
			<h1><?php the_title(); ?></h1>
			<?php if ( has_excerpt() ) : ?><p class="newspaper-article-deck"><?php echo esc_html( get_the_excerpt() ); ?></p><?php endif; ?>
		</header>
		<?php if ( has_post_thumbnail() ) : ?><figure class="newspaper-article-featured"><?php the_post_thumbnail( 'full', array( 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?><?php if ( get_the_post_thumbnail_caption() ) : ?><figcaption><?php echo wp_kses_post( get_the_post_thumbnail_caption() ); ?></figcaption><?php endif; ?></figure><?php endif; ?>
		<div class="newspaper-content-grid newspaper-article-grid">
			<div class="newspaper-article-body">
				<div class="newspaper-byline"><?php echo get_avatar( get_the_author_meta( 'ID' ), 40 ); ?><a href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php the_author(); ?></a><?php if ( function_exists( 'pvc_get_post_views' ) ) : ?><span><?php echo esc_html( number_format_i18n( pvc_get_post_views( get_the_ID() ) ) ); ?> views</span><?php endif; ?></div>
				<details class="newspaper-toc" hidden open>
					<summary><?php esc_html_e( '목차', 'gawoori' ); ?></summary>
					<nav aria-label="<?php esc_attr_e( '글 목차', 'gawoori' ); ?>"><ol></ol></nav>
				</details>
				<div class="entry-content newspaper-prose"><?php the_content(); ?></div>
				<?php wp_link_pages( array( 'before' => '<nav class="page-links">', 'after' => '</nav>' ) ); ?>
				<?php the_tags( '<div class="newspaper-article-tags">', ' ', '</div>' ); ?>
				<?php the_post_navigation( array( 'prev_text' => '<span>← ' . esc_html__( '이전 글', 'gawoori' ) . '</span> %title', 'next_text' => '<span>' . esc_html__( '다음 글', 'gawoori' ) . ' →</span> %title' ) ); ?>
				<?php gawoori_related_posts( get_the_ID() ); ?>
				<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
			</div>
			<?php gawoori_newspaper_sidebar(); ?>
		</div>
	</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
