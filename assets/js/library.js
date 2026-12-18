/**
 * Knowledge Library article: enlarging pictures (lightbox) and the in-text videos.
 * Pictures with .library-zoom open in a dialog; in a gallery, arrows, arrow keys and a swipe move between them.
 * Videos play only while on screen, never with reduced motion, and load nothing until then.
 */
( function () {
	'use strict';

	var zooms = Array.prototype.slice.call( document.querySelectorAll( '.library-zoom' ) );
	if ( zooms.length && window.HTMLDialogElement ) {
		var dialog = document.createElement( 'dialog' );
		dialog.className = 'library-lightbox';
		dialog.setAttribute( 'aria-label', 'Enlarged picture' );
		dialog.innerHTML =
			'<button class="library-lightbox__button library-lightbox__button--close" type="button" aria-label="Close">\u00d7</button>' +
			'<button class="library-lightbox__button library-lightbox__button--previous" type="button" aria-label="Previous picture">\u2039</button>' +
			'<button class="library-lightbox__button library-lightbox__button--next" type="button" aria-label="Next picture">\u203a</button>' +
			'<figure class="library-lightbox__figure"><div class="library-lightbox__frame"><img class="library-lightbox__image" alt=""></div>' +
			'<figcaption class="library-lightbox__caption"><b class="library-lightbox__title"></b><span class="library-lightbox__credit"></span></figcaption></figure>';
		document.body.appendChild( dialog );

		var image = dialog.querySelector( 'img' );
		var title = dialog.querySelector( '.library-lightbox__title' );
		var credit = dialog.querySelector( '.library-lightbox__credit' );
		var group = [];
		var at = 0;

		var show = function ( index ) {
			at = ( index + group.length ) % group.length;
			var zoom = group[ at ];
			var source = zoom.querySelector( 'img' );
			image.src = source.currentSrc || source.src;
			image.alt = source.alt;
			title.textContent = zoom.dataset.zoomCaption || '';
			credit.textContent = zoom.dataset.zoomCredit || '';
			if ( zoom.dataset.zoomSource ) {
				credit.appendChild( document.createTextNode( credit.textContent ? ' \u00b7 ' : '' ) );
				var link = document.createElement( 'a' );
				link.href = zoom.dataset.zoomSource;
				link.rel = 'noopener';
				link.target = '_blank';
				link.textContent = 'Source';
				credit.appendChild( link );
			}
			dialog.classList.toggle( 'library-lightbox--single', group.length < 2 );
		};

		var open = function ( zoom ) {
			var gallery = zoom.closest( '.library-gallery' );
			group = gallery ? Array.prototype.slice.call( gallery.querySelectorAll( '.library-zoom' ) ) : [ zoom ];
			show( group.indexOf( zoom ) );
			document.documentElement.classList.add( 'library-no-scroll' );
			dialog.showModal();
		};

		dialog.addEventListener( 'close', function () {
			document.documentElement.classList.remove( 'library-no-scroll' );
		} );
		dialog.querySelector( '.library-lightbox__button--close' ).addEventListener( 'click', function () {
			dialog.close();
		} );
		dialog.querySelector( '.library-lightbox__button--previous' ).addEventListener( 'click', function () {
			show( at - 1 );
		} );
		dialog.querySelector( '.library-lightbox__button--next' ).addEventListener( 'click', function () {
			show( at + 1 );
		} );
		dialog.addEventListener( 'click', function ( event ) {
			if ( event.target === dialog ) {
				dialog.close();
			}
		} );
		dialog.addEventListener( 'keydown', function ( event ) {
			if ( group.length > 1 && event.key === 'ArrowLeft' ) {
				show( at - 1 );
			}
			if ( group.length > 1 && event.key === 'ArrowRight' ) {
				show( at + 1 );
			}
		} );
		var startX = null;
		dialog.addEventListener( 'touchstart', function ( event ) {
			startX = event.touches[ 0 ].clientX;
		}, { passive: true } );
		dialog.addEventListener( 'touchend', function ( event ) {
			if ( startX === null || group.length < 2 ) {
				return;
			}
			var dx = event.changedTouches[ 0 ].clientX - startX;
			if ( Math.abs( dx ) > 50 ) {
				show( at + ( dx < 0 ? 1 : -1 ) );
			}
			startX = null;
		} );

		zooms.forEach( function ( zoom ) {
			var source = zoom.querySelector( 'img' );
			if ( ! source ) {
				return;
			}
			zoom.setAttribute( 'aria-label', 'Enlarge: ' + source.alt );
			zoom.addEventListener( 'click', function ( event ) {
				if ( ! event.target.closest( 'a' ) ) {
					open( zoom );
				}
			} );
			zoom.addEventListener( 'keydown', function ( event ) {
				if ( event.key === 'Enter' || event.key === ' ' ) {
					event.preventDefault();
					open( zoom );
				}
			} );
		} );
	}

	var videos = document.querySelectorAll( '[data-library-video]' );
	if ( videos.length && 'IntersectionObserver' in window && ! window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
		var observer = new IntersectionObserver( function ( entries ) {
			entries.forEach( function ( entry ) {
				if ( entry.isIntersecting ) {
					var playing = entry.target.play();
					if ( playing ) {
						playing.catch( function () {} );
					}
				} else {
					entry.target.pause();
				}
			} );
		}, { rootMargin: '200px 0px' } );
		Array.prototype.forEach.call( videos, function ( video ) {
			observer.observe( video );
		} );
	}
}() );
