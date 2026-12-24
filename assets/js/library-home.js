/**
 * Knowledge Library home: All Articles search, sort and filters (design v9).
 * Cards are rendered on the server; this only shows, hides and orders them.
 * /knowledge-library/#<topic> (old links) switches on that topic filter.
 */
(function () {
	'use strict';
	var grid = document.querySelector('.lx-all');
	if (!grid) return;
	var f = { topic: '', level: '', access: '', q: '' };
	var sort = 'new';
	var cards = [].slice.call(grid.children);
	var count = document.querySelector('.lx-count');
	var none = document.querySelector('.lx-none');
	var input = document.querySelector('.lx-search input');
	var select = document.querySelector('.lx-sort select');
	var chips = [].slice.call(document.querySelectorAll('.lx-chip'));

	function has(list, value) {
		return (' ' + (list || '') + ' ').indexOf(' ' + value + ' ') > -1;
	}

	function run() {
		var n = 0;
		var q = f.q.toLowerCase().trim();
		cards.forEach(function (c) {
			var ok = (!f.topic || has(c.dataset.topic, f.topic)) &&
				(!f.level || has(c.dataset.level, f.level)) &&
				(!f.access || c.dataset.access === f.access) &&
				(!q || (c.dataset.title + ' ' + c.dataset.terms + ' ' + c.textContent).toLowerCase().indexOf(q) > -1);
			c.hidden = !ok;
			if (ok) n++;
		});
		cards.slice().sort(function (a, b) {
			return sort === 'az' ? a.dataset.title.localeCompare(b.dataset.title) : b.dataset.order - a.dataset.order;
		}).forEach(function (c) { grid.appendChild(c); });
		if (count) count.textContent = n + (n === 1 ? ' article' : ' articles');
		if (none) none.hidden = n > 0;
		chips.forEach(function (b) {
			var on = f[b.dataset.f] === b.dataset.v;
			b.classList.toggle('on', on);
			b.setAttribute('aria-pressed', on ? 'true' : 'false');
		});
	}

	chips.forEach(function (b) {
		b.addEventListener('click', function () { f[b.dataset.f] = b.dataset.v; run(); });
	});
	if (input) input.addEventListener('input', function () { f.q = input.value; run(); });
	if (select) select.addEventListener('change', function () { sort = select.value; run(); });

	function fromHash() {
		var h = decodeURIComponent(location.hash.slice(1));
		if (!h) return;
		var chip = chips.filter(function (b) { return b.dataset.f === 'topic' && b.dataset.v === h; })[0];
		if (chip) {
			f.topic = h;
			run();
			document.getElementById('all').scrollIntoView();
		}
	}

	run();
	fromHash();
	window.addEventListener('hashchange', fromHash);
})();
