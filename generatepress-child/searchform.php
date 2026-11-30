<?php
if ( ! defined( 'ABSPATH' ) ) { exit; }
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label><span class="screen-reader-text"><?php esc_html_e( '검색어', 'gawoori' ); ?></span><input type="search" class="search-field" placeholder="<?php esc_attr_e( '검색어를 입력하세요', 'gawoori' ); ?>" value="<?php echo get_search_query(); ?>" name="s" required></label>
	<button type="submit" class="search-submit"><?php esc_html_e( '검색', 'gawoori' ); ?></button>
</form>
