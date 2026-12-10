<?php
/**
 * Footnote tooltips (3.52.0): the tooltips of the Footnotes Made Easy plugin, built in.
 *
 * The theme's notes ({{fn:...}}, numbered per page and listed under "Notes") already link each
 * number to its note. With the tooltips on, a reader who points at or tabs to a number sees the
 * note beside it, so the page is not left to read it. The link still works: a click or a tap goes
 * to the note as before. Theme Options > Reading switches them on or off. The script is plain
 * JavaScript with no jQuery and loads only on a single post or page; it does nothing where the
 * page has no notes. While Footnotes Made Easy is active the theme adds none.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** Whether the tooltips belong on this view. */
function injil_help_fn_tips_wanted(): bool {
	if ( defined( 'FOOTNOTES_MADE_EASY_VERSION' ) || class_exists( 'swas_wp_footnotes' ) || ! injil_help_get_option( 'fn_tooltips' ) ) {
		return false;
	}
	return is_singular();
}

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! injil_help_fn_tips_wanted() ) {
			return;
		}
		wp_enqueue_style( 'injil-help-footnote-tips', get_stylesheet_directory_uri() . '/assets/css/footnote-tips.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		wp_enqueue_script( 'injil-help-footnote-tips', get_stylesheet_directory_uri() . '/assets/js/footnote-tips.js', array(), INJIL_HELP_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
