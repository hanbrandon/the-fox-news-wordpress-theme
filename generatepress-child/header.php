<?php
/** Shared newspaper masthead. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?><!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class( 'gawoori-newspaper' ); ?>>
<?php wp_body_open(); ?>
<a class="skip-link screen-reader-text" href="#primary"><?php esc_html_e( '본문으로 건너뛰기', 'gawoori' ); ?></a>
<header class="newspaper-header">
	<div class="newspaper-topbar newspaper-container">
		<div class="newspaper-tools"><button class="newspaper-icon newspaper-menu-toggle" aria-controls="newspaper-drawer" aria-expanded="false" aria-label="<?php esc_attr_e( '메뉴 열기', 'gawoori' ); ?>"><svg viewBox="0 0 24 24" width="22" height="22" aria-hidden="true"><path d="M3 6h18M3 12h18M3 18h18"/></svg></button><button class="newspaper-icon newspaper-mode-toggle" aria-label="<?php esc_attr_e( '어두운 화면 전환', 'gawoori' ); ?>" aria-pressed="false"><svg viewBox="0 0 24 24" width="18" height="18" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 1v3m0 16v3M1 12h3m16 0h3M4 4l2 2m12 12 2 2M4 20l2-2M18 6l2-2"/></svg></button></div>
		<time class="newspaper-today" datetime="<?php echo esc_attr( wp_date( 'Y-m-d' ) ); ?>">Today: <?php echo esc_html( wp_date( 'F j, Y' ) ); ?></time>
	</div>
	<div class="newspaper-masthead newspaper-container">
		<details class="newspaper-search"><summary aria-label="<?php esc_attr_e( '검색', 'gawoori' ); ?>"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="10" cy="10" r="7"/><path d="m15 15 6 6"/></svg></summary><?php get_search_form(); ?></details>
		<div class="newspaper-brand"><a class="newspaper-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home"><?php bloginfo( 'name' ); ?></a><?php if ( get_bloginfo( 'description' ) ) : ?><p class="newspaper-tagline"><?php bloginfo( 'description' ); ?></p><?php endif; ?></div>
		<a class="newspaper-rss" href="<?php echo esc_url( get_feed_link() ); ?>" aria-label="RSS"><svg viewBox="0 0 24 24" width="20" height="20" aria-hidden="true"><circle cx="5" cy="19" r="1"/><path d="M4 11a9 9 0 0 1 9 9M4 4a16 16 0 0 1 16 16"/></svg></a>
	</div>
	<nav id="newspaper-navigation" class="newspaper-navigation newspaper-container" aria-label="<?php esc_attr_e( '주 메뉴', 'gawoori' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_id' => 'newspaper-primary-menu', 'menu_class' => 'newspaper-menu', 'fallback_cb' => 'gawoori_newspaper_menu' ) ); ?></nav>
</header>
<dialog id="newspaper-drawer" class="newspaper-drawer" aria-label="<?php esc_attr_e( '전체 메뉴', 'gawoori' ); ?>"><button class="newspaper-drawer-close newspaper-icon" aria-label="<?php esc_attr_e( '메뉴 닫기', 'gawoori' ); ?>">×</button><a class="newspaper-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a><nav aria-label="<?php esc_attr_e( '전체 메뉴', 'gawoori' ); ?>"><?php wp_nav_menu( array( 'theme_location' => 'primary', 'container' => false, 'menu_id' => 'newspaper-drawer-menu', 'menu_class' => 'newspaper-menu', 'fallback_cb' => 'gawoori_newspaper_menu' ) ); ?></nav><?php get_search_form(); ?><a class="newspaper-feed-link" href="<?php echo esc_url( get_feed_link() ); ?>">RSS ↗</a></dialog>
<?php gawoori_render_ad_slot( 'gawoori-ad-header', 'gawoori-ad--header newspaper-container', '728 × 90' ); ?>
