/**
 * کپی با یک کلیک:  data-ck-copy="متن"  یا روی لینک، خالی (نشانی همان لینک).
 * شمارهٔ تلفن فقط با ماوس کپی می‌شود؛ لمس و صفحه‌کلید همان tel: را می‌گیرند.
 */
( function () {
	'use strict';

	let toast, timer;

	function say( text ) {
		if ( ! toast ) {
			toast = document.createElement( 'div' );
			toast.className = 'ck-toast';
			toast.setAttribute( 'role', 'status' );
			document.body.append( toast );
		}
		toast.textContent = text;
		toast.classList.add( 'is-on' );
		clearTimeout( timer );
		timer = setTimeout( () => toast.classList.remove( 'is-on' ), 2200 );
	}

	document.addEventListener( 'click', ( e ) => {
		const el = e.target.closest( '[data-ck-copy]' ), clipboard = window.navigator.clipboard;
		if ( ! el || ! clipboard ) {
			return;
		}
		if ( /^tel:/.test( el.getAttribute( 'href' ) || '' ) && ( ! e.detail || ! window.matchMedia( '(hover: hover) and (pointer: fine)' ).matches ) ) {
			return;
		}
		e.preventDefault();
		if ( el.hash ) {
			window.history.replaceState( null, '', el.hash );
		}
		clipboard.writeText( el.dataset.ckCopy || el.href ).then( () => say( el.dataset.ckSaid || 'کپی شد' ), () => {} );
	} );

	window.cnckaranSay = say;
}() );
