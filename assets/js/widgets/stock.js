/**
 * سکشن استوک: زبانهٔ بستر زیر کشورِ انتخاب‌شده می‌نشیند، گوشهٔ هر کارت به
 * اندازهٔ دکمه‌اش بُریده می‌شود، و با انتخاب کشور قطعه‌هایش جلو می‌آیند.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	const EASE = 'cubic-bezier(.2,.8,.2,1)';

	class Stock {
		constructor( el ) {
			const q = ( s ) => el.querySelector( s );
			this.el = el;
			this.strip = q( '.ck-lt__strip' );
			this.bed = q( '.ck-lt__bed' );
			this.head = q( '.ck-lt__head' );
			this.from = q( '.ck-lt__from' );
			this.list = q( '.ck-lt__list' );
			this.items = [ ...this.list.children ];
			this.show = +el.dataset.show;
			this.calm = S.media( '(prefers-reduced-motion: reduce)' );
			this.watchCards();
			S.seat( el, () => this.seat() );
			if ( this.from ) {
				this.from.addEventListener( 'click', ( e ) => e.target.closest( 'button' ) && this.pick( e.target.closest( 'button' ) ) );
				this.from.addEventListener( 'scroll', () => this.seat(), { passive: true } );
			}
		}

		/** نوار و بستر */
		seat() {
			const { el, from, bed, strip } = this, W = el.clientWidth, H = el.clientHeight;
			if ( ! W ) {
				return;
			}
			const gap = S.num( el, '--ck-lt-slot', 9 ), k = S.num( el, '--ck-lt-nose', 0.8 ), R = S.num( el, '--ck-lt-r', 28 ), row = from || this.head;
			const y = row.offsetTop + row.offsetHeight + gap, reach = 58 * k + R;
			let at = W / 2;
			if ( from ) {
				const b = from.querySelector( '[aria-pressed=true]' ).getBoundingClientRect();
				at = b.left + b.width / 2 - el.getBoundingClientRect().left;
			}
			// بدون کشور، زبانه‌ای هم نیست: دو تکهٔ ساده
			const tongue = S.tongues.nose( y, Math.max( reach, Math.min( W - reach, at ) ), from ? k : 0.001 );
			S.split( H, W, y, tongue, R, gap ).forEach( ( shape, i ) => {
				( i ? strip : bed ).style.clipPath = S.clip( S.lie( shape ) );
			} );
			el.classList.add( 'is-ready' );
		}

		watchCards() {
			const cut = ( li ) => {
				const W = li.offsetWidth, H = li.offsetHeight, get = li.querySelector( '.ck-lt__get' );
				if ( ! W ) {
					return;
				}
				const x = get.offsetWidth + 7, y = H - get.offsetHeight - 7, R = S.num( li, '--ck-lt-cr', 22 );
				li.firstElementChild.style.clipPath = S.clip( [ [ 0, 0, R ], [ W, 0, R ], [ W, H, R ], [ x, H, R * 0.64 ], [ x, y, R ], [ 0, y, R * 0.64 ] ] );
			};
			if ( window.ResizeObserver ) {
				const ro = new window.ResizeObserver( ( seen ) => seen.forEach( ( e ) => cut( e.target ) ) );
				this.items.forEach( ( li ) => ro.observe( li ) );
			}
			this.items.forEach( cut );
		}

		/** قطعه‌های کشور جلو می‌آیند؛ بقیه یک پله عقب‌تر در دید می‌مانند */
		pick( button ) {
			const { items, list, calm } = this, land = button.dataset.from, hit = ( li ) => ! land || li.dataset.land === land;
			this.from.querySelectorAll( 'button' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', b === button ) );
			this.el.classList.add( 'is-moving' );
			clearTimeout( this.still );
			this.still = setTimeout( () => this.el.classList.remove( 'is-moving' ), 500 );
			if ( this.from.scrollWidth > this.from.clientWidth ) {
				const b = button.getBoundingClientRect(), box = this.from.getBoundingClientRect();
				this.from.scrollBy( { left: ( b.left + b.right - box.left - box.right ) / 2, behavior: calm ? 'auto' : 'smooth' } );
			}
			this.seat();

			const was = new Map( items.map( ( li ) => [ li, li.offsetWidth ? li.getBoundingClientRect() : null ] ) );
			list.scrollTo( { left: 0, behavior: 'instant' } );
			const next = [ ...items.filter( hit ), ...items.filter( ( li ) => ! hit( li ) ) ];
			list.append( ...next );
			next.forEach( ( li, i ) => {
				li.classList.toggle( 'is-off', ! hit( li ) );
				li.classList.toggle( 'is-extra', i >= this.show );
			} );
			if ( calm || ! list.animate ) {
				return;
			}
			next.slice( 0, this.show ).forEach( ( li ) => {
				const a = was.get( li ), z = li.getBoundingClientRect();
				if ( ! a ) {
					li.animate( { opacity: [ 0, 1 ] }, { duration: 320, easing: EASE } );
				} else if ( a.left !== z.left || a.top !== z.top ) {
					li.animate( { translate: [ `${ a.left - z.left }px ${ a.top - z.top }px`, '0 0' ] }, { duration: 450, easing: EASE } );
				}
			} );
		}
	}

	window.cnckaranStock = S.widget( 'stock', '[data-ck-lt]', ( el ) => new Stock( el ) );
}() );
