<?php
/**
 * Pullquotes. The stylesheet assets/css/pullquote.css gives every Pullquote block (core/pullquote) its
 * framed panel, and loads only where such a block is on the page, and in the editor.
 *
 * A theme-written article carries one from a "[pull] sentence" line in its text (inc/starter-content.php).
 * That block has the class ih-pull and repeats a sentence of the article word for word, so it is hidden
 * from screen readers, which read the sentence in its place, and kept out of search snippets.
 * tests/pullquote-test.php checks that every article has one and that the words are its own.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

add_action(
	'init',
	function () {
		wp_enqueue_block_style(
			'core/pullquote',
			array(
				'handle' => 'injil-help-pullquote',
				'src'    => get_stylesheet_directory_uri() . '/assets/css/pullquote.css',
				'ver'    => INJIL_HELP_VERSION,
			)
		);
	}
);

/** The block of a "[pull]" line; <strong> marks the phrase that carries the sentence. */
function injil_help_pullquote_block( $text ) {
	return "<!-- wp:pullquote {\"className\":\"ih-pull\"} -->\n<figure class=\"wp-block-pullquote ih-pull\"><blockquote><p>" . wp_kses_post( trim( $text ) ) . "</p></blockquote></figure>\n<!-- /wp:pullquote -->\n";
}

/** A pullquote with the class ih-pull repeats the text beside it: hide the copy from screen readers and snippets. */
function injil_help_pullquote_render( $html ) {
	return (string) preg_replace( '/<figure class="([^"]*\bih-pull\b[^"]*)"(?![^>]*aria-hidden)/', '<figure class="$1" aria-hidden="true" data-nosnippet', (string) $html, 1 );
}
add_filter( 'render_block_core/pullquote', 'injil_help_pullquote_render' );

$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
