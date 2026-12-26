<?php
/**
 * Theme Options: Appearance > Theme Options, a tabbed settings page.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

const INJIL_HELP_OPTION = 'injil_help_options';

/** Palette slugs that can be overridden, with labels and theme.json defaults. */
function injil_help_color_fields() {
	return array(
		'base'     => array( __( 'Page background (parchment)', 'injil-help' ), '#f6f1e6' ),
		'contrast' => array( __( 'Text (ink)', 'injil-help' ), '#2a2420' ),
		'accent-1' => array( __( "Primary (Qur'anic green)", 'injil-help' ), '#1f5c4a' ),
		'accent-2' => array( __( 'Headings and labels (rubric red)', 'injil-help' ), '#9b2c2c' ),
		'accent-3' => array( __( 'Highlights (gold)', 'injil-help' ), '#c39a3f' ),
		'accent-4' => array( __( 'Links and notes (lapis)', 'injil-help' ), '#2d4a7a' ),
		'accent-5' => array( __( 'Panels (vellum)', 'injil-help' ), '#ece3d1' ),
		'accent-6' => array( __( 'Rules and borders', 'injil-help' ), '#d8cbb2' ),
		'muted'    => array( __( 'Secondary text', 'injil-help' ), '#6b6158' ),
	);
}

function injil_help_option_defaults() {
	return array(
		'colors'           => array(),
		'footer_mark'      => 1,
		'ornament'         => 'rich',
		'animate'          => 1,
		'parallax'         => 'strong',
		'gospel_layout'    => 'columns',
		'content_width'    => 'wide',
		'toc_auto'         => 0,
		'justify'          => 1,
		'justify_scope'    => 'all',
		'justify_hyphens'  => 1,
		'justify_desktop'  => 0,
		'justify_exclude'  => '',
		'block_app_passwords' => 1,
		'block_xmlrpc'     => 1,
		'block_rest_writes' => 1,
		'spam_gate'        => 1,
		'spam_gone'        => 1,
		'favicon_force'    => 0,
		'favicon_url'      => '',
		'share'            => 1,
		'share_networks'   => array( 'x', 'facebook', 'whatsapp', 'telegram', 'reddit', 'linkedin', 'bluesky', 'threads' ),
		'share_types'      => array( 'post', 'page' ),
		'share_label'      => '',
		'schema'           => 'auto',
		'home_title'       => '',
		'home_description' => '',
		'pillar_title'     => '',
		'og_image'         => '',
		'author_name'      => '',
		'author_url'       => '',
		'same_as'          => "https://menj.bio\nhttps://apostleofdoom.org",
		'org_logo'         => '',
		'ctx_own'          => 1,
		'ctx_sister'       => 1,
		'ctx_own_max'      => 4,
		'ctx_sister_max'   => 3,
		'ctx_extra'        => '',
		'ctx_exclude'      => '',
		'remote_images'    => 0,
		'pexels_key'       => '',
		'progress'         => 1,
		'progress_types'   => array( 'post', 'page' ),
		'progress_position' => 'top',
		'progress_height'  => 3,
		'progress_color'   => '',
		'progress_track'   => '',
		'social_profiles'  => array(),
		'social_footer'    => 1,
		'login_design'     => 1,
		'login_message'    => '',
		'login_slug'       => '',
		'endmark'          => 1,
		'endmark_types'    => array( 'post', 'page' ),
		'endmark_symbol'   => 'star',
		'endmark_custom'   => '',
		'endmark_color'    => '',
		'endmark_placement' => 'paragraph',
		'endmark_type'     => 'symbol',
		'endmark_image'    => '',
		'endmark_image_size' => 16,
		'endmark_svg'      => 0,
		'endmark_min_words' => 0,
		'endmark_exclude_posts' => '',
		'endmark_exclude_terms' => '',
		'endmark_mobile_hide' => 0,
		'endmark_amp'      => 1,
		'endmark_margin'   => '',
		'endmark_schema'   => 0,
		'endmark_schema_type' => 'WebPageElement',
		'abstract_style'   => 'modern',
		'abstract_radius'  => 8,
		'abstract_hover'   => 1,
		'abstract_schema'  => 1,
		'abstract_schema_type' => 'CreativeWork',
		'abstract_bg'      => '',
		'abstract_bg_end'  => '',
		'abstract_text'    => '',
		'abstract_title'   => '',
		'abstract_accent'  => '',
		'cite_auto'        => 1,
		'cite_types'       => array( 'post', 'page' ),
		'cite_position'    => 'bottom',
		'cite_style'       => 'apa',
		'cite_formats'     => array( 'apa', 'mla', 'chicago', 'harvard', 'vancouver', 'ieee', 'ama', 'asa', 'turabian', 'wikipedia', 'acs', 'aip', 'nlm', 'aaa', 'apsa', 'oscola', 'nature', 'acm', 'bluebook', 'iso690' ),
		'cite_export'      => 1,
		'cite_author'      => '',
		'cite_et_al'       => 3,
		'cite_exclude'     => '',
		'cite_scholar'     => 1,
		'gate'               => 1,
		'gate_types'         => array( 'post' ),
		'gate_devices'       => 'all',
		'gate_breakpoint'    => 782,
		'gate_height'        => 600,
		'gate_min_words'     => 350,
		'gate_label'         => 'Read Full Article',
		'gate_scheme'        => 'theme',
		'gate_fade_height'   => 160,
		'gate_radius'        => 4,
		'gate_fade'          => '#ffffff',
		'gate_button_bg'     => '#ffffff',
		'gate_button_text'   => '#111111',
		'gate_button_border' => '#111111',
		'gate_hover_bg'      => '#111111',
		'gate_hover_text'    => '#ffffff',
		'gate_exclude_terms' => '',
		'gate_exclude_posts' => '',
		'gate_skip_logged_in' => 0,
		'cite_orcid'       => '',
		'apparatus'        => 1,
		'quotations'       => 1,
		'typography'       => 1,
		'fn_tooltips'      => 1,
		'margin_notes'     => 1,
		'section_nav'      => 1,
		'chapter_deco'     => 1,
		'chapter_deco_image' => '',
		'reading_controls' => 1,
		'dropcap'          => 'arch',
		'bible_refs'       => 1,
		'hreflang'         => 1,
		'hreflang_lang'    => '',
		'hreflang_xdefault' => 'self',
	);
}

function injil_help_get_option( $key = null ) {
	$opts = wp_parse_args( (array) get_option( INJIL_HELP_OPTION, array() ), injil_help_option_defaults() );
	return null === $key ? $opts : ( $opts[ $key ] ?? null );
}

/** The submitted value of a select when it is one of the allowed values, else the default; never null. */
function injil_help_pick( $in, $key, $allowed, $default ) {
	$value = $in[ $key ] ?? $default;
	return in_array( $value, $allowed, true ) ? $value : $default;
}

