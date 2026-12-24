<?php
/**
 * Self-test for the pullquotes (inc/pullquote.php). Run: php tests/pullquote-test.php
 *
 * Every article the theme writes carries at least one pullquote, and each repeats words of its own
 * article exactly. An article is a page or Journal entry of 500 words or more of the website's own
 * prose; reference lists, reproduced texts, tables and the site's notices are named in $exempt.
 * WordPress is stubbed. Exit code 0 on success.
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
$GLOBALS['ih_filters'] = array();
function add_action() {}
function add_filter( $hook, $cb ) {
	$GLOBALS['ih_filters'][ $hook ] = $cb;
}
function wp_kses_post( $s ) {
	return strip_tags( (string) $s, '<strong><em><a>' );
}

$ih_theme = dirname( __DIR__ );
require $ih_theme . '/inc/pullquote.php';

// Reference lists, reproduced or composed texts, tables of data, and the notices of the site.
$exempt = array(
	'bonus/epistle',
	'gospel-according-to-islam/early-writings/set-aside',
	'gospels/thomas/set-aside',
	'gospels/synoptic-parallels',
	'resources/timeline',
	'resources/glossary',
	'resources/sources',
	'resources/dictionaries',
	'corrections',
	'answers',
	'credits',
	'privacy-policy',
	'terms-of-use',
	'about',
);

$fail = 0;
function ih_check( $ok, $what ) {
	global $fail;
	if ( ! $ok ) {
		++$fail;
		fwrite( STDERR, "FAIL: $what\n" );
	}
}
function ih_plain( $s ) {
	return trim( preg_replace( '/\s+/u', ' ', strip_tags( preg_replace( '/\{\{.*?\}\}/s', '', $s ) ) ) );
}
function ih_json( $file ) {
	return json_decode( (string) file_get_contents( $file ), true );
}

$articles = array();
foreach ( glob( $ih_theme . '/inc/data/pages/*.json' ) as $file ) {
	foreach ( ih_json( $file ) as $page ) {
		$lines = $page['body'] ?? array();
		$name  = $page['pattern'] ?? '';
		if ( $name && 0 !== strpos( $name, 'section-' ) ) {
			// A pattern's block markup, turned into the same lines the pages use.
			foreach ( ih_json( $ih_theme . '/inc/data/patterns/' . $name . '.json' )['content'] as $html ) {
				if ( false !== strpos( $html, '<figure class="wp-block-pullquote' ) ) {
					$lines[] = '[pull] ' . strip_tags( $html );
				} elseif ( '' !== ih_plain( $html ) ) {
					$lines[] = $html;
				}
			}
		}
		$articles[ $page['path'] ] = $lines;
	}
}
foreach ( ih_json( $ih_theme . '/inc/data/posts.json' ) as $entry ) {
	$articles[ 'journal/' . $entry['slug'] ] = $entry['body'];
}

$n = 0;
foreach ( $articles as $path => $lines ) {
	$pulls = array();
	$rest  = array();
	foreach ( $lines as $line ) {
		if ( 0 === strpos( $line, '[pull] ' ) ) {
			$pulls[] = ih_plain( substr( $line, 7 ) );
		} else {
			$rest[] = ih_plain( $line );
		}
	}
	$text = implode( "\n", $rest );
	if ( ! in_array( $path, $exempt, true ) && count( preg_split( '/\s+/', $text ) ) >= 500 ) {
		ih_check( count( $pulls ) >= 1, "$path has no pullquote" );
	}
	foreach ( $pulls as $pull ) {
		++$n;
		ih_check( false !== strpos( $text, rtrim( $pull, '.' ) ), "$path: the pullquote is not in the article word for word: $pull" );
		ih_check( mb_strlen( $pull ) >= 60 && mb_strlen( $pull ) <= 220, "$path: a pullquote of " . mb_strlen( $pull ) . ' characters' );
	}
}
ih_check( $n >= 50, "$n pullquotes were read" );

$block = injil_help_pullquote_block( 'One <strong>God</strong> <script>x</script>' );
ih_check( false !== strpos( $block, '<strong>God</strong>' ) && false === strpos( $block, '<script' ), 'the block keeps the emphasis and drops other markup' );
$render = $GLOBALS['ih_filters']['render_block_core/pullquote'];
ih_check( 1 === substr_count( $render( $render( $block ) ), 'aria-hidden="true"' ), 'a repeated sentence is hidden from screen readers, once' );
$own = '<figure class="wp-block-pullquote"><blockquote><p>Mine</p></blockquote></figure>';
ih_check( $own === $render( $own ), 'a pullquote written in the editor is read out' );

if ( $fail ) {
	fwrite( STDERR, "$fail check(s) failed\n" );
	exit( 1 );
}
echo "OK, $n pullquotes\n";
