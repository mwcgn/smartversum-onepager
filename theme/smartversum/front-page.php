<?php defined( 'ABSPATH' ) || exit; ?>
<?php get_header(); ?>

<main id="inhalt">
	<section class="start breite">
		<h1><?php echo esc_html( sv_opt( 'titel' ) ); ?></h1>
		<p class="slogan"><?php echo esc_html( sv_opt( 'slogan' ) ); ?></p>
		<div class="skala" aria-hidden="true"></div>
		<?php if ( sv_opt( 'website_info' ) ) : ?>
		<p class="info"><?php echo esc_html( sv_opt( 'website_info' ) ); ?></p>
		<?php endif; ?>
	</section>

	<section class="abschnitt breite" id="unternehmen">
		<h2>Unternehmen</h2>
		<p><?php echo esc_html( sv_opt( 'unternehmen' ) ); ?></p>
	</section>

	<section class="abschnitt breite" id="kosten-melden">
		<h2>Kosten melden</h2>
		<div>
			<?php if ( sv_opt( 'portal_url' ) ) : ?>
			<p>Als Kunde melden Sie die Kosten Ihrer Liegenschaft online im Kundenportal.</p>
			<a class="knopf" href="<?php echo esc_url( sv_opt( 'portal_url' ) ); ?>">Zum Kundenportal</a>
			<?php else : ?>
			<p>Als Kunde melden Sie die Kosten Ihrer Liegenschaft online im Kundenportal. Den Link zur Anmeldung finden Sie in Kürze hier.</p>
			<?php endif; ?>
		</div>
	</section>

	<section class="abschnitt breite" id="kontakt">
		<h2>Kontakt</h2>
		<div class="kontakt">
			<address>
				SmartVersum Gruppe<br>
				Albin-Köbis-Str. 6<br>
				51147 Köln
			</address>
			<p>
				<a href="<?php echo esc_attr( sv_tel_link() ); ?>"><?php echo esc_html( sv_opt( 'telefon' ) ); ?></a><br>
				<a href="mailto:<?php echo esc_attr( sv_opt( 'email' ) ); ?>"><?php echo esc_html( sv_opt( 'email' ) ); ?></a>
			</p>
		</div>
	</section>
</main>

<?php get_footer(); ?>
