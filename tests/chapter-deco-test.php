<?php
/**
 * Self-test for the chapter art (inc/chapter-deco.php): nothing without an address, a band per slot,
 * different positions, escaped address. WordPress is stubbed.
 * Run: php tests/chapter-deco-test.php
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}
define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['opt'] = '';
function injil_help_get_option( $k ) { return 'chapter_deco' === $k ? $GLOBALS['on'] : $GLOBALS['opt']; }
function get_stylesheet_directory_uri() { return 'https://t.example/theme'; }
$GLOBALS['on'] = 1;
function esc_url( $u ) { return htmlspecialchars( $u, ENT_QUOTES ); }
function add_filter() {}
function add_action() {}
function is_page() { return false; }
require dirname( __DIR__ ) . '/inc/chapter-deco.php';

$fail = 0;
function ok( $c, $m ) { global $fail; echo ( $c ? 'ok   ' : 'FAIL ' ) . $m . "\n"; if ( ! $c ) { $fail++; } }

ok( str_contains( injil_help_chapter_deco_html( 3 ), 'theme/assets/images/tilework.webp' ), 'theme picture when no address is set' );
$GLOBALS['on'] = 0;
ok( '' === injil_help_chapter_deco_html( 3 ), 'no band when switched off' );
$GLOBALS['on'] = 1;
$GLOBALS['opt'] = 'https://example.org/a.webp?x=1&y="2"';
$h0 = injil_help_chapter_deco_html( 0 );
$h1 = injil_help_chapter_deco_html( 1 );
$h2 = injil_help_chapter_deco_html( 2 );
ok( str_contains( $h0, 'ih-chapter-deco' ) && str_contains( $h0, 'aria-hidden="true"' ), 'band is decorative' );
ok( $h1 !== $h2 && $h0 !== $h1, 'each slot shows another part' );
ok( ! str_contains( $h1, '"2"' ), 'address is escaped' );
ok( is_file( dirname( __DIR__ ) . '/assets/images/tilework.webp' ), 'picture is in the theme' );
ok( '' === injil_help_chapter_deco_html( -1 ), 'no band outside the chapters' );
ok( -1 === injil_help_chapter_deco_slot(), 'slot is -1 off a page' );
for ( $n = 0; $n <= 27; $n++ ) {
	preg_match( '/position:(\d+)% (\d+)%/', injil_help_chapter_deco_html( $n ), $m );
	if ( (int) $m[1] > 100 || (int) $m[2] > 100 ) { ok( false, "position in range for $n" ); }
}
ok( true, 'positions stay within 0 to 100' );
exit( $fail ? 1 : 0 );
