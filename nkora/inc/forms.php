<?php
/**
 * Newsletter and contact form handlers, plus the subscriber list in wp-admin.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Redirect back to the form page with a status flag.
 *
 * @param string $param  Query arg name.
 * @param string $status Status value.
 * @param string $anchor Fragment without #.
 */
function nkora_form_redirect( $param, $status, $anchor ) {
	$referer = wp_get_referer();
	$url     = $referer ? $referer : home_url( '/' );
	$url     = strtok( $url, '#' );
	$url     = remove_query_arg( array( 'nkora_nl', 'nkora_contact' ), $url );
	$url     = add_query_arg( $param, $status, $url ) . '#' . $anchor;
	wp_safe_redirect( $url );
	exit;
}

/**
 * Simple per-visitor throttle.
 *
 * @param string $action  Action key.
 * @param int    $seconds Window.
 * @return bool True when the request is allowed.
 */
function nkora_throttle( $action, $seconds ) {
	$ip  = isset( $_SERVER['REMOTE_ADDR'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REMOTE_ADDR'] ) ) : 'unknown';
	$key = 'nkora_rl_' . md5( $action . '|' . $ip );
	if ( get_transient( $key ) ) {
		return false;
	}
	set_transient( $key, 1, $seconds );
	return true;
}

/**
 * Handle a newsletter sign-up stored locally.
 */
function nkora_handle_newsletter() {
	$nonce = isset( $_POST['nkora_nl_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nkora_nl_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'nkora_newsletter' ) ) {
		nkora_form_redirect( 'nkora_nl', 'error', 'newsletter' );
	}

	// Honeypot: bots fill hidden fields. Pretend success.
	if ( ! empty( $_POST['nkora_website'] ) ) {
		nkora_form_redirect( 'nkora_nl', 'ok', 'newsletter' );
	}

	$email = isset( $_POST['email'] ) ? sanitize_email( wp_unslash( $_POST['email'] ) ) : '';
	if ( ! is_email( $email ) ) {
		nkora_form_redirect( 'nkora_nl', 'invalid', 'newsletter' );
	}
	if ( ! nkora_throttle( 'newsletter', 20 ) ) {
		nkora_form_redirect( 'nkora_nl', 'wait', 'newsletter' );
	}

	$subs = get_option( 'nkora_subscribers', array() );
	$subs = is_array( $subs ) ? $subs : array();
	$key  = strtolower( $email );

	if ( isset( $subs[ $key ] ) ) {
		nkora_form_redirect( 'nkora_nl', 'ok', 'newsletter' );
	}

	$subs[ $key ] = time();
	update_option( 'nkora_subscribers', $subs, false );

	/**
	 * Fires after a visitor subscribes. Hook your email provider here.
	 *
	 * @param string $email Subscriber email.
	 */
	do_action( 'nkora_newsletter_subscribed', $email );

	nkora_form_redirect( 'nkora_nl', 'ok', 'newsletter' );
}
add_action( 'admin_post_nopriv_nkora_newsletter', 'nkora_handle_newsletter' );
add_action( 'admin_post_nkora_newsletter', 'nkora_handle_newsletter' );

/**
 * Handle the contact form.
 */
function nkora_handle_contact() {
	$nonce = isset( $_POST['nkora_contact_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['nkora_contact_nonce'] ) ) : '';
	if ( ! wp_verify_nonce( $nonce, 'nkora_contact' ) ) {
		nkora_form_redirect( 'nkora_contact', 'error', 'contact-form' );
	}
	if ( ! empty( $_POST['nkora_website'] ) ) {
		nkora_form_redirect( 'nkora_contact', 'ok', 'contact-form' );
	}

	$name    = isset( $_POST['nkora_name'] ) ? sanitize_text_field( wp_unslash( $_POST['nkora_name'] ) ) : '';
	$email   = isset( $_POST['nkora_email'] ) ? sanitize_email( wp_unslash( $_POST['nkora_email'] ) ) : '';
	$subject = isset( $_POST['nkora_subject'] ) ? sanitize_text_field( wp_unslash( $_POST['nkora_subject'] ) ) : '';
	$message = isset( $_POST['nkora_message'] ) ? sanitize_textarea_field( wp_unslash( $_POST['nkora_message'] ) ) : '';

	$name    = mb_substr( $name, 0, 100 );
	$subject = mb_substr( $subject, 0, 150 );
	$message = mb_substr( $message, 0, 5000 );

	if ( '' === $name || ! is_email( $email ) || mb_strlen( $message ) < 10 ) {
		nkora_form_redirect( 'nkora_contact', 'invalid', 'contact-form' );
	}
	if ( ! nkora_throttle( 'contact', 60 ) ) {
		nkora_form_redirect( 'nkora_contact', 'wait', 'contact-form' );
	}

	$site    = wp_specialchars_decode( get_bloginfo( 'name' ), ENT_QUOTES );
	$subject = '' === $subject ? __( 'New message', 'nkora' ) : $subject;
	/* translators: 1: site name, 2: subject. */
	$title   = sprintf( __( '[%1$s] %2$s', 'nkora' ), $site, $subject );
	$body    = sprintf( "%s <%s>\n\n%s\n", $name, $email, $message );
	$headers = array( 'Reply-To: ' . str_replace( array( "\r", "\n", ',', '<', '>' ), '', $name ) . ' <' . $email . '>' );

	$sent = wp_mail( nkora_contact_email(), $title, $body, $headers );

	nkora_form_redirect( 'nkora_contact', $sent ? 'ok' : 'failed', 'contact-form' );
}
add_action( 'admin_post_nopriv_nkora_contact', 'nkora_handle_contact' );
add_action( 'admin_post_nkora_contact', 'nkora_handle_contact' );

/**
 * Print a status notice for a form.
 *
 * @param string $param    Query arg.
 * @param array  $messages Map of status => array( class, message ).
 */
function nkora_form_notice( $param, $messages ) {
	// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- Display only, whitelisted below.
	$status = isset( $_GET[ $param ] ) ? sanitize_key( wp_unslash( $_GET[ $param ] ) ) : '';
	if ( '' === $status || ! isset( $messages[ $status ] ) ) {
		return;
	}
	printf(
		'<p class="notice notice--%s" role="status">%s</p>',
		esc_attr( $messages[ $status ][0] ),
		esc_html( $messages[ $status ][1] )
	);
}

/**
 * Admin page: newsletter subscribers.
 */
function nkora_admin_menu() {
	add_management_page(
		__( 'Newsletter subscribers', 'nkora' ),
		__( 'Newsletter subscribers', 'nkora' ),
		'manage_options',
		'nkora-subscribers',
		'nkora_subscribers_page'
	);
}
add_action( 'admin_menu', 'nkora_admin_menu' );

/**
 * Render the subscriber list.
 */
function nkora_subscribers_page() {
	if ( ! current_user_can( 'manage_options' ) ) {
		return;
	}
	$subs = get_option( 'nkora_subscribers', array() );
	$subs = is_array( $subs ) ? $subs : array();
	arsort( $subs );
	$export = wp_nonce_url( admin_url( 'admin-post.php?action=nkora_export_subscribers' ), 'nkora_export_subscribers' );
	?>
	<div class="wrap">
		<h1><?php esc_html_e( 'Newsletter subscribers', 'nkora' ); ?></h1>
		<p><?php esc_html_e( 'Sign-ups collected by the theme form when no external form action is set.', 'nkora' ); ?></p>
		<?php if ( $subs ) : ?>
			<p><a class="button button-primary" href="<?php echo esc_url( $export ); ?>"><?php esc_html_e( 'Export CSV', 'nkora' ); ?></a></p>
			<table class="widefat striped" style="max-width:640px">
				<thead><tr><th><?php esc_html_e( 'Email', 'nkora' ); ?></th><th><?php esc_html_e( 'Subscribed', 'nkora' ); ?></th></tr></thead>
				<tbody>
				<?php foreach ( $subs as $email => $time ) : ?>
					<tr><td><?php echo esc_html( $email ); ?></td><td><?php echo esc_html( wp_date( get_option( 'date_format' ) . ' ' . get_option( 'time_format' ), (int) $time ) ); ?></td></tr>
				<?php endforeach; ?>
				</tbody>
			</table>
		<?php else : ?>
			<p><?php esc_html_e( 'No subscribers yet.', 'nkora' ); ?></p>
		<?php endif; ?>
	</div>
	<?php
}

/**
 * CSV export of subscribers.
 */
function nkora_export_subscribers() {
	if ( ! current_user_can( 'manage_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to do this.', 'nkora' ), 403 );
	}
	check_admin_referer( 'nkora_export_subscribers' );

	$subs = get_option( 'nkora_subscribers', array() );
	$subs = is_array( $subs ) ? $subs : array();

	nocache_headers();
	header( 'Content-Type: text/csv; charset=utf-8' );
	header( 'Content-Disposition: attachment; filename="subscribers-' . gmdate( 'Y-m-d' ) . '.csv"' );

	$out = fopen( 'php://output', 'w' );
	fputcsv( $out, array( 'email', 'subscribed_at' ) );
	foreach ( $subs as $email => $time ) {
		// Prevent spreadsheet formula injection.
		$cell = preg_match( '/^[=+\-@]/', $email ) ? "'" . $email : $email;
		fputcsv( $out, array( $cell, gmdate( 'c', (int) $time ) ) );
	}
	fclose( $out ); // phpcs:ignore WordPress.WP.AlternativeFunctions.file_system_operations_fclose
	exit;
}
add_action( 'admin_post_nkora_export_subscribers', 'nkora_export_subscribers' );
