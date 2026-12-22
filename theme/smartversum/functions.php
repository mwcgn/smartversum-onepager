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
		'titel'         => 'SmartVersum Gruppe',
		'slogan'        => 'Die smarte Energietransparenz',
		'website_info'  => 'Unsere neue Website ist in Arbeit. Bis dahin finden Sie hier die wichtigsten Angaben zu uns.',
		'unternehmen'   => 'Wir sind ein Messdienstleister aus Köln. Unser Team arbeitet seit über 35 Jahren im Messdienstgeschäft zur Erstellung der Heizkosten- und Nebenkostenabrechnung Ihrer verwalteten Immobilie.',
		'portal_url'    => 'https://smartversum-koeln.eras-online.de/Identity/Account/Login',
		'telefon'       => '+49 2203 20215-0',
		'email'         => 'info@smartversum.de',
	);
}

function sv_opt( $key ) {
	$defaults = sv_defaults();
	return get_theme_mod( 'sv_' . $key, $defaults[ $key ] );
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
	return is_front_page() ? sv_opt( 'titel' ) . ' – ' . sv_opt( 'slogan' ) : $title;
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
		'titel'        => array( 'Überschrift', 'text', 'sanitize_text_field' ),
		'slogan'       => array( 'Slogan', 'text', 'sanitize_text_field' ),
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
