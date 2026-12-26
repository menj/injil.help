<?php
/**
 * The scholarly apparatus (3.67.0): the design of reference numbers, the note gloss, margin notes,
 * the list of notes, links in the text and citations, after the manner of a critical edition.
 *
 * It changes the look only: the pages in the database are not touched. It sits on top of the
 * footnote tooltips and margin notes, which keep working as before when it is switched off in
 * Theme Options > Reading. Its rules are all under body.ih-ap.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** Whether the apparatus design applies. */
function injil_help_apparatus_on(): bool {
	return (bool) injil_help_get_option( 'apparatus' );
}

add_filter(
	'body_class',
	static function ( $classes ) {
		if ( injil_help_apparatus_on() ) {
			$classes[] = 'ih-ap';
		}
		return $classes;
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! injil_help_apparatus_on() ) {
			return;
		}
		$uri = get_stylesheet_directory_uri();
		wp_enqueue_style( 'injil-help-apparatus', $uri . '/assets/css/apparatus.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		wp_enqueue_script( 'injil-help-apparatus', $uri . '/assets/js/apparatus.js', array(), INJIL_HELP_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		$words = array(
			'note' => injil_help_text( 'markup', 'note_label' ),
			'more' => injil_help_text( 'markup', 'note_more' ),
			'back' => injil_help_text( 'markup', 'note_return' ),
		);
		// Before the script, so the tooltip and margin scripts can read it too.
		wp_add_inline_script( 'injil-help-apparatus', 'window.ihApparatus=' . wp_json_encode( $words ) . ';', 'before' );
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
