<?php
/**
 * Homepage.
 *
 * @package Nkora
 */

get_header();

$nkora_sticky   = array_map( 'intval', (array) get_option( 'sticky_posts' ) );
$nkora_feat_arg = array(
	'post_type'           => 'post',
	'posts_per_page'      => 1,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
if ( $nkora_sticky ) {
	$nkora_feat_arg['post__in'] = $nkora_sticky;
}
$nkora_featured = new WP_Query( $nkora_feat_arg );
$nkora_exclude  = $nkora_featured->have_posts() ? array( $nkora_featured->posts[0]->ID ) : array();

$nkora_latest = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 6,
		'post__not_in'        => $nkora_exclude,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

$nkora_picks = nkora_picks_query( 4 );
if ( ! $nkora_picks->have_posts() ) {
	$nkora_picks = new WP_Query(
		array(
			'post_type'           => 'post',
			'posts_per_page'      => 4,
			'orderby'             => array(
				'comment_count' => 'DESC',
				'date'          => 'DESC',
			),
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

$nkora_topics = nkora_get_categories( array( 'number' => 8 ) );
$nkora_about  = get_page_by_path( 'about' );
?>

<section class="hero">
	<div class="container">
		<?php if ( nkora_hero( 'eyebrow' ) ) : ?>
			<p class="eyebrow"><?php echo esc_html( nkora_hero( 'eyebrow' ) ); ?></p>
		<?php endif; ?>
		<h1 class="hero__title"><?php echo esc_html( nkora_hero( 'title' ) ); ?></h1>
		<div class="hero__row">
			<?php if ( nkora_hero( 'text' ) ) : ?>
				<p class="hero__text"><?php echo esc_html( nkora_hero( 'text' ) ); ?></p>
			<?php endif; ?>
			<div class="hero__actions">
				<a class="btn" href="#latest"><?php esc_html_e( 'Read latest articles', 'nkora' ); ?></a>
				<?php if ( $nkora_about && 'publish' === $nkora_about->post_status ) : ?>
					<a class="btn btn--ghost" href="<?php echo esc_url( get_permalink( $nkora_about ) ); ?>"><?php esc_html_e( 'About the author', 'nkora' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php if ( $nkora_featured->have_posts() ) : ?>
	<section class="section section--tight" aria-label="<?php esc_attr_e( 'Featured article', 'nkora' ); ?>">
		<div class="container">
			<?php
			while ( $nkora_featured->have_posts() ) {
				$nkora_featured->the_post();
				get_template_part( 'template-parts/card', null, array( 'variant' => 'featured', 'eager' => true ) );
			}
			wp_reset_postdata();
			?>
		</div>
	</section>
<?php endif; ?>

<section class="section" id="latest" aria-labelledby="latest-title">
	<div class="container">
		<div class="section__head">
			<h2 class="section__title" id="latest-title"><?php esc_html_e( 'Latest articles', 'nkora' ); ?></h2>
			<a class="link-arrow" href="<?php echo esc_url( nkora_blog_url() ); ?>"><?php esc_html_e( 'All articles', 'nkora' ); ?> <?php echo nkora_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
		<?php if ( $nkora_latest->have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( $nkora_latest->have_posts() ) {
					$nkora_latest->the_post();
					get_template_part( 'template-parts/card' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php elseif ( ! $nkora_featured->have_posts() ) : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php if ( $nkora_topics ) : ?>
	<section class="section section--alt" aria-labelledby="topics-title">
		<div class="container">
			<div class="section__head">
				<h2 class="section__title" id="topics-title"><?php esc_html_e( 'Explore by topic', 'nkora' ); ?></h2>
			</div>
			<ul class="topics">
				<?php foreach ( $nkora_topics as $nkora_topic ) : ?>
					<li>
						<a class="topic" href="<?php echo esc_url( get_category_link( $nkora_topic ) ); ?>">
							<span class="topic__count">
								<?php
								/* translators: %s: number of articles. */
								echo esc_html( sprintf( _n( '%s article', '%s articles', $nkora_topic->count, 'nkora' ), number_format_i18n( $nkora_topic->count ) ) );
								?>
							</span>
							<span class="topic__name"><?php echo esc_html( $nkora_topic->name ); ?></span>
							<?php if ( $nkora_topic->description ) : ?>
								<span class="topic__desc"><?php echo esc_html( wp_trim_words( $nkora_topic->description, 14, '…' ) ); ?></span>
							<?php endif; ?>
							<?php echo nkora_icon( 'arrow-right', 'topic__arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( $nkora_picks->have_posts() ) : ?>
	<section class="section" aria-labelledby="picks-title">
		<div class="container">
			<div class="picks">
				<div class="picks__intro">
					<p class="eyebrow"><?php esc_html_e( 'Recommended reading', 'nkora' ); ?></p>
					<h2 class="section__title" id="picks-title"><?php esc_html_e( 'Editor’s picks', 'nkora' ); ?></h2>
					<p><?php esc_html_e( 'Articles worth reading first if you are new here.', 'nkora' ); ?></p>
				</div>
				<div class="picks__list">
					<?php
					$nkora_n = 0;
					while ( $nkora_picks->have_posts() ) {
						$nkora_picks->the_post();
						++$nkora_n;
						get_template_part( 'template-parts/card', null, array( 'variant' => 'numbered', 'number' => $nkora_n ) );
					}
					wp_reset_postdata();
					?>
				</div>
			</div>
		</div>
	</section>
<?php endif; ?>

<?php
// Optional content from the page assigned as the front page.
if ( is_page() ) {
	while ( have_posts() ) {
		the_post();
		if ( '' !== trim( get_the_content() ) ) {
			echo '<section class="section"><div class="container container--narrow"><div class="prose">';
			the_content();
			echo '</div></div></section>';
		}
	}
}

get_template_part( 'template-parts/newsletter' );

get_footer();
