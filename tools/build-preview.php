<?php
/**
 * Baut aus dem WordPress-Theme die statische Vorschau in /docs (für GitHub Pages).
 * Aufruf:                 php tools/build-preview.php
 * Mit anderem Portal-Link: php tools/build-preview.php https://portal.example.de
 */
define( 'ABSPATH', __DIR__ );
define( 'THEME', dirname( __DIR__ ) . '/theme/smartversum' );
define( 'DOCS', dirname( __DIR__ ) . '/docs' );
define( 'VORSCHAU', 'https://mwcgn.github.io/smartversum-onepager/' );
$GLOBALS['portal'] = $argv[1] ?? '';
// Version aus style.css, damit Browser nach einem Update keine alten Dateien zeigen
preg_match( '/^Version:\s*(\S+)/m', file_get_contents( THEME . '/style.css' ), $treffer );
define( 'VERSION', $treffer[1] );

// Minimale Ersatzfunktionen für WordPress
function add_action() {}
function add_filter() {}
function get_theme_mod( $k, $d ) { return 'sv_portal_url' === $k && $GLOBALS['portal'] ? $GLOBALS['portal'] : $d; }
function get_template_directory_uri() { return '.'; }
function esc_html( $s ) { return htmlspecialchars( $s, ENT_QUOTES, 'UTF-8' ); }
function esc_attr( $s ) { return esc_html( $s ); }
function esc_url( $s ) { return esc_html( $s ); }
function home_url() { return './'; }
function has_site_icon() { return false; }
function language_attributes() { echo 'lang="de"'; }
function bloginfo() { echo 'UTF-8'; }
function body_class() { echo 'class="home"'; }
function wp_body_open() {}
function wp_json_encode( $d, $f = 0 ) { return json_encode( $d, $f ); }
function wp_head() {
	sv_meta( VORSCHAU, VORSCHAU . 'assets/' );
	echo '<title>' . esc_html( sv_opt( 'titel' ) . ' – ' . sv_opt( 'slogan' ) ) . "</title>\n";
	echo "\t<meta name=\"robots\" content=\"noindex, nofollow\">\n";
	echo "\t<link rel=\"stylesheet\" href=\"./assets/css/main.css?v=" . VERSION . "\">\n";
}
function wp_footer() { echo "<script src=\"./assets/js/main.js?v=" . VERSION . "\"></script>\n"; }
function get_header() { require THEME . '/header.php'; }
function get_footer() { require THEME . '/footer.php'; }
function get_template_part( $p ) { require THEME . '/' . $p . '.php'; }

function kopiere( $von, $nach ) {
	@mkdir( $nach, 0777, true );
	foreach ( array_diff( scandir( $von ), array( '.', '..' ) ) as $f ) {
		is_dir( "$von/$f" ) ? kopiere( "$von/$f", "$nach/$f" ) : copy( "$von/$f", "$nach/$f" );
	}
}

require THEME . '/functions.php';
ob_start();
require THEME . '/front-page.php';
kopiere( THEME . '/assets', DOCS . '/assets' );
file_put_contents( DOCS . '/index.html', ob_get_clean() );
touch( DOCS . '/.nojekyll' );
echo "Vorschau geschrieben: docs/index.html\n";
