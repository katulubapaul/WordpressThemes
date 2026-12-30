<?php
/**
 * Empty state for listings and search.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="empty">
	<h2 class="empty__title">
		<?php echo is_search() ? esc_html__( 'No articles matched your search', 'katuluba-paul' ) : esc_html__( 'Nothing published here yet', 'katuluba-paul' ); ?>
	</h2>
	<p>
		<?php
		if ( is_search() ) {
			esc_html_e( 'Check the spelling, try a broader term, or browse by topic.', 'katuluba-paul' );
		} elseif ( current_user_can( 'publish_posts' ) ) {
			printf(
				/* translators: %s: link to add a new post. */
				wp_kses( __( 'Ready to publish your first article? <a href="%s">Get started</a>.', 'katuluba-paul' ), array( 'a' => array( 'href' => array() ) ) ),
				esc_url( admin_url( 'post-new.php' ) )
			);
		} else {
			esc_html_e( 'New writing is on the way. Check back soon.', 'katuluba-paul' );
		}
		?>
	</p>
	<?php if ( is_search() ) : ?>
		<?php get_search_form(); ?>
		<?php $kp_topics = kp_get_categories( array( 'number' => 8 ) ); ?>
		<?php if ( $kp_topics ) : ?>
			<ul class="filter__list empty__topics">
				<?php foreach ( $kp_topics as $kp_topic ) : ?>
					<li><a class="pill" href="<?php echo esc_url( get_category_link( $kp_topic ) ); ?>"><?php echo esc_html( $kp_topic->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	<?php endif; ?>
</div>
