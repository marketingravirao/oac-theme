/**
 * Journal posts: a long Method & Sources block opens folded, with a "Read more" button.
 * Without JavaScript the block is shown in full.
 */
(() => {
	const FOLDED = 260;
	document.querySelectorAll('[data-jr-fold]').forEach((fold) => {
		const body = fold.querySelector('.jr-fold__body');
		const toggle = fold.querySelector('.jr-fold__toggle');
		if (!body || !toggle || body.scrollHeight <= FOLDED + 80) return;
		const set = (open) => {
			fold.classList.toggle('jr-fold--closed', !open);
			toggle.setAttribute('aria-expanded', String(open));
			toggle.textContent = open ? 'Show less' : 'Read more';
		};
		set(false);
		toggle.hidden = false;
		toggle.addEventListener('click', () => {
			const open = fold.classList.contains('jr-fold--closed');
			set(open);
			if (!open) fold.scrollIntoView({ block: 'nearest' });
		});
	});
})();
