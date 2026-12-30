<?php
/**
 * Article card.
 *
 * Args: variant (default|featured|row|compact|numbered), eager (bool), number (int).
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kp_args    = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'variant' => 'default',
		'eager'   => false,
		'number'  => 0,
	)
);
$kp_variant = sanitize_html_class( $kp_args['variant'] );
$kp_format  = kp_format_label();
?>
<article <?php post_class( 'card card--' . $kp_variant ); ?>>
	<?php if ( 'compact' !== $kp_variant && 'numbered' !== $kp_variant ) : ?>
		<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php kp_post_image( 'featured' === $kp_variant ? 'kp-hero' : 'kp-card', (bool) $kp_args['eager'] ); ?>
			<?php if ( $kp_format ) : ?>
				<span class="badge"><?php echo esc_html( $kp_format ); ?></span>
			<?php endif; ?>
		</a>
	<?php endif; ?>

	<div class="card__body">
		<?php if ( 'numbered' === $kp_variant ) : ?>
			<span class="card__number" aria-hidden="true"><?php echo esc_html( str_pad( (string) (int) $kp_args['number'], 2, '0', STR_PAD_LEFT ) ); ?></span>
		<?php endif; ?>
		<div class="card__text">
			<?php kp_category_label(); ?>
			<?php if ( 'featured' === $kp_variant ) : ?>
				<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php else : ?>
				<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<?php endif; ?>
			<?php if ( 'compact' !== $kp_variant && 'numbered' !== $kp_variant ) : ?>
				<p class="card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<?php kp_entry_meta(); ?>
		</div>
	</div>
</article>
