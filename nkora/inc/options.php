<?php
/**
 * Theme option defaults and accessors.
 *
 * Personal and site-specific values default to empty. Templates fall back to
 * WordPress data (site title, tagline, the site owner's user profile) so the
 * theme works for any site without editing code.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every Customizer setting.
 *
 * @return array<string,string>
 */
function nkora_defaults() {
	return array(
		'hero_eyebrow'      => '',
		'hero_title'        => '',
		'hero_text'         => '',
		'author_name'       => '',
		'author_role'       => '',
		'author_bio'        => '',
		'author_photo'      => '',
		'author_expertise'  => '',
		'social_linkedin'   => '',
		'social_github'     => '',
		'social_x'          => '',
		'social_youtube'    => '',
		'social_facebook'   => '',
		'social_instagram'  => '',
		'contact_email'     => '',
		'contact_intro'     => '',
		'newsletter_show'   => '1',
		'newsletter_title'  => __( 'Get new articles by email.', 'nkora' ),
		'newsletter_text'   => __( 'An occasional email when something new is published. No spam, and you can unsubscribe at any time.', 'nkora' ),
		'newsletter_action' => '',
		'newsletter_field'  => 'email',
		'newsletter_button' => __( 'Subscribe', 'nkora' ),
		'footer_text'       => '',
		'color_mode'        => 'system',
		'accent_light'      => '#2447c7',
		'accent_dark'       => '#8fa8ff',
		'show_progress'     => '1',
		'show_toc'          => '1',
	);
}

/**
 * Get a theme option.
 *
 * @param string $key Option key without the nkora_ prefix.
 * @return string
 */
function nkora_opt( $key ) {
	$defaults = nkora_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return (string) get_theme_mod( 'nkora_' . $key, $default );
}

/**
 * The user who owns the site: the administrator whose email matches the
 * site admin email, otherwise the first administrator.
 *
 * @return WP_User|null
 */
function nkora_site_owner() {
	static $owner = false;
	if ( false !== $owner ) {
		return $owner;
	}
	$owner = get_user_by( 'email', (string) get_option( 'admin_email' ) );
	if ( ! $owner ) {
		$admins = get_users(
			array(
				'role'    => 'administrator',
				'number'  => 1,
				'orderby' => 'ID',
			)
		);
		$owner  = $admins ? $admins[0] : null;
	}
	return $owner ? $owner : null;
}

/**
 * Author profile with fallbacks: Customizer value, then the owner's user profile.
 *
 * @param string $field name|role|bio.
 * @return string
 */
function nkora_author( $field ) {
	$value = nkora_opt( 'author_' . $field );
	if ( '' !== $value ) {
		return $value;
	}
	$owner = nkora_site_owner();
	if ( 'name' === $field ) {
		return $owner ? $owner->display_name : (string) get_bloginfo( 'name' );
	}
	if ( 'bio' === $field && $owner ) {
		return (string) get_the_author_meta( 'description', $owner->ID );
	}
	return '';
}

/**
 * Homepage hero text with fallbacks to the site title and tagline.
 *
 * @param string $field eyebrow|title|text.
 * @return string
 */
function nkora_hero( $field ) {
	$value = nkora_opt( 'hero_' . $field );
	if ( '' !== $value ) {
		return $value;
	}
	$tagline = (string) get_bloginfo( 'description' );
	if ( 'title' === $field ) {
		return '' !== $tagline ? $tagline : (string) get_bloginfo( 'name' );
	}
	if ( 'eyebrow' === $field ) {
		return '' !== $tagline ? (string) get_bloginfo( 'name' ) : '';
	}
	return '';
}

/**
 * Footer tagline: Customizer value, then the site tagline.
 *
 * @return string
 */
function nkora_footer_text() {
	$value = nkora_opt( 'footer_text' );
	return '' !== $value ? $value : (string) get_bloginfo( 'description' );
}

/**
 * Social networks supported by the theme: key => label.
 *
 * @return array<string,string>
 */
function nkora_social_networks() {
	return array(
		'linkedin'  => 'LinkedIn',
		'github'    => 'GitHub',
		'x'         => 'X',
		'youtube'   => 'YouTube',
		'facebook'  => 'Facebook',
		'instagram' => 'Instagram',
	);
}

/**
 * Is this user the site owner?
 *
 * @param int $user_id User ID.
 * @return bool
 */
function nkora_is_owner( $user_id ) {
	$owner = nkora_site_owner();
	return $owner && (int) $owner->ID === (int) $user_id;
}

/**
 * A user's biography: their profile bio, or the Customizer bio for the site owner.
 *
 * @param int $user_id User ID.
 * @return string
 */
function nkora_user_bio( $user_id ) {
	$bio = (string) get_the_author_meta( 'description', $user_id );
	if ( '' === $bio && nkora_is_owner( $user_id ) ) {
		$bio = nkora_opt( 'author_bio' );
	}
	return $bio;
}

/**
 * Print a user's avatar. The site owner uses the Customizer photo when set.
 *
 * @param int $user_id User ID.
 * @param int $size    Size in pixels.
 */
function nkora_user_avatar( $user_id, $size = 96 ) {
	$photo = (int) nkora_opt( 'author_photo' );
	if ( $photo && nkora_is_owner( $user_id ) ) {
		echo wp_get_attachment_image( $photo, 'nkora-thumb', false, array( 'class' => 'avatar', 'alt' => '' ) );
		return;
	}
	echo get_avatar( $user_id, $size, '', '' );
}
