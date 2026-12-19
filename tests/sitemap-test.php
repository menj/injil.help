<?php
/**
 * Self-test for the Sitemap page (inc/sitemap.php): the cards, the counts, the jump bar, the
 * standalone pages, the Journal card and the page-list class the schema code reads. WordPress is stubbed.
 * Run: php tests/sitemap-test.php
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
$GLOBALS['ih_filters'] = array();

function mk( $id, $parent, $slug, $title, $excerpt = '' ) {
	return (object) array( 'ID' => $id, 'post_parent' => $parent, 'post_name' => $slug, 'post_title' => $title, 'post_excerpt' => $excerpt );
}
$GLOBALS['ih_pages'] = array(
	mk( 1, 0, 'gospels', 'The Five Gospels', 'Mark, Matthew, Luke, John and Thomas examined.' ),
	mk( 2, 1, 'thomas', 'The Gospel of Thomas', 'A sayings collection.' ),
	mk( 3, 2, 'sayings', 'Full text' ),
	mk( 4, 0, 'method', 'The measure', 'The criterion.' ),
	mk( 5, 0, 'sitemap', 'Sitemap', 'Every page.' ),
	mk( 6, 0, 'newthing', 'A new page' ),
	mk( 7, 0, 'journal', 'Journal', 'Dated notes.' ),
);
$GLOBALS['ih_posts'] = array( (object) array( 'ID' => 100, 'post_title' => 'A post', 'post_name' => 'a-post' ) );

function add_filter( $tag, $fn, $p = 10, $n = 1 ) {
	$GLOBALS['ih_filters'][ $tag ][] = $fn;
}
function add_action( $tag, $fn, $p = 10, $n = 1 ) {}
function add_shortcode( $tag, $fn ) {}
function apply_filters( $tag, $v ) {
	return $v;
}
function get_pages( $a = array() ) {
	return $GLOBALS['ih_pages'];
}
function get_posts( $a = array() ) {
	return $GLOBALS['ih_posts'];
}
function get_permalink( $p ) {
	return 'https://example.test/' . $p->post_name . '/';
}
function get_the_title( $p ) {
	return $p->post_title;
}
function wp_strip_all_tags( $s ) {
	return strip_tags( $s );
}
function wp_trim_words( $t, $n, $m ) {
	$w = preg_split( '/\s+/', trim( $t ) );
	return count( $w ) > $n ? implode( ' ', array_slice( $w, 0, $n ) ) . $m : $t;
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
function esc_attr__( $s ) {
	return $s;
}
function __( $s ) {
	return $s;
}
function _n( $a, $b, $n ) {
	return 1 === $n ? $a : $b;
}
function is_page( $s = '' ) {
	return true;
}

require dirname( __DIR__ ) . '/inc/sitemap.php';

$fail = 0;
function check( $label, $ok ) {
	global $fail;
	echo ( $ok ? 'ok   ' : 'FAIL ' ) . $label . "\n";
	if ( ! $ok ) {
		++$fail;
	}
}

$html = injil_help_sitemap_html();
check( 'jump bar present', false !== strpos( $html, 'class="ih-sm-jump"' ) );
check( 'section card for gospels with its count (3 pages)', 1 === preg_match( '#id="sm-gospels".*?ih-sm-n">3<#s', $html ) );
check( 'child shown under the section', false !== strpos( $html, 'The Gospel of Thomas' ) && false !== strpos( $html, 'Full text' ) );
check( 'blurb shown for a child', false !== strpos( $html, 'A sayings collection.' ) );
check( 'Start here holds the measure', 1 === preg_match( '#id="sm-start".*?The measure#s', $html ) );
check( 'About card holds a page the plan does not name', 1 === preg_match( '#id="sm-about".*?A new page#s', $html ) );
check( 'Journal card lists the post', 1 === preg_match( '#id="sm-journal".*?A post#s', $html ) );
check( 'no page appears twice as a card head', 1 === substr_count( $html, 'id="sm-gospels"' ) );
check( 'schema reads the grid as a page list', 1 === preg_match( '#<ul[^>]*class="[^"]*wp-block-page-list#', $html ) );
check( 'spelling is Sitemap', false === stripos( $html, 'site map' ) && false !== strpos( $html, 'Sitemap' ) );
$f = $GLOBALS['ih_filters']['render_block_core/page-list'][0];
check( 'the page-list block is replaced on the Sitemap page', false !== strpos( $f( '<ul>old</ul>' ), 'ih-sitemap' ) );

echo $fail ? "FAILED: $fail\n" : "Sitemap: all checks pass.\n";
exit( $fail ? 1 : 0 );
