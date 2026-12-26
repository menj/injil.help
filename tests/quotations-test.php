<?php
/**
 * Self-test for the quotations and verses design (inc/quotations.php): the body class follows the option and is absent
 * from the front page and from lists. WordPress is stubbed.
 * Run: php tests/quotations-test.php
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}
define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['s'] = array( 'on' => 1, 'single' => true, 'front' => false );
$GLOBALS['f'] = array();
function injil_help_get_option( $k ) { return $GLOBALS['s']['on']; }
function is_singular() { return $GLOBALS['s']['single']; }
function is_front_page() { return $GLOBALS['s']['front']; }
function add_filter( $h, $c ) { $GLOBALS['f'][ $h ] = $c; }
function add_action() {}
require dirname( __DIR__ ) . '/inc/quotations.php';

$fail = 0;
function ok( $c, $m ) { global $fail; echo ( $c ? 'ok   ' : 'FAIL ' ) . $m . "\n"; if ( ! $c ) { $fail++; } }
function classes( $on, $single, $front ) {
	$GLOBALS['s'] = compact( 'on', 'single', 'front' );
	return $GLOBALS['f']['body_class']( array() );
}

ok( array( 'ih-qv' ) === classes( 1, true, false ), 'on a post or page' );
ok( array() === classes( 0, true, false ), 'off by option' );
ok( array() === classes( 1, false, false ), 'not on lists' );
ok( array() === classes( 1, true, true ), 'not on the front page' );
exit( $fail ? 1 : 0 );
