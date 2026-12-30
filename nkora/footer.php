<?php
/**
 * Site footer.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
</main>

<footer class="site-footer">
	<div class="container">
		<div class="site-footer__grid">
			<div class="site-footer__about">
				<a class="brand__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="brand__mark" aria-hidden="true"></span>
					<span class="brand__name"><?php bloginfo( 'name' ); ?></span>
				</a>
				<?php if ( nkora_footer_text() ) : ?>
					<p><?php echo esc_html( nkora_footer_text() ); ?></p>
				<?php endif; ?>
				<?php nkora_social_links( 'social--footer' ); ?>
			</div>

			<div class="site-footer__col">
				<h2 class="widget__title"><?php esc_html_e( 'Explore', 'nkora' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-menu',
						'depth'          => 1,
						'fallback_cb'    => 'nkora_fallback_menu',
					)
				);
				?>
			</div>

			<?php $nkora_footer_cats = array_slice( nkora_get_categories(), 0, 8 ); ?>
			<?php if ( $nkora_footer_cats ) : ?>
				<div class="site-footer__col">
					<h2 class="widget__title"><?php esc_html_e( 'Topics', 'nkora' ); ?></h2>
					<ul class="footer-menu">
						<?php foreach ( $nkora_footer_cats as $nkora_cat ) : ?>
							<li><a href="<?php echo esc_url( get_category_link( $nkora_cat ) ); ?>"><?php echo esc_html( $nkora_cat->name ); ?></a></li>
						<?php endforeach; ?>
					</ul>
				</div>
			<?php endif; ?>

			<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) ) : ?>
				<div class="site-footer__col site-footer__widgets">
					<?php dynamic_sidebar( 'footer-1' ); ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="site-footer__bottom">
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php bloginfo( 'name' ); ?>.
				<?php esc_html_e( 'All rights reserved.', 'nkora' ); ?>
			</p>
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'legal',
					'container'      => false,
					'menu_class'     => 'legal-menu',
					'depth'          => 1,
					'fallback_cb'    => false,
				)
			);
			?>
		</div>
	</div>
</footer>

<button type="button" class="to-top" data-to-top hidden>
	<?php echo nkora_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'nkora' ); ?></span>
</button>

<?php wp_footer(); ?>
</body>
</html>
