<?php
/**
 * Template Name: About / Author
 *
 * @package Nkora
 */

get_header();

$nkora_photo     = (int) nkora_opt( 'author_photo' );
$nkora_expertise = array_filter( array_map( 'trim', explode( "\n", nkora_opt( 'author_expertise' ) ) ) );
$nkora_contact   = get_page_by_path( 'contact' );

$nkora_latest = new WP_Query(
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
			<?php nkora_breadcrumbs(); ?>
			<div class="about-head__grid">
				<div class="about-head__copy">
					<?php if ( nkora_author( 'role' ) ) : ?>
						<p class="eyebrow"><?php echo esc_html( nkora_author( 'role' ) ); ?></p>
					<?php endif; ?>
					<h1 class="page-header__title"><?php echo esc_html( nkora_author( 'name' ) ); ?></h1>
					<?php if ( nkora_author( 'bio' ) ) : ?>
						<p class="about-head__bio"><?php echo esc_html( nkora_author( 'bio' ) ); ?></p>
					<?php endif; ?>
					<div class="about-head__actions">
						<?php if ( $nkora_contact && 'publish' === $nkora_contact->post_status ) : ?>
							<a class="btn" href="<?php echo esc_url( get_permalink( $nkora_contact ) ); ?>"><?php esc_html_e( 'Get in touch', 'nkora' ); ?></a>
						<?php endif; ?>
						<?php nkora_social_links(); ?>
					</div>
				</div>
				<div class="about-head__photo">
					<?php
					if ( $nkora_photo ) {
						echo wp_get_attachment_image( $nkora_photo, 'nkora-card', false, array( 'class' => 'nkora-img', 'alt' => nkora_author( 'name' ) ) );
					} elseif ( has_post_thumbnail() ) {
						the_post_thumbnail( 'nkora-card', array( 'class' => 'nkora-img' ) );
					} else {
						echo nkora_placeholder( 7 ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
					}
					?>
				</div>
			</div>
		</div>
	</header>

	<?php if ( $nkora_expertise ) : ?>
		<section class="section section--alt" aria-labelledby="expertise-title">
			<div class="container">
				<div class="section__head">
					<h2 class="section__title" id="expertise-title"><?php esc_html_e( 'Areas of expertise', 'nkora' ); ?></h2>
				</div>
				<ul class="expertise">
					<?php foreach ( $nkora_expertise as $nkora_item ) : ?>
						<li class="expertise__item"><?php echo nkora_icon( 'check' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?><span><?php echo esc_html( $nkora_item ); ?></span></li>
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

<?php if ( $nkora_latest->have_posts() ) : ?>
	<section class="section" aria-labelledby="about-latest">
		<div class="container">
			<div class="section__head">
				<h2 class="section__title" id="about-latest"><?php esc_html_e( 'Latest articles', 'nkora' ); ?></h2>
				<a class="link-arrow" href="<?php echo esc_url( nkora_blog_url() ); ?>"><?php esc_html_e( 'All articles', 'nkora' ); ?> <?php echo nkora_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			</div>
			<div class="grid grid--3">
				<?php
				while ( $nkora_latest->have_posts() ) {
					$nkora_latest->the_post();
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
