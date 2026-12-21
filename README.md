# K30 Child

Child-Theme für K30 · LINHER KOCH auf Basis von **Hello Elementor**.

Enthält nur, was Elementor nicht nativ kann. Gestaltet wird in Elementor über die Globals,
Datenlogik liegt im Plugin `k30-core`. Kein HTML aus dem Designentwurf in Widgets.

## Deploy

Das Repo-Wurzelverzeichnis entspricht dem Theme-Ordner.
Plesk → Git → Bereitstellungspfad `httpdocs/wp-content/themes/k30-child`, Branch `main`.
Voraussetzung: Theme **Hello Elementor** installiert.

## Stand v0.5.3

| Datei | Inhalt |
|---|---|
| `style.css` | Theme-Kopf, Version = Cache-Stempel |
| `screenshot.png` | Vorschaubild unter Design → Themes (1200 × 900) |
| `functions.php` | bindet CSS/JS versioniert ein, setzt die Einblendung früh im `<head>` |
| `assets/css/k30-base.css` | dunkles Farbschema, Fokusrahmen, Markierung, Sprunglink, Einblendanimation |
| `assets/js/k30-reveal.js` | IntersectionObserver für die Einblendung |
| `assets/js/k30-menu.js` | Mobilmenü bis 960 px: Menü-Knopf und aufklappbares Menü, erzeugt aus dem Desktop-Menü |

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
| `k30-footer-links` | Icon-Liste (ohne Icons) im Footer | Pfeil ↗ hinter Links, die in neuem Fenster öffnen |
| `k30-footer-bottom` | Container Unterzeile im Footer | Copyright und Rechtslinks an der Grundlinie ausgerichtet |

## Mobilmenü (ab v0.4.0)

Bis 960 px setzt `k30-menu.js` einen Menü-Knopf rechts in die Hauptzeile (`k30-header-bar`) und klappt darunter das Mobilmenü auf. Das Mobilmenü wird aus dem Desktop-Menü erzeugt, in Elementor ist dafür nichts zu bauen:

- Menüpunkt mit Dropdown → aufklappbare Gruppe mit allen Links des Dropdowns (Pfeile wie am Desktop)
- Menüpunkt ohne Dropdown → einfacher Link
- Button in der Navigation (Kontakt) → letzter Eintrag mit Rahmen
- Überschriften ohne Link im Dropdown entfallen mobil

Änderungen am Menü also nur im Desktop-Menü vornehmen. Findet das Skript das Menü-Widget nicht, erscheint in der Browser-Konsole `[K30] Mobilmenü: …`.

## Schnellaktionen unten (ab v0.4.2)

Bis 680 px zeigt jede Seite unten eine feste Leiste mit Fahrzeuge (`/fahrzeuge/`), Verkaufen (`/auto-verkaufen/`), Wunschauto (`/wunschauto/`) und Kontakt (`/kontakt/`). Ausgabe über `functions.php` (`k30_child_quick_actions`), die aktuelle Seite ist in Signal hell markiert. Der Seiteninhalt bekommt unten 65 px Abstand, damit die Leiste nichts verdeckt. Der Footer braucht deshalb keinen eigenen Zusatzabstand.

## Logo im Header (ab v0.4.1)

Die Logobreite in der Hauptzeile setzt das Theme fest: 172 px, Tablet 142 px, Mobil 128 px (wie im Entwurf). Die Breitenwerte im Site-Logo-Widget wirken dort nicht. Die Hauptzeile liegt auf Ebene 40 über allen Inhalten, damit das Mobilmenü nichts durchscheinen lässt.

Im Elementor-Editor und bei „Bewegung reduzieren" ist immer alles sofort sichtbar.
Falls das Skript nicht lädt, schaltet sich die Einblendung nach 3 Sekunden selbst ab.

## Elementor-Systemfarben (Verwendung im CSS)

Primär = Signal `#d0ba85` · Sekundär = Grund `#08080a` · Text = Text `#f4f3f1` · Akzent = Signal hell `#decba0`

## Versionierung

Jede Lieferung erhöht `Version` in `style.css`.
