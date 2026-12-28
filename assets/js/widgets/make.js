/**
 * ساخت سفارشی: قطعهٔ کهربایی به اندازهٔ متنش بُریده می‌شود و زبانهٔ گردش در
 * صفحهٔ آبی می‌نشیند؛ روی هم که باشند، زبانه رو به پایین است.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;

	class Make {
		constructor( el ) {
			const q = ( s ) => el.querySelector( s );
			this.el = el;
			this.part = q( '.ck-ma__part' );
			this.plate = q( '.ck-ma__plate' );
			this.passes = q( '.ck-ma__passes' );
			this.say = q( '.ck-ma__say' );
			if ( this.plate ) {
				S.seat( el, () => this.seat() );
			}
		}

		seat() {
			const { el, part, plate, passes, say } = this, W = el.clientWidth, H = el.clientHeight;
			if ( ! W ) {
				return;
			}
			const side = ! S.small( el ), gap = S.num( el, '--ck-ma-slot', 10 ), R = S.num( el, '--ck-ma-r', 28 );
			const x = side ? W - say.offsetWidth : H - say.offsetTop - say.offsetHeight;
			let shapes = side ? S.split( W, H, x, S.tongues.boss( x, H / 2, 1 ), R, gap ) : S.split( H, W, x, S.tongues.boss( x, W / 2, 0.56 ), R, gap ).map( ( p ) => S.stand( p, H ) );
			if ( side && say.offsetLeft < W / 2 - 1 ) { // صفحهٔ چپ‌به‌راست: آینه
				shapes = S.split( W, H, W - say.offsetWidth, S.tongues.boss( W - say.offsetWidth, H / 2, 1 ), R, gap ).map( ( p ) => S.mirror( p, W ) );
			}
			const [ amber, slot ] = shapes;
			part.style.clipPath = S.clip( amber );
			part.firstElementChild.style.clipPath = S.clip( S.grow( amber, -1.5 ) );
			plate.style.clipPath = S.clip( slot );
			passes.innerHTML = S.rings( amber, gap, side ? 12 : 9, side ? 4 : 3, 0.5 );
			el.style.setProperty( '--kx', ( side ? ( say.offsetLeft < W / 2 - 1 ? say.offsetWidth + 28 : x - 28 ) : W / 2 ) + 'px' );
			el.style.setProperty( '--ky', ( side ? H / 2 : H - x + 16 ) + 'px' );
			el.classList.add( 'is-ready' );
		}
	}

	window.cnckaranMake = S.widget( 'make', '[data-ck-ma]', ( el ) => new Make( el ) );
}() );
