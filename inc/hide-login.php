<?php
/**
 * Hidden log-in address (3.52.0): the behaviour of the WPS Hide Login plugin, built in.
 *
 * With an address set under Theme Options > Security, the log-in form answers at that address
 * (for example /enter/) and the usual ones, /wp-login.php and /wp-admin/ for a visitor who is not
 * logged in, answer with the theme's 404 page. Nothing is redirected: the old addresses simply do
 * not exist for anyone without the new one. Links the site makes to the log-in form (the lost
 * password e-mail, the log-out link, the admin bar) use the new address.
 *
 * Left empty it does nothing. It also does nothing on a multisite network, while the WPS Hide
 * Login plugin is active (the plugin keeps its own address), and when the constant
 * INJIL_HELP_HIDE_LOGIN_OFF is true in wp-config.php: the way back in if the address is lost.
 * The command line, cron, AJAX and admin-post.php are never touched.
 *
 * @package injil-help
 */

defined( 'ABSPATH' ) || exit;

/** Slugs that must not be used: the query variables WordPress reads, and its own log-in names. */
function injil_help_hl_forbidden(): array {
	$wp = new WP();
	return array_merge( $wp->public_query_vars, $wp->private_query_vars, array( 'wp-login', 'wp-admin', 'wp-register', 'wp-signup', 'wp-activate', 'admin', 'dashboard', 'login.php' ) );
}

/** A usable slug from typed text, or an empty string. */
function injil_help_hl_clean( string $text ): string {
	$slug = sanitize_title( trim( $text, " \t\n\r\0\x0B/" ) );
	if ( '' === $slug || in_array( $slug, injil_help_hl_forbidden(), true ) ) {
		return '';
	}
	// A slug that a page or post already uses would hide that page.
	if ( get_page_by_path( $slug, OBJECT, array( 'post', 'page' ) ) ) {
		return '';
	}
	return $slug;
}

/** The active slug, or '' when the feature is off or must stay out of the way. */
function injil_help_hl_slug(): string {
	if ( is_multisite() || defined( 'WPS_HIDE_LOGIN_BASENAME' ) || ( defined( 'INJIL_HELP_HIDE_LOGIN_OFF' ) && INJIL_HELP_HIDE_LOGIN_OFF ) ) {
		return '';
	}
	return sanitize_title( (string) injil_help_get_option( 'login_slug' ) );
}

/** The new log-in address. */
function injil_help_hl_url( ?string $scheme = null ): string {
	$slug = injil_help_hl_slug();
	$home = home_url( '/', $scheme );
	if ( get_option( 'permalink_structure' ) ) {
		return str_ends_with( (string) get_option( 'permalink_structure' ), '/' ) ? trailingslashit( $home . $slug ) : untrailingslashit( $home . $slug );
	}
	return $home . '?' . $slug;
}

/** Whether the request is one that must pass untouched. */
function injil_help_hl_exempt(): bool {
	return ( defined( 'WP_CLI' ) && WP_CLI ) || wp_doing_cron() || wp_doing_ajax() || ( defined( 'REST_REQUEST' ) && REST_REQUEST ) || ! isset( $_SERVER['REQUEST_URI'] );
}

/** Answer with the theme's 404 page and stop: the request is made to look like an address that does not exist. */
function injil_help_hl_not_found(): never {
	global $pagenow;
	$pagenow = 'index.php';
	if ( ! defined( 'WP_USE_THEMES' ) ) {
		define( 'WP_USE_THEMES', true );
	}
	$_SERVER['REQUEST_URI'] = '/' . str_repeat( '-/', 10 );
	wp();
	require_once ABSPATH . WPINC . '/template-loader.php';
	exit;
}

/**
 * Read the request before WordPress parses it. The theme loads after plugins_loaded, so this runs
 * as the theme loads, still ahead of init and wp_loaded.
 */
