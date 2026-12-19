<?php
/**
 * Synoptic parallels: a table of the passages the four gospels share, section by section, with each
 * reference linked to the text. The data sits in inc/data/synoptic.json (sections, each with rows of
 * title, Matthew, Mark, Luke, John). Shortcode: [synoptic_parallels].
 *
 * @package injil-help
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** The four gospel columns: data index => book slug and display name. */
function injil_help_synoptic_columns(): array {
	return array(
		1 => array( 'matthew', 'Matthew' ),
		2 => array( 'mark', 'Mark' ),
		3 => array( 'luke', 'Luke' ),
		4 => array( 'john', 'John' ),
	);
}

/** The sections, read once. Returns an empty array when the file is missing or damaged. */
function injil_help_synoptic_data(): array {
	static $data = null;
	if ( null === $data ) {
		$raw  = is_readable( get_stylesheet_directory() . '/inc/data/synoptic.json' ) ? file_get_contents( get_stylesheet_directory() . '/inc/data/synoptic.json' ) : '';
		$data = json_decode( (string) $raw, true );
		$data = is_array( $data ) ? $data : array();
	}
	return $data;
}

/** One reference such as "9:43b-45" as a link to its first verse; text that is not a reference stays text. */
function injil_help_synoptic_ref( string $ref, string $slug, string $book ): string {
	$ref = trim( $ref );
	if ( ! preg_match( '/^(\d{1,3})(?::(\d{1,3}))?/', $ref, $m ) ) {
		return esc_html( $ref );
	}
	$url = injil_help_bibleref_url( $slug, (int) $m[1], isset( $m[2] ) ? (int) $m[2] : 0 );
	return '<a class="ih-syn__ref" href="' . esc_url( $url ) . '" rel="noopener" aria-label="' . esc_attr( $book . ' ' . $ref ) . '">' . esc_html( $ref ) . '</a>';
}

/** Anchor id of a section: "s1", "s2" and so on, by position. */
function injil_help_synoptic_id( int $i ): string {
	return 'synoptic-' . ( $i + 1 );
}

function injil_help_synoptic_render(): string {
	$sections = injil_help_synoptic_data();
	if ( ! $sections || ! function_exists( 'injil_help_bibleref_url' ) ) {
		return '';
	}
	if ( ! wp_style_is( 'injil-help-synoptic', 'enqueued' ) ) {
		wp_enqueue_style( 'injil-help-synoptic', get_stylesheet_directory_uri() . '/assets/css/synoptic.css', array( 'injil-help' ), INJIL_HELP_VERSION );
	}
	$cols = injil_help_synoptic_columns();
	$out  = '<nav class="ih-syn__index" aria-label="' . esc_attr__( 'Sections of the parallels', 'injil-help' ) . '"><ol>';
	foreach ( $sections as $i => $sec ) {
		$out .= '<li><a href="#' . esc_attr( injil_help_synoptic_id( $i ) ) . '">' . esc_html( (string) ( $sec['title'] ?? '' ) ) . '</a></li>';
	}
	$out .= '</ol></nav>';
	foreach ( $sections as $i => $sec ) {
		$out .= '<section class="ih-syn" aria-labelledby="' . esc_attr( injil_help_synoptic_id( $i ) ) . '">';
		$out .= '<h2 class="ih-syn__title" id="' . esc_attr( injil_help_synoptic_id( $i ) ) . '">' . esc_html( (string) ( $sec['title'] ?? '' ) ) . '</h2>';
		$out .= '<div class="ih-syn__scroll" tabindex="0" role="region" aria-labelledby="' . esc_attr( injil_help_synoptic_id( $i ) ) . '"><table class="ih-syn__table"><thead><tr><th scope="col">' . esc_html__( 'Passage', 'injil-help' ) . '</th>';
		foreach ( $cols as $c ) {
			$out .= '<th scope="col">' . esc_html( $c[1] ) . '</th>';
		}
		$out .= '</tr></thead><tbody>';
		foreach ( (array) ( $sec['rows'] ?? array() ) as $row ) {
			$out .= '<tr><th scope="row">' . esc_html( (string) ( $row[0] ?? '' ) ) . '</th>';
			foreach ( $cols as $k => $c ) {
				$refs = array();
				foreach ( (array) ( $row[ $k ] ?? array() ) as $ref ) {
					$refs[] = injil_help_synoptic_ref( (string) $ref, $c[0], $c[1] );
				}
				$out .= '<td data-label="' . esc_attr( $c[1] ) . '">' . ( $refs ? implode( '<br>', $refs ) : '<span class="ih-syn__none" aria-hidden="true">&ndash;</span><span class="screen-reader-text">' . esc_html__( 'No parallel', 'injil-help' ) . '</span>' ) . '</td>';
			}
			$out .= '</tr>';
		}
		$out .= '</tbody></table></div></section>';
	}
	return $out;
}
add_shortcode( 'synoptic_parallels', 'injil_help_synoptic_render' );

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
