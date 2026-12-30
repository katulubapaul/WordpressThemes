<?php
/**
 * Terms and Conditions page (matches the page slug "terms-and-conditions").
 *
 * @package Nkora
 */

get_header();
while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/legal', null, array( 'type' => 'terms' ) );
}
get_footer();
