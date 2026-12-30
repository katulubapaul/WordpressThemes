<?php
/**
 * SEO meta tags and structured data. Skipped when a dedicated SEO plugin is active.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Is a known SEO plugin handling meta and schema?
 *
 * @return bool
 */
function nkora_seo_plugin_active() {
	return defined( 'WPSEO_VERSION' ) || defined( 'RANK_MATH_VERSION' ) || defined( 'AIOSEO_VERSION' ) || defined( 'SEOPRESS_VERSION' ) || defined( 'THE_SEO_FRAMEWORK_VERSION' );
}

/**
 * Description for the current view.
 *
 * @return string
 */
function nkora_meta_description() {
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			if ( has_excerpt( $post ) ) {
				return wp_strip_all_tags( $post->post_excerpt );
			}
			$text = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
			return wp_trim_words( $text, 30, '…' );
		}
	}
	if ( is_category() || is_tag() || is_tax() ) {
		$desc = term_description();
		if ( $desc ) {
			return wp_trim_words( wp_strip_all_tags( $desc ), 30, '…' );
		}
	}
	return (string) get_bloginfo( 'description' );
}

/**
 * Print description, Open Graph and Twitter tags.
 */
function nkora_meta_tags() {
	if ( nkora_seo_plugin_active() || is_404() ) {
		return;
	}

	$desc  = nkora_meta_description();
	$title = wp_get_document_title();
	$url   = is_singular() ? get_permalink() : ( ( is_home() || is_archive() ) ? get_pagenum_link( 1 ) : home_url( '/' ) );
	$type  = is_singular( 'post' ) ? 'article' : 'website';
	$image = '';

	if ( is_singular() && has_post_thumbnail() ) {
		$src   = wp_get_attachment_image_src( get_post_thumbnail_id(), 'nkora-hero' );
		$image = $src ? $src[0] : '';
	}

	if ( is_search() ) {
		echo '<meta name="robots" content="noindex,follow">' . "\n";
	}
	if ( $desc ) {
		echo '<meta name="description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:site_name" content="' . esc_attr( get_bloginfo( 'name' ) ) . '">' . "\n";
	echo '<meta property="og:type" content="' . esc_attr( $type ) . '">' . "\n";
	echo '<meta property="og:title" content="' . esc_attr( $title ) . '">' . "\n";
	if ( $desc ) {
		echo '<meta property="og:description" content="' . esc_attr( $desc ) . '">' . "\n";
	}
	echo '<meta property="og:url" content="' . esc_url( $url ) . '">' . "\n";
	if ( $image ) {
		echo '<meta property="og:image" content="' . esc_url( $image ) . '">' . "\n";
	}
	echo '<meta name="twitter:card" content="' . esc_attr( $image ? 'summary_large_image' : 'summary' ) . '">' . "\n";
}
add_action( 'wp_head', 'nkora_meta_tags', 3 );

/**
 * Print one JSON-LD block.
 *
 * @param array $data Schema data.
 */
function nkora_print_jsonld( $data ) {
	echo '<script type="application/ld+json">' . wp_json_encode( $data, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_HEX_TAG | JSON_HEX_AMP ) . '</script>' . "\n"; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- JSON encoded with HEX_TAG.
}

/**
 * Structured data: WebSite, Person, BlogPosting, BreadcrumbList.
 */
function nkora_structured_data() {
	if ( nkora_seo_plugin_active() ) {
		return;
	}

	$site_url = home_url( '/' );
	$same_as  = array();
	foreach ( array_keys( nkora_social_networks() ) as $key ) {
		$link = nkora_opt( 'social_' . $key );
		if ( $link ) {
			$same_as[] = esc_url_raw( $link );
		}
	}
	$person = array(
		'@type'    => 'Person',
		'@id'      => $site_url . '#author',
		'name'     => nkora_author( 'name' ),
		'jobTitle' => nkora_author( 'role' ),
		'url'      => $site_url,
	);
	if ( '' === $person['jobTitle'] ) {
		unset( $person['jobTitle'] );
	}
	if ( $same_as ) {
		$person['sameAs'] = $same_as;
	}

	if ( is_front_page() ) {
		nkora_print_jsonld(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'WebSite',
				'@id'             => $site_url . '#website',
				'url'             => $site_url,
				'name'            => get_bloginfo( 'name' ),
				'description'     => get_bloginfo( 'description' ),
				'publisher'       => array( '@id' => $site_url . '#author' ),
				'potentialAction' => array(
					'@type'       => 'SearchAction',
					'target'      => home_url( '/?s={search_term_string}' ),
					'query-input' => 'required name=search_term_string',
				),
			)
		);
		nkora_print_jsonld( array_merge( array( '@context' => 'https://schema.org' ), $person ) );
	}

	if ( is_singular( 'post' ) ) {
		$post = get_queried_object();
		if ( $post instanceof WP_Post ) {
			$cat    = nkora_primary_category( $post );
			$schema = array(
				'@context'         => 'https://schema.org',
				'@type'            => 'BlogPosting',
				'mainEntityOfPage' => get_permalink( $post ),
				'headline'         => wp_strip_all_tags( get_the_title( $post ) ),
				'description'      => nkora_meta_description(),
				'datePublished'    => get_the_date( DATE_W3C, $post ),
				'dateModified'     => get_the_modified_date( DATE_W3C, $post ),
				'wordCount'        => str_word_count( wp_strip_all_tags( $post->post_content ) ),
				'author'           => array(
					'@type' => 'Person',
					'name'  => get_the_author_meta( 'display_name', $post->post_author ),
					'url'   => get_author_posts_url( $post->post_author ),
				),
				'publisher'        => $person,
				'inLanguage'       => get_bloginfo( 'language' ),
			);
			if ( $cat ) {
				$schema['articleSection'] = $cat->name;
			}
			if ( has_post_thumbnail( $post ) ) {
				$src = wp_get_attachment_image_src( get_post_thumbnail_id( $post ), 'full' );
				if ( $src ) {
					$schema['image'] = array( $src[0] );
				}
			}
			nkora_print_jsonld( $schema );
		}
	}

	$items = nkora_breadcrumb_items();
	if ( count( $items ) > 1 ) {
		$list = array();
		foreach ( $items as $i => $item ) {
			$entry = array(
				'@type'    => 'ListItem',
				'position' => $i + 1,
				'name'     => $item[0],
			);
			if ( '' !== $item[1] ) {
				$entry['item'] = $item[1];
			}
			$list[] = $entry;
		}
		nkora_print_jsonld(
			array(
				'@context'        => 'https://schema.org',
				'@type'           => 'BreadcrumbList',
				'itemListElement' => $list,
			)
		);
	}
}
add_action( 'wp_head', 'nkora_structured_data', 20 );
