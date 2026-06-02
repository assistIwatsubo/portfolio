<?php
function my_portfolio_setup() {
	add_theme_support( 'wp-block-styles' );
}
add_action( 'after_setup_theme', 'my_portfolio_setup' );

function my_portfolio_enqueue_fonts() {
	wp_enqueue_style(
		'm-plus-2',
		'https://fonts.googleapis.com/css2?family=M+PLUS+2:wght@100..900&display=swap',
		[],
		null
	);
}
add_action( 'wp_enqueue_scripts', 'my_portfolio_enqueue_fonts' );
add_action( 'admin_enqueue_scripts', 'my_portfolio_enqueue_fonts' );

function my_portfolio_register_block_styles() {
	register_block_style( 'core/list', [
		'name'         => 'no-bullets',
		'label'        => '記号なし',
		'inline_style' => '
			ul.wp-block-list.is-style-no-bullets {
				list-style: none !important;
				padding-left: 0 !important;
			}
			ul.wp-block-list.is-style-no-bullets ul {
				list-style: none !important;
				padding-left: 1rem !important;
			}
		',
	] );
	register_block_style( 'core/list', [
		'name'         => 'dash',
		'label'        => 'ダッシュ',
		'inline_style' => '
			ul.wp-block-list.is-style-dash {
				list-style: none !important;
				padding-left: 0 !important;
			}
			ul.wp-block-list.is-style-dash > li {
				display: flex;
				align-items: baseline;
				gap: 0.3em;
			}
			ul.wp-block-list.is-style-dash > li::before {
				content: "—";
				flex-shrink: 0;
			}
		',
	] );
}
add_action( 'init', 'my_portfolio_register_block_styles' );
