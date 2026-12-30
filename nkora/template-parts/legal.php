<?php
/**
 * Legal page layout. Shows the page content, or starter text when the page is empty.
 *
 * Args: type (privacy|terms).
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kp_type = isset( $args['type'] ) && 'terms' === $args['type'] ? 'terms' : 'privacy';
$kp_site = get_bloginfo( 'name' );
$kp_mail = kp_contact_email();
$kp_has  = '' !== trim( wp_strip_all_tags( get_the_content() ) );

if ( 'privacy' === $kp_type ) {
	$kp_sections = array(
		__( 'Information collected', 'nkora' ) => __( 'This website collects only what you choose to submit: your name, email address, and message when you use the contact form, your email address when you subscribe to the newsletter, and your name, email, and comment when you comment on an article. Standard server logs may record your IP address and browser details for security and diagnostics.', 'nkora' ),
		__( 'How information is used', 'nkora' ) => __( 'Messages are used to reply to you. Newsletter addresses are used only to send the newsletter. Comments are published according to the moderation settings of this site. Data is not sold to third parties.', 'nkora' ),
		__( 'Cookies and local storage', 'nkora' ) => __( 'The theme stores your light or dark mode preference in your browser’s local storage. WordPress may set cookies when you comment or log in. Plugins added to this site may set additional cookies.', 'nkora' ),
		__( 'Third-party services', 'nkora' ) => __( 'If the newsletter is delivered through an email provider, your address is processed by that provider under its own privacy policy. Share buttons open the respective social networks only when you click them.', 'nkora' ),
		__( 'Your rights', 'nkora' ) => __( 'You can ask to access, correct, or delete the personal data held about you, or unsubscribe from the newsletter at any time, by getting in touch using the details below.', 'nkora' ),
	);
	$kp_note     = __( 'This is starter text. Review it, adapt it to the plugins and services you use, and have it checked for the laws that apply to you before relying on it.', 'nkora' );
} else {
	$kp_sections = array(
		__( 'Acceptance of terms', 'nkora' ) => __( 'By accessing this website you agree to these terms. If you do not agree, please do not use the site.', 'nkora' ),
		__( 'Content and intellectual property', 'nkora' ) => __( 'Articles, images, and code samples are the work of the site owner unless stated otherwise. You may quote short excerpts with a link to the original article. Reproducing complete articles requires written permission. Code samples may be used in your own projects unless a license says otherwise.', 'nkora' ),
		__( 'No professional advice', 'nkora' ) => __( 'Content is provided for education and information. Technical, security, and cloud guidance may not suit your environment. Test everything in a safe setting and seek qualified advice before making production or business decisions.', 'nkora' ),
		__( 'Comments and conduct', 'nkora' ) => __( 'Comments must be lawful and respectful. Spam, abuse, and promotional content may be removed without notice.', 'nkora' ),
		__( 'Links to other sites', 'nkora' ) => __( 'Articles may link to external sites. They are outside the control of this website and are used at your own risk.', 'nkora' ),
		__( 'Limitation of liability', 'nkora' ) => __( 'The site and its content are provided “as is” without warranties of any kind. To the extent permitted by law, the owner is not liable for losses arising from use of the site or reliance on its content.', 'nkora' ),
		__( 'Changes', 'nkora' ) => __( 'These terms may be updated from time to time. The date of the last update appears on this page.', 'nkora' ),
	);
	$kp_note     = __( 'This is starter text. Review it and have it checked for the laws that apply to you before relying on it.', 'nkora' );
}
?>
<article <?php post_class( 'page-article page-article--legal' ); ?> id="post-<?php the_ID(); ?>">
	<header class="page-header">
		<div class="container container--narrowish">
			<?php kp_breadcrumbs(); ?>
			<p class="eyebrow"><?php esc_html_e( 'Legal', 'nkora' ); ?></p>
			<h1 class="page-header__title"><?php the_title(); ?></h1>
			<p class="page-header__desc">
				<?php
				/* translators: %s: date. */
				printf( esc_html__( 'Last updated %s', 'nkora' ), esc_html( get_the_modified_date() ) );
				?>
			</p>
		</div>
	</header>
	<div class="container container--narrow">
		<div class="prose entry-content">
			<?php if ( $kp_has ) : ?>
				<?php the_content(); ?>
			<?php else : ?>
				<?php if ( current_user_can( 'edit_pages' ) ) : ?>
					<p class="notice notice--info"><?php echo esc_html( $kp_note ); ?> <?php esc_html_e( 'Add content to this page in the editor to replace it. This notice is visible to editors only.', 'nkora' ); ?></p>
				<?php endif; ?>
				<?php foreach ( $kp_sections as $kp_heading => $kp_text ) : ?>
					<h2><?php echo esc_html( $kp_heading ); ?></h2>
					<p><?php echo esc_html( $kp_text ); ?></p>
				<?php endforeach; ?>
				<h2><?php esc_html_e( 'Contact', 'nkora' ); ?></h2>
				<p>
					<?php
					/* translators: 1: site name, 2: email address. */
					printf( esc_html__( 'Questions about %1$s can be sent to %2$s.', 'nkora' ), esc_html( $kp_site ), '<a href="' . esc_url( 'mailto:' . antispambot( $kp_mail ) ) . '">' . esc_html( antispambot( $kp_mail ) ) . '</a>' );
					?>
				</p>
			<?php endif; ?>
		</div>
	</div>
</article>
