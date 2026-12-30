<?php
/**
 * Article card.
 *
 * Args: variant (default|featured|row|compact|numbered), eager (bool), number (int).
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nkora_args    = wp_parse_args(
	isset( $args ) ? $args : array(),
	array(
		'variant' => 'default',
		'eager'   => false,
		'number'  => 0,
	)
);
$nkora_variant = sanitize_html_class( $nkora_args['variant'] );
$nkora_format  = nkora_format_label();
?>
<article <?php post_class( 'card card--' . $nkora_variant ); ?>>
	<?php if ( 'compact' !== $nkora_variant && 'numbered' !== $nkora_variant ) : ?>
		<a class="card__media" href="<?php the_permalink(); ?>" tabindex="-1" aria-hidden="true">
			<?php nkora_post_image( 'featured' === $nkora_variant ? 'nkora-hero' : 'nkora-card', (bool) $nkora_args['eager'] ); ?>
			<?php if ( $nkora_format ) : ?>
				<span class="badge"><?php echo esc_html( $nkora_format ); ?></span>
			<?php endif; ?>
		</a>
	<?php endif; ?>

	<div class="card__body">
		<?php if ( 'numbered' === $nkora_variant ) : ?>
			<span class="card__number" aria-hidden="true"><?php echo esc_html( str_pad( (string) (int) $nkora_args['number'], 2, '0', STR_PAD_LEFT ) ); ?></span>
		<?php endif; ?>
		<div class="card__text">
			<?php nkora_category_label(); ?>
			<?php if ( 'featured' === $nkora_variant ) : ?>
				<h2 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h2>
			<?php else : ?>
				<h3 class="card__title"><a href="<?php the_permalink(); ?>"><?php the_title(); ?></a></h3>
			<?php endif; ?>
			<?php if ( 'compact' !== $nkora_variant && 'numbered' !== $nkora_variant ) : ?>
				<p class="card__excerpt"><?php echo esc_html( get_the_excerpt() ); ?></p>
			<?php endif; ?>
			<?php nkora_entry_meta(); ?>
		</div>
	</div>
</article>
