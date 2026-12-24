// "Ask a question" forms (inc/enquiry.php): field errors after the first attempt, the WhatsApp
// field with a country picker (intl-tel-input, assets/vendor/intl-tel-input), the Country list,
// and sending in place. Without this script, or without the library, the form still posts as
// plain fields and the page returns with the result.
(() => {
	const fallback = 'We could not send your message. Please check your connection and try again, or write to support@onlineastrologyclasses.com.';
	const library = window.intlTelInput;
	const firstCountry = 'in';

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
		const button = form.querySelector('[type="submit"]');
		const status = form.querySelector('[data-enquiry-status]');
		const done = form.parentElement.querySelector('[data-enquiry-done]');
		let busy = false;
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
			busy = true;
			button.disabled = true;
			status.textContent = 'Sending…';
			const data = new FormData(form);
			data.set('oac_ajax', '1');
			if (phone) data.set('whatsapp', phone.value());
			try {
				// Not form.action: the hidden field named "action" shadows that property.
				const response = await fetch(form.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin' });
				const reply = await response.json().catch(() => null);
				if (reply?.success) {
					form.reset();
					phone?.reset();
					country?.reset();
					form.hidden = true;
					status.textContent = '';
					done.hidden = false;
					done.focus();
					return;
				}
				status.textContent = reply?.data?.message || fallback;
			} catch {
				status.textContent = fallback;
			} finally {
				busy = false;
				button.disabled = false;
			}
		});
	});
})();
