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

	/* Fehlerseite: Stile der drei Wege schon im <head>, sonst springt die Seite beim Laden */
	if ( is_404() && wp_style_is( 'k30-startseite', 'registered' ) ) {
		wp_enqueue_style( 'k30-startseite' );
	}

	/* Links auf #cookie-einstellungen öffnen den Cookie-Banner */
	wp_enqueue_script(
		'k30-cookies',
		$uri . '/assets/js/k30-cookies.js',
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

/**
 * Schnellaktionen unten am Handy (Entwurf: .mobile-quick), sichtbar bis 680 px.
 *
 * Vier feste Wege: Fahrzeuge, Auto verkaufen, Wunschauto, Kontakt.
 * Die Leiste wird hier ausgegeben, damit sie auf jeder Seite gleich ist und ohne
 * JavaScript funktioniert. Gestaltung in assets/css/k30-base.css (.k30-quick).
 * Symbole als SVG statt Sonderzeichen: Sonderzeichen sehen auf jedem Handy anders
 * aus (iPhone zeigt ✉ als buntes Emoji).
 */
function k30_child_quick_actions(): void {
	if ( is_admin() ) {
		return;
	}

	$icons = array(
		'fahrzeuge' => '<rect x="3.5" y="3.5" width="17" height="17" rx="1"/><path d="M3.5 9h17M3.5 14.5h17"/>',
		'verkaufen' => '<path d="M7 17 17 7M9 7h8v8"/>',
		'wunschauto' => '<circle cx="10.5" cy="10.5" r="6"/><path d="m15 15 5.5 5.5"/>',
		'kontakt'   => '<rect x="3" y="5.5" width="18" height="13" rx="1"/><path d="m3.5 6.5 8.5 6.5 8.5-6.5"/>',
	);

	$actions = array(
		array( 'fahrzeuge', 'Fahrzeuge', '/fahrzeuge/' ),
		array( 'verkaufen', 'Verkaufen', '/auto-verkaufen/' ),
		array( 'wunschauto', 'Wunschauto', '/wunschauto/' ),
		array( 'kontakt', 'Kontakt', '/kontakt/' ),
	);

	$request = isset( $_SERVER['REQUEST_URI'] ) ? sanitize_text_field( wp_unslash( $_SERVER['REQUEST_URI'] ) ) : '/';
	$current = trailingslashit( (string) wp_parse_url( $request, PHP_URL_PATH ) );

	echo '<nav class="k30-quick" aria-label="Schnellaktionen">';
	foreach ( $actions as $action ) {
		list( $key, $label, $path ) = $action;
		$url  = home_url( $path );
		$aria = trailingslashit( (string) wp_parse_url( $url, PHP_URL_PATH ) ) === $current ? ' aria-current="page"' : '';
		printf(
			'<a href="%1$s"%2$s><svg aria-hidden="true" focusable="false" viewBox="0 0 24 24" width="21" height="21" fill="none" stroke="currentColor" stroke-width="1.5" stroke-linecap="round" stroke-linejoin="round">%3$s</svg>%4$s</a>',
			esc_url( $url ),
			$aria, // fester Wert, kein Nutzereingang
			$icons[ $key ], // feste SVG-Pfade aus diesem Theme
			esc_html( $label )
		);
	}
	echo '</nav>';
}
add_action( 'wp_footer', 'k30_child_quick_actions', 5 );

/**
 * Hauptbereich für Screenreader und den Link „Zum Inhalt springen“ (#content).
 *
 * Hello Elementor hat <main> nur in den eigenen Vorlagen. Seiten in voller Breite und
 * Vorlagen aus dem Theme Builder kommen ohne aus, der Sprunglink liefe dort ins Leere.
 * Gezählt wird, weil eine Theme-Builder-Vorlage auch in einer Seite voller Breite stecken kann.
 */
function k30_child_main_auf(): void {
	global $k30_main_tiefe;
	$k30_main_tiefe = (int) $k30_main_tiefe + 1;
	if ( 1 === $k30_main_tiefe ) {
		echo '<main id="content" class="k30-main" tabindex="-1">';
	}
}

function k30_child_main_zu(): void {
	global $k30_main_tiefe;
	$k30_main_tiefe = (int) $k30_main_tiefe - 1;
	if ( 0 === $k30_main_tiefe ) {
		echo '</main>';
	}
}
foreach ( array( 'elementor/page_templates/header-footer/', 'elementor/theme/' ) as $k30_ort ) {
	$k30_theme = 'elementor/theme/' === $k30_ort;
	add_action( $k30_ort . ( $k30_theme ? 'before_do_single' : 'before_content' ), 'k30_child_main_auf', 1 );
	add_action( $k30_ort . ( $k30_theme ? 'after_do_single' : 'after_content' ), 'k30_child_main_zu', 99 );
}
unset( $k30_ort, $k30_theme );

/**
 * Loop Grid von Elementor: Der Container ist als Liste ausgezeichnet, die Einträge aber nicht
 * als Listenpunkte. Screenreader sagen dann eine leere Liste an.
 *
 * @param string $html   Ausgabe des Widgets.
 * @param object $widget Elementor-Widget.
 */
function k30_child_loop_liste( $html, $widget ) {
	if ( ! is_string( $html ) || 'loop-grid' !== $widget->get_name() || ! str_contains( $html, 'role="list"' ) ) {
		return $html;
	}

	$neu = preg_replace_callback(
		'/<(?:div|article|section|li)\b[^>]*\bclass="[^"]*(?<![\w-])e-loop-item(?![\w-])[^"]*"[^>]*>/',
		static fn( $t ) => preg_match( '/\srole=/', $t[0] ) ? $t[0] : substr( $t[0], 0, -1 ) . ' role="listitem">',
		$html,
		-1,
		$anzahl
	);

	// Keine Einträge erkannt: lieber keine Liste als eine kaputte
	return null !== $neu && $anzahl ? $neu : str_replace( ' role="list"', '', $html );
}
add_filter( 'elementor/widget/render_content', 'k30_child_loop_liste', 20, 2 );

