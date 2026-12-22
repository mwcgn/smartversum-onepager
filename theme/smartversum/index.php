<?php
// Einfache Ansicht für alle weiteren Seiten, falls später welche angelegt werden.
defined( 'ABSPATH' ) || exit;

get_header();
?>
<main id="inhalt" class="seite breite">
	<?php if ( have_posts() ) : ?>
		<?php while ( have_posts() ) : the_post(); ?>
		<article>
			<h1><?php the_title(); ?></h1>
			<?php the_content(); ?>
		</article>
		<?php endwhile; ?>
	<?php else : ?>
		<h1>Seite nicht gefunden</h1>
		<p><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Zur Startseite</a></p>
	<?php endif; ?>
</main>
<?php get_footer(); ?>
