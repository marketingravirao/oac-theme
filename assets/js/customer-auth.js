(() => {
	const config = window.oacAuth;
	document.querySelectorAll('.oac-study img,.c-mini img').forEach(image => {
		if (image.complete && !image.naturalWidth) image.remove();
		else image.addEventListener('error', () => image.remove(), {once:true});
	});
	const modal = document.querySelector('#oac-auth-modal');
	const title = modal?.querySelector('#oac-auth-title');
	const send = modal?.querySelector('[data-oac-auth-send]');
	const register = modal?.querySelector('[data-oac-auth-register]');
	const verify = modal?.querySelector('[data-oac-auth-verify]');
	const resend = modal?.querySelector('[data-oac-resend]');
	const details = modal?.querySelector('[data-oac-auth-profile]');
	const status = modal?.querySelector('[role=status]');
	const tablist = modal?.querySelector('[data-oac-auth-tabs]');
	const tabs = Array.from(modal?.querySelectorAll('[data-oac-tab]') || []);
	const notFound = modal?.querySelector('[data-oac-not-found]');
	const context = modal?.dataset.context || details?.dataset.context || 'dialog';
	const menu = document.querySelector('.oac-account-menu');
	// origin: the form that asked for the code. pending: registration details saved after the code.
	let email = '', until = 0, busy = false, timer, origin = send, pending = null;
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
		modal.querySelectorAll('.oac-auth-step button, input, select, [data-oac-tab]').forEach(el => el.disabled = value);
		countdown();
	}
	const titleFor = form => (form === register ? modal.dataset.titleRegister : modal.dataset.titleSignin) || title.textContent;
	function showForm(form, focus = true) {
		// The two tabs: "I'm a student" (send) and "New student" (register).
		for (const tab of tabs) {
			const on = (tab.dataset.oacTab === 'register') === (form === register);
			tab.setAttribute('aria-selected', String(on));
			tab.tabIndex = on ? 0 : -1;
		}
		send.hidden = form !== send;
		if (register) register.hidden = form !== register;
		verify.hidden = true;
		verify.reset();
		if (details) details.hidden = true;
		if (tablist) tablist.hidden = false;
		if (notFound) notFound.hidden = true;
		title.textContent = titleFor(form);
		message('');
		if (focus) (form === register ? register.elements.namedItem('name') : send.elements.email).focus();
	}
	function showVerify() {
		title.textContent = 'Check your inbox';
		send.hidden = true;
		if (register) register.hidden = true;
		if (tablist) tablist.hidden = true;
		verify.hidden = false;
	}
	function showDetails(fields) {
		title.textContent = 'Your details';
		verify.hidden = true;
		details.hidden = false;
		for (const [name, value] of Object.entries(fields || {})) {
			const field = details.elements.namedItem(name);
			if (field?.type === 'checkbox') field.checked = value === '1';
			else if (field) field.value = value;
		}
		details.elements.namedItem('country')?.dispatchEvent(new Event('change'));
		details.elements.namedItem('name').focus();
	}
	function destination() {
		// Back to the page that sent the student to sign in, on this site only.
		const back = new URLSearchParams(location.search).get('redirect_to');
		if (back) {
			try {
				const url = new URL(back, location.origin);
				if (url.origin === location.origin && !/^\/(login|register)\/?$/.test(url.pathname)) return url.href;
			} catch {}
		}
		return config.accountUrl;
	}
	function finish() {
		if (context === 'login') location.replace(destination());
		else location.reload();
	}
	tabs.forEach(tab => tab.addEventListener('click', () => {
		if (!busy) showForm(tab.dataset.oacTab === 'register' ? register : send);
	}));
	tablist?.addEventListener('keydown', event => {
		const index = tabs.indexOf(document.activeElement);
		if (index < 0 || !['ArrowLeft', 'ArrowRight', 'Home', 'End'].includes(event.key)) return;
		event.preventDefault();
		const next = event.key === 'Home' ? 0 : event.key === 'End' ? tabs.length - 1
			: (index + (event.key === 'ArrowRight' ? 1 : tabs.length - 1)) % tabs.length;
		tabs[next].click();
		tabs[next].focus();
	});
	document.addEventListener('click', event => {
		if (menu && !menu.contains(event.target)) menu.open = false;
		if (!event.target.closest('[data-oac-login-open], .header-login-btn a, .nav-login-item a')) return;
		event.preventDefault();
		if (config.authenticated) return location.assign(config.accountUrl);
		if (!modal || modal.hidden || context === 'cart') {
			// Sign-in has its own page; come back here afterwards.
			const url = new URL(config.loginUrl, location.href);
			if (location.pathname !== '/') url.searchParams.set('redirect_to', location.pathname + location.search);
			return location.assign(url.href);
		}
		if (modal.showModal && !modal.open) modal.showModal();
		const step = [details, verify, register, send].find(form => form && !form.hidden);
		step?.querySelector('input, select')?.focus();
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
	const detailsFields = form => {
		const fields = Object.fromEntries(new FormData(form));
		if (fields.country !== 'IN') delete fields.region;
		delete fields.email;
		return fields;
	};
	async function sendCode(event) {
		event.preventDefault();
		if (busy) return;
		const form = event.currentTarget instanceof HTMLFormElement ? event.currentTarget : origin;
		const address = form.elements.email.value.trim();
		if (form === register) pending = detailsFields(register);
		else if (form === send) pending = null;
		if (!form.hidden && address.toLowerCase() === email.toLowerCase() && until > Date.now()) {
			origin = form;
			showVerify();
			verify.elements.code.focus();
			message('Use the code we just sent.');
			return;
		}
		until = 0;
		email = address;
		// Show the code step at once; the mail server can take seconds to accept the email.
		const firstSend = !form.hidden;
		origin = form;
		modal.querySelector('[data-oac-recipient]').textContent = email;
		showVerify();
		verify.reset();
		setBusy(true);
		verify.elements.code.disabled = false;
		verify.elements.code.focus();
		message('Sending your code…');
		try {
			const data = await request('send', { email, intent: form === register ? 'register' : 'signin' });
			if (data.message === 'not_found' && notFound) {
				// No account and no HighLevel contact for this email: no code was sent.
				setBusy(false);
				showForm(send, false);
				email = '';
				notFound.hidden = false;
				notFound.querySelector('[data-oac-to-register]').focus();
				return;
			}
			if (data.message === 'wait') throw Error('Please wait before requesting another code. You can still use your latest code.');
			if (data.message !== 'sent') throw Error('We could not send a code. Check your email address or try again later.');
			until = Date.now() + 60000;
			clearInterval(timer);
			timer = setInterval(countdown, 1000);
			setBusy(false);
			message('Code sent. If the email is missing, check your spam folder.');
		} catch (error) {
			setBusy(false);
			if (firstSend) showForm(form);
			message(error instanceof TypeError ? errorText : error.message, true);
		}
	}
	send?.addEventListener('submit', sendCode);
	register?.addEventListener('submit', sendCode);
	resend?.addEventListener('click', sendCode);
	modal?.querySelector('[data-oac-change]')?.addEventListener('click', () => showForm(origin));
	notFound?.querySelector('[data-oac-to-register]').addEventListener('click', () => {
		const address = send.elements.email.value.trim();
		showForm(register);
		register.elements.namedItem('email').value = address;
	});
	send?.elements.email.addEventListener('input', () => { if (notFound) notFound.hidden = true; });
	verify?.addEventListener('submit', async event => {
		event.preventDefault();
		if (busy) return;
		setBusy(true);
		message('Verifying your email…');
		let data;
		try {
			data = await request('verify', {email, code: verify.elements.code.value.trim()});
			if (!data.authenticated) throw Error('Sign-in could not be confirmed. Please try again.');
		} catch (error) {
			setBusy(false);
			message(error instanceof TypeError ? errorText : error.message, true);
			verify.elements.code.select();
			return;
		}
		// Signed in. Later requests need the new session's nonce.
		if (data.nonce) config.nonce = data.nonce;
		if (details && data.profile_complete === false) {
			if (pending) {
				// Registration: save the details given before the code.
				message('Creating your account…');
				try {
					await request('details', pending);
					return finish();
				} catch (error) {
					setBusy(false);
					showDetails(pending);
					message(error instanceof TypeError ? errorText : error.message, true);
					return;
				}
			}
			// Signed in without details: collect them once before continuing.
			setBusy(false);
			message('');
			showDetails();
			return;
		}
		// An existing student keeps their saved details, whichever tab they used.
		finish();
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
	details?.addEventListener('submit', async event => {
		event.preventDefault();
		if (busy) return;
		const fields = detailsFields(details);
		setBusy(true);
		message('Saving your details…');
		try {
			await request('details', fields);
			message('Saved.');
			finish();
		} catch (error) {
			setBusy(false);
			message(error instanceof TypeError ? errorText : error.message, true);
		}
	});
	details?.querySelector('[data-oac-skip]')?.addEventListener('click', finish);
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
		const waiting = document.querySelector('[data-oac-cart-waiting]');
		if (waiting) {
			waiting.hidden = !keys.length;
			waiting.textContent = keys.length === 1 ? '1 course is waiting.' : keys.length + ' courses are waiting.';
		}
	}
	const initial = cart('summary').then(updateCart).catch(() => {});
	// Guest cart page: links such as ?oac_post=42,43 still add their courses behind the sign-in overlay.
	const posts = document.querySelector('[data-oac-cart-gate]')
		? (new URLSearchParams(location.search).get('oac_post') || '').split(',').map(Number).filter(id => Number.isInteger(id) && id > 0).slice(0, 20)
		: [];
	if (posts.length) {
		const url = new URL(location.href);
		url.searchParams.delete('oac_post');
		history.replaceState(null, '', url);
		initial.then(async () => {
			const state = await cart('read');
			const keys = Object.keys(state.courses).filter(key => posts.includes(state.courses[key].post) && !Object.hasOwn(state.items, key));
			updateCart(keys.length ? await cart('add', keys.join(','), state) : state);
		}).catch(() => {});
	}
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
