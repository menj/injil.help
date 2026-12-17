<?php
/**
 * End mark (3.52.0): the behaviour of the Endmark plugin, built in.
 *
 * A small ornament closes the last paragraph of the text of a post or page, before the Notes or
 * Sources, so the reader sees where the article ends. Theme Options > Reading sets it on or off,
 * the types, the symbol and its colour; an empty colour follows the palette. The mark is
 * decoration: it carries aria-hidden and is not part of the page text. Hub pages built from
 * section grids, and any paragraph inside a quotation, list, table, figure or fold, get none.
 * While the Endmark plugin is active the theme adds none.
 *
 * 3.54.0 brings in the rest of the Endmark plugin: a picture in place of a symbol, three places for
 * the mark (end of the last paragraph, before the Notes, end of the text), a smallest word count,
 * category, tag and post exclusions, no mark on a phone or on AMP, a margin, a Disable switch on
 * each post, the [endmark] shortcode, the Endmark block and optional JSON-LD.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** The symbols offered: key => array( glyph, label ). */
function injil_help_endmark_symbols(): array {
	return array(
		'star'    => array( '✦', __( 'Four-point star', 'injil-help' ) ),
		'diamond' => array( '◆', __( 'Diamond', 'injil-help' ) ),
		'square'  => array( '■', __( 'Square', 'injil-help' ) ),
		'fleuron' => array( '❦', __( 'Fleuron', 'injil-help' ) ),
		'custom'  => array( '', __( 'Your own text', 'injil-help' ) ),
	);
}

/** The glyph to print: the chosen symbol, or the custom text (one to four characters). */
function injil_help_endmark_glyph(): string {
	$symbols = injil_help_endmark_symbols();
	$key     = (string) injil_help_get_option( 'endmark_symbol' );
	if ( 'custom' === $key ) {
		$text = trim( (string) injil_help_get_option( 'endmark_custom' ) );
		return '' !== $text ? $text : $symbols['star'][0];
	}
	return $symbols[ $key ][0] ?? $symbols['star'][0];
}

/** The post meta key behind the Disable switch on a post. */
const INJIL_HELP_ENDMARK_OFF = '_ih_endmark_off';

/** Comma-separated whole numbers, as a list of positive integers. */
function injil_help_endmark_ids( $text ): array {
	return array_values( array_unique( array_filter( array_map( 'absint', preg_split( '/[\s,]+/', (string) $text ) ?: array() ) ) ) );
}

/** Whether this view gets an end mark. */
function injil_help_endmark_wanted(): bool {
	if ( class_exists( 'Endmark_Plugin' ) || defined( 'ENDMARK_VERSION' ) || ! injil_help_get_option( 'endmark' ) ) {
		return false;
	}
	if ( ! is_singular() || is_front_page() ) {
		return false;
	}
	if ( ! in_array( get_post_type(), (array) injil_help_get_option( 'endmark_types' ), true ) ) {
		return false;
	}
	if ( injil_help_get_option( 'endmark_amp' ) && function_exists( 'amp_is_request' ) && amp_is_request() ) {
		return false;
	}
	$id = (int) get_the_ID();
	if ( $id && get_post_meta( $id, INJIL_HELP_ENDMARK_OFF, true ) ) {
		return false;
	}
	if ( $id && in_array( $id, injil_help_endmark_ids( injil_help_get_option( 'endmark_exclude_posts' ) ), true ) ) {
		return false;
	}
	$terms = injil_help_endmark_ids( injil_help_get_option( 'endmark_exclude_terms' ) );
	if ( $id && $terms ) {
		$have = wp_get_object_terms( $id, array( 'category', 'post_tag' ), array( 'fields' => 'ids' ) );
		if ( is_array( $have ) && array_intersect( array_map( 'intval', $have ), $terms ) ) {
			return false;
		}
	}
	return (bool) apply_filters( 'injil_help_endmark_enabled', true, $id );
}

/** The mark as HTML: the chosen symbol or text, or the picture when one is chosen and allowed. */
function injil_help_endmark_html( string $glyph = '' ): string {
	if ( 'image' === injil_help_get_option( 'endmark_type' ) ) {
		$url = esc_url_raw( (string) injil_help_get_option( 'endmark_image' ) );
		$svg = 'svg' === strtolower( pathinfo( (string) wp_parse_url( $url, PHP_URL_PATH ), PATHINFO_EXTENSION ) );
		if ( '' !== $url && ( ! $svg || injil_help_get_option( 'endmark_svg' ) ) ) {
			$size = max( 8, min( 64, (int) injil_help_get_option( 'endmark_image_size' ) ) );
			return '<span class="ih-endmark ih-endmark--image" aria-hidden="true"><img src="' . esc_url( $url ) . '" alt="" width="' . $size . '" height="' . $size . '" loading="lazy" decoding="async"></span>';
		}
	}
	return '<span class="ih-endmark" aria-hidden="true">' . esc_html( '' !== $glyph ? $glyph : injil_help_endmark_glyph() ) . '</span>';
}

