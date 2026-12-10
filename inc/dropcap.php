<?php
/**
 * Drop cap (3.52.0): the first letter of an article set large, under a pointed arch, the
 * lancet of a church window and the mihrab of a mosque in one shape. Theme Options > Reading > Drop cap sets the style (arch, plain letter or
 * none). The first running paragraph of a post or page gets it: the first paragraph of the text,
 * or the one that follows the claim label. The text itself is not changed: the letter is styled
 * with ::first-letter, so a screen reader and a search engine read the word whole. Pages that open
 * with a grid, a gloss or a verse get none, and right-to-left text is left alone.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** The style chosen: arch, plain, blackletter or none. The earlier values "diamond" and "star" read as arch. */
function injil_help_dropcap_style(): string {
	$style = (string) injil_help_get_option( 'dropcap' );
	$style = in_array( $style, array( 'diamond', 'star' ), true ) ? 'arch' : $style;
	return in_array( $style, array( 'arch', 'plain', 'blackletter' ), true ) ? $style : 'none';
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
			// The arch is an SVG, which cannot read the palette; it is drawn in the red accent chosen under Colours.
			$colours = (array) injil_help_get_option( 'colors' );
			$fields  = injil_help_color_fields();
			$hex     = sanitize_hex_color( (string) ( $colours['accent-2'] ?? ( $fields['accent-2'][1] ?? '#8a1f1f' ) ) ) ?: '#8a1f1f';
			$svg     = "<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 80 100'><path d='M6 98V44C6 26 24 12 40 2C56 12 74 26 74 44V98Z' fill='none' stroke='" . $hex . "' stroke-width='1.6' stroke-linejoin='round' vector-effect='non-scaling-stroke'/><path d='M12 92V45C12 30 27 18 40 9C53 18 68 30 68 45V92Z' fill='none' stroke='" . $hex . "' stroke-width='.8' opacity='.55' vector-effect='non-scaling-stroke'/><circle cx='40' cy='14' r='1.7' fill='" . $hex . "'/><circle cx='33.5' cy='19' r='1.3' fill='" . $hex . "'/><circle cx='46.5' cy='19' r='1.3' fill='" . $hex . "'/></svg>";
			wp_add_inline_style( 'injil-help-dropcap', 'body.ih-dropcap{--ih-dropcap-arch:url("data:image/svg+xml,' . rawurlencode( $svg ) . '")}' );
		}
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
