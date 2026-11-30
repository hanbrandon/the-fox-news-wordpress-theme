<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
get_header();
?>
<main id="primary" class="newspaper-container newspaper-not-found"><span class="newspaper-badge">404</span><h1><?php esc_html_e( '페이지를 찾을 수 없습니다.', 'gawoori' ); ?></h1><p><?php esc_html_e( '검색하거나 홈에서 최신 글을 확인하세요.', 'gawoori' ); ?></p><?php get_search_form(); ?><a class="newspaper-button" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( '홈으로', 'gawoori' ); ?> →</a></main>
<?php get_footer(); ?>
