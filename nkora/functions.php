<?php
/**
 * Nkora theme bootstrap.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

define( 'NKORA_VERSION', '1.0.0' );
define( 'NKORA_DIR', get_template_directory() );
define( 'NKORA_URI', get_template_directory_uri() );

$nkora_includes = array(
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

foreach ( $nkora_includes as $nkora_file ) {
	require_once NKORA_DIR . '/inc/' . $nkora_file . '.php';
}
unset( $nkora_includes, $nkora_file );
