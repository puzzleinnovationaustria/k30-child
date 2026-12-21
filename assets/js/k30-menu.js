/*
 * K30 Child – Mobilmenü (Entwurf: .mobile-menu-toggle und #mobile-menu)
 *
 * Bis 960 px (Elementor-Breakpoint Tablet) ist die Navigation im Header
 * ausgeblendet. Dieses Skript setzt dann einen Menü-Knopf rechts in die
 * Hauptzeile (Container-Klasse k30-header-bar) und klappt darunter das
 * Mobilmenü auf.
 *
 * Das Mobilmenü wird aus dem Desktop-Menü (Widget „Menü“) erzeugt, genau
 * wie im Entwurf. Gepflegt wird also nur das Desktop-Menü in Elementor:
 *   - Menüpunkt mit Dropdown  → aufklappbare Gruppe mit allen Links des Dropdowns
 *   - Menüpunkt ohne Dropdown → einfacher Link
 *   - Button in der Navigation (Kontakt) → letzter Eintrag als Rahmen-Button
 * Überschriften ohne Link im Dropdown (z. B. „FÜR ALLE MARKEN“) entfallen mobil.
 */
(function () {
	'use strict';

	var MENU_ID = 'k30-mobile-menu';
	var DESKTOP = '(min-width: 961px)';

	function text(node) {
		return node ? node.textContent.replace(/\s+/g, ' ').trim() : '';
	}

	function samePage(href) {
		try {
			var url = new URL(href, window.location.href);
			var strip = function (path) { return path.replace(/\/+$/, ''); };
			return url.origin === window.location.origin && strip(url.pathname) === strip(window.location.pathname) && !url.hash;
		} catch (e) {
			return false;
		}
	}

	/* Neuen Link nach dem Vorbild eines Links aus dem Desktop-Menü bauen. */
	function copyLink(source, arrow) {
		var link = document.createElement('a');
		link.href = source.getAttribute('href');
		if (source.target) { link.target = source.target; }
		if (source.rel) { link.rel = source.rel; }

		var listText = source.querySelector('.elementor-icon-list-text');
		if (listText) {
			link.textContent = text(listText);
		} else {
			/* Überschrift mit Link: Kindknoten übernehmen, damit <span>299 € / Monat</span> erhalten bleibt */
			Array.prototype.forEach.call(source.childNodes, function (child) {
				link.appendChild(child.cloneNode(true));
			});
		}

		if (arrow) { link.classList.add('k30-mobile-menu__arrow'); }
		if (samePage(link.href)) { link.setAttribute('aria-current', 'page'); }
		return link;
	}

	/* Links eines Dropdowns in Reihenfolge, mit Pfeil wie am Desktop. */
	function dropdownLinks(content) {
		var result = [];
		content.querySelectorAll('a[href]').forEach(function (source) {
			var list = source.closest('.k30-dropdown-links');
			var arrow = false;
			if (list) {
				var items = list.querySelectorAll('.elementor-icon-list-item');
				var isFirst = items.length && items[0].contains(source);
				arrow = list.classList.contains('k30-dropdown-links--alle') ||
					(list.classList.contains('k30-dropdown-links--erster') && isFirst);
			}
			result.push(copyLink(source, arrow));
		});
		return result;
	}

	function buildMenu(menuWidget, bar) {
		var nav = document.createElement('nav');
		nav.id = MENU_ID;
		nav.className = 'k30-mobile-menu';
		nav.setAttribute('aria-label', 'Mobile Hauptnavigation');
		nav.hidden = true;

		var items = Array.prototype.filter.call(menuWidget.querySelectorAll('.e-n-menu-item'), function (item) {
			return item.parentElement && item.parentElement.closest('.e-n-menu') === menuWidget;
		});

		items.forEach(function (item) {
			var title = text(item.querySelector('.e-n-menu-title-text'));
			var titleLink = item.querySelector('.e-n-menu-title a[href]');
			var content = item.querySelector('.e-n-menu-content');

			if (!content) {
				var toggle = item.querySelector('[aria-controls]');
				content = toggle ? document.getElementById(toggle.getAttribute('aria-controls')) : null;
			}

			var links = content ? dropdownLinks(content) : [];

			if (links.length) {
				var group = document.createElement('details');
				var summary = document.createElement('summary');
				summary.textContent = title;
				group.appendChild(summary);
				links.forEach(function (link) { group.appendChild(link); });
				nav.appendChild(group);
			} else if (titleLink) {
				nav.appendChild(copyLink(titleLink, false));
			}
		});

		/* Button in der Navigation (Kontakt) als letzter Eintrag */
		var buttons = Array.prototype.filter.call(bar.querySelectorAll('.elementor-widget-button a[href]'), function (button) {
			return !button.closest('.e-n-menu');
		});
		var button = buttons[buttons.length - 1];
		if (button) {
			var contact = document.createElement('a');
			contact.href = button.getAttribute('href');
			contact.className = 'k30-mobile-menu__button';
			contact.textContent = text(button.querySelector('.elementor-button-text') || button);
			if (button.closest('.k30-arrow')) { contact.classList.add('k30-mobile-menu__arrow'); }
			if (samePage(contact.href)) { contact.setAttribute('aria-current', 'page'); }
			nav.appendChild(contact);
		}

		return nav.children.length ? nav : null;
	}

	function buildToggle() {
		var toggle = document.createElement('button');
		toggle.type = 'button';
		toggle.className = 'k30-menu-toggle';
		toggle.setAttribute('aria-controls', MENU_ID);
		toggle.setAttribute('aria-expanded', 'false');
		toggle.setAttribute('aria-label', 'Menü öffnen');
		toggle.innerHTML = '<span></span><span></span>';
		return toggle;
	}

	function init() {
		if (document.body.classList.contains('elementor-editor-active') || document.getElementById(MENU_ID)) {
			return;
		}

		var bar = document.querySelector('.k30-header-bar:not(.elementor-sticky__spacer)');
		var menuWidget = bar ? bar.querySelector('.e-n-menu') : null;

		if (!menuWidget) {
			if (window.console) { window.console.warn('[K30] Mobilmenü: Menü-Widget in .k30-header-bar nicht gefunden.'); }
			return;
		}

		var nav = buildMenu(menuWidget, bar);
		if (!nav) {
			if (window.console) { window.console.warn('[K30] Mobilmenü: keine Menüpunkte gefunden.'); }
			return;
		}

		var toggle = buildToggle();
		var row = bar.querySelector(':scope > .e-con-inner') || bar;
		row.appendChild(toggle);
		bar.appendChild(nav);

		function setOpen(open, returnFocus) {
			nav.hidden = !open;
			toggle.setAttribute('aria-expanded', String(open));
			toggle.setAttribute('aria-label', open ? 'Menü schließen' : 'Menü öffnen');
			if (!open && returnFocus) { toggle.focus(); }
		}

		toggle.addEventListener('click', function () {
			setOpen(nav.hidden, false);
		});

		/* Link angetippt (wichtig bei Sprungzielen auf derselben Seite) */
		nav.addEventListener('click', function (event) {
			if (event.target.closest('a')) { setOpen(false, false); }
		});

		/* Escape schließt und setzt den Fokus zurück auf den Knopf */
		document.addEventListener('keydown', function (event) {
			if (event.key === 'Escape' && !nav.hidden) { setOpen(false, true); }
		});

		/* Fenster breiter als Tablet: Menü zu */
		var desktop = window.matchMedia(DESKTOP);
		var onChange = function (query) { if (query.matches) { setOpen(false, false); } };
		if (desktop.addEventListener) { desktop.addEventListener('change', onChange); } else if (desktop.addListener) { desktop.addListener(onChange); }
	}

	if (document.readyState === 'loading') {
		document.addEventListener('DOMContentLoaded', init);
	} else {
		init();
	}
})();
