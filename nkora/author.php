<?php
/**
 * Author archive.
 *
 * @package Nkora
 */

get_header();

$nkora_author = get_queried_object();
$nkora_bio    = ( $nkora_author instanceof WP_User ) ? nkora_user_bio( $nkora_author->ID ) : '';
?>
<header class="page-header">
	<div class="container">
		<?php nkora_breadcrumbs(); ?>
		<div class="author-head">
			<div class="author-head__avatar"><?php nkora_user_avatar( $nkora_author instanceof WP_User ? $nkora_author->ID : 0, 160 ); ?></div>
			<div>
				<p class="eyebrow"><?php esc_html_e( 'Author', 'nkora' ); ?></p>
				<h1 class="page-header__title"><?php echo esc_html( $nkora_author instanceof WP_User ? $nkora_author->display_name : '' ); ?></h1>
				<?php if ( $nkora_bio ) : ?>
					<p class="page-header__desc"><?php echo esc_html( $nkora_bio ); ?></p>
				<?php endif; ?>
				<?php if ( $nkora_author instanceof WP_User && nkora_is_owner( $nkora_author->ID ) ) : ?>
					<?php nkora_social_links(); ?>
				<?php endif; ?>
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
			<?php nkora_pagination(); ?>
		<?php else : ?>
			<?php get_template_part( 'template-parts/content', 'none' ); ?>
		<?php endif; ?>
	</div>
</section>
<?php
get_footer();