function injil_help_sanitize_options( $in ) {
	$in  = is_array( $in ) ? $in : array();
	$out = injil_help_option_defaults();

	foreach ( array_keys( injil_help_color_fields() ) as $slug ) {
		$hex = sanitize_hex_color( $in['colors'][ $slug ] ?? '' );
		if ( $hex ) {
			$out['colors'][ $slug ] = $hex;
		}
	}
	$out['footer_mark']      = empty( $in['footer_mark'] ) ? 0 : 1;
	$out['ornament']         = injil_help_pick( $in, 'ornament', array( 'rich', 'subtle', 'off' ), 'rich' );
	$out['animate']          = empty( $in['animate'] ) ? 0 : 1;
	$out['parallax']         = injil_help_pick( $in, 'parallax', array( 'strong', 'gentle', 'off' ), 'strong' );
	$out['gospel_layout']    = injil_help_pick( $in, 'gospel_layout', array( 'columns', 'single', 'plain' ), 'columns' );
	$out['content_width']    = injil_help_pick( $in, 'content_width', array( 'reading', 'wide', 'full' ), 'wide' );
	$out['toc_auto']         = empty( $in['toc_auto'] ) ? 0 : 1;
	$out['justify']          = empty( $in['justify'] ) ? 0 : 1;
	$out['justify_scope']    = injil_help_pick( $in, 'justify_scope', array( 'all', 'posts' ), 'all' );
	$out['justify_hyphens']  = empty( $in['justify_hyphens'] ) ? 0 : 1;
	$out['justify_desktop']  = empty( $in['justify_desktop'] ) ? 0 : 1;
	$out['justify_exclude']  = function_exists( 'injil_help_justify_clean_selectors' ) ? injil_help_justify_clean_selectors( $in['justify_exclude'] ?? '' ) : '';
	// The Security switches change only for someone who may manage options; anyone else keeps the stored values.
	$stored = injil_help_get_option();
	foreach ( array( 'block_app_passwords', 'block_xmlrpc', 'block_rest_writes', 'spam_gate', 'spam_gone' ) as $key ) {
		$out[ $key ] = current_user_can( 'manage_options' ) ? ( empty( $in[ $key ] ) ? 0 : 1 ) : ( empty( $stored[ $key ] ) ? 0 : 1 );
	}
	$out['favicon_force']    = empty( $in['favicon_force'] ) ? 0 : 1;
	$out['favicon_url']      = esc_url_raw( $in['favicon_url'] ?? '' );
	$out['share']            = empty( $in['share'] ) ? 0 : 1;
	$out['share_networks']   = array_values( array_intersect( array_keys( injil_help_share_networks() ), array_map( 'sanitize_key', (array) ( $in['share_networks'] ?? array() ) ) ) );
	$out['share_types']      = array_values( array_intersect( array( 'post', 'page' ), array_map( 'sanitize_key', (array) ( $in['share_types'] ?? array() ) ) ) );
	$out['share_label']      = sanitize_text_field( $in['share_label'] ?? '' );
	$out['schema']           = injil_help_pick( $in, 'schema', array( 'auto', 'on', 'off' ), 'auto' );
	$out['home_title']       = sanitize_text_field( $in['home_title'] ?? '' );
	$out['home_description'] = sanitize_textarea_field( $in['home_description'] ?? '' );
	$out['pillar_title']     = sanitize_text_field( $in['pillar_title'] ?? '' );
	$out['og_image']         = esc_url_raw( $in['og_image'] ?? '' );
	$out['author_name']      = sanitize_text_field( $in['author_name'] ?? '' );
	$out['author_url']       = esc_url_raw( $in['author_url'] ?? '' );
	$out['same_as']          = implode( "\n", array_filter( array_map( 'esc_url_raw', array_map( 'trim', explode( "\n", (string) ( $in['same_as'] ?? '' ) ) ) ) ) );
	$out['org_logo']         = esc_url_raw( $in['org_logo'] ?? '' );
	$out['ctx_own']          = empty( $in['ctx_own'] ) ? 0 : 1;
	$out['ctx_sister']       = empty( $in['ctx_sister'] ) ? 0 : 1;
	$out['ctx_own_max']      = max( 0, min( 15, (int) ( $in['ctx_own_max'] ?? 4 ) ) );
	$out['ctx_sister_max']   = max( 0, min( 10, (int) ( $in['ctx_sister_max'] ?? 3 ) ) );
	// Split without the u flag, which fails (returns false) on invalid UTF-8. Addresses and
	// slugs keep their %XX octets: sanitize_text_field() deletes them, which turns an Arabic
	// slug such as /%d8%a7/ into //.
	$out['ctx_extra']        = implode( "\n", array_filter( array_map( 'injil_help_sanitize_ctx_line', preg_split( '/\r\n|\r|\n/', (string) ( $in['ctx_extra'] ?? '' ) ) ) ) );
	$out['ctx_exclude']      = implode( "\n", array_filter( array_map( 'injil_help_sanitize_ctx_slug', preg_split( '/\r\n|\r|\n/', (string) ( $in['ctx_exclude'] ?? '' ) ) ) ) );
	$out['remote_images']    = empty( $in['remote_images'] ) ? 0 : 1;
	$out['pexels_key']       = substr( (string) preg_replace( '/[^A-Za-z0-9]/', '', (string) ( $in['pexels_key'] ?? '' ) ), 0, 80 );
	$out['progress']         = empty( $in['progress'] ) ? 0 : 1;
	$out['progress_types']   = array_values( array_intersect( array_keys( injil_help_progress_type_choices() ), array_map( 'sanitize_key', (array) ( $in['progress_types'] ?? array() ) ) ) );
	$out['progress_position'] = injil_help_pick( $in, 'progress_position', array( 'top', 'bottom' ), 'top' );
	$out['progress_height']  = max( 1, min( 12, (int) ( $in['progress_height'] ?? 3 ) ) );
	$out['progress_color']   = (string) sanitize_hex_color( $in['progress_color'] ?? '' );
	$out['progress_track']   = (string) sanitize_hex_color( $in['progress_track'] ?? '' );
	foreach ( array_keys( injil_help_social_networks() ) as $net ) {
		$url = esc_url_raw( trim( (string) ( $in['social_profiles'][ $net ] ?? '' ) ), array( 'https', 'http' ) );
		if ( '' !== $url ) {
			$out['social_profiles'][ $net ] = $url;
		}
	}
	$out['social_footer']    = empty( $in['social_footer'] ) ? 0 : 1;
	$out['login_design']     = empty( $in['login_design'] ) ? 0 : 1;
	$out['login_message']    = sanitize_text_field( $in['login_message'] ?? '' );
	// The hidden log-in address changes only for an administrator, and only to a slug that is safe: not a
	// query variable, not a page that exists. A bad one keeps the stored address and says why.
	$out['login_slug'] = (string) ( $stored['login_slug'] ?? '' );
	if ( current_user_can( 'manage_options' ) && isset( $in['login_slug'] ) ) {
		$typed = trim( (string) $in['login_slug'] );
		if ( '' === $typed ) {
			$out['login_slug'] = '';
		} elseif ( function_exists( 'injil_help_hl_clean' ) && '' !== injil_help_hl_clean( $typed ) ) {
			$out['login_slug'] = injil_help_hl_clean( $typed );
		} else {
			add_settings_error( INJIL_HELP_OPTION, 'login_slug', __( 'That log-in address cannot be used: it is a word WordPress reserves or a page that already exists. The old address is kept.', 'injil-help' ), 'error' );
		}
	}
	$out['endmark']        = empty( $in['endmark'] ) ? 0 : 1;
	$out['endmark_types']  = array_values( array_intersect( array_keys( injil_help_progress_type_choices() ), array_map( 'sanitize_key', (array) ( $in['endmark_types'] ?? array() ) ) ) );
	$out['endmark_symbol'] = injil_help_pick( $in, 'endmark_symbol', array( 'star', 'diamond', 'square', 'fleuron', 'custom' ), 'star' );
	$out['endmark_custom'] = mb_substr( sanitize_text_field( $in['endmark_custom'] ?? '' ), 0, 4 );
	$out['endmark_color']  = (string) sanitize_hex_color( $in['endmark_color'] ?? '' );
	$out['endmark_placement'] = injil_help_pick( $in, 'endmark_placement', array( 'paragraph', 'notes', 'append' ), 'paragraph' );
	$out['endmark_type']      = injil_help_pick( $in, 'endmark_type', array( 'symbol', 'image' ), 'symbol' );
	$out['endmark_image']     = esc_url_raw( (string) ( $in['endmark_image'] ?? '' ) );
	$out['endmark_image_size'] = max( 8, min( 64, absint( $in['endmark_image_size'] ?? 16 ) ) );
	$out['endmark_svg']       = empty( $in['endmark_svg'] ) ? 0 : 1;
	$out['endmark_min_words'] = min( 5000, absint( $in['endmark_min_words'] ?? 0 ) );
	$out['endmark_exclude_posts'] = implode( ', ', array_filter( array_map( 'absint', preg_split( '/[\s,]+/', (string) ( $in['endmark_exclude_posts'] ?? '' ) ) ?: array() ) ) );
	$out['endmark_exclude_terms'] = implode( ', ', array_filter( array_map( 'absint', preg_split( '/[\s,]+/', (string) ( $in['endmark_exclude_terms'] ?? '' ) ) ?: array() ) ) );
	$out['endmark_mobile_hide'] = empty( $in['endmark_mobile_hide'] ) ? 0 : 1;
	$out['endmark_amp']       = empty( $in['endmark_amp'] ) ? 0 : 1;
	$margin                   = trim( (string) ( $in['endmark_margin'] ?? '' ) );
	$out['endmark_margin']    = preg_match( '/^-?\d+(\.\d+)?(em|rem|px)$/', $margin ) ? $margin : '';
	$out['endmark_schema']    = empty( $in['endmark_schema'] ) ? 0 : 1;
	$out['endmark_schema_type'] = injil_help_pick( $in, 'endmark_schema_type', array( 'WebPageElement', 'CreativeWork' ), 'WebPageElement' );
	$out['abstract_style']    = injil_help_pick( $in, 'abstract_style', array( 'modern', 'academic', 'minimal', 'card', 'ruled', 'editorial', 'summary', 'bulletin' ), 'modern' );
	$out['abstract_radius']   = min( 32, absint( $in['abstract_radius'] ?? 8 ) );
	$out['abstract_hover']    = empty( $in['abstract_hover'] ) ? 0 : 1;
	$out['abstract_schema']   = empty( $in['abstract_schema'] ) ? 0 : 1;
	$out['abstract_schema_type'] = injil_help_pick( $in, 'abstract_schema_type', array( 'CreativeWork', 'ScholarlyArticle', 'Article' ), 'CreativeWork' );
	foreach ( array( 'abstract_bg', 'abstract_bg_end', 'abstract_text', 'abstract_title', 'abstract_accent' ) as $ckey ) {
		$out[ $ckey ] = (string) sanitize_hex_color( $in[ $ckey ] ?? '' );
	}
	$out['cite_auto']         = empty( $in['cite_auto'] ) ? 0 : 1;
	$out['cite_types']        = array_values( array_intersect( array_keys( injil_help_progress_type_choices() ), array_map( 'sanitize_key', (array) ( $in['cite_types'] ?? array() ) ) ) );
	$out['cite_position']     = injil_help_pick( $in, 'cite_position', array( 'bottom', 'top' ), 'bottom' );
	$cite_all                 = injil_help_option_defaults()['cite_formats'];
	$out['cite_formats']      = array_values( array_intersect( $cite_all, array_map( 'sanitize_key', (array) ( $in['cite_formats'] ?? array() ) ) ) ) ?: array( 'apa' );
	$out['cite_style']        = injil_help_pick( $in, 'cite_style', $out['cite_formats'], $out['cite_formats'][0] );
	$out['cite_export']       = empty( $in['cite_export'] ) ? 0 : 1;
	$out['cite_author']       = mb_substr( sanitize_text_field( $in['cite_author'] ?? '' ), 0, 200 );
	$out['cite_et_al']        = max( 1, min( 20, absint( $in['cite_et_al'] ?? 3 ) ) );
	$out['cite_exclude']      = implode( ', ', array_filter( array_map( 'absint', preg_split( '/[\s,]+/', (string) ( $in['cite_exclude'] ?? '' ) ) ?: array() ) ) );
	$out['cite_scholar']      = empty( $in['cite_scholar'] ) ? 0 : 1;
	$gate_def                 = injil_help_option_defaults();
	$out['gate']              = empty( $in['gate'] ) ? 0 : 1;
	$out['gate_types']        = array_values( array_intersect( array_keys( injil_help_progress_type_choices() ), array_map( 'sanitize_key', (array) ( $in['gate_types'] ?? array() ) ) ) );
	$out['gate_devices']      = injil_help_pick( $in, 'gate_devices', array( 'all', 'mobile' ), 'all' );
	$out['gate_breakpoint']   = max( 320, min( 1600, (int) ( $in['gate_breakpoint'] ?? 782 ) ) );
	$out['gate_height']       = max( 200, min( 4000, (int) ( $in['gate_height'] ?? 600 ) ) );
	$out['gate_min_words']    = max( 0, min( 20000, (int) ( $in['gate_min_words'] ?? 350 ) ) );
	$gate_label               = mb_substr( sanitize_text_field( $in['gate_label'] ?? '' ), 0, 60 );
	$out['gate_label']        = '' !== $gate_label ? $gate_label : $gate_def['gate_label'];
	$out['gate_scheme']       = injil_help_pick( $in, 'gate_scheme', array( 'theme', 'auto', 'light', 'dark', 'custom' ), 'theme' );
	$out['gate_fade_height']  = max( 40, min( 400, (int) ( $in['gate_fade_height'] ?? 160 ) ) );
	$out['gate_radius']       = max( 0, min( 40, (int) ( $in['gate_radius'] ?? 4 ) ) );
	foreach ( array( 'gate_fade', 'gate_button_bg', 'gate_button_text', 'gate_button_border', 'gate_hover_bg', 'gate_hover_text' ) as $gkey ) {
		$out[ $gkey ] = sanitize_hex_color( is_string( $in[ $gkey ] ?? null ) ? $in[ $gkey ] : '' ) ?: $gate_def[ $gkey ];
	}
	$out['gate_exclude_terms'] = implode( ', ', array_filter( array_map( 'absint', preg_split( '/[\s,]+/', (string) ( $in['gate_exclude_terms'] ?? '' ) ) ?: array() ) ) );
	$out['gate_exclude_posts'] = implode( ', ', array_filter( array_map( 'absint', preg_split( '/[\s,]+/', (string) ( $in['gate_exclude_posts'] ?? '' ) ) ?: array() ) ) );
	$out['gate_skip_logged_in'] = empty( $in['gate_skip_logged_in'] ) ? 0 : 1;
	$out['cite_orcid']        = mb_substr( sanitize_text_field( $in['cite_orcid'] ?? '' ), 0, 40 );
	$out['typography']     = empty( $in['typography'] ) ? 0 : 1;
	$out['quotations']     = empty( $in['quotations'] ) ? 0 : 1;
	$out['apparatus']      = empty( $in['apparatus'] ) ? 0 : 1;
	$out['fn_tooltips']    = empty( $in['fn_tooltips'] ) ? 0 : 1;
	$out['margin_notes']     = empty( $in['margin_notes'] ) ? 0 : 1;
	$out['chapter_deco']     = empty( $in['chapter_deco'] ) ? 0 : 1;
	$out['chapter_deco_image'] = esc_url_raw( (string) ( $in['chapter_deco_image'] ?? '' ) );
	$out['section_nav']      = empty( $in['section_nav'] ) ? 0 : 1;
	$out['reading_controls'] = empty( $in['reading_controls'] ) ? 0 : 1;
	if ( isset( $in['dropcap'] ) && in_array( $in['dropcap'], array( 'diamond', 'star' ), true ) ) {
		$in['dropcap'] = 'arch';
	}
	$out['dropcap']        = injil_help_pick( $in, 'dropcap', array( 'arch', 'plain', 'blackletter', 'none' ), 'arch' );
	$out['bible_refs']     = empty( $in['bible_refs'] ) ? 0 : 1;
	$out['hreflang']       = empty( $in['hreflang'] ) ? 0 : 1;
	$out['hreflang_lang']  = function_exists( 'injil_help_hreflang_code' ) ? injil_help_hreflang_code( sanitize_text_field( $in['hreflang_lang'] ?? '' ) ) : '';
	if ( 'x-default' === $out['hreflang_lang'] ) {
		$out['hreflang_lang'] = '';
	}
	$out['hreflang_xdefault'] = injil_help_pick( $in, 'hreflang_xdefault', array( 'self', 'none' ), 'self' );
	return $out;
}

/** The post types the reading bar can be shown on: every public type but attachments, name => label. */
function injil_help_progress_type_choices() {
	$out = array();
	foreach ( get_post_types( array( 'public' => true ), 'objects' ) as $name => $obj ) {
		if ( 'attachment' !== $name ) {
			$out[ $name ] = $obj->labels->singular_name;
		}
	}
	return $out;
}

/**
 * One "phrase | address" line: the phrase as plain text, the address as a URL, so its %XX
 * octets survive. A line without an address, or whose address is refused, is dropped.
 *
 * @param string $line Raw line.
 * @return string
 */
