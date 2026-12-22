<div class="fenster-kopf">
	<h2 id="impressum-titel">Impressum</h2>
	<button type="button" class="fenster-zu">Schließen</button>
</div>
<div class="fenster-text">
	<p>Angaben gemäß §&nbsp;5 Digitale-Dienste-Gesetz (DDG)</p>

	<h3>Gemeinsame Anbieter des Internetauftritts</h3>
	<p>Dieser Internetauftritt wird gemeinschaftlich von den nachfolgend aufgeführten Unternehmen betrieben. Beide Gesellschaften sind gleichberechtigte Anbieter und treten im Rahmen ihrer geschäftlichen Tätigkeit gemeinsam auf.</p>

	<div class="firmen">
<?php
$sv_firmen = array(
	array( 'SmartVersum Köln GmbH', 'HRB 46255', 'DE121982396' ),
	array( 'SmartVersum Hoch GmbH', 'HRB 96918', 'DE815564171' ),
);
foreach ( $sv_firmen as $sv_firma ) :
	?>
		<section>
			<h3><?php echo esc_html( $sv_firma[0] ); ?></h3>
			<p>Albin-Köbis-Str. 6<br>51147 Köln</p>
			<p>Vertreten durch die Geschäftsführerin:<br>Ute Jonath</p>
			<p>Telefon: <a href="<?php echo esc_attr( sv_tel_link() ); ?>"><?php echo esc_html( sv_opt( 'telefon' ) ); ?></a><br>
			E-Mail: <a href="mailto:<?php echo esc_attr( sv_opt( 'email' ) ); ?>"><?php echo esc_html( sv_opt( 'email' ) ); ?></a></p>
			<p>Eintragung im Handelsregister<br>
			Registergericht: Amtsgericht Köln<br>
			Registernummer: <?php echo esc_html( $sv_firma[1] ); ?></p>
			<p>Umsatzsteuer-Identifikationsnummer gemäß §&nbsp;27a Umsatzsteuergesetz:<br><?php echo esc_html( $sv_firma[2] ); ?></p>
		</section>
<?php endforeach; ?>
	</div>

	<h3>Gemeinsamer geschäftlicher Auftritt</h3>
	<p>Die oben genannten Gesellschaften betreiben den Geschäftsbetrieb im Rahmen ihrer jeweiligen unternehmerischen Tätigkeit gleichberechtigt. Beide Unternehmen sind eigenständige juristische Personen.</p>

	<h3>Verantwortlich für den Inhalt nach §&nbsp;18 Abs. 2 MStV</h3>
	<p>Ute Jonath<br>Albin-Köbis-Str. 6<br>51147 Köln</p>

	<h3>Haftung für Inhalte</h3>
	<p>Die Inhalte dieser Internetseite wurden mit größtmöglicher Sorgfalt erstellt. Für die Richtigkeit, Vollständigkeit und Aktualität der bereitgestellten Inhalte wird jedoch keine Gewähr übernommen.</p>

	<h3>Haftung für externe Links</h3>
	<p>Diese Internetseite enthält gegebenenfalls Verlinkungen zu externen Webseiten Dritter, auf deren Inhalte kein Einfluss besteht. Für diese fremden Inhalte wird daher keine Gewähr übernommen. Für die Inhalte der verlinkten Seiten sind ausschließlich deren jeweilige Betreiber verantwortlich.</p>

	<h3>Urheberrecht</h3>
	<p>Die auf dieser Internetseite veröffentlichten Inhalte und Werke unterliegen dem deutschen Urheberrecht. Jede Verwertung außerhalb der Grenzen des Urheberrechts bedarf der vorherigen schriftlichen Zustimmung der jeweiligen Rechteinhaber.</p>
</div>
