/**
 * Journal pages.
 * - Posts: Method & Sources sits closed in <details id="method"> under "Read more"; the brass band
 *   link "Method & Sources" (and any #method address) opens it. Without JavaScript the button
 *   still opens the block.
 * - Landing page: the welcome film plays inside the arch of Ask Dr. Ravi Rao.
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

(() => {
	const film = document.getElementById('jr-film');
	const video = film && film.querySelector('video');
	const play = film && film.querySelector('.jr-go');
	if (!video || !play) return;
	play.addEventListener('click', () => {
		film.classList.add('on');
		video.play();
	});
	video.addEventListener('ended', () => {
		if (document.fullscreenElement) document.exitFullscreen();
		film.classList.remove('on');
	});
})();
