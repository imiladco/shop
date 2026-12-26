/**
 * آیتم‌های خرید مطمئن: ورود پله‌ای، یک بار، فقط اگر پایین‌تر از دید باشد.
 * بدون این اسکریپت آیتم‌ها از اول دیده می‌شوند.
 */
( function () {
	'use strict';

	function init( root ) {
		( root || document ).querySelectorAll( '[data-ck-tr]' ).forEach( function ( el ) {
			var calm = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce), (max-width: 960px)' ).matches;
			if ( el.ckReady ) {
				return;
			}
			el.ckReady = true;
			if ( calm || ! window.IntersectionObserver || el.getBoundingClientRect().top < window.innerHeight ) {
				return;
			}

			el.classList.add( 'is-waiting' );
			new window.IntersectionObserver( function ( entries, io ) {
				if ( entries[ 0 ].isIntersecting ) {
					el.classList.remove( 'is-waiting' );
					el.classList.add( 'is-seated' );
					io.disconnect();
				}
			}, { threshold: 0.35 } ).observe( el );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			init();
		} );
	} else {
		init();
	}

	window.cnckaranTrust = { init: init };
}() );
