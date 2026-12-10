<?php
/**
 * Drop cap (3.52.0): the first letter of an article set large, in a diamond, in the manner of
 * scholarly journals. Theme Options > Reading > Drop cap sets the style (diamond, plain letter or
 * none). The first running paragraph of a post or page gets it: the first paragraph of the text,
 * or the one that follows the claim label. The text itself is not changed: the letter is styled
 * with ::first-letter, so a screen reader and a search engine read the word whole. Pages that open
 * with a grid, a gloss or a verse get none, and right-to-left text is left alone.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** The style chosen: diamond, plain or none. */
function injil_help_dropcap_style(): string {
	$style = (string) injil_help_get_option( 'dropcap' );
	return in_array( $style, array( 'diamond', 'plain' ), true ) ? $style : 'none';
}

add_filter(
	'body_class',
	static function ( array $classes ): array {
		if ( is_singular() && ! is_front_page() && 'none' !== injil_help_dropcap_style() ) {
			$classes[] = 'ih-dropcap';
			$classes[] = 'ih-dropcap-' . injil_help_dropcap_style();
		}
		return $classes;
	}
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( is_singular() && ! is_front_page() && 'none' !== injil_help_dropcap_style() ) {
			wp_enqueue_style( 'injil-help-dropcap', get_stylesheet_directory_uri() . '/assets/css/dropcap.css', array( 'injil-help' ), INJIL_HELP_VERSION );
			// The diamond is an SVG, which cannot read the palette; it is drawn in the red accent chosen under Colours.
			$colours = (array) injil_help_get_option( 'colors' );
			$fields  = injil_help_color_fields();
			$hex     = sanitize_hex_color( (string) ( $colours['accent-2'] ?? ( $fields['accent-2'][1] ?? '#8a1f1f' ) ) ) ?: '#8a1f1f';
			$svg     = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100' preserveAspectRatio='none'><path d='M50 1.5 98.5 50 50 98.5 1.5 50Z' fill='none' stroke='" . $hex . "' stroke-width='1.5' vector-effect='non-scaling-stroke'/></svg>";
			wp_add_inline_style( 'injil-help-dropcap', 'body.ih-dropcap{--ih-dropcap-diamond:url("data:image/svg+xml,' . rawurlencode( $svg ) . '")}' );
		}
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
