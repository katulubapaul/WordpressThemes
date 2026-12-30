<?php
/**
 * Table of contents: adds anchors to headings and collects them.
 *
 * @package Katuluba_Paul
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Get or set the collected headings for the current article.
 *
 * @param array|null $items Items to store, or null to read.
 * @return array<int,array{level:int,id:string,text:string}>
 */
function kp_toc_store( $items = null ) {
	static $store = array();
	if ( null !== $items ) {
		$store = $items;
	}
	return $store;
}

/**
 * Add ids to h2 and h3 headings and record them.
 *
 * @param string $content Post content.
 * @return string
 */
function kp_add_heading_anchors( $content ) {
	if ( ! is_singular( 'post' ) || ! in_the_loop() || ! is_main_query() ) {
		return $content;
	}

	$items = array();
	$used  = array();

	$content = preg_replace_callback(
		'/<h([23])([^>]*)>(.*?)<\/h\1>/is',
		static function ( $m ) use ( &$items, &$used ) {
			$text = trim( wp_strip_all_tags( $m[3] ) );
			if ( '' === $text ) {
				return $m[0];
			}
			$attrs = $m[2];
			if ( preg_match( '/\sid=["\']([^"\']+)["\']/i', $attrs, $id_match ) ) {
				$id = $id_match[1];
			} else {
				$base = sanitize_title( $text );
				$base = '' === $base ? 'section' : $base;
				$id   = $base;
				$n    = 2;
				while ( isset( $used[ $id ] ) ) {
					$id = $base . '-' . $n;
					++$n;
				}
				$attrs .= ' id="' . esc_attr( $id ) . '"';
			}
			$used[ $id ] = true;
			$items[]     = array(
				'level' => (int) $m[1],
				'id'    => $id,
				'text'  => $text,
			);
			return '<h' . $m[1] . $attrs . '>' . $m[3] . '</h' . $m[1] . '>';
		},
		$content
	);

	kp_toc_store( $items );
	return (string) $content;
}
add_filter( 'the_content', 'kp_add_heading_anchors', 20 );

/**
 * Render the article body so headings are known before the layout is printed.
 *
 * @return string
 */
function kp_article_content() {
	$content = apply_filters( 'the_content', get_the_content( null, false ) );
	return str_replace( ']]>', ']]&gt;', $content );
}

/**
 * Print the table of contents when the article has enough headings.
 */
function kp_render_toc() {
	$items = kp_toc_store();
	if ( '1' !== kp_opt( 'show_toc' ) || count( $items ) < 3 ) {
		return;
	}
	echo '<details class="toc" open><summary class="toc__title">' . kp_icon( 'list' ) . '<span>' . esc_html__( 'On this page', 'katuluba-paul' ) . '</span>' . kp_icon( 'chevron', 'toc__chev' ) . '</summary>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup.
	echo '<nav aria-label="' . esc_attr__( 'Table of contents', 'katuluba-paul' ) . '"><ol class="toc__list">';
	foreach ( $items as $item ) {
		printf(
			'<li class="toc__item toc__item--h%d"><a href="#%s">%s</a></li>',
			(int) $item['level'],
			esc_attr( $item['id'] ),
			esc_html( $item['text'] )
		);
	}
	echo '</ol></nav></details>';
}