/**
 * The content with the end mark inside its last running paragraph, or unchanged when there is no
 * safe place for it.
 */
function injil_help_endmark_insert( string $content, string $glyph, string $placement = 'paragraph', string $mark = '' ): string {
	// Hub pages (grids of cards and section bands) have no running text to close.
	if ( str_contains( $content, 'ih-section' ) || str_contains( $content, 'ih-entries' ) ) {
		return $content;
	}
	// The text ends where the Notes, the Sources or the Read next row begin.
	$limit = strlen( $content );
	foreach ( array( 'id="notes"', 'class="wp-block-list ih-footnotes', 'ih-sources', 'ih-readnext', 'class="ih-share' ) as $marker ) {
		$at = strpos( $content, $marker );
		if ( false !== $at ) {
			// Back up to the start of the tag that holds the marker.
			$tag   = strrpos( substr( $content, 0, $at ), '<' );
			$limit = min( $limit, false === $tag ? $at : $tag );
		}
	}
	if ( '' === $mark ) {
		$mark = '<span class="ih-endmark" aria-hidden="true">' . esc_html( $glyph ) . '</span>';
	}
	// Before the Notes, or at the very end, the mark stands alone on its own line.
	if ( 'notes' === $placement || 'append' === $placement ) {
		$line = '<p class="ih-endmark-line">' . $mark . '</p>';
		$at   = 'append' === $placement ? strlen( $content ) : $limit;
		return substr( $content, 0, $at ) . $line . substr( $content, $at );
	}
	$head = substr( $content, 0, $limit );
	$end  = strripos( $head, '</p>' );
	if ( false === $end ) {
		return $content;
	}
	// The paragraph must not sit inside a quotation, list, table, figure, fold or aside.
	$before = substr( $head, 0, $end );
	foreach ( array( 'blockquote', 'ul', 'ol', 'table', 'figure', 'details', 'aside', 'pre' ) as $tag ) {
		$open  = preg_match_all( '/<' . $tag . '[\s>]/i', $before );
		$close = preg_match_all( '/<\/' . $tag . '>/i', $before );
		if ( $open > $close ) {
			return $content;
		}
	}
	// And the paragraph itself must be plain running text, not a label, gloss or verse line.
	$start = strripos( $before, '<p' );
	if ( false !== $start && preg_match( '/^<p[^>]*class="[^"]*(ih-gloss|ih-cite|ih-k|ih-eyebrow|ih-full|ih-ar|ih-quran|has-text-align-center|is-style-label)/', substr( $before, $start, 200 ) ) ) {
		return $content;
	}
	return substr( $content, 0, $end ) . $mark . substr( $content, $end );
}

add_filter(
	'the_content',
	static function ( string $content ): string {
		if ( ! injil_help_endmark_wanted() || ! in_the_loop() || ! is_main_query() ) {
			return $content;
		}
		// A mark placed by hand (the shortcode or the block) is the only one.
		if ( has_shortcode( $content, 'endmark' ) || has_block( 'injil-help/endmark' ) || str_contains( $content, 'ih-endmark' ) ) {
			return $content;
		}
		$min = (int) injil_help_get_option( 'endmark_min_words' );
		if ( $min > 0 && str_word_count( wp_strip_all_tags( $content ) ) < $min ) {
			return $content;
		}
		$out = injil_help_endmark_insert( $content, injil_help_endmark_glyph(), (string) injil_help_get_option( 'endmark_placement' ), injil_help_endmark_html() );
		if ( $out !== $content ) {
			$GLOBALS['injil_help_endmark_shown'] = true;
		}
		return $out;
	},
	25
);

/** [endmark]: the mark where the shortcode stands. */
add_shortcode(
	'endmark',
	static function (): string {
		if ( class_exists( 'Endmark_Plugin' ) || defined( 'ENDMARK_VERSION' ) ) {
			return '';
		}
		$GLOBALS['injil_help_endmark_shown'] = true;
		injil_help_endmark_enqueue();
		return injil_help_endmark_html();
	}
);

/** The Endmark block: a dynamic block with no settings; it prints the same mark. */
add_action(
	'init',
	static function (): void {
		register_block_type(
			'injil-help/endmark',
			array(
				'api_version'     => 3,
				'title'           => __( 'End mark', 'injil-help' ),
				'category'        => 'text',
				'icon'            => 'star-filled',
				'description'     => __( 'The ornament that closes the article, placed by hand.', 'injil-help' ),
				'editor_script'   => 'injil-help-blocks',
				'render_callback' => static function (): string {
					if ( class_exists( 'Endmark_Plugin' ) || defined( 'ENDMARK_VERSION' ) ) {
						return '';
					}
					$GLOBALS['injil_help_endmark_shown'] = true;
					injil_help_endmark_enqueue();
					return '<p class="ih-endmark-line">' . injil_help_endmark_html() . '</p>';
				},
			)
		);
		register_post_meta(
			'',
			INJIL_HELP_ENDMARK_OFF,
			array(
				'type'              => 'boolean',
				'single'            => true,
				'default'           => false,
				'show_in_rest'      => true,
				'sanitize_callback' => 'rest_sanitize_boolean',
				'auth_callback'     => static function (): bool {
					return current_user_can( 'edit_posts' );
				},
			)
		);
	}
);

