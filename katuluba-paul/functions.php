<?php
/**
 * Katuluba Paul theme bootstrap.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'KP_VERSION', '1.0.0' );
define( 'KP_DIR', get_template_directory() );
define( 'KP_URI', get_template_directory_uri() );

$kp_includes = array(
	'options',
	'icons',
	'setup',
	'enqueue',
	'template-tags',
	'toc',
	'customizer',
	'meta-boxes',
	'forms',
	'seo',
	'activation',
);

foreach ( $kp_includes as $kp_file ) {
	require_once KP_DIR . '/inc/' . $kp_file . '.php';
}
unset( $kp_includes, $kp_file );
