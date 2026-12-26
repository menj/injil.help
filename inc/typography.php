<?php
/**
 * The typography and colour system (3.68.0): four distinct heading levels, ruled small-capital labels,
 * quotations ruled in lapis, hairline tables, a star section break and small capitals for BCE, CE and AH.
 *
 * It changes the look of single posts and pages only, not the front page, and not the database. The
 * text face stays Sabon and the column keeps its width. Theme Options > Reading switches it off. Its
 * rules are all under body.ih-ty.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** Whether the typography applies to this view. */
function injil_help_typography_on(): bool {
	return (bool) injil_help_get_option( 'typography' ) && is_singular() && ! is_front_page();
}

add_filter(
	'body_class',
	static function ( $classes ) {
		if ( injil_help_typography_on() ) {
			$classes[] = 'ih-ty';
		}
		return $classes;
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! injil_help_typography_on() ) {
			return;
		}
		$uri = get_stylesheet_directory_uri();
		wp_enqueue_style( 'injil-help-typography', $uri . '/assets/css/typography.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		wp_enqueue_script( 'injil-help-typography', $uri . '/assets/js/typography.js', array(), INJIL_HELP_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
