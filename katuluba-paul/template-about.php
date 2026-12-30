<?php
/**
 * Template Name: About / Author
 *
 * @package Katuluba_Paul
 */

get_header();

$kp_photo     = (int) kp_opt( 'author_photo' );
$kp_expertise = array_filter( array_map( 'trim', explode( "\n", kp_opt( 'author_expertise' ) ) ) );
$kp_contact   = get_page_by_path( 'contact' );

$kp_latest = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 3,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

while ( have_posts() ) :
	the_post();
	?>
	<header class="page-header about-head">
		<div class="container">
			<?php kp_breadcrumbs(); ?>
			<div class="about-head__grid">
				<div class="about-head__copy">
					<p class="eyebrow"><?php echo esc_html( kp_opt( 'author_role' ) ); ?></p>
					<h1 class="page-header__title"><?php echo esc_html( kp_opt( 'author_name' ) ); ?></h1>
					<p class="about-head__bio"><?php echo esc_html( kp_opt( 'author_bio' ) ); ?></p>
					<div class="about-head__actions">
						<?php if ( $kp_contact && 'publish' === $kp_contact->post_status ) : ?>
							<a class="btn" href="<?php echo esc_url( get_permalink( $kp_contact ) ); ?>"><?php esc_html_e( 'Get in touch', 'katuluba-paul' ); ?></a>
						<?php endif; ?>
						<?php kp_social_links(); ?>
					</div>
				</div>
				<div class="about-head__photo">
					<?php
					if ( $kp_photo ) {
						echo wp_get_attachment_image( $kp_photo, 'kp-card', false, array( 'class' => 'kp-img', 'alt' => kp_opt( 'author_name' ) ) );
					} elseif ( has_post_thumbnail() ) {
						the_post_thumbnail( 'kp-card', array( 'class' => 'kp-img' ) );
					} else {
						echo kp_placeholder( 7 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</div>
	</header>

	<?php if ( $kp_expertise ) : ?>
		<section class="section section--alt" aria-labelledby="expertise-title">
			<div class="container">
				<div class="section__head">
					<h2 class="section__title" id="expertise-title"><?php esc_html_e( 'Areas of expertise', 'katuluba-paul' ); ?></h2>
				</div>
				<ul class="expertise">
					<?php foreach ( $kp_expertise as $kp_item ) : ?>
						<li class="expertise__item"><?php echo kp_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $kp_item ); ?></span></li>
					<?php endforeach; ?>
				</ul>
			</div>
		</section>
	<?php endif; ?>

	<?php if ( '' !== trim( get_the_content() ) ) : ?>
		<section class="section">
			<div class="container container--narrow">
				<div class="prose entry-content"><?php the_content(); ?></div>
			</div>
		</section>
	<?php endif; ?>
<?php endwhile; ?>

<?php if ( $kp_latest->have_posts() ) : ?>
	<section class="section" aria-labelledby="about-latest">
		<div class="container">
			<div class="section__head">
				<h2 class="section__title" id="about-latest"><?php esc_html_e( 'Latest articles', 'katuluba-paul' ); ?></h2>
				<a class="link-arrow" href="<?php echo esc_url( kp_blog_url() ); ?>"><?php esc_html_e( 'All articles', 'katuluba-paul' ); ?> <?php echo kp_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
			<div class="grid grid--3">
				<?php
				while ( $kp_latest->have_posts() ) {
					$kp_latest->the_post();
					get_template_part( 'template-parts/card' );
				}
				wp_reset_postdata();
				?>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
get_template_part( 'template-parts/newsletter' );
get_footer();
