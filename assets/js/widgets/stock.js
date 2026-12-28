/**
 * سکشن استوک: زبانهٔ بستر زیر کشورِ انتخاب‌شده می‌نشیند، گوشهٔ هر کارت به
 * اندازهٔ دکمه‌اش بُریده می‌شود، و قطعه‌های هر کشور با انتخابش از سرور می‌آیند.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	const EASE = 'cubic-bezier(.2,.8,.2,1)', WAIT = 320;

	class Stock {
		constructor( el ) {
			const q = ( s ) => el.querySelector( s );
			this.el = el;
			this.strip = q( '.ck-lt__strip' );
			this.bed = q( '.ck-lt__bed' );
			this.head = q( '.ck-lt__head' );
			this.from = q( '.ck-lt__from' );
			this.list = q( '.ck-lt__list' );
			this.cards = {}; // شناسهٔ کشور => کارت‌ها
			this.loads = {};
			this.turn = 0;
			this.calm = S.media( '(prefers-reduced-motion: reduce)' );
			this.watchCards();
			S.seat( el, () => this.seat() );
			if ( this.from ) {
				this.source = JSON.parse( el.dataset.source );
				this.on = this.from.querySelector( '[aria-pressed=true]' );
				const soon = ( e ) => { // تا کلیک برسد، بیشترِ راه رفته شده
					const b = e.target.closest( 'button' );
					if ( b && b !== this.on && b.dataset.term !== '0' ) {
						this.load( b.dataset.term ).catch( () => {} );
					}
				};
				this.from.addEventListener( 'pointerover', ( e ) => e.pointerType === 'mouse' && soon( e ) );
				this.from.addEventListener( 'pointerdown', soon );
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
			const items = [ ...this.list.children ];
			if ( this.ro ) {
				this.ro.disconnect();
			}
			if ( window.ResizeObserver ) {
				this.ro = new window.ResizeObserver( ( seen ) => seen.forEach( ( e ) => cut( e.target ) ) );
				items.forEach( ( li ) => this.ro.observe( li ) );
			}
			items.forEach( cut );
		}

		/** قطعه‌های یک کشور از سرور؛ تا برسند همان تعداد کارتِ خالی جایشان می‌نشیند */
		pick( button ) {
			const { el, list, cards } = this, term = button.dataset.term;
			if ( button === this.on ) {
				return;
			}
			const last = this.on, was = last.dataset.term, id = ++this.turn;
			if ( ! this.busy ) {
				cards[ was ] = cards[ was ] || list.innerHTML;
				this.good = last;
			}
			this.mark( button );
			if ( cards[ term ] ) {
				this.busy = false;
				this.put( cards[ term ], button );
				return;
			}
			this.busy = true;
			el.setAttribute( 'aria-busy', 'true' );
			this.grow( () => {
				const n = Math.min( +el.dataset.show, +button.dataset.n ), wait = el.querySelector( '.ck-lt__wait' ).content;
				list.replaceChildren( ...Array.from( { length: n }, () => document.importNode( wait, true ) ) );
			} );
			this.watchCards();
			const began = Date.now();
			this.load( term ).then( ( html ) => new Promise( ( done ) => { // اسکلتونی که یک لحظه دیده شود فقط چشمک می‌زند
				setTimeout( () => done( html ), Math.max( 0, WAIT - ( Date.now() - began ) ) );
			} ) ).then( ( html ) => {
				if ( id === this.turn ) {
					this.busy = false;
					this.put( html, button );
				}
			} ).catch( () => {
				if ( id === this.turn ) { // شبکه قطع شد: همان کشور قبلی می‌ماند
					this.busy = false;
					this.mark( this.good );
					this.put( cards[ this.good.dataset.term ], this.good );
				}
			} );
		}

		/** پاسخ هر کشور تا بسته شدن صفحه می‌ماند؛ درخواستِ در راه دوباره فرستاده نمی‌شود */
		load( term ) {
			const { cards, loads, source } = this;
			if ( cards[ term ] ) {
				return Promise.resolve( cards[ term ] );
			}
			if ( ! loads[ term ] ) {
				const url = source.rest + ( source.rest.includes( '?' ) ? '&' : '?' ) + new URLSearchParams( { post_id: source.post, element_id: source.element, term } );
				loads[ term ] = fetch( url, { credentials: 'same-origin', headers: { Accept: 'application/json' } } ).then( ( res ) => {
					if ( ! res.ok ) {
						throw new Error( 'HTTP ' + res.status );
					}
					return res.json();
				} ).then( ( data ) => {
					if ( ! data.count ) {
						throw new Error( 'empty' );
					}
					return ( cards[ term ] = data.html );
				} ).finally( () => {
					delete loads[ term ];
				} );
			}
			return loads[ term ];
		}

		put( html, button ) {
			const { el, list } = this;
			this.grow( () => {
				list.innerHTML = html;
			} );
			[ ...list.children ].forEach( ( li, i ) => li.style.setProperty( '--i', i ) );
			el.removeAttribute( 'aria-busy' );
			el.classList.add( 'is-entering' );
			clearTimeout( this.entering );
			this.entering = setTimeout( () => el.classList.remove( 'is-entering' ), 900 );
			this.watchCards();
			el.querySelector( '.ck-lt__say' ).textContent = button.firstChild.textContent + '، ' + button.lastElementChild.textContent + ' قطعه';
		}

		mark( button ) {
			const { from, calm } = this;
			this.on = button;
			from.querySelectorAll( 'button' ).forEach( ( b ) => b.setAttribute( 'aria-pressed', b === button ) );
			this.el.classList.add( 'is-moving' );
			clearTimeout( this.still );
			this.still = setTimeout( () => this.el.classList.remove( 'is-moving' ), 500 );
			if ( from.scrollWidth > from.clientWidth ) {
				const b = button.getBoundingClientRect(), box = from.getBoundingClientRect();
				from.scrollBy( { left: ( b.left + b.right - box.left - box.right ) / 2, behavior: calm ? 'auto' : 'smooth' } );
			}
			this.seat();
		}

		/** بستر نرم به ارتفاع تازه می‌رسد تا پایین صفحه نپرد */
		grow( change ) {
			const { list, calm } = this, a = list.offsetHeight;
			change();
			list.scrollTo( { left: 0, behavior: 'instant' } );
			const z = list.offsetHeight;
			if ( ! calm && list.animate && a !== z ) {
				list.animate( { height: [ a + 'px', z + 'px' ] }, { duration: 320, easing: EASE } );
			}
		}
	}

	window.cnckaranStock = S.widget( 'stock', '[data-ck-lt]', ( el ) => new Stock( el ) );
}() );
