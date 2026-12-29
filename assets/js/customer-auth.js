(() => {
	const config = window.oacAuth;
	document.querySelectorAll('.oac-study img,.c-mini img').forEach(image => {
		if (image.complete && !image.naturalWidth) image.remove();
		else image.addEventListener('error', () => image.remove(), {once:true});
	});
	const modal = document.querySelector('#oac-auth-modal');
	const title = modal?.querySelector('#oac-auth-title');
	const originalTitle = title?.textContent;
	const send = modal?.querySelector('[data-oac-auth-send]');
	const verify = modal?.querySelector('[data-oac-auth-verify]');
	const resend = modal?.querySelector('[data-oac-resend]');
	const details = modal?.querySelector('[data-oac-auth-profile]');
	const status = modal?.querySelector('[role=status]');
	const menu = document.querySelector('.oac-account-menu');
	let email = '', until = 0, busy = false, timer;
	const errorText = 'We could not connect. Please try again.';
	function message(text, error = false) {
		status.textContent = text;
		status.classList.toggle('is-error', error);
	}
	function countdown() {
		if (!resend) return;
		const seconds = Math.ceil((until - Date.now()) / 1000);
		resend.disabled = busy || seconds > 0;
		resend.textContent = seconds > 0 ? 'Resend in ' + seconds + 's' : 'Resend code';
		if (seconds <= 0) clearInterval(timer);
	}
	function setBusy(value) {
		busy = value;
		modal.setAttribute('aria-busy', String(value));
		modal.querySelectorAll('.oac-auth-step button, input, select').forEach(el => el.disabled = value);
		countdown();
	}
	function changeEmail() {
		send.hidden = false;
		verify.hidden = true;
		verify.reset();
		message('');
		send.elements.email.focus();
	}
	document.addEventListener('click', event => {
		if (menu && !menu.contains(event.target)) menu.open = false;
		if (!event.target.closest('[data-oac-login-open], .header-login-btn a, .nav-login-item a')) return;
		event.preventDefault();
		if (config.authenticated) return location.assign(config.accountUrl);
		if (!modal || modal.hidden) return location.assign(config.loginUrl);
		if (modal.showModal && !modal.open) modal.showModal();
		(details && !details.hidden ? details.elements.name : send.hidden ? verify.elements.code : send.elements.email).focus();
	});
	document.addEventListener('keydown', event => {
		if (menu?.open && event.key === 'Escape') {
			menu.open = false;
			menu.querySelector('summary').focus();
		}
	});
	async function request(op, fields = {}) {
		const response = await fetch(config.ajaxUrl, {
			method: 'POST', mode: 'same-origin', credentials: 'same-origin', cache: 'no-store',
			headers: { 'X-OAC-Auth': '1', 'X-OAC-Auth-Nonce': config.nonce },
			body: new URLSearchParams({ action: 'oac_account', op, ...fields }),
		});
		const data = await response.json();
		if (!response.ok || typeof data !== 'object' || !data) throw new Error(data?.error || 'Reload this page and try again.');
		return data;
	}
	async function sendCode(event) {
		event.preventDefault();
		if (busy) return;
		const address = send.elements.email.value.trim();
		if (!send.hidden && address.toLowerCase() === email.toLowerCase() && until > Date.now()) {
			title.textContent = 'Check your inbox';
			send.hidden = true;
			verify.hidden = false;
			verify.elements.code.focus();
			message('Use the code we just sent.');
			return;
		}
		until = 0;
		email = address;
		// Show the code step at once; the mail server can take seconds to accept the email.
		const firstSend = !send.hidden;
		modal.querySelector('[data-oac-recipient]').textContent = email;
		title.textContent = 'Check your inbox';
		send.hidden = true;
		verify.hidden = false;
		verify.reset();
		setBusy(true);
		verify.elements.code.disabled = false;
		verify.elements.code.focus();
		message('Sending your code…');
		try {
			const data = await request('send', { email });
			if (data.message === 'wait') throw Error('Please wait before requesting another code. You can still use your latest code.');
			if (data.message !== 'sent') throw Error('We could not send a code. Check your email address or try again later.');
			until = Date.now() + 60000;
			clearInterval(timer);
			timer = setInterval(countdown, 1000);
			setBusy(false);
			message('Code sent. If the email is missing, check your spam folder.');
		} catch (error) {
			setBusy(false);
			if (firstSend) {
				title.textContent = originalTitle;
				changeEmail();
			}
			message(error instanceof TypeError ? errorText : error.message, true);
		}
	}
	send?.addEventListener('submit', sendCode);
	resend?.addEventListener('click', sendCode);
	modal?.querySelector('[data-oac-change]')?.addEventListener('click', () => {
		title.textContent = originalTitle;
		changeEmail();
	});
	verify?.addEventListener('submit', async event => {
		event.preventDefault();
		if (busy) return;
		setBusy(true);
		message('Verifying your email…');
		try {
			const data = await request('verify', {email, code: verify.elements.code.value.trim()});
			if (!data.authenticated) throw Error('Sign-in could not be confirmed. Please try again.');
			if (details && data.profile_complete === false) {
				// New student, or details missing: collect them once before continuing.
				if (data.nonce) config.nonce = data.nonce;
				setBusy(false);
				title.textContent = 'Your details';
				verify.hidden = true;
				details.hidden = false;
				message('');
				details.elements.name.focus();
				return;
			}
			if (location.pathname === new URL(config.loginUrl, location.href).pathname) location.replace(config.accountUrl);
			else location.reload();
		} catch (error) {
			setBusy(false);
			message(error instanceof TypeError ? errorText : error.message, true);
			verify.elements.code.select();
		}
	});
	// India needs a state (GST place of supply); elsewhere the number must carry its country code.
	document.querySelectorAll('[data-oac-country]').forEach(select => {
		const form = select.form;
		const sync = () => {
			const india = select.value === 'IN';
			const region = form.querySelector('[data-oac-region]');
			if (region) {
				region.hidden = !india;
				region.querySelector('select').required = india;
			}
			const phone = form.elements.namedItem('phone');
			if (phone) phone.placeholder = india ? '98765 43210' : '+44 7700 900123';
		};
		select.addEventListener('change', sync);
		sync();
	});
	const detailsFields = form => {
		const fields = Object.fromEntries(new FormData(form));
		if (fields.country !== 'IN') delete fields.region;
		return fields;
	};
	function afterDetails() {
		if (details.dataset.context === 'login') location.replace(config.accountUrl);
		else location.reload();
	}
	details?.addEventListener('submit', async event => {
		event.preventDefault();
		if (busy) return;
		const fields = detailsFields(details);
		setBusy(true);
		message('Saving your details…');
		try {
			await request('details', fields);
			message('Saved.');
			afterDetails();
		} catch (error) {
			setBusy(false);
			message(error instanceof TypeError ? errorText : error.message, true);
		}
	});
	details?.querySelector('[data-oac-skip]')?.addEventListener('click', afterDetails);
	document.querySelectorAll('[data-oac-logout]').forEach(control => control.addEventListener('click', async () => {
		control.disabled = true;
		try {
			await request('logout');
			location.replace(config.loginUrl);
		} catch {
			control.disabled = false;
			control.textContent = 'Retry sign out';
		}
	}));
	const profile = document.querySelector('[data-oac-profile]');
	profile?.addEventListener('submit', async event => {
		event.preventDefault();
		const note = profile.querySelector('[role=status]');
		const submit = profile.querySelector('button');
		submit.disabled = true;
		note.textContent = 'Saving…';
		try {
			const full = profile.querySelector('[data-oac-country]');
			const data = full
				? await request('details', detailsFields(profile))
				: await request('profile', { name: profile.elements.namedItem('name').value });
			document.querySelectorAll('[data-customer-name]').forEach(el => el.textContent = data.name);
			note.textContent = full ? 'Your details have been saved.' : 'Your name has been saved.';
			if (full) profile.querySelector('[name=terms]')?.closest('label').remove();
		} catch (error) {
			note.textContent = error instanceof TypeError ? errorText : error.message;
		} finally { submit.disabled = false; }
	});
	window.addEventListener('pageshow', event => { if (event.persisted) location.reload(); });
	if (document.querySelector('.oac-cart')) return;

	async function cart(op, key, snapshot) {
		const headers = { 'X-OAC-Cart': '1' };
		const body = new URLSearchParams({action:'oac_cart', op});
		if (snapshot) {
			headers['X-OAC-CSRF'] = snapshot.csrf;
			body.set('revision', snapshot.revision);
			body.set('key', key);
		}
		const response = await fetch(config.ajaxUrl, { method:'POST', mode:'same-origin', cache:'no-store', headers, body });
		const data = await response.json();
		if (!response.ok || !data.items || !data.courses) throw Error(errorText);
		return data;
	}
	function updateCart(data) {
		const keys = Object.keys(data.items);
		document.querySelectorAll('[data-oac-cart-count]').forEach(el => {
			el.textContent = keys.length;
			el.hidden = !keys.length;
		});
		for (const key of keys) {
			const id = data.courses[key]?.post;
			if (!id) continue;
			document.querySelectorAll('[data-course-cart="' + Number(id) + '"]').forEach(link => {
				link.href = config.cartUrl;
				link.textContent = 'View Cart';
				link.dataset.selected = 'yes';
			});
		}
	}
	const initial = cart('summary').then(updateCart).catch(() => {});
	let adding = false, dismiss;
	const preview = document.querySelector('#oac-cart-preview');
	preview?.querySelector('[data-cart-dismiss]')?.addEventListener('click', () => { preview.hidden = true; });
	document.querySelectorAll('[data-course-cart]').forEach(link => link.addEventListener('click', async event => {
		if (link.dataset.selected || event.ctrlKey || event.metaKey || event.shiftKey || event.altKey) return;
		event.preventDefault();
		if (adding) return;
		adding = true;
		link.setAttribute('aria-busy','true');
		link.textContent = 'Adding…';
		try {
			await initial;
			const state = await cart('read');
			const key = Object.keys(state.courses).find(k => state.courses[k].post === Number(link.dataset.courseCart));
			if (!key) throw Error();
			const data = Object.hasOwn(state.items, key) ? state : await cart('add', key, state);
			updateCart(data);
			if (!preview) return;
			preview.hidden = false;
			preview.querySelector('[data-added]').textContent = data.courses[key].name + ' added';
			clearTimeout(dismiss);
			dismiss = setTimeout(() => {
				if (!preview.matches(':focus-within, :hover')) preview.hidden = true;
				else {
					const hide = () => { if (!preview.matches(':focus-within, :hover')) preview.hidden = true; };
					preview.addEventListener('mouseleave', hide, {once:true});
					preview.addEventListener('focusout', () => requestAnimationFrame(hide), {once:true});
				}
			}, 5500);
		} catch {
			location.assign(link.href);
		} finally {
			adding = false;
			link.removeAttribute('aria-busy');
		}
	}));
})();
