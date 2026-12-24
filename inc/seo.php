<?php
/**
 * SEO for the target keyword "the Islamic Dilemma".
 * Title, meta description, canonical and Open Graph. Structured data is in
 * inc/schema.php. Every part steps aside when Yoast, Rank Math or SEOPress is active.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

define( 'INJIL_HELP_KEYWORD', 'the Islamic Dilemma' );
define( 'INJIL_HELP_PILLAR_SLUG', 'islamic-dilemma' );

function injil_help_seo_defaults() {
	return apply_filters(
		'injil_help_seo_defaults',
		array(
			'home_title'       => __( 'The Islamic Dilemma, answered', 'injil-help' ),
			'home_description' => __( "The Islamic Dilemma says the Qur'an affirms the gospels it contradicts. A sourced answer: what the Injil (Injeel) is, and what the Qur'an says about Jesus.", 'injil-help' ),
			'pillar_title'     => __( 'The Islamic Dilemma explained', 'injil-help' ),
		)
	);
}

function injil_help_is_pillar() {
	return is_page( INJIL_HELP_PILLAR_SLUG );
}

/** Default social image: the bundled Birmingham Qur'an manuscript (public domain), or the URL set in Theme Options. */
function injil_help_default_og_image() {
	return apply_filters( 'injil_help_default_og_image', get_stylesheet_directory_uri() . '/assets/images/og-default.jpg' );
}

/*
 * Title tag. Every title on the site is "<page part> | <site name>" and stays under 60
 * characters (SSOT.md). The page part is the short title in inc/data/seo-titles.json when the
 * page has one, else the page title, fitted to what the site name leaves.
 */
const INJIL_HELP_TITLE_MAX = 59;

/** The short titles for the title tag, keyed by page path. */
function injil_help_seo_titles() {
	static $map = null;
	if ( null === $map ) {
		$map = array_filter( injil_help_data_file( 'seo-titles' ), 'is_string' );
	}
	return $map;
}

/**
 * A title cut to at most $max characters: whole if it fits, else the part before its colon or
 * its bracket when that keeps at least half the room, else whole words with the trailing
 * punctuation dropped.
 */
function injil_help_title_fit( $text, $max ) {
	$text = trim( preg_replace( '/\s+/u', ' ', (string) $text ) );
	if ( $max < 1 || mb_strlen( $text ) <= $max ) {
		return $max < 1 ? '' : $text;
	}
	foreach ( array( ': ', ' (' ) as $cut ) {
		$pos = mb_strpos( $text, $cut );
		if ( false !== $pos && $pos >= $max / 2 && $pos <= $max ) {
			return mb_substr( $text, 0, $pos );
		}
	}
	$cut = mb_substr( $text, 0, $max + 1 );
	$cut = false !== mb_strrpos( $cut, ' ' ) ? mb_substr( $cut, 0, mb_strrpos( $cut, ' ' ) ) : mb_substr( $text, 0, $max );
	return rtrim( $cut, " ,;:–-" );
}

/** The page part of the title for the current request. */
function injil_help_title_part() {
	$d = injil_help_seo_defaults();
	if ( is_front_page() ) {
		return $d['home_title'];
	}
	if ( injil_help_is_pillar() ) {
		return $d['pillar_title'];
	}
	if ( is_singular() ) {
		$post   = get_queried_object();
		$titles = injil_help_seo_titles();
		$path   = $post && 'page' === $post->post_type ? get_page_uri( $post ) : ( $post && 'post' === $post->post_type ? 'journal/' . $post->post_name : '' );
		return $titles[ $path ] ?? wp_strip_all_tags( get_the_title( $post ) );
	}
	if ( is_search() ) {
		/* translators: %s: the search terms */
		return sprintf( __( 'Search: %s', 'injil-help' ), get_search_query( false ) );
	}
	if ( is_404() ) {
		return __( 'Page not found', 'injil-help' );
	}
	if ( is_archive() ) {
		return wp_strip_all_tags( get_the_archive_title() );
	}
	return '';
}

/** The site name as the title tag carries it, fitted to the whole length on its own. */
function injil_help_title_site() {
	return injil_help_title_fit( wp_strip_all_tags( get_bloginfo( 'name' ) ), INJIL_HELP_TITLE_MAX );
}

/** The characters left for the page part beside " | " and the site name; never below 0. */
function injil_help_title_room() {
	return max( 0, INJIL_HELP_TITLE_MAX - mb_strlen( ' | ' . injil_help_title_site() ) );
}

/** The whole title: "<page part> | <site name>", under 60 characters. */
function injil_help_document_title() {
	$site = injil_help_title_site();
	$part = injil_help_title_fit( injil_help_title_part(), injil_help_title_room() );
	return '' !== $part ? $part . ' | ' . $site : $site;
}

add_filter(
	'pre_get_document_title',
	function ( $title ) {
		return injil_help_schema_enabled() ? injil_help_document_title() : $title;
	}
);

// With an SEO plugin in charge of the head, its title follows the same rule.
foreach ( array( 'rank_math/frontend/title', 'wpseo_title', 'seopress_titles_title' ) as $injil_help_title_hook ) {
	add_filter(
		$injil_help_title_hook,
		function () {
			return injil_help_document_title();
		},
		99
	);
}
unset( $injil_help_title_hook );

