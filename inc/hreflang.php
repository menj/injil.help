<?php
/**
 * Hreflang tags (3.52.0): the behaviour of the HrefMaster plugin, built in.
 *
 * A page that exists in other languages lists them for search engines:
 *
 *     <link rel="alternate" hreflang="ms" href="https://example.org/ms/page/">
 *
 * Each post or page has a box "Language versions" in the editor: the page's own language, and one
 * line per version, "language code | full address". The theme prints those links in the head
 * with the page's own address as its self-reference and, when switched on, an x-default. A page
 * with no versions prints nothing: a tag with no partner is ignored by search engines. Codes are
 * checked (ISO 639-1 or 639-2, with an optional script or region: ms, ar-SA, zh-Hant), addresses
 * must be absolute http or https, and a line that fails either test is dropped on saving.
 * The page's own language also becomes the lang attribute of the page, where it is set.
 *
 * Theme Options > SEO sets the site's language, the x-default and the switch. While HrefMaster
 * is active the theme prints none. Nothing is redirected; no address is changed.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

const INJIL_HELP_HREFLANG_META = '_injil_help_hreflang';
const INJIL_HELP_LANG_META     = '_injil_help_lang';

/** A valid language code (BCP 47 form, lower-case language, upper-case region), or an empty string. */
function injil_help_hreflang_code( string $code ): string {
	$code = trim( str_replace( '_', '-', $code ) );
	if ( 'x-default' === strtolower( $code ) ) {
		return 'x-default';
	}
	if ( ! preg_match( '/^([a-zA-Z]{2,3})(?:-([A-Za-z]{4}))?(?:-([A-Za-z]{2}|[0-9]{3}))?$/', $code, $m ) ) {
		return '';
	}
	$out = strtolower( $m[1] );
	if ( ! empty( $m[2] ) ) {
		$out .= '-' . ucfirst( strtolower( $m[2] ) );
	}
	if ( ! empty( $m[3] ) ) {
		$out .= '-' . strtoupper( $m[3] );
	}
	return $out;
}

/**
 * The versions typed in the box as a list of array( code, url ); lines that fail are dropped.
 *
 * @return array<int, array{0:string,1:string}>
 */
function injil_help_hreflang_parse( string $text ): array {
	$out  = array();
	$seen = array();
	foreach ( preg_split( '/\r\n|\r|\n/', $text ) ?: array() as $line ) {
		$parts = array_map( 'trim', explode( '|', $line, 2 ) );
		if ( 2 !== count( $parts ) ) {
			continue;
		}
		$code = injil_help_hreflang_code( $parts[0] );
		$url  = esc_url_raw( $parts[1], array( 'http', 'https' ) );
		if ( '' === $code || '' === $url || ! preg_match( '#^https?://[^/\s]+#i', $url ) || isset( $seen[ $code ] ) ) {
			continue;
		}
		$seen[ $code ] = true;
		$out[]         = array( $code, $url );
	}
	return $out;
}

/** The site's language code for the self-reference: the option, else the WordPress locale. */
function injil_help_hreflang_site_lang(): string {
	$code = injil_help_hreflang_code( (string) injil_help_get_option( 'hreflang_lang' ) );
	if ( '' !== $code && 'x-default' !== $code ) {
		return $code;
	}
	$locale = injil_help_hreflang_code( str_replace( '_', '-', get_locale() ) );
	return '' !== $locale ? $locale : 'en';
}

/** The language code this page is in: its own setting, else the site's. */
function injil_help_hreflang_page_lang( int $post_id ): string {
	$own = injil_help_hreflang_code( (string) get_post_meta( $post_id, INJIL_HELP_LANG_META, true ) );
	return '' !== $own && 'x-default' !== $own ? $own : injil_help_hreflang_site_lang();
}

/** True while the HrefMaster plugin does the job. */
function injil_help_hreflang_plugin_active(): bool {
	return defined( 'HREFMASTER_VERSION' ) || function_exists( 'hrefmaster_init' ) || class_exists( 'HrefMaster' );
}

add_action(
	'wp_head',
	static function (): void {
		if ( injil_help_hreflang_plugin_active() || ! injil_help_get_option( 'hreflang' ) || ! is_singular() ) {
			return;
		}
		$id       = (int) get_queried_object_id();
		$versions = injil_help_hreflang_parse( (string) get_post_meta( $id, INJIL_HELP_HREFLANG_META, true ) );
		if ( ! $versions ) {
			return;
		}
		$self = get_permalink( $id );
		if ( ! $self ) {
			return;
		}
		$own   = injil_help_hreflang_page_lang( $id );
		$lines = array( array( $own, $self ) );
		foreach ( $versions as $version ) {
			if ( $version[0] !== $own ) {
				$lines[] = $version;
			}
		}
		if ( 'self' === injil_help_get_option( 'hreflang_xdefault' ) ) {
			$lines[] = array( 'x-default', $self );
		}
		foreach ( $lines as $line ) {
			printf( '<link rel="alternate" hreflang="%s" href="%s" />' . "\n", esc_attr( $line[0] ), esc_url( $line[1] ) );
		}
	},
	4
);

