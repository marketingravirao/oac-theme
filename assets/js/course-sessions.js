/**
 * Live Sessions calendar (template-parts/sections/courses/sessions.php).
 * A month calendar in the visitor's own time zone, the sessions of the chosen day (or the next ones),
 * "Add to calendar", and the "Join on Zoom" button, whose link is asked from the plugin only when the
 * session allows it (30 minutes before the start, or at any time, as set in OAC Commerce → Live Sessions).
 */
(() => {
	const root = document.querySelector('[data-live-sessions]');
	const configNode = root && root.querySelector('[data-live-sessions-config]');
	if (!root || !configNode) return;
	let config;
	try {
		config = JSON.parse(configNode.textContent);
	} catch {
		return;
	}
	const calendarNode = root.querySelector('[data-ls-calendar]');
	const listNode = root.querySelector('[data-ls-list]');
	const zone = Intl.DateTimeFormat().resolvedOptions().timeZone || 'UTC';
	const zoneShown = ({ 'Asia/Calcutta': 'Asia/Kolkata', 'Asia/Saigon': 'Asia/Ho_Chi_Minh', 'Asia/Katmandu': 'Asia/Kathmandu', 'Europe/Kiev': 'Europe/Kyiv' }[zone] || zone).replace(/_/g, ' ');
	// The server's clock, so that a wrong computer clock does not hide or show the Zoom link at the wrong time.
	let skew = config.now * 1000 - Date.now();
	const now = () => Date.now() + skew;
	let sessions = [];
	let month = null; // { y, m } with m 0–11
	let selected = null; // 'YYYY-MM-DD' or null for "upcoming"
	const joins = {}; // id → { url, meeting_id, passcode } | 'closed' | 'error' | 'loading'

	const pad = (n) => String(n).padStart(2, '0');
	const keyOf = (date) => date.getFullYear() + '-' + pad(date.getMonth() + 1) + '-' + pad(date.getDate());
	const fmt = (ts, opts) => new Intl.DateTimeFormat(undefined, opts).format(ts);
	const fmtIn = (ts, timeZone, opts) => new Intl.DateTimeFormat(undefined, { timeZone, ...opts }).format(ts);
	const time = (ts, timeZone) => fmtIn(ts, timeZone, { hour: 'numeric', minute: '2-digit' });
	const zoneLabel = (ts, timeZone) =>
		new Intl.DateTimeFormat(undefined, { timeZone, timeZoneName: 'short' }).formatToParts(ts).find((p) => p.type === 'timeZoneName')?.value || timeZone;
	const length = (min) => {
		const h = Math.floor(min / 60);
		const m = min % 60;
		return [h && h + (h === 1 ? ' hour' : ' hours'), m && m + ' minutes'].filter(Boolean).join(' ');
	};
	const el = (tag, attrs = {}, ...children) => {
		const node = document.createElement(tag);
		for (const [k, v] of Object.entries(attrs)) {
			if (v === false || v === null || v === undefined) continue;
			if (k === 'class') node.className = v;
			else if (k === 'text') node.textContent = v;
			else if (k.startsWith('on')) node.addEventListener(k.slice(2), v);
			else node.setAttribute(k, v === true ? '' : v);
		}
		for (const child of children.flat()) {
			if (child === null || child === undefined || child === false) continue;
			node.append(child instanceof Node ? child : document.createTextNode(child));
		}
		return node;
	};

	function load(list) {
		sessions = (Array.isArray(list) ? list : [])
			.map((s) => ({ ...s, startMs: s.start * 1000, endMs: s.end * 1000, day: keyOf(new Date(s.start * 1000)) }))
			.sort((a, b) => a.startMs - b.startMs);
	}
	const byDay = () => {
		const days = {};
		for (const s of sessions) (days[s.day] = days[s.day] || []).push(s);
		return days;
	};
	const upcoming = () => sessions.filter((s) => s.endMs >= now() && !s.cancelled);
	// The list also keeps cancelled sessions, so that people who planned to come see it.
	const ahead = () => sessions.filter((s) => s.endMs >= now());

	/** Months the arrows may reach: from three months back to the last month with a session (at least two ahead). */
	function bounds() {
		const today = new Date(now());
		const first = { y: today.getFullYear(), m: today.getMonth() - 3 };
		const lastSession = sessions.length ? new Date(sessions[sessions.length - 1].startMs) : today;
		const ahead = new Date(today.getFullYear(), today.getMonth() + 2, 1);
		const last = lastSession > ahead ? lastSession : ahead;
		const norm = ({ y, m }) => ({ y: y + Math.floor(m / 12), m: ((m % 12) + 12) % 12 });
		return { min: norm(first), max: { y: last.getFullYear(), m: last.getMonth() } };
	}
	const index = ({ y, m }) => y * 12 + m;

	function renderCalendar() {
		const { min, max } = bounds();
		const days = byDay();
		const first = new Date(month.y, month.m, 1);
		const lead = (first.getDay() + 6) % 7; // Weeks start on Monday.
		const count = new Date(month.y, month.m + 1, 0).getDate();
		const todayKey = keyOf(new Date(now()));
		const title = fmt(first, { month: 'long', year: 'numeric' });
		const inMonth = Object.keys(days).filter((k) => k.startsWith(month.y + '-' + pad(month.m + 1))).length;
		const go = (step) => {
			month = { y: month.y + Math.floor((month.m + step) / 12), m: (((month.m + step) % 12) + 12) % 12 };
			renderCalendar();
			calendarNode.querySelector('[data-ls-title]').focus();
		};
		const nowDate = new Date(now());
		const thisMonth = { y: nowDate.getFullYear(), m: nowDate.getMonth() };
		const toToday = () => {
			month = thisMonth;
			if (days[todayKey]) select(todayKey);
			else if (selected) select(null);
			else renderCalendar();
			calendarNode.querySelector('[data-ls-title]').focus();
		};
		const weekdays = Array.from({ length: 7 }, (_, i) => fmt(new Date(2024, 0, 1 + i), { weekday: 'short' }));
		const cells = [];
		for (let i = 0; i < lead; i++) cells.push(el('li', { class: 'ls-day ls-pad', 'aria-hidden': 'true' }));
		for (let d = 1; d <= count; d++) {
			const key = month.y + '-' + pad(month.m + 1) + '-' + pad(d);
			const list = days[key] || [];
			const label = fmt(new Date(month.y, month.m, d), { weekday: 'long', day: 'numeric', month: 'long' });
			const classes = ['ls-day', key === todayKey && 'is-today', list.length && 'has-session', list.length && list.every((s) => s.cancelled) && 'is-cancelled', key === selected && 'is-selected', key < todayKey && 'is-past'].filter(Boolean).join(' ');
			cells.push(
				el('li', { class: classes },
					list.length
						? el('button', {
								type: 'button',
								'aria-pressed': key === selected ? 'true' : 'false',
								'aria-label': label + ': ' + list.map((s) => s.title + (s.cancelled ? ' (cancelled)' : '')).join(', '),
								onclick: () => select(key === selected ? null : key),
						  }, el('span', { text: String(d) }), el('i', { 'aria-hidden': 'true', text: '✦' }))
						: el('span', { 'aria-label': key === todayKey ? label + ' (today)' : null, text: String(d) }),
				),
			);
		}
		calendarNode.replaceChildren(
			el('div', { class: 'ls-cal-head' },
				el('button', { type: 'button', class: 'ls-arrow', 'aria-label': 'Previous month', disabled: index(month) <= index(min), onclick: () => go(-1) }, '‹'),
				el('h3', { 'data-ls-title': true, tabindex: '-1', 'aria-live': 'polite' }, title),
				el('button', { type: 'button', class: 'ls-arrow', 'aria-label': 'Next month', disabled: index(month) >= index(max), onclick: () => go(1) }, '›'),
			),
			el('div', { class: 'ls-cal-today' },
				el('button', {
					type: 'button',
					class: 'ls-today',
					'aria-label': 'Go to today, ' + fmt(nowDate, { weekday: 'long', day: 'numeric', month: 'long' }),
					disabled: index(month) === index(thisMonth) && (selected === todayKey || (!selected && !days[todayKey])),
					onclick: toToday,
				}, 'Today'),
			),
			el('ol', { class: 'ls-week', 'aria-hidden': 'true' }, weekdays.map((w) => el('li', { text: w }))),
			el('ol', { class: 'ls-days', 'aria-label': title }, cells),
			el('p', { class: 'ls-cal-foot' },
				inMonth ? inMonth + (inMonth === 1 ? ' day with a session' : ' days with sessions') + ' this month.' : 'No sessions this month yet.',
				el('br'),
				'Times in your time zone: ' + zoneShown + '.',
			),
		);
		calendarNode.hidden = false;
	}

	function select(key) {
		selected = key;
		renderCalendar();
		renderList();
	}

	function googleLink(s) {
		const stamp = (ms) => new Date(ms).toISOString().replace(/[-:]/g, '').replace(/\.\d{3}/, '');
		const details = [s.description, 'Join from: ' + config.page + '#live-sessions'].filter(Boolean).join('\n\n');
		return 'https://calendar.google.com/calendar/render?' + new URLSearchParams({ action: 'TEMPLATE', text: s.title, dates: stamp(s.startMs) + '/' + stamp(s.endMs), details, location: 'Zoom' });
	}
	function icsFile(s) {
		const stamp = (ms) => new Date(ms).toISOString().replace(/[-:]/g, '').replace(/\.\d{3}/, '');
		const esc = (t) => String(t).replace(/\\/g, '\\\\').replace(/\n/g, '\\n').replace(/[,;]/g, (c) => '\\' + c);
		const text = [
			'BEGIN:VCALENDAR', 'VERSION:2.0', 'PRODID:-//Online Astrology Classes//Live Sessions//EN', 'CALSCALE:GREGORIAN', 'METHOD:PUBLISH',
			'BEGIN:VEVENT',
			'UID:session-' + s.id + '@' + location.hostname,
			'DTSTAMP:' + stamp(Date.now()),
			'DTSTART:' + stamp(s.startMs),
			'DTEND:' + stamp(s.endMs),
			'SUMMARY:' + esc(s.title),
			'DESCRIPTION:' + esc([s.description, 'Join from: ' + config.page + '#live-sessions'].filter(Boolean).join('\n\n')),
			'LOCATION:Zoom',
			'URL:' + config.page + '#live-sessions',
			'BEGIN:VALARM', 'TRIGGER:-PT30M', 'ACTION:DISPLAY', 'DESCRIPTION:' + esc(s.title), 'END:VALARM',
			'END:VEVENT', 'END:VCALENDAR',
		].join('\r\n');
		return URL.createObjectURL(new Blob([text], { type: 'text/calendar;charset=utf-8' }));
	}
	function addToCalendar(s) {
		const file = (s.title.replace(/[^\w]+/g, '-').replace(/^-|-$/g, '').toLowerCase() || 'live-session') + '.ics';
		return el('details', { class: 'ls-add' },
			el('summary', { class: 'lk' }, 'Add to calendar'),
			el('div', { class: 'ls-add-menu' },
				el('a', { href: googleLink(s), target: '_blank', rel: 'noopener' }, 'Google Calendar'),
				el('a', { href: '#', download: file, onclick: (e) => { e.currentTarget.href = icsFile(s); } }, 'Apple Calendar or Outlook (.ics)'),
			),
		);
	}

	function state(s) {
		const t = now();
		if (s.cancelled) return 'cancelled';
		if (t > s.endMs) return 'ended';
		if (s.link === 'private') return t >= s.startMs ? 'live-private' : 'private';
		if (s.link === 'always') return t >= s.startMs ? 'live' : 'open';
		return t >= s.startMs ? 'live' : t >= s.startMs - config.early * 60000 ? 'open' : 'soon';
	}
	function untilText(ms) {
		const minutes = Math.round((ms - now()) / 60000);
		if (minutes < 60) return 'in ' + minutes + (minutes === 1 ? ' minute' : ' minutes');
		const hours = Math.round(minutes / 60);
		if (hours < 36) return 'in ' + hours + (hours === 1 ? ' hour' : ' hours');
		const days = Math.round(hours / 24);
		return 'in ' + days + ' days';
	}
	async function fetchJoin(s) {
		joins[s.id] = 'loading';
		try {
			const url = new URL(config.join, location.href);
			url.searchParams.set('id', String(s.id));
			const res = await fetch(url, { credentials: 'same-origin', cache: 'no-store' });
			joins[s.id] = res.ok ? await res.json() : 'closed';
		} catch {
			joins[s.id] = 'error';
		}
		renderList();
	}
	function joinBlock(s) {
		const st = state(s);
		if (st === 'cancelled') return el('p', { class: 'ls-status ls-off' }, 'This session has been cancelled.');
		if (st === 'ended') return el('p', { class: 'ls-status' }, 'This session has ended.');
		if (st === 'private' || st === 'live-private') return el('p', { class: 'ls-status' }, 'The joining link is sent to registered participants. ', el('a', { class: 'lk', href: config.whatsapp }, 'Ask us on WhatsApp'));
		if (st === 'soon') return el('p', { class: 'ls-status' }, 'Starts ' + untilText(s.startMs) + '. The “Join on Zoom” button appears here 30 minutes before the start.');
		const join = joins[s.id];
		if (!join) {
			fetchJoin(s);
			return el('p', { class: 'ls-status' }, 'Getting the Zoom link…');
		}
		if (join === 'loading') return el('p', { class: 'ls-status' }, 'Getting the Zoom link…');
		if (join === 'error' || join === 'closed' || !join.url) {
			return el('p', { class: 'ls-status' }, 'The Zoom link could not be loaded. ', el('button', { type: 'button', class: 'lk ls-retry', onclick: () => fetchJoin(s) }, 'Try again'));
		}
		return el('div', { class: 'ls-join' },
			el('a', { class: 'btn', href: join.url, target: '_blank', rel: 'noopener' }, st === 'live' ? 'Join on Zoom now' : 'Join on Zoom'),
			join.meeting_id || join.passcode
				? el('p', { class: 'ls-ids' },
						join.meeting_id && ['Meeting ID ', el('b', { text: join.meeting_id })],
						join.meeting_id && join.passcode && ' · ',
						join.passcode && ['Passcode ', el('b', { text: join.passcode })])
				: null,
		);
	}

	function item(s) {
		const st = state(s);
		const d = new Date(s.startMs);
		const local = time(s.startMs) + ' – ' + time(s.endMs) + ' ' + zoneLabel(s.startMs);
		const there = time(s.startMs, s.timezone) + ' ' + zoneLabel(s.startMs, s.timezone);
		const theirs = there !== time(s.startMs) + ' ' + zoneLabel(s.startMs) ? there : null;
		const facts = [
			length(s.duration),
			s.language,
			s.audience === 'students' ? 'For enrolled students' : 'Open to everyone',
			s.course || 'All levels',
		];
		return el('li', { class: 'ls-item' + (s.cancelled ? ' is-cancelled' : '') + (st === 'live' ? ' is-live' : '') },
			el('div', { class: 'ls-date', 'aria-hidden': 'true' }, el('b', { text: String(d.getDate()) }), el('span', { text: fmt(d, { month: 'short' }) }), el('em', { text: fmt(d, { weekday: 'short' }) })),
			el('div', { class: 'ls-body' },
				el('div', { class: 'ls-tags' },
					s.kind && el('small', { class: 'ls-kind', text: s.kind }),
					st === 'live' && el('small', { class: 'ls-flag ls-flag-live', text: 'Live now' }),
					s.cancelled && el('small', { class: 'ls-flag', text: 'Cancelled' }),
				),
				el('h4', { text: s.title }),
				el('p', { class: 'ls-when' },
					el('time', { datetime: new Date(s.startMs).toISOString() }, fmt(d, { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' }) + ', ' + local),
					theirs && el('span', { text: ' · ' + theirs + ' in ' + s.timezone.split('/').pop().replace(/_/g, ' ') }),
				),
				el('ul', { class: 'ls-facts' }, facts.map((f) => el('li', { text: f }))),
				s.host && s.host !== 'Dr. Ravi Rao' && el('p', { class: 'ls-host', text: 'With ' + s.host }),
				s.description && el('div', { class: 'ls-desc' }, s.description.split(/\n{2,}/).map((p) => el('p', { text: p }))),
				el('div', { class: 'ls-acts' }, joinBlock(s), !s.cancelled && st !== 'ended' && addToCalendar(s)),
			),
		);
	}

	function renderList(fromTimer) {
		const days = byDay();
		let heading;
		let list;
		if (selected) {
			heading = fmt(new Date(selected + 'T12:00:00'), { weekday: 'long', day: 'numeric', month: 'long' });
			list = days[selected] || [];
		} else {
			heading = 'Upcoming sessions';
			list = ahead().slice(0, 4);
		}
		const children = [el('div', { class: 'ls-list-top' }, el('h3', { class: 'ls-list-h', text: heading }), selected && el('button', { type: 'button', class: 'lk ls-all', onclick: () => select(null) }, 'Show upcoming sessions'))];
		if (list.length) {
			children.push(el('ol', { class: 'ls-items' }, list.map(item)));
			if (!selected && ahead().length > list.length) {
				children.push(el('p', { class: 'ls-more' }, 'More dates are marked in the calendar.'));
			}
		} else {
			children.push(
				el('div', { class: 'ls-empty' },
					el('h3', { text: 'The next dates are being planned' }),
					el('p', { text: 'New live sessions are announced here first. Write to us on WhatsApp and we will tell you when the next one is set.' }),
					el('a', { class: 'lk', href: config.whatsapp }, 'Ask about the next session'),
				),
			);
		}
		// Keep an open "Add to calendar" menu open across the 30-second refresh.
		if (fromTimer && listNode.querySelector('details[open]')) return;
		listNode.replaceChildren(...children);
	}

	function start(list) {
		load(list);
		const next = upcoming()[0];
		const base = next ? new Date(next.startMs) : new Date(now());
		month = { y: base.getFullYear(), m: base.getMonth() };
		renderCalendar();
		renderList();
	}
	start(config.sessions);
	// A cached page may be old: ask for the latest sessions.
	fetch(config.calendar, { credentials: 'same-origin', cache: 'no-store' })
		.then((res) => (res.ok ? res.json() : null))
		.then((data) => {
			if (!data || !Array.isArray(data.sessions)) return;
			if (data.now) skew = data.now * 1000 - Date.now();
			const keep = month;
			load(data.sessions);
			month = keep;
			renderCalendar();
			renderList();
		})
		.catch(() => {});
	// Keep the buttons right as time passes (the Zoom button appears 30 minutes before the start).
	setInterval(() => {
		if (!document.hidden) renderList(true);
	}, 30000);
})();
