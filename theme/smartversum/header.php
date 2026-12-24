<?php defined( 'ABSPATH' ) || exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<meta name="color-scheme" content="light dark">
	<meta name="theme-color" content="#c40d2e">
	<meta name="description" content="Messdienstleister aus Köln für die Heizkosten- und Nebenkostenabrechnung.">
	<link rel="preload" href="<?php echo esc_url( sv_asset( 'fonts/hanken-grotesk-latin.woff2' ) ); ?>" as="font" type="font/woff2" crossorigin>
	<?php wp_head(); ?>
	<noscript><style>dialog.fenster{display:block;position:static;margin:0 auto}.fenster-zu{display:none}</style></noscript>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<a class="sprung" href="#inhalt">Zum Inhalt</a>

<?php if ( sv_opt( 'banner_an' ) && sv_opt( 'banner_text' ) ) : ?>
<aside class="banner" aria-label="Hinweis zum Umzug">
	<p class="breite"><?php echo preg_replace( '/\S+-\S+/u', '<span class="ganz">$0</span>', esc_html( sv_opt( 'banner_text' ) ) ); // Straßennamen nicht am Bindestrich trennen ?></p>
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
