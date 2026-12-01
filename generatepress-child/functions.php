<?php
/**
 * Gawoori child theme setup.
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

add_action( 'wp_enqueue_scripts', 'gawoori_enqueue_child_styles', 20 );
/**
 * Load the parent and child stylesheets.
 */
function gawoori_enqueue_child_styles() {
	wp_enqueue_style( 'gawoori-newspaper-fonts', 'https://fonts.googleapis.com/css2?family=Oswald:wght@400;500;600;700&family=Merriweather:wght@300;400;700&family=Noto+Sans+KR:wght@400;500;700;900&family=Noto+Serif+KR:wght@400;700&display=swap', array(), null );
	wp_enqueue_style(
		'generatepress-parent',
		get_template_directory_uri() . '/style.css',
		array(),
		wp_get_theme( 'generatepress' )->get( 'Version' )
	);

	wp_enqueue_style(
		'gawoori-child',
		get_stylesheet_uri(),
		array( 'generatepress-parent', 'gawoori-newspaper-fonts' ),
		filemtime( get_stylesheet_directory() . '/style.css' )
	);
	wp_enqueue_script( 'gawoori-newspaper', get_stylesheet_directory_uri() . '/assets/newspaper.js', array(), filemtime( get_stylesheet_directory() . '/assets/newspaper.js' ), true );
}

add_action( 'widgets_init', 'gawoori_register_ad_areas' );
/**
 * Register optional ad placements. Empty placements render no markup.
 */
function gawoori_register_ad_areas() {
	$areas = array(
		'gawoori-ad-header'  => __( '광고 — 헤더 아래', 'gawoori' ),
		'gawoori-ad-content' => __( '광고 — 본문 중간', 'gawoori' ),
		'gawoori-ad-article' => __( '광고 — 글 본문 전용', 'gawoori' ),
		'gawoori-ad-sidebar' => __( '광고 — 글 사이드바', 'gawoori' ),
	);

	foreach ( $areas as $id => $name ) {
		register_sidebar(
			array(
				'id'            => $id,
				'name'          => $name,
				'before_widget' => '<div class="widget %2$s">',
				'after_widget'  => '</div>',
				'before_title'  => '<h2 class="widget-title">',
				'after_title'   => '</h2>',
			)
		);
	}
}

/**
 * Render the magazine masthead above the primary navigation.
 */
function gawoori_render_header_ad() {
	echo '<header class="gawoori-masthead"><div class="gawoori-masthead__inner">';
	echo '<div class="gawoori-masthead__brand">';
	if ( has_custom_logo() ) {
		the_custom_logo();
	} else {
		echo '<a href="' . esc_url( home_url( '/' ) ) . '" rel="home">' . esc_html( get_bloginfo( 'name' ) ) . '</a>';
	}
	echo '</div>';

	if ( is_active_sidebar( 'gawoori-ad-header' ) || current_user_can( 'manage_options' ) ) {
		echo '<aside class="gawoori-ad gawoori-ad--header" aria-label="' . esc_attr__( '광고', 'gawoori' ) . '">';
		if ( is_active_sidebar( 'gawoori-ad-header' ) ) {
			dynamic_sidebar( 'gawoori-ad-header' );
		} else {
			echo '<span class="gawoori-ad-placeholder">ADVERTISEMENT <small>728 × 90</small></span>';
		}
		echo '</aside>';
	}

	echo '</div></header>';
}

add_filter( 'the_content', 'gawoori_insert_content_ad', 20 );
/**
 * Place an optional ad after the fourth paragraph on single posts.
 * The filter leaves feeds, previews, and non-post content unchanged.
 *
 * @param string $content Post content.
 * @return string
 */
function gawoori_insert_content_ad( $content ) {
	if ( ! is_singular( 'post' ) || is_feed() || is_preview() || ! in_the_loop() || ! is_main_query() || ! is_active_sidebar( 'gawoori-ad-article' ) ) {
		return $content;
	}

	ob_start();
	echo '<aside class="gawoori-ad gawoori-ad--content gawoori-ad--article" aria-label="' . esc_attr__( '광고', 'gawoori' ) . '">';
	echo '<span class="gawoori-ad-label">' . esc_html__( '광고', 'gawoori' ) . '</span>';
	dynamic_sidebar( 'gawoori-ad-article' );
	echo '</aside>';
	$ad = ob_get_clean();

	$paragraphs = explode( '</p>', $content );
	if ( count( $paragraphs ) < 5 ) {
		return $content . $ad;
	}

	return implode( '</p>', array_slice( $paragraphs, 0, 4 ) ) . '</p>' . $ad . implode( '</p>', array_slice( $paragraphs, 4 ) );
}

add_action( 'generate_after_right_sidebar_content', 'gawoori_render_sidebar_ad', 20 );
/**
 * Render an optional ad at the end of GeneratePress's right sidebar.
 */
function gawoori_render_sidebar_ad() {
	if ( ! is_singular( 'post' ) || ! is_active_sidebar( 'gawoori-ad-sidebar' ) ) {
		return;
	}

	echo '<aside class="gawoori-ad gawoori-ad--sidebar" aria-label="' . esc_attr__( '광고', 'gawoori' ) . '">';
	dynamic_sidebar( 'gawoori-ad-sidebar' );
	echo '</aside>';
}

/**
 * Output a post thumbnail or a lightweight category fallback.
 *
 * @param int    $post_id Post ID.
 * @param string $size    Registered image size.
 */
function gawoori_post_thumbnail( $post_id, $size = 'medium' ) {
	if ( has_post_thumbnail( $post_id ) ) {
		echo get_the_post_thumbnail( $post_id, $size, array( 'loading' => 'lazy' ) ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
		return;
	}

	$categories = get_the_category( $post_id );
	$label      = ! empty( $categories ) ? $categories[0]->name : get_bloginfo( 'name' );
	echo '<span class="gawoori-thumb-fallback" aria-hidden="true">' . esc_html( $label ) . '</span>';
}

/**
 * Return editorial categories in a stable, useful order.
 *
 * @param int $limit Maximum categories.
 * @return WP_Term[]
 */
function gawoori_editorial_categories( $limit = 5 ) {
	$preferred = array( 'stock', 'crypto', 'wordpress', 'coding', 'javascript', 'technology', 'shopify', 'health-2' );
	$items     = array();

	foreach ( $preferred as $slug ) {
		$term = get_category_by_slug( $slug );
		if ( $term && $term->count > 0 ) {
			$items[] = $term;
		}
		if ( count( $items ) >= $limit ) {
			break;
		}
	}

	return $items;
}

/**
 * Render an ad widget or an administrator-only placement preview.
 *
 * @param string $sidebar_id Widget area ID.
 * @param string $class_name Additional modifier class.
 * @param string $size_label Placement size label.
 */
function gawoori_render_ad_slot( $sidebar_id, $class_name, $size_label ) {
	if ( ! is_active_sidebar( $sidebar_id ) && ! current_user_can( 'manage_options' ) ) {
		return;
	}

	echo '<aside class="gawoori-ad ' . esc_attr( $class_name ) . '" aria-label="' . esc_attr__( '광고', 'gawoori' ) . '">';
	if ( is_active_sidebar( $sidebar_id ) ) {
		dynamic_sidebar( $sidebar_id );
	} else {
		echo '<span class="gawoori-ad-placeholder">ADVERTISEMENT <small>' . esc_html( $size_label ) . '</small></span>';
	}
	echo '</aside>';
}

require_once get_stylesheet_directory() . '/inc/newspaper.php';
