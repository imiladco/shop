/**
 * پرسش‌ها و بندها: زبانهٔ بستر زیر گروهِ انتخاب‌شده می‌نشیند و فقط پرسش‌های همان گروه
 * می‌ماند. در حالت سند، فهرست کنار صفحه بندی را که می‌خوانید نشان می‌دهد.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;

	function questions( el ) {
		const tabs = el.querySelector( '.ck-qa__tabs' ), strip = el.querySelector( '.ck-qa__strip' ), bed = el.querySelector( '.ck-qa__bed' );
		const items = [ ...el.querySelectorAll( '.ck-qa__item' ) ];
		const reveal = () => { // لینکی که به یک پرسش می‌رسد همان را باز می‌کند
			const item = items.find( ( e ) => '#' + e.id === decodeURIComponent( location.hash ) );
			if ( item ) {
				item.open = true;
			}
		};
		reveal();
		window.addEventListener( 'hashchange', reveal );
		if ( ! tabs ) {
			return;
		}
		const seat = () => {
			const W = el.clientWidth, H = el.clientHeight;
			if ( ! W ) {
				return;
			}
			const gap = S.num( el, '--ck-qa-slot', 9 ), k = S.num( el, '--ck-qa-nose', 0.8 ), R = S.num( el, '--ck-qa-r', 28 );
			const y = tabs.offsetTop + tabs.offsetHeight + gap, reach = 58 * k + R;
			const b = tabs.querySelector( '[aria-pressed=true]' ).getBoundingClientRect(), at = b.left + b.width / 2 - el.getBoundingClientRect().left;
			S.split( H, W, y, S.tongues.nose( y, Math.max( reach, Math.min( W - reach, at ) ), k ), R, gap ).forEach( ( shape, i ) => {
				( i ? strip : bed ).style.clipPath = S.clip( S.lie( shape ) );
			} );
			el.classList.add( 'is-ready' );
		};
		S.seat( el, seat );
		tabs.addEventListener( 'scroll', seat, { passive: true } );
		tabs.addEventListener( 'click', ( e ) => {
			const button = e.target.closest( 'button' );
			if ( ! button ) {
				return;
			}
			tabs.querySelectorAll( 'button' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', b === button ) );
			items.forEach( ( item ) => {
				item.hidden = !! button.dataset.group && item.dataset.group !== button.dataset.group;
				if ( item.hidden ) {
					item.open = false;
				}
			} );
			if ( tabs.scrollWidth > tabs.clientWidth ) {
				const b = button.getBoundingClientRect(), box = tabs.getBoundingClientRect();
				tabs.scrollBy( { left: ( b.left + b.right - box.left - box.right ) / 2, behavior: S.media( '(prefers-reduced-motion: reduce)' ) ? 'auto' : 'smooth' } );
			}
			seat();
		} );
	}

	function contents( el ) {
		const links = [ ...el.querySelectorAll( '.ck-qa__index a' ) ], items = [ ...el.querySelectorAll( '.ck-qa__item' ) ];
		if ( ! links.length || ! window.IntersectionObserver ) {
			return;
		}
		const seen = new Set();
		const io = new window.IntersectionObserver( ( list ) => {
			list.forEach( ( e ) => seen[ e.isIntersecting ? 'add' : 'delete' ]( e.target ) );
			const at = items.findIndex( ( e ) => seen.has( e ) );
			if ( at >= 0 ) {
				links.forEach( ( a, i ) => ( i === at ? a.setAttribute( 'aria-current', 'true' ) : a.removeAttribute( 'aria-current' ) ) );
			}
		}, { rootMargin: '-18% 0px -60%' } );
		items.forEach( ( e ) => io.observe( e ) );
	}

	window.cnckaranSections = S.widget( 'sections', '[data-ck-qa]', ( el ) => ( el.classList.contains( 'is-doc' ) ? contents : questions )( el ) );
}() );
