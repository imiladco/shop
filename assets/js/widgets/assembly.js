/**
 * زمینه‌های فعالیت: قطعه‌ها روی محور کنار هم جمع‌اند و با اسکرول تا جای خودشان باز
 * می‌شوند. فقط دسکتاپ؛ در موبایل، ویرایشگر و حرکتِ کم‌شده همه‌چیز از اول باز است.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;

	function make( el ) {
		const row = el.querySelector( '.ck-as__row' ), parts = [ ...el.querySelectorAll( '.ck-as__part' ) ];
		if ( ! parts.length || ! parts[ 0 ].getBBox || S.media( '(prefers-reduced-motion: reduce)' ) || document.body.classList.contains( 'elementor-editor-active' ) ) {
			return;
		}
		let raf = 0;

		/** جای هر قطعه وقتی به هم چسبیده‌اند، از راست به چپ */
		const pack = () => {
			const scale = Math.min( parts[ 0 ].clientWidth / 200, parts[ 0 ].clientHeight / 240 );
			const boxes = parts.map( ( svg ) => {
				const b = svg.firstElementChild.getBBox(), li = svg.closest( 'li' );
				return { w: ( b.width - 14 ) * scale, own: li.offsetLeft + li.offsetWidth / 2 + ( b.x + b.width / 2 - 100 ) * scale };
			} );
			let x = row.clientWidth / 2 + boxes.reduce( ( sum, b ) => sum + b.w, 0 ) / 2;
			boxes.forEach( ( b, i ) => {
				parts[ i ].style.setProperty( '--d', ( x - b.w / 2 - b.own ).toFixed( 1 ) + 'px' );
				x -= b.w;
			} );
		};
		const open = () => {
			raf = 0;
			const height = parts[ 0 ].clientHeight, view = window.innerHeight;
			const p = ( view * 0.86 - row.getBoundingClientRect().top - height ) / ( view * 0.22 );
			el.style.setProperty( '--p', S.small( el ) ? 1 : Math.pow( Math.min( 1, Math.max( 0, p ) ), 0.8 ).toFixed( 3 ) );
		};
		window.addEventListener( 'scroll', () => {
			raf = raf || requestAnimationFrame( open );
		}, { passive: true } );
		S.seat( el, () => {
			if ( ! S.small( el ) ) {
				pack();
			}
			open();
		} );
	}

	window.cnckaranAssembly = S.widget( 'assembly', '[data-ck-as]', make );
}() );
