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

$nkora_type = isset( $args['type'] ) && 'terms' === $args['type'] ? 'terms' : 'privacy';
$nkora_site = get_bloginfo( 'name' );
$nkora_mail = nkora_contact_email( false );
$nkora_cpg  = get_page_by_path( 'contact' );
$nkora_has  = '' !== trim( wp_strip_all_tags( get_the_content() ) );

if ( 'privacy' === $nkora_type ) {
	$nkora_sections = array(
		__( 'Information collected', 'nkora' ) => __( 'This website collects only what you choose to submit: your name, email address, and message when you use the contact form, your email address when you subscribe to the newsletter, and your name, email, and comment when you comment on an article. Standard server logs may record your IP address and browser details for security and diagnostics.', 'nkora' ),
		__( 'How information is used', 'nkora' ) => __( 'Messages are used to reply to you. Newsletter addresses are used only to send the newsletter. Comments are published according to the moderation settings of this site. Data is not sold to third parties.', 'nkora' ),
		__( 'Cookies and local storage', 'nkora' ) => __( 'The theme stores your light or dark mode preference in your browser’s local storage. WordPress may set cookies when you comment or log in. Plugins added to this site may set additional cookies.', 'nkora' ),
		__( 'Third-party services', 'nkora' ) => __( 'If the newsletter is delivered through an email provider, your address is processed by that provider under its own privacy policy. Share buttons open the respective social networks only when you click them.', 'nkora' ),
		__( 'Your rights', 'nkora' ) => __( 'You can ask to access, correct, or delete the personal data held about you, or unsubscribe from the newsletter at any time, by getting in touch using the details below.', 'nkora' ),
	);
	$nkora_note     = __( 'This is starter text. Review it, adapt it to the plugins and services you use, and have it checked for the laws that apply to you before relying on it.', 'nkora' );
} else {
	$nkora_sections = array(
		__( 'Acceptance of terms', 'nkora' ) => __( 'By accessing this website you agree to these terms. If you do not agree, please do not use the site.', 'nkora' ),
		__( 'Content and intellectual property', 'nkora' ) => __( 'Articles and images are the work of the site owner unless stated otherwise. You may quote short excerpts with a link to the original article. Reproducing complete articles requires written permission.', 'nkora' ),
		__( 'No professional advice', 'nkora' ) => __( 'Content is provided for education and information. Guidance in articles may not suit your situation. Seek qualified advice before making important personal, technical, or business decisions based on it.', 'nkora' ),
		__( 'Comments and conduct', 'nkora' ) => __( 'Comments must be lawful and respectful. Spam, abuse, and promotional content may be removed without notice.', 'nkora' ),
		__( 'Links to other sites', 'nkora' ) => __( 'Articles may link to external sites. They are outside the control of this website and are used at your own risk.', 'nkora' ),
		__( 'Limitation of liability', 'nkora' ) => __( 'The site and its content are provided “as is” without warranties of any kind. To the extent permitted by law, the owner is not liable for losses arising from use of the site or reliance on its content.', 'nkora' ),
		__( 'Changes', 'nkora' ) => __( 'These terms may be updated from time to time. The date of the last update appears on this page.', 'nkora' ),
	);
	$nkora_note     = __( 'This is starter text. Review it and have it checked for the laws that apply to you before relying on it.', 'nkora' );
}
?>
<article <?php post_class( 'page-article page-article--legal' ); ?> id="post-<?php the_ID(); ?>">
	<header class="page-header">
		<div class="container container--narrowish">
			<?php nkora_breadcrumbs(); ?>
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
			<?php if ( $nkora_has ) : ?>
				<?php the_content(); ?>
			<?php else : ?>
				<?php if ( current_user_can( 'edit_pages' ) ) : ?>
					<p class="notice notice--info"><?php echo esc_html( $nkora_note ); ?> <?php esc_html_e( 'Add content to this page in the editor to replace it. This notice is visible to editors only.', 'nkora' ); ?></p>
				<?php endif; ?>
				<?php foreach ( $nkora_sections as $nkora_heading => $nkora_text ) : ?>
					<h2><?php echo esc_html( $nkora_heading ); ?></h2>
					<p><?php echo esc_html( $nkora_text ); ?></p>
				<?php endforeach; ?>
				<?php
				// Only a public contact email or contact page is shown, never the private admin email.
				if ( $nkora_mail ) {
					$nkora_reach = '<a href="' . esc_url( 'mailto:' . antispambot( $nkora_mail ) ) . '">' . esc_html( antispambot( $nkora_mail ) ) . '</a>';
				} elseif ( $nkora_cpg && 'publish' === $nkora_cpg->post_status ) {
					$nkora_reach = '<a href="' . esc_url( get_permalink( $nkora_cpg ) ) . '">' . esc_html__( 'the contact page', 'nkora' ) . '</a>';
				} else {
					$nkora_reach = '';
				}
				?>
				<?php if ( $nkora_reach ) : ?>
					<h2><?php esc_html_e( 'Contact', 'nkora' ); ?></h2>
					<p>
						<?php
						/* translators: 1: site name, 2: email address or link to the contact page. */
						printf( esc_html__( 'Questions about %1$s can be sent through %2$s.', 'nkora' ), esc_html( $nkora_site ), $nkora_reach ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts above.
						?>
					</p>
				<?php endif; ?>
			<?php endif; ?>
		</div>
	</div>
</article>
