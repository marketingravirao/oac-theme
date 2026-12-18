(() => {
	// Contact form: show field errors only after the first submit attempt.
	const form = document.querySelector('[data-home-form]');
	form?.addEventListener('invalid', () => form.classList.add('home-form--tried'), true);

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

	// Short videos: slider buttons and the player dialog.
	const track = document.querySelector('[data-home-videos-track]');
	if (!track) return;
	const previous = document.querySelector('[data-home-videos-prev]');
	const next = document.querySelector('[data-home-videos-next]');
	const update = () => {
		previous.disabled = track.scrollLeft < 4;
		next.disabled = track.scrollLeft + track.clientWidth >= track.scrollWidth - 4;
	};
	const move = (direction) => {
		// One press moves a whole view (three cards on wider screens).
		const card = track.children[1].offsetLeft - track.children[0].offsetLeft;
		const step = Math.max(1, Math.round((track.clientWidth + card - track.children[0].offsetWidth) / card)) * card;
		const reduced = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
		// Land on whole pages, even when the last page is not full.
		const page = direction > 0 ? Math.floor(track.scrollLeft / step + 0.01) + 1 : Math.ceil(track.scrollLeft / step - 0.01) - 1;
		track.scrollTo({ left: Math.max(0, page) * step, behavior: reduced ? 'instant' : 'smooth' });
	};
	previous.addEventListener('click', () => move(-1));
	next.addEventListener('click', () => move(1));
	track.addEventListener('scroll', update, { passive: true });
	window.addEventListener('resize', update);
	update();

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
