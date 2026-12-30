<?php
/**
 * Template Name: Contact
 *
 * @package Katuluba_Paul
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-header">
		<div class="container container--narrowish">
			<?php kp_breadcrumbs(); ?>
			<p class="eyebrow"><?php esc_html_e( 'Contact', 'katuluba-paul' ); ?></p>
			<h1 class="page-header__title"><?php the_title(); ?></h1>
			<p class="page-header__desc"><?php esc_html_e( 'Questions, speaking invitations, collaboration, or feedback on an article. Send a message and I will reply as soon as I can.', 'katuluba-paul' ); ?></p>
		</div>
	</header>

	<section class="section section--tight">
		<div class="container">
			<div class="contact">
				<div class="contact__form" id="contact-form">
					<?php
					kp_form_notice(
						'kp_contact',
						array(
							'ok'      => array( 'success', __( 'Thank you. Your message has been sent.', 'katuluba-paul' ) ),
							'invalid' => array( 'error', __( 'Please fill in your name, a valid email, and a message of at least 10 characters.', 'katuluba-paul' ) ),
							'wait'    => array( 'error', __( 'Please wait a minute before sending another message.', 'katuluba-paul' ) ),
							'failed'  => array( 'error', __( 'The message could not be sent. Please try again later.', 'katuluba-paul' ) ),
							'error'   => array( 'error', __( 'Something went wrong. Please reload the page and try again.', 'katuluba-paul' ) ),
						)
					);
					?>
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="form">
						<input type="hidden" name="action" value="kp_contact">
						<?php wp_nonce_field( 'kp_contact', 'kp_contact_nonce', false ); ?>
						<div class="hp" aria-hidden="true"><label>Website <input type="text" name="kp_website" tabindex="-1" autocomplete="off"></label></div>

						<div class="field">
							<label for="kp_name"><?php esc_html_e( 'Name', 'katuluba-paul' ); ?></label>
							<input class="input" type="text" id="kp_name" name="kp_name" required maxlength="100" autocomplete="name">
						</div>
						<div class="field">
							<label for="kp_email"><?php esc_html_e( 'Email', 'katuluba-paul' ); ?></label>
							<input class="input" type="email" id="kp_email" name="kp_email" required autocomplete="email">
						</div>
						<div class="field">
							<label for="kp_subject"><?php esc_html_e( 'Subject', 'katuluba-paul' ); ?></label>
							<input class="input" type="text" id="kp_subject" name="kp_subject" maxlength="150">
						</div>
						<div class="field">
							<label for="kp_message"><?php esc_html_e( 'Message', 'katuluba-paul' ); ?></label>
							<textarea class="input" id="kp_message" name="kp_message" rows="7" required minlength="10" maxlength="5000"></textarea>
						</div>
						<button type="submit" class="btn"><?php esc_html_e( 'Send message', 'katuluba-paul' ); ?></button>
					</form>
				</div>

				<aside class="contact__side">
					<?php if ( '' !== trim( get_the_content() ) ) : ?>
						<div class="prose entry-content"><?php the_content(); ?></div>
					<?php endif; ?>
					<?php if ( kp_contact_email( false ) ) : ?>
						<h2 class="contact__heading"><?php esc_html_e( 'Email', 'katuluba-paul' ); ?></h2>
						<p><a href="<?php echo esc_url( 'mailto:' . antispambot( kp_contact_email( false ) ) ); ?>"><?php echo esc_html( antispambot( kp_contact_email( false ) ) ); ?></a></p>
					<?php endif; ?>
					<h2 class="contact__heading"><?php esc_html_e( 'Elsewhere', 'katuluba-paul' ); ?></h2>
					<?php kp_social_links(); ?>
				</aside>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
