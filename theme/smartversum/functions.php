<?php
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Standardtexte. Änderbar im WordPress-Backend unter
 * Design > Customizer > SmartVersum Inhalte.
 */
function sv_defaults() {
	return array(
		'banner_an'     => true,
		'banner_text'   => 'Wir sind umgezogen. Sie finden uns jetzt in der Albin-Köbis-Str. 6, 51147 Köln.',
		'headline'      => 'Ihr Messdienstleister aus Köln',
		'titel'         => 'SmartVersum Gruppe',
		'slogan'        => 'Die smarte Energietransparenz',
		'seo_titel'     => 'Messdienstleister in Köln | SmartVersum Gruppe',
		'seo_text'      => 'SmartVersum ist Ihr Messdienstleister aus Köln: Heizkosten- und Nebenkostenabrechnung mit über 35 Jahren Erfahrung. Kontakt und Kundenportal.',
		'website_info'  => 'Unsere neue Website ist in Arbeit. Bis dahin finden Sie hier die wichtigsten Angaben zu uns.',
		'unternehmen'   => 'Wir sind ein Messdienstleister aus Köln. Unser Team arbeitet seit über 35 Jahren im Messdienstgeschäft zur Erstellung der Heizkosten- & Nebenkostenabrechnung Ihrer – verwalteten – Immobilie.',
		'portal_url'    => 'https://smartversum-koeln.eras-online.de/Identity/Account/Login',
		'telefon'       => '+49 2203 20215-0',
		'email'         => 'info@smartversum.de',
	);
}

function sv_opt( $key ) {
	$defaults = sv_defaults();
	return get_theme_mod( 'sv_' . $key, $defaults[ $key ] );
}

/**
 * Text ausgeben, ohne Zahlen von ihrem Bezug zu trennen („35 Jahren“, „Str. 6“, „51147 Köln“).
 * Gedankenstriche um ein einzelnes Wort bleiben am Wort („– verwalteten –“).
 */
function sv_text( $text ) {
	$text = preg_replace( '/– \S+ –/u', '<span class="ganz">$0</span>', esc_html( $text ) );
	return preg_replace( '/(?<=\d) (?=\p{Lu})|(?<=\.) (?=\d)/u', "\u{00A0}", $text );
}

/** Banner: jeder Satz ist ein eigener Block und beginnt bei Platzmangel in einer neuen Zeile. */
function sv_banner( $text ) {
	$saetze = preg_split( '/(?<=[.!?])\s+(?=\p{Lu})/u', sv_text( $text ) );
	$html   = '<span class="satz">' . implode( '</span> <span class="satz">', $saetze ) . '</span>';
	// Straßennamen nicht am Bindestrich trennen
	return preg_replace( '/[^\s<>]+-[^\s<>]+/u', '<span class="ganz">$0</span>', $html );
}

function sv_tel_link() {
	return 'tel:' . preg_replace( '/[^0-9+]/', '', sv_opt( 'telefon' ) );
}

function sv_asset( $path ) {
	return get_template_directory_uri() . '/assets/' . $path;
}

add_action( 'after_setup_theme', function () {
	add_theme_support( 'title-tag' );
	add_theme_support( 'html5', array( 'style', 'script' ) );
} );

add_action( 'wp_enqueue_scripts', function () {
	$version = wp_get_theme()->get( 'Version' );
	wp_enqueue_style( 'smartversum', sv_asset( 'css/main.css' ), array(), $version );
	wp_enqueue_script( 'smartversum', sv_asset( 'js/main.js' ), array(), $version, true );
	// Block-Styles werden auf dem Onepager nicht gebraucht.
	if ( is_front_page() ) {
		wp_dequeue_style( 'wp-block-library' );
		wp_dequeue_style( 'global-styles' );
		wp_dequeue_style( 'classic-theme-styles' );
	}
}, 20 );

// WordPress lädt für Emojis sonst Dateien von s.w.org. Aus Datenschutzgründen abgeschaltet.
add_action( 'init', function () {
	remove_action( 'wp_head', 'print_emoji_detection_script', 7 );
	remove_action( 'wp_print_styles', 'print_emoji_styles' );
	remove_action( 'wp_enqueue_scripts', 'wp_enqueue_emoji_styles' );
	add_filter( 'emoji_svg_url', '__return_false' );
	remove_action( 'wp_head', 'wp_generator' );
} );

// Keine Kommentare, damit auch keine Kommentardaten und Cookies anfallen.
add_filter( 'comments_open', '__return_false', 20 );
add_filter( 'pings_open', '__return_false', 20 );

add_filter( 'pre_get_document_title', function ( $title ) {
	return is_front_page() ? sv_opt( 'seo_titel' ) : $title;
} );

function sv_checkbox( $value ) {
	return (bool) $value;
}

