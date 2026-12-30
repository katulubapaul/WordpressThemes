<?php
/**
 * Author archive.
 *
 * @package Katuluba_Paul
 */

get_header();

$kp_author = get_queried_object();
$kp_bio    = ( $kp_author instanceof WP_User && $kp_author->description ) ? $kp_author->description : kp_opt( 'author_bio' );
?>
<header class="page-header">
	<div class="container">
		<?php kp_breadcrumbs(); ?>
		<div class="author-head">
			<div class="author-head__avatar"><?php echo get_avatar( $kp_author instanceof WP_User ? $kp_author->ID : 0, 160, '', '' ); ?></div>
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Author', 'katuluba-paul' ); ?></p>
				<h1 class="page-header__title"><?php echo esc_html( $kp_author instanceof WP_User ? $kp_author->display_name : '' ); ?></h1>
				<p class="page-header__desc"><?php echo esc_html( $kp_bio ); ?></p>
				<?php kp_social_links(); ?>
			</div>
		</div>
	</div>
</header>

<section class="section section--tight">
	<div class="container">
		<?php if ( have_posts() ) : ?>
			<div class="grid grid--3">
				<?php
				while ( have_posts() ) {
					the_post();
					get_template_part( 'template-parts/card' );
				}
				?>
			</div>
			<?php kp_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
