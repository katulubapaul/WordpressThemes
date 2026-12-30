<?php
/**
 * Search results.
 *
 * @package Katuluba_Paul
 */

get_header();

$kp_query = trim( get_search_query() );
global $wp_query;
?>

<header class="page-header page-header--search">
	<div class="container container--narrowish">
		<?php kp_breadcrumbs(); ?>
		<p class="eyebrow"><?php esc_html_e( 'Search', 'katuluba-paul' ); ?></p>
		<h1 class="page-header__title">
			<?php
			if ( '' === $kp_query ) {
				esc_html_e( 'Search the archive', 'katuluba-paul' );
			} else {
				/* translators: %s: search term. */
				printf( esc_html__( 'Results for “%s”', 'katuluba-paul' ), esc_html( $kp_query ) );
			}
			?>
		</h1>
		<?php get_search_form(); ?>
		<?php if ( '' !== $kp_query && have_posts() ) : ?>
			<p class="page-header__count">
				<?php
				/* translators: %s: number of results. */
				echo esc_html( sprintf( _n( '%s article found', '%s articles found', (int) $wp_query->found_posts, 'katuluba-paul' ), number_format_i18n( (int) $wp_query->found_posts ) ) );
				?>
			</p>
		<?php endif; ?>
	</div>
</header>

<section class="section section--tight">
	<div class="container container--narrowish">
		<?php if ( '' !== $kp_query && have_posts() ) : ?>
			<div class="list">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card', null, array( 'variant' => 'row' ) );
				}
				?>
			</div>
			<?php kp_pagination(); ?>
		<?php elseif ( '' === $kp_query ) : ?>
			<div class="empty">
				<h2 class="empty__title"><?php esc_html_e( 'What are you looking for?', 'katuluba-paul' ); ?></h2>
				<p><?php esc_html_e( 'Type a keyword above, or start from a topic.', 'katuluba-paul' ); ?></p>
				<?php $kp_topics = kp_get_categories( array( 'number' => 8 ) ); ?>
				<?php if ( $kp_topics ) : ?>
					<ul class="filter__list empty__topics">
						<?php foreach ( $kp_topics as $kp_topic ) : ?>
							<li><a class="pill" href="<?php echo esc_url( get_category_link( $kp_topic ) ); ?>"><?php echo esc_html( $kp_topic->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				<?php endif; ?>
			</div>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php get_footer(); ?>
