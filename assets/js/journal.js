/**
 * Journal posts: Method & Sources sits closed in <details id="method"> under "Read more".
 * The brass band link "Method & Sources" (and any #method address) opens it.
 * Without JavaScript the button still opens the block.
 */
(() => {
	const block = document.getElementById('method');
	if (!block || block.tagName !== 'DETAILS') return;
	const openFromHash = () => {
		if (location.hash === '#method') block.open = true;
	};
	document.querySelectorAll('a[href="#method"]').forEach((link) => {
		link.addEventListener('click', () => {
			block.open = true;
		});
	});
	window.addEventListener('hashchange', openFromHash);
	openFromHash();
})();
