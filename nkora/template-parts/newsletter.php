<?php
/**
 * Newsletter sign-up section. Works with an external provider or stores sign-ups locally.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kp_action   = esc_url( kp_opt( 'newsletter_action' ), array( 'https', 'http' ) );
$kp_external = '' !== $kp_action;
$kp_field    = $kp_external ? kp_opt( 'newsletter_field' ) : 'email';
$kp_id       = wp_unique_id( 'nl-email-' );
?>
<section class="newsletter" id="newsletter" aria-labelledby="newsletter-title">
	<div class="container">
		<div class="newsletter__inner">
			<div class="newsletter__copy">
				<p class="eyebrow"><?php esc_html_e( 'Newsletter', 'nkora' ); ?></p>
				<h2 class="newsletter__title" id="newsletter-title"><?php echo esc_html( kp_opt( 'newsletter_title' ) ); ?></h2>
				<p><?php echo esc_html( kp_opt( 'newsletter_text' ) ); ?></p>
			</div>
			<div class="newsletter__form">
				<?php
				kp_form_notice(
					'kp_nl',
					array(
						'ok'      => array( 'success', __( 'Thank you. You are on the list.', 'nkora' ) ),
						'invalid' => array( 'error', __( 'Please enter a valid email address.', 'nkora' ) ),
						'wait'    => array( 'error', __( 'Please wait a moment before trying again.', 'nkora' ) ),
						'error'   => array( 'error', __( 'Something went wrong. Please reload the page and try again.', 'nkora' ) ),
					)
				);
				?>
				<?php if ( $kp_external ) : ?>
					<form class="inline-form" action="<?php echo esc_url( $kp_action ); ?>" method="post" target="_blank" rel="noopener">
				<?php else : ?>
					<form class="inline-form" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post">
						<input type="hidden" name="action" value="kp_newsletter">
						<?php wp_nonce_field( 'kp_newsletter', 'kp_nl_nonce', false ); ?>
						<div class="hp" aria-hidden="true"><label>Website <input type="text" name="kp_website" tabindex="-1" autocomplete="off"></label></div>
				<?php endif; ?>
					<label class="screen-reader-text" for="<?php echo esc_attr( $kp_id ); ?>"><?php esc_html_e( 'Email address', 'nkora' ); ?></label>
					<input class="input" type="email" id="<?php echo esc_attr( $kp_id ); ?>" name="<?php echo esc_attr( $kp_field ); ?>" placeholder="<?php esc_attr_e( 'you@example.com', 'nkora' ); ?>" required autocomplete="email">
					<button class="btn" type="submit"><?php echo esc_html( kp_opt( 'newsletter_button' ) ); ?></button>
				</form>
				<p class="form-note">
					<?php
					esc_html_e( 'By subscribing you agree to receive occasional emails. Unsubscribe at any time.', 'nkora' );
					$kp_privacy = (int) get_option( 'wp_page_for_privacy_policy' );
					if ( $kp_privacy && 'publish' === get_post_status( $kp_privacy ) ) {
						echo ' <a href="' . esc_url( get_permalink( $kp_privacy ) ) . '">' . esc_html__( 'Privacy policy', 'nkora' ) . '</a>.';
					}
					?>
				</p>
			</div>
		</div>
	</div>
</section>