/**
 * A meta description of at most $max characters: the whole text when it fits, else the
 * sentences that fit (at least half the length), else the words that fit with an ellipsis.
 * The Google SEO Starter Guide asks for a sentence or two; search results show about 160.
 */
function injil_help_trim_description( $text, $max = 160 ) {
	$text = trim( preg_replace( '/\s+/', ' ', (string) $text ) );
	if ( mb_strlen( $text ) <= $max ) {
		return $text;
	}
	$cut = mb_substr( $text, 0, $max );
	if ( preg_match( '/^(.{' . (int) ( $max / 2 ) . ',})[.!?](\s|$)/u', $cut, $m ) ) {
		return trim( $m[1] ) . '.';
	}
	$cut = preg_replace( '/\s+\S*$/u', '', mb_substr( $text, 0, $max - 1 ) );
	return rtrim( $cut, ' ,;:' ) . '…';
}

/**
 * The theme's description of the category being shown, from `categories` in inc/data/text.json,
 * for a Journal category the owner has not described; '' for any other term.
 */
function injil_help_category_description() {
	$term = is_category() ? get_queried_object() : null;
	if ( ! $term instanceof WP_Term || ! function_exists( 'injil_help_text' ) ) {
		return '';
	}
	return (string) injil_help_text( 'categories', $term->slug );
}

function injil_help_meta_description() {
	$d = injil_help_seo_defaults();
	if ( is_front_page() ) {
		return injil_help_trim_description( $d['home_description'] );
	}
	if ( is_singular() ) {
		$post = get_queried_object();
		if ( has_excerpt( $post ) ) {
			return injil_help_trim_description( wp_strip_all_tags( get_the_excerpt( $post ) ) );
		}
		return injil_help_trim_description( wp_strip_all_tags( strip_shortcodes( $post->post_content ) ) );
	}
	if ( is_category() || is_tag() ) {
		$own = trim( wp_strip_all_tags( (string) term_description() ) );
		return injil_help_trim_description( '' !== $own ? $own : injil_help_category_description() );
	}
	return injil_help_trim_description( get_bloginfo( 'description' ) );
}

/**
 * Search result pages, the 404 page and tag archives are not indexed: a tag archive lists the same few
 * Journal entries as its category. Links on the 404 page and the tag archives are still followed.
 */
add_filter(
	'wp_robots',
	function ( $robots ) {
		if ( is_search() || is_404() || is_tag() ) {
			$robots['noindex'] = true;
		}
		if ( is_404() || is_tag() ) {
			$robots['follow'] = true;
		}
		return $robots;
	}
);

// Rank Math prints its own robots tag and sitemap, so tag archives are kept out of both there too.
add_filter(
	'rank_math/frontend/robots',
	function ( $robots ) {
		if ( is_tag() ) {
			$robots['index']  = 'noindex';
			$robots['follow'] = 'follow';
		}
		return $robots;
	}
);
add_filter(
	'rank_math/sitemap/exclude_taxonomy',
	function ( $exclude, $taxonomy ) {
		return 'post_tag' === $taxonomy ? true : $exclude;
	},
	10,
	2
);

/** Core's sitemap lists no address that is kept out of the index. */
add_filter(
	'wp_sitemaps_taxonomies',
	function ( $taxonomies ) {
		unset( $taxonomies['post_tag'] );
		return $taxonomies;
	}
);

/**
 * The links between Home and the page itself, as [ name, url ] pairs: the page's ancestors, and
 * for a Journal post the Journal page (injil_help_journal_breadcrumb() in inc/journal.php); the
 * filter injil_help_breadcrumb_trail can change the list. The visible row and the BreadcrumbList both read this list, so they always match.
 */
function injil_help_breadcrumb_parents( $post ) {
	$items = array();
	foreach ( array_reverse( get_post_ancestors( $post ) ) as $ancestor ) {
		$items[] = array( wp_strip_all_tags( get_the_title( $ancestor ) ), get_permalink( $ancestor ) );
	}
	if ( function_exists( 'injil_help_journal_breadcrumb' ) ) {
		$items = injil_help_journal_breadcrumb( $items, $post );
	}
	return (array) apply_filters( 'injil_help_breadcrumb_trail', $items, $post );
}

/**
 * The visible breadcrumb row at the top of every page below the front page: Home, the parent
 * pages, the page itself. It mirrors the BreadcrumbList in the structured data, as the guide
 * asks ("a row of internal links at the top or bottom of the page").
 */
function injil_help_breadcrumb_html( $post ) {
	$items = array( array( __( 'Home', 'injil-help' ), home_url( '/' ) ) );
	foreach ( injil_help_breadcrumb_parents( $post ) as $item ) {
		$items[] = $item;
	}
	$html = '<nav class="ih-breadcrumb" aria-label="' . esc_attr__( 'Breadcrumb', 'injil-help' ) . '"><ol>';
	foreach ( $items as $item ) {
		$html .= '<li><a href="' . esc_url( $item[1] ) . '">' . esc_html( $item[0] ) . '</a></li>';
	}
	$html .= '<li aria-current="page">' . esc_html( wp_strip_all_tags( get_the_title( $post ) ) ) . '</li></ol></nav>';
	return apply_filters( 'injil_help_breadcrumb_html', $html, $post ); // inc/rank-math.php swaps in Rank Math's trail
}

