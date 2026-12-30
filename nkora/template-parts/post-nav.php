<?php
/**
 * Previous and next article navigation.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nkora_prev = get_previous_post();
$nkora_next = get_next_post();
if ( ! $nkora_prev && ! $nkora_next ) {
	return;
}
?>
<nav class="post-nav" aria-label="<?php esc_attr_e( 'More articles', 'nkora' ); ?>">
	<div class="container">
		<div class="post-nav__grid">
			<?php if ( $nkora_prev ) : ?>
				<a class="post-nav__item post-nav__item--prev" href="<?php echo esc_url( get_permalink( $nkora_prev ) ); ?>" rel="prev">
					<span class="post-nav__label"><?php echo nkora_icon( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Previous article', 'nkora' ); ?></span>
					<span class="post-nav__title"><?php echo esc_html( get_the_title( $nkora_prev ) ); ?></span>
				</a>
			<?php else : ?>
				<span></span>
			<?php endif; ?>
			<?php if ( $nkora_next ) : ?>
				<a class="post-nav__item post-nav__item--next" href="<?php echo esc_url( get_permalink( $nkora_next ) ); ?>" rel="next">
					<span class="post-nav__label"><?php esc_html_e( 'Next article', 'nkora' ); ?> <?php echo nkora_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="post-nav__title"><?php echo esc_html( get_the_title( $nkora_next ) ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</nav>
