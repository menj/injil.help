<?php
/**
 * Abstract box (3.54.0): the behaviour of the Abstract Box plugin, built in.
 *
 * A boxed, titled summary at the top of an article, from the [abstract] shortcode or the Abstract
 * block. Eight looks, a title that is a heading level of your choice, colours that follow the palette
 * unless Theme Options > Academic sets them, and schema.org JSON-LD that carries the abstract text as
 * the page's "abstract" property. While the Abstract Box plugin is active the theme leaves its own
 * [abstract] alone.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** The looks: key => label. */
function injil_help_abstract_styles(): array {
	return array(
		'modern'    => __( 'Modern', 'injil-help' ),
		'academic'  => __( 'Academic', 'injil-help' ),
		'minimal'   => __( 'Minimal', 'injil-help' ),
		'card'      => __( 'Card', 'injil-help' ),
		'ruled'     => __( 'Ruled', 'injil-help' ),
		'editorial' => __( 'Editorial', 'injil-help' ),
		'summary'   => __( 'Summary', 'injil-help' ),
		'bulletin'  => __( 'Bulletin', 'injil-help' ),
	);
}

/** Whether the plugin of the same name is doing the work. */
function injil_help_abstract_plugin_active(): bool {
	return defined( 'ABSTRACT_BOX_DIR' ) || class_exists( '\\Menj\\AbstractBox\\Helpers' );
}

/**
 * The box as HTML.
 *
 * @param array  $a       title, subtitle, title_tag, style, bg_color, bg_color_end, text_color, title_color, accent_color.
 * @param string $content The abstract text, already rendered.
 */
function injil_help_abstract_render( array $a, string $content ): string {
	$a     = array_merge( array( 'title' => __( 'Abstract', 'injil-help' ), 'subtitle' => '', 'title_tag' => 'div', 'style' => '', 'bg_color' => '', 'bg_color_end' => '', 'text_color' => '', 'title_color' => '', 'accent_color' => '' ), $a );
	$tag   = in_array( strtolower( (string) $a['title_tag'] ), array( 'h2', 'h3', 'h4', 'h5', 'h6', 'div', 'p', 'span' ), true ) ? strtolower( (string) $a['title_tag'] ) : 'div';
	$style = injil_help_pick( array( 's' => '' !== (string) $a['style'] ? $a['style'] : injil_help_get_option( 'abstract_style' ) ), 's', array_keys( injil_help_abstract_styles() ), 'modern' );
	$class = 'ih-abstract ih-abstract--' . $style;
	if ( injil_help_get_option( 'abstract_hover' ) ) {
		$class .= ' ih-abstract--hover';
	}
	// Colours: the shortcode's own value, else the Theme Options value, else the palette (set in the stylesheet).
	$vars = '';
	foreach ( array( 'bg_color' => '--ih-ab-bg', 'bg_color_end' => '--ih-ab-bg-end', 'text_color' => '--ih-ab-text', 'title_color' => '--ih-ab-title', 'accent_color' => '--ih-ab-accent' ) as $key => $var ) {
		$opt = array( 'bg_color' => 'abstract_bg', 'bg_color_end' => 'abstract_bg_end', 'text_color' => 'abstract_text', 'title_color' => 'abstract_title', 'accent_color' => 'abstract_accent' )[ $key ];
		$hex = sanitize_hex_color( (string) $a[ $key ] ) ?: sanitize_hex_color( (string) injil_help_get_option( $opt ) );
		if ( $hex ) {
			$vars .= $var . ':' . $hex . ';';
		}
	}
	$radius = (int) injil_help_get_option( 'abstract_radius' );
	$vars  .= '--ih-ab-radius:' . max( 0, min( 32, $radius ) ) . 'px;';
	injil_help_abstract_enqueue();
	$out  = '<div class="' . esc_attr( $class ) . '" style="' . esc_attr( $vars ) . '">';
	$out .= '<' . $tag . ' class="ih-abstract__title">' . esc_html( (string) $a['title'] ) . '</' . $tag . '>';
	if ( '' !== (string) $a['subtitle'] ) {
		$out .= '<div class="ih-abstract__subtitle">' . esc_html( (string) $a['subtitle'] ) . '</div>';
	}
	return $out . '<div class="ih-abstract__content">' . wp_kses_post( $content ) . '</div></div>';
}

function injil_help_abstract_enqueue(): void {
	if ( ! wp_style_is( 'injil-help-abstract', 'enqueued' ) ) {
		wp_enqueue_style( 'injil-help-abstract', get_stylesheet_directory_uri() . '/assets/css/abstract-box.css', array( 'injil-help' ), INJIL_HELP_VERSION );
	}
}

