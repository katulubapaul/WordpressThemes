<?php
/**
 * Author biography box shown after articles.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$kp_user_bio = get_the_author_meta( 'description' );
$kp_bio      = $kp_user_bio ? $kp_user_bio : kp_opt( 'author_bio' );
$kp_name     = get_the_author_meta( 'display_name' );
$kp_photo    = (int) kp_opt( 'author_photo' );
$kp_about    = get_page_by_path( 'about' );
?>
<aside class="author-box" aria-labelledby="author-box-title">
	<div class="author-box__avatar">
		<?php
		if ( $kp_photo ) {
			echo wp_get_attachment_image( $kp_photo, 'kp-thumb', false, array( 'class' => 'avatar', 'alt' => $kp_name ) );
		} else {
			echo get_avatar( get_the_author_meta( 'ID' ), 120, '', '' );
		}
		?>
	</div>
	<div class="author-box__body">
		<p class="eyebrow"><?php esc_html_e( 'Written by', 'katuluba-paul' ); ?></p>
		<h2 class="author-box__name" id="author-box-title"><?php echo esc_html( $kp_name ); ?></h2>
		<p class="author-box__role"><?php echo esc_html( kp_opt( 'author_role' ) ); ?></p>
		<p><?php echo esc_html( wp_trim_words( $kp_bio, 45, '…' ) ); ?></p>
		<div class="author-box__links">
			<?php if ( $kp_about ) : ?>
				<a class="link-arrow" href="<?php echo esc_url( get_permalink( $kp_about ) ); ?>"><?php esc_html_e( 'More about the author', 'katuluba-paul' ); ?> <?php echo kp_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php else : ?>
				<a class="link-arrow" href="<?php echo esc_url( get_author_posts_url( get_the_author_meta( 'ID' ) ) ); ?>"><?php esc_html_e( 'All articles', 'katuluba-paul' ); ?> <?php echo kp_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
			<?php endif; ?>
			<?php kp_social_links(); ?>
		</div>
	</div>
</aside>
