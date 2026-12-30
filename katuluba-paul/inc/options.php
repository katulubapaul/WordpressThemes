<?php
/**
 * Theme option defaults and accessors.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Default values for every Customizer setting.
 *
 * @return array<string,string>
 */
function kp_defaults() {
	return array(
		'hero_eyebrow'      => 'Cloud · Security · Applied AI',
		'hero_title'        => 'Notes on building secure systems and learning from machines.',
		'hero_text'         => 'Independent writing from Katuluba Paul on cloud engineering, cybersecurity, and AI research. Practical, tested, and written to be useful.',
		'author_name'       => 'Katuluba Paul',
		'author_role'       => 'Cloud Engineer · AWS Community Leader',
		'author_bio'        => 'I am a cloud engineer, AWS-certified cloud expert, and AWS Community Leader. I specialise in cloud architecture and cybersecurity, and I research machine learning and its practical use in secure, reliable systems. This site is where I publish what I learn, from hands-on tutorials to longer research notes.',
		'author_photo'      => '',
		'author_expertise'  => "Cloud architecture on AWS\nCloud security and governance\nCybersecurity engineering\nAI and machine learning research\nDeveloper education and community",
		'social_linkedin'   => '',
		'social_github'     => '',
		'social_x'          => '',
		'social_youtube'    => '',
		'contact_email'     => '',
		'newsletter_title'  => 'One thoughtful email, when there is something worth saying.',
		'newsletter_text'   => 'New articles on cloud, security and AI, sent occasionally. No noise, and you can leave at any time.',
		'newsletter_action' => '',
		'newsletter_field'  => 'email',
		'newsletter_button' => 'Subscribe',
		'footer_text'       => 'Writing on cloud computing, cybersecurity, and artificial intelligence.',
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
 * @param string $key Option key without the kp_ prefix.
 * @return string
 */
function kp_opt( $key ) {
	$defaults = kp_defaults();
	$default  = isset( $defaults[ $key ] ) ? $defaults[ $key ] : '';
	return (string) get_theme_mod( 'kp_' . $key, $default );
}

/**
 * Social networks supported by the theme: key => label.
 *
 * @return array<string,string>
 */
function kp_social_networks() {
	return array(
		'linkedin' => 'LinkedIn',
		'github'   => 'GitHub',
		'x'        => 'X',
		'youtube'  => 'YouTube',
	);
}
