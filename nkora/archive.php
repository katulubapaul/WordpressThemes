<?php
/**
 * Generic archives (tags, dates, formats).
 *
 * @package Nkora
 */

get_header();

get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'     => __( 'Archive', 'nkora' ),
		'title'       => get_the_archive_title(),
		'description' => get_the_archive_description(),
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
