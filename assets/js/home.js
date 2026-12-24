(() => {
	// The contact form is handled by enquiry.js.

	// Demo lesson: swap the poster for the Mux player when the visitor presses play.
	const demo = document.querySelector('[data-home-demo]');
	demo?.querySelector('[data-home-demo-play]')?.addEventListener('click', () => {
		const player = demo.querySelector('[data-home-demo-player]').content.firstElementChild.cloneNode(true);
		demo.replaceChildren(player);
		player.focus();
	});

	// Introduction video: plays in place; the gold button gives way to the normal controls.
	const promo = document.querySelector('[data-home-promo]');
	if (promo) {
		const video = promo.querySelector('video');
		promo.querySelector('[data-home-promo-play]').addEventListener('click', () => {
			video.controls = true;
			video.play();
			promo.classList.add('home-how__screen--playing');
			video.focus();
		});
		video.addEventListener('ended', () => {
			video.controls = false;
			promo.classList.remove('home-how__screen--playing');
			video.load();
		});
	}

	// Short videos: a paged slider (arrows, page dots, swipe) and the player dialog.
	const track = document.querySelector('[data-home-videos-track]');
	if (!track) return;
	const viewport = track.parentElement;
	const previous = document.querySelector('[data-home-videos-prev]');
	const next = document.querySelector('[data-home-videos-next]');
	const dots = document.querySelector('[data-home-videos-dots]');
	const status = document.querySelector('[data-home-videos-status]');
	const items = Array.from(track.children);
	let page = 0;
	// Cards per page come from the CSS (4, 3 on tablets, 2 on phones).
	const perPage = () => Math.max(1, parseInt(getComputedStyle(track).getPropertyValue('--per'), 10) || 1);
	const pages = () => Math.ceil(items.length / perPage());
	// The last page ends on the last card, so it is always full.
	const firstOf = (p) => Math.min(p * perPage(), Math.max(0, items.length - perPage()));
	const render = (announce) => {
		const per = perPage();
		const count = pages();
		page = Math.min(Math.max(0, page), count - 1);
		const first = firstOf(page);
		track.style.setProperty('--shift', first);
		track.style.removeProperty('--drag');
		items.forEach((item, i) => {
			const shown = i >= first && i < first + per;
			item.toggleAttribute('inert', !shown);
			item.setAttribute('aria-hidden', shown ? 'false' : 'true');
		});
		previous.disabled = page === 0;
		next.disabled = page >= count - 1;
		if (dots.children.length !== count) {
			dots.replaceChildren(...Array.from({ length: count }, (_, i) => {
				const dot = document.createElement('button');
				dot.type = 'button';
				dot.className = 'home-videos__dot';
				dot.setAttribute('aria-label', 'Page ' + (i + 1) + ' of ' + count);
				dot.addEventListener('click', () => go(i));
				return dot;
			}));
		}
		Array.from(dots.children).forEach((dot, i) => dot.setAttribute('aria-current', i === page ? 'true' : 'false'));
		dots.hidden = count < 2;
		if (announce) status.textContent = 'Showing videos ' + (first + 1) + ' to ' + Math.min(items.length, first + per) + ' of ' + items.length;
	};
	const go = (p) => { page = p; render(true); };
	previous.addEventListener('click', () => go(page - 1));
	next.addEventListener('click', () => go(page + 1));
	viewport.addEventListener('keydown', (event) => {
		if (event.key === 'ArrowLeft' && page > 0) { event.preventDefault(); go(page - 1); }
		if (event.key === 'ArrowRight' && page < pages() - 1) { event.preventDefault(); go(page + 1); }
	});
	let width = window.innerWidth;
	window.addEventListener('resize', () => {
		if (window.innerWidth === width) return; // Phones resize on scroll as the address bar moves.
		width = window.innerWidth;
		render(false);
	});

	// Swipe: the cards follow the finger, then settle on the nearest page.
	let start = null;
	let dragged = false;
	viewport.addEventListener('pointerdown', (event) => {
		if (event.pointerType === 'mouse' && event.button !== 0) return;
		start = { x: event.clientX, y: event.clientY, id: event.pointerId, moving: false };
		dragged = false;
	});
	viewport.addEventListener('pointermove', (event) => {
		if (!start || event.pointerId !== start.id) return;
		const dx = event.clientX - start.x;
		const dy = event.clientY - start.y;
		if (!start.moving) {
			if (Math.abs(dx) < 8 || Math.abs(dx) < Math.abs(dy)) return;
			start.moving = true;
			dragged = true;
			viewport.setPointerCapture(event.pointerId);
			track.classList.add('is-dragging');
		}
		// Resist at the ends.
		const edge = (dx > 0 && page === 0) || (dx < 0 && page >= pages() - 1);
		track.style.setProperty('--drag', (edge ? dx / 3 : dx) + 'px');
	});
	const end = (event) => {
		if (!start || event.pointerId !== start.id) return;
		const dx = event.clientX - start.x;
		const moving = start.moving;
		start = null;
		track.classList.remove('is-dragging');
		if (!moving) return;
		const limit = Math.min(80, viewport.clientWidth / 6);
		if (dx < -limit && page < pages() - 1) go(page + 1);
		else if (dx > limit && page > 0) go(page - 1);
		else render(false);
	};
	viewport.addEventListener('pointerup', end);
	viewport.addEventListener('pointercancel', end);
	// A swipe is not a press on a card.
	track.addEventListener('click', (event) => {
		if (dragged) { event.stopImmediatePropagation(); event.preventDefault(); dragged = false; }
	}, true);
	viewport.addEventListener('dragstart', (event) => event.preventDefault());
	render(false);

	const dialog = document.querySelector('[data-home-videos-dialog]');
	if (!dialog) return;
	const player = dialog.querySelector('video');
	const embed = dialog.querySelector('iframe');
	track.addEventListener('click', (event) => {
		const card = event.target.closest('[data-video]');
		if (!card?.dataset.video) return;
		// YouTube, Vimeo and Mux links play in their own player; video files in the native one.
		const isEmbed = card.dataset.videoType === 'embed';
		// The frame takes the video's shape: landscape for wide videos, portrait for shorts.
		dialog.classList.toggle('home-videos__dialog--landscape', card.dataset.videoShape === 'landscape');
		player.hidden = isEmbed;
		embed.hidden = !isEmbed;
		if (isEmbed) {
			embed.src = card.dataset.video;
			dialog.showModal();
		} else {
			player.src = card.dataset.video;
			dialog.showModal();
			player.play().catch(() => {}); // Native controls remain available if autoplay is blocked.
		}
	});
	player.addEventListener('loadedmetadata', () => {
		dialog.classList.toggle('home-videos__dialog--landscape', player.videoWidth > player.videoHeight);
	});
	dialog.querySelector('button').addEventListener('click', () => dialog.close());
	dialog.addEventListener('close', () => {
		player.pause();
		player.removeAttribute('src');
		player.load();
		embed.removeAttribute('src');
	});
})();
