<?php
/**
 * Default page template.
 *
 * @package Nkora
 */

get_header();

while ( have_posts() ) :
	the_post();
	?>
	<article <?php post_class( 'page-article' ); ?> id="post-<?php the_ID(); ?>">
		<header class="page-header">
			<div class="container container--narrowish">
				<?php nkora_breadcrumbs(); ?>
				<h1 class="page-header__title"><?php the_title(); ?></h1>
				<?php if ( has_excerpt() ) : ?>
					<p class="page-header__desc"><?php echo esc_html( get_the_excerpt() ); ?></p>
				<?php endif; ?>
			</div>
		</header>
		<?php if ( has_post_thumbnail() ) : ?>
			<figure class="article__media container container--narrowish">
				<?php the_post_thumbnail( 'nkora-hero', array( 'class' => 'nkora-img' ) ); ?>
			</figure>
		<?php endif; ?>
		<div class="container container--narrow">
			<div class="prose entry-content">
				<?php
				the_content();
				wp_link_pages();
				?>
			</div>
		</div>
	</article>
	<?php
	if ( comments_open() || get_comments_number() ) {
		echo '<div class="container container--narrow">';
		comments_template();
		echo '</div>';
	}
endwhile;

get_footer();
