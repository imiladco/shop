/** سربرگ با قطعه: خط برش، باز و بسته بودن دفتر، جستجو در پرسش‌های همین برگه و چاپ. */
( function () {
	'use strict';

	function find( el, form ) {
		const input = form.querySelector( 'input' ), told = el.querySelector( '.ck-in__told' ), ask = form.querySelector( '.ck-in__ask' ), chat = ask && ask.href;
		const look = () => {
			const detail = { text: input.value, found: null };
			window.dispatchEvent( new CustomEvent( 'cnckaran:find', { detail } ) );
			told.textContent = detail.found === null ? '' : detail.found ? detail.found.toLocaleString( 'fa-IR' ) + ' پرسش پیدا شد' : 'جواب این پرسش اینجا نیست' + ( ask ? '؛ با دکمهٔ «' + ask.textContent.trim() + '» همین را برای کارشناس بفرستید.' : '.' );
			if ( ask ) {
				const url = new URL( chat ), text = input.value.trim();
				if ( text ) {
					url.searchParams.set( 'text', 'سلام، ' + text );
				}
				ask.href = url.href.replace( /\+/g, '%20' ); // واتساپ + را فاصله نمی‌خواند
			}
			return detail.at;
		};
		input.addEventListener( 'input', look );
		form.addEventListener( 'submit', ( e ) => {
			e.preventDefault();
			const list = look();
			if ( list ) {
				list.scrollIntoView( { block: 'start', behavior: window.cnckaranShape.media( '(prefers-reduced-motion: reduce)' ) ? 'auto' : 'smooth' } );
			}
		} );
	}

	window.cnckaranIntro = window.cnckaranShape.widget( 'intro', '[data-ck-in]', ( el ) => {
		const sheet = el.querySelector( '.ck-in__sheet' ), now = el.querySelector( '.ck-in__now' ), form = el.querySelector( '.ck-in__find' ), print = el.querySelector( '[data-ck-print]' );
		window.cnckaranCut( sheet, { p: 'ck-in', size: 900, reach: +sheet.dataset.reach, time: 1300 } );
		if ( now ) {
			window.cnckaranClock.watch( now.dataset.hours, ( { open, text } ) => {
				now.hidden = ! text;
				now.classList.toggle( 'is-open', open );
				now.lastElementChild.textContent = text;
			} );
		}
		if ( form ) {
			find( el, form );
		}
		if ( print ) {
			print.addEventListener( 'click', () => window.print() );
		}
	} );
}() );
