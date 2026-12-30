<?php
/**
 * Previous and next article navigation.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kp_prev = get_previous_post();
$kp_next = get_next_post();
if ( ! $kp_prev && ! $kp_next ) {
	return;
}
?>
<nav class="post-nav" aria-label="<?php esc_attr_e( 'More articles', 'katuluba-paul' ); ?>">
	<div class="container">
		<div class="post-nav__grid">
			<?php if ( $kp_prev ) : ?>
				<a class="post-nav__item post-nav__item--prev" href="<?php echo esc_url( get_permalink( $kp_prev ) ); ?>" rel="prev">
					<span class="post-nav__label"><?php echo kp_icon( 'arrow-left' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?> <?php esc_html_e( 'Previous article', 'katuluba-paul' ); ?></span>
					<span class="post-nav__title"><?php echo esc_html( get_the_title( $kp_prev ) ); ?></span>
				</a>
			<?php else : ?>
				<span></span>
			<?php endif; ?>
			<?php if ( $kp_next ) : ?>
				<a class="post-nav__item post-nav__item--next" href="<?php echo esc_url( get_permalink( $kp_next ) ); ?>" rel="next">
					<span class="post-nav__label"><?php esc_html_e( 'Next article', 'katuluba-paul' ); ?> <?php echo kp_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
					<span class="post-nav__title"><?php echo esc_html( get_the_title( $kp_next ) ); ?></span>
				</a>
			<?php endif; ?>
		</div>
	</div>
</nav>
