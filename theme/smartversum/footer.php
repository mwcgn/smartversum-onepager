<?php defined( 'ABSPATH' ) || exit; ?>
<footer class="fuss">
	<div class="breite fuss-innen">
		<img src="<?php echo esc_url( sv_asset( 'img/logo-weiss.svg' ) ); ?>" width="185" height="20" alt="SmartVersum">
		<nav aria-label="Rechtliches">
			<a href="#impressum" data-fenster="impressum">Impressum</a>
			<a href="#datenschutz" data-fenster="datenschutz">Datenschutz</a>
		</nav>
		<p>© <?php echo esc_html( gmdate( 'Y' ) ); ?> SmartVersum Gruppe</p>
	</div>
</footer>

<dialog class="fenster" id="impressum" aria-labelledby="impressum-titel">
	<?php get_template_part( 'template-parts/impressum' ); ?>
</dialog>
<dialog class="fenster" id="datenschutz" aria-labelledby="datenschutz-titel">
	<?php get_template_part( 'template-parts/datenschutz' ); ?>
</dialog>

<?php wp_footer(); ?>
</body>
</html>
