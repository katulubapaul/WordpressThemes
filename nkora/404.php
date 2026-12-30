<?php
/**
 * 404 page.
 *
 * @package Nkora
 */

get_header();
?>
<section class="not-found">
	<div class="container container--narrowish">
		<p class="not-found__code" aria-hidden="true">404</p>
		<h1 class="page-header__title"><?php esc_html_e( 'This page could not be found', 'nkora' ); ?></h1>
		<p class="page-header__desc"><?php esc_html_e( 'The link may be broken, or the article may have moved. Try a search, or head back to the latest writing.', 'nkora' ); ?></p>
		<?php get_search_form(); ?>
		<p class="not-found__actions">
			<a class="btn" href="<?php echo esc_url( home_url( '/' ) ); ?>"><?php esc_html_e( 'Back to home', 'nkora' ); ?></a>
			<a class="btn btn--ghost" href="<?php echo esc_url( nkora_blog_url() ); ?>"><?php esc_html_e( 'Browse articles', 'nkora' ); ?></a>
		</p>
	</div>
</section>
<?php
get_footer();