function injil_help_sanitize_ctx_line( $line ) {
	$parts = array_map( 'trim', explode( '|', (string) $line, 2 ) );
	if ( count( $parts ) < 2 ) {
		return '';
	}
	$phrase  = sanitize_text_field( $parts[0] );
	$address = esc_url_raw( $parts[1] );
	return ( '' === $phrase || '' === $address ) ? '' : $phrase . ' | ' . $address;
}

/**
 * One excluded slug or path: tags and invalid bytes removed, %XX octets kept, since
 * WordPress stores a non-ASCII slug percent-encoded.
 *
 * @param string $line Raw line.
 * @return string
 */
function injil_help_sanitize_ctx_slug( $line ) {
	return trim( preg_replace( '/\s+/', ' ', wp_strip_all_tags( wp_check_invalid_utf8( (string) $line ) ) ) );
}

/**
 * 3.12.0 makes the reading column the default. A site still on the former default, full width,
 * moves to it once; anyone who then picks full width again under Theme Options keeps it.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'injil_help_width_312' ) ) {
			return;
		}
		$saved = get_option( INJIL_HELP_OPTION );
		if ( is_array( $saved ) && 'full' === ( $saved['content_width'] ?? '' ) ) {
			$saved['content_width'] = 'reading';
			update_option( INJIL_HELP_OPTION, $saved );
		}
		update_option( 'injil_help_width_312', 1, false );
	}
);

/**
 * 3.51.8 makes the wide page the default. A site still on the former default, the reading column,
 * moves to it once; anyone who then picks the reading column again under Theme Options keeps it.
 */
add_action(
	'init',
	function () {
		if ( get_option( 'injil_help_width_3518' ) ) {
			return;
		}
		$saved = get_option( INJIL_HELP_OPTION );
		if ( is_array( $saved ) && 'reading' === ( $saved['content_width'] ?? '' ) ) {
			$saved['content_width'] = 'wide';
			update_option( INJIL_HELP_OPTION, $saved );
		}
		update_option( 'injil_help_width_3518', 1, false );
	}
);

add_action(
	'admin_init',
	function () {
		register_setting(
			'injil_help',
			INJIL_HELP_OPTION,
			array(
				'type'              => 'array',
				'sanitize_callback' => 'injil_help_sanitize_options',
				'default'           => injil_help_option_defaults(),
			)
		);
	}
);

add_action(
	'admin_menu',
	function () {
		$hook = add_theme_page(
			__( 'Theme Options', 'injil-help' ),
			__( 'Theme Options', 'injil-help' ),
			'edit_theme_options',
			'injil-help-options',
			'injil_help_render_options'
		);
		add_action(
			'admin_enqueue_scripts',
			function ( $screen_hook ) use ( $hook ) {
				if ( $screen_hook !== $hook ) {
					return;
				}
				wp_enqueue_style( 'wp-color-picker' );
				wp_enqueue_style( 'injil-help-admin', get_stylesheet_directory_uri() . '/assets/css/admin.css', array( 'wp-color-picker' ), INJIL_HELP_VERSION );
				// The page's own colours follow the Colours tab.
				wp_add_inline_style( 'injil-help-admin', injil_help_color_css() );
				wp_enqueue_script( 'injil-help-admin', get_stylesheet_directory_uri() . '/assets/js/admin.js', array( 'wp-color-picker' ), INJIL_HELP_VERSION, true );
				wp_localize_script(
					'injil-help-admin',
					'injilHelpPopulate',
					array(
						'ajaxUrl' => admin_url( 'admin-ajax.php' ),
						'nonce'   => wp_create_nonce( 'injil_help_populate' ),
						'pagesNonce' => wp_create_nonce( 'injil_help_starter_pages' ),
						/* translators: 1: pages done, 2: pages in all */
						'working' => __( 'Writing the pages: %1$d of %2$d done. Keep this screen open.', 'injil-help' ),
						'busy'    => __( 'Another update is running. Trying again in a few seconds…', 'injil-help' ),
						'failed'  => __( 'The update stopped before it finished. Nothing is lost: press the button again and it carries on.', 'injil-help' ),
					)
				);
			}
		);
	}
);

/* ---------- Theme Options screen: building blocks of the card layout (3.20.0) ---------- */

/**
 * The name attribute of one option field.
 *
 * @param string $key    Option key.
 * @param string $suffix Optional suffix, such as "[]" or "[base]".
 * @return string
 */
function injil_help_ui_name( $key, $suffix = '' ) {
	return INJIL_HELP_OPTION . '[' . $key . ']' . $suffix;
}

/**
 * One field row: label and help on the left, the control on the right; stacked below 782px.
 *
 * @param string $id      The control's id, for label[for].
 * @param string $label   Label text.
 * @param string $control The control's markup, already escaped.
 * @param string $help    Help text (plain).
 * @param string $class   Extra class for the row.
 */
function injil_help_ui_row( $id, $label, $control, $help = '', $class = '' ) {
	?>
	<div class="ih-field<?php echo $class ? ' ' . esc_attr( $class ) : ''; ?>">
		<div class="ih-field__text">
			<label class="ih-field__label" for="<?php echo esc_attr( $id ); ?>"><?php echo esc_html( $label ); ?></label>
			<?php if ( '' !== $help ) : ?>
				<p class="description" id="<?php echo esc_attr( $id ); ?>-help"><?php echo esc_html( $help ); ?></p>
			<?php endif; ?>
		</div>
		<div class="ih-field__control"><?php echo $control; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- built from escaped parts by the caller. ?></div>
	</div>
	<?php
}

/**
 * The markup of a toggle switch: a real checkbox with role="switch", styled.
 *
 * @param string $id      Control id.
 * @param string $name    Field name.
 * @param bool   $checked Whether it is on.
 * @param string $value   Submitted value.
 * @param string $extra   Extra attributes, already escaped.
 * @return string
 */
function injil_help_ui_switch( $id, $name, $checked, $value = '1', $extra = '' ) {
	return sprintf(
		'<span class="ih-switch"><input type="checkbox" role="switch" class="ih-switch__input" id="%1$s" name="%2$s" value="%3$s"%4$s%5$s><span class="ih-switch__track" aria-hidden="true"></span></span>',
		esc_attr( $id ),
		esc_attr( $name ),
		esc_attr( $value ),
		$checked ? ' checked' : '',
		$extra ? ' ' . $extra : ''
	);
}

/**
 * A toggle row for one boolean option.
 *
 * @param array  $o     Current options.
 * @param string $key   Option key.
 * @param string $label Label.
 * @param string $help  Help text.
 */
function injil_help_ui_toggle( $o, $key, $label, $help = '' ) {
	$id = 'ih-' . str_replace( '_', '-', $key );
	injil_help_ui_row( $id, $label, injil_help_ui_switch( $id, injil_help_ui_name( $key ), ! empty( $o[ $key ] ), '1', '' !== $help ? 'aria-describedby="' . esc_attr( $id ) . '-help"' : '' ), $help, 'ih-field--toggle' );
}

/**
 * Visual selector cards: a radio group where each choice is a card with an icon, a title and a line of text.
 *
 * @param array  $o       Current options.
 * @param string $key     Option key.
 * @param string $legend  Group label.
 * @param array  $choices value => array( title, description, dashicon ).
 * @param string $help    Help text.
 */
function injil_help_ui_cards( $o, $key, $legend, $choices, $help = '' ) {
	$base = 'ih-' . str_replace( '_', '-', $key );
	?>
	<fieldset class="ih-field ih-field--cards"<?php echo '' !== $help ? ' aria-describedby="' . esc_attr( $base ) . '-help"' : ''; ?>>
		<div class="ih-field__text">
			<legend class="ih-field__label"><?php echo esc_html( $legend ); ?></legend>
			<?php if ( '' !== $help ) : ?>
				<p class="description" id="<?php echo esc_attr( $base ); ?>-help"><?php echo esc_html( $help ); ?></p>
			<?php endif; ?>
		</div>
		<div class="ih-field__control">
			<div class="ih-choices">
				<?php foreach ( $choices as $value => $c ) : ?>
					<label class="ih-choice" for="<?php echo esc_attr( $base . '-' . $value ); ?>">
						<input type="radio" class="ih-choice__input" id="<?php echo esc_attr( $base . '-' . $value ); ?>" name="<?php echo esc_attr( injil_help_ui_name( $key ) ); ?>" value="<?php echo esc_attr( $value ); ?>" <?php checked( (string) $o[ $key ], (string) $value ); ?>>
						<span class="ih-choice__body">
							<span class="dashicons <?php echo esc_attr( $c[2] ?? 'dashicons-admin-appearance' ); ?>" aria-hidden="true"></span>
							<span class="ih-choice__title"><?php echo esc_html( $c[0] ); ?></span>
							<span class="ih-choice__desc"><?php echo esc_html( $c[1] ); ?></span>
						</span>
					</label>
				<?php endforeach; ?>
			</div>
		</div>
	</fieldset>
	<?php
}

/**
 * A range slider whose value is shown beside it as it moves.
 *
 * @param array  $o     Current options.
 * @param string $key   Option key.
 * @param string $label Label.
 * @param int    $min   Lowest value.
 * @param int    $max   Highest value.
 * @param string $help  Help text.
 */
function injil_help_ui_range( $o, $key, $label, $min, $max, $help = '' ) {
	$id      = 'ih-' . str_replace( '_', '-', $key );
	$control = sprintf(
		'<span class="ih-range"><input type="range" class="ih-range__input" id="%1$s" name="%2$s" min="%3$d" max="%4$d" step="1" value="%5$d"%6$s><output class="ih-range__value" for="%1$s" id="%1$s-value">%5$d</output></span>',
		esc_attr( $id ),
		esc_attr( injil_help_ui_name( $key ) ),
		(int) $min,
		(int) $max,
		(int) $o[ $key ],
		'' !== $help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : ''
	);
	injil_help_ui_row( $id, $label, $control, $help, 'ih-field--range' );
}

/**
 * A text, URL or textarea row.
 *
 * @param array  $o     Current options.
 * @param string $key   Option key.
 * @param string $label Label.
 * @param string $type  text, url or textarea.
 * @param string $help  Help text.
 * @param array  $attrs Extra attributes (placeholder, rows, maxlength).
 */
function injil_help_ui_input( $o, $key, $label, $type = 'text', $help = '', $attrs = array() ) {
	$id   = 'ih-' . str_replace( '_', '-', $key );
	$more  = '' !== $help ? ' aria-describedby="' . esc_attr( $id ) . '-help"' : '';
	$class = 'ih-input' . ( 'textarea' === $type ? ' ih-input--area' : '' ) . ( isset( $attrs['class'] ) ? ' ' . $attrs['class'] : '' );
	unset( $attrs['class'] );
	foreach ( $attrs as $attr => $value ) {
		$more .= ' ' . esc_attr( $attr ) . '="' . esc_attr( $value ) . '"';
	}
	if ( 'textarea' === $type ) {
		$control = sprintf( '<textarea class="%5$s" id="%1$s" name="%2$s"%3$s>%4$s</textarea>', esc_attr( $id ), esc_attr( injil_help_ui_name( $key ) ), $more, esc_textarea( (string) $o[ $key ] ), esc_attr( $class ) );
	} else {
		$control = sprintf( '<input type="%1$s" class="%6$s" id="%2$s" name="%3$s" value="%4$s"%5$s>', 'url' === $type ? 'url' : ( 'password' === $type ? 'password' : 'text' ), esc_attr( $id ), esc_attr( injil_help_ui_name( $key ) ), esc_attr( (string) $o[ $key ] ), $more, esc_attr( $class ) );
	}
	injil_help_ui_row( $id, $label, $control, $help );
}

/**
 * Open a card.
 *
 * @param string $title Card heading.
 * @param string $desc  Optional line under it.
 */
function injil_help_ui_card_open( $title, $desc = '' ) {
	echo '<div class="ih-card"><h2 class="ih-card__title">' . esc_html( $title ) . '</h2>';
	if ( '' !== $desc ) {
		echo '<p class="ih-card__desc">' . esc_html( $desc ) . '</p>';
	}
}

/** Close a card. */
function injil_help_ui_card_close() {
	echo '</div>';
}

/**
 * The usage note at the top of a tab.
 *
 * @param string $text Usage text.
 */
