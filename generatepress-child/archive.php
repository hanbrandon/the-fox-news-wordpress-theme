<?php
/** Category, tag, author, date, search and blog listing. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="newspaper-archive newspaper-container">
	<header class="newspaper-archive-header">
		<span class="newspaper-badge"><?php echo esc_html( is_search() ? __( 'Search results', 'gawoori' ) : ( is_home() ? __( 'Latest posts', 'gawoori' ) : __( 'Browse archive', 'gawoori' ) ) ); ?></span>
		<h1><?php if ( is_search() ) { echo esc_html( get_search_query() ); } elseif ( is_home() ) { esc_html_e( 'Latest posts', 'gawoori' ); } elseif ( is_category() || is_tag() ) { single_term_title(); } else { echo wp_kses_post( get_the_archive_title() ); } ?></h1>
		<?php if ( get_the_archive_description() ) : ?><div class="newspaper-archive-description"><?php echo wp_kses_post( get_the_archive_description() ); ?></div><?php endif; ?>
	</header>
	<?php if ( have_posts() ) : ?>
		<div class="newspaper-four-columns newspaper-archive-posts"><?php while ( have_posts() ) : the_post(); gawoori_newspaper_card( get_post() ); endwhile; ?></div>
		<?php the_posts_pagination( array( 'prev_text' => '←', 'next_text' => '→', 'mid_size' => 2 ) ); ?>
	<?php else : ?><div class="newspaper-empty"><p><?php esc_html_e( '찾으시는 글이 없습니다. 다른 검색어로 찾아보세요.', 'gawoori' ); ?></p><?php get_search_form(); ?></div><?php endif; ?>
</main>
<?php get_footer(); ?>
