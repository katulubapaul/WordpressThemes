<?php
/**
 * Template helper functions.
 *
 * @package Nkora
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * URL of the page that lists articles.
 *
 * @return string
 */
function nkora_blog_url() {
	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id && 'page' === get_option( 'show_on_front' ) ) {
		return get_permalink( $page_id );
	}
	return home_url( '/' );
}

/**
 * Title of the blog listing page.
 *
 * @return string
 */
function nkora_blog_title() {
	$page_id = (int) get_option( 'page_for_posts' );
	if ( $page_id && 'page' === get_option( 'show_on_front' ) ) {
		return get_the_title( $page_id );
	}
	return __( 'Articles', 'nkora' );
}

/**
 * Estimated reading time in minutes.
 *
 * @param int|WP_Post|null $post Post.
 * @return int
 */
function nkora_reading_time( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return 1;
	}
	$text  = wp_strip_all_tags( strip_shortcodes( $post->post_content ) );
	$words = preg_split( '/\s+/u', trim( $text ), -1, PREG_SPLIT_NO_EMPTY );
	$count = is_array( $words ) ? count( $words ) : 0;
	return max( 1, (int) ceil( $count / 225 ) );
}

/**
 * Reading time label.
 *
 * @param int|WP_Post|null $post Post.
 * @return string
 */
function nkora_reading_time_label( $post = null ) {
	/* translators: %d: minutes. */
	return sprintf( _n( '%d min read', '%d min read', nkora_reading_time( $post ), 'nkora' ), nkora_reading_time( $post ) );
}

/**
 * First visible category of a post.
 *
 * @param int|WP_Post|null $post Post.
 * @return WP_Term|null
 */
function nkora_primary_category( $post = null ) {
	$post = get_post( $post );
	if ( ! $post ) {
		return null;
	}
	$cats = get_the_category( $post->ID );
	if ( empty( $cats ) ) {
		return null;
	}
	$default = (int) get_option( 'default_category' );
	foreach ( $cats as $cat ) {
		if ( (int) $cat->term_id !== $default ) {
			return $cat;
		}
	}
	// Only the default category is assigned: hide it when it is the stock "Uncategorized".
	return 'uncategorized' === $cats[0]->slug ? null : $cats[0];
}

/**
 * Print the category label for a post.
 *
 * @param bool $link Whether the label links to the archive.
 */
function nkora_category_label( $link = true ) {
	$cat = nkora_primary_category();
	if ( ! $cat ) {
		return;
	}
	if ( $link ) {
		printf(
			'<a class="eyebrow" href="%s">%s</a>',
			esc_url( get_category_link( $cat ) ),
			esc_html( $cat->name )
		);
	} else {
		printf( '<span class="eyebrow">%s</span>', esc_html( $cat->name ) );
	}
}

/**
 * Print publication date and reading time.
 *
 * @param array $args Options: author (bool), updated (bool).
 */
function nkora_entry_meta( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'author'  => false,
			'updated' => false,
		)
	);

	echo '<div class="meta">';
	if ( $args['author'] ) {
		printf(
			'<span class="meta__item meta__author">%s</span>',
			esc_html( get_the_author_meta( 'display_name' ) )
		);
	}
	printf(
		'<time class="meta__item" datetime="%s">%s</time>',
		esc_attr( get_the_date( DATE_W3C ) ),
		esc_html( get_the_date() )
	);
	if ( $args['updated'] && get_the_modified_date( 'U' ) - get_the_date( 'U' ) > DAY_IN_SECONDS * 7 ) {
		printf(
			'<span class="meta__item">%s <time datetime="%s">%s</time></span>',
			esc_html__( 'Updated', 'nkora' ),
			esc_attr( get_the_modified_date( DATE_W3C ) ),
			esc_html( get_the_modified_date() )
		);
	}
	printf(
		'<span class="meta__item">%s</span>',
		esc_html( nkora_reading_time_label() )
	);
	echo '</div>';
}

/**
 * Generated artwork used when a post has no featured image.
 *
 * @param int    $seed  Seed number (usually the post ID).
 * @param string $class Extra class.
 * @return string
 */
