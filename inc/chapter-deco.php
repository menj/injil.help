<?php
/**
 * Chapter art (3.64.0): a decorative band of tilework above the Introduction and the 27 sections of
 * The Gospel According to Islam.
 *
 * The picture is not in the theme. The owner uploads it to the Media Library and pastes its address
 * in Theme Options > Reading, because a stock licence does not allow the file to be passed on, and
 * the theme is a public repository. With no address the band is not shown. The band is added when
 * the page is shown, so the pages in the database do not change. It is decorative: hidden from
 * screen readers and never the only carrier of meaning. Each section shows a different part of the
 * picture.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/**
 * The band position for this view: 0 for the Introduction, the section number for a section, or -1
 * when the view is neither.
 */
function injil_help_chapter_deco_slot(): int {
	if ( ! is_page() ) {
		return -1;
	}
	$post   = get_queried_object();
	$parent = ( $post && $post->post_parent ) ? get_post( $post->post_parent ) : null;
	if ( ! $parent || 'gospel-according-to-islam' !== $parent->post_name ) {
		return -1;
	}
	if ( 'introduction' === $post->post_name ) {
		return 0;
	}
	$n = function_exists( 'injil_help_gospel_section_number' ) ? (int) injil_help_gospel_section_number( $post->post_name ) : 0;
	return $n > 0 ? $n : -1;
}

/** The band for a slot, or '' when no picture is set. */
function injil_help_chapter_deco_html( int $slot ): string {
	$url = (string) injil_help_get_option( 'chapter_deco_image' );
	if ( '' === $url || $slot < 0 ) {
		return '';
	}
	$x = ( $slot * 37 ) % 101;
	$y = ( $slot * 53 ) % 101;
	return '<div class="ih-chapter-deco" aria-hidden="true" style="background-image:url(' . esc_url( $url ) . ');background-position:' . (int) $x . '% ' . (int) $y . '%"></div>';
}

add_filter(
	'the_content',
	static function ( $content ) {
		if ( ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		return injil_help_chapter_deco_html( injil_help_chapter_deco_slot() ) . $content;
	},
	31
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( '' !== (string) injil_help_get_option( 'chapter_deco_image' ) && injil_help_chapter_deco_slot() >= 0 ) {
			wp_enqueue_style( 'injil-help-chapter-deco', get_stylesheet_directory_uri() . '/assets/css/chapter-deco.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		}
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
