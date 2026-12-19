<?php
/**
 * Self-test for the synoptic parallels table (inc/synoptic.php): the data file, the reference links
 * and the markup. WordPress is stubbed. Run: php tests/synoptic-test.php
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'INJIL_HELP_VERSION', 'test' );
function get_stylesheet_directory(): string { return dirname( __DIR__ ); }
function get_stylesheet_directory_uri(): string { return 'https://example.test'; }
function esc_html( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_attr( $s ) { return htmlspecialchars( (string) $s, ENT_QUOTES ); }
function esc_url( $s ) { return (string) $s; }
function esc_html__( $s ) { return $s; }
function esc_attr__( $s ) { return $s; }
function wp_style_is() { return true; }
function wp_enqueue_style() {}
function add_shortcode( $tag, $cb ) { $GLOBALS['sc'][ $tag ] = $cb; }
function injil_help_bibleref_url( string $slug, int $chapter, int $verse = 0 ): string {
	return 'https://b.test/bible/' . $slug . '/' . $chapter . '/' . ( $verse ? '#v' . $verse : '' );
}
require dirname( __DIR__ ) . '/inc/synoptic.php';

$fail = 0;
function check( string $name, bool $ok ): void {
	global $fail;
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $name . "\n";
	$fail += $ok ? 0 : 1;
}

$data = injil_help_synoptic_data();
check( 'data has sections', count( $data ) >= 18 );
$bad = 0;
$re  = '/^\d{1,3}(?::\d{1,3}[a-c]?)?(?:-\d{1,3}(?::\d{1,3})?[a-c]?)?(?:, \d{1,3})?$/';
foreach ( $data as $s ) {
	foreach ( $s['rows'] as $r ) {
		if ( 5 !== count( $r ) || '' === $r[0] ) {
			$bad++;
		}
		for ( $i = 1; $i <= 4; $i++ ) {
			foreach ( $r[ $i ] as $ref ) {
				if ( ! preg_match( $re, $ref ) ) {
					$bad++;
				}
			}
		}
	}
}
check( 'every row has a title, four cells and valid references', 0 === $bad );
check( 'part verse links to its first verse', false !== strpos( injil_help_synoptic_ref( '9:43b-45', 'luke', 'Luke' ), '/luke/9/#v43' ) );
check( 'cross-chapter range links to its start', false !== strpos( injil_help_synoptic_ref( '8:34-9:1', 'mark', 'Mark' ), '/mark/8/#v34' ) );
check( 'label is kept as written', false !== strpos( injil_help_synoptic_ref( '9:43b-45', 'luke', 'Luke' ), '>9:43b-45</a>' ) );
check( 'text that is not a reference is escaped', '&lt;b&gt;' === injil_help_synoptic_ref( '<b>', 'luke', 'Luke' ) );
$html = injil_help_synoptic_render();
check( 'one table per section', count( $data ) === substr_count( $html, '<table' ) );
check( 'index links match section ids', count( $data ) === substr_count( $html, 'href="#synoptic-' ) );
check( 'empty cell says no parallel', false !== strpos( $html, 'No parallel' ) );
check( 'shortcode registered', isset( $GLOBALS['sc']['synoptic_parallels'] ) );
exit( $fail ? 1 : 0 );
