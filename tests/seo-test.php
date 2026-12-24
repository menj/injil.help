<?php
/**
 * Self-test for what search engines read (inc/seo.php and the excerpts of the starter pages), and
 * for the font files. Run: php tests/seo-test.php
 *
 * WordPress is stubbed. The test checks that every starter page has its own description of 70 to 160
 * characters, that the four Journal categories have one and an owner's own text wins over it, that
 * tag archives are kept out of the index and both sitemaps, and that every font theme.json and the
 * preload name is in assets/fonts. Exit code 0 on success.
 *
 * @package injil-help
 */

// A command-line script: a web request to it gets a 404 and nothing runs.
if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'INJIL_HELP_VERSION', 'test' );
define( 'INJIL_HELP_OPTION', 'injil_help_options' );
$GLOBALS['ih_filters'] = array();
$GLOBALS['ih_view']    = '';
$GLOBALS['ih_term']    = null;
$GLOBALS['ih_owntext'] = '';

class WP_Term {
	public $slug = '';
}
function add_filter( $hook, $cb ) {
	$GLOBALS['ih_filters'][ $hook ][] = $cb;
}
function add_action() {}
function add_shortcode() {}
function apply_filters( $hook, $value ) {
	return $value;
}
function get_option( $name, $default = false ) {
	return $default;
}
function __( $s ) {
	return $s;
}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function esc_url( $s ) {
	return (string) $s;
}
function wp_strip_all_tags( $s ) {
	return trim( strip_tags( (string) $s ) );
}
function number_format_i18n( $n ) {
	return number_format( (float) $n );
}
function wp_json_encode( $v, $f = 0 ) {
	return json_encode( $v, $f );
}
function home_url( $p = '' ) {
	return 'https://injil.help' . $p;
}
function get_stylesheet_directory() {
	return dirname( __DIR__ );
}
function get_stylesheet_directory_uri() {
	return 'https://injil.help/theme';
}
function get_bloginfo() {
	return 'The Rightly-Guided Injīl';
}
function is_front_page() {
	return false;
}
function is_singular() {
	return false;
}
function is_search() {
	return 'search' === $GLOBALS['ih_view'];
}
function is_404() {
	return '404' === $GLOBALS['ih_view'];
}
function is_category() {
	return 'category' === $GLOBALS['ih_view'];
}
function is_tag() {
	return 'tag' === $GLOBALS['ih_view'];
}
function get_queried_object() {
	return $GLOBALS['ih_term'];
}
function term_description() {
	return $GLOBALS['ih_owntext'];
}

$ih_theme = dirname( __DIR__ );
foreach ( glob( $ih_theme . '/inc/*.php' ) as $file ) {
	if ( preg_match( '/^(data|markup|gospel-islam|quran-jesus|tafsir|starter-content|starter-content-pages|seo|journal|woven.*|images)\.php$/', basename( $file ) ) ) {
		require_once $file;
	}
}

$fail = 0;
function ih_check( $ok, $what ) {
	global $fail;
	if ( ! $ok ) {
		++$fail;
		fwrite( STDERR, "FAIL: $what\n" );
	}
}
/** The value after every callback the theme hooked to a filter. */
function ih_run( $hook, $value, ...$more ) {
	foreach ( $GLOBALS['ih_filters'][ $hook ] ?? array() as $cb ) {
		$value = $cb( $value, ...$more );
	}
	return $value;
}

// ---------- Descriptions ----------
$pages = injil_help_starter_pages();
ih_check( count( $pages ) > 150, count( $pages ) . ' starter pages were built' );
$seen = array();
foreach ( $pages as $def ) {
	if ( 'privacy-policy' === $def['path'] ) {
		continue; // the owner's to word; it is published by hand.
	}
	$text = injil_help_trim_description( $def['excerpt'] ?? '' );
	$len  = mb_strlen( $text );
	ih_check( $len >= 70 && $len <= 160, "{$def['path']}: a description of $len characters" );
	ih_check( ! isset( $seen[ $text ] ), "{$def['path']} and " . ( $seen[ $text ] ?? '' ) . ' share a description' );
	$seen[ $text ] = $def['path'];
}
foreach ( injil_help_seo_titles() as $path => $title ) {
	ih_check( mb_strlen( $title ) <= 32, "$path: short title over 32 characters" );
}

// ---------- Categories ----------
$GLOBALS['ih_view'] = 'category';
foreach ( injil_help_data_file( 'posts' ) as $entry ) {
	$term       = new WP_Term();
	$term->slug = str_replace( array( '’', ' ' ), array( '', '-' ), strtolower( $entry['category'] ) );
	$GLOBALS['ih_term'] = $term;
	ih_check( mb_strlen( injil_help_meta_description() ) >= 70, "the category {$term->slug} has a description" );
}
$GLOBALS['ih_owntext'] = '<p>Written by the owner.</p>';
ih_check( 'Written by the owner.' === injil_help_meta_description(), "the owner's own category text comes first" );
$GLOBALS['ih_owntext'] = '';
$GLOBALS['ih_term']    = new WP_Term();
ih_check( '' === injil_help_meta_description(), 'an unknown category gets no made-up description' );

// ---------- Tag archives ----------
$robots = ih_run( 'wp_robots', array() );
ih_check( empty( $robots['noindex'] ), 'a category archive is indexed' );
$GLOBALS['ih_view'] = 'tag';
$robots             = ih_run( 'wp_robots', array() );
ih_check( ! empty( $robots['noindex'] ) && ! empty( $robots['follow'] ), 'a tag archive is noindex, follow' );
ih_check( 'noindex' === ih_run( 'rank_math/frontend/robots', array( 'index' => 'index' ) )['index'], 'and with Rank Math' );
ih_check( array( 'category' => 1 ) === ih_run( 'wp_sitemaps_taxonomies', array( 'category' => 1, 'post_tag' => 1 ) ), 'the sitemap lists categories and no tags' );
ih_check( true === ih_run( 'rank_math/sitemap/exclude_taxonomy', false, 'post_tag' ) && false === ih_run( 'rank_math/sitemap/exclude_taxonomy', false, 'category' ), 'and so does the Rank Math sitemap' );

// ---------- Fonts ----------
$json = (string) file_get_contents( $ih_theme . '/theme.json' );
preg_match_all( '#file:\./(assets/fonts/[^"]+)#', $json, $m );
ih_check( count( $m[1] ) > 20, 'theme.json names its fonts' );
foreach ( $m[1] as $file ) {
	ih_check( is_readable( $ih_theme . '/' . $file ), "$file is in the theme" );
}
preg_match_all( "#'([A-Za-z-]+\.(?:woff2|ttf|otf))'#", (string) file_get_contents( $ih_theme . '/functions.php' ), $m );
ih_check( count( $m[1] ) >= 2, 'functions.php names the fonts it preloads' );
foreach ( $m[1] as $file ) {
	ih_check( false !== strpos( $json, 'assets/fonts/' . $file ), "the preloaded $file is the file theme.json uses" );
}
foreach ( json_decode( $json, true )['settings']['typography']['fontFamilies'] as $family ) {
	if ( in_array( $family['slug'], array( 'sabon', 'garamond' ), true ) ) {
		ih_check( false === strpos( $family['fontFamily'], 'SBL' ), "{$family['slug']} calls for no SBL face (over 1 MB each)" );
	}
}

if ( $fail ) {
	fwrite( STDERR, "$fail check(s) failed\n" );
	exit( 1 );
}
echo 'OK, ' . count( $pages ) . " pages\n";
