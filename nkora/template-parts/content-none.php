<?php
/**
 * Empty state for listings and search.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<div class="empty">
	<h2 class="empty__title">
		<?php echo is_search() ? esc_html__( 'No articles matched your search', 'nkora' ) : esc_html__( 'Nothing published here yet', 'nkora' ); ?>
	</h2>
	<p>
		<?php
		if ( is_search() ) {
			esc_html_e( 'Check the spelling, try a broader term, or browse by topic.', 'nkora' );
		} elseif ( current_user_can( 'publish_posts' ) ) {
			printf(
				/* translators: %s: link to add a new post. */
				wp_kses( __( 'Ready to publish your first article? <a href="%s">Get started</a>.', 'nkora' ), array( 'a' => array( 'href' => array() ) ) ),
				esc_url( admin_url( 'post-new.php' ) )
			);
		} else {
			esc_html_e( 'New writing is on the way. Check back soon.', 'nkora' );
		}
		?>
	</p>
	<?php if ( is_search() ) : ?>
		<?php get_search_form(); ?>
		<?php $nkora_topics = nkora_get_categories( array( 'number' => 8 ) ); ?>
		<?php if ( $nkora_topics ) : ?>
			<ul class="filter__list empty__topics">
				<?php foreach ( $nkora_topics as $nkora_topic ) : ?>
					<li><a class="pill" href="<?php echo esc_url( get_category_link( $nkora_topic ) ); ?>"><?php echo esc_html( $nkora_topic->name ); ?></a></li>
				<?php endforeach; ?>
			</ul>
		<?php endif; ?>
	<?php endif; ?>
</div>