/** The Disable switch on each post, in the side column of the editor. */
add_action(
	'add_meta_boxes',
	static function ( string $type ): void {
		if ( ! in_array( $type, (array) injil_help_get_option( 'endmark_types' ), true ) ) {
			return;
		}
		add_meta_box(
			'ih-endmark-box',
			__( 'End mark', 'injil-help' ),
			static function ( WP_Post $post ): void {
				wp_nonce_field( 'ih_endmark_off', 'ih_endmark_nonce' );
				echo '<label><input type="checkbox" name="ih_endmark_off" value="1"' . checked( (bool) get_post_meta( $post->ID, INJIL_HELP_ENDMARK_OFF, true ), true, false ) . '> ' . esc_html__( 'No end mark on this page', 'injil-help' ) . '</label>';
				echo '<p class="description">' . esc_html__( 'Overrides Theme Options > Reading.', 'injil-help' ) . '</p>';
			},
			null,
			'side',
			'low'
		);
	}
);
add_action(
	'save_post',
	static function ( int $post_id ): void {
		if ( ! isset( $_POST['ih_endmark_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['ih_endmark_nonce'] ) ), 'ih_endmark_off' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		if ( ! empty( $_POST['ih_endmark_off'] ) ) {
			update_post_meta( $post_id, INJIL_HELP_ENDMARK_OFF, true );
		} else {
			delete_post_meta( $post_id, INJIL_HELP_ENDMARK_OFF );
		}
	}
);

/** The stylesheet, with the colour, the margin and the phone rule from Theme Options. */
function injil_help_endmark_enqueue(): void {
	if ( wp_style_is( 'injil-help-endmark', 'enqueued' ) ) {
		return;
	}
	wp_enqueue_style( 'injil-help-endmark', get_stylesheet_directory_uri() . '/assets/css/endmark.css', array( 'injil-help' ), INJIL_HELP_VERSION );
	$css = '';
	$hex = sanitize_hex_color( (string) injil_help_get_option( 'endmark_color' ) );
	if ( $hex ) {
		$css .= '.ih-endmark{--ih-endmark-color:' . $hex . '}';
	}
	$margin = (string) injil_help_get_option( 'endmark_margin' );
	if ( preg_match( '/^-?\d+(\.\d+)?(em|rem|px)$/', $margin ) ) {
		$css .= '.ih-endmark{margin-inline-start:' . $margin . '}';
	}
	if ( injil_help_get_option( 'endmark_mobile_hide' ) ) {
		$css .= '@media(max-width:767px){.ih-endmark,.ih-endmark-line{display:none!important}}';
	}
	if ( '' !== $css ) {
		wp_add_inline_style( 'injil-help-endmark', $css );
	}
}

add_action(
	'wp_enqueue_scripts',
	static function (): void {
		if ( injil_help_endmark_wanted() ) {
			injil_help_endmark_enqueue();
		}
	}
);

/** Optional JSON-LD for the mark: a WebPageElement or CreativeWork that is part of the page. */
add_action(
	'wp_footer',
	static function (): void {
		if ( empty( $GLOBALS['injil_help_endmark_shown'] ) || ! injil_help_get_option( 'endmark_schema' ) || ! is_singular() ) {
			return;
		}
		$type = injil_help_pick( array( 't' => injil_help_get_option( 'endmark_schema_type' ) ), 't', array( 'WebPageElement', 'CreativeWork' ), 'WebPageElement' );
		$url  = get_permalink();
		if ( ! $url ) {
			return;
		}
		$schema = array(
			'@context'    => 'https://schema.org',
			'@type'       => $type,
			'@id'         => $url . '#endmark',
			'name'        => __( 'End mark', 'injil-help' ),
			'description' => __( 'End-of-content marker', 'injil-help' ),
			'isPartOf'    => array( '@id' => $url ),
		);
		$schema = apply_filters( 'injil_help_endmark_schema_payload', $schema, $url );
		if ( is_array( $schema ) && ! in_array( $schema['@type'] ?? '', array( 'Article', 'BlogPosting', 'FAQPage', 'HowTo', 'BreadcrumbList', 'Product', 'Review' ), true ) ) {
			wp_print_inline_script_tag( (string) wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ), array( 'type' => 'application/ld+json' ) );
		}
	},
	30
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
