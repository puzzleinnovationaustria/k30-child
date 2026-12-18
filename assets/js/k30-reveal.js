/*
 * K30 Child – Einblendanimation
 *
 * Blendet Elemente mit der Klasse k30-reveal ein, sobald sie ins Bild kommen.
 * Werte wie im freigegebenen Entwurf (rootMargin -8 %, threshold 0.08).
 * Aktiv nur, wenn functions.php im <head> die Klasse k30-has-reveal gesetzt hat.
 */
(function () {
	'use strict';

	var root = document.documentElement;

	window.k30RevealReady = true;

	if (!root.classList.contains('k30-has-reveal')) {
		return;
	}

	var observer = new IntersectionObserver(function (entries) {
		entries.forEach(function (entry) {
			if (entry.isIntersecting) {
				entry.target.classList.add('is-visible');
				observer.unobserve(entry.target);
			}
		});
	}, { rootMargin: '0px 0px -8% 0px', threshold: 0.08 });

	function observeAll() {
		document.querySelectorAll('.k30-reveal:not(.is-visible)').forEach(function (element) {
			observer.observe(element);
		});
	}

	observeAll();

	/* Nachgeladene Inhalte, z. B. Loop Grid nach Filterwechsel */
	document.addEventListener('k30:content-updated', observeAll);
})();
