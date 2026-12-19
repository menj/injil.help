<?php
/**
 * The Sitemap page: the page list as cards, one per section.
 *
 * The starter Sitemap page holds the page-list block. On that page this module swaps the block's
 * flat list for a jump bar and a card for each section, built when the page loads from the published
 * pages (so a new page appears at once, and an unlisted page stays out). Each card heads with the
 * section page and its count, and lists the pages under it with a line of what each holds. The pages
 * that stand alone are gathered into "Start here" and "About this website"; the Journal posts form the
 * last card. The cards are one list, so the schema code that reads the page-list block still finds
 * every link. The shortcode [ih_sitemap] prints the same thing on any other page.
 *
 * @package injil-help
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The standalone pages and the order of the section cards; a page named in neither is added to the About card. */
function injil_help_sitemap_plan() {
	return apply_filters(
		'injil_help_sitemap_plan',
		array(
			'start'    => array( 'why-islam', 'servant-of-god', 'islamic-dilemma', 'method', 'answers' ),
			'sections' => array( 'gospel-according-to-islam', 'bonus', 'quran', 'gospels', 'paul', 'resources' ),
			'about'    => array( 'about', 'credits', 'corrections', 'contact', 'terms-of-use', 'privacy-policy', 'sitemap' ),
		)
	);
}

/** One line of what a page holds: its excerpt, cut at a word. */
function injil_help_sitemap_blurb( $page ) {
	$text = trim( wp_strip_all_tags( (string) $page->post_excerpt ) );
	if ( '' === $text ) {
		return '';
	}
	return html_entity_decode( wp_trim_words( $text, 16, '…' ), ENT_QUOTES );
}

/** The pages under one page, as a nested list. */
function injil_help_sitemap_branch( $parent_id, $children, $blurbs = true ) {
	if ( empty( $children[ $parent_id ] ) ) {
		return '';
	}
	$out = '<ul>';
	foreach ( $children[ $parent_id ] as $page ) {
		$blurb = $blurbs ? injil_help_sitemap_blurb( $page ) : '';
		$out  .= '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( get_the_title( $page ) ) . '</a>'
			. ( '' !== $blurb ? '<span class="ih-sm-d">' . esc_html( $blurb ) . '</span>' : '' )
			. injil_help_sitemap_branch( $page->ID, $children, false ) . '</li>';
	}
	return $out . '</ul>';
}

/** How many pages sit under a page, at any depth. */
function injil_help_sitemap_count( $parent_id, $children ) {
	$n = 0;
	foreach ( (array) ( $children[ $parent_id ] ?? array() ) as $page ) {
		$n += 1 + injil_help_sitemap_count( $page->ID, $children );
	}
	return $n;
}

