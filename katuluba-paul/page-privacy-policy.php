<?php
/**
 * Privacy Policy page (matches the page slug "privacy-policy").
 *
 * @package Katuluba_Paul
 */

get_header();
while ( have_posts() ) {
	the_post();
	get_template_part( 'template-parts/legal', null, array( 'type' => 'privacy' ) );
}
get_footer();
