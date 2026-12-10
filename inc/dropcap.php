<?php
/**
 * Drop cap (3.52.0): the first letter of an article set large, as an eight-pointed
 * star, the khatim of Islamic geometry that the site's section ornament uses. Theme Options > Reading > Drop cap sets the style (star, plain letter or
 * none). The first running paragraph of a post or page gets it: the first paragraph of the text,
 * or the one that follows the claim label. The text itself is not changed: the letter is styled
 * with ::first-letter, so a screen reader and a search engine read the word whole. Pages that open
 * with a grid, a gloss or a verse get none, and right-to-left text is left alone.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** The style chosen: star, plain, blackletter or none. The 3.52.0 value "diamond" now reads as star. */
function injil_help_dropcap_style(): string {
	$style = (string) injil_help_get_option( 'dropcap' );
	$style = 'diamond' === $style ? 'star' : $style;
	return in_array( $style, array( 'star', 'plain', 'blackletter' ), true ) ? $style : 'none';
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
			// The star is an SVG, which cannot read the palette; it is drawn in the red accent chosen under Colours.
			$colours = (array) injil_help_get_option( 'colors' );
			$fields  = injil_help_color_fields();
			$hex     = sanitize_hex_color( (string) ( $colours['accent-2'] ?? ( $fields['accent-2'][1] ?? '#8a1f1f' ) ) ) ?: '#8a1f1f';
			$svg     = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><path d='M50.0 2.0L64.1 16.1L83.9 16.1L83.9 35.9L98.0 50.0L83.9 64.1L83.9 83.9L64.1 83.9L50.0 98.0L35.9 83.9L16.1 83.9L16.1 64.1L2.0 50.0L16.1 35.9L16.1 16.1L35.9 16.1Z' fill='none' stroke='" . $hex . "' stroke-width='1.6' stroke-linejoin='round' vector-effect='non-scaling-stroke'/><path d='M50.0 9.0L62.0 21.0L79.0 21.0L79.0 38.0L91.0 50.0L79.0 62.0L79.0 79.0L62.0 79.0L50.0 91.0L38.0 79.0L21.0 79.0L21.0 62.0L9.0 50.0L21.0 38.0L21.0 21.0L38.0 21.0Z' fill='none' stroke='" . $hex . "' stroke-width='.8' stroke-linejoin='round' opacity='.55' vector-effect='non-scaling-stroke'/></svg>";
			wp_add_inline_style( 'injil-help-dropcap', 'body.ih-dropcap{--ih-dropcap-star:url("data:image/svg+xml,' . rawurlencode( $svg ) . '")}' );
		}
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
