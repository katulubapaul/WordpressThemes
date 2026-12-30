<?php
/**
 * Archive-style page header.
 *
 * Args: eyebrow, title, description (HTML allowed via wp_kses_post), filter (bool).
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kp_args = wp_parse_args(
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
		<?php kp_breadcrumbs(); ?>
		<?php if ( $kp_args['eyebrow'] ) : ?>
			<p class="eyebrow"><?php echo esc_html( $kp_args['eyebrow'] ); ?></p>
		<?php endif; ?>
		<h1 class="page-header__title"><?php echo esc_html( $kp_args['title'] ); ?></h1>
		<?php if ( $kp_args['description'] ) : ?>
			<div class="page-header__desc"><?php echo wp_kses_post( $kp_args['description'] ); ?></div>
		<?php endif; ?>
		<?php if ( $kp_args['filter'] ) : ?>
			<?php kp_category_filter(); ?>
		<?php endif; ?>
	</div>
</header>
