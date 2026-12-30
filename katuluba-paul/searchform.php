<?php
/**
 * Search form.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
$kp_uid = wp_unique_id( 'search-' );
?>
<form role="search" method="get" class="search-form" action="<?php echo esc_url( home_url( '/' ) ); ?>">
	<label class="screen-reader-text" for="<?php echo esc_attr( $kp_uid ); ?>"><?php esc_html_e( 'Search articles', 'katuluba-paul' ); ?></label>
	<?php echo kp_icon( 'search', 'search-form__icon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<input type="search" id="<?php echo esc_attr( $kp_uid ); ?>" class="search-form__input" name="s" value="<?php echo esc_attr( get_search_query() ); ?>" placeholder="<?php esc_attr_e( 'Search articles…', 'katuluba-paul' ); ?>" autocomplete="off">
	<input type="hidden" name="post_type" value="post">
	<button type="submit" class="btn btn--small"><?php esc_html_e( 'Search', 'katuluba-paul' ); ?></button>
</form>
