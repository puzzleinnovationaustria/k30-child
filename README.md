# K30 Child

Child-Theme für K30 · LINHER KOCH auf Basis von **Hello Elementor**.

Enthält nur, was Elementor nicht nativ kann. Gestaltet wird in Elementor über die Globals,
Datenlogik liegt im Plugin `k30-core`. Kein HTML aus dem Designentwurf in Widgets.

## Deploy

Das Repo-Wurzelverzeichnis entspricht dem Theme-Ordner.
Plesk → Git → Bereitstellungspfad `httpdocs/wp-content/themes/k30-child`, Branch `main`.
Voraussetzung: Theme **Hello Elementor** installiert.

## Stand v0.3.0

| Datei | Inhalt |
|---|---|
| `style.css` | Theme-Kopf, Version = Cache-Stempel |
| `screenshot.png` | Vorschaubild unter Design → Themes (1200 × 900) |
| `functions.php` | bindet CSS/JS versioniert ein, setzt die Einblendung früh im `<head>` |
| `assets/css/k30-base.css` | dunkles Farbschema, Fokusrahmen, Markierung, Sprunglink, Einblendanimation |
| `assets/js/k30-reveal.js` | IntersectionObserver für die Einblendung |

## Klassen für Elementor

| Klasse | Wo eintragen | Wirkung |
|---|---|---|
| `k30-reveal` | Element → Erweitert → CSS-Klassen | blendet beim Scrollen ein (20px, 0,75s) |
| `k30-stagger` | Elterncontainer eines Rasters | versetzt die Einblendung der Kinder (0 / 0,09 / 0,18s) |
| `k30-arrow` | Button, Überschrift mit Link, Textlink | hängt ↗ an, für Screenreader unsichtbar |
| `k30-arrow--weit` | zusätzlich zu `k30-arrow` | größerer Abstand zum Pfeil (23px, Kontakt-Button) |
| `k30-parent-link` | Topline-Link zu linher-koch.at | „LINHER KOCH“ (strong) klein, gesperrt, in Textfarbe |
| `k30-header-bar` | Hauptzeile des Headers | Unschärfe hinter der halbtransparenten Leiste |
| `k30-dropdown-links` | Icon-Liste (ohne Icons) im Menü-Dropdown | Innenabstand 12px, Hover-Fläche #242429 |
| `k30-dropdown-links--erster` | zusätzlich | Pfeil ↗ nur am ersten Link |
| `k30-dropdown-links--alle` | zusätzlich | Pfeil ↗ an jedem Link |
| `k30-dropdown-featured` | Überschrift mit Link im Dropdown | Trennlinie oben, `<span>` im Text klein und gedämpft (Preis) |

Im Elementor-Editor und bei „Bewegung reduzieren" ist immer alles sofort sichtbar.
Falls das Skript nicht lädt, schaltet sich die Einblendung nach 3 Sekunden selbst ab.

## Elementor-Systemfarben (Verwendung im CSS)

Primär = Signal `#d0ba85` · Sekundär = Grund `#08080a` · Text = Text `#f4f3f1` · Akzent = Signal hell `#decba0`

## Versionierung

Jede Lieferung erhöht `Version` in `style.css`.
