<?php
/**
 * Site header.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<a class="skip-link screen-reader-text" href="#content"><?php esc_html_e( 'Skip to content', 'katuluba-paul' ); ?></a>

<?php if ( is_singular( 'post' ) && '1' === kp_opt( 'show_progress' ) ) : ?>
	<div class="progress" role="progressbar" aria-label="<?php esc_attr_e( 'Reading progress', 'katuluba-paul' ); ?>" aria-valuemin="0" aria-valuemax="100" aria-valuenow="0"><span class="progress__bar"></span></div>
<?php endif; ?>

<header class="site-header" id="masthead">
	<div class="container site-header__inner">
		<div class="brand">
			<?php if ( has_custom_logo() ) : ?>
				<?php the_custom_logo(); ?>
			<?php else : ?>
				<a class="brand__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
					<span class="brand__mark" aria-hidden="true"></span>
					<span class="brand__name"><?php bloginfo( 'name' ); ?></span>
				</a>
			<?php endif; ?>
		</div>

		<nav class="primary-nav" id="primary-nav" aria-label="<?php esc_attr_e( 'Primary', 'katuluba-paul' ); ?>">
			<?php
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'container'      => false,
					'menu_class'     => 'menu',
					'depth'          => 2,
					'fallback_cb'    => 'kp_fallback_menu',
				)
			);
			?>
			<a class="btn btn--small primary-nav__cta" href="<?php echo esc_url( home_url( '/#newsletter' ) ); ?>"><?php esc_html_e( 'Subscribe', 'katuluba-paul' ); ?></a>
		</nav>

		<div class="header-tools">
			<button type="button" class="tool" data-search-toggle aria-expanded="false" aria-controls="search-panel">
				<?php echo kp_icon( 'search' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
				<span class="screen-reader-text"><?php esc_html_e( 'Search', 'katuluba-paul' ); ?></span>
			</button>
			<button type="button" class="tool" data-theme-toggle aria-pressed="false">
				<span class="tool__moon"><?php echo kp_icon( 'moon' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="tool__sun"><?php echo kp_icon( 'sun' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="screen-reader-text" data-theme-label><?php esc_html_e( 'Toggle dark mode', 'katuluba-paul' ); ?></span>
			</button>
			<button type="button" class="tool tool--menu" data-menu-toggle aria-expanded="false" aria-controls="primary-nav">
				<span class="tool__open"><?php echo kp_icon( 'menu' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="tool__close"><?php echo kp_icon( 'close' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?></span>
				<span class="screen-reader-text" data-menu-label><?php esc_html_e( 'Open menu', 'katuluba-paul' ); ?></span>
			</button>
		</div>
	</div>

	<div class="search-panel" id="search-panel" hidden>
		<div class="container">
			<?php get_search_form(); ?>
		</div>
	</div>
</header>

<main id="content" class="site-main">