add_action( 'customize_register', function ( $wp_customize ) {
	$wp_customize->add_section( 'sv_inhalte', array(
		'title'    => 'SmartVersum Inhalte',
		'priority' => 20,
	) );

	$felder = array(
		'banner_an'    => array( 'Umzugsbanner anzeigen', 'checkbox', 'sv_checkbox' ),
		'banner_text'  => array( 'Text im Umzugsbanner', 'textarea', 'sanitize_textarea_field' ),
		'headline'     => array( 'Überschrift', 'text', 'sanitize_text_field' ),
		'titel'        => array( 'Firmenname (für Suchmaschinen und geteilte Links)', 'text', 'sanitize_text_field' ),
		'slogan'       => array( 'Slogan (für Suchmaschinen)', 'text', 'sanitize_text_field' ),
		'seo_titel'    => array( 'Seitentitel (Browser-Tab, Google, geteilte Links)', 'text', 'sanitize_text_field' ),
		'seo_text'     => array( 'Beschreibung (Google, geteilte Links), höchstens 155 Zeichen', 'textarea', 'sanitize_textarea_field' ),
		'website_info' => array( 'Hinweis zur neuen Website (leer = ausgeblendet)', 'textarea', 'sanitize_textarea_field' ),
		'unternehmen'  => array( 'Text Unternehmen', 'textarea', 'sanitize_textarea_field' ),
		'portal_url'   => array( 'Adresse des Kundenportals (mit https://)', 'url', 'esc_url_raw' ),
		'telefon'      => array( 'Telefon', 'text', 'sanitize_text_field' ),
		'email'        => array( 'E-Mail', 'email', 'sanitize_email' ),
	);
	$defaults = sv_defaults();

	foreach ( $felder as $key => $feld ) {
		$wp_customize->add_setting( 'sv_' . $key, array(
			'default'           => $defaults[ $key ],
			'sanitize_callback' => $feld[2],
		) );
		$wp_customize->add_control( 'sv_' . $key, array(
			'label'   => $feld[0],
			'section' => 'sv_inhalte',
			'type'    => $feld[1],
		) );
	}
} );

/** Firmendaten für Impressum und Schema.org. */
function sv_firmen() {
	return array(
		array( 'name' => 'SmartVersum Köln GmbH', 'hrb' => 'HRB 46255', 'ust' => 'DE121982396' ),
		array( 'name' => 'SmartVersum Hoch GmbH', 'hrb' => 'HRB 96918', 'ust' => 'DE815564171' ),
	);
}

/** Canonical, OpenGraph und Schema.org für die Startseite. */
function sv_meta( $url, $assets ) {
	$bild  = $assets . 'img/vorschaubild.png';

	echo '<link rel="canonical" href="' . esc_url( $url ) . "\">\n";
	$og = array(
		'og:type'         => 'website',
		'og:locale'       => 'de_DE',
		'og:site_name'    => sv_opt( 'titel' ),
		'og:title'        => sv_opt( 'seo_titel' ),
		'og:description'  => sv_opt( 'seo_text' ),
		'og:url'          => $url,
		'og:image'        => $bild,
		'og:image:width'  => '1200',
		'og:image:height' => '630',
		'og:image:alt'    => 'SmartVersum, Ihr Messdienstleister aus Köln',
	);
	foreach ( $og as $name => $wert ) {
		echo '<meta property="' . esc_attr( $name ) . '" content="' . esc_attr( $wert ) . "\">\n";
	}
	echo "<meta name=\"twitter:card\" content=\"summary_large_image\">\n";

	$kontakt = array(
		'telephone' => sv_opt( 'telefon' ),
		'email'     => sv_opt( 'email' ),
		'address'   => array(
			'@type'           => 'PostalAddress',
			'streetAddress'   => 'Albin-Köbis-Str. 6',
			'postalCode'      => '51147',
			'addressLocality' => 'Köln',
			'addressCountry'  => 'DE',
		),
	);
	$firmen = array();
	foreach ( sv_firmen() as $firma ) {
		$firmen[] = array_merge( array(
			'@type' => 'LocalBusiness',
			'name'  => $firma['name'],
			'vatID' => $firma['ust'],
			'image' => $bild,
			'url'   => $url,
		), $kontakt );
	}
	$schema = array_merge( array(
		'@context'    => 'https://schema.org',
		'@type'       => 'Organization',
		'name'        => sv_opt( 'titel' ),
		'slogan'      => sv_opt( 'slogan' ),
		'description' => sv_opt( 'unternehmen' ),
		'url'         => $url,
		'logo'        => $assets . 'img/logo.svg',
	), $kontakt, array( 'subOrganization' => $firmen ) );
	echo '<script type="application/ld+json">' . wp_json_encode( $schema, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_HEX_TAG ) . "</script>\n";
}

add_action( 'wp_head', function () {
	if ( is_front_page() ) {
		sv_meta( home_url( '/' ), get_template_directory_uri() . '/assets/' );
	}
}, 5 );
