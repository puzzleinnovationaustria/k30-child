<?php
/**
 * Fehlerseite „Nicht gefunden“ (Roadmap 6.3a). Ersetzt template-parts/404.php von Hello Elementor.
 *
 * Gibt es im Theme Builder von Elementor eine Vorlage für 404, hat diese Vorrang.
 * Seitenkopf und die drei Wege kommen aus K30 Core, dieselben wie auf der Startseite.
 *
 * @package K30_Child
 */

defined( 'ABSPATH' ) || exit;

$telefon = function_exists( 'k30_kontakt' ) && '' !== k30_kontakt( 'telefon' ) ? do_shortcode( '[k30_kontakt feld="telefon"]' ) : '';
?>
<main id="content" class="k30-fehler" tabindex="-1">
	<div class="k30-fehler__kopf">
		<?php if ( shortcode_exists( 'k30_seitenkopf' ) ) : ?>
			<?php echo do_shortcode( '[k30_seitenkopf eyebrow="Seite nicht gefunden" h1="Falsch abgebogen? | Wir helfen dir weiter." text="Diese Adresse gibt es nicht oder nicht mehr. Vielleicht hat sich ein Tippfehler eingeschlichen."]' ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
		<?php else : ?>
			<h1>Seite nicht gefunden.</h1>
		<?php endif; ?>
		<ul class="k30-fehler__links">
			<li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Zur Startseite</a></li>
			<li><a href="<?php echo esc_url( home_url( '/service/' ) ); ?>">Service und Werkstatt</a></li>
			<li><a href="<?php echo esc_url( home_url( '/kontakt/' ) ); ?>">Kontakt</a></li>
			<?php if ( '' !== $telefon ) : ?>
				<li><?php echo $telefon; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped -- Shortcode aus K30 Core ?></li>
			<?php endif; ?>
		</ul>
	</div>
	<?php echo shortcode_exists( 'k30_wege' ) ? do_shortcode( '[k30_wege]' ) : ''; // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
</main>
