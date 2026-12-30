<?php
/**
 * Terms and Conditions page (matches the page slug "terms-and-conditions").
 *
 * @package Katuluba_Paul
 */

get_header();
while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/legal', null, array( 'type' => 'terms' ) );
}
get_footer();