function injil_help_ui_usage( $text ) {
	echo '<div class="ih-usage"><span class="dashicons dashicons-info-outline" aria-hidden="true"></span><p><strong>' . esc_html__( 'How to use this tab.', 'injil-help' ) . '</strong> ' . esc_html( $text ) . '</p></div>';
}

/** The tabs of the screen: id => array( label, dashicon ). */
function injil_help_options_tabs() {
	return array(
		'colours'  => array( __( 'Colours', 'injil-help' ), 'dashicons-art' ),
		'branding' => array( __( 'Branding', 'injil-help' ), 'dashicons-admin-appearance' ),
		'sharing'  => array( __( 'Sharing', 'injil-help' ), 'dashicons-share' ),
		'reading'  => array( __( 'Reading', 'injil-help' ), 'dashicons-performance' ),
		'links'    => array( __( 'Contextual links', 'injil-help' ), 'dashicons-admin-links' ),
		'academic' => array( __( 'Academic', 'injil-help' ), 'dashicons-welcome-learn-more' ),
		'seo'      => array( __( 'SEO', 'injil-help' ), 'dashicons-search' ),
		'security' => array( __( 'Security', 'injil-help' ), 'dashicons-shield' ),
		'content'  => array( __( 'Content', 'injil-help' ), 'dashicons-media-document' ),
	);
}

