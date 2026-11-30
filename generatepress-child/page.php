<?php
/** Standard pages retain WordPress block content and comments. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="newspaper-page newspaper-container">
	<?php while ( have_posts() ) : the_post(); ?>
	<article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
		<header class="newspaper-archive-header"><h1><?php the_title(); ?></h1></header>
		<?php if ( has_post_thumbnail() ) : ?><figure class="newspaper-article-featured"><?php the_post_thumbnail( 'full' ); ?></figure><?php endif; ?>
		<div class="entry-content newspaper-prose"><?php the_content(); wp_link_pages( array( 'before' => '<nav class="page-links">', 'after' => '</nav>' ) ); ?></div>
		<?php if ( comments_open() || get_comments_number() ) { comments_template(); } ?>
	</article>
	<?php endwhile; ?>
</main>
<?php get_footer(); ?>
