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
}() );
