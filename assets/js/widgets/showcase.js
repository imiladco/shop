/**
 * معرفی با نشان: ابزار یک دور لبهٔ نشان را می‌تراشد و ضخامتش بالا می‌آید؛ بعد نور و
 * زاویه با ماوس می‌چرخد و هر چند ثانیه برقی از روی فلز رد می‌شود.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	const CUT = 2300, SHINE = 1300, REST = 9000;

	function make( el ) {
		const mark = el.querySelector( '.ck-sw__mark' ), tool = el.querySelector( '.ck-sw-tool' ), tip = el.querySelector( '.ck-sw-tip' );
		if ( ! mark || ! el.classList.contains( 'is-live' ) || ! window.IntersectionObserver ) {
			return;
		}
		if ( S.media( '(prefers-reduced-motion: reduce)' ) ) {
			return;
		}
		let cut = false, inside = false, timer = 0;

		const shine = () => {
			if ( ! el.classList.contains( 'is-shine' ) ) {
				el.classList.add( 'is-shine' );
				setTimeout( () => el.classList.remove( 'is-shine' ), SHINE );
			}
		};
		const rest = () => {
			clearInterval( timer );
			timer = inside && cut ? setInterval( shine, REST ) : 0;
		};

		const carve = () => {
			const length = tool.getTotalLength ? tool.getTotalLength() : 0;
			let from = 0;
			const step = ( now ) => {
				from = from || now;
				const t = Math.min( 1, ( now - from ) / CUT ), v = t < 0.5 ? 2 * t * t : 1 - Math.pow( 2 - 2 * t, 2 ) / 2;
				const at = tool.getPointAtLength( v * length );
				const fade = Math.min( 1, ( 1 - t ) * 8 );
				tool.style.strokeDasharray = Math.min( v, 0.34 ) + ' 2';
				tool.style.strokeDashoffset = -Math.max( 0, v - 0.34 );
				tool.style.opacity = tip.style.opacity = fade;
				tip.setAttribute( 'transform', 'translate(' + at.x.toFixed( 1 ) + ' ' + at.y.toFixed( 1 ) + ') rotate(' + ( now / 2 % 360 ).toFixed( 0 ) + ')' );
				el.style.setProperty( '--grow', ( 0.12 + 0.88 * v ).toFixed( 3 ) );
				if ( t < 1 ) {
					requestAnimationFrame( step );
					return;
				}
				el.style.removeProperty( '--grow' );
				shine();
				rest();
			};
			if ( length ) {
				requestAnimationFrame( step );
			}
		};

		new window.IntersectionObserver( ( list ) => {
			const e = list[ list.length - 1 ];
			inside = e.isIntersecting;
			el.classList.toggle( 'is-off', ! inside );
			if ( ! cut && e.intersectionRatio >= 0.3 ) {
				cut = true;
				carve();
			} else {
				rest();
			}
		}, { threshold: [ 0, 0.3 ] } ).observe( mark );

		if ( ! S.media( '(hover: hover)' ) ) {
			return;
		}
		const to = [ 0, 0 ], now = [ 0, 0 ];
		let raf = 0;
		const ease = () => {
			raf = 0;
			now.forEach( ( v, i ) => {
				now[ i ] = v + ( to[ i ] - v ) * 0.12;
			} );
			mark.style.setProperty( '--tx', now[ 0 ].toFixed( 3 ) );
			mark.style.setProperty( '--ty', now[ 1 ].toFixed( 3 ) );
			if ( Math.abs( to[ 0 ] - now[ 0 ] ) + Math.abs( to[ 1 ] - now[ 1 ] ) > 0.004 ) {
				raf = requestAnimationFrame( ease );
			}
		};
		const aim = ( x, y ) => {
			to[ 0 ] = Math.max( -1, Math.min( 1, x ) );
			to[ 1 ] = Math.max( -1, Math.min( 1, y ) );
			raf = raf || requestAnimationFrame( ease );
		};
		el.addEventListener( 'pointermove', ( e ) => {
			const b = mark.getBoundingClientRect();
			aim( ( e.clientX - b.left - b.width / 2 ) / b.width * 2, ( e.clientY - b.top - b.height / 2 ) / b.height * 2 );
		}, { passive: true } );
		el.addEventListener( 'pointerleave', () => aim( 0, 0 ) );
		mark.addEventListener( 'pointerenter', () => cut && shine() );
	}

	window.cnckaranShowcase = S.widget( 'showcase', '[data-ck-sw]', make );
}() );
