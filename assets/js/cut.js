/**
 * نقشه‌ای که نیمی‌اش جسم واقعی است: یک بار، وقتی دیده شد، نقشهٔ کامل کشیده می‌شود و خط برش
 * از رویش رد می‌شود؛ بعد خط دنبال نشانگر یا انگشت می‌رود و با رها شدن سر جایش برمی‌گردد.
 *
 *   cnckaranCut( svg, { p, size, reach, time } )   p = پیشوند کلاس‌ها، size = پهنای هر نیمه
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	const part = ( v, a, b ) => Math.min( 1, Math.max( 0, ( v - a ) / ( b - a ) ) );
	const soft = ( v ) => v * v * ( 3 - 2 * v );

	window.cnckaranCut = function ( sheet, { p, size, reach, time } ) {
		if ( ! sheet || ! window.IntersectionObserver || S.media( '(prefers-reduced-motion: reduce)' ) ) {
			return;
		}
		const metal = sheet.querySelector( `.${ p }-win-metal` ), cad = sheet.querySelector( `.${ p }-win-cad` ), cut = sheet.querySelector( `.${ p }-cut` );
		const late = [ ...sheet.querySelectorAll( `.${ p }-late` ) ], ink = [ ...sheet.querySelectorAll( '[pathLength]' ) ];

		const move = ( x ) => {
			metal.setAttribute( 'width', size + x );
			cad.setAttribute( 'x', x );
			cad.setAttribute( 'width', size - x );
			cut.setAttribute( 'transform', 'translate(' + x + ')' );
		};
		const show = ( v ) => {
			const line = soft( part( v, 0, 0.5 ) );
			ink.forEach( ( e ) => {
				e.style.strokeDasharray = line < 1 ? '1 1' : '';
				e.style.strokeDashoffset = line < 1 ? 1 - line : '';
			} );
			late.forEach( ( e ) => {
				e.style.opacity = v < 1 ? part( v, 0.28, 0.55 ) : '';
			} );
			cut.style.opacity = v < 1 ? part( v, 0.4, 0.5 ) : '';
			move( -reach * ( 1 - soft( part( v, 0.46, 1 ) ) ) );
		};

		const follow = () => {
			let at = 0, goal = 0, running = false;
			const step = () => {
				at = Math.abs( goal - at ) < 0.4 ? goal : at + ( goal - at ) * 0.16;
				move( at );
				running = at !== goal;
				if ( running ) {
					requestAnimationFrame( step );
				}
			};
			const go = ( x ) => {
				goal = x;
				if ( ! running && at !== goal ) {
					running = true;
					requestAnimationFrame( step );
				}
			};
			sheet.addEventListener( 'pointermove', ( e ) => {
				const box = cut.parentNode.getScreenCTM(); // محور خط برش، با چرخش خودش
				if ( box ) {
					const x = new window.DOMPoint( e.clientX, e.clientY ).matrixTransform( box.inverse() ).x;
					go( Math.max( -reach, Math.min( reach, x ) ) );
				}
			} );
			[ 'pointerleave', 'pointercancel' ].forEach( ( name ) => sheet.addEventListener( name, () => go( 0 ) ) );
		};

		const seen = new window.IntersectionObserver( ( list ) => {
			if ( ! list[ list.length - 1 ].isIntersecting ) {
				return;
			}
			seen.disconnect();
			let from = 0;
			const step = ( now ) => {
				from = from || now;
				const v = Math.min( 1, ( now - from ) / time );
				show( v );
				if ( v < 1 ) {
					requestAnimationFrame( step );
				} else {
					follow();
				}
			};
			requestAnimationFrame( step );
		}, { threshold: 0.4 } );

		show( 0 );
		seen.observe( sheet );
	};
}() );
