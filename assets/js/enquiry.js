// "Ask a question" forms (inc/enquiry.php): field errors after the first attempt, the WhatsApp
// field with a country picker (intl-tel-input, assets/vendor/intl-tel-input), the Country list,
// and sending in place. Without this script, or without the library, the form still posts as
// plain fields and the page returns with the result.
(() => {
	const fallback = 'We could not send your message. Please check your connection and try again, or write to support@onlineastrologyclasses.com.';
	const library = window.intlTelInput;
	const firstCountry = 'in';
	// Timings (ms): the shortest time the button shows "Sending…", the fade of the form, and the
	// card easing to its new height. Matched in theme.css.
	const MIN_SENDING = 600;
	const FADE = 250;
	const RESIZE = 400;
	const wait = (ms) => new Promise((resolve) => setTimeout(resolve, ms));
	const reduced = () => window.matchMedia('(prefers-reduced-motion: reduce)').matches;

	// WhatsApp: flag and dial code in front of the number, formatted and checked for that country.
	function phoneField(form) {
		const input = form.querySelector('[data-enquiry-phone]');
		if (!input || typeof library !== 'function') return null;
		input.removeAttribute('placeholder'); // The library shows an example number for the country.
		const iti = library(input, {
			initialCountry: firstCountry,
			countryOrder: [firstCountry],
			separateDialCode: true,
			countrySearch: true,
			loadUtils: () => import(window.oacEnquiry.phoneUtils),
		});
		const check = () => {
			// null means the checker has not loaded yet: the server still checks the format.
			input.setCustomValidity(input.value.trim() && iti.isValidNumber() === false ? 'Enter a valid WhatsApp number for the selected country, or leave it empty.' : '');
		};
		input.addEventListener('input', check);
		input.addEventListener('blur', check);
		input.addEventListener('countrychange', check);
		return {
			iti,
			input,
			check,
			// The full international number, e.g. +919876543210.
			value() {
				const typed = input.value.trim();
				if (!typed) return '';
				const number = iti.getNumber();
				if (number.startsWith('+')) return number;
				const dial = iti.getSelectedCountry()?.dialCode;
				return dial ? '+' + dial + typed.replace(/\D/g, '').replace(/^0+/, '') : typed;
			},
			reset() {
				iti.setSelectedCountry(firstCountry);
				input.setCustomValidity('');
			},
		};
	}

	// Country: the text box becomes a list of every country, with the same names as the phone picker.
	function countryField(form, phone) {
		const input = form.querySelector('[data-enquiry-country]');
		if (!input || typeof library?.getAllCountries !== 'function') return null;
		const countries = [...library.getAllCountries()].sort((a, b) => a.name.localeCompare(b.name));
		const select = document.createElement('select');
		select.id = input.id;
		select.name = input.name;
		select.className = input.dataset.enquirySelectClass || input.className;
		select.autocomplete = 'country-name';
		select.add(new Option('Select your country', ''));
		for (const country of countries) {
			const option = new Option(country.name, country.name);
			option.dataset.iso2 = country.iso2;
			select.add(option);
		}
		input.replaceWith(select);

		// Picking a country in one field fills the other, until the visitor sets both themselves.
		let chosen = false; // The visitor picked the Country list.
		select.addEventListener('change', () => {
			chosen = select.value !== '';
			const iso2 = select.selectedOptions[0]?.dataset.iso2;
			if (phone && iso2 && !phone.input.value.trim()) phone.iti.setSelectedCountry(iso2);
		});
		const follow = () => {
			if (chosen || !phone.input.value.trim()) return;
			const iso2 = phone.iti.getSelectedCountry()?.iso2;
			const option = [...select.options].find((o) => o.dataset.iso2 === iso2);
			if (option) select.value = option.value;
		};
		if (phone) {
			phone.input.addEventListener('countrychange', follow);
			phone.input.addEventListener('input', follow);
		}
		return {
			reset() {
				chosen = false;
				select.value = '';
			},
		};
	}

	document.querySelectorAll('[data-enquiry-form]').forEach((form) => {
		form.addEventListener('invalid', () => form.classList.add(form.dataset.enquiryTried), true);
		if (!form.hasAttribute('data-enquiry-send')) return; // Email fallback: the browser handles it.

		let phone = null;
		let country = null;
		try {
			phone = phoneField(form);
			country = countryField(form, phone);
		} catch {
			// The fields stay plain text boxes.
		}
		const card = form.parentElement;
		const button = form.querySelector('[type="submit"]');
		const label = button.innerHTML;
		const status = form.querySelector('[data-enquiry-status]');
		const done = card.querySelector('[data-enquiry-done]');
		const intro = [...card.querySelectorAll('[data-enquiry-intro]')];
		let busy = false;

		const sending = (on) => {
			busy = on;
			button.disabled = on;
			button.classList.toggle('oac-enquiry-sending', on);
			button.setAttribute('aria-busy', on ? 'true' : 'false');
			button.innerHTML = on ? '<span class="oac-enquiry-spinner" aria-hidden="true"></span>Sending…' : label;
		};

		// Fade the form, heading and subtitle out, then ease the card to the thank-you message's
		// height while the page keeps the card in view, so nothing below it jumps.
		async function showDone() {
			const quick = reduced();
			const before = card.offsetHeight;
			card.style.height = before + 'px';
			[form, ...intro].forEach((el) => el.classList.add('oac-enquiry-leaving'));
			await wait(quick ? 0 : FADE);
			form.hidden = true;
			intro.forEach((el) => (el.hidden = true));
			done.hidden = false;
			card.style.height = '';
			const after = card.offsetHeight;
			card.style.height = before + 'px';
			void card.offsetHeight; // Start the height change from the old height.
			card.classList.add('oac-enquiry-resizing');
			card.style.height = after + 'px';
			done.classList.add('oac-enquiry-arriving');
			// Centre the card at its final height (it is still easing from the old one).
			const top = card.getBoundingClientRect().top + window.scrollY;
			window.scrollTo({ top: Math.max(0, top - Math.max(0, (window.innerHeight - after) / 2)), behavior: quick ? 'auto' : 'smooth' });
			await wait(quick ? 0 : RESIZE);
			card.classList.remove('oac-enquiry-resizing');
			card.style.height = '';
			[form, ...intro].forEach((el) => el.classList.remove('oac-enquiry-leaving'));
			done.focus({ preventScroll: true }); // Screen readers move to the message; the page stays put.
		}

		form.addEventListener('submit', async (event) => {
			event.preventDefault();
			if (busy) return;
			if (phone) {
				phone.check();
				if (!form.checkValidity()) {
					form.reportValidity();
					return;
				}
			}
			const started = Date.now();
			sending(true);
			status.textContent = '';
			const data = new FormData(form);
			data.set('oac_ajax', '1');
			if (phone) data.set('whatsapp', phone.value());
			let reply = null;
			try {
				// Not form.action: the hidden field named "action" shadows that property.
				const response = await fetch(form.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin' });
				reply = await response.json().catch(() => null);
			} catch {
				reply = null;
			}
			// Keep the spinner up long enough to read as "sending", not a flicker.
			await wait(Math.max(0, MIN_SENDING - (Date.now() - started)));
			if (reply?.success) {
				form.reset();
				phone?.reset();
				country?.reset();
				await showDone();
				sending(false);
				return;
			}
			sending(false);
			status.textContent = reply?.data?.message || fallback;
		});
	});
})();
