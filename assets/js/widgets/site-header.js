/**
 * هدر سایت: ریل دسته‌ها و پنل انبار، جمع شدن با اسکرول، جستجوی زنده، و ناو
 * موبایل با پنل انبار و پنل تماس. پنجره‌های استعلام و سفارش ساخت در quote.js و craft.js هستند.
 *
 * همهٔ متن‌ها، عددها و لینک‌ها در HTML هستند؛ اینجا فقط رفتار است. مرز موبایل
 * از المنتور می‌آید (data-ck-hd → edge).
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	const EASE = 'cubic-bezier(.2,.8,.2,1)';
	const FA = '۰۱۲۳۴۵۶۷۸۹';
	const TAB = 68, SMALL = 52; // ارتفاع قطعهٔ آبی روی ریل و در نوار جمع‌وجور

	const fix = ( n ) => +n.toFixed( 2 );
	const fa = ( v ) => String( v ).replace( /\d/g, ( d ) => FA[ d ] );
	const en = ( v ) => String( v ).replace( /[۰-۹]/g, ( d ) => FA.indexOf( d ) ).replace( /[٠-٩]/g, ( d ) => '٠١٢٣٤٥٦٧٨٩'.indexOf( d ) );
	const safe = ( t ) => String( t ).replace( /[&<>"']/g, ( c ) => '&#' + c.charCodeAt( 0 ) + ';' );
	/** مفصل افقی که خوابانده شده: زبانه رو به بالا */
	const lie = S.lie;
	/** گفتگوی واتساپ با متن آماده */
	const link = ( chat, text ) => chat + ( chat.indexOf( '?' ) < 0 ? '?' : '&' ) + 'text=' + encodeURIComponent( text );

	/** خانهٔ شماره: هنگام نوشتن دسته‌بندی می‌شود؛ خطا جای برچسب می‌نشیند و با اولین تغییر می‌رود */
	function phone( hd, input, after ) {
		const field = input.closest( '.ck-hd__fld' ), label = field.querySelector( '[data-label]' ), hint = label.textContent;
		const number = () => en( input.value ).replace( /[^\d+]/g, '' ).replace( /^(\+|00)?98/, '0' ).replace( /^9(?=\d{9}$)/, '09' );
		const valid = () => /^0\d{10}$/.test( number() );
		const mark = ( text ) => {
			field.classList.toggle( 'is-bad', !! text );
			label.textContent = text || hint;
			input.setAttribute( 'aria-invalid', !! text );
		};
		hd.on( input, 'input', () => {
			const d = number();
			if ( input.selectionStart === input.value.length && /^0\d*$/.test( d ) ) {
				const a = d[ 1 ] === '9' ? 4 : 3;
				input.value = fa( [ d.slice( 0, a ), d.slice( a, 7 ), d.slice( 7, 11 ) ].filter( Boolean ).join( ' ' ) );
			}
			mark( '' );
			field.classList.toggle( 'is-ok', valid() );
			if ( after ) {
				after();
			}
		} );
		return {
			number,
			valid,
			check() {
				mark( valid() ? '' : 'شمارهٔ ۱۱ رقمی، با صفر اول' );
				if ( ! valid() ) {
					input.focus();
				}
				return valid();
			},
			clear() {
				mark( '' );
				field.classList.remove( 'is-ok' );
			},
		};
	}

	/** صفحه‌کلید گوشی باز است؟ گوشیِ خوابیده هم کوتاه است، پس کوتاهی به‌تنهایی نشانه نیست */
	function typing( view ) {
		const e = document.activeElement, writes = !! e && e.matches( 'textarea, input:not([type=radio]):not([type=file])' );
		return innerHeight - view.height * view.scale > 120 || ( writes && view.height < 520 );
	}

	/* ---------- عددی که رقم‌هایش می‌چرخند ---------- */

	const reels = new WeakMap();

	/** هر ستون هم‌عرض رقمی است که در پنجره‌اش دیده می‌شود، تا چیزی بریده نشود یا نپرد */
	function roll( el, n, calm, spin, order ) {
		let m = reels.get( el );
		if ( ! m ) {
			el.innerHTML = '<i class="ck-hd__sr"></i><i class="ck-hd__reel" aria-hidden="true"></i>';
			reels.set( el, m = { box: el.lastChild, cols: [] } );
		}
		el.firstChild.textContent = fa( n );
		const digits = [ ...String( n ) ].reverse().map( Number );
		while ( m.cols.length < digits.length ) {
			m.box.insertAdjacentHTML( 'afterbegin', '<i><u>' + [ ...FA + FA ].map( ( d ) => '<s>' + d + '</s>' ).join( '' ) + '</u></i>' );
			m.cols.push( { el: m.box.firstChild, at: 0, show: 0 } );
		}
		const still = calm || ! m.box.offsetParent, long = spin ? 1250 : 700, wait = spin ? 280 + ( order || 0 ) * 55 : 0;
		m.cols.forEach( ( c, i ) => {
			const on = i < digits.length;
			c.w = [ ...c.el.querySelectorAll( 's' ) ].map( ( s ) => s.offsetWidth );
			c.from = c.at = spin ? 0 : c.at;
			c.was = spin ? +on : c.show;
			c.will = +on;
			c.to = on ? digits[ i ] + 10 : c.at;
		} );
		cancelAnimationFrame( m.raf );
		let t0;
		const step = ( t ) => {
			let busy = false;
			t0 = t0 === undefined ? t : t0;
			m.cols.forEach( ( c, i ) => {
				const x = still ? 1 : Math.min( 1, Math.max( 0, ( t - t0 - wait - i * ( spin ? 130 : 60 ) ) / long ) ), p = 1 - Math.pow( 1 - x, 4 );
				busy = busy || x < 1;
				c.at = c.from + ( c.to - c.from ) * p;
				c.show = c.was + ( c.will - c.was ) * p;
				const k = Math.floor( c.at ), next = c.w[ k + 1 ] === undefined ? c.w[ k ] : c.w[ k + 1 ];
				c.el.style.width = c.show ? fix( ( c.w[ k ] + ( next - c.w[ k ] ) * ( c.at - k ) ) * c.show + 6 ) + 'px' : '6px';
				c.el.firstChild.style.translate = '0 ' + fix( c.at * -5 ) + '%';
				c.el.style.opacity = c.show;
			} );
			if ( busy ) {
				m.raf = requestAnimationFrame( step );
			}
		};
		if ( still ) {
			step( 0 );
			// پنهان بود و عرض رقم‌ها صفر خوانده شد؛ ستون بی‌عرضِ ثابت درست می‌ماند
			m.cols.forEach( ( c ) => {
				if ( ! c.w[ 10 ] ) {
					c.el.style.width = '';
				}
			} );
		} else {
			step( performance.now() );
			t0 = undefined;
			m.raf = requestAnimationFrame( step );
		}
	}

	/* ---------- ریل دسته‌ها ---------- */

	/** مرز قطعهٔ آبی: [زبانه چپ، راست، پنل چپ، راست، پایین، -، ارتفاع زبانه]؛ بسته که باشد همه‌اش زبانه است */
	function outline( [ a, b, l, r, h, , T ] ) {
		const c = T * 0.28, t = T + 10, R = Math.min( 28, Math.max( 0, ( h - t ) / 2 ) );
		const lj = Math.min( 18, Math.abs( a - l ) / 2 ), rj = Math.min( 18, Math.abs( r - b ) / 2 );
		const all = h < t + 1
			? [ [ a, 0, c ], [ b, 0, c ], [ b, h, c ], [ a, h, c ] ]
			: [ [ a, 0, c ], [ b, 0, c ], [ b, t, rj ], [ r, t, Math.min( R, rj * 2 ) ], [ r, h, 28 ], [ l, h, 28 ], [ l, t, Math.min( R, lj * 2 ) ], [ a, t, lj ] ]
				.filter( ( [ x, y ], i, p ) => {
					const [ u, v ] = p[ ( i + p.length - 1 ) % p.length ];
					return Math.hypot( x - u, y - v ) > 0.5;
				} );
		return all.map( ( [ x, y, q ], i ) => {
			const [ u, v ] = all[ ( i + all.length - 1 ) % all.length ], [ m, n ] = all[ ( i + 1 ) % all.length ];
			const d = Math.hypot( u - x, v - y ), e = Math.hypot( m - x, n - y ), side = ( x - u ) * ( n - y ) - ( y - v ) * ( m - x ), pen = i ? 'L' : 'M';
			if ( Math.abs( side ) < 0.5 ) {
				return pen + fix( x ) + ' ' + fix( y );
			}
			q = Math.min( q, d / 2, e / 2 );
			return pen + fix( x + ( u - x ) / d * q ) + ' ' + fix( y + ( v - y ) / d * q ) + 'A' + fix( q ) + ' ' + fix( q ) + ' 0 0 ' + ( side > 0 ? 1 : 0 ) + ' ' + fix( x + ( m - x ) / e * q ) + ' ' + fix( y + ( n - y ) / e * q );
		} ).join( '' ) + 'Z';
	}

	class Rail {
		constructor( hd ) {
			const el = hd.el, q = ( s ) => el.querySelector( s );
			this.hd = hd;
			this.rail = q( '.ck-hd__plate' );
			this.puck = q( '.ck-hd__puck' );
			this.store = q( '.ck-hd__store' );
			this.recall = q( '.ck-hd__recall' );
			this.make = q( '.ck-hd__make' );
			this.pin = q( '.ck-hd__pin' );
			this.sum = q( '.ck-hd__sum' );
			this.stations = [ ...el.querySelectorAll( '.ck-hd__st' ) ];
			this.first = this.stations[ 0 ];
			this.links = [ ...this.store.querySelectorAll( '.ck-hd__cell' ) ];
			this.home = this.station = hd.data.home;
			this.now = [ 0, 0, 0, 0, TAB, 0, TAB ];
			this.speed = this.now.map( () => 0 );
			this.centers = [];
			this.width = this.edge = this.raf = this.last = 0;
			this.listen();
			// عرض ریل بی‌خبر هم عوض می‌شود: رسیدن استایل صفحه، نوار اسکرول
			if ( window.ResizeObserver ) {
				new window.ResizeObserver( () => requestAnimationFrame( () => {
					if ( hd.wide && this.width && Math.abs( this.rail.offsetWidth - this.width ) > 0.5 ) {
						this.fit();
					}
				} ) ).observe( this.rail );
			}
		}

		get open() {
			return this.store.classList.contains( 'is-open' );
		}

		/** بریدگی سفید صفحه؛ لبه‌هایش باز می‌شود تا تکه‌های خاکستری دو طرف گوشهٔ گرد بگیرند */
		slot( a, b ) {
			const L = Math.max( this.edge, a - 5 ), R = Math.min( this.width, b + 5 ), p = fix( Math.min( 16, L - this.edge ) ), q = fix( Math.min( 16, this.width - R ) );
			return `M${ fix( L - p ) } 0A${ p } ${ p } 0 0 1 ${ fix( L ) } ${ p }V${ fix( TAB - p ) }A${ p } ${ p } 0 0 1 ${ fix( L - p ) } ${ TAB }H${ fix( R + q ) }A${ q } ${ q } 0 0 1 ${ fix( R ) } ${ fix( TAB - q ) }V${ q }A${ q } ${ q } 0 0 1 ${ fix( R + q ) } 0Z`;
		}

		drawKey() {
			if ( ! this.make ) {
				return;
			}
			const w = this.make.offsetWidth, h = this.make.offsetHeight, tip = parseFloat( getComputedStyle( this.make ).getPropertyValue( '--ck-hd-tip' ) ) || 44;
			const d = S.path( S.sideKey( { W: w, H: h, x: 0, tip: -tip, cy: h / 2, a: 16, b: 22, R: 20, F: 8, r: 11, gap: 5 } )[ 0 ] );
			this.make.querySelectorAll( '.ck-hd__key path' ).forEach( ( p ) => {
				p.setAttribute( 'd', d );
				p.setAttribute( 'transform', `matrix(-1 0 0 1 ${ w } 0)` );
			} );
		}

		follow() {
			if ( this.goal[ 1 ] === this.goal[ 3 ] ) {
				this.now[ 3 ] = this.now[ 1 ]; // یک لبهٔ راستِ صاف
			}
			const [ a, b, l, r, h, y, T ] = this.now.map( ( v, i ) => i < 4 ? Math.min( this.width, Math.max( 0, v ) ) : v );
			const d = outline( [ a, b, l, r, h, y, T ] ), [ slot, ring, blue ] = this.puck.querySelectorAll( 'path' );
			slot.setAttribute( 'd', y > -2 && ! this.hd.tucked ? this.slot( a, b ) : '' );
			ring.setAttribute( 'd', d );
			blue.setAttribute( 'd', d );
			this.puck.style.transform = `translateY(${ fix( y ) }px)`;
			this.stations.forEach( ( e, i ) => e.classList.toggle( 'is-seated', y > -20 && this.centers[ i ] > a && this.centers[ i ] < b ) );
			this.store.style.transform = `translate(${ fix( l ) }px, ${ fix( y + T + 10 ) }px)`;
			this.store.style.clipPath = `inset(-10px ${ fix( Math.max( 0, this.W - r + l ) ) }px ${ fix( Math.max( 0, this.H + T + 10 - h ) ) }px 0 round 0 0 28px 28px)`;
		}

		/** هفت فنر، مرز را از جایی به جای دیگر می‌برند؛ گام‌های کوتاه تا دستگاه کند هم همان حرکت را ببیند */
		glide( ts ) {
			const dt = Math.min( 0.08, ( ts - this.last ) / 1000 || 0.016 ) / 8;
			this.last = ts;
			for ( let s = 0; s < 8; s++ ) {
				this.now.forEach( ( v, i ) => {
					this.speed[ i ] += ( ( this.goal[ i ] - v ) * 340 - this.speed[ i ] * ( i < 2 ? 27 : 36 ) ) * dt;
					this.now[ i ] += this.speed[ i ] * dt;
				} );
			}
			if ( this.now.some( ( v, i ) => Math.abs( this.goal[ i ] - v ) > 0.2 || Math.abs( this.speed[ i ] ) > 4 ) ) {
				this.follow();
				this.raf = requestAnimationFrame( ( t ) => this.glide( t ) );
			} else {
				this.settle();
			}
		}

		settle() {
			cancelAnimationFrame( this.raf );
			this.raf = 0;
			this.now = this.goal.slice();
			this.speed.fill( 0 );
			this.store.style.visibility = '';
			this.follow();
		}

		/** قطعه را به خانه‌ای ببر، یا در نوار جمع‌وجور به آیکونش؛ در خانهٔ انبار می‌تواند باز شود */
		turn( id, open, jump ) {
			clearTimeout( this.wait );
			const was = this.open, a = this.rail.getBoundingClientRect(), calm = this.hd.calm;
			open = !! open;
			if ( ! a.width ) {
				return;
			}
			const seat = ( this.stations.find( ( e ) => e.dataset.st === id ) || this.first ).getBoundingClientRect();
			let left = seat.left, w = seat.width, y = 0, T = TAB;
			if ( this.hd.tucked ) {
				const row = this.recall.parentNode, at = row.getBoundingClientRect();
				w = 80;
				T = SMALL;
				left = this.recall.previousElementSibling.getBoundingClientRect().left - parseFloat( getComputedStyle( row ).columnGap ) - w;
				y = at.top + ( at.height - T ) / 2 - a.top;
			}
			if ( open && ! was && ! calm ) {
				this.links.forEach( ( e, i ) => e.animate( { opacity: [ 0, 1 ], translate: [ '0 -12px', '0 0' ] }, { duration: 380, delay: 90 + i * 35, easing: EASE, fill: 'backwards' } ) );
			}
			if ( was !== open ) {
				this.pinTo();
			}
			this.station = id;
			this.store.classList.toggle( 'is-open', open );
			this.store.inert = ! open;
			if ( open && ! was ) {
				this.store.querySelectorAll( '[data-roll]' ).forEach( ( e, i ) => {
					if ( ! e.closest( '[hidden]' ) ) {
						roll( e, +en( ( e.querySelector( '.ck-hd__sr' ) || e ).textContent ), calm, true, i );
					}
				} );
			}
			if ( was && ! open ) {
				this.store.style.visibility = 'visible'; // تا شکل رویش بسته شود
			}
			[ this.first, this.recall ].forEach( ( e ) => e.setAttribute( 'aria-expanded', open ) );
			this.centers = this.stations.map( ( e ) => {
				const c = e.getBoundingClientRect();
				return c.left - a.left + c.width / 2;
			} );
			this.drawKey();
			this.width = a.width;
			this.edge = this.make ? this.make.offsetWidth + 5 : 0;
			this.W = this.store.offsetWidth;
			this.H = this.store.offsetHeight;
			w = Math.round( w );
			const x = Math.round( left - a.left ), right = Math.max( x + w, this.W ); // پیکسل درست، لبهٔ تیز
			this.goal = open ? [ x, x + w, right - this.W, right, T + 10 + this.H, y, T ] : [ x, x + w, x, x + w, T, y, T ];
			if ( jump || calm ) {
				this.settle();
			} else if ( ! this.raf ) {
				this.last = 0;
				this.raf = requestAnimationFrame( ( t ) => this.glide( t ) );
			}
		}

		/** کارت عکس‌دار، شمارش دستهٔ زیر ماوس را می‌گوید */
		tell( i ) {
			const { all, items, few } = this.hd.data, card = this.sum, [ n, fresh, used ] = i === undefined ? all : items[ i ], small = i === undefined && n < few;
			if ( card.dataset.of === String( i ) ) {
				return;
			}
			card.dataset.of = String( i );
			card.classList.toggle( 'is-few', small );
			const b = card.querySelector( 'b' ), calm = this.hd.calm;
			if ( small ) {
				reels.delete( b );
				b.textContent = 'همهٔ قطعات';
			} else {
				roll( b, n, calm );
			}
			card.querySelector( ':scope > span' ).textContent = small ? 'نو و استوک' : 'قلم کالا در انبار';
			card.querySelectorAll( 'em' ).forEach( ( e, k ) => {
				const count = k ? used : fresh;
				e.hidden = ! count;
				if ( count ) {
					roll( e.querySelector( 'i' ), count, calm );
				}
			} );
		}

		pinTo( a ) {
			const i = a && a.dataset.cell, cell = !! a && a !== this.sum;
			if ( this.sum.dataset.of !== undefined || cell ) {
				this.tell( i !== undefined && i !== null && this.hd.data.items[ i ][ 0 ] ? +i : undefined );
			}
			this.links.forEach( ( e ) => e.classList.toggle( 'is-on', cell && e === a ) );
			if ( ! cell ) {
				this.pin.classList.remove( 'is-in' );
				return;
			}
			this.pin.style.setProperty( '--px', a.offsetLeft + 'px' );
			this.pin.style.setProperty( '--py', a.offsetTop + 'px' );
			requestAnimationFrame( () => this.pin.classList.add( 'is-in' ) );
		}

		later( id, open, ms ) {
			clearTimeout( this.wait );
			this.wait = setTimeout( () => this.turn( id, open ), ms );
		}

		rest() {
			if ( this.hd.wide ) {
				this.later( this.home, false, 200 );
			}
		}

		opener() {
			return this.hd.tucked ? this.recall : this.first;
		}

		listen() {
			const { rail, store, recall, first, links, hd } = this, on = hd.on.bind( hd );
			let falling = false; // در راه پایین رفتن به پنل ممکن است از روی خانهٔ کناری رد شود
			on( rail, 'pointermove', ( e ) => {
				falling = e.movementY > 0;
			} );
			this.stations.forEach( ( e ) => {
				const id = e.dataset.st, all = id === 'all';
				on( e, 'pointerenter', ( ev ) => {
					if ( ev.pointerType === 'mouse' && hd.wide ) {
						this.later( id, all, all ? 110 : this.open ? ( falling ? 320 : 110 ) : 40 );
					}
				} );
				on( e, 'focus', () => {
					if ( e.matches( ':focus-visible' ) && hd.wide ) {
						this.turn( id, all );
					}
				} );
			} );
			// لمس، اول پنل را باز می‌کند؛ با ماوس از قبل باز است و کلیک به فروشگاه می‌رود
			on( first, 'click', ( e ) => {
				if ( hd.wide && e.detail && ! this.open ) {
					e.preventDefault();
					this.turn( 'all', true );
				}
			} );
			[ first, recall ].forEach( ( b ) => on( b, 'keydown', ( e ) => {
				if ( e.key === 'ArrowDown' && hd.wide ) {
					e.preventDefault();
					this.turn( 'all', true );
					links[ 0 ].focus();
				}
			} ) );
			on( recall, 'pointerenter', ( e ) => {
				if ( e.pointerType === 'mouse' ) {
					this.later( 'all', true, 90 );
				}
			} );
			on( recall, 'pointerleave', () => this.rest() );
			on( recall, 'focus', () => {
				if ( recall.matches( ':focus-visible' ) ) {
					this.turn( 'all', true );
				}
			} );
			on( recall, 'click', () => this.turn( 'all', true ) );
			on( recall, 'focusout', ( e ) => {
				if ( ! store.contains( e.relatedTarget ) ) {
					this.rest();
				}
			} );
			links.forEach( ( a ) => [ 'pointerenter', 'focus' ].forEach( ( type ) => on( a, type, () => this.pinTo( a ) ) ) );
			on( store, 'pointerenter', () => clearTimeout( this.wait ) );
			on( store, 'keydown', ( e ) => {
				// سه‌تا در هر ردیف و کارت عکس‌دار ستون آخر
				const i = links.indexOf( document.activeElement ), n = links.length - 1;
				const to = { ArrowLeft: i === n ? i : i % 3 === 2 ? n : i + 1, ArrowRight: i === n ? Math.min( 2, n - 1 ) : i % 3 ? i - 1 : i, ArrowDown: i + 3 < n ? i + 3 : i, ArrowUp: i < 3 ? -1 : i === n ? i : i - 3 }[ e.key ];
				if ( to !== undefined ) {
					e.preventDefault();
					( links[ to ] || this.opener() ).focus();
				}
			} );
			on( rail, 'pointerleave', () => this.rest() );
			if ( this.make ) {
				on( this.make, 'pointerenter', () => this.rest() );
			}
			on( rail, 'focusout', ( e ) => {
				if ( e.relatedTarget && ! rail.contains( e.relatedTarget ) && e.relatedTarget !== recall ) {
					this.rest();
				}
			} );
			on( document, 'pointerdown', ( e ) => {
				if ( hd.wide && this.open && ! rail.contains( e.target ) && ! recall.contains( e.target ) ) {
					this.turn( this.home );
				}
			} );
			on( document, 'keydown', ( e ) => {
				if ( e.key === 'Escape' && this.open ) {
					if ( store.contains( document.activeElement ) ) {
						this.opener().focus( { preventScroll: true } );
					}
					this.turn( this.home );
				}
			} );
		}

		fit() {
			this.rail.classList.remove( 'is-tight' );
			this.rail.classList.toggle( 'is-tight', [ ...this.rail.querySelectorAll( '.ck-hd__stations span:not(.ck-icon)' ) ].some( ( e ) => e.scrollWidth > e.clientWidth ) );
			this.turn( this.station, this.open, true );
		}
	}

	/* ---------- جستجو ---------- */

	class Search {
		constructor( hd, form ) {
			this.hd = hd;
			this.form = form;
			this.q = form.querySelector( '.ck-hd__q' );
			this.list = form.querySelector( '.ck-hd__sugg' );
			this.finder = hd.el.querySelector( '.ck-hd__find' );
			this.cache = new Map();
			this.sel = -1;
			this.listen();
		}

		/** روی گوشی، جستجو از دکمه‌اش روی لوگو باز می‌شود */
		reveal( on, back ) {
			const row = this.form.parentElement;
			if ( ! this.finder || on === row.classList.contains( 'is-find' ) ) {
				return;
			}
			row.classList.toggle( 'is-find', on );
			this.finder.setAttribute( 'aria-expanded', on );
			if ( on ) {
				this.q.focus( { preventScroll: true } );
				this.q.select();
				return;
			}
			this.close();
			if ( back ) {
				this.finder.focus( { preventScroll: true } );
			} else if ( this.form.contains( document.activeElement ) ) {
				document.activeElement.blur(); // وگرنه صفحه‌کلید روی خانهٔ پنهان باز می‌ماند
			}
		}

		/** سه جستجوی آخر، فقط در مرورگر خود کاربر */
		past( add ) {
			try {
				const list = JSON.parse( localStorage.getItem( 'ck-search' ) || '[]' );
				if ( add ) {
					localStorage.setItem( 'ck-search', JSON.stringify( [ add, ...list.filter( ( v ) => v !== add ) ].slice( 0, 3 ) ) );
				}
				return list;
			} catch ( e ) {
				return [];
			}
		}

		show( html ) {
			this.sel = -1;
			this.q.removeAttribute( 'aria-activedescendant' );
			this.list.innerHTML = html;
			this.q.setAttribute( 'aria-expanded', !! html );
		}

		close() {
			clearTimeout( this.wait );
			this.asked = null;
			this.form.classList.remove( 'is-busy' );
			this.show( '' );
		}

		render() {
			const text = this.q.value.trim(), key = en( text ).toLowerCase();
			clearTimeout( this.wait );
			this.asked = key;
			if ( ! key ) {
				const last = this.past(), chat = this.hd.data.chat, glyph = this.hd.el.querySelector( '.ck-hd__chats svg' );
				this.form.classList.remove( 'is-busy' );
				this.show( ( last.length ? '<div class="ck-hd__past">اخیر' + last.map( ( v ) => `<button type="button" data-q="${ safe( v ) }">${ safe( v ) }</button>` ).join( '' ) + '</div>' : '' )
					+ ( chat ? `<a class="is-hint" href="${ safe( chat ) }" target="_blank" rel="noopener"><span><b>کد قطعه را نمی‌دانید؟</b><small>عکسش را در واتساپ بفرستید</small></span>${ glyph ? glyph.outerHTML : '' }</a>` : '' ) );
				return;
			}
			if ( this.cache.has( key ) ) {
				this.results( text, this.cache.get( key ) );
				return;
			}
			this.form.classList.add( 'is-busy' );
			this.wait = setTimeout( () => this.ask( key, text ), 220 );
		}

		ask( key, text ) {
			const url = this.hd.data.search;
			window.fetch( url + ( url.indexOf( '?' ) < 0 ? '?' : '&' ) + 'q=' + encodeURIComponent( text ) )
				.then( ( r ) => r.ok ? r.json() : Promise.reject() )
				.then( ( data ) => {
					this.cache.set( key, data.items || [] );
					if ( this.asked === key ) {
						this.results( text, data.items || [] );
					}
				} )
				.catch( () => {
					// پیشنهاد نیامد؛ خود فرم همچنان به صفحهٔ نتیجه‌ها می‌رود
					if ( this.asked === key ) {
						this.close();
					}
				} );
		}

		results( text, items ) {
			this.form.classList.remove( 'is-busy' );
			if ( ! items.length ) {
				const { chat, ask } = this.hd.data, url = chat ? link( chat, 'سلام، قیمت و موجودی «' + text + '» را می‌خواستم.' ) : ask;
				this.show( `<p class="ck-hd__none">نتیجه‌ای برای «<bdi>${ safe( text ) }</bdi>» نبود.${ url ? ` <a class="ck-hd__none-ask"${ this.hd.quote ? ` data-want="${ safe( text ) }"` : '' } href="${ safe( url ) }"${ chat ? ' target="_blank" rel="noopener"' : '' }>استعلام همین قطعه</a>` : '' }</p>` );
				return;
			}
			this.show( items.map( ( p, i ) => `<a href="${ safe( p.url ) }" role="option" id="${ this.list.id }-${ i }">${ p.image ? `<img src="${ safe( p.image ) }" alt="" width="46" height="46">` : '<span class="is-blank"></span>' }<span><b>${ this.mark( p.name, text ) }</b><small>${ safe( p.note ) }</small></span></a>` ).join( '' ) );
		}

		/** بخش پیداشده رنگی؛ رقم فارسی و لاتین یکی است و جای حرف‌ها عوض نمی‌شود */
		mark( name, text ) {
			const at = en( name ).toLowerCase().indexOf( en( text ).toLowerCase() );
			return at < 0 ? safe( name ) : safe( name.slice( 0, at ) ) + '<mark>' + safe( name.slice( at, at + text.length ) ) + '</mark>' + safe( name.slice( at + text.length ) );
		}

		listen() {
			const { q, list, form, hd } = this, on = hd.on.bind( hd );
			on( q, 'focus', () => this.render() );
			on( q, 'input', () => this.render() );
			on( q, 'keydown', ( e ) => {
				const opts = [ ...list.querySelectorAll( '[role=option]' ) ];
				if ( opts.length && ( e.key === 'ArrowDown' || e.key === 'ArrowUp' ) ) {
					e.preventDefault();
					this.sel = this.sel < 0 && e.key === 'ArrowUp' ? opts.length - 1 : ( this.sel + ( e.key === 'ArrowDown' ? 1 : -1 ) + opts.length ) % opts.length;
					opts.forEach( ( o, i ) => o.setAttribute( 'aria-selected', i === this.sel ) );
					q.setAttribute( 'aria-activedescendant', opts[ this.sel ].id );
				}
				if ( e.key === 'Enter' && this.sel > -1 && opts[ this.sel ] ) {
					e.preventDefault();
					opts[ this.sel ].click();
				}
			} );
			on( list, 'click', ( e ) => {
				const b = e.target.closest( '[data-q]' );
				if ( b ) {
					q.value = b.dataset.q;
					q.focus();
					this.render();
				} else if ( e.target.closest( '[role=option]' ) ) {
					this.past( q.value.trim() );
				}
			} );
			on( form.querySelector( '.ck-hd__wipe' ), 'click', () => {
				q.value = '';
				q.focus();
				this.render();
			} );
			on( form, 'submit', ( e ) => {
				if ( q.value.trim() ) {
					this.past( q.value.trim() );
				} else {
					e.preventDefault();
					q.focus();
				}
			} );
			if ( this.finder ) {
				on( this.finder, 'click', () => this.reveal( true ) );
				on( form.querySelector( '.ck-hd__back' ), 'click', () => this.reveal( false, true ) );
			}
			on( document, 'click', ( e ) => {
				if ( e.target.isConnected && ! form.contains( e.target ) && ! ( this.finder && this.finder.contains( e.target ) ) ) {
					this.close();
					this.reveal( false );
				}
			} );
			on( form, 'focusout', ( e ) => {
				if ( e.relatedTarget && ! form.contains( e.relatedTarget ) ) {
					this.close();
					this.reveal( false );
				}
			} );
			on( document, 'keydown', ( e ) => {
				if ( e.key === 'Escape' ) {
					if ( list.innerHTML ) {
						this.close();
					}
					this.reveal( false, true );
				}
				if ( e.key === '/' && hd.wide && ! e.ctrlKey && ! e.metaKey && ! e.target.closest( 'input,textarea,select,[contenteditable]' ) ) {
					e.preventDefault();
					q.focus( { preventScroll: true } );
				}
			} );
		}
	}

	/* ---------- ناو موبایل ---------- */

	class Dock {
		constructor( hd ) {
			const q = ( s ) => hd.el.querySelector( s );
			this.hd = hd;
			this.pod = q( '.ck-hd__pod' );
			this.plate = q( '.ck-hd__pod-in' );
			this.veil = q( '.ck-hd__veil' );
			this.depot = q( '.ck-hd__depot' );
			this.hail = q( '.ck-hd__hail' );
			this.amber = q( '.ck-hd__amber' );
			this.menu = q( '.ck-hd__menu' );
			this.stops = [ ...hd.el.querySelectorAll( '.ck-hd__stop' ) ];
			this.home = hd.data.pod;
			this.at = '';
			this.listen();
			this.watch();
		}

		stop( name ) {
			return this.stops.find( ( e ) => e.dataset.pod === name );
		}

		/** قطعهٔ آبی روی یک خانه یا زیر قطعهٔ نارنجی می‌نشیند؛ در صفحه‌ای که مال هیچ خانه‌ای نیست پنهان است */
		to( name ) {
			const e = name === 'make' ? this.amber : this.stop( name );
			this.pod.classList.toggle( 'is-idle', ! e );
			if ( this.amber && this.hd.craft ) {
				this.amber.classList.toggle( 'is-open', this.at === 'make' );
			}
			this.stops.forEach( ( s ) => {
				s.classList.toggle( 'is-on', s === e );
				if ( s.hasAttribute( 'aria-expanded' ) ) {
					s.setAttribute( 'aria-expanded', s.dataset.pod === this.at );
				}
			} );
			if ( ! e || ! e.offsetWidth ) {
				return;
			}
			const w = Math.min( this.stops[ 0 ].offsetWidth, e.offsetWidth - ( e === this.amber ? 20 : 0 ) );
			this.pod.style.setProperty( '--px', e.offsetLeft + ( e.offsetWidth - w ) / 2 + 'px' );
			this.pod.style.setProperty( '--pw', w + 'px' );
		}

		/** هر بار یک پنل، همه بالای ناو، خالی = بسته */
		open( name ) {
			if ( name === this.at ) {
				return;
			}
			this.at = name;
			this.heed( !! name );
			if ( this.menu ) {
				this.menu.setAttribute( 'aria-expanded', name === 'stock' );
			}
			this.hd.dialogs.forEach( ( d ) => d.stop !== name && d.shut() );
			if ( this.depot ) {
				const box = this.stop( 'stock' ) && this.stop( 'stock' ).getBoundingClientRect(), d = this.depot;
				if ( box ) {
					d.style.setProperty( '--from', `${ fix( box.top - d.offsetTop ) }px ${ fix( d.offsetLeft + d.offsetWidth - box.right ) }px ${ fix( d.offsetTop + d.offsetHeight - box.bottom ) }px ${ fix( box.left - d.offsetLeft ) }px` );
				}
				void this.depot.offsetWidth;
				this.depot.classList.toggle( 'is-in', name === 'stock' );
				this.depot.inert = name !== 'stock';
			}
			if ( this.hail ) {
				this.hail.inert = name !== 'tel';
			}
			this.pod.classList.toggle( 'is-calling', name === 'tel' );
			this.pod.classList.remove( 'is-writing' );
			this.slim();
			this.veil.classList.toggle( 'is-in', !! name );
			this.behind( !! name );
			this.to( name || this.home );
			if ( name === 'stock' ) {
				this.depot.scrollTop = 0;
				this.seatDepot();
				this.tally( true );
			}
			if ( name === 'tel' && this.title ) {
				this.title.textContent = this.titleText;
			}
		}

		/** ناو فقط با آیکون: رو به پایین، در گوشیِ خوابیده، و زیر پنلِ صفحه‌های کوتاه تا جا برای محتوا بماند */
		slim() {
			this.pod.classList.toggle( 'is-slim', this.low || ( this.at ? innerHeight < 640 : this.hd.tucked ) );
		}

		get low() {
			return innerHeight < 480;
		}

		/** بستن با Escape یا دکمهٔ برگشت؛ فوکوس به همان دکمه‌ای که بازش کرد برمی‌گردد */
		leave() {
			const was = this.at === 'make' ? this.amber : this.at === 'stock' && this.byMenu ? this.menu : this.stop( this.at );
			this.open( '' );
			if ( was ) {
				was.focus( { preventScroll: true } );
			}
		}

		/** دکمهٔ برگشت اندروید پنل باز را ببندد، نه اینکه از صفحه بیرون ببرد */
		heed( on ) {
			if ( ! window.CloseWatcher || on === !! this.guard || ( on && this.hd.wide ) ) {
				return;
			}
			if ( on ) {
				this.guard = new window.CloseWatcher();
				this.guard.onclose = () => {
					this.guard = null;
					this.leave();
				};
			} else {
				this.guard.destroy();
				this.guard = null;
			}
		}

		/** پایین کشیدن پنل آن را می‌بندد؛ فقط وقتی از بالایش می‌کشند، وگرنه همان اسکرول است */
		pull( el, close ) {
			const on = this.hd.on.bind( this.hd );
			let g = null;
			on( el, 'touchstart', ( e ) => {
				const t = e.touches[ 0 ];
				g = this.hd.wide || e.touches.length > 1 || e.target.closest( 'textarea, input:not([type=radio])' ) ? null : { x: t.clientX, y: t.clientY, dy: 0, on: false, was: [] };
				for ( let n = e.target; g && n && n !== el.parentNode; n = n.parentNode ) {
					g = n.scrollTop > 0 ? null : g;
				}
			}, { passive: true } );
			on( el, 'touchmove', ( e ) => {
				if ( ! g ) {
					return;
				}
				const t = e.touches[ 0 ], dx = t.clientX - g.x, dy = t.clientY - g.y;
				if ( ! g.on ) {
					if ( Math.hypot( dx, dy ) < 6 ) {
						return;
					}
					if ( dy <= Math.abs( dx ) || e.touches.length > 1 || ! e.cancelable ) {
						g = null;
						return;
					}
					g.on = true;
					el.classList.add( 'is-pull' );
				}
				e.preventDefault();
				g.dy = Math.max( 0, dy );
				g.was = [ ...g.was.slice( -4 ), [ e.timeStamp, dy ] ];
				el.style.translate = '0 ' + fix( g.dy ) + 'px';
				this.veil.style.opacity = fix( 1 - 0.7 * Math.min( 1, g.dy / el.offsetHeight ) );
			}, { passive: false } );
			[ 'touchend', 'touchcancel' ].forEach( ( type ) => on( el, type, () => {
				const was = g;
				g = null;
				if ( ! was || ! was.on ) {
					return;
				}
				const a = was.was[ 0 ], b = was.was[ was.was.length - 1 ], speed = ( b[ 1 ] - a[ 1 ] ) / Math.max( 1, b[ 0 ] - a[ 0 ] );
				const away = type === 'touchend' && ( was.dy > 120 || ( was.dy > 24 && speed > 0.5 ) );
				el.classList.remove( 'is-pull' );
				this.veil.style.opacity = '';
				if ( away ) {
					close( was.dy );
				}
				if ( ! this.hd.calm && ( ! away || el === this.depot ) ) {
					el.animate( { translate: [ `0 ${ fix( was.dy ) }px`, '0 0' ] }, { duration: 360, easing: EASE } );
				}
				el.style.translate = '';
			} ) );
		}

		/** تا پنلی باز است، بقیهٔ صفحه برای صفحه‌کلید و صفحه‌خوان نیست */
		behind( off ) {
			const el = this.hd.el;
			[ el.querySelector( '.ck-hd__band' ), el.querySelector( '.ck-hd__bar' ), ...[ ...document.body.children ].filter( ( e ) => ! e.contains( el ) && ! /^(SCRIPT|STYLE|LINK|TEMPLATE|NOSCRIPT)$/.test( e.tagName ) && e.id !== 'wpadminbar' ) ].forEach( ( e ) => {
				if ( ! e ) {
					return;
				}
				if ( off && ! e.inert ) {
					e.inert = e.ckInert = true;
				} else if ( ! off && e.ckInert ) {
					e.inert = e.ckInert = false;
				}
			} );
		}

		/** عددها دنبال کلید نو/استوک می‌آیند، و لینک دسته‌ها هم */
		tally( spin ) {
			const { all, items, filters } = this.hd.data, picked = this.depot.querySelector( '.ck-hd__cond :checked' ), cond = picked ? +picked.value : 0, calm = this.hd.calm;
			const most = Math.max( 1, ...items.map( ( t ) => t[ 0 ] ) );
			roll( this.depot.querySelector( '.ck-hd__depot-sum b' ), all[ cond ], calm, spin );
			this.depot.querySelectorAll( 'li a' ).forEach( ( a, i ) => {
				const t = items[ i ], n = t[ cond ], b = a.querySelector( 'b' ), g = a.querySelector( '.ck-hd__gauge' );
				a.ckHref = a.ckHref || a.getAttribute( 'href' );
				// شمارشِ صفر یعنی فهرست خالی؛ آن دسته بی‌فیلتر باز می‌شود
				a.setAttribute( 'href', cond && n && filters[ cond ] && a.ckHref !== '#' ? a.ckHref + ( a.ckHref.indexOf( '?' ) < 0 ? '?' : '&' ) + filters[ cond ] : a.ckHref );
				b.classList.toggle( 'is-none', ! n );
				if ( n ) {
					roll( b, n, calm, spin, i );
				} else {
					reels.delete( b );
					b.textContent = t[ 0 ] ? 'فعلاً ندارد' : 'با استعلام';
				}
				g.hidden = ! n;
				g.style.setProperty( '--full', fix( n / most ) );
				if ( t[ 1 ] + t[ 2 ] ) {
					[ 1, 2 ].forEach( ( c, j ) => {
						const k = cond && cond !== c ? 0 : t[ c ];
						g.children[ j ].style.setProperty( '--k', k );
						g.children[ j ].hidden = ! k;
					} );
				}
			} );
		}

		seatDepot() {
			const part = this.depot && this.depot.querySelector( '.ck-hd__depot-part' ), W = part ? part.offsetWidth : 0, H = part ? part.offsetHeight : 0;
			if ( ! W ) {
				return;
			}
			const P = this.low ? 72 : innerWidth > 640 ? 200 : innerHeight < 640 ? 76 : innerHeight < 740 ? 96 : 136;
			const [ key, plate ] = S.sideKey( { W: H, H: W, x: P, tip: P - 58, cy: W - 98, a: 48, b: 60, R: 26, F: 15, r: 18, gap: 8 } ).map( lie );
			this.depot.style.setProperty( '--dh', H + 'px' );
			this.depot.style.setProperty( '--dp', P + 'px' );
			part.style.clipPath = S.clip( key );
			this.depot.querySelector( '.ck-hd__depot-pic' ).style.clipPath = S.clip( plate );
		}

		/** قطعهٔ نارنجی: همان مفصل، رو به بالا */
		seat() {
			if ( this.hd.wide ) {
				return;
			}
			this.slim();
			if ( this.amber && this.amber.offsetWidth ) {
				const W = this.amber.offsetWidth, H = this.amber.offsetHeight;
				const d = S.path( lie( S.sideKey( { W: H, H: W, x: 0, tip: -24, cy: W / 2, a: 23, b: 29, R: 18, F: 9, r: 14, gap: 5 } )[ 0 ] ) );
				this.amber.querySelectorAll( '.ck-hd__key path' ).forEach( ( p ) => p.setAttribute( 'd', d ) );
			}
			this.to( this.at || this.home );
		}

		pick( name ) {
			const dialog = this.hd.dialogs.find( ( d ) => d.stop === name );
			if ( dialog && name !== this.at ) {
				dialog.open();
			} else {
				this.open( name === this.at ? '' : name );
			}
		}

		/** پنل با صفحه‌کلید باز شده؛ ادامهٔ راه داخل آن است */
		enter( ev ) {
			const name = this.at, box = ev.detail ? null : { stock: this.depot, tel: this.hail }[ name ];
			const go = ( left ) => { // ترنزیشن قالب، دیدنی شدن دکمه‌ها را چند فریم عقب می‌اندازد
				box.querySelector( 'a, button[type=button]' ).focus( { preventScroll: true } );
				if ( left && this.at === name && ! box.contains( document.activeElement ) ) {
					requestAnimationFrame( () => go( left - 1 ) );
				}
			};
			if ( box ) {
				go( 40 );
			}
		}

		/** در صفحهٔ اصلی، «خانه» به بالای صفحه می‌برد */
		top() {
			this.open( '' );
			window.scrollTo( { top: 0, behavior: this.hd.calm ? 'auto' : 'smooth' } );
		}

		watch() {
			const see = ( el ) => window.ResizeObserver && el && new window.ResizeObserver( () => requestAnimationFrame( () => el === this.amber ? this.seat() : this.seatDepot() ) ).observe( el );
			see( this.amber );
			see( this.depot && this.depot.querySelector( '.ck-hd__depot-part' ) );
			// صفحهٔ اصلی: روی ردیف محصول‌ها، «انبار» روشن می‌شود
			const shelf = this.home === 'home' && this.stop( 'stock' ) && document.querySelector( '.ck-ps' );
			if ( shelf && window.IntersectionObserver ) {
				new window.IntersectionObserver( ( [ e ] ) => {
					this.home = e.isIntersecting ? 'stock' : 'home';
					if ( ! this.at ) {
						this.to( this.home );
					}
				}, { rootMargin: '-45% 0px -50%' } ).observe( shelf );
			}
		}

		listen() {
			const { hd, pod, plate, veil, depot } = this, on = hd.on.bind( hd );
			this.stops.forEach( ( e ) => on( e, 'click', ( ev ) => {
				const name = e.dataset.pod;
				if ( name === 'stock' || name === 'tel' || ( name === 'quote' && hd.quote ) ) {
					this.byMenu = false;
					this.pick( name );
					this.enter( ev );
				} else if ( name === 'home' && hd.data.pod === 'home' ) {
					ev.preventDefault();
					this.top();
				} else {
					this.open( '' );
				}
			} ) );
			if ( this.amber ) {
				on( this.amber, 'click', ( ev ) => {
					if ( hd.craft ) {
						ev.preventDefault();
						ev.stopPropagation(); // وگرنه صفحهٔ پشت تا ‎#make‎ می‌رود
						this.pick( 'make' );
					} else {
						this.open( '' );
					}
				} );
			}
			if ( this.menu ) {
				on( this.menu, 'click', ( ev ) => {
					this.byMenu = true;
					this.open( 'stock' );
					this.enter( ev );
				} );
			}
			on( veil, 'click', () => this.open( '' ) );
			[ depot, this.hail ].filter( Boolean ).forEach( ( e ) => this.pull( e, () => this.open( '' ) ) );
			if ( depot ) {
				on( depot.querySelector( '.ck-hd__close' ), 'click', () => this.leave() );
				on( depot, 'change', () => this.tally() );
				on( depot, 'click', ( e ) => {
					if ( e.target.closest( 'a' ) ) {
						this.open( '' );
					}
				} );
			}
			on( document, 'keydown', ( e ) => {
				if ( e.key === 'Escape' && this.at && ! hd.wide && ! e.defaultPrevented ) {
					this.leave();
				}
			} );
			this.listenDrag( on, pod, plate );
			this.listenForm( on );
		}

		/** قطعهٔ آبی را می‌شود کشید: دنبال انگشت می‌آید و رها کردن یعنی انتخاب */
		listenDrag( on, pod, plate ) {
			let grip = null, ended = 0;
			const all = [ ...this.stops, this.amber ].filter( Boolean );
			on( plate, 'pointerdown', ( e ) => {
				grip = { x: e.clientX, id: e.pointerId, on: false, at: null };
			} );
			on( plate, 'dragstart', ( e ) => e.preventDefault() );
			on( plate, 'pointermove', ( e ) => {
				if ( ! grip || e.pointerId !== grip.id ) {
					return;
				}
				if ( ! grip.on ) {
					if ( Math.abs( e.clientX - grip.x ) < 10 ) {
						return;
					}
					grip.on = true;
					plate.setPointerCapture( e.pointerId );
					pod.classList.add( 'is-drag' );
					pod.classList.remove( 'is-idle' );
				}
				const box = plate.getBoundingClientRect(), w = this.stops[ 0 ].offsetWidth;
				const far = ( n ) => {
					const r = n.getBoundingClientRect();
					return Math.abs( r.left + r.width / 2 - e.clientX );
				};
				pod.style.setProperty( '--pw', w + 'px' );
				pod.style.setProperty( '--px', fix( Math.min( box.width - w - 6, Math.max( 6, e.clientX - box.left - w / 2 ) ) ) + 'px' );
				const near = all.reduce( ( a, b ) => far( b ) < far( a ) ? b : a );
				if ( near !== grip.at ) {
					if ( grip.at && window.navigator.vibrate ) {
						window.navigator.vibrate( 8 );
					}
					grip.at = near;
					this.stops.forEach( ( s ) => s.classList.toggle( 'is-on', s === near ) );
				}
			} );
			[ 'pointerup', 'pointercancel' ].forEach( ( type ) => on( plate, type, ( e ) => {
				const was = grip;
				grip = null;
				if ( ! was || ! was.on ) {
					return;
				}
				pod.classList.remove( 'is-drag' );
				if ( type === 'pointercancel' || was.at.dataset.pod === this.at ) {
					ended = e.timeStamp;
					this.to( this.at || this.home );
					return;
				}
				ended = 0;
				this.to( was.at.dataset.pod );
				was.at.click();
				ended = e.timeStamp;
			} ) );
			// کلیکی که کشیدن را تمام می‌کند، انتخاب دوم نیست
			on( plate, 'click', ( e ) => {
				if ( ended && e.isTrusted && e.timeStamp - ended < 80 ) {
					e.preventDefault();
					e.stopPropagation();
				}
			}, true );
		}

		/** «ما زنگ می‌زنیم»: شماره را بررسی می‌کند و پیام آماده را در واتساپ باز می‌کند */
		listenForm( on ) {
			const form = this.pod.querySelector( '.ck-hd__form' );
			if ( ! form ) {
				return;
			}
			const field = phone( this.hd, form.elements.phone );
			this.title = form.querySelector( '.ck-hd__form-title' );
			this.titleText = this.title.textContent;
			on( form, 'submit', ( e ) => {
				e.preventDefault();
				if ( ! field.check() ) {
					return;
				}
				const about = form.elements.about.value.trim();
				const text = [ 'سلام، لطفاً با من تماس بگیرید.', about && 'موضوع: ' + about, 'تماس: ' + fa( field.number() ) ].filter( Boolean ).join( '\n' );
				window.open( link( this.hd.data.chat, text ), '_blank', 'noopener' );
				this.title.textContent = 'واتساپ باز شد؛ ارسال را بزنید';
				form.reset();
				field.clear();
				document.activeElement.blur();
			} );
			// صفحه‌کلید گوشی باز شود، پنل روی آن می‌ایستد و فقط فرم می‌ماند
			const view = window.visualViewport;
			if ( view ) {
				on( view, 'resize', () => {
					const writing = this.at === 'tel' && typing( view );
					this.pod.classList.toggle( 'is-writing', writing );
					this.pod.style.setProperty( '--kb', writing ? Math.max( 0, innerHeight - view.height - view.offsetTop ) + 'px' : '0px' );
				} );
			}
		}
	}

	/* ---------- خود هدر ---------- */

	class Header {
		constructor( el ) {
			this.el = el;
			this.data = JSON.parse( el.dataset.ckHd );
			this.calm = S.media( '(prefers-reduced-motion: reduce)' );
			this.off = [];
			this.screen = window.matchMedia( '(min-width: ' + ( this.data.edge + 1 ) + 'px)' );
			this.band = el.querySelector( '.ck-hd__band' );
			this.top = el.querySelector( '.ck-hd__top' );
			this.holder = el.closest( '.elementor-location-header' );
			this.sticky = el.classList.contains( 'ck-hd--sticky' ) && !! this.holder;

			const form = el.querySelector( '.ck-hd__search' );
			this.rail = el.querySelector( '.ck-hd__plate' ) ? new Rail( this ) : null;
			this.search = form ? new Search( this, form ) : null;
			this.dock = el.querySelector( '.ck-hd__pod' ) ? new Dock( this ) : null;
			const dialog = ( selector, make ) => {
				const dlg = el.querySelector( selector );
				return dlg && dlg.showModal && make ? make( this, dlg, { fa, en, safe, lie, link, roll, phone, typing } ) : null;
			};
			this.quote = dialog( '.ck-q:not(.ck-q--make)', window.cnckaranQuote );
			this.craft = dialog( '.ck-q--make', window.cnckaranCraft );
			this.dialogs = [ this.quote, this.craft ].filter( Boolean );
			el.classList.add( 'is-live' );
			this.listen();
			this.fit();
			if ( document.fonts && document.fonts.ready ) {
				document.fonts.ready.then( () => this.fit() );
			}
		}

		get wide() {
			return this.screen.matches;
		}

		get tucked() {
			return this.el.classList.contains( 'is-tuck' );
		}

		/** شنونده‌ای که با رفتن هدر (رندر دوباره در ویرایشگر) جمع می‌شود */
		on( target, type, fn, options ) {
			target.addEventListener( type, fn, options );
			this.off.push( () => target.removeEventListener( type, fn, options ) );
		}

		destroy() {
			this.dialogs.forEach( ( d ) => d.close() );
			this.off.forEach( ( fn ) => fn() );
			if ( this.dock ) {
				this.dock.behind( false );
				this.dock.heed( false );
			}
		}

		fit() {
			if ( this.wide !== this.was ) {
				this.dialogs.forEach( ( d ) => d.close() ); // آن سوی مرز، پنجره شکل دیگری دارد
			}
			this.was = this.wide;
			if ( this.holder ) {
				// نوار و هر فاصله‌ای که بالای هدر در قالب هست، بیرون می‌ماند
				const above = this.el.getBoundingClientRect().top - this.holder.getBoundingClientRect().top + ( this.band ? this.band.offsetHeight : 0 );
				this.holder.style.setProperty( '--ck-hd-top', -Math.round( above ) + 'px' );
			}
			if ( this.wide ) {
				if ( this.dock && this.dock.at ) {
					this.dock.open( '' );
				}
				if ( this.rail ) {
					this.rail.fit();
				}
			} else if ( this.dock ) {
				this.dock.seat();
				this.dock.seatDepot();
			}
		}

		tuck( on ) {
			if ( on === this.tucked ) {
				return;
			}
			this.el.classList.toggle( 'is-tuck', on );
			if ( this.wide ) {
				if ( this.rail ) {
					this.rail.turn( this.rail.home );
				}
			} else if ( this.dock ) {
				this.dock.slim();
			}
		}

		listen() {
			let last = window.scrollY;
			this.on( window, 'scroll', () => {
				const y = window.scrollY, d = y - last;
				if ( ! this.sticky ) {
					return;
				}
				this.el.classList.toggle( 'is-float', y > 70 );
				if ( this.rail && this.rail.open && y >= 180 ) {
					last = y;
					return;
				}
				if ( y < 180 ) {
					this.tuck( false );
				} else if ( Math.abs( d ) > 6 ) {
					this.tuck( d > 0 );
				}
				if ( Math.abs( d ) > 6 || y < 180 ) {
					last = y;
				}
			}, { passive: true } );
			this.on( window, 'resize', () => this.fit() );
			if ( this.band && ! this.calm && S.media( '(hover: hover) and (pointer: fine)' ) ) {
				this.on( this.band, 'pointermove', ( e ) => {
					this.band.style.setProperty( '--mx', fix( e.clientX / innerWidth - 0.5 ) );
					this.band.style.setProperty( '--my', fix( e.offsetY / this.band.offsetHeight - 0.5 ) );
				} );
			}
		}
	}

	let live = [];

	function init( root ) {
		live = live.filter( ( hd ) => hd.el.isConnected || hd.destroy() );
		( root || document ).querySelectorAll( '[data-ck-hd]' ).forEach( ( el ) => {
			if ( ! el.ckHeader && S && window.matchMedia ) {
				el.ckHeader = new Header( el );
				live.push( el.ckHeader );
			}
		} );
	}

	window.addEventListener( 'elementor/frontend/init', () => {
		window.elementorFrontend.hooks.addAction( 'frontend/element_ready/cnckaran-site-header.default', ( $scope ) => init( $scope[ 0 ] ) );
	} );

	if ( document.readyState === 'loading' ) {
		document.addEventListener( 'DOMContentLoaded', () => init() );
	} else {
		init();
	}

	window.cnckaranSiteHeader = { init };
}() );
