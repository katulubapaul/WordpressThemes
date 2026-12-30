<?php
/**
 * Scripts and styles.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Enqueue front-end assets.
 */
function nkora_enqueue_assets() {
	$css_ver = NKORA_VERSION;
	$js_ver  = NKORA_VERSION;
	if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
		$css_ver = (string) filemtime( NKORA_DIR . '/assets/css/main.css' );
		$js_ver  = (string) filemtime( NKORA_DIR . '/assets/js/main.js' );
	}

	wp_enqueue_style( 'nkora-main', NKORA_URI . '/assets/css/main.css', array(), $css_ver );
	wp_add_inline_style( 'nkora-main', nkora_accent_css() );

	wp_enqueue_script(
		'nkora-main',
		NKORA_URI . '/assets/js/main.js',
		array(),
		$js_ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
	wp_localize_script(
		'nkora-main',
		'nkoraData',
		array(
			'copied'   => __( 'Link copied', 'nkora' ),
			'copyFail' => __( 'Press Ctrl+C to copy', 'nkora' ),
			'menuOpen' => __( 'Open menu', 'nkora' ),
			'menuShut' => __( 'Close menu', 'nkora' ),
			'toDark'   => __( 'Switch to dark mode', 'nkora' ),
			'toLight'  => __( 'Switch to light mode', 'nkora' ),
		)
	);

	if ( is_singular() && comments_open() && get_option( 'thread_comments' ) ) {
		wp_enqueue_script( 'comment-reply' );
	}
}
add_action( 'wp_enqueue_scripts', 'nkora_enqueue_assets' );

/**
 * CSS custom properties generated from Customizer values.
 *
 * @return string
 */
function nkora_accent_css() {
	$light = sanitize_hex_color( nkora_opt( 'accent_light' ) );
	$dark  = sanitize_hex_color( nkora_opt( 'accent_dark' ) );
	$defs  = nkora_defaults();
	$light = $light ? $light : $defs['accent_light'];
	$dark  = $dark ? $dark : $defs['accent_dark'];

	return ':root{--nkora-accent:' . $light . '}'
		. ':root[data-theme="dark"]{--nkora-accent:' . $dark . '}'
		. '@media (prefers-color-scheme:dark){:root:not([data-theme]){--nkora-accent:' . $dark . '}}';
}

/**
 * Set the colour mode before first paint to avoid a flash.
 */
function nkora_theme_init_script() {
	$default = nkora_opt( 'color_mode' );
	if ( ! in_array( $default, array( 'system', 'light', 'dark' ), true ) ) {
		$default = 'system';
	}
	?>
<script>
(function(){try{var d=document.documentElement,s=localStorage.getItem('nkora-theme'),m='<?php echo esc_js( $default ); ?>',t=(s==='light'||s==='dark')?s:m;if(t==='system'){t=window.matchMedia&&window.matchMedia('(prefers-color-scheme: dark)').matches?'dark':'light';}d.classList.add('js');d.setAttribute('data-theme',t);d.style.colorScheme=t;}catch(e){}})();
</script>
	<?php
}
add_action( 'wp_head', 'nkora_theme_init_script', 1 );

/**
 * Editor assets: carry the accent colour into the block editor.
 */
function nkora_editor_assets() {
	wp_add_inline_style( 'wp-edit-blocks', nkora_accent_css() );
}
add_action( 'enqueue_block_editor_assets', 'nkora_editor_assets' );

/**
 * Preconnect-free resource hints: nothing external is loaded, so no hints are needed.
 * Keep the theme-color meta in sync with the colour mode.
 */
function nkora_theme_color_meta() {
	echo '<meta name="theme-color" content="#fbfbf9" media="(prefers-color-scheme: light)">' . "\n";
	echo '<meta name="theme-color" content="#0e1013" media="(prefers-color-scheme: dark)">' . "\n";
}
add_action( 'wp_head', 'nkora_theme_color_meta', 2 );