function nkora_placeholder( $seed = 0, $class = '' ) {
	$s  = abs( (int) $seed );
	$cx = 120 + ( $s * 97 ) % 560;
	$cy = 80 + ( $s * 53 ) % 340;
	$r  = 90 + ( $s * 31 ) % 90;

	$svg  = '<svg class="nkora-ph ' . esc_attr( $class ) . '" viewBox="0 0 800 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true" focusable="false">';
	$svg .= '<rect class="nkora-ph__bg" width="800" height="500"/>';
	$svg .= '<g class="nkora-ph__lines" fill="none" stroke-width="1.5">';
	for ( $i = 1; $i <= 6; $i++ ) {
		$svg .= '<circle cx="' . (int) $cx . '" cy="' . (int) $cy . '" r="' . (int) ( $r + $i * 38 ) . '" opacity="' . esc_attr( number_format( 0.7 - $i * 0.09, 2, '.', '' ) ) . '"/>';
	}
	for ( $i = 0; $i < 9; $i++ ) {
		$y    = 40 + $i * 55;
		$svg .= '<path d="M0 ' . (int) $y . 'H800" opacity="0.18"/>';
	}
	$svg .= '</g>';
	$svg .= '<circle class="nkora-ph__dot" cx="' . (int) $cx . '" cy="' . (int) $cy . '" r="7"/>';
	$svg .= '</svg>';

	return $svg;
}

/**
 * Print a post's featured image, or generated artwork.
 *
 * @param string $size    Image size.
 * @param bool   $eager   Load eagerly (above-the-fold images).
 */
