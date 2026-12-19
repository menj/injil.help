<?php
/**
 * Margin notes (3.59.0): on a wide screen each footnote stands beside the paragraph that cites it,
 * as in a printed commentary, so the reader does not jump to the foot of the page and back.
 *
 * The notes ({{fn:...}}) keep their numbered list under "Notes" and their links; that list is what
 * a phone, a printer, a screen reader and a page without JavaScript use. The script copies each
 * note into the right-hand margin only from 1100 pixels up, stacks the notes so none overlaps, and
 * stands down below that width. Theme Options > Reading switches it on or off. The script is plain
 * JavaScript with no jQuery and loads only on a single post or page. It copies nothing off the page.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** Whether margin notes belong on this view. */
function injil_help_margin_notes_wanted(): bool {
	return (bool) injil_help_get_option( 'margin_notes' ) && is_singular();
}

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! injil_help_margin_notes_wanted() ) {
			return;
		}
		wp_enqueue_style( 'injil-help-margin-notes', get_stylesheet_directory_uri() . '/assets/css/margin-notes.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		wp_enqueue_script( 'injil-help-margin-notes', get_stylesheet_directory_uri() . '/assets/js/margin-notes.js', array(), INJIL_HELP_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
