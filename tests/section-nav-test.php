<?php
/**
 * Self-test for the section side navigation (inc/section-nav.php): which sections the list holds,
 * which one is marked, the link to all of them, and the pages that get no list. The theme files
 * are read as they are, with the real narrative data; WordPress is stubbed.
 * Run: php tests/section-nav-test.php
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['ih_filters'] = array();
$GLOBALS['ih_opt']     = array( 'section_nav' => 1 );
$GLOBALS['ih_page']    = array( 'name' => 'john-baptist', 'parent' => 'gospel-according-to-islam' );

function get_stylesheet_directory() {
	return dirname( __DIR__ );
}
function get_stylesheet_directory_uri() {
	return 'https://example.test';
}
function sanitize_title( $s ) {
	return strtolower( trim( preg_replace( '/[^A-Za-z0-9]+/', '-', $s ), '-' ) );
}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function esc_attr( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function esc_url( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function home_url( $p = '' ) {
	return 'https://example.test' . $p;
}
function add_filter( $tag, $fn, $prio = 10 ) {
	$GLOBALS['ih_filters'][ $tag ][] = $fn;
}
function add_action( $tag, $fn, $prio = 10 ) {
	$GLOBALS['ih_filters'][ $tag ][] = $fn;
}
function injil_help_get_option( $k ) {
	return $GLOBALS['ih_opt'][ $k ] ?? 0;
}
function is_page() {
	return ! empty( $GLOBALS['ih_page'] );
}
function in_the_loop() {
	return true;
}
function is_main_query() {
	return true;
}
function get_queried_object() {
	$p = $GLOBALS['ih_page'];
	return (object) array( 'post_name' => $p['name'], 'post_parent' => 1 );
}
function get_post( $id ) {
	return (object) array( 'post_name' => $GLOBALS['ih_page']['parent'] );
}

require dirname( __DIR__ ) . '/inc/gospel-islam.php';
require dirname( __DIR__ ) . '/inc/section-nav.php';

$pass = 0;
$fail = 0;
function t_is( string $name, $got, $want ): void {
	global $pass, $fail;
	if ( $got === $want ) {
		++$pass;
		return;
	}
	++$fail;
	echo "FAIL $name\n  got:  " . json_encode( $got, JSON_UNESCAPED_UNICODE ) . "\n  want: " . json_encode( $want, JSON_UNESCAPED_UNICODE ) . "\n";
}
function t_apply( string $content ): string {
	foreach ( $GLOBALS['ih_filters']['the_content'] as $fn ) {
		$content = $fn( $content );
	}
	return $content;
}

$nar = injil_help_narrative_data();
$n   = injil_help_gospel_section_number( 'john-baptist' );
t_is( 'the slug is a section', $n > 0, true );

$html = injil_help_section_nav_html( $n );
$chapter = (int) $nar['sections'][ $n ]['chapter'];
$want    = array_keys( array_filter( $nar['sections'], static fn( $s ) => (int) $s['chapter'] === $chapter ) );
preg_match_all( '#<li[^>]*><a href="[^"]+gospel-according-to-islam/([^/"]+)/"#', $html, $m );
t_is( 'one link per section of the chapter', count( $m[1] ), count( $want ) );
t_is( 'the links are the chapter\'s sections in order', array_map( 'injil_help_gospel_section_number', $m[1] ), $want );
t_is( 'exactly one item is current', substr_count( $html, 'aria-current="page"' ), 1 );
t_is( 'the current item is this section', 1 === preg_match( '#class="is-current"><a href="[^"]*/john-baptist/" aria-current="page"#', $html ), true );
t_is( 'a link to all the sections', false !== strpos( $html, 'All ' . count( $nar['sections'] ) . ' sections' ), true );
t_is( 'the chapter heading', false !== strpos( $html, 'Chapter ' . $chapter . ': ' ), true );

t_is( 'the page content is wrapped', 1 === preg_match( '#^<div class="ih-sec-layout"><nav .*</nav><div class="ih-sec-main is-layout-constrained"><p>Text</p></div></div>$#s', t_apply( '<p>Text</p>' ) ), true );

$GLOBALS['ih_opt']['section_nav'] = 0;
t_is( 'the option switches it off', t_apply( '<p>Text</p>' ), '<p>Text</p>' );
$GLOBALS['ih_opt']['section_nav'] = 1;

$GLOBALS['ih_page'] = array( 'name' => 'introduction', 'parent' => 'gospel-according-to-islam' );
t_is( 'the Introduction gets none', t_apply( '<p>Text</p>' ), '<p>Text</p>' );
$GLOBALS['ih_page'] = array( 'name' => 'john-baptist', 'parent' => 'journal' );
t_is( 'a page elsewhere gets none', t_apply( '<p>Text</p>' ), '<p>Text</p>' );
$GLOBALS['ih_page'] = array();
t_is( 'a post gets none', t_apply( '<p>Text</p>' ), '<p>Text</p>' );

// Every section is in exactly one chapter list.
$seen = array();
foreach ( array_keys( $nar['sections'] ) as $k ) {
	preg_match_all( '#aria-current="page"#', injil_help_section_nav_html( $k ), $c );
	$seen[ $k ] = count( $c[0] );
}
t_is( 'each of the sections marks itself once', array_unique( array_values( $seen ) ), array( 1 ) );

echo "$pass passed, $fail failed\n";
exit( $fail ? 1 : 0 );
