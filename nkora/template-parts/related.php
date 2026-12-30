<?php
/**
 * Related articles.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nkora_related = nkora_related_query( 3 );
if ( ! $nkora_related->have_posts() ) {
	return;
}
?>
<section class="section related" aria-labelledby="related-title">
	<div class="container">
		<div class="section__head">
			<h2 class="section__title" id="related-title"><?php esc_html_e( 'Keep reading', 'nkora' ); ?></h2>
		</div>
		<div class="grid grid--3">
			<?php
			while ( $nkora_related->have_posts() ) {
				$nkora_related->the_post();
				get_template_part( 'template-parts/card' );
			}
			wp_reset_postdata();
			?>
		</div>
	</div>
</section>
