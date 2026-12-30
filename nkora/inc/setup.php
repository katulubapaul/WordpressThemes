<?php
/**
 * Theme setup: supports, menus, widgets, image sizes.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Register theme supports and menus.
 */
function nkora_setup() {
	load_theme_textdomain( 'nkora', NKORA_DIR . '/languages' );

	add_theme_support( 'automatic-feed-links' );
	add_theme_support( 'title-tag' );
	add_theme_support( 'post-thumbnails' );
	add_post_type_support( 'page', 'excerpt' );
	add_theme_support( 'html5', array( 'search-form', 'comment-form', 'comment-list', 'gallery', 'caption', 'style', 'script', 'navigation-widgets' ) );
	add_theme_support(
		'custom-logo',
		array(
			'height'      => 80,
			'width'       => 320,
			'flex-height' => true,
			'flex-width'  => true,
		)
	);
	add_theme_support( 'post-formats', array( 'aside', 'gallery', 'image', 'link', 'quote', 'video', 'audio' ) );
	add_theme_support( 'customize-selective-refresh-widgets' );
	add_theme_support( 'responsive-embeds' );
	add_theme_support( 'align-wide' );
	add_theme_support( 'wp-block-styles' );
	add_theme_support( 'editor-styles' );
	add_editor_style( 'assets/css/editor.css' );

	register_nav_menus(
		array(
			'primary' => __( 'Primary menu', 'nkora' ),
			'footer'  => __( 'Footer menu', 'nkora' ),
			'legal'   => __( 'Legal menu (footer bottom)', 'nkora' ),
		)
	);

	add_image_size( 'nkora-card', 800, 500, true );
	add_image_size( 'nkora-hero', 1600, 1000, true );
	add_image_size( 'nkora-thumb', 240, 240, true );
}
add_action( 'after_setup_theme', 'nkora_setup' );

/**
 * Content width for embeds.
 */
function nkora_content_width() {
	$GLOBALS['content_width'] = 720;
}
add_action( 'after_setup_theme', 'nkora_content_width', 0 );

/**
 * Register widget areas.
 */
function nkora_widgets_init() {
	$args = array(
		'before_widget' => '<section id="%1$s" class="widget %2$s">',
		'after_widget'  => '</section>',
		'before_title'  => '<h2 class="widget__title">',
		'after_title'   => '</h2>',
	);

	register_sidebar(
		array_merge(
			$args,
			array(
				'name'        => __( 'Footer column 1', 'nkora' ),
				'id'          => 'footer-1',
				'description' => __( 'Appears in the footer. Good for a short note, tags, or recent posts.', 'nkora' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$args,
			array(
				'name'        => __( 'Footer column 2', 'nkora' ),
				'id'          => 'footer-2',
				'description' => __( 'Appears in the footer next to column 1.', 'nkora' ),
			)
		)
	);
	register_sidebar(
		array_merge(
			$args,
			array(
				'name'        => __( 'After article', 'nkora' ),
				'id'          => 'after-article',
				'description' => __( 'Appears below each article, before related posts.', 'nkora' ),
			)
		)
	);
}
add_action( 'widgets_init', 'nkora_widgets_init' );

/**
 * Excerpt tweaks.
 */
add_filter(
	'excerpt_length',
	static function () {
		return 28;
	}
);
add_filter(
	'excerpt_more',
	static function () {
		return '&hellip;';
	}
);

/**
 * Remove "Category:" style prefixes from archive titles.
 */
add_filter( 'get_the_archive_title_prefix', '__return_empty_string' );

/**
 * Posts per page on archives that show a three column grid.
 *
 * @param WP_Query $query Query.
 */
function nkora_pre_get_posts( $query ) {
	if ( is_admin() || ! $query->is_main_query() ) {
		return;
	}
	if ( $query->is_home() || $query->is_category() || $query->is_tag() || $query->is_date() || $query->is_author() ) {
		$query->set( 'posts_per_page', 9 );
	}
	if ( $query->is_search() ) {
		$query->set( 'posts_per_page', 10 );
		if ( ! $query->get( 'post_type' ) ) {
			$query->set( 'post_type', 'post' );
		}
	}
}
add_action( 'pre_get_posts', 'nkora_pre_get_posts' );

/**
 * Add useful body classes.
 *
 * @param string[] $classes Classes.
 * @return string[]
 */
function nkora_body_classes( $classes ) {
	if ( is_singular( 'post' ) ) {
		$classes[] = 'has-reading-progress';
	}
	if ( ! is_active_sidebar( 'footer-1' ) && ! is_active_sidebar( 'footer-2' ) ) {
		$classes[] = 'no-footer-widgets';
	}
	return $classes;
}
add_filter( 'body_class', 'nkora_body_classes' );

/**
 * Remove emoji scripts to reduce page weight.
 */
function nkora_trim_head() {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_head', 'wp_generator' );
}
add_action( 'init', 'nkora_trim_head' );

/**
 * Fallback primary menu when none is assigned.
 *
 * @param array $args Menu args.
 */
function nkora_fallback_menu( $args = array() ) {
	$items = array();
	$blog  = nkora_blog_url();

	$items[ $blog ] = __( 'Articles', 'nkora' );

	$about = get_page_by_path( 'about' );
	if ( $about ) {
		$items[ get_permalink( $about ) ] = get_the_title( $about );
	}
	$contact = get_page_by_path( 'contact' );
	if ( $contact ) {
		$items[ get_permalink( $contact ) ] = get_the_title( $contact );
	}

	$class = isset( $args['menu_class'] ) ? $args['menu_class'] : 'menu';
	echo '<ul class="' . esc_attr( $class ) . '">';
	foreach ( $items as $url => $label ) {
		echo '<li class="menu-item"><a href="' . esc_url( $url ) . '">' . esc_html( $label ) . '</a></li>';
	}
	echo '</ul>';
}
