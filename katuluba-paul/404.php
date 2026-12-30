<?php
/**
 * 404 page.
 *
 * @package Katuluba_Paul
 */

get_header();
?>
<section class="not-found">
	<div class="container container--narrowish">
		<p class="not-found__code" aria-hidden="true">404</p>
		<h1 class="page-header__title"><?php esc_html_e( 'This page could not be found', 'katuluba-paul' ); ?></h1>
		<p class="page-header__desc"><?php esc_html_e( 'The link may be broken, or the article may have moved. Try a search, or head back to the latest writing.', 'katuluba-paul' ); ?></p>
		<?php get_search_form(); ?>
		<p class="not-found__actions">
			<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'katuluba-paul' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( kp_blog_url() ); ?>"><?php esc_html_e( 'Browse articles', 'katuluba-paul' ); ?></a>
		</p>
	</div>
</section>
<?php
get_footer();
