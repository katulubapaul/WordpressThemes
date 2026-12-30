<?php
/**
 * Author biography box shown after articles.
 *
 * Works for any author. Customizer profile values (photo, role, social links,
 * About page link) apply only to the site owner.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$nkora_uid      = (int) get_the_author_meta( 'ID' );
$nkora_is_owner = nkora_is_owner( $nkora_uid );
$nkora_bio      = nkora_user_bio( $nkora_uid );
$nkora_name     = get_the_author_meta( 'display_name' );
$nkora_role     = $nkora_is_owner ? nkora_author( 'role' ) : '';
$nkora_about    = $nkora_is_owner ? get_page_by_path( 'about' ) : null;
?>
<aside class="author-box" aria-labelledby="author-box-title">
	<div class="author-box__avatar">
		<?php nkora_user_avatar( $nkora_uid, 120 ); ?>
	</div>
	<div class="author-box__body">
		<p class="eyebrow"><?php esc_html_e( 'Written by', 'nkora' ); ?></p>
		<h2 class="author-box__name" id="author-box-title"><?php echo esc_html( $nkora_name ); ?></h2>
		<?php if ( $nkora_role ) : ?>
			<p class="author-box__role"><?php echo esc_html( $nkora_role ); ?></p>
		<?php endif; ?>
		<?php if ( $nkora_bio ) : ?>
			<p class="author-box__bio"><?php echo esc_html( wp_trim_words( $nkora_bio, 45, '…' ) ); ?></p>
		<?php endif; ?>
		<div class="author-box__links">
			<?php if ( $nkora_about && 'publish' === $nkora_about->post_status ) : ?>
				<a class="link-arrow" href="<?php echo esc_url( get_permalink( $nkora_about ) ); ?>"><?php esc_html_e( 'More about the author', 'nkora' ); ?> <?php echo nkora_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php else : ?>
				<a class="link-arrow" href="<?php echo esc_url( get_author_posts_url( $nkora_uid ) ); ?>"><?php esc_html_e( 'All articles by this author', 'nkora' ); ?> <?php echo nkora_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
			<?php
			if ( $nkora_is_owner ) {
				nkora_social_links();
			}
			?>
		</div>
	</div>
</aside>
