(() => {
	const toggle = document.querySelector('.site-header .menu-toggle');
	const dialog = document.getElementById('mobile-menu');
	const nav = document.getElementById('main-menu');
	if (!toggle || !dialog || !nav) return;

	const mobile = window.matchMedia('(max-width: 1024px)');
	const branches = [];
	for (const item of nav.querySelectorAll('.menu-item-has-children')) {
		const link = item.querySelector(':scope > a');
		const list = item.querySelector(':scope > .sub-menu');
		if (!link || !list) continue;

		list.id ||= 'primary-submenu-' + (branches.length + 1);
		const button = document.createElement('button');
		button.type = 'button';
		button.className = 'submenu-toggle';
		button.textContent = link.textContent.trim();
		button.setAttribute('aria-controls', list.id);
		const overview = document.createElement('li');
		overview.className = 'submenu-overview';
		const hasPage = link.hasAttribute('href') && !['', '#'].includes(link.getAttribute('href'));

		if (hasPage) {
			const destination = link.cloneNode(false);
			destination.removeAttribute('id');
			destination.textContent = /\/our-courses\/?$/.test(link.getAttribute('href'))
				? 'View all courses'
				: button.textContent + ' overview';
			overview.append(destination);
		}

		const expand = (open) => {
			button.setAttribute('aria-expanded', String(open));
			list.hidden = !open;
		};
		button.addEventListener('click', () => {
			const opening = list.hidden;
			// Only collapse siblings. A nested disclosure must keep its ancestors open.
			for (const sibling of branches) {
				if (sibling.item.parentElement === item.parentElement) sibling.expand(false);
			}
			expand(opening);
			if (opening && button.getBoundingClientRect().top < nav.getBoundingClientRect().top) {
				button.scrollIntoView({ block: 'nearest' });
			}
		});
		branches.push({ item, link, list, button, overview, hasPage, expand });
	}

	const close = () => {
		if (!dialog.open) return;
		dialog.close();
		if (mobile.matches) toggle.focus({ preventScroll: true });
		toggle.setAttribute('aria-expanded', 'false');
		document.body.classList.remove('mobile-menu-is-open');
	};

	function syncLayout() {
		close();
		if (mobile.matches) dialog.append(nav);
		else if (dialog.contains(nav)) dialog.after(nav);

		for (const { link, list, button, overview, hasPage, expand } of branches) {
			if (mobile.matches) {
				link.replaceWith(button);
				if (hasPage) {
					list.prepend(overview);
				}
				expand(false);
			} else {
				if (button.isConnected) button.replaceWith(link);
				overview.remove();
				list.hidden = false;
			}
		}
	}

	toggle.addEventListener('click', () => {
		if (!mobile.matches) return;
		for (const { list, link, expand } of branches) {
			expand(!!list.querySelector('[aria-current="page"], .current-menu-item') || link.matches('[aria-current="page"]'));
		}
		dialog.showModal();
		nav.scrollTop = 0;
		toggle.setAttribute('aria-expanded', 'true');
		document.body.classList.add('mobile-menu-is-open');
	});

	dialog.querySelector('.mobile-menu__close').addEventListener('click', close);
	dialog.addEventListener('cancel', (event) => {
		event.preventDefault();
		close();
	});
	dialog.addEventListener('click', (event) => {
		if (event.target.closest('a') || (event.target === dialog && event.clientX < dialog.getBoundingClientRect().left)) close();
	});
	mobile.addEventListener('change', syncLayout);
	syncLayout();
})();
