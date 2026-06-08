<?php
function my_block_theme_styles() {
    wp_enqueue_style( 'my-block-theme-style', get_stylesheet_uri() );
}
add_action( 'wp_enqueue_scripts', 'my_block_theme_styles' );
add_action( 'enqueue_block_editor_assets', 'my_block_theme_styles' );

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

function my_custom_gallery_template() {
    $post_type_object = get_post_type_object( 'post' ); 
    
    if ( $post_type_object ) {

        $post_type_object->template = [
            [ 'core/image', [ 
                'className' => 'my-gallery-image',
                'metadata' => [ 'name' => '作品画像' ]
            ] ],
            [ 'core/paragraph', [ 'placeholder' => 'ここに説明文を入力してください。' ] ],
        ];
        
        $post_type_object->template_lock = 'all';
    }
}
add_action( 'init', 'my_custom_gallery_template' );

function my_portfolio_thumb_link( $post, $size = 'medium_large' ) {
	$thumb = has_post_thumbnail( $post )
		? get_the_post_thumbnail( $post, $size )
		: '<div class="post-thumb-placeholder"></div>';
	return '<a class="post-thumb-link" href="' . esc_url( get_permalink( $post ) ) . '">' . $thumb . '</a>';
}

function my_portfolio_login_only( $atts, $content = '' ) {
	if ( is_user_logged_in() ) {
		return '<div class="login-only">' . do_shortcode( $content ) . '</div>';
	}
	return '';
}
add_shortcode( 'login_only', 'my_portfolio_login_only' );

function my_portfolio_if_no_thumbnail( $atts, $content = '' ) {
	if ( ! has_post_thumbnail() ) {
		return '<div class="if-no-thumbnail">' . do_shortcode( $content ) . '</div>';
	}
	return '';
}
add_shortcode( 'if_no_thumbnail', 'my_portfolio_if_no_thumbnail' );

function my_portfolio_category_button( $url ) {
	$file   = get_template_directory() . '/patterns/common-button.php';
	$markup = preg_replace( '/<\?php.*?\?>/s', '', file_get_contents( $file ) );
	$markup = preg_replace(
		'/(<a\b[^>]*wp-element-button[^>]*)>/',
		'$1 href="' . esc_url( $url ) . '">',
		$markup
	);
	return do_blocks( trim( $markup ) );
}

function my_portfolio_works_sections() {
	$parent = get_term_by( 'name', '制作事例', 'category' );
	if ( ! $parent ) return '';

	$categories = get_categories( [
		'taxonomy'   => 'category',
		'parent'     => $parent->term_id,
		'hide_empty' => false,
		'orderby'    => 'name',
		'order'      => 'ASC',
	] );

	if ( empty( $categories ) ) return '';

	$html = '';
	foreach ( $categories as $cat ) {
		$posts = get_posts( [
			'numberposts' => 3,
			'category'    => $cat->term_id,
			'orderby'     => 'date',
			'order'       => 'DESC',
		] );

		$heading = '<h3 class="works-category-name">' . esc_html( ucfirst( $cat->slug ) ) . ( $cat->description ? '<small class="works-category-description">' . esc_html( $cat->description ) . '</small>' : '' ) . '</h3>';

		if ( empty( $posts ) ) {
			$grid = '<p class="works-category-empty">準備中です</p>';
		} else {
			$items = '';
			foreach ( $posts as $post ) {
					$items .= '<li>' . my_portfolio_thumb_link( $post ) . '</li>';
			}
			$grid = '<ul class="works-grid-list">' . $items . '</ul>';
		}

		$button = my_portfolio_category_button( get_category_link( $cat->term_id ) );

		$html .= '<div class="works-category-section" id="' . esc_html( $cat->slug ) . '">'
			. '<div class="works-category-heading">' . $heading . '</div>'
			. $grid
			. $button
			. '</div>';
	}

	return $html;
}
add_shortcode( 'works_sections', 'my_portfolio_works_sections' );