/** The whole Sitemap: the jump bar and the cards. */
function injil_help_sitemap_html() {
	$pages = get_pages( array( 'post_status' => 'publish', 'sort_column' => 'menu_order,post_title' ) );
	if ( ! $pages ) {
		return '';
	}
	$by_slug  = array();
	$children = array();
	foreach ( $pages as $page ) {
		$children[ (int) $page->post_parent ][] = $page;
		if ( ! $page->post_parent ) {
			$by_slug[ $page->post_name ] = $page;
		}
	}
	$plan  = injil_help_sitemap_plan();
	$used  = array();
	$cards = array();

	// A flat card: pages that stand alone, each with its line.
	$flat = static function ( $id, $title, $slugs, $extra = array() ) use ( &$used, $by_slug ) {
		$items = '';
		$n     = 0;
		foreach ( array_merge( $slugs, $extra ) as $slug ) {
			if ( empty( $by_slug[ $slug ] ) || isset( $used[ $slug ] ) ) {
				continue;
			}
			$used[ $slug ] = true;
			$page          = $by_slug[ $slug ];
			$blurb         = injil_help_sitemap_blurb( $page );
			$items        .= '<li><a href="' . esc_url( get_permalink( $page ) ) . '">' . esc_html( get_the_title( $page ) ) . '</a>'
				. ( '' !== $blurb ? '<span class="ih-sm-d">' . esc_html( $blurb ) . '</span>' : '' ) . '</li>';
			++$n;
		}
		return $n ? array( 'id' => $id, 'title' => $title, 'count' => $n, 'head' => '', 'list' => '<ul>' . $items . '</ul>' ) : null;
	};

	if ( $card = $flat( 'start', __( 'Start here', 'injil-help' ), $plan['start'] ) ) {
		$cards[] = $card;
	}
	foreach ( $plan['sections'] as $slug ) {
		if ( empty( $by_slug[ $slug ] ) ) {
			continue;
		}
		$used[ $slug ] = true;
		$page          = $by_slug[ $slug ];
		$cards[]       = array(
			'id'    => $slug,
			'title' => get_the_title( $page ),
			'count' => 1 + injil_help_sitemap_count( $page->ID, $children ),
			'head'  => get_permalink( $page ),
			'blurb' => injil_help_sitemap_blurb( $page ),
			'list'  => injil_help_sitemap_branch( $page->ID, $children ),
		);
	}

	// Pages with children that the plan does not name become cards of their own; the rest join "About".
	$extra = array();
	foreach ( $by_slug as $slug => $page ) {
		if ( isset( $used[ $slug ] ) || in_array( $slug, $plan['about'], true ) || in_array( $slug, $plan['start'], true ) || 'journal' === $slug ) {
			continue;
		}
		if ( ! empty( $children[ $page->ID ] ) ) {
			$used[ $slug ] = true;
			$cards[]       = array(
				'id'    => $slug,
				'title' => get_the_title( $page ),
				'count' => 1 + injil_help_sitemap_count( $page->ID, $children ),
				'head'  => get_permalink( $page ),
				'blurb' => injil_help_sitemap_blurb( $page ),
				'list'  => injil_help_sitemap_branch( $page->ID, $children ),
			);
		} else {
			$extra[] = $slug;
		}
	}

	$posts = get_posts( array( 'post_type' => 'post', 'post_status' => 'publish', 'numberposts' => 60, 'suppress_filters' => false ) );
	$jr    = isset( $by_slug['journal'] ) ? $by_slug['journal'] : null;
	if ( $posts ) {
		$items = '';
		foreach ( $posts as $p ) {
			$items .= '<li><a href="' . esc_url( get_permalink( $p ) ) . '">' . esc_html( get_the_title( $p ) ) . '</a></li>';
		}
		$cards[] = array(
			'id'    => 'journal',
			'title' => $jr ? get_the_title( $jr ) : __( 'Journal', 'injil-help' ),
			'count' => count( $posts ) + ( $jr ? 1 : 0 ),
			'head'  => $jr ? get_permalink( $jr ) : '',
			'blurb' => $jr ? injil_help_sitemap_blurb( $jr ) : '',
			'list'  => '<ul>' . $items . '</ul>',
		);
		if ( $jr ) {
			$used['journal'] = true;
		}
	}
	if ( $card = $flat( 'about', __( 'About this website', 'injil-help' ), $plan['about'], $extra ) ) {
		$cards[] = $card;
	}

	$total = 0;
	$jump  = '';
	$list  = '';
	foreach ( $cards as $c ) {
		$total += $c['count'];
		$jump  .= '<a href="#sm-' . esc_attr( $c['id'] ) . '">' . esc_html( $c['title'] ) . ' <span>' . (int) $c['count'] . '</span></a>';
		$title  = '' !== $c['head'] ? '<a href="' . esc_url( $c['head'] ) . '">' . esc_html( $c['title'] ) . '</a>' : esc_html( $c['title'] );
		$list  .= '<li class="ih-sm-card" id="sm-' . esc_attr( $c['id'] ) . '"><h2>' . $title . '<span class="ih-sm-n">' . (int) $c['count'] . '</span></h2>'
			. ( ! empty( $c['blurb'] ) ? '<p class="ih-sm-lead">' . esc_html( $c['blurb'] ) . '</p>' : '' ) . $c['list'] . '</li>';
	}
	/* translators: 1: pages, 2: sections. */
	$intro = sprintf( _n( '%1$d page in %2$d section.', '%1$d pages in %2$d sections.', $total, 'injil-help' ), $total, count( $cards ) );
	return '<div class="ih-sitemap"><p class="ih-sm-intro">' . esc_html( $intro ) . '</p><nav class="ih-sm-jump" aria-label="' . esc_attr__( 'Jump to a section', 'injil-help' ) . '">' . $jump . '</nav>'
		. '<ul class="ih-sm-grid wp-block-page-list">' . $list . '</ul></div>';
}

/** The page-list block on the Sitemap page becomes the cards. */
add_filter(
	'render_block_core/page-list',
	static function ( $html ) {
		return is_page( 'sitemap' ) ? injil_help_sitemap_html() : $html;
	}
);

add_shortcode(
	'ih_sitemap',
	static function () {
		wp_enqueue_style( 'injil-help-sitemap', get_stylesheet_directory_uri() . '/assets/css/sitemap.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		return injil_help_sitemap_html();
	}
);

add_action(
	'wp_enqueue_scripts',
	static function () {
		if ( is_page( 'sitemap' ) ) {
			wp_enqueue_style( 'injil-help-sitemap', get_stylesheet_directory_uri() . '/assets/css/sitemap.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		}
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
