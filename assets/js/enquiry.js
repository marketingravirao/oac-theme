// "Ask a question" forms (inc/enquiry.php): field errors after the first attempt, and sending
// in place. Without this script the form still posts and the page returns with the result.
(() => {
	const fallback = 'We could not send your message. Please check your connection and try again, or write to support@onlineastrologyclasses.com.';
	document.querySelectorAll('[data-enquiry-form]').forEach((form) => {
		form.addEventListener('invalid', () => form.classList.add(form.dataset.enquiryTried), true);
		if (!form.hasAttribute('data-enquiry-send')) return; // Email fallback: the browser handles it.

		const button = form.querySelector('[type="submit"]');
		const status = form.querySelector('[data-enquiry-status]');
		const done = form.parentElement.querySelector('[data-enquiry-done]');
		let busy = false;
		form.addEventListener('submit', async (event) => {
			event.preventDefault();
			if (busy) return;
			busy = true;
			button.disabled = true;
			status.textContent = 'Sending…';
			const data = new FormData(form);
			data.set('oac_ajax', '1');
			try {
				// Not form.action: the hidden field named "action" shadows that property.
				const response = await fetch(form.getAttribute('action'), { method: 'POST', body: data, credentials: 'same-origin' });
				const reply = await response.json().catch(() => null);
				if (reply?.success) {
					form.reset();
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
