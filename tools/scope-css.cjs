#!/usr/bin/env node
/*
 * Builds a page stylesheet from a design package: keeps only the rules whose classes appear
 * in the given HTML (the <main> part, so the package's own header and footer are left out)
 * and scopes every selector under one wrapper class, e.g. <main class="lx-page">.
 *
 *   node tools/scope-css.cjs --scope lx-page --out assets/css/pages/library-home.css \
 *     --css a.css --css b.css --html index.html --html topic.html \
 *     --keep "on lx-has" --state "lx-guest lx-student" --img-from ../img/ --img-to ../../images/library/
 *
 * --keep   extra classes set by scripts (always kept)
 * --state  classes that sit on the wrapper itself: ".lx-student .x" becomes ".lx-page.lx-student .x"
 */
'use strict';
const fs = require('fs');

const args = { css: [], html: [], keep: '', state: '', scope: '', out: '', imgFrom: '', imgTo: '', header: '' };
const argv = process.argv.slice(2);
for (let i = 0; i < argv.length; i += 2) {
	const key = argv[i].replace(/^--/, '').replace(/-(\w)/g, (m, c) => c.toUpperCase());
	if (Array.isArray(args[key])) args[key].push(argv[i + 1]);
	else args[key] = argv[i + 1];
}
if (!args.scope || !args.out || !args.css.length || !args.html.length) {
	console.error('Usage: see the comment at the top of this file.');
	process.exit(1);
}
const S = '.' + args.scope;
const stateClasses = args.state.split(/\s+/).filter(Boolean);

/* ---------- classes used by the pages ---------- */
const used = new Set(args.keep.split(/\s+/).filter(Boolean).concat(stateClasses, [args.scope]));
for (const file of args.html) {
	let html = fs.readFileSync(file, 'utf8');
	const a = html.indexOf('<main');
	if (a > -1) {
		const b = html.indexOf('<footer', a);
		html = html.slice(a, b > -1 ? b : undefined);
	}
	for (const m of html.matchAll(/\sclass="([^"]*)"/g)) m[1].split(/\s+/).forEach((c) => c && used.add(c));
}

/* ---------- a small CSS parser (rules, nested at-rules) ---------- */
function parse(css) {
	css = css.replace(/\/\*[\s\S]*?\*\//g, '');
	let i = 0;
	function block() {
		const nodes = [];
		while (i < css.length) {
			const ch = css[i];
			if (ch === '}') { i++; return nodes; }
			if (/\s/.test(ch)) { i++; continue; }
			let start = i, depthParen = 0, quote = null;
			while (i < css.length) {
				const c = css[i];
				if (quote) { if (c === quote && css[i - 1] !== '\\') quote = null; }
				else if (c === '"' || c === "'") quote = c;
				else if (c === '(') depthParen++;
				else if (c === ')') depthParen--;
				else if (!depthParen && (c === '{' || c === ';' || c === '}')) break;
				i++;
			}
			const prelude = css.slice(start, i).trim();
			if (css[i] === ';') { i++; if (prelude) nodes.push({ type: 'stmt', text: prelude }); continue; }
			if (css[i] === '}') { continue; }
			i++; // {
			if (prelude.startsWith('@')) {
				if (/^@(media|supports|container|layer)\b/.test(prelude)) nodes.push({ type: 'group', prelude, children: block() });
				else nodes.push({ type: 'raw', prelude, body: rawBody() });
			} else {
				nodes.push({ type: 'rule', selectors: splitSelectors(prelude), body: rawBody() });
			}
		}
		return nodes;
	}
	function rawBody() {
		let depth = 1, start = i, quote = null;
		while (i < css.length && depth) {
			const c = css[i];
			if (quote) { if (c === quote && css[i - 1] !== '\\') quote = null; }
			else if (c === '"' || c === "'") quote = c;
			else if (c === '{') depth++;
			else if (c === '}') depth--;
			i++;
		}
		return css.slice(start, i - 1).trim();
	}
	return block();
}

function splitSelectors(text) {
	const out = []; let depth = 0, cur = '';
	for (const c of text) {
		if (c === '(' || c === '[') depth++;
		if (c === ')' || c === ']') depth--;
		if (c === ',' && !depth) { out.push(cur.trim()); cur = ''; } else cur += c;
	}
	if (cur.trim()) out.push(cur.trim());
	return out;
}

/* ---------- keep / scope ---------- */
function classesOf(sel) {
	// classes outside :not(...)
	return [...sel.replace(/:not\([^)]*\)/g, '').matchAll(/\.(-?[_a-zA-Z][\w-]*)/g)].map((m) => m[1]);
}
function isUsed(sel) {
	return classesOf(sel).every((c) => used.has(c));
}
function scope(sel) {
	if (/^:root\b/.test(sel)) return S + sel.slice(5);
	if (/^html\b/.test(sel)) return sel; // e.g. html.lb-noscroll (lightbox), stays global
	if (/^body\b/.test(sel)) return S + sel.slice(4);
	if (/^main\b/.test(sel)) return S + sel.slice(4);
	for (const st of stateClasses) {
		const re = new RegExp('^\\.' + st + '(?![\\w-])');
		if (re.test(sel)) return S + sel;
	}
	return S + ' ' + sel;
}

function rewriteUrls(body) {
	if (!args.imgFrom) return body;
	return body.split(args.imgFrom).join(args.imgTo);
}

const images = new Set();
function emit(nodes, indent = '') {
	let out = '';
	for (const n of nodes) {
		if (n.type === 'rule') {
			const keep = n.selectors.filter(isUsed);
			if (!keep.length) continue;
			const body = rewriteUrls(n.body);
			for (const m of n.body.matchAll(/url\(\s*['"]?([^'")]+)/g)) images.add(m[1]);
			out += indent + keep.map(scope).join(',') + '{' + body + '}\n';
		} else if (n.type === 'group') {
			const inner = emit(n.children, indent + '  ');
			if (inner.trim()) out += indent + n.prelude + '{\n' + inner + indent + '}\n';
		} else if (n.type === 'raw') {
			if (/^@font-face/.test(n.prelude) || /^@keyframes|^@-webkit-keyframes/.test(n.prelude)) out += indent + n.prelude + '{' + n.body + '}\n';
		} else if (n.type === 'stmt' && /^@import/.test(n.text)) {
			// imports (fonts) are enqueued by the theme
		}
	}
	return out;
}

let result = (args.header ? args.header + '\n' : '');
for (const file of args.css) {
	const nodes = parse(fs.readFileSync(file, 'utf8'));
	result += '\n/* ---- from ' + file.replace(/\\/g, '/').split('/').slice(-2).join('/') + ' ---- */\n' + emit(nodes);
}
fs.writeFileSync(args.out, result);
console.log('wrote', args.out, result.length, 'bytes;', used.size, 'classes in the pages');
if (images.size) console.log('images:', [...images].join(' '));
