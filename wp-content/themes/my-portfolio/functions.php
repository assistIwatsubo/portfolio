<?php
function my_portfolio_setup() {
	add_theme_support( 'wp-block-styles' );
}
add_action( 'after_setup_theme', 'my_portfolio_setup' );
