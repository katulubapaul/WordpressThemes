<?php
/**
 * Single article.
 *
 * @package Katuluba_Paul
 */

get_header();

while ( have_posts() ) :
	the_post();

	$kp_content  = kp_article_content();
	$kp_format   = get_post_format();
	$kp_photo_id = (int) kp_opt( 'author_photo' );
	?>
	<article <?php post_class( 'article' ); ?> id="post-<?php the_ID(); ?>">

		<header class="article__header">
			<div class="container container--narrowish">
				<?php kp_breadcrumbs(); ?>
				<?php kp_category_label(); ?>
				<h1 class="article__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="article__subtitle"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>

				<div class="byline">
					<div class="byline__avatar">
						<?php
						if ( $kp_photo_id ) {
							echo wp_get_attachment_image( $kp_photo_id, 'kp-thumb', false, array( 'class' => 'avatar', 'alt' => '' ) );
						} else {
							echo get_avatar( get_the_author_meta( 'ID' ), 96, '', '' );
						}
						?>
					</div>
					<div class="byline__text">
						<span class="byline__name"><?php the_author_posts_link(); ?></span>
						<?php kp_entry_meta( array( 'updated' => true ) ); ?>
					</div>
				</div>
			</div>
		</header>

		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="article__media container">
				<?php the_post_thumbnail( 'kp-hero', array( 'class' => 'kp-img', 'loading' => 'eager', 'fetchpriority' => 'high' ) ); ?>
				<?php if ( get_the_post_thumbnail_caption() ) : ?>
					<figcaption><?php echo esc_html( get_the_post_thumbnail_caption() ); ?></figcaption>
				<?php endif; ?>
			</figure>
		<?php endif; ?>

		<div class="container">
			<div class="article__layout">
				<aside class="article__rail" aria-label="<?php esc_attr_e( 'Article tools', 'katuluba-paul' ); ?>">
					<div class="article__rail-inner">
						<?php kp_render_toc(); ?>
						<?php kp_share_links( 'share--rail' ); ?>
					</div>
				</aside>

				<div class="article__main">
					<div class="prose entry-content<?php echo $kp_format ? ' format-' . esc_attr( $kp_format ) : ''; ?>">
						<?php echo $kp_content; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- the_content filters applied. ?>
						<?php
						wp_link_pages(
							array(
								'before' => '<nav class="page-links" aria-label="' . esc_attr__( 'Article pages', 'katuluba-paul' ) . '"><span class="page-links__label">' . esc_html__( 'Pages:', 'katuluba-paul' ) . '</span>',
								'after'  => '</nav>',
							)
						);
						?>
					</div>

					<?php if ( has_tag() ) : ?>
						<div class="tags">
							<?php the_tags( '<span class="screen-reader-text">' . esc_html__( 'Tags:', 'katuluba-paul' ) . '</span><ul class="tags__list"><li>', '</li><li>', '</li></ul>' ); ?>
						</div>
					<?php endif; ?>

					<?php kp_share_links( 'share--inline' ); ?>
				</div>
			</div>
		</div>
	</article>

	<div class="container container--narrowish">
		<?php get_template_part( 'template-parts/author-box' ); ?>
		<?php if ( is_active_sidebar( 'after-article' ) ) : ?>
			<div class="after-article"><?php dynamic_sidebar( 'after-article' ); ?></div>
		<?php endif; ?>
	</div>

	<?php get_template_part( 'template-parts/post-nav' ); ?>

	<?php if ( comments_open() || get_comments_number() ) : ?>
		<div class="container container--narrowish">
			<?php comments_template(); ?>
		</div>
	<?php endif; ?>

	<?php get_template_part( 'template-parts/related' ); ?>

	<?php
endwhile;

get_template_part( 'template-parts/newsletter' );
get_footer();
