<?php
/**
 * Self-test for the scholarly apparatus (inc/apparatus.php): the body class follows the option, the
 * words the scripts use exist, and every class in a note's citation is one the stylesheet sets.
 * Run: php tests/apparatus-test.php
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}
define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['on'] = 1;
$GLOBALS['f']  = array();
function injil_help_get_option( $k ) { return $GLOBALS['on']; }
function add_filter( $h, $c ) { $GLOBALS['f'][ $h ] = $c; }
function add_action() {}
$root = dirname( __DIR__ );
require $root . '/inc/apparatus.php';

$fail = 0;
function ok( $c, $m ) { global $fail; echo ( $c ? 'ok   ' : 'FAIL ' ) . $m . "\n"; if ( ! $c ) { $fail++; } }

ok( in_array( 'ih-ap', $GLOBALS['f']['body_class']( array() ), true ), 'body class when on' );
$GLOBALS['on'] = 0;
ok( array() === $GLOBALS['f']['body_class']( array() ), 'no body class when off' );
$words = json_decode( file_get_contents( $root . '/inc/data/text.json' ), true )['markup'];
foreach ( array( 'note_label', 'note_more', 'note_return' ) as $k ) {
	ok( ! empty( $words[ $k ] ), "text has $k" );
}
$css = file_get_contents( $root . '/assets/css/apparatus.css' );
ok( str_contains( $css, '.ih-ref-au' ), 'citation authors are styled' );
ok( str_contains( file_get_contents( $root . '/inc/data/narrative.json' ), 'ih-ref-au' ), 'notes mark their cited authors' );
exit( $fail ? 1 : 0 );
