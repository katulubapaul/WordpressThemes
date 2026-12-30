<?php
/**
 * Template Name: Contact
 *
 * @package Nkora
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-header">
		<div class="container container--narrowish">
			<?php nkora_breadcrumbs(); ?>
			<p class="eyebrow"><?php esc_html_e( 'Contact', 'nkora' ); ?></p>
			<h1 class="page-header__title"><?php the_title(); ?></h1>
			<p class="page-header__desc">
				<?php
				if ( has_excerpt() ) {
					echo esc_html( get_the_excerpt() );
				} elseif ( nkora_opt( 'contact_intro' ) ) {
					echo esc_html( nkora_opt( 'contact_intro' ) );
				} else {
					esc_html_e( 'Send a message using the form below and you will get a reply as soon as possible.', 'nkora' );
				}
				?>
			</p>
		</div>
	</header>

	<section class="section section--tight">
		<div class="container">
			<div class="contact">
				<div class="contact__form" id="contact-form">
					<?php
					nkora_form_notice(
						'nkora_contact',
						array(
							'ok'      => array( 'success', __( 'Thank you. Your message has been sent.', 'nkora' ) ),
							'invalid' => array( 'error', __( 'Please fill in your name, a valid email, and a message of at least 10 characters.', 'nkora' ) ),
							'wait'    => array( 'error', __( 'Please wait a minute before sending another message.', 'nkora' ) ),
							'failed'  => array( 'error', __( 'The message could not be sent. Please try again later.', 'nkora' ) ),
							'error'   => array( 'error', __( 'Something went wrong. Please reload the page and try again.', 'nkora' ) ),
						)
					);
					?>
					<form action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>" method="post" class="form">
						<input type="hidden" name="action" value="nkora_contact">
						<?php wp_nonce_field( 'nkora_contact', 'nkora_contact_nonce', false ); ?>
						<div class="hp" aria-hidden="true"><label>Website <input type="text" name="nkora_website" tabindex="-1" autocomplete="off"></label></div>

						<div class="field">
							<label for="nkora_name"><?php esc_html_e( 'Name', 'nkora' ); ?></label>
							<input class="input" type="text" id="nkora_name" name="nkora_name" required maxlength="100" autocomplete="name">
						</div>
						<div class="field">
							<label for="nkora_email"><?php esc_html_e( 'Email', 'nkora' ); ?></label>
							<input class="input" type="email" id="nkora_email" name="nkora_email" required autocomplete="email">
						</div>
						<div class="field">
							<label for="nkora_subject"><?php esc_html_e( 'Subject', 'nkora' ); ?></label>
							<input class="input" type="text" id="nkora_subject" name="nkora_subject" maxlength="150">
						</div>
						<div class="field">
							<label for="nkora_message"><?php esc_html_e( 'Message', 'nkora' ); ?></label>
							<textarea class="input" id="nkora_message" name="nkora_message" rows="7" required minlength="10" maxlength="5000"></textarea>
						</div>
						<button type="submit" class="btn"><?php esc_html_e( 'Send message', 'nkora' ); ?></button>
					</form>
				</div>

				<aside class="contact__side">
					<?php if ( '' !== trim( get_the_content() ) ) : ?>
						<div class="prose entry-content"><?php the_content(); ?></div>
					<?php endif; ?>
					<?php if ( nkora_contact_email( false ) ) : ?>
						<h2 class="contact__heading"><?php esc_html_e( 'Email', 'nkora' ); ?></h2>
						<p><a href="<?php echo esc_url( 'mailto:' . antispambot( nkora_contact_email( false ) ) ); ?>"><?php echo esc_html( antispambot( nkora_contact_email( false ) ) ); ?></a></p>
					<?php endif; ?>
					<h2 class="contact__heading"><?php esc_html_e( 'Elsewhere', 'nkora' ); ?></h2>
					<?php nkora_social_links(); ?>
				</aside>
			</div>
		</div>
	</section>
	<?php
endwhile;

get_footer();
