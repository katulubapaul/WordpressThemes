<?php
/**
 * Fallback template and blog listing.
 *
 * @package Nkora
 */

get_header();

if ( is_home() ) {
	// The posts page's excerpt is used as the intro; the site tagline is the fallback.
	$nkora_blog_id = (int) get_option( 'page_for_posts' );
	$nkora_title   = nkora_blog_title();
	$nkora_desc    = ( $nkora_blog_id && has_excerpt( $nkora_blog_id ) ) ? get_the_excerpt( $nkora_blog_id ) : get_bloginfo( 'description' );
} else {
	$nkora_title = get_the_archive_title();
	$nkora_desc  = get_the_archive_description();
}

get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'     => __( 'Writing', 'nkora' ),
		'title'       => $nkora_title,
		'description' => $nkora_desc,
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
			<?php nkora_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php
get_template_part( 'template-parts/newsletter' );
get_footer();
