/**
 * رویکرد با نقشه: یک بار، وقتی دیده شد، نقشهٔ کامل کشیده می‌شود؛ بعد خط برش از نیمهٔ
 * چپ رد می‌شود و هرچه پشت سرش می‌ماند فلز است.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	const TIME = 1500;

	const part = ( v, a, b ) => Math.min( 1, Math.max( 0, ( v - a ) / ( b - a ) ) );
	const soft = ( v ) => v * v * ( 3 - 2 * v );

	function make( el ) {
		const sheet = el.querySelector( '.ck-bp__sheet' );
		if ( ! sheet || ! window.IntersectionObserver || S.media( '(prefers-reduced-motion: reduce)' ) ) {
			return;
		}
		const metal = sheet.querySelector( '.ck-bp-win-metal' ), cad = sheet.querySelector( '.ck-bp-win-cad' ), cut = sheet.querySelector( '.ck-bp-cut' );
		const late = [ ...sheet.querySelectorAll( '.ck-bp-late' ) ], ink = [ ...sheet.querySelectorAll( '[pathLength]' ) ];

		const show = ( v ) => {
			const line = soft( part( v, 0, 0.5 ) ), x = -330 * ( 1 - soft( part( v, 0.46, 1 ) ) );
			ink.forEach( ( e ) => {
				e.style.strokeDasharray = line < 1 ? '1 1' : '';
				e.style.strokeDashoffset = line < 1 ? 1 - line : '';
			} );
			late.forEach( ( e ) => {
				e.style.opacity = v < 1 ? part( v, 0.28, 0.55 ) : '';
			} );
			cut.style.opacity = v < 1 ? part( v, 0.4, 0.5 ) : '';
			metal.setAttribute( 'width', 400 + x );
			cad.setAttribute( 'x', x );
			cad.setAttribute( 'width', 400 - x );
			cut.setAttribute( 'transform', 'translate(' + x + ')' );
		};

		const seen = new window.IntersectionObserver( ( list ) => {
			if ( ! list[ list.length - 1 ].isIntersecting ) {
				return;
			}
			seen.disconnect();
			let from = 0;
			const step = ( now ) => {
				from = from || now;
				const v = Math.min( 1, ( now - from ) / TIME );
				show( v );
				if ( v < 1 ) {
					requestAnimationFrame( step );
				}
			};
			requestAnimationFrame( step );
		}, { threshold: 0.45 } );

		show( 0 );
		seen.observe( sheet );
	}

	window.cnckaranBlueprint = S.widget( 'blueprint', '[data-ck-bp]', make );
}() );
