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
function nkora_sanitize_checkbox( $value ) {
	return ( ! empty( $value ) && '0' !== $value ) ? '1' : '0';
}

/**
 * Sanitize the colour mode choice.
 *
 * @param string $value Value.
 * @return string
 */
function nkora_sanitize_color_mode( $value ) {
	return in_array( $value, array( 'system', 'light', 'dark' ), true ) ? $value : 'system';
}

/**
 * Sanitize an external form field name.
 *
 * @param string $value Value.
 * @return string
 */
function nkora_sanitize_field_name( $value ) {
	$value = preg_replace( '/[^A-Za-z0-9_\-]/', '', (string) $value );
	return '' === $value ? 'email' : $value;
}

/**
 * Register Customizer panels, sections, settings and controls.
 *
 * @param WP_Customize_Manager $wp_customize Customizer.
 */
function nkora_customize_register( $wp_customize ) {
	$d = nkora_defaults();

	$add = static function ( $section, $key, $label, $type, $sanitize, $extra = array() ) use ( $wp_customize, $d ) {
		$wp_customize->add_setting(
			'nkora_' . $key,
			array(
				'default'           => isset( $d[ $key ] ) ? $d[ $key ] : '',
				'sanitize_callback' => $sanitize,
				'transport'         => 'refresh',
			)
		);
		$wp_customize->add_control(
			'nkora_' . $key,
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
		'nkora_panel',
		array(
			'title'    => __( 'Nkora Theme', 'nkora' ),
			'priority' => 30,
		)
	);

	// Appearance.
	$wp_customize->add_section(
		'nkora_appearance',
		array(
			'title' => __( 'Colours and behaviour', 'nkora' ),
			'panel' => 'nkora_panel',
		)
	);
	$add(
		'nkora_appearance',
		'color_mode',
		__( 'Default colour mode', 'nkora' ),
		'select',
		'nkora_sanitize_color_mode',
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
		'nkora_accent_light',
		array(
			'default'           => $d['accent_light'],
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nkora_accent_light', array( 'section' => 'nkora_appearance', 'label' => __( 'Accent colour (light mode)', 'nkora' ) ) ) );
	$wp_customize->add_setting(
		'nkora_accent_dark',
		array(
			'default'           => $d['accent_dark'],
			'sanitize_callback' => 'sanitize_hex_color',
		)
	);
	$wp_customize->add_control( new WP_Customize_Color_Control( $wp_customize, 'nkora_accent_dark', array( 'section' => 'nkora_appearance', 'label' => __( 'Accent colour (dark mode)', 'nkora' ) ) ) );
	$add( 'nkora_appearance', 'show_progress', __( 'Show reading progress bar on articles', 'nkora' ), 'checkbox', 'nkora_sanitize_checkbox' );
	$add( 'nkora_appearance', 'show_toc', __( 'Show table of contents on long articles', 'nkora' ), 'checkbox', 'nkora_sanitize_checkbox' );

	// Homepage hero.
	$wp_customize->add_section(
		'nkora_home',
		array(
			'title' => __( 'Homepage hero', 'nkora' ),
			'panel' => 'nkora_panel',
		)
	);
	$add( 'nkora_home', 'hero_eyebrow', __( 'Eyebrow text', 'nkora' ), 'text', 'sanitize_text_field', array( 'description' => __( 'Small line above the headline. Leave empty to use the site title.', 'nkora' ) ) );
	$add( 'nkora_home', 'hero_title', __( 'Headline', 'nkora' ), 'textarea', 'sanitize_text_field', array( 'description' => __( 'Leave empty to use the site tagline (Settings → General).', 'nkora' ) ) );
	$add( 'nkora_home', 'hero_text', __( 'Introduction', 'nkora' ), 'textarea', 'sanitize_textarea_field', array( 'description' => __( 'Optional paragraph under the headline.', 'nkora' ) ) );

	// Author.
	$wp_customize->add_section(
		'nkora_author',
		array(
			'title'       => __( 'Author profile', 'nkora' ),
			'description' => __( 'Describes the site owner on the About page, in the author box on their articles, and in structured data. Empty fields fall back to the owner’s user profile (Users → Profile).', 'nkora' ),
			'panel'       => 'nkora_panel',
		)
	);
	$add( 'nkora_author', 'author_name', __( 'Name', 'nkora' ), 'text', 'sanitize_text_field' );
	$add( 'nkora_author', 'author_role', __( 'Role or title', 'nkora' ), 'text', 'sanitize_text_field', array( 'description' => __( 'For example: Software engineer and writer.', 'nkora' ) ) );
	$add( 'nkora_author', 'author_bio', __( 'Biography', 'nkora' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'nkora_author', 'author_expertise', __( 'Areas of expertise (one per line)', 'nkora' ), 'textarea', 'sanitize_textarea_field' );
	$wp_customize->add_setting(
		'nkora_author_photo',
		array(
			'default'           => '',
			'sanitize_callback' => 'absint',
		)
	);
	$wp_customize->add_control( new WP_Customize_Media_Control( $wp_customize, 'nkora_author_photo', array( 'section' => 'nkora_author', 'label' => __( 'Profile photo', 'nkora' ), 'mime_type' => 'image' ) ) );

	// Social and contact.
	$wp_customize->add_section(
		'nkora_social',
		array(
			'title'       => __( 'Social links and contact', 'nkora' ),
			'description' => __( 'Leave a field empty to hide that link.', 'nkora' ),
			'panel'       => 'nkora_panel',
		)
	);
	foreach ( nkora_social_networks() as $key => $label ) {
		/* translators: %s: network name. */
		$add( 'nkora_social', 'social_' . $key, sprintf( __( '%s profile URL', 'nkora' ), $label ), 'url', 'esc_url_raw' );
	}
	$add(
		'nkora_social',
		'contact_email',
		__( 'Contact email', 'nkora' ),
		'email',
		'sanitize_email',
		array( 'description' => __( 'Receives contact form messages and is shown publicly. Defaults to the site admin email for the form only.', 'nkora' ) )
	);
	$add( 'nkora_social', 'contact_intro', __( 'Contact page introduction', 'nkora' ), 'textarea', 'sanitize_textarea_field', array( 'description' => __( 'Shown under the Contact page title. The page excerpt takes priority when set.', 'nkora' ) ) );

	// Newsletter.
	$wp_customize->add_section(
		'nkora_newsletter',
		array(
			'title'       => __( 'Newsletter', 'nkora' ),
			'description' => __( 'Paste the form action URL from Mailchimp, Buttondown, ConvertKit or similar to send sign-ups to your provider. Leave it empty to store sign-ups in WordPress (Tools → Newsletter subscribers).', 'nkora' ),
			'panel'       => 'nkora_panel',
		)
	);
	$add( 'nkora_newsletter', 'newsletter_show', __( 'Show the newsletter section and header button', 'nkora' ), 'checkbox', 'nkora_sanitize_checkbox' );
	$add( 'nkora_newsletter', 'newsletter_title', __( 'Heading', 'nkora' ), 'textarea', 'sanitize_text_field' );
	$add( 'nkora_newsletter', 'newsletter_text', __( 'Text', 'nkora' ), 'textarea', 'sanitize_textarea_field' );
	$add( 'nkora_newsletter', 'newsletter_button', __( 'Button label', 'nkora' ), 'text', 'sanitize_text_field' );
	$add( 'nkora_newsletter', 'newsletter_action', __( 'External form action URL (optional)', 'nkora' ), 'url', 'esc_url_raw' );
	$add( 'nkora_newsletter', 'newsletter_field', __( 'External email field name', 'nkora' ), 'text', 'nkora_sanitize_field_name', array( 'description' => __( 'For example EMAIL for Mailchimp, email for most others.', 'nkora' ) ) );

	// Footer.
	$wp_customize->add_section(
		'nkora_footer',
		array(
			'title' => __( 'Footer', 'nkora' ),
			'panel' => 'nkora_panel',
		)
	);
	$add( 'nkora_footer', 'footer_text', __( 'Footer tagline', 'nkora' ), 'textarea', 'sanitize_textarea_field', array( 'description' => __( 'Leave empty to use the site tagline.', 'nkora' ) ) );
}
add_action( 'customize_register', 'nkora_customize_register' );
