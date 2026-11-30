<?php
/** Shared newspaper footer. */
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<footer class="newspaper-footer">
	<div class="newspaper-footer-grid newspaper-container">
		<section class="newspaper-footer-about"><h2 class="newspaper-widget-title"><?php esc_html_e( 'About us', 'gawoori' ); ?></h2>
			<?php if ( is_active_sidebar( 'gawoori-footer-about' ) ) : dynamic_sidebar( 'gawoori-footer-about' ); else : ?>
				<a class="newspaper-footer-about-brand" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a><p><?php esc_html_e( '가우리닷넷은 웹/그래픽 디자인, 클라우드 기술 등 다양한 IT 분야의 경험을 기반으로 시작된 블로그이며, 현재는 미국 주식 시장과 개인 투자에 관한 정보와 생각을 공유하는 공간으로 운영되고 있습니다. 개인적인 관심사를 중심으로 한 콘텐츠만 게시하고 있습니다.', 'gawoori' ); ?></p>
			<?php endif; ?>
		</section>
		<section><h2 class="newspaper-widget-title"><?php esc_html_e( 'Recent posts', 'gawoori' ); ?></h2><ol class="newspaper-footer-recent"><?php foreach ( get_posts( array( 'numberposts' => 5, 'post_status' => 'publish' ) ) as $item ) : ?><li><a href="<?php echo esc_url( get_permalink( $item ) ); ?>"><?php echo esc_html( get_the_title( $item ) ); ?></a></li><?php endforeach; ?></ol></section>
		<section><h2 class="newspaper-widget-title"><?php esc_html_e( 'Tags', 'gawoori' ); ?></h2><div class="newspaper-tagcloud"><?php wp_tag_cloud( array( 'smallest' => 12, 'largest' => 26, 'unit' => 'px', 'number' => 18 ) ); ?></div><h2 class="newspaper-widget-title newspaper-follow-title"><?php esc_html_e( 'Follow', 'gawoori' ); ?></h2><a class="newspaper-feed-link" href="<?php echo esc_url( get_feed_link() ); ?>">RSS ↗</a></section>
		<section><h2 class="newspaper-widget-title"><?php esc_html_e( 'Authors', 'gawoori' ); ?></h2><div class="newspaper-authors"><?php foreach ( get_users( array( 'has_published_posts' => array( 'post' ), 'number' => 6 ) ) as $author ) : ?><a href="<?php echo esc_url( get_author_posts_url( $author->ID ) ); ?>" aria-label="<?php echo esc_attr( $author->display_name ); ?>"><?php echo get_avatar( $author->ID, 64 ); ?></a><?php endforeach; ?></div>
			<?php if ( is_active_sidebar( 'gawoori-footer-connect' ) ) : dynamic_sidebar( 'gawoori-footer-connect' ); else : ?><h2 class="newspaper-widget-title newspaper-follow-title"><?php esc_html_e( 'Explore', 'gawoori' ); ?></h2><?php gawoori_newspaper_menu(); ?><?php endif; ?>
		</section>
	</div>
	<div class="newspaper-footer-bottom newspaper-container"><a class="newspaper-wordmark" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php bloginfo( 'name' ); ?></a><p>© <?php echo esc_html( wp_date( 'Y' ) ); ?> <?php echo esc_html( get_bloginfo( 'name' ) ); ?>. All rights reserved.</p>
		<nav aria-label="<?php esc_attr_e( '푸터 메뉴', 'gawoori' ); ?>"><?php if ( has_nav_menu( 'gawoori-footer' ) ) { wp_nav_menu( array( 'theme_location' => 'gawoori-footer', 'container' => false, 'depth' => 1 ) ); } else { the_privacy_policy_link(); } ?></nav>
	</div>
</footer>
<a class="newspaper-back-top" href="#" aria-label="<?php esc_attr_e( '맨 위로', 'gawoori' ); ?>">GO TO<br>TOP ↑</a>
<?php wp_footer(); ?>
</body>
</html>
