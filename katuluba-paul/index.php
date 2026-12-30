<?php
/**
 * Fallback template and blog listing.
 *
 * @package Katuluba_Paul
 */

get_header();

if ( is_home() && ! is_front_page() ) {
	$kp_title = kp_blog_title();
	$kp_desc  = __( 'Essays, tutorials, and research notes on cloud, security, and AI.', 'katuluba-paul' );
} elseif ( is_home() ) {
	$kp_title = __( 'Articles', 'katuluba-paul' );
	$kp_desc  = __( 'Essays, tutorials, and research notes on cloud, security, and AI.', 'katuluba-paul' );
} else {
	$kp_title = get_the_archive_title();
	$kp_desc  = get_the_archive_description();
}

get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'     => __( 'Writing', 'katuluba-paul' ),
		'title'       => $kp_title,
		'description' => $kp_desc,
		'filter'      => true,
	)
);
?>

<section class="section section--tight">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card' );
				}
				?>
			</div>
			<?php kp_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php
get_template_part( 'template-parts/newsletter' );
get_footer();
