<?php
/**
 * Related articles.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kp_related = kp_related_query( 3 );
if ( ! $kp_related->have_posts() ) {
	return;
}
?>
<section class="section related" aria-labelledby="related-title">
	<div class="container">
		<div class="section__head">
			<h2 class="section__title" id="related-title"><?php esc_html_e( 'Keep reading', 'katuluba-paul' ); ?></h2>
		</div>
		<div class="grid grid--3">
			<?php
			while ( $kp_related->have_posts() ) {
				$kp_related->the_post();
				get_template_part( 'template-parts/card' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
