<?php
/**
 * Self-test for the numbering and linking of pseudepigrapha (inc/pseudepigrapha.php). WordPress is stubbed.
 * Run: php tests/pseudepigrapha-test.php
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}
define( 'ABSPATH', __DIR__ . '/' );
$root = dirname( __DIR__ );
function add_filter() {}
function add_action() {}
function apply_filters( $h, $v ) { return $v; }
function wp_strip_all_tags( $s ) { return strip_tags( $s ); }
function esc_url( $u ) { return $u; }
function esc_attr( $s ) { return htmlspecialchars( $s, ENT_QUOTES ); }
function home_url( $p = '' ) { return $p; }
function injil_help_data_file( $n ) { return json_decode( file_get_contents( dirname( __DIR__ ) . "/inc/data/$n.json" ), true ); }
function injil_help_gospel_section_path( $n ) { return 'gospel-according-to-islam/s' . $n; }
require $root . '/inc/bible-links.php';
require $root . '/inc/pseudepigrapha.php';

$fail = 0;
function ok( $c, $m ) { global $fail; if ( ! $c ) { $fail++; } echo ( $c ? 'ok   ' : 'FAIL ' ) . $m . "\n"; }

$used  = array();
$lines = injil_help_pseud_number_lines( array( '## Head', '- [agree] <strong>Thomas 79.</strong> Text.' ), 'thomas', $used );
ok( '## Head' === $lines[0], 'headings are left alone' );
ok( str_contains( $lines[1], '- [agree] [v]<span id="thomas-79"></span><strong><a href="/gospels/thomas/sayings/#saying-79">' ), 'a saying is numbered, anchored and linked' );
$lines = injil_help_pseud_number_lines( array( '- [beyond] <strong>Thomas 2.</strong> Text.' ), 'infancy', $used );
ok( str_contains( $lines[0], 'id="infancy-thomas-2"' ) && ! str_contains( $lines[0], '<a ' ), 'the Infancy Gospel of Thomas is not the Gospel of Thomas' );

$a = injil_help_pseud_apply( '<p>See Thomas 27, 36 and 63, and saying 3.</p>' );
ok( 4 === substr_count( $a, 'ih-pseudref' ) && str_contains( $a, '#saying-36"' ), 'a list of sayings is linked one by one' );
ok( ! str_contains( injil_help_pseud_apply( '<p>Infancy Gospel of Thomas 114, and Thomas in 1964.</p>' ), '#saying-' ), 'infancy Thomas and years are not sayings' );
ok( ! str_contains( injil_help_pseud_apply( '<p>Read saying 3.</p>' ), '<a ' ), 'a bare saying needs Thomas on the page' );
ok( ! str_contains( injil_help_pseud_apply( '<h3>Thomas 3</h3><p><a href="/x">Thomas 4</a> <strong>Thomas 5.</strong></p>' ), 'ih-pseudref' ), 'not in headings, links or labels' );
ok( str_contains( injil_help_pseud_apply( '<p>The Protevangelium of James 4 has it.</p>' ), '#infancy-james-4"' ), 'an infancy citation goes to the section that carries it' );
ok( str_contains( injil_help_pseud_apply( '<p>1 Clement 13:2 says so.</p>' ), '#1-clement-13-2"' ), 'an early writing does too' );
ok( ! str_contains( injil_help_pseud_apply( '<p>Didache 99:1 and Gospel of Barnabas 42:1.</p>' ), '<a ' ), 'a passage the site does not carry is not linked' );
foreach ( array( 'thomas-mattison', 'thomas-patterson-meyer' ) as $f ) {
	preg_match_all( '/\[s:(\d+)\]/', file_get_contents( "$root/inc/data/$f.json" ), $m );
	ok( range( 1, 114 ) === array_map( 'intval', $m[1] ), "$f numbers sayings 1 to 114" );
}
exit( $fail ? 1 : 0 );
