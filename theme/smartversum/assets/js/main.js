// Öffnet Impressum und Datenschutz als Fenster. #impressum und #datenschutz funktionieren auch als Direktlink.
(function () {
	var fenster = document.querySelectorAll('dialog.fenster');

	function ausAdresse() {
		var id = location.hash.slice(1);
		fenster.forEach(function (d) {
			if (d.id === id && !d.open) { d.showModal(); d.scrollTop = 0; }
			if (d.id !== id && d.open) { d.close(); }
		});
	}

	fenster.forEach(function (d) {
		d.querySelector('.fenster-zu').addEventListener('click', function () { d.close(); });
		d.addEventListener('click', function (e) { if (e.target === d) { d.close(); } });
		d.addEventListener('close', function () {
			if (location.hash === '#' + d.id) {
				history.replaceState(null, '', location.pathname + location.search);
			}
		});
	});

	// Per Klick geöffnet, damit die Seite dahinter nicht springt.
	document.querySelectorAll('[data-fenster]').forEach(function (a) {
		a.addEventListener('click', function (e) {
			e.preventDefault();
			var d = document.getElementById(a.dataset.fenster);
			history.replaceState(null, '', '#' + d.id);
			d.showModal();
			d.scrollTop = 0;
		});
	});

	window.addEventListener('hashchange', ausAdresse);
	ausAdresse();
})();
