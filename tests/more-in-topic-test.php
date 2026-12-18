<?php
/**
 * Self-test for the "More in this topic" list (injil_help_more_in_topic in inc/article.php): the
 * markup, the escaping, and the cases where nothing is printed. WordPress is stubbed.
 * Run: php tests/more-in-topic-test.php
 *
 * @package injil-help
 */

if ( 'cli' !== PHP_SAPI ) {
	http_response_code( 404 );
	exit;
}

define( 'ABSPATH', __DIR__ . '/' );
define( 'INJIL_HELP_VERSION', 'test' );
class WP_Post {
	public $ID = 1;
	public $post_password = '';
}
$GLOBALS['single'] = true;
$GLOBALS['cats']   = array( (object) array( 'term_id' => 4, 'name' => 'Q&A <b>' ) );
$GLOBALS['posts']  = array();
function is_singular() {
	return $GLOBALS['single'];
}
function get_queried_object() {
	return new WP_Post();
}
function get_the_category() {
	return $GLOBALS['cats'];
}
function get_posts() {
	return $GLOBALS['posts'];
}
function get_permalink( $p ) {
	return 'https://example.org/p' . $p->ID . '/';
}
function get_the_title( $p ) {
	return $p->title;
}
function get_the_date( $f, $p ) {
	return 'c' === $f ? '2026-12-01T00:00:00+00:00' : '1 December 2026';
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
function __( $s ) {
	return $s;
}
function _n( $a, $b, $n ) {
	return 1 === $n ? $a : $b;
}
function add_shortcode() {}
function add_action() {}
function add_filter() {}
$GLOBALS['injil_help_loaded'] = array();

require dirname( __DIR__ ) . '/inc/article.php';

$pass = 0;
$fail = 0;
function t_is( $name, $got, $want ) {
	global $pass, $fail;
	if ( $got === $want ) {
		++$pass;
		echo "ok   $name\n";
	} else {
		++$fail;
		echo "FAIL $name\n  got:  " . var_export( $got, true ) . "\n  want: " . var_export( $want, true ) . "\n";
	}
}

t_is( 'nothing when the category has no other post', injil_help_more_in_topic(), '' );
$a        = new WP_Post();
$a->ID    = 7;
$a->title = 'A <i>title</i> & more';
$GLOBALS['posts'] = array( $a );
$out = injil_help_more_in_topic();
t_is( 'heading names the category, escaped', false !== strpos( $out, '>More in Q&amp;A &lt;b&gt;</h2>' ), true );
t_is( 'entry links to the post with an escaped title and the date', false !== strpos( $out, '<a href="https://example.org/p7/">A &lt;i&gt;title&lt;/i&gt; &amp; more</a> <time datetime="2026-12-01T00:00:00+00:00">1 December 2026</time>' ), true );
t_is( 'one list item', substr_count( $out, '<li>' ), 1 );
$GLOBALS['cats'] = array();
t_is( 'nothing without a category', injil_help_more_in_topic(), '' );
$GLOBALS['cats'] = array( (object) array( 'term_id' => 4, 'name' => 'x' ) );
$GLOBALS['single'] = false;
t_is( 'nothing outside a single post', injil_help_more_in_topic(), '' );

echo "\n$pass passed, $fail failed\n";
exit( $fail ? 1 : 0 );
