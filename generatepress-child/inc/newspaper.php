<?php
/** Newspaper presentation shared by the theme templates. */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'after_setup_theme', function () {
	register_nav_menus( array( 'gawoori-footer' => __( '푸터 메뉴', 'gawoori' ) ) );
} );

add_action( 'widgets_init', function () {
	foreach ( array( 'gawoori-footer-about' => '푸터 — 소개', 'gawoori-footer-connect' => '푸터 — 구독 / 소셜' ) as $id => $name ) {
		register_sidebar( array( 'id' => $id, 'name' => $name, 'before_widget' => '<section class="newspaper-widget">', 'after_widget' => '</section>', 'before_title' => '<h2 class="newspaper-widget-title">', 'after_title' => '</h2>' ) );
	}
} );

function gawoori_newspaper_menu() {
	echo '<ul class="newspaper-menu">';
	foreach ( gawoori_editorial_categories( 8 ) as $term ) {
		echo '<li><a href="' . esc_url( get_category_link( $term ) ) . '">' . esc_html( $term->name ) . '</a></li>';
	}
	echo '</ul>';
}

function gawoori_newspaper_meta( $post_id, $author = false ) {
	echo '<div class="newspaper-meta">';
	if ( $author ) {
		echo '<span>' . esc_html( get_the_author_meta( 'display_name', get_post_field( 'post_author', $post_id ) ) ) . '</span><span aria-hidden="true"> · </span>';
	}
	echo '<time datetime="' . esc_attr( get_the_date( DATE_W3C, $post_id ) ) . '">' . esc_html( get_the_date( 'F j, Y', $post_id ) ) . '</time>';
	$terms = get_the_category( $post_id );
	if ( ! $author && $terms ) {
		echo '<span aria-hidden="true"> · </span><a href="' . esc_url( get_category_link( $terms[0] ) ) . '">' . esc_html( $terms[0]->name ) . '</a>';
	}
	echo '</div>';
}

function gawoori_newspaper_excerpt( $post_id, $words = 28 ) {
	return wp_trim_words( wp_strip_all_tags( strip_shortcodes( get_the_excerpt( $post_id ) ) ), $words );
}

function gawoori_newspaper_card( $item, $variant = 'grid' ) {
	$post_id = $item->ID;
	?>
	<article class="newspaper-card newspaper-card--<?php echo esc_attr( $variant ); ?>">
		<a class="newspaper-card-image" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>" tabindex="-1" aria-hidden="true"><?php gawoori_post_thumbnail( $post_id, in_array( $variant, array( 'lead', 'spotlight', 'cover' ), true ) ? 'large' : 'medium_large' ); ?><?php if ( 'grid' === $variant && function_exists( 'pvc_get_post_views' ) ) : ?><span class="newspaper-image-views"><?php echo esc_html( number_format_i18n( pvc_get_post_views( $post_id ) ) ); ?> views</span><?php endif; ?></a>
		<div class="newspaper-card-copy">
			<?php if ( in_array( $variant, array( 'lead', 'spotlight' ), true ) ) : $terms = get_the_category( $post_id ); ?>
				<?php if ( $terms ) : ?><a class="newspaper-kicker" href="<?php echo esc_url( get_category_link( $terms[0] ) ); ?>"><?php echo esc_html( $terms[0]->name ); ?></a><?php endif; ?>
			<?php endif; ?>
			<h2><a href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php echo esc_html( get_the_title( $post_id ) ); ?></a></h2>
			<?php if ( in_array( $variant, array( 'list', 'cover' ), true ) ) { gawoori_newspaper_meta( $post_id ); } ?>
			<p class="newspaper-excerpt"><?php echo esc_html( gawoori_newspaper_excerpt( $post_id, 'brief' === $variant ? 15 : 32 ) ); ?></p>
			<?php if ( in_array( $variant, array( 'grid', 'lead', 'spotlight' ), true ) ) { gawoori_newspaper_meta( $post_id, 'lead' === $variant ); } ?>
			<?php if ( in_array( $variant, array( 'list', 'spotlight', 'cover' ), true ) ) : ?><a class="newspaper-readmore" href="<?php echo esc_url( get_permalink( $post_id ) ); ?>"><?php esc_html_e( 'Read more', 'gawoori' ); ?><span class="screen-reader-text">: <?php echo esc_html( get_the_title( $post_id ) ); ?></span></a><?php endif; ?>
		</div>
	</article>
	<?php
}

function gawoori_newspaper_sidebar( $exclude_ids = array() ) {
	$popular = function_exists( 'pvc_get_most_viewed_posts' ) ? pvc_get_most_viewed_posts( array( 'posts_per_page' => 3, 'period' => 'total' ) ) : get_posts( array( 'numberposts' => 3, 'orderby' => 'comment_count' ) );
	if ( $exclude_ids ) {
		$popular = array_values( array_filter( $popular, function ( $item ) use ( $exclude_ids ) { return ! in_array( (int) $item->ID, $exclude_ids, true ); } ) );
		if ( count( $popular ) < 3 ) {
			$popular = array_merge( $popular, get_posts( array( 'numberposts' => 3 - count( $popular ), 'orderby' => 'comment_count', 'post_status' => 'publish', 'post__not_in' => array_merge( $exclude_ids, wp_list_pluck( $popular, 'ID' ) ) ) ) );
		}
	}
	?>
	<aside class="newspaper-sidebar" aria-label="<?php esc_attr_e( '인기글과 카테고리', 'gawoori' ); ?>">
		<section><h2 class="newspaper-widget-title"><?php esc_html_e( 'Most popular', 'gawoori' ); ?></h2>
			<?php foreach ( $popular as $rank => $item ) : ?><div class="newspaper-ranked"><span class="newspaper-rank"><?php echo esc_html( $rank + 1 ); ?></span><?php gawoori_newspaper_card( $item, 'side' ); ?></div><?php endforeach; ?>
		</section>
		<section><h2 class="newspaper-widget-title"><?php esc_html_e( 'Categories', 'gawoori' ); ?></h2><ul class="newspaper-category-list"><?php wp_list_categories( array( 'title_li' => '', 'show_count' => true, 'hide_empty' => true ) ); ?></ul></section>
		<?php gawoori_render_ad_slot( 'gawoori-ad-sidebar', 'gawoori-ad--box', '300 × 250' ); ?>
		<?php if ( is_active_sidebar( 'sidebar-1' ) ) { dynamic_sidebar( 'sidebar-1' ); } ?>
	</aside>
	<?php
}

function gawoori_related_posts( $post_id ) {
	$categories = wp_get_post_categories( $post_id );
	if ( ! $categories ) { return; }
	$related = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 3, 'category__in' => $categories, 'post__not_in' => array( $post_id ), 'ignore_sticky_posts' => true ) );
	if ( ! $related ) { return; }
	?>
	<section class="newspaper-related" aria-labelledby="newspaper-related-title">
		<h2 id="newspaper-related-title"><?php esc_html_e( '함께 읽으면 좋은 글', 'gawoori' ); ?></h2>
		<div class="newspaper-related-grid"><?php foreach ( $related as $item ) { gawoori_newspaper_card( $item ); } ?></div>
	</section>
	<?php
}
