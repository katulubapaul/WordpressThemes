<?php
/**
 * One-time setup on theme activation: starter categories, pages, and menus.
 * Everything created here is ordinary WordPress content and can be edited or deleted.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Starter categories: name => description. Editable in Posts → Categories.
 *
 * @return array<string,string>
 */
function kp_starter_categories() {
	return array(
		'Cloud Computing'         => 'Architecture, operations, and cost on AWS and beyond.',
		'Artificial Intelligence' => 'Applied machine learning, LLMs, and research notes.',
		'Cybersecurity'           => 'Threat models, defensive engineering, and cloud security.',
		'Software Development'    => 'Code, design, and engineering practice.',
		'Research and Innovation' => 'Experiments, papers, and early ideas.',
		'Technology'              => 'Trends and analysis across the industry.',
		'Tutorials and Guides'    => 'Step-by-step, hands-on walkthroughs.',
		'Personal Insights'       => 'Career, community, and lessons learned.',
	);
}

/**
 * Create a page if no page with the slug exists.
 *
 * @param string $slug     Slug.
 * @param string $title    Title.
 * @param string $template Page template file or empty.
 * @return int Page ID, or 0 when it already existed.
 */
function kp_ensure_page( $slug, $title, $template = '' ) {
	if ( get_page_by_path( $slug ) ) {
		return 0;
	}
	$id = wp_insert_post(
		array(
			'post_type'    => 'page',
			'post_status'  => 'publish',
			'post_title'   => $title,
			'post_name'    => $slug,
			'post_content' => '',
		)
	);
	if ( $id && ! is_wp_error( $id ) && $template ) {
		update_post_meta( $id, '_wp_page_template', $template );
	}
	return ( $id && ! is_wp_error( $id ) ) ? (int) $id : 0;
}

/**
 * Build a menu of pages and assign it to a location when the location is empty.
 *
 * @param string   $name     Menu name.
 * @param string   $location Theme location.
 * @param string[] $slugs    Page slugs.
 */
function kp_ensure_menu( $name, $location, $slugs ) {
	$locations = get_theme_mod( 'nav_menu_locations', array() );
	$locations = is_array( $locations ) ? $locations : array();
	if ( ! empty( $locations[ $location ] ) || wp_get_nav_menu_object( $name ) ) {
		return;
	}
	$menu_id = wp_create_nav_menu( $name );
	if ( is_wp_error( $menu_id ) ) {
		return;
	}
	foreach ( $slugs as $slug ) {
		$page = get_page_by_path( $slug );
		if ( ! $page ) {
			continue;
		}
		wp_update_nav_menu_item(
			$menu_id,
			0,
			array(
				'menu-item-title'     => get_the_title( $page ),
				'menu-item-object'    => 'page',
				'menu-item-object-id' => $page->ID,
				'menu-item-type'      => 'post_type',
				'menu-item-status'    => 'publish',
			)
		);
	}
	$locations[ $location ] = $menu_id;
	set_theme_mod( 'nav_menu_locations', $locations );
}

/**
 * Activation routine.
 */
function kp_activate() {
	if ( get_option( 'kp_setup_done' ) ) {
		flush_rewrite_rules();
		return;
	}

	foreach ( kp_starter_categories() as $name => $description ) {
		if ( ! term_exists( $name, 'category' ) ) {
			wp_insert_term( $name, 'category', array( 'description' => $description ) );
		}
	}

	$home    = kp_ensure_page( 'home', 'Home' );
	$blog    = kp_ensure_page( 'articles', 'Articles' );
	kp_ensure_page( 'about', 'About', 'template-about.php' );
	kp_ensure_page( 'contact', 'Contact', 'template-contact.php' );
	kp_ensure_page( 'privacy-policy', 'Privacy Policy' );
	kp_ensure_page( 'terms-and-conditions', 'Terms and Conditions' );

	// Only wire reading settings on a site that still shows the default latest-posts front page.
	if ( 'posts' === get_option( 'show_on_front' ) && $home && $blog ) {
		update_option( 'show_on_front', 'page' );
		update_option( 'page_on_front', $home );
		update_option( 'page_for_posts', $blog );
	}

	kp_ensure_menu( 'Primary', 'primary', array( 'articles', 'about', 'contact' ) );
	kp_ensure_menu( 'Footer', 'footer', array( 'articles', 'about', 'contact' ) );
	kp_ensure_menu( 'Legal', 'legal', array( 'privacy-policy', 'terms-and-conditions' ) );

	update_option( 'kp_setup_done', '1' );
	flush_rewrite_rules();
}
add_action( 'after_switch_theme', 'kp_activate' );