function injil_help_hl_boot(): void {
	global $pagenow;
	$slug = injil_help_hl_slug();
	if ( '' === $slug || injil_help_hl_exempt() ) {
		return;
	}
	$raw     = rawurldecode( (string) wp_unslash( $_SERVER['REQUEST_URI'] ) );
	$request = wp_parse_url( $raw );
	$path    = isset( $request['path'] ) ? untrailingslashit( $request['path'] ) : '';

	$login_php = str_contains( $raw, 'wp-login.php' ) || $path === site_url( 'wp-login', 'relative' )
		|| str_contains( $raw, 'wp-register.php' ) || $path === site_url( 'wp-register', 'relative' );
	if ( $login_php && ! is_admin() ) {
		$GLOBALS['injil_help_hl_hidden'] = true;
		$pagenow                         = 'index.php';
		$_SERVER['REQUEST_URI']          = '/' . str_repeat( '-/', 10 );
		return;
	}
	if ( $path === home_url( $slug, 'relative' ) || ( ! get_option( 'permalink_structure' ) && isset( $_GET[ $slug ] ) && '' === $_GET[ $slug ] ) ) {
		$_SERVER['SCRIPT_NAME'] = $slug;
		$pagenow                = 'wp-login.php';
	}
}
injil_help_hl_boot();

add_action(
	'wp_loaded',
	static function (): void {
		global $pagenow;
		$slug = injil_help_hl_slug();
		if ( '' === $slug || injil_help_hl_exempt() ) {
			return;
		}
		// The password form of a protected post posts to wp-login.php; it must keep working.
		if ( isset( $_REQUEST['action'], $_POST['post_password'] ) && 'postpass' === wp_unslash( $_REQUEST['action'] ) ) {
			return;
		}
		if ( ! empty( $GLOBALS['injil_help_hl_hidden'] ) ) {
			injil_help_hl_not_found();
		}
		$path = (string) ( wp_parse_url( rawurldecode( (string) wp_unslash( $_SERVER['REQUEST_URI'] ) ), PHP_URL_PATH ) ?? '' );
		if ( is_admin() && ! is_user_logged_in() && 'admin-post.php' !== $pagenow && '/wp-admin/options.php' !== $path ) {
			injil_help_hl_not_found();
		}
		if ( 'wp-login.php' === $pagenow ) {
			if ( is_user_logged_in() && ! isset( $_REQUEST['action'] ) ) {
				wp_safe_redirect( admin_url() );
				exit;
			}
			global $error, $interim_login, $action, $user_login;
			require_once ABSPATH . 'wp-login.php';
			exit;
		}
	}
);

/** Links to wp-login.php become links to the new address. */
function injil_help_hl_filter_url( string $url, ?string $scheme = null ): string {
	if ( '' === injil_help_hl_slug() || ! str_contains( $url, 'wp-login.php' ) || str_contains( $url, 'wp-login.php?action=postpass' ) ) {
		return $url;
	}
	if ( str_contains( (string) wp_get_referer(), 'wp-login.php' ) ) {
		return $url;
	}
	$scheme = is_ssl() ? 'https' : $scheme;
	$parts  = explode( '?', $url, 2 );
	if ( isset( $parts[1] ) ) {
		parse_str( $parts[1], $args );
		if ( isset( $args['login'] ) ) {
			$args['login'] = rawurlencode( (string) $args['login'] );
		}
		return add_query_arg( $args, injil_help_hl_url( $scheme ) );
	}
	return injil_help_hl_url( $scheme );
}

add_filter( 'site_url', static fn( $url, $path, $scheme ) => injil_help_hl_filter_url( (string) $url, $scheme ), 10, 3 );
add_filter( 'network_site_url', static fn( $url, $path, $scheme ) => injil_help_hl_filter_url( (string) $url, $scheme ), 10, 3 );
add_filter(
	'wp_redirect',
	static function ( $location ) {
		return is_string( $location ) && ! str_contains( $location, 'wordpress.com/wp-login.php' ) ? injil_help_hl_filter_url( $location ) : $location;
	}
);

// The last line: functions.php checks for it, so a file an upload cut short is caught.
$GLOBALS['injil_help_loaded'][ basename( __FILE__, '.php' ) ] = true;
