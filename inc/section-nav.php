<?php
/**
 * Section side navigation (3.60.0): on each of the 27 sections of The Gospel According to Islam, a
 * list of the sections in the same chapter stands beside the text, the current one marked, with a
 * link to all the sections.
 *
 * The navigation is built on the server from narrative.json and added to the page content when
 * the page is shown, so the pages in the database do not change and it works without JavaScript.
 * From 1000 pixels it is a sticky column on the left; below that it sits above the text as a short
 * list. Theme Options > Reading switches it on or off.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** The number of the gospel section this view shows, or 0 when it shows none. */
function injil_help_section_nav_current(): int {
	if ( ! is_page() || ! function_exists( 'injil_help_gospel_section_number' ) ) {
		return 0;
	}
	$post   = get_queried_object();
	$parent = ( $post && $post->post_parent ) ? get_post( $post->post_parent ) : null;
	if ( ! $parent || 'gospel-according-to-islam' !== $parent->post_name ) {
		return 0;
	}
	return (int) injil_help_gospel_section_number( $post->post_name );
}

/**
 * The navigation for section $n: the sections of its chapter and a link to all of them.
 *
 * @return string HTML, or '' when the section is not in the narrative.
 */
function injil_help_section_nav_html( int $n ): string {
	$nar = injil_help_narrative_data();
	if ( empty( $nar['sections'][ $n ] ) ) {
		return '';
	}
	$chapter = (int) $nar['sections'][ $n ]['chapter'];
	$titles  = injil_help_gospel_islam_data()['chapters'];
	$items   = '';
	foreach ( $nar['sections'] as $k => $sec ) {
		if ( (int) $sec['chapter'] !== $chapter ) {
			continue;
		}
		$label   = '<span class="ih-secnav__n">' . (int) $k . '</span>' . esc_html( $titles[ $k ]['title'] ?? '' );
		$current = ( (int) $k === $n );
		$items  .= '<li' . ( $current ? ' class="is-current"' : '' ) . '><a href="' . esc_url( home_url( '/' . injil_help_gospel_section_path( $k ) . '/' ) ) . '"' . ( $current ? ' aria-current="page"' : '' ) . '>' . $label . '</a></li>';
	}
	return '<nav class="ih-secnav" aria-label="' . esc_attr( injil_help_text( 'gospel', 'chapter_nav_label' ) ) . '">'
		. '<p class="ih-secnav__head">' . esc_html( sprintf( injil_help_text( 'gospel', 'chapter_nav' ), $chapter, $nar['chapters'][ $chapter ] ?? '' ) ) . '</p>'
		. '<ul class="ih-secnav__list">' . $items . '</ul>'
		. '<a class="ih-secnav__all" href="' . esc_url( home_url( '/gospel-according-to-islam/' ) ) . '">' . esc_html( sprintf( injil_help_text( 'gospel', 'all_sections' ), count( $nar['sections'] ) ) ) . '</a>'
		. '</nav>';
}

/** Whether the navigation belongs on this view. */
function injil_help_section_nav_wanted(): int {
	if ( ! injil_help_get_option( 'section_nav' ) || ! in_the_loop() || ! is_main_query() ) {
		return 0;
	}
	return injil_help_section_nav_current();
}

add_filter(
	'the_content',
	static function ( $content ) {
		$n = injil_help_section_nav_wanted();
		if ( ! $n ) {
			return $content;
		}
		$nav = injil_help_section_nav_html( $n );
		if ( '' === $nav ) {
			return $content;
		}
		// The text goes in a box that keeps the theme's constrained layout, so its blocks are set as before.
		return '<div class="ih-sec-layout">' . $nav . '<div class="ih-sec-main is-layout-constrained">' . $content . '</div></div>';
	},
	30
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( injil_help_get_option( 'section_nav' ) && injil_help_section_nav_current() ) {
			wp_enqueue_style( 'injil-help-section-nav', get_stylesheet_directory_uri() . '/assets/css/section-nav.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		}
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
