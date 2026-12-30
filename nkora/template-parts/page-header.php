<?php
/**
 * Archive-style page header.
 *
 * Args: eyebrow, title, description (HTML allowed via wp_kses_post), filter (bool).
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nkora_args = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'eyebrow'     => '',
		'title'       => '',
		'description' => '',
		'filter'      => false,
	)
);
?>
<header class="page-header">
	<div class="container">
		<?php nkora_breadcrumbs(); ?>
		<?php if ( $nkora_args['eyebrow'] ) : ?>
			<p class="eyebrow"><?php echo esc_html( $nkora_args['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 class="page-header__title"><?php echo esc_html( $nkora_args['title'] ); ?></h1>
		<?php if ( $nkora_args['description'] ) : ?>
			<div class="page-header__desc"><?php echo wp_kses_post( $nkora_args['description'] ); ?></div>
		<?php endif; ?>
		<?php if ( $nkora_args['filter'] ) : ?>
			<?php nkora_category_filter(); ?>
		<?php endif; ?>
	</div>
</header>
