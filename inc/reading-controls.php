<?php
/**
 * Reading comfort (3.59.0): a small "Aa" control on a single post or page. The reader picks a text
 * size and a line spacing for the body text; the choice is kept in the browser (localStorage) and
 * nothing is sent anywhere. Theme Options > Reading switches it on or off.
 *
 * A one-line script in the head applies the saved choice before the page paints, so the text does
 * not jump. The control itself is built by assets/js/reading-controls.js. Without JavaScript the
 * page reads at the theme's own size.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** Whether the control belongs on this view. */
function injil_help_reading_controls_wanted(): bool {
	return (bool) injil_help_get_option( 'reading_controls' ) && is_singular() && ! is_front_page();
}

/** The labels the script needs, in the site's language. */
function injil_help_reading_controls_labels(): array {
	return array(
		'open'    => __( 'Reading comfort', 'injil-help' ),
		'size'    => __( 'Text size', 'injil-help' ),
		'smaller' => __( 'Smaller text', 'injil-help' ),
		'larger'  => __( 'Larger text', 'injil-help' ),
		'lead'    => __( 'Line spacing', 'injil-help' ),
		'tight'   => __( 'Tight', 'injil-help' ),
		'normal'  => __( 'Normal', 'injil-help' ),
		'loose'   => __( 'Roomy', 'injil-help' ),
		'reset'   => __( 'Reset', 'injil-help' ),
	);
}

// The saved choice goes on <html> before the first paint.
add_action(
	'wp_head',
	static function (): void {
		if ( ! injil_help_reading_controls_wanted() ) {
			return;
		}
		$js = '(function(d){try{var s=JSON.parse(localStorage.getItem("ih-rc")||"{}"),r=d.documentElement;if(s.s>=0&&s.s<=4&&s.s!==2){r.setAttribute("data-ih-size",s.s|0);}if(s.l>=0&&s.l<=2&&s.l!==1){r.setAttribute("data-ih-lead",s.l|0);}}catch(e){}})(document);';
		wp_print_inline_script_tag( $js, array( 'id' => 'injil-help-rc-flag' ) );
	},
	1
);

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( ! injil_help_reading_controls_wanted() ) {
			return;
		}
		wp_enqueue_style( 'injil-help-reading-controls', get_stylesheet_directory_uri() . '/assets/css/reading-controls.css', array( 'injil-help' ), INJIL_HELP_VERSION );
		wp_enqueue_script( 'injil-help-reading-controls', get_stylesheet_directory_uri() . '/assets/js/reading-controls.js', array(), INJIL_HELP_VERSION, array( 'in_footer' => true, 'strategy' => 'defer' ) );
		wp_localize_script( 'injil-help-reading-controls', 'ihReading', injil_help_reading_controls_labels() );
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
