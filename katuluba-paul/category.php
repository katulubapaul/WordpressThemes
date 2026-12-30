<?php
/**
 * Category archive: title, description, featured article, then the rest.
 *
 * @package Katuluba_Paul
 */

get_header();

get_template_part(
	'template-parts/page-header',
	null,
	array(
		'eyebrow'     => __( 'Topic', 'katuluba-paul' ),
		'title'       => single_cat_title( '', false ),
		'description' => category_description(),
		'filter'      => true,
	)
);

$kp_paged = max( 1, (int) get_query_var( 'paged' ) );
?>

<section class="section section--tight">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<?php
			if ( 1 === $kp_paged ) {
				the_post();
				get_template_part( 'template-parts/card', null, array( 'variant' => 'featured', 'eager' => true ) );
			}
			?>
			<?php if ( have_posts() ) : ?>
				<div class="grid grid--3 grid--after-featured">
					<?php
					while ( have_posts() ) {
						the_post();
						get_template_part( 'template-parts/card' );
					}
					?>
				</div>
			<?php endif; ?>
			<?php kp_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php
get_template_part( 'template-parts/newsletter' );
get_footer();
