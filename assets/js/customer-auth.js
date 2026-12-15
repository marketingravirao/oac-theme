(() => {
	const modal = document.querySelector('#oac-auth-modal');
	const status = modal?.querySelector('.oac-auth-modal__status');
	const sendForm = modal?.querySelector('[data-oac-auth-send]');
	const verifyForm = modal?.querySelector('[data-oac-auth-verify]');
	let email = '';

	function setStatus(message, error = false) {
		if (!status) return;
		status.textContent = message;
		status.className = 'oac-auth-modal__status' + (error ? ' is-error' : '');
	}
	function openModal() {
		if (!modal) {
			window.location.href = window.oacAuth.loginUrl;
			return;
		}
		if (typeof modal.showModal === 'function') modal.showModal();
		else modal.setAttribute('open', '');
		sendForm?.querySelector('input')?.focus();
	}
	document.querySelectorAll('[data-oac-login-open], .header-login-btn a, .nav-login-item a').forEach((control) => {
		control.addEventListener('click', (event) => {
			event.preventDefault();
			openModal();
		});
	});
	async function request(op, fields = {}) {
		const body = new URLSearchParams({ action: 'oac_account', op, ...fields });
		const response = await fetch(window.oacAuth.ajaxUrl, {
			method: 'POST',
			mode: 'same-origin',
			credentials: 'same-origin',
			cache: 'no-store',
			headers: {
				'X-OAC-Auth': '1',
				'X-OAC-Auth-Nonce': window.oacAuth.nonce,
			},
			body,
		});
		let data = {};
		try { data = await response.json(); } catch (_) {}
		if (!response.ok) throw new Error(data.error || 'Sign-in could not be completed.');
		return data;
	}
	sendForm?.addEventListener('submit', async (event) => {
		event.preventDefault();
		email = sendForm.elements.email.value.trim();
		setStatus('Sending verification code…');
		try {
			const data = await request('send', { email });
			if (data.message === 'wait') throw new Error('Please wait before requesting another code.');
			if (data.message === 'invalid') throw new Error('Enter a valid email address.');
			if (data.message !== 'sent') throw new Error('The verification code could not be sent.');
			sendForm.hidden = true;
			verifyForm.hidden = false;
			verifyForm.elements.code.focus();
			setStatus('Check your email for a six-digit code.');
		} catch (error) {
			setStatus(error.message, true);
		}
	});
	verifyForm?.addEventListener('submit', async (event) => {
		event.preventDefault();
		setStatus('Verifying…');
		try {
			await request('verify', { email, code: verifyForm.elements.code.value.trim() });
			const pendingPost = sessionStorage.getItem('oac_pending_course_post');
			sessionStorage.removeItem('oac_pending_course_post');
			if (pendingPost) {
				window.location.assign(window.oacAuth.cartUrl + '?oac_post=' + encodeURIComponent(pendingPost));
			} else {
				window.location.reload();
			}
		} catch (error) {
			setStatus(error.message, true);
		}
	});
	document.querySelectorAll('[data-oac-logout]').forEach((control) => {
		control.addEventListener('click', async () => {
			try {
				await request('logout');
				window.location.assign(window.oacAuth.loginUrl);
			} catch (error) {
				setStatus(error.message, true);
			}
		});
	});
	document.querySelectorAll('[data-oac-course-post]').forEach((control) => {
		control.addEventListener('click', (event) => {
			if (window.oacAuth.authenticated) return;
			event.preventDefault();
			sessionStorage.setItem('oac_pending_course_post', control.dataset.oacCoursePost);
			openModal();
		});
	});
	if (window.oacAuth.authenticated) {
		fetch(window.oacAuth.ajaxUrl, {
			method: 'POST',
			mode: 'same-origin',
			credentials: 'same-origin',
			cache: 'no-store',
			headers: { 'X-OAC-Auth': '1', 'X-OAC-Auth-Nonce': window.oacAuth.nonce },
			body: new URLSearchParams({ action: 'oac_account', op: 'state' }),
		}).catch(() => null);
		fetch(window.oacAuth.ajaxUrl, {
			method: 'POST',
			mode: 'same-origin',
			credentials: 'same-origin',
			cache: 'no-store',
			headers: { 'X-OAC-Cart': '1' },
			body: new URLSearchParams({ action: 'oac_cart', op: 'read' }),
		}).then((response) => response.json()).then((data) => {
			const count = data.items ? Object.keys(data.items).length : 0;
			document.querySelectorAll('[data-oac-cart-count]').forEach((element) => {
				element.textContent = String(count);
				element.hidden = count === 0;
			});
		}).catch(() => {});
	}
})();