add_shortcode(
	'abstract',
	static function ( $atts = array(), $content = '' ): string {
		if ( injil_help_abstract_plugin_active() ) {
			return '';
		}
		$atts = shortcode_atts( array( 'title' => __( 'Abstract', 'injil-help' ), 'subtitle' => '', 'title_tag' => 'div', 'style' => '', 'bg_color' => '', 'bg_color_end' => '', 'text_color' => '', 'title_color' => '', 'accent_color' => '' ), (array) $atts, 'abstract' );
		return injil_help_abstract_render( $atts, do_shortcode( (string) $content ) );
	}
);

/** The one editor script behind the theme's three blocks (Abstract box, Citation box, End mark). */
add_action(
	'init',
	static function (): void {
		wp_register_script( 'injil-help-blocks', get_stylesheet_directory_uri() . '/assets/js/blocks.js', array( 'wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components', 'wp-i18n' ), INJIL_HELP_VERSION, true );
	},
	5
);

add_action(
	'init',
	static function (): void {
		register_block_type(
			'injil-help/abstract',
			array(
				'api_version'     => 3,
				'title'           => __( 'Abstract box', 'injil-help' ),
				'category'        => 'text',
				'icon'            => 'media-text',
				'description'     => __( 'A boxed summary of the article, with its schema.org abstract.', 'injil-help' ),
				'editor_script'   => 'injil-help-blocks',
				'attributes'      => array(
					'title'     => array( 'type' => 'string', 'default' => '' ),
					'subtitle'  => array( 'type' => 'string', 'default' => '' ),
					'titleTag'  => array( 'type' => 'string', 'default' => 'div' ),
					'boxStyle'  => array( 'type' => 'string', 'default' => '' ),
				),
				'render_callback' => static function ( array $attrs, string $content ): string {
					if ( injil_help_abstract_plugin_active() ) {
						return '';
					}
					return injil_help_abstract_render(
						array(
							'title'     => '' !== (string) ( $attrs['title'] ?? '' ) ? $attrs['title'] : __( 'Abstract', 'injil-help' ),
							'subtitle'  => $attrs['subtitle'] ?? '',
							'title_tag' => $attrs['titleTag'] ?? 'div',
							'style'     => $attrs['boxStyle'] ?? '',
						),
						$content
					);
				},
			)
		);
	}
);

/** The text of the first abstract in a post: from a block, else from a shortcode. */
function injil_help_abstract_text( string $post_content ): string {
	$text = '';
	if ( has_block( 'injil-help/abstract', $post_content ) ) {
		foreach ( parse_blocks( $post_content ) as $block ) {
			if ( 'injil-help/abstract' === $block['blockName'] ) {
				$text = wp_strip_all_tags( do_shortcode( (string) ( $block['innerHTML'] ?? '' ) . implode( '', array_map( 'render_block', $block['innerBlocks'] ?? array() ) ) ), true );
				break;
			}
		}
	}
	if ( '' === $text && has_shortcode( $post_content, 'abstract' ) && preg_match( '/' . get_shortcode_regex( array( 'abstract' ) ) . '/s', $post_content, $m ) ) {
		$text = wp_strip_all_tags( do_shortcode( (string) ( $m[5] ?? '' ) ), true );
	}
	return trim( (string) preg_replace( '/\s+/u', ' ', $text ) );
}

/** JSON-LD: the abstract as the "abstract" property of a CreativeWork, ScholarlyArticle or Article. */
add_action(
	'wp_head',
	static function (): void {
		if ( is_admin() || ! is_singular() || injil_help_abstract_plugin_active() || ! injil_help_get_option( 'abstract_schema' ) ) {
			return;
		}
		$post = get_post();
		if ( ! $post || '' === (string) $post->post_content || ! apply_filters( 'injil_help_abstract_schema_enabled', true, $post ) ) {
			return;
		}
		$text = injil_help_abstract_text( $post->post_content );
		$url  = get_permalink( $post );
		if ( '' === $text || ! $url ) {
			return;
		}
		$type   = injil_help_pick( array( 't' => injil_help_get_option( 'abstract_schema_type' ) ), 't', array( 'CreativeWork', 'ScholarlyArticle', 'Article' ), 'CreativeWork' );
		$schema = array(
			'@context'      => 'https://schema.org',
			'@type'         => apply_filters( 'injil_help_abstract_schema_type', $type, $post ),
			'@id'           => trailingslashit( $url ) . '#abstract',
			'url'           => $url,
			'name'          => get_the_title( $post ),
			'abstract'      => $text,
			'datePublished' => get_the_date( 'c', $post ),
			'dateModified'  => get_the_modified_date( 'c', $post ),
		);
		$author = get_the_author_meta( 'display_name', (int) $post->post_author );
		if ( '' !== $author ) {
			$schema['author'] = array( '@type' => 'Person', 'name' => $author );
		}
		wp_print_inline_script_tag( (string) wp_json_encode( $schema, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE ), array( 'type' => 'application/ld+json' ) );
	},
	20
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
