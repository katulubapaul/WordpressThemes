<?php
/**
 * Site footer.
 *
 * @package Katuluba_Paul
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
				<p><?php echo esc_html( kp_opt( 'footer_text' ) ); ?></p>
				<?php kp_social_links( 'social--footer' ); ?>
			</div>

			<div class="site-footer__col">
				<h2 class="widget__title"><?php esc_html_e( 'Explore', 'katuluba-paul' ); ?></h2>
				<?php
				wp_nav_menu(
					array(
						'theme_location' => 'footer',
						'container'      => false,
						'menu_class'     => 'footer-menu',
						'depth'          => 1,
						'fallback_cb'    => 'kp_fallback_menu',
					)
				);
				?>
			</div>

			<div class="site-footer__col">
				<h2 class="widget__title"><?php esc_html_e( 'Topics', 'katuluba-paul' ); ?></h2>
				<ul class="footer-menu">
					<?php foreach ( array_slice( kp_get_categories(), 0, 8 ) as $kp_cat ) : ?>
						<li><a href="<?php echo esc_url( get_category_link( $kp_cat ) ); ?>"><?php echo esc_html( $kp_cat->name ); ?></a></li>
					<?php endforeach; ?>
				</ul>
			</div>

			<?php if ( is_active_sidebar( 'footer-1' ) || is_active_sidebar( 'footer-2' ) ) : ?>
				<div class="site-footer__col site-footer__widgets">
					<?php dynamic_sidebar( 'footer-1' ); ?>
					<?php dynamic_sidebar( 'footer-2' ); ?>
				</div>
			<?php endif; ?>
		</div>

		<div class="site-footer__bottom">
			<p>
				&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> <?php echo esc_html( kp_opt( 'author_name' ) ); ?>.
				<?php esc_html_e( 'All rights reserved.', 'katuluba-paul' ); ?>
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
	<?php echo kp_icon( 'arrow-up' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
	<span class="screen-reader-text"><?php esc_html_e( 'Back to top', 'katuluba-paul' ); ?></span>
</button>

<?php wp_footer(); ?>
</body>
</html>
