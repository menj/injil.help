<?php
/**
 * Quotations and verses (3.70.0): old-style verse numbers, numbers in the margin where each verse has
 * its own line, quotations under a large rubric mark with the source on its own line, a gold frame
 * round a Qur'anic verse shown in Arabic, and a small tag on Greek words.
 *
 * It changes the look of single posts and pages only, not the front page, and not the database.
 * Theme Options > Reading switches it off. Its rules are all under body.ih-qv.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** Whether the design applies to this view. */
function injil_help_quotations_on(): bool {
	return (bool) injil_help_get_option( 'quotations' ) && is_singular() && ! is_front_page();
}

add_filter(
	'body_class',
	static function ( $classes ) {
		if ( injil_help_quotations_on() ) {
			$classes[] = 'ih-qv';
		}
		return $classes;
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! injil_help_quotations_on() ) {
			return;
		}
		$uri = get_stylesheet_directory_uri();
		wp_enqueue_style( 'injil-help-quotations', $uri . '/assets/css/quotations.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		wp_enqueue_script( 'injil-help-quotations', $uri . '/assets/js/quotations.js', array(), INJIL_HELP_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