add_filter(
	'the_content',
	function ( $content ) {
		// Block templates render the Post Content block outside a classic loop, so in_the_loop() is not checked (as in inc/share.php); the queried object is matched instead.
		if ( ! is_singular( array( 'page', 'post' ) ) || is_front_page() || ! is_main_query() || doing_filter( 'get_the_excerpt' ) ) {
			return $content;
		}
		$post = get_queried_object();
		if ( ! $post || get_the_ID() !== $post->ID || false !== strpos( $content, 'class="ih-breadcrumb"' ) ) {
			return $content;
		}
		return injil_help_breadcrumb_html( $post ) . $content;
	},
	5
);

/**
 * The address of a term archive, or '' when the queried object is no term or its taxonomy is not
 * registered (a plugin that registered it was switched off). get_term_link() on such a term reads
 * the query_var of a taxonomy that does not exist and warns in taxonomy.php.
 *
 * @param mixed $term The queried object.
 * @return string
 */
function injil_help_term_link( $term ) {
	if ( ! $term instanceof WP_Term || ! taxonomy_exists( $term->taxonomy ) ) {
		return '';
	}
	$link = get_term_link( $term );
	return is_wp_error( $link ) ? '' : (string) $link;
}

/**
 * The canonical address of a view that is not singular (core prints the singular one): the front
 * page, a term, post type, date or posts-page archive, with its page number. Search, 404 and author
 * views get none.
 */
function injil_help_archive_canonical() {
	if ( is_search() || is_404() || is_author() ) {
		return '';
	}
	$url = '';
	if ( is_front_page() ) {
		$url = home_url( '/' );
	} elseif ( is_home() ) {
		$page = (int) get_option( 'page_for_posts' );
		$url  = $page ? (string) get_permalink( $page ) : home_url( '/' );
	} elseif ( is_category() || is_tag() || is_tax() ) {
		$url = injil_help_term_link( get_queried_object() );
	} elseif ( is_post_type_archive() ) {
		$type = get_query_var( 'post_type' );
		$url  = (string) get_post_type_archive_link( is_array( $type ) ? (string) reset( $type ) : (string) $type );
	} elseif ( is_year() || is_month() || is_day() ) {
		$y   = (int) get_query_var( 'year' );
		$m   = (int) get_query_var( 'monthnum' );
		$d   = (int) get_query_var( 'day' );
		$url = is_day() ? get_day_link( $y, $m, $d ) : ( is_month() ? get_month_link( $y, $m ) : get_year_link( $y ) );
	}
	$paged = (int) get_query_var( 'paged' );
	if ( $url && $paged > 1 ) {
		$url = trailingslashit( $url ) . user_trailingslashit( 'page/' . $paged, 'paged' );
	}
	return $url;
}

/*
 * No author archives and no users sitemap. Every page is published under the site's name, so an
 * author archive repeats the site under the account's name; it goes to the About page instead.
 */
add_filter(
	'wp_sitemaps_add_provider',
	function ( $provider, $name ) {
		return 'users' === $name ? false : $provider;
	},
	10,
	2
);
add_action(
	'template_redirect',
	function () {
		if ( is_author() ) {
			wp_safe_redirect( home_url( '/about/' ), 301 );
			exit;
		}
	},
	1
);

/* Meta description, canonical, Open Graph, Twitter. */
add_action(
	'wp_head',
	function () {
		if ( ! injil_help_schema_enabled() ) {
			return;
		}
		$desc  = trim( injil_help_meta_description() );
		$url   = is_singular() ? get_permalink() : injil_help_archive_canonical();
		$title = wp_get_document_title();
		$img   = is_singular() && has_post_thumbnail() ? get_the_post_thumbnail_url( null, 'large' ) : injil_help_default_og_image();

		if ( $desc ) {
			printf( '<meta name="description" content="%s">' . "\n", esc_attr( $desc ) );
		}
		if ( $url && ! is_singular() ) {
			printf( '<link rel="canonical" href="%s">' . "\n", esc_url( $url ) );
		}
		$og = array(
			'og:type'        => is_singular( 'post' ) || injil_help_is_pillar() ? 'article' : 'website',
			'og:site_name'   => get_bloginfo( 'name' ),
			'og:title'       => $title,
			'og:description' => $desc,
			'og:url'         => $url,
			'og:locale'      => str_replace( '-', '_', get_bloginfo( 'language' ) ),
			'og:image'       => $img,
		);
		foreach ( array_filter( $og ) as $k => $v ) {
			printf( '<meta property="%s" content="%s">' . "\n", esc_attr( $k ), esc_attr( $v ) );
		}
		printf( '<meta name="twitter:card" content="%s">' . "\n", $img ? 'summary_large_image' : 'summary' );
	},
	1
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
