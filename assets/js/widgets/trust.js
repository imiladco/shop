/**
 * آیتم‌های خرید مطمئن: قاب‌ها در هم قفل می‌شوند، هر مفصل با زبانه‌ای دیگر، و بار
 * اول پله‌ای سر جایشان می‌نشینند. بدون این اسکریپت قاب‌های ساده از اول دیده می‌شوند.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape, { pin, nose, tail } = S.tongues;
	// [ زبانه، جایش در ردیف، جایش در فهرست، از کدام طرف (۱ = از قبلی به بعدی)، اندازه ]
	const LOCKS = [ [ pin, 0.3, 0.3, 1, 1 ], [ nose, 0.68, 0.56, -1, 0.42 ], [ tail, 0.42, 0.36, 1, 1 ] ];

	/** برش همهٔ قاب‌ها؛ از راست به چپ حساب می‌شود و در فهرست همان خوابیده، ایستانده می‌شود */
	function cut( el ) {
		const list = el.firstElementChild, items = [ ...list.children ], W = list.clientWidth, H = list.clientHeight;
		if ( ! W || ! items.length ) {
			return;
		}
		const R = S.num( el, '--ck-tr-radius', 20 ), down = items.every( ( li ) => li.offsetWidth > W - 2 );
		const span = down ? H : W, cross = down ? W : H;
		const box = items.map( ( li ) => ( down
			? [ H - li.offsetTop - li.offsetHeight, H - li.offsetTop, 0, W ]
			: [ li.offsetLeft, li.offsetLeft + li.offsetWidth, li.offsetTop, li.offsetTop + li.offsetHeight ] ) );
		const edge = box.map( () => ( { right: [], left: [], up: 0, rise: 0 } ) );

		for ( let i = 0; i < items.length - 1; i++ ) {
			const [ near, , top, low ] = box[ i ], [ , far, top2 ] = box[ i + 1 ], gap = near - far;
			if ( gap < 0 || Math.abs( top - top2 ) > 9 ) { // ردیف بعد، یا صفحهٔ چپ‌به‌راست
				continue;
			}
			if ( down && items[ i ].classList.contains( 'is-step' ) ) { // پلهٔ مورب تا آیتم شاخص
				const c = W * 0.3, d = 18, lean = gap * 0.414;
				edge[ i ].left = [ [ near, c + d / 2, 12 ], [ near + d, c - d / 2, 12 ] ];
				edge[ i ].up = d;
				edge[ i + 1 ].right = [ [ far + d, c - d / 2 - lean, 12 ], [ far, c + d / 2 - lean, 12 ] ];
				edge[ i + 1 ].rise = d;
				continue;
			}
			const [ tongue, side, tall, way, k ] = LOCKS[ i % LOCKS.length ], c = down ? W * tall : top + ( low - top ) * side, size = k * ( down ? 0.85 : 1 );
			if ( way > 0 ) {
				edge[ i ].left = tongue( near, c, size );
				edge[ i + 1 ].right = S.split( span, cross, near, edge[ i ].left, R, gap )[ 1 ].slice( 2, 6 );
			} else {
				const x = span - far, t = tongue( x, c, size );
				edge[ i + 1 ].right = S.mirror( t, span );
				edge[ i ].left = S.mirror( S.split( span, cross, x, t, R, gap )[ 1 ].slice( 2, 6 ), span );
			}
		}

		box.forEach( ( [ near, far, top, low ], i ) => {
			const { left, right, up, rise } = edge[ i ];
			const pts = [ [ near + up, top, R ], [ far + rise, top, R ], ...right, [ far, low, R ], [ near, low, R ], ...left ];
			items[ i ].firstElementChild.style.clipPath = S.clip( down ? S.stand( pts, H ) : pts );
		} );
		el.classList.add( 'is-cut' );
	}

	function enter( el ) {
		if ( S.media( '(prefers-reduced-motion: reduce), (max-width: 960px)' ) || ! window.IntersectionObserver || el.getBoundingClientRect().top < window.innerHeight ) {
			return;
		}
		el.classList.add( 'is-waiting' );
		new window.IntersectionObserver( ( [ e ], io ) => {
			if ( e.isIntersecting ) {
				el.classList.replace( 'is-waiting', 'is-seated' );
				io.disconnect();
			}
		}, { threshold: 0.35 } ).observe( el );
	}

	window.cnckaranTrust = S.widget( 'trust', '[data-ck-tr]', ( el ) => {
		if ( el.classList.contains( 'has-joints' ) ) {
			S.seat( el, () => cut( el ) );
		}
		if ( 'entrance' in el.dataset ) {
			enter( el );
		}
	} );
}() );
