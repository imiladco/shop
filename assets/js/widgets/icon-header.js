/**
 * سربرگ آیکون: کپی شمارهٔ تماس با ماوس.
 *
 * روی کامپیوتر شماره‌گیر نیست، پس کلیک ماوس شماره را کپی می‌کند. لمس،
 * صفحه‌کلید و مرورگرِ بدون clipboard همان لینک tel: را می‌گیرند. شنونده روی
 * document است، پس محتوای تازهٔ ویرایشگر و پاپ‌آپ هم خودبه‌خود کار می‌کند.
 */
( function () {
	'use strict';

	document.addEventListener( 'click', function ( e ) {
		var link = e.target.closest && e.target.closest( 'a[data-ck-copy]' );
		var mouse = window.matchMedia && window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches;
		if ( ! link || ! e.detail || ! mouse || ! navigator.clipboard ) {
			return;
		}

		e.preventDefault();
		if ( link.ckBusy ) {
			return;
		}

		var title = link.querySelector( '.ck-sh__title' );
		var number = decodeURIComponent( link.getAttribute( 'href' ).slice( 4 ) ).replace( /^\+98/, '0' );

		navigator.clipboard.writeText( number ).then( function () {
			if ( ! title ) {
				return;
			}
			var html = title.innerHTML;
			// عرض ثابت بماند تا چیدمان نپرد
			title.style.minWidth = title.offsetWidth + 'px';
			title.style.textAlign = 'center';
			title.textContent = link.getAttribute( 'data-ck-copy' );
			title.setAttribute( 'role', 'status' );
			link.ckBusy = true;
			setTimeout( function () {
				title.innerHTML = html;
				title.style.minWidth = title.style.textAlign = '';
				title.removeAttribute( 'role' );
				link.ckBusy = false;
			}, 1600 );
		}, function () {
			window.location.href = link.href;
		} );
	} );

	/* ---------- ورود یکی‌یکی: یک بار، فقط اگر پایین‌تر از دید باشد ---------- */

	function enter( root ) {
		var calm = window.matchMedia && window.matchMedia( '(prefers-reduced-motion: reduce), (max-width: 960px)' ).matches;
		if ( calm || ! window.IntersectionObserver ) {
			return;
		}
		var rows = Array.from( ( root || document ).querySelectorAll( '[data-ck-enter]' ) );
		rows.forEach( function ( el ) {
			var widget = el.closest( '.elementor-widget' ) || el, step = 0;
			if ( el.ckReady ) {
				return;
			}
			el.ckReady = true;
			if ( widget.getBoundingClientRect().top < window.innerHeight ) {
				return;
			}
			for ( var prev = widget.previousElementSibling; prev; prev = prev.previousElementSibling ) {
				step += prev.querySelector( '[data-ck-enter]' ) ? 1 : 0;
			}
			el.style.setProperty( '--i', step );
			el.classList.add( 'is-waiting' );
			new window.IntersectionObserver( function ( entries, io ) {
				if ( entries[ 0 ].isIntersecting ) {
					el.classList.remove( 'is-waiting' );
					el.classList.add( 'is-seated' );
					io.disconnect();
				}
			}, { threshold: 0.35 } ).observe( widget );
		} );
	}

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', function () {
			enter();
		} );
	} else {
		enter();
	}

	window.cnckaranIconHeader = { init: enter };
}() );