function nkora_post_image( $size = 'nkora-card', $eager = false ) {
	if ( has_post_thumbnail() ) {
		$attr = array( 'class' => 'nkora-img' );
		if ( $eager ) {
			$attr['loading']       = 'eager';
			$attr['fetchpriority'] = 'high';
			$attr['decoding']      = 'async';
		}
		the_post_thumbnail( $size, $attr );
		return;
	}
	echo nkora_placeholder( get_the_ID() ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Escaped inside the function.
}

/**
 * Label for non-standard post formats.
 *
 * @return string
 */
function nkora_format_label() {
	$format = get_post_format();
	if ( ! $format || 'standard' === $format ) {
		return '';
	}
	return (string) get_post_format_string( $format );
}

/**
 * Categories for filter pills, without the default "Uncategorized" term.
 *
 * @param array $args get_categories() args.
 * @return WP_Term[]
 */
function nkora_get_categories( $args = array() ) {
	$args = wp_parse_args(
		$args,
		array(
			'orderby'    => 'count',
			'order'      => 'DESC',
			'hide_empty' => true,
		)
	);
	$cats = get_categories( $args );
	if ( ! is_array( $cats ) ) {
		return array();
	}
	$default = get_term( (int) get_option( 'default_category' ), 'category' );
	return array_values(
		array_filter(
			$cats,
			static function ( $cat ) use ( $default ) {
				return ! ( $default instanceof WP_Term && 'uncategorized' === $default->slug && $cat->term_id === $default->term_id );
			}
		)
	);
}

/**
 * Print category filter pills.
 */
function nkora_category_filter() {
	$cats = nkora_get_categories();
	if ( empty( $cats ) ) {
		return;
	}
	$all_active = is_home();
	echo '<nav class="filter" aria-label="' . esc_attr__( 'Filter articles by topic', 'nkora' ) . '"><ul class="filter__list">';
	printf(
		'<li><a class="pill%s" href="%s"%s>%s</a></li>',
		$all_active ? ' is-active' : '',
		esc_url( nkora_blog_url() ),
		$all_active ? ' aria-current="page"' : '',
		esc_html__( 'All', 'nkora' )
	);
	foreach ( $cats as $cat ) {
		$active = is_category( $cat->term_id );
		printf(
			'<li><a class="pill%s" href="%s"%s>%s</a></li>',
			$active ? ' is-active' : '',
			esc_url( get_category_link( $cat ) ),
			$active ? ' aria-current="page"' : '',
			esc_html( $cat->name )
		);
	}
	echo '</ul></nav>';
}

/**
 * Pagination for the main or a custom query.
 *
 * @param WP_Query|null $query Query.
 */
function nkora_pagination( $query = null ) {
	global $wp_query;
	$q = $query ? $query : $wp_query;
	if ( ! $q || $q->max_num_pages < 2 ) {
		return;
	}
	$current = max( 1, (int) get_query_var( 'paged' ) );
	$links   = paginate_links(
		array(
			'total'     => (int) $q->max_num_pages,
			'current'   => $current,
			'mid_size'  => 1,
			'end_size'  => 1,
			'type'      => 'array',
			'prev_text' => nkora_icon( 'arrow-left' ) . '<span class="screen-reader-text">' . esc_html__( 'Previous page', 'nkora' ) . '</span>',
			'next_text' => '<span class="screen-reader-text">' . esc_html__( 'Next page', 'nkora' ) . '</span>' . nkora_icon( 'arrow-right' ),
		)
	);
	if ( empty( $links ) ) {
		return;
	}
	echo '<nav class="pagination" aria-label="' . esc_attr__( 'Pagination', 'nkora' ) . '"><ul class="pagination__list">';
	foreach ( $links as $link ) {
		echo '<li>' . wp_kses_post( $link ) . '</li>';
	}
	echo '</ul></nav>';
}

/**
 * Breadcrumb trail as [label, url] pairs. The last item has an empty URL.
 *
 * @return array<int,array{0:string,1:string}>
 */
function nkora_breadcrumb_items() {
	if ( is_front_page() ) {
		return array();
	}

	$items   = array();
	$items[] = array( __( 'Home', 'nkora' ), home_url( '/' ) );

	$blog_is_page = (int) get_option( 'page_for_posts' ) && 'page' === get_option( 'show_on_front' );

	if ( is_home() ) {
		$items[] = array( nkora_blog_title(), '' );
	} elseif ( is_singular( 'post' ) ) {
		if ( $blog_is_page ) {
			$items[] = array( nkora_blog_title(), nkora_blog_url() );
		}
		$cat = nkora_primary_category();
		if ( $cat ) {
			$items[] = array( $cat->name, get_category_link( $cat ) );
		}
		$items[] = array( get_the_title(), '' );
	} elseif ( is_page() ) {
		$ancestors = array_reverse( get_post_ancestors( get_queried_object_id() ) );
		foreach ( $ancestors as $ancestor_id ) {
			$items[] = array( get_the_title( $ancestor_id ), get_permalink( $ancestor_id ) );
		}
		$items[] = array( get_the_title( get_queried_object_id() ), '' );
	} elseif ( is_category() ) {
		if ( $blog_is_page ) {
			$items[] = array( nkora_blog_title(), nkora_blog_url() );
		}
		$term = get_queried_object();
		if ( $term instanceof WP_Term ) {
			$parents = array_reverse( get_ancestors( $term->term_id, 'category', 'taxonomy' ) );
			foreach ( $parents as $parent_id ) {
				$parent = get_term( $parent_id, 'category' );
				if ( $parent instanceof WP_Term ) {
					$items[] = array( $parent->name, get_category_link( $parent ) );
				}
			}
			$items[] = array( $term->name, '' );
		}
	} elseif ( is_search() ) {
		$items[] = array( __( 'Search', 'nkora' ), '' );
	} elseif ( is_404() ) {
		$items[] = array( __( 'Page not found', 'nkora' ), '' );
	} else {
		if ( $blog_is_page ) {
			$items[] = array( nkora_blog_title(), nkora_blog_url() );
		}
		$items[] = array( wp_strip_all_tags( get_the_archive_title() ), '' );
	}

	return $items;
}

/**
 * Print breadcrumb navigation.
 */
function nkora_breadcrumbs() {
	$items = nkora_breadcrumb_items();
	if ( count( $items ) < 2 ) {
		return;
	}
	$last = count( $items ) - 1;
	echo '<nav class="breadcrumbs" aria-label="' . esc_attr__( 'Breadcrumb', 'nkora' ) . '"><ol>';
	foreach ( $items as $i => $item ) {
		if ( $i === $last || '' === $item[1] ) {
			printf( '<li><span aria-current="page">%s</span></li>', esc_html( wp_trim_words( $item[0], 8, '…' ) ) );
		} else {
			printf( '<li><a href="%s">%s</a></li>', esc_url( $item[1] ), esc_html( $item[0] ) );
		}
	}
	echo '</ol></nav>';
}

/**
 * Social profile links configured in the Customizer.
 *
 * @param string $class Extra class for the list.
 */
function nkora_social_links( $class = '' ) {
	$out = '';
	foreach ( nkora_social_networks() as $key => $label ) {
		$url = nkora_opt( 'social_' . $key );
		if ( ! $url ) {
			continue;
		}
		$out .= sprintf(
			'<li><a class="icon-link" href="%s" rel="me noopener" target="_blank"><span class="screen-reader-text">%s</span>%s</a></li>',
			esc_url( $url ),
			esc_html( $label ),
			nkora_icon( $key )
		);
	}
	$email = nkora_contact_email( false );
	if ( $email ) {
		$out .= sprintf(
			'<li><a class="icon-link" href="%s"><span class="screen-reader-text">%s</span>%s</a></li>',
			esc_url( 'mailto:' . antispambot( $email ) ),
			esc_html__( 'Email', 'nkora' ),
			nkora_icon( 'mail' )
		);
	}
	if ( '' === $out ) {
		return;
	}
	echo '<ul class="social ' . esc_attr( $class ) . '">' . $out . '</ul>'; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Built from escaped parts above.
}

/**
 * Public contact email, or the admin email when $fallback is true.
 *
 * @param bool $fallback Use admin email when none is configured.
 * @return string
 */
function nkora_contact_email( $fallback = true ) {
	$email = sanitize_email( nkora_opt( 'contact_email' ) );
	if ( ! $email && $fallback ) {
		$email = (string) get_option( 'admin_email' );
	}
	return $email;
}

/**
 * Share links for a post.
 *
 * @param string $context Extra class.
 */
function nkora_share_links( $context = '' ) {
	$url   = rawurlencode( get_permalink() );
	$title = rawurlencode( wp_strip_all_tags( get_the_title() ) );

	$networks = array(
		'x'        => array( 'X', 'https://twitter.com/intent/tweet?url=' . $url . '&text=' . $title ),
		'linkedin' => array( 'LinkedIn', 'https://www.linkedin.com/sharing/share-offsite/?url=' . $url ),
		'facebook' => array( 'Facebook', 'https://www.facebook.com/sharer/sharer.php?u=' . $url ),
		'whatsapp' => array( 'WhatsApp', 'https://wa.me/?text=' . $title . '%20' . $url ),
		'mail'     => array( __( 'Email', 'nkora' ), 'mailto:?subject=' . $title . '&body=' . $url ),
	);

	echo '<div class="share ' . esc_attr( $context ) . '"><span class="share__label">' . esc_html__( 'Share', 'nkora' ) . '</span><ul class="share__list">';
	foreach ( $networks as $key => $net ) {
		$is_mail = 'mail' === $key;
		printf(
			'<li><a class="icon-link" href="%s"%s><span class="screen-reader-text">%s</span>%s</a></li>',
			esc_url( $net[1], array( 'http', 'https', 'mailto' ) ),
			$is_mail ? '' : ' target="_blank" rel="noopener noreferrer"',
			/* translators: %s: network name. */
			esc_html( sprintf( __( 'Share on %s', 'nkora' ), $net[0] ) ),
			nkora_icon( $key ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup.
		);
	}
	printf(
		'<li><button type="button" class="icon-link" data-copy-link="%s"><span class="screen-reader-text">%s</span>%s</button></li>',
		esc_url( get_permalink() ),
		esc_html__( 'Copy link', 'nkora' ),
		nkora_icon( 'link' ) // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Static markup.
	);
	echo '</ul><span class="share__status" role="status" aria-live="polite"></span></div>';
}

/**
 * Query related posts: same categories first, then recent posts.
 *
 * @param int $count Number of posts.
 * @return WP_Query
 */
function nkora_related_query( $count = 3 ) {
	$post_id = get_the_ID();
	$default = (int) get_option( 'default_category' );
	$cat_ids = array_values( array_diff( wp_get_post_categories( $post_id ), array( $default ) ) );

	$base = array(
		'post_type'           => 'post',
		'posts_per_page'      => $count,
		'post__not_in'        => array( $post_id ),
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'fields'              => 'ids',
	);

	$ids = array();
	if ( $cat_ids ) {
		$related = new WP_Query( array_merge( $base, array( 'category__in' => $cat_ids ) ) );
		$ids     = $related->posts;
	}
	if ( count( $ids ) < $count ) {
		$recent = new WP_Query( array_merge( $base, array( 'post__not_in' => array_merge( array( $post_id ), $ids ) ) ) );
		$ids    = array_merge( $ids, $recent->posts );
	}
	$ids = array_slice( array_map( 'intval', $ids ), 0, $count );

	return new WP_Query(
		array(
			'post_type'           => 'post',
			'post__in'            => $ids ? $ids : array( 0 ),
			'orderby'             => 'post__in',
			'posts_per_page'      => $count,
			'ignore_sticky_posts' => true,
			'no_found_rows'       => true,
		)
	);
}

/**
 * Editor's picks: posts flagged in the editor, falling back to the most commented.
 *
 * @param int $count Number of posts.
 * @param int $exclude Post ID to exclude.
 * @return WP_Query
 */
function nkora_picks_query( $count = 4, $exclude = 0 ) {
	$args = array(
		'post_type'           => 'post',
		'posts_per_page'      => $count,
		'ignore_sticky_posts' => true,
		'no_found_rows'       => true,
		'meta_key'            => '_nkora_editors_pick', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_key
		'meta_value'          => '1', // phpcs:ignore WordPress.DB.SlowDBQuery.slow_db_query_meta_value
	);
	if ( $exclude ) {
		$args['post__not_in'] = array( $exclude );
	}
	return new WP_Query( $args );
}

/**
 * Archive description with fallbacks.
 *
 * @return string
 */
function nkora_archive_description() {
	$desc = get_the_archive_description();
	return $desc ? $desc : '';
}
