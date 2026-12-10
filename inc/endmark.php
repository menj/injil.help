<?php
/**
 * End mark (3.52.0): the behaviour of the Endmark plugin, built in.
 *
 * A small ornament closes the last paragraph of the text of a post or page, before the Notes or
 * Sources, so the reader sees where the article ends. Theme Options > Reading sets it on or off,
 * the types, the symbol and its colour; an empty colour follows the palette. The mark is
 * decoration: it carries aria-hidden and is not part of the page text. Hub pages built from
 * section grids, and any paragraph inside a quotation, list, table, figure or fold, get none.
 * While the Endmark plugin is active the theme adds none.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** The symbols offered: key => array( glyph, label ). */
function injil_help_endmark_symbols(): array {
	return array(
		'star'    => array( '✦', __( 'Four-point star', 'injil-help' ) ),
		'diamond' => array( '◆', __( 'Diamond', 'injil-help' ) ),
		'square'  => array( '■', __( 'Square', 'injil-help' ) ),
		'fleuron' => array( '❦', __( 'Fleuron', 'injil-help' ) ),
		'custom'  => array( '', __( 'Your own text', 'injil-help' ) ),
	);
}

/** The glyph to print: the chosen symbol, or the custom text (one to four characters). */
function injil_help_endmark_glyph(): string {
	$symbols = injil_help_endmark_symbols();
	$key     = (string) injil_help_get_option( 'endmark_symbol' );
	if ( 'custom' === $key ) {
		$text = trim( (string) injil_help_get_option( 'endmark_custom' ) );
		return '' !== $text ? $text : $symbols['star'][0];
	}
	return $symbols[ $key ][0] ?? $symbols['star'][0];
}

/** Whether this view gets an end mark. */
function injil_help_endmark_wanted(): bool {
	if ( class_exists( 'Endmark_Plugin' ) || defined( 'ENDMARK_VERSION' ) || ! injil_help_get_option( 'endmark' ) ) {
		return false;
	}
	if ( ! is_singular() || is_front_page() ) {
		return false;
	}
	return in_array( get_post_type(), (array) injil_help_get_option( 'endmark_types' ), true );
}

/**
 * The content with the end mark inside its last running paragraph, or unchanged when there is no
 * safe place for it.
 */
function injil_help_endmark_insert( string $content, string $glyph ): string {
	// Hub pages (grids of cards and section bands) have no running text to close.
	if ( str_contains( $content, 'ih-section' ) || str_contains( $content, 'ih-entries' ) ) {
		return $content;
	}
	// The text ends where the Notes, the Sources or the Read next row begin.
	$limit = strlen( $content );
	foreach ( array( 'id="notes"', 'class="wp-block-list ih-footnotes', 'ih-sources', 'ih-readnext', 'class="ih-share' ) as $marker ) {
		$at = strpos( $content, $marker );
		if ( false !== $at ) {
			// Back up to the start of the tag that holds the marker.
			$tag   = strrpos( substr( $content, 0, $at ), '<' );
			$limit = min( $limit, false === $tag ? $at : $tag );
		}
	}
	$head = substr( $content, 0, $limit );
	$end  = strripos( $head, '</p>' );
	if ( false === $end ) {
		return $content;
	}
	// The paragraph must not sit inside a quotation, list, table, figure, fold or aside.
	$before = substr( $head, 0, $end );
	foreach ( array( 'blockquote', 'ul', 'ol', 'table', 'figure', 'details', 'aside', 'pre' ) as $tag ) {
		$open  = preg_match_all( '/<' . $tag . '[\s>]/i', $before );
		$close = preg_match_all( '/<\/' . $tag . '>/i', $before );
		if ( $open > $close ) {
			return $content;
		}
	}
	// And the paragraph itself must be plain running text, not a label, gloss or verse line.
	$start = strripos( $before, '<p' );
	if ( false !== $start && preg_match( '/^<p[^>]*class="[^"]*(ih-gloss|ih-cite|ih-k|ih-eyebrow|ih-full|ih-ar|ih-quran|has-text-align-center|is-style-label)/', substr( $before, $start, 200 ) ) ) {
		return $content;
	}
	$mark = '<span class="ih-endmark" aria-hidden="true">' . esc_html( $glyph ) . '</span>';
	return substr( $content, 0, $end ) . $mark . substr( $content, $end );
}

add_filter(
	'the_content',
	static function ( string $content ): string {
		if ( ! injil_help_endmark_wanted() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		return injil_help_endmark_insert( $content, injil_help_endmark_glyph() );
	},
	25
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! injil_help_endmark_wanted() ) {
			return;
		}
		wp_enqueue_style( 'injil-help-endmark', get_stylesheet_directory_uri() . '/assets/css/endmark.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		$hex = sanitize_hex_color( (string) injil_help_get_option( 'endmark_color' ) );
		if ( $hex ) {
			wp_add_inline_style( 'injil-help-endmark', '.ih-endmark{--ih-endmark-color:' . $hex . '}' );
		}
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
