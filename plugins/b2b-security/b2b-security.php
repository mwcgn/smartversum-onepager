<?php
/**
 * Plugin Name: B2B Security & Härtung
 * Description: Sperrt XML-RPC, versteckt die WP-Version, schützt Benutzernamen und setzt Security-Header.
 * Version: 1.1
 * Requires at least: 6.0
 * Requires PHP: 7.4
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// 1. XML-RPC vollständig sperren.
// Der Filter xmlrpc_enabled allein schaltet nur Methoden mit Anmeldung ab, Pingback und Multicall blieben offen.
if ( defined( 'XMLRPC_REQUEST' ) && XMLRPC_REQUEST ) {
	http_response_code( 403 );
	exit;
}
add_filter( 'xmlrpc_enabled', '__return_false' );
add_filter( 'xmlrpc_methods', '__return_empty_array' );
add_filter( 'wp_headers', function ( $headers ) {
	unset( $headers['X-Pingback'] );
	return $headers;
} );
remove_action( 'wp_head', 'rsd_link' );

// 2. WordPress-Versionsnummer aus Head, Feeds und Assets entfernen.
remove_action( 'wp_head', 'wp_generator' );
add_filter( 'the_generator', '__return_empty_string' );

add_filter( 'style_loader_src', 'b2b_remove_wp_version_strings', 9999 );
add_filter( 'script_loader_src', 'b2b_remove_wp_version_strings', 9999 );
/**
 * Ersetzt die WP-Version durch einen Hash. Würde sie ganz entfernt,
 * bekämen Besucher nach einem Update weiter alte Dateien aus dem Browser-Cache.
 */
function b2b_remove_wp_version_strings( $src ) {
	$version = get_bloginfo( 'version' );
	$query   = array();
	wp_parse_str( (string) wp_parse_url( (string) $src, PHP_URL_QUERY ), $query );
	if ( isset( $query['ver'] ) && $query['ver'] === $version ) {
		$src = add_query_arg( 'ver', substr( wp_hash( $version ), 0, 8 ), $src );
	}
	return $src;
}

// 3. Benutzernamen verbergen: REST-API, Sitemap und oEmbed.
add_filter( 'rest_endpoints', function ( $endpoints ) {
	if ( ! is_user_logged_in() ) {
		unset( $endpoints['/wp/v2/users'] );
		unset( $endpoints['/wp/v2/users/(?P<id>[\d]+)'] );
	}
	return $endpoints;
} );
add_filter( 'wp_sitemaps_add_provider', function ( $provider, $name ) {
	return 'users' === $name ? false : $provider;
}, 10, 2 );
add_filter( 'oembed_response_data', function ( $data ) {
	unset( $data['author_name'], $data['author_url'] );
	return $data;
} );

// 4. Autoren-Archive und /?author=1 umleiten (bei öffentlichem Autoren-Blog auskommentieren).
// Priorität 1, weil WordPress sonst vorher auf /author/benutzername/ weiterleitet und den Namen verrät.
add_action( 'template_redirect', function () {
	if ( is_author() || isset( $_GET['author'] ) ) {
		wp_safe_redirect( home_url( '/' ), 301 );
		exit;
	}
}, 1 );

// 5. Login-Fehlermeldungen neutralisieren.
// Nur beim Anmelden, damit Hinweise wie „Link abgelaufen“ beim Zurücksetzen des Passworts verständlich bleiben.
add_filter( 'login_errors', function ( $message ) {
	$action = isset( $_REQUEST['action'] ) ? sanitize_key( $_REQUEST['action'] ) : 'login';
	if ( 'login' === $action ) {
		return 'Die eingegebenen Zugangsdaten sind nicht korrekt.';
	}
	if ( 'lostpassword' === $action && isset( $_POST['user_login'] ) ) {
		return 'Das Zurücksetzen war mit dieser Angabe nicht möglich. Bitte prüfen Sie Ihre Eingabe.';
	}
	return $message;
} );

// 6. Grundlegende HTTP-Security-Header senden (für HTML-Seiten der Website).
// HSTS gehört in die Servereinstellungen, sobald HTTPS dauerhaft läuft.
add_action( 'send_headers', function () {
	header( 'X-Content-Type-Options: nosniff' );
	header( 'X-Frame-Options: SAMEORIGIN' );
	header( 'Referrer-Policy: strict-origin-when-cross-origin' );
	header( 'Permissions-Policy: camera=(), microphone=(), geolocation=()' );
} );
