<?php
/**
 * Scripts and styles.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue front-end assets.
 */
function kp_enqueue_assets() {
	$css_ver = KP_VERSION;
	$js_ver  = KP_VERSION;
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		$css_ver = (string) filemtime( KP_DIR . '/assets/css/main.css' );
		$js_ver  = (string) filemtime( KP_DIR . '/assets/js/main.js' );
	}

	wp_enqueue_style( 'kp-main', KP_URI . '/assets/css/main.css', array(), $css_ver );
	wp_add_inline_style( 'kp-main', kp_accent_css() );

	wp_enqueue_script(
		'kp-main',
		KP_URI . '/assets/js/main.js',
		array(),
		$js_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'kp-main',
		'kpData',
		array(
			'copied'   => __( 'Link copied', 'katuluba-paul' ),
			'copyFail' => __( 'Press Ctrl+C to copy', 'katuluba-paul' ),
			'menuOpen' => __( 'Open menu', 'katuluba-paul' ),
			'menuShut' => __( 'Close menu', 'katuluba-paul' ),
			'toDark'   => __( 'Switch to dark mode', 'katuluba-paul' ),
			'toLight'  => __( 'Switch to light mode', 'katuluba-paul' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'kp_enqueue_assets' );

/**
 * CSS custom properties generated from Customizer values.
 *
 * @return string
 */
function kp_accent_css() {
	$light = sanitize_hex_color( kp_opt( 'accent_light' ) );
	$dark  = sanitize_hex_color( kp_opt( 'accent_dark' ) );
	$defs  = kp_defaults();
	$light = $light ? $light : $defs['accent_light'];
	$dark  = $dark ? $dark : $defs['accent_dark'];

	return ':root{--kp-accent:' . $light . '}'
		. ':root[data-theme="dark"]{--kp-accent:' . $dark . '}'
		. '@media (prefers-color-scheme:dark){:root:not([data-theme]){--kp-accent:' . $dark . '}}';
}

/**
 * Set the colour mode before first paint to avoid a flash.
 */
function kp_theme_init_script() {
	$default = kp_opt( 'color_mode' );
	if ( ! in_array( $default, array( 'system', 'light', 'dark' ), true ) ) {
		$default = 'system';
	}
	?>
<script>
(function(){try{var d=document.documentElement,s=localStorage.getItem('kp-theme'),m='<?php echo esc_js( $default ); ?>',t=(s==='light'||s==='dark')?s:m;if(t==='system'){t=window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}d.classList.add('js');d.setAttribute('data-theme',t);d.style.colorScheme=t;}catch(e){}})();
</script>
	<?php
}
add_action( 'wp_head', 'kp_theme_init_script', 1 );

/**
 * Editor assets: carry the accent colour into the block editor.
 */
function kp_editor_assets() {
	wp_add_inline_style( 'wp-edit-blocks', kp_accent_css() );
}
add_action( 'enqueue_block_editor_assets', 'kp_editor_assets' );

/**
 * Preconnect-free resource hints: nothing external is loaded, so no hints are needed.
 * Keep the theme-color meta in sync with the colour mode.
 */
function kp_theme_color_meta() {
	echo '<meta name="theme-color" content="#fbfbf9" media="(prefers-color-scheme: light)">' . "\n";
	echo '<meta name="theme-color" content="#0e1013" media="(prefers-color-scheme: dark)">' . "\n";
}
add_action( 'wp_head', 'kp_theme_color_meta', 2 );
