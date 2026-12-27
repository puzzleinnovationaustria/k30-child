/*
 * K30 Child – Cookie-Einstellungen
 *
 * Jeder Link auf #cookie-einstellungen (Footer, Datenschutzseite) öffnet den Banner von
 * Complianz wieder, ohne die bisherige Auswahl zu löschen. Complianz hat dafür nur den
 * Reiter am unteren Rand, der am Handy fehlt und bei uns ausgeblendet ist.
 */
(function () {
	'use strict';

	function oeffnen() {
		var knopf = document.querySelector('#cmplz-manage-consent .cmplz-manage-consent');
		if (!knopf) { return false; }
		knopf.click();
		return true;
	}

	document.addEventListener('click', function (e) {
		var link = e.target.closest && e.target.closest('a[href$="#cookie-einstellungen"]');
		if (link && oeffnen()) { e.preventDefault(); }
	});

	// Direkt aufgerufene Adresse, z. B. aus einem neuen Tab: warten, bis Complianz bereit ist
	if (location.hash === '#cookie-einstellungen') {
		window.addEventListener('load', function () { window.setTimeout(oeffnen, 800); });
	}
})();
