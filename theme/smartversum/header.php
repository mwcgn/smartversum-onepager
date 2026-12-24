<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="light dark">
	<meta name="theme-color" content="#f3183d">
	<meta name="description" content="Messdienstleister aus Köln für die Heizkosten- und Nebenkostenabrechnung.">
	<link rel="preload" href="<?php echo esc_url( sv_asset( 'fonts/hanken-grotesk-latin.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
	<?php if ( ! has_site_icon() ) : // Ein Website-Icon aus dem Customizer hat Vorrang. ?>
	<link rel="icon" href="<?php echo esc_url( sv_asset( 'img/favicon.svg' ) ); ?>" type="image/svg+xml">
	<link rel="apple-touch-icon" href="<?php echo esc_url( sv_asset( 'img/apple-touch-icon.png' ) ); ?>">
	<?php endif; ?>
	<?php wp_head(); ?>
	<noscript><style>dialog.fenster{display:block;position:static;margin:0 auto}.fenster-zu{display:none}</style></noscript>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sprung" href="#inhalt">Zum Inhalt</a>

<?php if ( sv_opt( 'banner_an' ) && sv_opt( 'banner_text' ) ) : ?>
<aside class="banner" aria-label="Hinweis zum Umzug">
	<p class="breite"><?php echo sv_banner( sv_opt( 'banner_text' ) ); ?></p>
</aside>
<?php endif; ?>

<header class="kopf breite">
	<a class="kopf-logo" href="<?php echo esc_url( home_url( '/' ) ); ?>">
		<picture>
			<source srcset="<?php echo esc_url( sv_asset( 'img/logo-auf-dunkel.svg' ) ); ?>" media="(prefers-color-scheme: dark)">
			<img src="<?php echo esc_url( sv_asset( 'img/logo.svg' ) ); ?>" width="320" height="49" alt="SmartVersum – Die smarte Energietransparenz, zur Startseite">
		</picture>
	</a>
	<?php if ( sv_opt( 'portal_url' ) ) : ?>
	<a class="kopf-link" href="<?php echo esc_url( sv_opt( 'portal_url' ) ); ?>">Kundenportal</a>
	<?php endif; ?>
</header>