function injil_help_render_options() {
	if ( ! current_user_can( 'edit_theme_options' ) ) {
		wp_die( esc_html__( 'You do not have permission to change the Theme Options.', 'injil-help' ), 403 );
	}
	$o    = injil_help_get_option();
	$tabs = injil_help_options_tabs();
	?>
	<div class="wrap ih-options">
		<header class="ih-header">
			<span class="ih-header__icon dashicons dashicons-book-alt" aria-hidden="true"></span>
			<div class="ih-header__text">
				<h1><?php esc_html_e( 'Theme Options', 'injil-help' ); ?> <span class="ih-badge"><?php echo esc_html( sprintf( /* translators: %s: theme version */ __( 'Version %s', 'injil-help' ), INJIL_HELP_VERSION ) ); ?></span></h1>
				<p class="ih-header__desc"><?php esc_html_e( 'Colours, layout, sharing, the reading bar, links, search output, security and the starter pages of The Injil. Choose a tab, change what you need and press Save Changes.', 'injil-help' ); ?></p>
			</div>
		</header>
		<?php
		settings_errors();
		// The result of the Content tab's buttons, at the top of the screen whichever tab is open.
		// phpcs:disable WordPress.Security.NonceVerification.Recommended
		if ( isset( $_GET['ih_done'] ) && function_exists( 'injil_help_populate_summary' ) ) {
			$done  = sanitize_key( wp_unslash( $_GET['ih_done'] ) );
			$tally = array();
			foreach ( array( 'created', 'updated', 'unchanged', 'kept', 'failed' ) as $k ) {
				$tally[ $k ] = isset( $_GET[ 'ih_' . $k ] ) ? absint( $_GET[ 'ih_' . $k ] ) : 0;
			}
			if ( 'busy' === $done ) {
				printf( '<div class="notice notice-warning is-dismissible"><p>%s</p></div>', esc_html__( 'Another update was already running, so nothing was done. Wait a minute and press the button again.', 'injil-help' ) );
			} else {
				$head = 'update' === $done ? __( 'Update finished.', 'injil-help' ) : __( 'Check finished.', 'injil-help' );
				printf( '<div class="notice %1$s is-dismissible"><p><strong>%2$s</strong> %3$s</p></div>', $tally['failed'] ? 'notice-warning' : 'notice-success', esc_html( $head ), esc_html( injil_help_populate_summary( $tally ) ) );
			}
		}
		// phpcs:enable WordPress.Security.NonceVerification.Recommended
		?>
		<div id="ih-populate-status" class="notice notice-info inline" hidden aria-live="polite"><p></p></div>
		<form method="post" action="options.php" class="ih-form">
			<?php settings_fields( 'injil_help' ); ?>
			<div class="ih-tabs-wrap">
				<div class="ih-tabs" role="tablist" aria-label="<?php esc_attr_e( 'Settings sections', 'injil-help' ); ?>">
					<?php foreach ( $tabs as $id => $tab ) : ?>
						<a href="#<?php echo esc_attr( $id ); ?>" class="ih-tab" role="tab" id="tab-<?php echo esc_attr( $id ); ?>" aria-controls="panel-<?php echo esc_attr( $id ); ?>" aria-selected="false"><span class="dashicons <?php echo esc_attr( $tab[1] ); ?>" aria-hidden="true"></span><span class="ih-tab__label"><?php echo esc_html( $tab[0] ); ?></span></a>
					<?php endforeach; ?>
				</div>
			</div>

			<section class="ih-panel" id="panel-colours" role="tabpanel" aria-labelledby="tab-colours" tabindex="0">
				<?php
				injil_help_ui_usage( __( 'Each swatch overrides one colour of the theme palette, on the site and in the editor. Pick a colour or type a hex value. The Default button under a picker empties the field, and an empty field keeps the colour of theme.json.', 'injil-help' ) );
				injil_help_ui_card_open( __( 'Palette', 'injil-help' ), __( 'Nine colours. Every border, icon, banner and button on the site reads them.', 'injil-help' ) );
				?>
				<div class="ih-colors">
					<?php foreach ( injil_help_color_fields() as $slug => $f ) : ?>
						<div class="ih-color-card">
							<label class="ih-field__label" for="ih-c-<?php echo esc_attr( $slug ); ?>"><?php echo esc_html( $f[0] ); ?></label>
							<input type="text" class="ih-color" id="ih-c-<?php echo esc_attr( $slug ); ?>" name="<?php echo esc_attr( injil_help_ui_name( 'colors', '[' . $slug . ']' ) ); ?>" value="<?php echo esc_attr( $o['colors'][ $slug ] ?? '' ); ?>" data-default-color="<?php echo esc_attr( $f[1] ); ?>">
							<code class="ih-color-card__slug"><?php echo esc_html( $slug . ' ' . $f[1] ); ?></code>
						</div>
					<?php endforeach; ?>
				</div>
				<?php injil_help_ui_card_close(); ?>
			</section>

			<section class="ih-panel" id="panel-branding" role="tabpanel" aria-labelledby="tab-branding" tabindex="0">
				<?php
				injil_help_ui_usage( __( 'Set how wide the text runs, how much ornament the pages carry and how the favicon is chosen. Click a card to choose it; the switches turn a feature on or off. Nothing changes on the site until you save.', 'injil-help' ) );
				injil_help_ui_card_open( __( 'Layout', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'content_width',
					__( 'Content width', 'injil-help' ),
					array(
						'reading' => array( __( 'Reading column', 'injil-help' ), __( '720px of text under the 1240px header, footer and grids.', 'injil-help' ), 'dashicons-align-center' ),
						'wide'    => array( __( 'Wide', 'injil-help' ), __( '1240px, the width of the header and footer (default).', 'injil-help' ), 'dashicons-align-wide' ),
						'full'    => array( __( 'Full width', 'injil-help' ), __( 'Grids, tables and the header fill the page between the side gutters.', 'injil-help' ), 'dashicons-editor-expand' ),
					),
					__( 'How wide the page may run. Wide is the default: the page runs to 1240px, the width of the header and footer, with running text held to a readable measure at the left edge. The reading column is 720px of text under the 1240px header, footer, front page and grids, and full width to the side gutters. In every case running text stops at a readable measure of about 46rem, and tables and plates marked wide fill the width.', 'injil-help' )
				);
				injil_help_ui_toggle( $o, 'toc_auto', __( 'Add a contents list to long pages', 'injil-help' ), __( 'A list of links to the sections, after the breadcrumb row, on every page with 4 or more level-two headings. Put [auto_toc] in a page to place the list yourself.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Ornament and motion', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'ornament',
					__( 'Ornament', 'injil-help' ),
					array(
						'rich'   => array( __( 'Rich', 'injil-help' ), __( 'Pattern, icons, banners and frames.', 'injil-help' ), 'dashicons-star-filled' ),
						'subtle' => array( __( 'Subtle', 'injil-help' ), __( 'The same, with a fainter pattern.', 'injil-help' ), 'dashicons-star-half' ),
						'off'    => array( __( 'Off', 'injil-help' ), __( 'Plain pages.', 'injil-help' ), 'dashicons-star-empty' ),
					),
					__( 'The star pattern, section icons, tinted banners, badges and image frames. Everything takes its colour from the Colours tab.', 'injil-help' )
				);
				injil_help_ui_toggle( $o, 'animate', __( 'Let cards and answers rise into view', 'injil-help' ), __( 'They rise as the page scrolls.', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'parallax',
					__( 'Parallax depth', 'injil-help' ),
					array(
						'strong' => array( __( 'Strong', 'injil-help' ), __( 'The full depth.', 'injil-help' ), 'dashicons-images-alt2' ),
						'gentle' => array( __( 'Gentle', 'injil-help' ), __( 'Half the movement.', 'injil-help' ), 'dashicons-images-alt' ),
						'off'    => array( __( 'Off', 'injil-help' ), __( 'Layers stay still.', 'injil-help' ), 'dashicons-format-image' ),
					),
					__( 'Layers move at different speeds as the page scrolls: the star lattice behind the page, the hero image and text, the section banners and their watermark icons, the manuscript plates, the card grids and the footer pattern. Switched off for visitors who ask for reduced motion.', 'injil-help' )
				);
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Brandmark and favicon', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'footer_mark', __( 'Show the footer brandmark', 'injil-help' ), __( 'The brandmark at the top of the footer.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'favicon_force', __( 'Always use the brandmark as favicon', 'injil-help' ), __( 'By default the brandmark is used only when no Site Icon is set (Settings > General > Site Icon). Switch this on to use it even when one is set.', 'injil-help' ) );
				injil_help_ui_input( $o, 'favicon_url', __( 'Custom favicon URL', 'injil-help' ), 'url', __( 'Optional. Replaces the brandmark favicon. SVG, PNG or ICO.', 'injil-help' ), array( 'placeholder' => 'https://' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Log-in screen', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'login_design', __( 'Dress the log-in screen in the theme', 'injil-help' ), __( 'The brandmark, the gloss of Qur\'an 5:47, the star lattice and the site colours on wp-login.php, the password and registration screens included. A plugin that styles the log-in screen takes over while it is active.', 'injil-help' ) );
				injil_help_ui_input( $o, 'login_message', __( 'Note above the form', 'injil-help' ), 'text', __( 'Optional. One line of plain text on the log-in screen, for example who may sign in.', 'injil-help' ) );
				injil_help_ui_card_close();
				?>
			</section>

			<section class="ih-panel" id="panel-sharing" role="tabpanel" aria-labelledby="tab-sharing" tabindex="0">
				<?php
				injil_help_ui_usage( __( 'The share row sits under the content of posts and pages. Switch it on, choose where it shows and which networks it lists. Where the browser allows it, a Copy link button and a More button (the device share sheet) are added. The front page never shows the row.', 'injil-help' ) );
				injil_help_ui_card_open( __( 'Share row', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'share', __( 'Show share links', 'injil-help' ), __( 'Icons take their colour from the Colours tab.', 'injil-help' ) );
				$types = (array) $o['share_types'];
				injil_help_ui_row( 'ih-share-types-post', __( 'Show share links on posts', 'injil-help' ), injil_help_ui_switch( 'ih-share-types-post', injil_help_ui_name( 'share_types', '[]' ), in_array( 'post', $types, true ), 'post' ), '', 'ih-field--toggle' );
				injil_help_ui_row( 'ih-share-types-page', __( 'Show share links on pages', 'injil-help' ), injil_help_ui_switch( 'ih-share-types-page', injil_help_ui_name( 'share_types', '[]' ), in_array( 'page', $types, true ), 'page' ), '', 'ih-field--toggle' );
				injil_help_ui_input( $o, 'share_label', __( 'Label', 'injil-help' ), 'text', __( 'The word before the icons. Empty shows "Share".', 'injil-help' ), array( 'placeholder' => __( 'Share', 'injil-help' ) ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Networks', 'injil-help' ), __( 'Shown in this order. Pinterest uses the featured image of the page, or the default social image from the SEO tab.', 'injil-help' ) );
				?>
				<div class="ih-networks">
					<?php foreach ( injil_help_share_networks() as $key => $net ) : ?>
						<?php $nid = 'ih-net-' . $key; ?>
						<div class="ih-network">
							<label class="ih-network__label" for="<?php echo esc_attr( $nid ); ?>"><span class="ih-net-icon ih-share-<?php echo esc_attr( $key ); ?>" aria-hidden="true"></span><?php echo esc_html( $net[0] ); ?></label>
							<?php echo injil_help_ui_switch( $nid, injil_help_ui_name( 'share_networks', '[]' ), in_array( $key, (array) $o['share_networks'], true ), $key, 'aria-label="' . esc_attr( sprintf( /* translators: %s: network name */ __( 'Show %s in the share row', 'injil-help' ), $net[0] ) ) . '"' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- escaped inside. ?>
						</div>
					<?php endforeach; ?>
				</div>
				<?php
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Profile links', 'injil-help' ), __( 'The site’s own profiles, shown as icons. Paste the full address of each profile you want shown; leave the rest empty.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'social_footer', __( 'Show the profile icons in the footer', 'injil-help' ), __( 'Under the footer links. Anywhere else, use the shortcode [injil_help_social] or the Profile links pattern.', 'injil-help' ) );
				?>
				<div class="ih-profiles">
					<?php foreach ( injil_help_social_networks() as $key => $name ) : ?>
						<?php $pid = 'ih-profile-' . $key; ?>
						<div class="ih-profile">
							<label class="ih-network__label" for="<?php echo esc_attr( $pid ); ?>"><span class="ih-net-icon ih-share-<?php echo esc_attr( $key ); ?>" aria-hidden="true"></span><?php echo esc_html( $name ); ?></label>
							<input type="url" class="ih-input" id="<?php echo esc_attr( $pid ); ?>" name="<?php echo esc_attr( injil_help_ui_name( 'social_profiles', '[' . $key . ']' ) ); ?>" value="<?php echo esc_attr( $o['social_profiles'][ $key ] ?? '' ); ?>" placeholder="https://">
						</div>
					<?php endforeach; ?>
				</div>
				<?php injil_help_ui_card_close(); ?>
			</section>

			<section class="ih-panel" id="panel-reading" role="tabpanel" aria-labelledby="tab-reading" tabindex="0">
				<?php
				injil_help_ui_usage( __( 'A thin bar at the edge of the window fills as the reader scrolls a post or page. Switch it on, pick the post types, the edge and the height, and choose its colours. An empty colour follows the palette. The front page never shows the bar.', 'injil-help' ) );
				injil_help_ui_card_open( __( 'Justified text', 'injil-help' ), __( 'Paragraphs and list items of the page text are set justified. Centred paragraphs, labels, glosses and the notes keep their own alignment.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'justify', __( 'Justify the text', 'injil-help' ), __( 'On by default. Switch it off to set all text ragged on the right.', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'justify_scope',
					__( 'Where', 'injil-help' ),
					array(
						'all'   => array( __( 'Every page and post', 'injil-help' ), __( 'The text of every page and Journal post.', 'injil-help' ), 'dashicons-admin-page' ),
						'posts' => array( __( 'Journal posts only', 'injil-help' ), __( 'Pages keep ragged text.', 'injil-help' ), 'dashicons-admin-post' ),
					)
				);
				injil_help_ui_toggle( $o, 'justify_hyphens', __( 'Hyphenate long words', 'injil-help' ), __( 'Avoids wide gaps in narrow columns. The browser needs the page language, which the theme sets.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'justify_desktop', __( 'Keep phones ragged', 'injil-help' ), __( 'Justify only at 768 pixels and wider.', 'injil-help' ) );
				injil_help_ui_input( $o, 'justify_exclude', __( 'Leave these alone', 'injil-help' ), 'text', __( 'Optional. CSS selectors separated by commas, for example .no-justify, .quote-box. Add the class no-justify to any paragraph to skip it.', 'injil-help' ), array( 'placeholder' => '.no-justify' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Reading progress bar', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'progress', __( 'Show the reading progress bar', 'injil-help' ), __( 'Search engines and screen readers ignore it: the bar is decoration, and the scroll bar already gives the same information.', 'injil-help' ) );
				foreach ( injil_help_progress_type_choices() as $ptype => $plabel ) {
					$tid = 'ih-progress-types-' . $ptype;
					/* translators: %s: post type name, such as Post or Page */
					injil_help_ui_row( $tid, sprintf( __( 'Show it on: %s', 'injil-help' ), $plabel ), injil_help_ui_switch( $tid, injil_help_ui_name( 'progress_types', '[]' ), in_array( $ptype, (array) $o['progress_types'], true ), $ptype ), '', 'ih-field--toggle' );
				}
				injil_help_ui_cards(
					$o,
					'progress_position',
					__( 'Position', 'injil-help' ),
					array(
						'top'    => array( __( 'Top', 'injil-help' ), __( 'Along the top edge, under the admin bar.', 'injil-help' ), 'dashicons-arrow-up-alt' ),
						'bottom' => array( __( 'Bottom', 'injil-help' ), __( 'Along the bottom edge.', 'injil-help' ), 'dashicons-arrow-down-alt' ),
					)
				);
				injil_help_ui_range( $o, 'progress_height', __( 'Height in pixels', 'injil-help' ), 1, 12, __( 'From 1 to 12. The default is 3.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Drop cap', 'injil-help' ), __( 'The first letter of the first running paragraph of a post or page is set large. The text is not changed, so screen readers and search engines read the word whole.', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'dropcap',
					__( 'Style', 'injil-help' ),
					array(
						'arch'    => array( __( 'Pointed arch', 'injil-help' ), __( 'The letter under a pointed arch: a church lancet window and a mosque mihrab in one shape.', 'injil-help' ), 'dashicons-admin-home' ),
						'plain'   => array( __( 'Plain letter', 'injil-help' ), __( 'A large letter with no outline.', 'injil-help' ), 'dashicons-editor-bold' ),
						'blackletter' => array( __( 'Blackletter', 'injil-help' ), __( 'A large capital in UnifrakturCook, in the manner of a printed Bible.', 'injil-help' ), 'dashicons-book' ),
						'none'    => array( __( 'None', 'injil-help' ), __( 'No drop cap.', 'injil-help' ), 'dashicons-dismiss' ),
					)
				);
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'End mark', 'injil-help' ), __( 'A small ornament closes the last paragraph of the text, before the Notes and Sources, so the reader sees where the article ends. Pages made of section grids get none.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'endmark', __( 'Show the end mark', 'injil-help' ), __( 'The mark is decoration; screen readers skip it.', 'injil-help' ) );
				foreach ( injil_help_progress_type_choices() as $etype => $elabel ) {
					$eid = 'ih-endmark-types-' . $etype;
					/* translators: %s: post type name, such as Post or Page */
					injil_help_ui_row( $eid, sprintf( __( 'Show it on: %s', 'injil-help' ), $elabel ), injil_help_ui_switch( $eid, injil_help_ui_name( 'endmark_types', '[]' ), in_array( $etype, (array) $o['endmark_types'], true ), $etype ), '', 'ih-field--toggle' );
				}
				$esym = array();
				foreach ( injil_help_endmark_symbols() as $ekey => $edef ) {
					$esym[ $ekey ] = array( $edef[1], 'custom' === $ekey ? __( 'Up to four characters, typed below.', 'injil-help' ) : $edef[0], 'dashicons-star-filled' );
				}
				injil_help_ui_cards( $o, 'endmark_symbol', __( 'Symbol', 'injil-help' ), $esym );
				injil_help_ui_input( $o, 'endmark_custom', __( 'Your own text', 'injil-help' ), 'text', __( 'Used when the symbol above is "Your own text". One to four characters, for example ∎ or ❖.', 'injil-help' ), array( 'maxlength' => '4', 'placeholder' => '∎' ) );
				injil_help_ui_input( $o, 'endmark_color', __( 'Colour', 'injil-help' ), 'text', __( 'A hex colour such as #8a1f1f. Empty follows the palette (the red accent).', 'injil-help' ), array( 'maxlength' => '7', 'placeholder' => '#8a1f1f' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'End mark: placement and picture', 'injil-help' ), __( 'Where the mark stands, a picture in place of the symbol, and the pages that get none. A single page can also switch it off in the End mark box beside the editor, or place it by hand with the [endmark] shortcode or the End mark block.', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'endmark_placement',
					__( 'Place', 'injil-help' ),
					array(
						'paragraph' => array( __( 'End of the last paragraph', 'injil-help' ), __( 'The mark follows the last word of the text.', 'injil-help' ), 'dashicons-editor-paragraph' ),
						'notes'     => array( __( 'Before the Notes', 'injil-help' ), __( 'On its own centred line, above the Notes or Sources.', 'injil-help' ), 'dashicons-minus' ),
						'append'    => array( __( 'End of the page text', 'injil-help' ), __( 'On its own centred line, after everything.', 'injil-help' ), 'dashicons-arrow-down-alt' ),
					)
				);
				injil_help_ui_cards(
					$o,
					'endmark_type',
					__( 'Made of', 'injil-help' ),
					array(
						'symbol' => array( __( 'A symbol or text', 'injil-help' ), __( 'The symbol chosen above.', 'injil-help' ), 'dashicons-star-filled' ),
						'image'  => array( __( 'A picture', 'injil-help' ), __( 'An image from the Media Library, set below.', 'injil-help' ), 'dashicons-format-image' ),
					)
				);
				injil_help_ui_input( $o, 'endmark_image', __( 'Picture address', 'injil-help' ), 'url', __( 'The address of an image in the Media Library. PNG, WebP and AVIF work everywhere.', 'injil-help' ), array( 'placeholder' => 'https://' ) );
				injil_help_ui_range( $o, 'endmark_image_size', __( 'Picture size in pixels', 'injil-help' ), 8, 64 );
				injil_help_ui_toggle( $o, 'endmark_svg', __( 'Allow an SVG picture', 'injil-help' ), __( 'Off by default; switch it on only for an SVG you uploaded yourself.', 'injil-help' ) );
				injil_help_ui_input( $o, 'endmark_margin', __( 'Space before the mark', 'injil-help' ), 'text', __( 'A length such as 0.45em, 0.5rem or 6px. Empty keeps the default.', 'injil-help' ), array( 'maxlength' => '10', 'placeholder' => '0.45em' ) );
				injil_help_ui_input( $o, 'endmark_min_words', __( 'Fewest words', 'injil-help' ), 'text', __( 'Pages shorter than this get no mark. 0 means every page.', 'injil-help' ), array( 'maxlength' => '4', 'placeholder' => '0' ) );
				injil_help_ui_input( $o, 'endmark_exclude_terms', __( 'No mark in these categories or tags', 'injil-help' ), 'text', __( 'Category or tag ID numbers, separated by commas.', 'injil-help' ), array( 'placeholder' => '12, 40' ) );
				injil_help_ui_input( $o, 'endmark_exclude_posts', __( 'No mark on these pages', 'injil-help' ), 'text', __( 'Page or post ID numbers, separated by commas.', 'injil-help' ), array( 'placeholder' => '7, 31' ) );
				injil_help_ui_toggle( $o, 'endmark_mobile_hide', __( 'Hide it on phones', 'injil-help' ), __( 'Under 768 pixels wide.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'endmark_amp', __( 'Leave it out of AMP pages', 'injil-help' ), __( 'Applies only when an AMP plugin is active.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'endmark_schema', __( 'Add schema.org JSON-LD for the mark', 'injil-help' ), __( 'A small WebPageElement that is part of the page. Off by default.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Scholarly apparatus', 'injil-help' ), __( 'Note numbers, the gloss and margin notes, the list of notes, links in the text and citations are set as in a critical edition.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'apparatus', __( 'Use the apparatus design', 'injil-help' ), __( 'Off returns the plainer look. The notes work the same way either way.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Typography and colour', 'injil-help' ), __( 'On posts and pages: heading levels, claim labels, quotations, tables and section breaks. The front page is not changed.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'typography', __( 'Use the new typography', 'injil-help' ), __( 'The text face and the column width stay as they are either way.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Quotations and verses', 'injil-help' ), __( 'On posts and pages: verse numbers, quotations, framed Arabic verses and Greek words. The front page is not changed.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'quotations', __( 'Use the new quotations and verses', 'injil-help' ), __( 'Numbers and anchors work the same way either way.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Footnote tooltips', 'injil-help' ), __( 'Pointing at or tabbing to a note number shows the note beside it. A click or a tap still goes to the note.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'fn_tooltips', __( 'Show the note beside its number', 'injil-help' ), __( 'Pointer and keyboard only; on a touch screen the number links to the note as before.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Margin notes', 'injil-help' ), __( 'On a screen 1100 pixels wide or more, each note stands in the right margin beside the paragraph that cites it. The list under "Notes" stays for phones, print and screen readers.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'margin_notes', __( 'Show notes in the margin', 'injil-help' ), __( 'Wide screens only. It replaces the tooltip while it is showing.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Section navigation', 'injil-help' ), __( 'On the 27 sections of The Gospel According to Islam, a list of the sections in the same chapter stands beside the text, with the current one marked.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'section_nav', __( 'Show the chapter list beside the text', 'injil-help' ), __( 'From 1000 pixels wide it is a sticky column on the left; below that it sits above the text.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Chapter art', 'injil-help' ), __( 'A band of tilework above the Introduction and the 27 sections of The Gospel According to Islam. Each section shows a different part of the picture. The theme includes a picture; to use another, upload it to the Media Library and paste its address below.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'chapter_deco', __( 'Show the band', 'injil-help' ), __( 'Above the Introduction and each of the 27 sections.', 'injil-help' ) );
				injil_help_ui_input( $o, 'chapter_deco_image', __( 'Another picture (optional)', 'injil-help' ), 'url', __( 'A wide picture, about 1600 pixels across. WebP, AVIF and JPEG work everywhere.', 'injil-help' ), array( 'placeholder' => 'https://' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Reading comfort', 'injil-help' ), __( 'A small "Aa" button on posts and pages lets a reader choose text size and line spacing. The choice stays in that reader\'s browser; nothing is sent to the site.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'reading_controls', __( 'Show the text size control', 'injil-help' ), __( 'Applies to the body text only; the header and footer keep their size.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Read more gate', 'injil-help' ), __( 'A long post shows its opening, fades the rest and offers a button that opens the full article. Every reader and every crawler receives the whole text in the HTML; only the screen changes. The full article shows without JavaScript and when printing.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'gate', __( 'Fold long posts', 'injil-help' ), __( 'On by default for posts. A footnote link, an anchor link or tabbing below the fold opens the article.', 'injil-help' ) );
				foreach ( injil_help_progress_type_choices() as $gname => $glabel ) {
					$gid = 'ih-gate-type-' . $gname;
					injil_help_ui_row( $gid, sprintf( __( 'Fold: %s', 'injil-help' ), $glabel ), injil_help_ui_switch( $gid, injil_help_ui_name( 'gate_types', '[]' ), in_array( $gname, (array) $o['gate_types'], true ), $gname ), '', 'ih-field--toggle' );
				}
				injil_help_ui_cards(
					$o,
					'gate_devices',
					__( 'Where it folds', 'injil-help' ),
					array(
						'all'    => array( __( 'Every screen', 'injil-help' ), __( 'Phones, tablets and desktops.', 'injil-help' ), 'dashicons-desktop' ),
						'mobile' => array( __( 'Phones only', 'injil-help' ), __( 'Below the width set next.', 'injil-help' ), 'dashicons-smartphone' ),
					)
				);
				injil_help_ui_input( $o, 'gate_breakpoint', __( 'Phone width in pixels', 'injil-help' ), 'text', __( 'From 320 to 1600. Used by Phones only.', 'injil-help' ), array( 'maxlength' => '4', 'placeholder' => '782' ) );
				injil_help_ui_input( $o, 'gate_height', __( 'Height shown before the fade, in pixels', 'injil-help' ), 'text', __( 'From 200 to 4000.', 'injil-help' ), array( 'maxlength' => '4', 'placeholder' => '600' ) );
				injil_help_ui_input( $o, 'gate_min_words', __( 'Fewest words', 'injil-help' ), 'text', __( 'Shorter posts are never folded. 0 means every post.', 'injil-help' ), array( 'maxlength' => '5', 'placeholder' => '350' ) );
				injil_help_ui_input( $o, 'gate_label', __( 'Button text', 'injil-help' ), 'text', '', array( 'maxlength' => '60', 'placeholder' => 'Read Full Article' ) );
				injil_help_ui_range( $o, 'gate_fade_height', __( 'Fade height in pixels', 'injil-help' ), 40, 400 );
				injil_help_ui_range( $o, 'gate_radius', __( 'Button corner radius in pixels', 'injil-help' ), 0, 40, __( 'The Theme colours use the theme’s pill shape instead.', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'gate_scheme',
					__( 'Colours', 'injil-help' ),
					array(
						'theme'  => array( __( 'Theme', 'injil-help' ), __( 'The theme button: green on parchment.', 'injil-help' ), 'dashicons-art' ),
						'auto'   => array( __( 'Automatic', 'injil-help' ), __( 'Matches the page behind the article.', 'injil-help' ), 'dashicons-admin-appearance' ),
						'light'  => array( __( 'Light', 'injil-help' ), __( 'White fade, dark button.', 'injil-help' ), 'dashicons-lightbulb' ),
						'dark'   => array( __( 'Dark', 'injil-help' ), __( 'Dark fade, light button.', 'injil-help' ), 'dashicons-visibility' ),
						'custom' => array( __( 'Custom', 'injil-help' ), __( 'The six colours below.', 'injil-help' ), 'dashicons-art' ),
					)
				);
				?>
				<div class="ih-colors">
					<?php foreach ( array( 'gate_fade' => array( __( 'Fade', 'injil-help' ), '#ffffff' ), 'gate_button_bg' => array( __( 'Button', 'injil-help' ), '#ffffff' ), 'gate_button_text' => array( __( 'Button text', 'injil-help' ), '#111111' ), 'gate_button_border' => array( __( 'Button border', 'injil-help' ), '#111111' ), 'gate_hover_bg' => array( __( 'Button on hover', 'injil-help' ), '#111111' ), 'gate_hover_text' => array( __( 'Text on hover', 'injil-help' ), '#ffffff' ) ) as $ckey => $c ) : ?>
						<div class="ih-color-card">
							<label class="ih-field__label" for="ih-<?php echo esc_attr( str_replace( '_', '-', $ckey ) ); ?>"><?php echo esc_html( $c[0] ); ?></label>
							<input type="text" class="ih-color" id="ih-<?php echo esc_attr( str_replace( '_', '-', $ckey ) ); ?>" name="<?php echo esc_attr( injil_help_ui_name( $ckey ) ); ?>" value="<?php echo esc_attr( $o[ $ckey ] ); ?>" data-default-color="<?php echo esc_attr( $c[1] ); ?>">
						</div>
					<?php endforeach; ?>
				</div>
				<?php
				injil_help_ui_input( $o, 'gate_exclude_terms', __( 'Never fold these categories or tags', 'injil-help' ), 'text', __( 'Category or tag ID numbers, separated by commas.', 'injil-help' ), array( 'placeholder' => '12, 40' ) );
				injil_help_ui_input( $o, 'gate_exclude_posts', __( 'Never fold these posts', 'injil-help' ), 'text', __( 'Post ID numbers, separated by commas.', 'injil-help' ), array( 'placeholder' => '7, 31' ) );
				injil_help_ui_toggle( $o, 'gate_skip_logged_in', __( 'Show the full article to signed-in users', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Colours', 'injil-help' ), __( 'Empty uses the primary green for the bar and no track.', 'injil-help' ) );
				?>
				<div class="ih-colors">
					<?php foreach ( array( 'progress_color' => array( __( 'Bar', 'injil-help' ), '#1f5c4a' ), 'progress_track' => array( __( 'Track behind the bar', 'injil-help' ), '' ) ) as $ckey => $c ) : ?>
						<div class="ih-color-card">
							<label class="ih-field__label" for="ih-<?php echo esc_attr( str_replace( '_', '-', $ckey ) ); ?>"><?php echo esc_html( $c[0] ); ?></label>
							<input type="text" class="ih-color" id="ih-<?php echo esc_attr( str_replace( '_', '-', $ckey ) ); ?>" name="<?php echo esc_attr( injil_help_ui_name( $ckey ) ); ?>" value="<?php echo esc_attr( $o[ $ckey ] ); ?>" data-default-color="<?php echo esc_attr( $c[1] ); ?>">
						</div>
					<?php endforeach; ?>
				</div>
				<?php injil_help_ui_card_close(); ?>
			</section>

			<section class="ih-panel" id="panel-links" role="tabpanel" aria-labelledby="tab-links" tabindex="0">
				<?php
				injil_help_ui_usage( __( 'In the running text of a page, the first mention of a phrase the shared phrase map knows becomes a link to the inner page that treats it, here or on one of the six other sites. Links are made as the page is shown, and the stored text is never changed. Set the two limits with the sliders, add your own phrases, and list the pages that should carry no links.', 'injil-help' ) );
				injil_help_ui_card_open( __( 'Where links go', 'injil-help' ), __( 'Never in a heading, a quotation, a verse, the gospel text, Arabic, a note, a table or an existing link. At most one new link in a paragraph, and each page is linked once.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'ctx_own', __( 'Link to pages on this site', 'injil-help' ), __( 'Pages on injil.help.', 'injil-help' ) );
				injil_help_ui_range( $o, 'ctx_own_max', __( 'Links to this site on one page', 'injil-help' ), 0, 15, __( 'At most this many, from 0 to 15.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'ctx_sister', __( 'Link to pages on the other sites', 'injil-help' ), __( 'Pages on bestofislam.org, apostleofdoom.org, abrahamic-religions.com, compelling-evidence.com, murtadd.org and lailatulqadar.guide.', 'injil-help' ) );
				injil_help_ui_range( $o, 'ctx_sister_max', __( 'Links to other sites on one page', 'injil-help' ), 0, 10, __( 'At most this many, from 0 to 10.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Bible references', 'injil-help' ), __( 'A cited verse such as John 3:16 or Mark 3:21, 31-35 links to the reader at thebible.exposed, at that chapter and verse. Only the reference is linked. Qur’an references, Arabic text, headings, the gospel text and existing links are left alone.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'bible_refs', __( 'Link Bible references to The Bible Exposed', 'injil-help' ), __( 'On by default. The link opens the verse in the reader; it does not copy the text onto this site.', 'injil-help' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Your own phrases', 'injil-help' ) );
				injil_help_ui_input( $o, 'ctx_extra', __( 'More phrases', 'injil-help' ), 'textarea', __( 'One per line: phrase | address. A path such as /paul/james/ is a page on this site; a full address must be on one of the other sites. These come before the shared map, so a phrase here wins.', 'injil-help' ), array( 'rows' => '6', 'placeholder' => 'Gospel of Peter | /gospels/peter/', 'class' => 'code' ) );
				injil_help_ui_input( $o, 'ctx_exclude', __( 'Pages without links', 'injil-help' ), 'textarea', __( 'One per line: a page slug (terms) or its path (paul/james).', 'injil-help' ), array( 'rows' => '3', 'placeholder' => 'terms' ) );
				injil_help_ui_card_close();
				?>
			</section>

			<section class="ih-panel" id="panel-academic" role="tabpanel" aria-labelledby="tab-academic" tabindex="0">
				<?php
				injil_help_ui_usage( __( 'The Abstract box, the citation box and the Google Scholar tags, built into the theme. Place an abstract with the [abstract] shortcode or the Abstract box block; a citation box appears under each article unless you switch it off or place one with [cite].', 'injil-help' ) );

				injil_help_ui_card_open( __( 'Abstract box', 'injil-help' ), __( 'A boxed, titled summary at the top of an article. Empty colours follow the palette.', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'abstract_style',
					__( 'Look', 'injil-help' ),
					array(
						'modern'    => array( __( 'Modern', 'injil-help' ), __( 'Gradient, accent bar, soft shadow.', 'injil-help' ), 'dashicons-align-pull-left' ),
						'academic'  => array( __( 'Academic', 'injil-help' ), __( 'Dotted frame, spaced capitals.', 'injil-help' ), 'dashicons-welcome-learn-more' ),
						'minimal'   => array( __( 'Minimal', 'injil-help' ), __( 'A single rule along the top.', 'injil-help' ), 'dashicons-minus' ),
						'card'      => array( __( 'Card', 'injil-help' ), __( 'Lifted, with a full border.', 'injil-help' ), 'dashicons-index-card' ),
						'ruled'     => array( __( 'Ruled', 'injil-help' ), __( 'Rules above and below.', 'injil-help' ), 'dashicons-editor-insertmore' ),
						'editorial' => array( __( 'Editorial', 'injil-help' ), __( 'A double rule and a serif title.', 'injil-help' ), 'dashicons-editor-quote' ),
						'summary'   => array( __( 'Summary', 'injil-help' ), __( 'Tinted panel, filled title tag.', 'injil-help' ), 'dashicons-tag' ),
						'bulletin'  => array( __( 'Bulletin', 'injil-help' ), __( 'Corner brackets.', 'injil-help' ), 'dashicons-megaphone' ),
					)
				);
				injil_help_ui_range( $o, 'abstract_radius', __( 'Corner radius in pixels', 'injil-help' ), 0, 32 );
				injil_help_ui_toggle( $o, 'abstract_hover', __( 'Lift on hover', 'injil-help' ), __( 'A small rise on pointer devices; off for people who ask for less motion.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'abstract_schema', __( 'Add schema.org JSON-LD', 'injil-help' ), __( 'The abstract text goes into the page as its abstract property.', 'injil-help' ) );
				$sid     = 'ih-abstract-schema-type';
				$sselect = '<select class="ih-input" id="' . esc_attr( $sid ) . '" name="' . esc_attr( injil_help_ui_name( 'abstract_schema_type' ) ) . '">';
				foreach ( array( 'CreativeWork', 'ScholarlyArticle', 'Article' ) as $stype ) {
					$sselect .= '<option value="' . esc_attr( $stype ) . '"' . selected( $o['abstract_schema_type'], $stype, false ) . '>' . esc_html( $stype ) . '</option>';
				}
				injil_help_ui_row( $sid, __( 'Schema type', 'injil-help' ), $sselect . '</select>' );
				foreach ( array( 'abstract_bg' => __( 'Background', 'injil-help' ), 'abstract_bg_end' => __( 'Background, second colour', 'injil-help' ), 'abstract_text' => __( 'Text', 'injil-help' ), 'abstract_title' => __( 'Title', 'injil-help' ), 'abstract_accent' => __( 'Accent', 'injil-help' ) ) as $akey => $alabel ) {
					injil_help_ui_input( $o, $akey, $alabel, 'text', '', array( 'maxlength' => '7', 'placeholder' => '#1f5c4a' ) );
				}
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Citations', 'injil-help' ), __( 'A "Cite this page" box in twenty styles, with a copy button and exports. Nothing is sent anywhere: the copy and the downloads are made in the reader’s browser.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'cite_auto', __( 'Show the box under each article', 'injil-help' ), __( 'A page with a [cite] shortcode or a Citation box block gets that one only. Pages made of section grids get none.', 'injil-help' ) );
				foreach ( injil_help_progress_type_choices() as $ctype => $clabel ) {
					$cid = 'ih-cite-types-' . $ctype;
					/* translators: %s: post type name, such as Post or Page */
					injil_help_ui_row( $cid, sprintf( __( 'Show it on: %s', 'injil-help' ), $clabel ), injil_help_ui_switch( $cid, injil_help_ui_name( 'cite_types', '[]' ), in_array( $ctype, (array) $o['cite_types'], true ), $ctype ), '', 'ih-field--toggle' );
				}
				injil_help_ui_cards(
					$o,
					'cite_position',
					__( 'Place', 'injil-help' ),
					array(
						'bottom' => array( __( 'Under the article', 'injil-help' ), __( 'Above the share row when there is one.', 'injil-help' ), 'dashicons-arrow-down-alt' ),
						'top'    => array( __( 'Above the article', 'injil-help' ), __( 'Before the first paragraph.', 'injil-help' ), 'dashicons-arrow-up-alt' ),
					)
				);
				$cstyles = function_exists( 'injil_help_cite_styles' ) ? injil_help_cite_styles() : array();
				$cdefid  = 'ih-cite-style';
				$cdef    = '<select class="ih-input" id="' . esc_attr( $cdefid ) . '" name="' . esc_attr( injil_help_ui_name( 'cite_style' ) ) . '">';
				foreach ( $cstyles as $ckey => $cdefn ) {
					$cdef .= '<option value="' . esc_attr( $ckey ) . '"' . selected( $o['cite_style'], $ckey, false ) . '>' . esc_html( $cdefn[0] ) . '</option>';
				}
				injil_help_ui_row( $cdefid, __( 'Style shown first', 'injil-help' ), $cdef . '</select>', __( 'It must be one of the styles ticked below.', 'injil-help' ) );
				foreach ( $cstyles as $ckey => $cdefn ) {
					$fid = 'ih-cite-formats-' . $ckey;
					injil_help_ui_row( $fid, $cdefn[0], injil_help_ui_switch( $fid, injil_help_ui_name( 'cite_formats', '[]' ), in_array( $ckey, (array) $o['cite_formats'], true ), $ckey ), '', 'ih-field--toggle' );
				}
				injil_help_ui_toggle( $o, 'cite_export', __( 'Offer downloads', 'injil-help' ), __( 'BibTeX, RIS, EndNote, CSL-JSON, CFF and Dublin Core.', 'injil-help' ) );
				injil_help_ui_input( $o, 'cite_author', __( 'Author name in citations', 'injil-help' ), 'text', __( 'Empty uses the page’s author. Several names are separated by semicolons.', 'injil-help' ), array( 'placeholder' => 'Mohd Elfie Nieshaem Juferi' ) );
				injil_help_ui_input( $o, 'cite_et_al', __( 'Names before "et al."', 'injil-help' ), 'text', __( 'More authors than this are cut to the first name and "et al."', 'injil-help' ), array( 'maxlength' => '2', 'placeholder' => '3' ) );
				injil_help_ui_input( $o, 'cite_exclude', __( 'No citation box on these pages', 'injil-help' ), 'text', __( 'Page or post ID numbers, separated by commas.', 'injil-help' ), array( 'placeholder' => '7, 31' ) );
				injil_help_ui_toggle( $o, 'cite_scholar', __( 'Add Google Scholar tags', 'injil-help' ), __( 'citation_title, citation_author and the rest, in the page head. No SEO plugin prints these tags, so they stay on beside Yoast, Rank Math or All in One SEO.', 'injil-help' ) );
				injil_help_ui_input( $o, 'cite_orcid', __( 'ORCID iD', 'injil-help' ), 'text', __( 'Optional, for example 0000-0002-1825-0097. Added to the Google Scholar tags.', 'injil-help' ), array( 'maxlength' => '40' ) );
				injil_help_ui_card_close();
				?>
			</section>

			<section class="ih-panel" id="panel-seo" role="tabpanel" aria-labelledby="tab-seo" tabindex="0">
				<?php
				$room = sprintf( /* translators: %d: number of characters */ __( 'The title tag adds " | " and the site name. %d characters fit; a longer title is cut.', 'injil-help' ), injil_help_title_room() );
				injil_help_ui_usage( __( 'Choose who prints the titles, meta descriptions and JSON-LD graph, then fill in only the fields you want to change. An empty field keeps the default shown in grey. With Rank Math active, Automatic lets the theme work inside it.', 'injil-help' ) );
				injil_help_ui_card_open( __( 'Search output', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'schema',
					__( 'Theme SEO output', 'injil-help' ),
					array(
						'auto' => array( __( 'Automatic', 'injil-help' ), __( 'With Rank Math the theme works inside it; off with Yoast or SEOPress.', 'injil-help' ), 'dashicons-update' ),
						'on'   => array( __( 'Always on', 'injil-help' ), __( 'The theme prints its head output whatever plugin is active.', 'injil-help' ), 'dashicons-yes-alt' ),
						'off'  => array( __( 'Always off', 'injil-help' ), __( 'The theme prints nothing.', 'injil-help' ), 'dashicons-dismiss' ),
					),
					__( 'Titles, meta description (trimmed to 160 characters), the breadcrumb row, Open Graph, and the JSON-LD graph with every schema.org type the content supports: Organization, Person, WebSite with search, site navigation, the page node (WebPage, CollectionPage, ProfilePage and AboutPage, ContactPage or SearchResultsPage), BreadcrumbList, Article with citations, Book and Chapter, the commentaries and their translations, DefinedTermSet, Table, Dataset, Event, Quotation, FAQPage and ImageObject licence metadata.', 'injil-help' )
				);
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Titles and descriptions', 'injil-help' ) );
				injil_help_ui_input( $o, 'home_title', __( 'Home title', 'injil-help' ), 'text', $room, array( 'placeholder' => injil_help_seo_defaults()['home_title'] ) );
				injil_help_ui_input( $o, 'home_description', __( 'Home description', 'injil-help' ), 'textarea', __( 'Keep under 160 characters for search results.', 'injil-help' ), array( 'rows' => '3', 'maxlength' => '320', 'placeholder' => injil_help_seo_defaults()['home_description'] ) );
				injil_help_ui_input( $o, 'pillar_title', __( 'Pillar page title', 'injil-help' ), 'text', $room, array( 'placeholder' => injil_help_seo_defaults()['pillar_title'] ) );
				injil_help_ui_input( $o, 'og_image', __( 'Default social image URL', 'injil-help' ), 'url', __( 'Used when a page has no featured image. Empty uses the Birmingham Qur’an manuscript bundled with the theme (1280 × 833).', 'injil-help' ), array( 'placeholder' => 'https://' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Language versions (hreflang)', 'injil-help' ), __( 'A post or page that exists in another language lists its versions in the box "Language versions" in the editor. The theme prints the links in the head. A page with no versions prints nothing.', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'hreflang', __( 'Print hreflang links', 'injil-help' ), __( 'Also adds the Language versions box to the editor.', 'injil-help' ) );
				injil_help_ui_input( $o, 'hreflang_lang', __( 'Language of this site', 'injil-help' ), 'text', __( 'A code such as en, ms or ar-SA. It is the page\'s own language in the self-reference. Empty uses the WordPress language.', 'injil-help' ), array( 'maxlength' => '12', 'placeholder' => 'en' ) );
				injil_help_ui_cards(
					$o,
					'hreflang_xdefault',
					__( 'x-default', 'injil-help' ),
					array(
						'self' => array( __( 'This page', 'injil-help' ), __( 'The page that lists versions is also the default for other languages.', 'injil-help' ), 'dashicons-admin-site-alt3' ),
						'none' => array( __( 'None', 'injil-help' ), __( 'Print no x-default line.', 'injil-help' ), 'dashicons-dismiss' ),
					)
				);
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Structured data', 'injil-help' ), __( 'The Organization and Person nodes in the JSON-LD graph on every page. Empty name and URL fall back to the author of each page.', 'injil-help' ) );
				injil_help_ui_input( $o, 'author_name', __( 'Author name', 'injil-help' ) );
				injil_help_ui_input( $o, 'author_url', __( 'Author URL', 'injil-help' ), 'url', __( 'Empty uses the About page.', 'injil-help' ), array( 'placeholder' => 'https://' ) );
				injil_help_ui_input( $o, 'same_as', __( 'Profile links (sameAs)', 'injil-help' ), 'textarea', __( 'One address per line.', 'injil-help' ), array( 'rows' => '3', 'class' => 'code' ) );
				injil_help_ui_input( $o, 'org_logo', __( 'Organization logo URL', 'injil-help' ), 'url', __( 'Empty uses the Site Icon, or the brandmark when none is set. Google asks for at least 112 × 112 pixels.', 'injil-help' ), array( 'placeholder' => 'https://' ) );
				injil_help_ui_card_close();
				?>
			</section>

			<section class="ih-panel" id="panel-security" role="tabpanel" aria-labelledby="tab-security" tabindex="0">
				<?php
				injil_help_ui_usage( __( 'The switches close the doors spam tools use to publish from outside the site; all are on by default and writing in the editor is not affected. Below the Save button are the spam scan, the clean-up buttons and the reports. Only an administrator sees this tab in full.', 'injil-help' ) );
				if ( current_user_can( 'manage_options' ) ) {
					injil_help_sec_render_settings( $o );
					injil_help_ui_card_open( __( 'Hidden log-in address', 'injil-help' ), __( 'The log-in form answers at an address of your choice, and /wp-login.php and /wp-admin/ answer with the 404 page for anyone who is not logged in. Nothing is redirected. Leave it empty to keep the usual addresses.', 'injil-help' ) );
					if ( defined( 'WPS_HIDE_LOGIN_BASENAME' ) ) {
						echo '<p class="description">' . esc_html__( 'The WPS Hide Login plugin is active and keeps its own address. Deactivate it to use this one.', 'injil-help' ) . '</p>';
					} elseif ( is_multisite() ) {
						echo '<p class="description">' . esc_html__( 'Not available on a multisite network.', 'injil-help' ) . '</p>';
					} else {
						injil_help_ui_input( $o, 'login_slug', __( 'Log-in address', 'injil-help' ), 'text', __( 'One word or a few joined by hyphens, for example enter. Write the address down: with it set, only it opens the log-in form. If it is lost, add define( \'INJIL_HELP_HIDE_LOGIN_OFF\', true ); to wp-config.php to bring the usual address back.', 'injil-help' ), array( 'placeholder' => 'enter' ) );
						if ( '' !== (string) $o['login_slug'] && function_exists( 'injil_help_hl_url' ) ) {
							echo '<p class="description">' . esc_html__( 'Log in at:', 'injil-help' ) . ' <code>' . esc_html( injil_help_hl_url() ) . '</code></p>';
						}
					}
					injil_help_ui_card_close();
				} else {
					echo '<div class="ih-card"><p class="description">' . esc_html__( 'Only an administrator can change the Security settings.', 'injil-help' ) . '</p></div>';
				}
				?>
			</section>

			<section class="ih-panel" id="panel-content" role="tabpanel" aria-labelledby="tab-content" tabindex="0">
				<?php
				injil_help_ui_usage( __( 'Choose how the gospel text is set and whether plates may load from Wikimedia Commons, Pexels and Pixabay. The list shows every starter page: green has been created, gold is missing. The first button creates the missing pages; the second rewrites every page from the theme, your edits included.', 'injil-help' ) );
				injil_help_ui_card_open( __( 'Gospel text', 'injil-help' ) );
				injil_help_ui_cards(
					$o,
					'gospel_layout',
					__( 'Gospel text layout', 'injil-help' ),
					array(
						'columns' => array( __( 'Bible', 'injil-help' ), __( 'Two columns, verse numbers, references at the foot.', 'injil-help' ), 'dashicons-book' ),
						'single'  => array( __( 'Single column', 'injil-help' ), __( 'One column with verse numbers.', 'injil-help' ), 'dashicons-editor-ol' ),
						'plain'   => array( __( 'Plain', 'injil-help' ), __( 'Paragraphs, no verse numbers.', 'injil-help' ), 'dashicons-editor-paragraph' ),
					),
					__( 'How the 27 sections of The Gospel According to Islam are set. The verse numbers and the Qur’anic references are in the page markup whichever layout is chosen; the layout only shows or hides them. Below 900px the text is always one column.', 'injil-help' )
				);
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Images and privacy', 'injil-help' ) );
				injil_help_ui_toggle( $o, 'remote_images', __( 'Load plates from Wikimedia Commons, Pexels and Pixabay', 'injil-help' ), __( 'Off by default. The theme copies each plate into the Media Library a few at a time on admin screen loads, and visitors are served that copy. A plate with no copy yet is left out of the page. Switch this on to show those plates from their source in the meantime; the browsers of your readers then contact commons.wikimedia.org, upload.wikimedia.org and images.pexels.com.', 'injil-help' ) );
				injil_help_ui_input( $o, 'pexels_key', __( 'Pexels API key', 'injil-help' ), 'password', __( 'Optional. Lets the theme search Pexels and build image entries (functions injil_help_pexels_search() and injil_help_pexels_entry()). Stored in the database; the constant INJIL_HELP_PEXELS_KEY in wp-config.php overrides it. Get a key at pexels.com/api.', 'injil-help' ), array( 'autocomplete' => 'off' ) );
				injil_help_ui_card_close();

				injil_help_ui_card_open( __( 'Starter pages', 'injil-help' ), __( 'The theme creates these pages when it is activated. When the theme is updated, the pages whose text changed are rewritten automatically, a few at a time as you move between admin screens, and pages you have edited are kept. Both buttons work in small batches, show their progress here and report what they did at the top of the screen.', 'injil-help' ) );
				// The list looks up every starter page; build it only on ?tab=content, or
				// fetch it over admin-ajax when the tab is first shown.
				// phpcs:ignore WordPress.Security.NonceVerification.Recommended -- tab selection only.
				$ih_tab = isset( $_GET['tab'] ) && is_string( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : '';
				if ( 'content' === $ih_tab ) {
					echo '<div id="ih-starter-pages">';
					injil_help_render_starter_pages();
					echo '</div>';
				} else {
					printf(
						'<div id="ih-starter-pages" data-ih-lazy="injil_help_starter_pages"><p><a class="button" href="%1$s">%2$s</a></p></div>',
						esc_url( add_query_arg( array( 'page' => 'injil-help-options', 'tab' => 'content' ), admin_url( 'themes.php' ) ) . '#content' ),
						esc_html__( 'Open the Content tab', 'injil-help' )
					);
				}
				?>
				<?php injil_help_ui_card_close(); ?>
			</section>

			<div class="ih-savebar"><?php submit_button( null, 'primary', 'submit', false ); ?></div>
		</form>
		<?php
		// The Security tools post their own forms, so they sit outside the options form; security.js shows them with the tab.
		injil_help_sec_render_tools();
		// The error pages post their own form, so they sit outside the options form too.
		echo '<section class="ih-panel ih-error-pages" aria-label="' . esc_attr__( 'Error pages', 'injil-help' ) . '">';
		injil_help_render_error_pages_section();
		echo '</section>';
		?>
		<footer class="ih-footer">
			<a href="<?php echo esc_url( admin_url( 'themes.php?theme=' . get_stylesheet() ) ); ?>"><span class="dashicons dashicons-media-text" aria-hidden="true"></span><?php esc_html_e( 'Theme details and readme', 'injil-help' ); ?></a>
			<a href="<?php echo esc_url( admin_url( 'site-health.php' ) ); ?>"><span class="dashicons dashicons-heart" aria-hidden="true"></span><?php esc_html_e( 'Site Health', 'injil-help' ); ?></a>
			<span class="ih-footer__version"><?php echo esc_html( 'The Injil ' . INJIL_HELP_VERSION ); ?></span>
		</footer>
	</div>
	<?php
}

/** Colour overrides as CSS custom properties, front end and editor. */
function injil_help_color_css() {
	$colors = injil_help_get_option( 'colors' );
	$rules  = '';
	foreach ( (array) $colors as $slug => $hex ) {
		if ( isset( injil_help_color_fields()[ $slug ] ) && sanitize_hex_color( $hex ) ) {
			$rules .= sprintf( '--wp--preset--color--%s:%s;', $slug, $hex );
		}
	}
	return $rules ? ':root:root{' . $rules . '}' : '';
}

add_action(
	'enqueue_block_assets',
	function () {
		$css = injil_help_color_css();
		if ( $css ) {
			wp_register_style( 'injil-help-options', false, array(), INJIL_HELP_VERSION );
			wp_enqueue_style( 'injil-help-options' );
			wp_add_inline_style( 'injil-help-options', $css );
		}
	}
);

add_filter(
	'body_class',
	function ( $classes ) {
		if ( ! injil_help_get_option( 'footer_mark' ) ) {
			$classes[] = 'ih-no-footer-mark';
		}
		$classes[] = 'ih-gospel-' . injil_help_get_option( 'gospel_layout' );
		$classes[] = 'ih-width-' . injil_help_get_option( 'content_width' );
		$orn = injil_help_get_option( 'ornament' );
		if ( 'off' !== $orn ) {
			$classes[] = 'ih-orn';
			$classes[] = 'ih-orn-' . ( 'subtle' === $orn ? 'subtle' : 'rich' );
			$px = injil_help_get_option( 'parallax' );
			if ( 'off' !== $px ) {
				$classes[] = 'ih-px-' . ( 'gentle' === $px ? 'gentle' : 'strong' );
			}
		}
		return $classes;
	}
);

/* Feed options into the SEO filters. */
add_filter(
	'injil_help_seo_defaults',
	function ( $d ) {
		foreach ( array( 'home_title', 'home_description', 'pillar_title' ) as $k ) {
			$v = injil_help_get_option( $k );
			if ( $v ) {
				$d[ $k ] = $v;
			}
		}
		return $d;
	}
);

add_filter(
	'injil_help_default_og_image',
	function ( $img ) {
		return injil_help_get_option( 'og_image' ) ?: $img;
	}
);

add_filter(
	'injil_help_output_schema',
	function ( $enabled ) {
		$mode = injil_help_get_option( 'schema' );
		return 'on' === $mode ? true : ( 'off' === $mode ? false : $enabled );
	}
);

/* "Always use the brandmark": suppress WordPress's own Site Icon tags. */
add_filter(
	'site_icon_meta_tags',
	function ( $tags ) {
		return injil_help_get_option( 'favicon_force' ) || injil_help_get_option( 'favicon_url' ) ? array() : $tags;
	}
);

/**
 * The starter page list and its two buttons, on the Content tab. It looks up
 * every starter page, so it runs only on ?tab=content or over admin-ajax.
 */
function injil_help_render_starter_pages() {
	$missing = 0;
	if ( function_exists( 'injil_help_render_compare' ) ) {
		injil_help_render_compare();
	}
	?>
	<ul class="ih-pages">
		<?php foreach ( injil_help_starter_pages() as $def ) : ?>
			<?php
			$page     = injil_help_find_page( $def['path'] );
			$missing += $page ? 0 : 1;
			?>
			<li class="<?php echo $page ? 'is-ok' : 'is-missing'; ?>">
				<span class="ih-dot" aria-hidden="true"></span>
				<?php if ( $page ) : ?>
					<a href="<?php echo esc_url( get_permalink( $page ) ); ?>"><?php echo esc_html( $def['title'] ); ?></a>
				<?php else : ?>
					<?php echo esc_html( $def['title'] ); ?> <span class="screen-reader-text"><?php esc_html_e( '(missing)', 'injil-help' ); ?></span>
				<?php endif; ?>
				<code>/<?php echo esc_html( $def['path'] ); ?>/</code>
			</li>
		<?php endforeach; ?>
	</ul>
	<?php
	if ( function_exists( 'injil_help_render_dry_run' ) ) {
		injil_help_render_dry_run();
	}
	?>
	<p class="ih-actions">
		<a class="button button-primary" data-ih-populate="create" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=injil_help_populate' ), 'injil_help_populate' ) ); ?>"><?php echo esc_html( $missing ? sprintf( /* translators: %d: missing pages */ __( 'Create %d missing pages', 'injil-help' ), $missing ) : __( 'Check again', 'injil-help' ) ); ?></a>
		<a class="button" data-ih-populate="update" data-confirm="<?php echo esc_attr__( 'Rewrite every listed page from the theme? Edits you made to those pages will be lost.', 'injil-help' ); ?>" href="<?php echo esc_url( wp_nonce_url( admin_url( 'admin-post.php?action=injil_help_populate&overwrite=1' ), 'injil_help_populate' ) ); ?>"><?php esc_html_e( 'Update all pages from the theme', 'injil-help' ); ?></a>
	</p>
	<?php
}

add_action(
	'wp_ajax_injil_help_starter_pages',
	function () {
		if ( ! current_user_can( 'edit_theme_options' ) ) {
			wp_send_json_error( array( 'message' => __( 'You do not have permission to do this.', 'injil-help' ) ), 403 );
		}
		check_ajax_referer( 'injil_help_starter_pages', 'nonce' );
		ob_start();
		injil_help_render_starter_pages();
		wp_send_json_success( array( 'html' => ob_get_clean() ) );
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
