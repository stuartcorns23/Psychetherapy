<?php
/**
 * Psychetherapy theme functions.
 *
 * @package Psychetherapy
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'PSYCHETHERAPY_VERSION', '1.7.0' );

require get_template_directory() . '/inc/customizer.php';
require get_template_directory() . '/inc/business-details.php';
require get_template_directory() . '/inc/template-tags.php';
require get_template_directory() . '/inc/schema.php';
require get_template_directory() . '/inc/contact.php';
require get_template_directory() . '/inc/services.php';
require get_template_directory() . '/inc/faqs.php';

/**
 * Theme setup.
 */
function psychetherapy_setup() {
	load_theme_textdomain( 'psychetherapy', get_template_directory() . '/languages' );

	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/editor.css' );
	add_theme_support(
		'html5',
		array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' )
	);
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 112,
			'width'       => 400,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);

	add_theme_support(
		'editor-color-palette',
		array(
			array( 'name' => __( 'Plum', 'psychetherapy' ), 'slug' => 'plum', 'color' => '#4a3f41' ),
			array( 'name' => __( 'Rose', 'psychetherapy' ), 'slug' => 'rose', 'color' => '#8a5654' ),
			array( 'name' => __( 'Dusty pink', 'psychetherapy' ), 'slug' => 'dusty-pink', 'color' => '#cd9c9b' ),
			array( 'name' => __( 'Blush', 'psychetherapy' ), 'slug' => 'blush', 'color' => '#f4e6e4' ),
			array( 'name' => __( 'Sage', 'psychetherapy' ), 'slug' => 'sage', 'color' => '#eef1ea' ),
			array( 'name' => __( 'Charcoal', 'psychetherapy' ), 'slug' => 'charcoal', 'color' => '#343233' ),
		)
	);

	register_nav_menus(
		array(
			'primary' => __( 'Main menu', 'psychetherapy' ),
			'footer'  => __( 'Footer links', 'psychetherapy' ),
		)
	);

	add_image_size( 'psychetherapy-card', 800, 500, true );
}
add_action( 'after_setup_theme', 'psychetherapy_setup' );

/**
 * Content width for embeds.
 */
function psychetherapy_content_width() {
	$GLOBALS['content_width'] = 760;
}
add_action( 'after_setup_theme', 'psychetherapy_content_width', 0 );

/**
 * Styles and scripts.
 */
function psychetherapy_assets() {
	wp_enqueue_style(
		'psychetherapy-fonts',
		'https://fonts.googleapis.com/css2?family=Nunito:wght@700;800&family=Nunito+Sans:wght@400;600;700&display=swap',
		array(),
		null
	);
	wp_enqueue_style( 'psychetherapy-style', get_stylesheet_uri(), array(), PSYCHETHERAPY_VERSION );
	wp_enqueue_script(
		'psychetherapy-nav',
		get_template_directory_uri() . '/assets/js/navigation.js',
		array(),
		PSYCHETHERAPY_VERSION,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'psychetherapy_assets' );

/**
 * Preconnect to Google Fonts.
 *
 * @param array  $urls          URLs to print for resource hints.
 * @param string $relation_type The relation type the URLs are printed for.
 * @return array
 */
function psychetherapy_resource_hints( $urls, $relation_type ) {
	if ( 'preconnect' === $relation_type ) {
		$urls[] = array(
			'href' => 'https://fonts.gstatic.com',
			'crossorigin',
		);
	}
	return $urls;
}
add_filter( 'wp_resource_hints', 'psychetherapy_resource_hints', 10, 2 );

/**
 * Swap the no-js class for js as early as possible.
 */
function psychetherapy_js_class() {
	echo "<script>document.documentElement.className=document.documentElement.className.replace('no-js','js');</script>\n";
}
add_action( 'wp_head', 'psychetherapy_js_class', 0 );

/**
 * Footer widget area (optional extras such as a newsletter form).
 */
function psychetherapy_widgets_init() {
	register_sidebar(
		array(
			'name'          => __( 'Footer extra', 'psychetherapy' ),
			'id'            => 'footer-extra',
			'description'   => __( 'Optional fourth footer column, e.g. a newsletter sign-up.', 'psychetherapy' ),
			'before_widget' => '<div id="%1$s" class="widget %2$s">',
			'after_widget'  => '</div>',
			'before_title'  => '<span class="pt-footer__title">',
			'after_title'   => '</span>',
		)
	);
}
add_action( 'widgets_init', 'psychetherapy_widgets_init' );

/**
 * Shorter excerpts on cards.
 *
 * @return int
 */
function psychetherapy_excerpt_length() {
	return 26;
}
add_filter( 'excerpt_length', 'psychetherapy_excerpt_length' );

/**
 * Excerpt suffix.
 *
 * @return string
 */
function psychetherapy_excerpt_more() {
	return '…';
}
add_filter( 'excerpt_more', 'psychetherapy_excerpt_more' );
