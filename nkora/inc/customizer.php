<?php
/**
 * Customizer settings.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Sanitize a checkbox value.
 *
 * @param mixed $value Value.
 * @return string
 */
function kp_sanitize_checkbox( $value ) {
	return ( ! empty( $value ) && '0' !== $value ) ? '1' : '0';
}

/**
 * Sanitize the colour mode choice.
 *
 * @param string $value Value.
 * @return string
 */
function kp_sanitize_color_mode( $value ) {
	return in_array( $value, array( 'system', 'light', 'dark' ), true ) ? $value : 'system';
}

/**
 * Sanitize an external form field name.
 *
 * @param string $value Value.
 * @return string
 */
function kp_sanitize_field_name( $value ) {
	$value = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $value );
	return '' === $value ? 'email' : $value;
}

/**
 * Register Customizer panels, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function kp_customize_register( $wp_customize ) {
	$d = kp_defaults();

	$add = static function ( $section, $key, $label, $type, $sanitize, $extra = array() ) use ( $wp_customize, $d ) {
		$wp_customize->add_setting(
			'kp_' . $key,
			array(
				'default'           => isset( $d[ $key ] ) ? $d[ $key ] : '',
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'kp_' . $key,
			array_merge(
				array(
					'section' => $section,
					'label'   => $label,
					'type'    => $type,
				),
				$extra
			)
		);
	};

	$wp_customize->add_panel(
		'kp_panel',
		array(
			'title'    => __( 'Nkora Theme', 'nkora' ),
			'priority' => 30,
		)
	);

	// Appearance.
	$wp_customize->add_section(
		'kp_appearance',
		array(
			'title' => __( 'Colours and behaviour', 'nkora' ),
			'panel' => 'kp_panel',
		)
	);
	$add(
		'kp_appearance',
		'color_mode',
		__( 'Default colour mode', 'nkora' ),
		'select',
		'kp_sanitize_color_mode',
		array(
			'description' => __( 'Visitors can override this with the toggle in the header. Their choice is remembered.', 'nkora' ),
			'choices'     => array(
				'system' => __( 'Follow device setting', 'nkora' ),
				'light'  => __( 'Light', 'nkora' ),
				'dark'   => __( 'Dark', 'nkora' ),
			),
		)
	);
	$wp_customize->add_setting(
		'kp_accent_light',
		array(
			'default'           => $d['accent_light'],
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'kp_accent_light', array( 'section' => 'kp_appearance', 'label' => __( 'Accent colour (light mode)', 'nkora' ) ) ) );
	$wp_customize->add_setting(
		'kp_accent_dark',
		array(
			'default'           => $d['accent_dark'],
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'kp_accent_dark', array( 'section' => 'kp_appearance', 'label' => __( 'Accent colour (dark mode)', 'nkora' ) ) ) );
	$add( 'kp_appearance', 'show_progress', __( 'Show reading progress bar on articles', 'nkora' ), 'checkbox', 'kp_sanitize_checkbox' );
	$add( 'kp_appearance', 'show_toc', __( 'Show table of contents on long articles', 'nkora' ), 'checkbox', 'kp_sanitize_checkbox' );

	// Homepage hero.
	$wp_customize->add_section(
		'kp_home',
		array(
			'title' => __( 'Homepage hero', 'nkora' ),
			'panel' => 'kp_panel',
		)
	);
	$add( 'kp_home', 'hero_eyebrow', __( 'Eyebrow text', 'nkora' ), 'text', 'sanitize_text_field' );
	$add( 'kp_home', 'hero_title', __( 'Headline', 'nkora' ), 'textarea', 'sanitize_text_field' );
	$add( 'kp_home', 'hero_text', __( 'Introduction', 'nkora' ), 'textarea', 'sanitize_textarea_field' );

	// Author.
	$wp_customize->add_section(
		'kp_author',
		array(
			'title'       => __( 'Author profile', 'nkora' ),
			'description' => __( 'Used on the About page, author box, and structured data.', 'nkora' ),
			'panel'       => 'kp_panel',
		)
	);
	$add( 'kp_author', 'author_name', __( 'Name', 'nkora' ), 'text', 'sanitize_text_field' );
	$add( 'kp_author', 'author_role', __( 'Role line', 'nkora' ), 'text', 'sanitize_text_field' );
	$add( 'kp_author', 'author_bio', __( 'Biography', 'nkora' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'kp_author', 'author_expertise', __( 'Areas of expertise (one per line)', 'nkora' ), 'textarea', 'sanitize_textarea_field' );
	$wp_customize->add_setting(
		'kp_author_photo',
		array(
			'default'           => '',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'kp_author_photo', array( 'section' => 'kp_author', 'label' => __( 'Profile photo', 'nkora' ), 'mime_type' => 'image' ) ) );

	// Social and contact.
	$wp_customize->add_section(
		'kp_social',
		array(
			'title'       => __( 'Social links and contact', 'nkora' ),
			'description' => __( 'Leave a field empty to hide that link.', 'nkora' ),
			'panel'       => 'kp_panel',
		)
	);
	foreach ( kp_social_networks() as $key => $label ) {
		/* translators: %s: network name. */
		$add( 'kp_social', 'social_' . $key, sprintf( __( '%s profile URL', 'nkora' ), $label ), 'url', 'esc_url_raw' );
	}
	$add(
		'kp_social',
		'contact_email',
		__( 'Contact email', 'nkora' ),
		'email',
		'sanitize_email',
		array( 'description' => __( 'Receives contact form messages and is shown publicly. Defaults to the site admin email for the form only.', 'nkora' ) )
	);

	// Newsletter.
	$wp_customize->add_section(
		'kp_newsletter',
		array(
			'title'       => __( 'Newsletter', 'nkora' ),
			'description' => __( 'Paste the form action URL from Mailchimp, Buttondown, ConvertKit or similar to send sign-ups to your provider. Leave it empty to store sign-ups in WordPress (Tools → Newsletter subscribers).', 'nkora' ),
			'panel'       => 'kp_panel',
		)
	);
	$add( 'kp_newsletter', 'newsletter_title', __( 'Heading', 'nkora' ), 'textarea', 'sanitize_text_field' );
	$add( 'kp_newsletter', 'newsletter_text', __( 'Text', 'nkora' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'kp_newsletter', 'newsletter_button', __( 'Button label', 'nkora' ), 'text', 'sanitize_text_field' );
	$add( 'kp_newsletter', 'newsletter_action', __( 'External form action URL (optional)', 'nkora' ), 'url', 'esc_url_raw' );
	$add( 'kp_newsletter', 'newsletter_field', __( 'External email field name', 'nkora' ), 'text', 'kp_sanitize_field_name', array( 'description' => __( 'For example EMAIL for Mailchimp, email for most others.', 'nkora' ) ) );

	// Footer.
	$wp_customize->add_section(
		'kp_footer',
		array(
			'title' => __( 'Footer', 'nkora' ),
			'panel' => 'kp_panel',
		)
	);
	$add( 'kp_footer', 'footer_text', __( 'Footer tagline', 'nkora' ), 'textarea', 'sanitize_textarea_field' );
}
add_action( 'customize_register', 'kp_customize_register' );
