<?php
/**
 * Self-test for the end mark (inc/endmark.php) and the hreflang tags (inc/hreflang.php): where the
 * mark goes, where it must not, and which hreflang lines are kept. WordPress is stubbed.
 * Run: php tests/embedded-plugins-test.php
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['t_opt'] = array( 'hreflang_lang' => 'en' );

function injil_help_get_option( $k ) {
	return $GLOBALS['t_opt'][ $k ] ?? null;
}
function __( $s ) {
	return $s;
}
function esc_html( $s ) {
	return htmlspecialchars( (string) $s, ENT_QUOTES );
}
function add_filter() {}
function add_action() {}
function add_shortcode() {}
function absint( $n ) {
	return abs( (int) $n );
}
function esc_url( $u ) {
	return htmlspecialchars( (string) $u, ENT_QUOTES );
}
function wp_parse_url( $u, $c = -1 ) {
	return parse_url( $u, $c );
}
function esc_url_raw( $u, $protocols = null ) {
	return preg_match( '#^(https?)://#i', $u ) ? $u : '';
}
function get_locale() {
	return 'en_US';
}

require dirname( __DIR__ ) . '/inc/endmark.php';
require dirname( __DIR__ ) . '/inc/hreflang.php';

$pass = 0;
$fail = 0;
function t_check( $ok, $what ) {
	global $pass, $fail;
	if ( $ok ) {
		++$pass;
	} else {
		++$fail;
		echo "FAIL: $what\n";
	}
}

$mark = '<span class="ih-endmark" aria-hidden="true">✦</span>';

// End mark: the last running paragraph, before the Notes.
$body = "<p>First.</p>\n<p>Last paragraph.</p>\n<h2 class=\"wp-block-heading\" id=\"notes\">Notes</h2>\n<ol class=\"wp-block-list ih-footnotes\"><li id=\"fn-1\">A note.</li></ol>";
$out  = injil_help_endmark_insert( $body, '✦' );
t_check( str_contains( $out, 'Last paragraph.' . $mark . '</p>' ), 'mark closes the last paragraph before the Notes' );
t_check( 1 === substr_count( $out, 'ih-endmark' ), 'one mark only' );
t_check( ! str_contains( $out, 'A note.' . $mark ), 'no mark in the notes' );

$plain = "<p>One.</p>\n<p>Two.</p>";
t_check( str_contains( injil_help_endmark_insert( $plain, '✦' ), 'Two.' . $mark . '</p>' ), 'mark at the end of a page with no notes' );

// Not inside a quotation, list, fold or figure.
foreach ( array( 'blockquote', 'ul', 'details', 'figure' ) as $tag ) {
	$html = "<p>Text.</p>\n<{$tag}><p>Inside.</p>";
	t_check( injil_help_endmark_insert( $html, '✦' ) === $html, "no mark when the last paragraph is inside <$tag>" );
}
// Not on a hub page, and not on a label or gloss.
$hub = '<section class="ih-section"><p>Text.</p></section>';
t_check( injil_help_endmark_insert( $hub, '✦' ) === $hub, 'no mark on a section hub' );
$gloss = '<p>Text.</p><p class="ih-gloss">ΕΥΑΓΓΕΛΙΟΝ</p>';
t_check( injil_help_endmark_insert( $gloss, '✦' ) === $gloss, 'no mark on a gloss line' );
t_check( injil_help_endmark_insert( '<h2>Only a heading</h2>', '✦' ) === '<h2>Only a heading</h2>', 'no paragraph, no mark' );
t_check( str_contains( injil_help_endmark_insert( '<p>A &amp; B.</p>', '<b>' ), '&lt;b&gt;' ), 'the glyph is escaped' );

// Placement (3.54.0): on its own line before the Notes, or at the end.
$notes = '<p>Text.</p><h2 id="notes">Notes</h2><ol class="wp-block-list ih-footnotes"><li>One.</li></ol>';
$out   = injil_help_endmark_insert( $notes, '✦', 'notes' );
t_check( str_contains( $out, '<p class="ih-endmark-line"><span class="ih-endmark" aria-hidden="true">✦</span></p><h2 id="notes">' ), 'notes placement: its own line before the Notes' );
$out = injil_help_endmark_insert( '<p>Text.</p>', '✦', 'append' );
t_check( '<p>Text.</p><p class="ih-endmark-line"><span class="ih-endmark" aria-hidden="true">✦</span></p>' === $out, 'append placement: its own line at the end' );

// The mark as HTML: a symbol by default, a picture when chosen, never an SVG unless allowed.
$GLOBALS['t_opt'] = array( 'endmark_symbol' => 'star' );
t_check( str_contains( injil_help_endmark_html(), '✦' ), 'the symbol mark' );
$GLOBALS['t_opt'] = array( 'endmark_type' => 'image', 'endmark_image' => 'https://example.org/m.png', 'endmark_image_size' => 20 );
t_check( str_contains( injil_help_endmark_html(), '<img src="https://example.org/m.png" alt="" width="20" height="20"' ), 'the picture mark' );
$GLOBALS['t_opt']['endmark_image'] = 'https://example.org/m.svg';
t_check( ! str_contains( injil_help_endmark_html(), '<img' ), 'an SVG picture is refused by default' );
$GLOBALS['t_opt']['endmark_svg'] = 1;
t_check( str_contains( injil_help_endmark_html(), '<img' ), 'an SVG picture is allowed when switched on' );
$GLOBALS['t_opt'] = array( 'hreflang_lang' => 'en' );
t_check( array( 12, 40 ) === injil_help_endmark_ids( '12, 40 12 x' ), 'ID lists are whole numbers without repeats' );

// Hreflang codes.
t_check( 'ms' === injil_help_hreflang_code( 'MS' ), 'language lower-cased' );
t_check( 'ar-SA' === injil_help_hreflang_code( 'ar_sa' ), 'region upper-cased, underscore to hyphen' );
t_check( 'zh-Hant' === injil_help_hreflang_code( 'ZH-hant' ), 'script title-cased' );
t_check( 'zh-Hant-TW' === injil_help_hreflang_code( 'zh-hant-tw' ), 'script and region' );
t_check( 'x-default' === injil_help_hreflang_code( 'X-Default' ), 'x-default kept' );
t_check( '' === injil_help_hreflang_code( 'english' ), 'a word is not a code' );
t_check( '' === injil_help_hreflang_code( 'e' ), 'one letter is not a code' );

// Hreflang lines.
$text  = "ms | https://example.org/ms/page/\nar|https://example.org/ar/page/\nenglish | https://example.org/x/\nfr | ftp://example.org/fr/\nms | https://example.org/ms/other/\nde https://example.org/de/\n\nen-gb | https://example.org/en/";
$lines = injil_help_hreflang_parse( $text );
t_check( 3 === count( $lines ), 'three valid lines kept (got ' . count( $lines ) . ')' );
t_check( 'ms' === $lines[0][0] && 'https://example.org/ms/page/' === $lines[0][1], 'first line parsed' );
t_check( 'en-GB' === $lines[2][0], 'third code normalised' );
t_check( 'en' === injil_help_hreflang_site_lang(), 'site language from the option' );
$GLOBALS['t_opt']['hreflang_lang'] = '';
t_check( 'en-US' === injil_help_hreflang_site_lang(), 'site language from the locale' );

echo "\n$pass passed, $fail failed\n";
exit( $fail ? 1 : 0 );

