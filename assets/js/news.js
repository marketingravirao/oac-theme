// School news (The Courtyard, single-journal.php): loaded on Courtyard posts only, with news.css.

// The top line of each brass frame runs through the middle of the block title, on every screen width.
(() => {
	const place = () => {
		document.querySelectorAll('main .lx-fr').forEach(frame => {
			const title = frame.querySelector(':scope > .lx-hd h2');
			if (title) frame.style.setProperty('--ft', (title.offsetTop + title.offsetHeight / 2) + 'px');
		});
	};
	place();
	addEventListener('resize', place);
	addEventListener('load', place);
})();

// The film in the arched window: the play button starts the video, which keeps its own controls.
document.querySelectorAll('.jn-win').forEach(win => {
	const video = win.querySelector('video');
	const play = win.querySelector('.c-play');
	if (!video || !play) return;
	play.addEventListener('click', () => {
		win.classList.add('on');
		video.play();
	});
	video.addEventListener('play', () => win.classList.add('on'));
});