/** The page's own language on the html element, for a post or page that sets one. */
add_filter(
	'language_attributes',
	static function ( string $output ): string {
		if ( injil_help_hreflang_plugin_active() || ! is_singular() ) {
			return $output;
		}
		$own = injil_help_hreflang_code( (string) get_post_meta( (int) get_queried_object_id(), INJIL_HELP_LANG_META, true ) );
		if ( '' === $own || 'x-default' === $own ) {
			return $output;
		}
		$output = (string) preg_replace( '/\slang="[^"]*"/', '', $output );
		return trim( $output . ' lang="' . esc_attr( $own ) . '"' );
	},
	20
);

/** The post types that have the box: the public types but attachments. */
function injil_help_hreflang_types(): array {
	$types = array_keys( get_post_types( array( 'public' => true ) ) );
	return array_values( array_diff( $types, array( 'attachment' ) ) );
}

add_action(
	'add_meta_boxes',
	static function (): void {
		if ( injil_help_hreflang_plugin_active() || ! injil_help_get_option( 'hreflang' ) ) {
			return;
		}
		foreach ( injil_help_hreflang_types() as $type ) {
			add_meta_box( 'injil-help-hreflang', __( 'Language versions', 'injil-help' ), 'injil_help_hreflang_box', $type, 'normal', 'low' );
		}
	}
);

function injil_help_hreflang_box( WP_Post $post ): void {
	wp_nonce_field( 'injil_help_hreflang', 'injil_help_hreflang_nonce' );
	$versions = (string) get_post_meta( $post->ID, INJIL_HELP_HREFLANG_META, true );
	$lang     = (string) get_post_meta( $post->ID, INJIL_HELP_LANG_META, true );
	?>
	<p>
		<label for="injil-help-lang"><strong><?php esc_html_e( 'Language of this page', 'injil-help' ); ?></strong></label><br>
		<input type="text" id="injil-help-lang" name="injil_help_lang" value="<?php echo esc_attr( $lang ); ?>" class="regular-text" placeholder="<?php echo esc_attr( injil_help_hreflang_site_lang() ); ?>" spellcheck="false" autocomplete="off">
		<span class="description"><?php esc_html_e( 'A language code such as en, ms or ar-SA. Empty uses the site language.', 'injil-help' ); ?></span>
	</p>
	<p>
		<label for="injil-help-hreflang"><strong><?php esc_html_e( 'Other language versions', 'injil-help' ); ?></strong></label><br>
		<textarea id="injil-help-hreflang" name="injil_help_hreflang" rows="4" class="large-text code" spellcheck="false" placeholder="ms | https://example.org/ms/page/&#10;ar | https://example.org/ar/page/"><?php echo esc_textarea( $versions ); ?></textarea>
		<span class="description"><?php esc_html_e( 'One per line: language code | full address. The address must start with http:// or https://. Lines that fail either test are dropped on saving. Each version needs the same list pointing back at this page.', 'injil-help' ); ?></span>
	</p>
	<?php
}

add_action(
	'save_post',
	static function ( int $post_id ): void {
		if ( ! isset( $_POST['injil_help_hreflang_nonce'] ) || ! wp_verify_nonce( sanitize_text_field( wp_unslash( $_POST['injil_help_hreflang_nonce'] ) ), 'injil_help_hreflang' ) ) {
			return;
		}
		if ( ( defined( 'DOING_AUTOSAVE' ) && DOING_AUTOSAVE ) || wp_is_post_revision( $post_id ) || ! current_user_can( 'edit_post', $post_id ) ) {
			return;
		}
		$text = isset( $_POST['injil_help_hreflang'] ) && is_string( $_POST['injil_help_hreflang'] ) ? wp_unslash( $_POST['injil_help_hreflang'] ) : '';
		$rows = array_map( static fn( array $v ): string => $v[0] . ' | ' . $v[1], injil_help_hreflang_parse( $text ) );
		if ( $rows ) {
			update_post_meta( $post_id, INJIL_HELP_HREFLANG_META, implode( "\n", $rows ) );
		} else {
			delete_post_meta( $post_id, INJIL_HELP_HREFLANG_META );
		}
		$lang = isset( $_POST['injil_help_lang'] ) && is_string( $_POST['injil_help_lang'] ) ? injil_help_hreflang_code( sanitize_text_field( wp_unslash( $_POST['injil_help_lang'] ) ) ) : '';
		if ( '' !== $lang && 'x-default' !== $lang ) {
			update_post_meta( $post_id, INJIL_HELP_LANG_META, $lang );
		} else {
			delete_post_meta( $post_id, INJIL_HELP_LANG_META );
		}
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
