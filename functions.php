<?php
/**
 * K30 Child – Theme-Funktionen.
 *
 * Grundsatz: Hier steht nur Darstellung, die Elementor nicht nativ kann.
 * Datenlogik gehört ins Plugin k30-core.
 *
 * @package K30_Child
 */

defined( 'ABSPATH' ) || exit;

/**
 * Versionsnummer aus style.css. Dient als Cache-Stempel (?ver=) für CSS und JS:
 * bei jeder Lieferung in style.css erhöhen, dann laden Browser die neue Fassung.
 */
function k30_child_version(): string {
	return (string) wp_get_theme( get_stylesheet() )->get( 'Version' );
}

/**
 * Basis-CSS und Einblend-Skript einbinden.
 */
function k30_child_assets(): void {
	$uri = get_stylesheet_directory_uri();
	$ver = k30_child_version();

	wp_enqueue_style( 'k30-base', $uri . '/assets/css/k30-base.css', array(), $ver );

	wp_enqueue_script(
		'k30-reveal',
		$uri . '/assets/js/k30-reveal.js',
		array(),
		$ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);

	/* Mobilmenü: erzeugt bis 960 px Menü-Knopf und Mobilmenü aus dem Desktop-Menü */
	wp_enqueue_script(
		'k30-menu',
		$uri . '/assets/js/k30-menu.js',
		array(),
		$ver,
		array(
			'in_footer' => true,
			'strategy'  => 'defer',
		)
	);
}
add_action( 'wp_enqueue_scripts', 'k30_child_assets', 20 );

/**
 * Einblendung früh aktivieren, damit nichts kurz sichtbar ist und dann verschwindet.
 *
 * Läuft im <head>, bevor Inhalte gezeichnet werden. Bedingungen wie im Entwurf:
 * nur mit IntersectionObserver und nur ohne „Bewegung reduzieren".
 * Sicherheitsnetz: Meldet sich k30-reveal.js nicht binnen 3 Sekunden
 * (Skript blockiert, Fehler), wird die Einblendung wieder abgeschaltet
 * und alle Inhalte sind sichtbar.
 */
function k30_child_reveal_flag(): void {
	?>
	<script>
	(function (d, w) {
		if (!('IntersectionObserver' in w) || w.matchMedia('(prefers-reduced-motion: reduce)').matches) { return; }
		d.documentElement.classList.add('k30-has-reveal');
		w.setTimeout(function () {
			if (!w.k30RevealReady) { d.documentElement.classList.remove('k30-has-reveal'); }
		}, 3000);
	})(document, window);
	</script>
	<?php
}
add_action( 'wp_head', 'k30_child_reveal_flag', 1 );
