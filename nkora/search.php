<?php
/**
 * Search results.
 *
 * @package Nkora
 */

get_header();

$nkora_query = trim( get_search_query() );
global $wp_query;
?>

<header class="page-header page-header--search">
	<div class="container container--narrowish">
		<?php nkora_breadcrumbs(); ?>
		<p class="eyebrow"><?php esc_html_e( 'Search', 'nkora' ); ?></p>
		<h1 class="page-header__title">
			<?php
			if ( '' === $nkora_query ) {
				esc_html_e( 'Search the archive', 'nkora' );
			} else {
				/* translators: %s: search term. */
				printf( esc_html__( 'Results for “%s”', 'nkora' ), esc_html( $nkora_query ) );
			}
			?>
		</h1>
		<?php get_search_form(); ?>
		<?php if ( '' !== $nkora_query && have_posts() ) : ?>
			<p class="page-header__count">
				<?php
				/* translators: %s: number of results. */
				echo esc_html( sprintf( _n( '%s article found', '%s articles found', (int) $wp_query->found_posts, 'nkora' ), number_format_i18n( (int) $wp_query->found_posts ) ) );
				?>
			</p>
		<?php endif; ?>
	</div>
</header>

<section class="section section--tight">
	<div class="container container--narrowish">
		<?php if ( '' !== $nkora_query && have_posts() ) : ?>
			<div class="list">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card', null, array( 'variant' => 'row' ) );
				}
				?>
			</div>
			<?php nkora_pagination(); ?>
		<?php elseif ( '' === $nkora_query ) : ?>
			<div class="empty">
				<h2 class="empty__title"><?php esc_html_e( 'What are you looking for?', 'nkora' ); ?></h2>
				<p><?php esc_html_e( 'Type a keyword above, or start from a topic.', 'nkora' ); ?></p>
				<?php $nkora_topics = nkora_get_categories( array( 'number' => 8 ) ); ?>
				<?php if ( $nkora_topics ) : ?>
					<ul class="filter__list empty__topics">
						<?php foreach ( $nkora_topics as $nkora_topic ) : ?>
							<li><a class="pill" href="<?php echo esc_url( get_category_link( $nkora_topic ) ); ?>"><?php echo esc_html( $nkora_topic->name ); ?></a></li>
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
