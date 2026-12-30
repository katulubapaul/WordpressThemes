<?php
/**
 * Homepage.
 *
 * @package Katuluba_Paul
 */

get_header();

$kp_sticky   = array_map( 'intval', (array) get_option( 'sticky_posts' ) );
$kp_feat_arg = array(
	'post_type'           => 'post',
	'posts_per_page'      => 1,
	'ignore_sticky_posts' => true,
	'no_found_rows'       => true,
);
if ( $kp_sticky ) {
	$kp_feat_arg['post__in'] = $kp_sticky;
}
$kp_featured = new WP_Query( $kp_feat_arg );
$kp_exclude  = $kp_featured->have_posts() ? array( $kp_featured->posts[0]->ID ) : array();

$kp_latest = new WP_Query(
	array(
		'post_type'           => 'post',
		'posts_per_page'      => 6,
		'post__not_in'        => $kp_exclude,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
	)
);

$kp_picks = kp_picks_query( 4 );
if ( ! $kp_picks->have_posts() ) {
	$kp_picks = new WP_Query(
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

$kp_topics = kp_get_categories( array( 'number' => 8 ) );
$kp_about  = get_page_by_path( 'about' );
?>

<section class="hero">
	<div class="container">
		<p class="eyebrow"><?php echo esc_html( kp_opt( 'hero_eyebrow' ) ); ?></p>
		<h1 class="hero__title"><?php echo esc_html( kp_opt( 'hero_title' ) ); ?></h1>
		<div class="hero__row">
			<p class="hero__text"><?php echo esc_html( kp_opt( 'hero_text' ) ); ?></p>
			<div class="hero__actions">
				<a class="btn" href="#latest"><?php esc_html_e( 'Read latest articles', 'katuluba-paul' ); ?></a>
				<?php if ( $kp_about && 'publish' === $kp_about->post_status ) : ?>
					<a class="btn btn--ghost" href="<?php echo esc_url( get_permalink( $kp_about ) ); ?>"><?php esc_html_e( 'About the author', 'katuluba-paul' ); ?></a>
				<?php endif; ?>
			</div>
		</div>
	</div>
</section>

<?php if ( $kp_featured->have_posts() ) : ?>
	<section class="section section--tight" aria-label="<?php esc_attr_e( 'Featured article', 'katuluba-paul' ); ?>">
		<div class="container">
			<?php
			while ( $kp_featured->have_posts() ) {
				$kp_featured->the_post();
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
			<h2 class="section__title" id="latest-title"><?php esc_html_e( 'Latest articles', 'katuluba-paul' ); ?></h2>
			<a class="link-arrow" href="<?php echo esc_url( kp_blog_url() ); ?>"><?php esc_html_e( 'All articles', 'katuluba-paul' ); ?> <?php echo kp_icon( 'arrow-right' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></a>
		</div>
		<?php if ( $kp_latest->have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( $kp_latest->have_posts() ) {
					$kp_latest->the_post();
					get_template_part( 'template-parts/card' );
				}
				wp_reset_postdata();
				?>
			</div>
		<?php elseif ( ! $kp_featured->have_posts() ) : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>

<?php if ( $kp_topics ) : ?>
	<section class="section section--alt" aria-labelledby="topics-title">
		<div class="container">
			<div class="section__head">
				<h2 class="section__title" id="topics-title"><?php esc_html_e( 'Explore by topic', 'katuluba-paul' ); ?></h2>
			</div>
			<ul class="topics">
				<?php foreach ( $kp_topics as $kp_topic ) : ?>
					<li>
						<a class="topic" href="<?php echo esc_url( get_category_link( $kp_topic ) ); ?>">
							<span class="topic__count">
								<?php
								/* translators: %s: number of articles. */
								echo esc_html( sprintf( _n( '%s article', '%s articles', $kp_topic->count, 'katuluba-paul' ), number_format_i18n( $kp_topic->count ) ) );
								?>
							</span>
							<span class="topic__name"><?php echo esc_html( $kp_topic->name ); ?></span>
							<?php if ( $kp_topic->description ) : ?>
								<span class="topic__desc"><?php echo esc_html( wp_trim_words( $kp_topic->description, 14, '…' ) ); ?></span>
							<?php endif; ?>
							<?php echo kp_icon( 'arrow-right', 'topic__arrow' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
						</a>
					</li>
				<?php endforeach; ?>
			</ul>
		</div>
	</section>
<?php endif; ?>

<?php if ( $kp_picks->have_posts() ) : ?>
	<section class="section" aria-labelledby="picks-title">
		<div class="container">
			<div class="picks">
				<div class="picks__intro">
					<p class="eyebrow"><?php esc_html_e( 'Recommended reading', 'katuluba-paul' ); ?></p>
					<h2 class="section__title" id="picks-title"><?php esc_html_e( 'Editor’s picks', 'katuluba-paul' ); ?></h2>
					<p><?php esc_html_e( 'Articles worth reading first if you are new here.', 'katuluba-paul' ); ?></p>
				</div>
				<div class="picks__list">
					<?php
					$kp_n = 0;
					while ( $kp_picks->have_posts() ) {
						$kp_picks->the_post();
						++$kp_n;
						get_template_part( 'template-parts/card', null, array( 'variant' => 'numbered', 'number' => $kp_n ) );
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
