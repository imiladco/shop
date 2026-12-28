/**
 * مطالب بلاگ: قطعهٔ آبی تا مطلبی که رویش می‌روید کش می‌آید و دوباره جا می‌افتد؛
 * عکس تازه از زبانهٔ همان قطعه باز می‌شود. دسته و زمان روی برچسب شناور می‌آیند.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape, KEY = 48, SHOW = 6; // نمایش کامل فقط چند بار اول؛ بعد کوتاه‌تر
	const SNAP = 'cubic-bezier(.3,1.4,.5,1)';
	const clamp = ( v ) => Math.max( 0, Math.min( 1, v ) );
	const smooth = ( v ) => ( v = clamp( v ) ) * v * ( 3 - 2 * v );
	const persian = ( n ) => String( n ).replace( /\d/g, ( d ) => '۰۱۲۳۴۵۶۷۸۹'[ d ] );
	const line = ( pts ) => S.path( pts );

	/** فنر: v جا، u سرعت، k سختی، c میرایی */
	const spring = ( v, k, c ) => ( {
		v, u: 0, k, c,
		step( to, dt ) {
			this.u += ( ( to - this.v ) * this.k - this.u * this.c ) * dt;
			this.v += this.u * dt;
		},
		rest( to, e ) {
			return Math.abs( to - this.v ) < e && Math.abs( this.u ) < e * 20;
		},
	} );

	class Posts {
		constructor( el ) {
			const q = ( s ) => el.querySelector( s );
			this.el = el;
			this.part = q( '.ck-po__part' );
			this.glow = q( '.ck-po__lit path' );
			this.wave = q( '.ck-po__wave' );
			this.waves = [ ...this.wave.children ];
			this.list = q( '.ck-po__list' );
			this.rows = [ ...this.list.children ];
			this.calm = S.media( '(prefers-reduced-motion: reduce)' );
			this.tagged = this.rows.every( ( li ) => li.dataset.min && li.dataset.kind );
			this.copy();
			if ( this.tagged ) {
				this.makeTag();
			}

			// p مطلب باز به‌صورت عدد؛ top و low دو لبهٔ قطعه؛ key بیرون‌زدگی زبانه؛ len درازای برچسب؛ dy عقب ماندن برچسب
			this.p = spring( 0, 230, 30 );
			this.top = spring( 0, 300, 30 );
			this.low = spring( 0, 300, 30 );
			this.key = spring( KEY, 640, 23 );
			this.len = spring( 0, 260, 22 );
			this.dy = spring( 0, 150, 11 );
			this.at = this.under = this.frame = this.then = this.lenTo = this.plays = 0;
			this.r = Infinity; // عکس تازه چقدر باز شده
			this.opening = false;
			this.seated = this.down = this.show = true;
			this.near = false;

			this.listen();
			S.seat( el, () => {
				if ( el.clientWidth ) {
					this.size();
					if ( ! this.frame ) {
						this.rest();
					}
					this.cut();
				}
			} );
		}

		/** نسخهٔ سفید فهرست، فقط برای چشم */
		copy() {
			const ink = this.list.cloneNode( true );
			ink.className = 'ck-po__ink';
			ink.inert = true;
			ink.setAttribute( 'aria-hidden', 'true' );
			ink.querySelectorAll( '.ck-po__shot, .ck-po__sign' ).forEach( ( e ) => e.remove() );
			ink.querySelectorAll( 'a' ).forEach( ( a ) => a.removeAttribute( 'href' ) );
			ink.querySelectorAll( '.ck-po__sum > span' ).forEach( ( span ) => {
				const words = span.textContent.split( ' ' );
				span.textContent = '';
				words.forEach( ( w, i ) => {
					const word = Object.assign( document.createElement( 'span' ), { className: 'ck-po__word', textContent: w } );
					word.style.setProperty( '--k', ( i / words.length ).toFixed( 2 ) );
					span.append( word, ' ' );
				} );
			} );
			this.list.after( ink );
			this.pairs = this.rows.map( ( li, i ) => [ li, ink.children[ i ] ] );
		}

		mark( i, name, on ) {
			this.pairs[ i ].forEach( ( li ) => li.classList.toggle( name, on ) );
		}

		/* ---------- برچسب ---------- */

		makeTag() {
			const tag = Object.assign( document.createElement( 'div' ), { className: 'ck-po__tag' } );
			tag.setAttribute( 'aria-hidden', 'true' );
			tag.innerHTML = '<div class="ck-po__float"><i class="is-min-bg"></i><i class="is-kind-bg"></i><span class="is-text is-min"><svg class="ck-po__clock" viewBox="0 0 24 24"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="10" pathLength="100"/></svg><b></b><span></span></span><span class="is-text is-kind"><span class="ck-po__mark"></span><b></b></span></div>';
			this.el.append( tag );
			this.el.classList.add( 'has-tag' );
			this.tag = tag;
			this.min = tag.querySelector( '.is-min' );
			this.kind = tag.querySelector( '.is-kind' );
			this.sign = tag.querySelector( '.ck-po__mark' );
			this.min.lastElementChild.textContent = this.el.dataset.minText;
		}

		/** واژهٔ قبلی از همان سو که قطعه می‌رود بیرون می‌رود و تازه پشت سرش می‌آید */
		swap( box, text, way ) {
			const old = [ ...box.children ];
			if ( old.length && old[ old.length - 1 ].textContent === text ) {
				return;
			}
			const now = Object.assign( document.createElement( 'u' ), { textContent: text } );
			box.append( now );
			if ( ! way || ! now.animate ) {
				old.forEach( ( o ) => o.remove() );
				return;
			}
			old.forEach( ( o ) => {
				o.style.position = 'absolute';
				o.animate( { translate: [ '0 0', `0 ${ way * -30 }px` ], opacity: [ 1, 0 ] }, { duration: 200, easing: 'ease-in', fill: 'forwards' } ).onfinish = () => o.remove();
			} );
			now.animate( { translate: [ `0 ${ way * 30 }px`, '0 0' ] }, { duration: 460, delay: 130, easing: SNAP, fill: 'backwards' } );
		}

		write( i, way ) {
			if ( ! this.tag ) {
				return;
			}
			const li = this.rows[ i ], { min, kind } = li.dataset, word = this.kind.querySelector( 'b' );
			this.swap( this.min.querySelector( 'b' ), persian( min ), way );
			this.swap( word, kind, way );
			this.sign.innerHTML = li.querySelector( '.ck-po__sign' ).innerHTML;
			if ( way && this.sign.animate ) {
				this.sign.animate( { rotate: [ `${ way * -120 }deg`, '0deg' ], scale: [ 0.3, 1 ] }, { duration: 620, easing: SNAP } );
			}
			this.tag.style.setProperty( '--arc', Math.min( 100, min * 10 ) );
			this.lenTo = this.kind.offsetWidth - word.offsetWidth + word.lastElementChild.offsetWidth + 2 * ( parseFloat( getComputedStyle( this.kind ).right ) || 16 );
			if ( ! way ) {
				this.len.v = this.lenTo;
			}
		}

		drawTag() {
			const { tag, min, key, len, dy } = this;
			if ( ! tag ) {
				return;
			}
			const H = tag.offsetHeight, k = Math.max( 0, key.v / KEY ), one = Math.min( 1, k );
			const x = min.offsetWidth + min.offsetLeft * 2 + 12 + ( 1 - one ) * 9, W = x + len.v;
			const [ kind, time ] = S.sideKey( { W, H, x, tip: x - 11 * k, cy: H / 2, a: 7, b: 7 + 3 * one, R: 15, F: 4, r: 4, gap: 3.5 } );
			tag.style.width = W + 'px';
			tag.querySelector( '.is-kind-bg' ).style.clipPath = S.clip( kind );
			tag.querySelector( '.is-min-bg' ).style.clipPath = S.clip( time );
			tag.style.transform = `translateY(${ dy.v.toFixed( 2 ) }px) rotate(${ ( dy.u * 0.012 ).toFixed( 3 ) }deg)`;
		}

		/* ---------- اندازه و شکل ---------- */

		size() {
			const { el, rows } = this, W = el.clientWidth;
			this.wide = ! S.small( el );
			const side = Math.round( W * S.num( el, '--ck-po-side', 44 ) / 100 );
			el.style.setProperty( '--side', side + 'px' );
			el.classList.add( 'is-ready' );
			this.box = {
				W, H: el.clientHeight, side,
				row: S.num( el, '--ck-po-row', 88 ),
				full: S.num( el, '--ck-po-full', 144 ),
				gap: S.num( el, '--ck-po-slot', 9 ),
				R: S.num( el, '--ck-po-r', 24 ),
				y: rows[ 0 ].querySelector( '.ck-po__shot' ).offsetHeight,
				h: rows[ 0 ].offsetHeight,
			};
			this.pairs.forEach( ( [ a, b ] ) => {
				const sum = a.querySelector( '.ck-po__sum > span' );
				if ( sum ) {
					[ a, b ].forEach( ( li ) => li.style.setProperty( '--s', sum.offsetHeight + 'px' ) );
				}
			} );
			this.write( this.wide ? this.at : 0, 0 );
		}

		goal() {
			const { row, full } = this.box;
			return [ row * this.at, row * this.at + full ];
		}

		rest() {
			[ this.top.v, this.low.v ] = this.goal();
			this.p.v = this.at;
			this.key.v = KEY;
			this.len.v = this.lenTo;
			this.dy.v = 0;
			[ this.p, this.top, this.low, this.key, this.len, this.dy ].forEach( ( s ) => {
				s.u = 0;
			} );
			this.r = Infinity;
			this.opening = false;
		}

		cut() {
			const { W, H, side, y, h, gap, R } = this.box, { el, part } = this;
			let blue, sheet, mid;
			if ( this.wide ) {
				const x = W - side, t = this.top.v, b = this.low.v;
				mid = ( t + b ) / 2;
				const shape = ( k, a = Math.min( 1, k / 20 ) ) => [ [ x, t, R ], [ W, t, R ], [ W, b, R ], [ x, b, R ], [ x, mid + 30, 12 * a, 1 ], [ x - k, mid + 30 + 9 * a, 12 * a ], [ x - k, mid - 30 - 9 * a, 12 * a ], [ x, mid - 30, 12 * a, 1 ] ];
				blue = shape( Math.max( 0, this.key.v ) );
				const o = S.grow( blue, gap );
				sheet = [ [ 0, 0, R + 4 ], [ x - gap, 0, R + 4 ], o[ 7 ], o[ 6 ], o[ 5 ], o[ 4 ], [ x - gap, H, R + 4 ], [ 0, H, R + 4 ] ];
				this.pairs.forEach( ( pair, i ) => pair.forEach( ( li ) => li.style.setProperty( '--w', clamp( 1 - Math.abs( i - this.p.v ) ).toFixed( 4 ) ) ) );
				this.reveal( shape( Math.max( 20, this.key.v ) ) );
				el.style.setProperty( '--blue', S.clip( blue ) );
			} else {
				const c = W / 2;
				mid = y - 14;
				blue = [ [ 0, y, R ], [ c - 38, y, 12, 1 ], [ c - 48, y - 40, 13 ], [ c + 48, y - 40, 13 ], [ c + 38, y, 12, 1 ], [ W, y, R ], [ W, h, R ], [ 0, h, R ] ];
				const o = S.grow( blue, gap );
				sheet = [ [ 0, 0, R ], [ W, 0, R ], [ W, y - gap, R * 0.73 ], o[ 4 ], o[ 3 ], o[ 2 ], o[ 1 ], [ 0, y - gap, R * 0.73 ] ];
			}
			el.style.setProperty( '--mid', mid + 'px' );
			el.style.setProperty( '--cut', S.clip( sheet ) );
			part.style.clipPath = S.clip( blue );
			part.firstElementChild.style.clipPath = S.clip( S.grow( blue, -1.5 ) );
			this.glow.setAttribute( 'd', line( S.grow( blue, gap / 2 ) ) );
			this.drawTag();
		}

		/** عکس تازه به شکل خود قطعه رو به بیرون باز می‌شود و خط‌های نازک جلوتر از لبه‌اش می‌دوند */
		reveal( from ) {
			const { r, opening, show, box } = this, run = r < box.W * 1.2;
			this.el.style.setProperty( '--open', run ? S.clip( S.grow( from, opening ? box.gap + r : 0 ) ) : 'none' );
			this.wave.style.display = run && opening ? '' : 'none';
			if ( run ) {
				this.waves.forEach( ( e, i ) => {
					e.setAttribute( 'd', line( S.grow( from, box.gap + r + [ 4, 18, 32, 46 ][ i ] ) ) );
					if ( i ) {
						e.style.opacity = show ? ( 0.75 - i * 0.2 ) * clamp( 3 - r / box.W * 3.4 ) : 0;
					}
				} );
			}
		}

		/* ---------- حرکت ---------- */

		tick( now ) {
			const { p, top, low, key, len, dy, box, at } = this, dt = Math.min( 0.032, ( now - this.then ) / 1000 || 0.016 ) / 4, [ t, b ] = this.goal();
			const left = () => Math.max( Math.abs( top.v - t ), Math.abs( low.v - b ) );
			this.then = now;
			this.frame = 0;
			for ( let n = 0; n < 4; n++ ) {
				p.step( at, dt );
				top.step( t, dt );
				low.step( b, dt );
				key.step( KEY * ( 1 - smooth( left() / box.row * 2 ) ), dt );
				len.step( this.lenTo, dt );
				dy.u -= p.u * dt * 60;
				dy.step( 0, dt );
			}
			// نزدیک جایش که شد فشرده می‌شود: برچسب واژه‌های تازه را می‌گیرد و عکس باز می‌شود
			if ( ! this.opening && this.r === 0 && left() < box.row * 0.4 ) {
				this.opening = true;
				this.write( at, this.down ? 1 : -1 );
			}
			if ( this.opening && this.r < Infinity ) {
				this.r += ( 260 + this.r * 4.6 ) * dt * ( this.show ? 4 : 9 );
				if ( this.r > box.W * 1.2 ) {
					this.r = Infinity;
					this.opening = false;
					this.rows.forEach( ( li ) => li.classList.remove( 'is-under' ) );
				}
			}
			if ( ! this.seated && left() < 4 && key.v >= KEY ) {
				this.seated = true;
				this.mark( at, 'is-still', true );
				this.el.classList.remove( 'is-lit' );
				if ( this.show ) {
					void this.el.offsetWidth;
					this.el.classList.add( 'is-lit' );
				}
			}
			const done = this.seated && this.r === Infinity && p.rest( at, 0.0005 ) && top.rest( t, 0.05 ) && low.rest( b, 0.05 ) && key.rest( KEY, 0.05 ) && len.rest( this.lenTo, 0.05 ) && dy.rest( 0, 0.05 );
			if ( done ) {
				this.rest();
			}
			this.cut();
			if ( ! done ) {
				this.run();
			}
		}

		run() {
			this.frame = requestAnimationFrame( ( now ) => this.tick( now ) );
		}

		open( i ) {
			clearTimeout( this.wait );
			if ( i === this.at || ! this.box ) {
				return;
			}
			this.down = i > this.at;
			this.under = this.at;
			this.mark( this.at, 'is-at', false );
			this.mark( this.at, 'is-still', false );
			this.at = i;
			this.mark( i, 'is-at', true );
			this.rows.forEach( ( li, n ) => {
				li.classList.toggle( 'is-under', n === this.under );
				li.classList.toggle( 'is-top', n === i );
			} );
			this.show = this.plays++ < SHOW;
			const { p, top, low, key, show } = this, lead = show ? [ 430, 37 ] : [ 520, 45 ], tail = show ? [ 150, 23 ] : [ 520, 45 ];
			[ top.k, top.c ] = this.down ? tail : lead; // لبهٔ جلویی تندتر، پس کش می‌آید
			[ low.k, low.c ] = this.down ? lead : tail;
			[ p.k, p.c, key.k, key.c ] = show ? [ 230, 30, 640, 23 ] : [ 520, 45, 700, 46 ];
			if ( this.calm || ! this.near ) {
				this.write( i, 0 );
				this.rest();
				this.seated = true;
				this.mark( i, 'is-still', true );
				this.rows.forEach( ( li ) => li.classList.remove( 'is-under' ) );
				this.cut();
				return;
			}
			this.r = 0;
			this.opening = this.seated = false;
			if ( ! this.frame ) {
				this.then = performance.now();
				this.run();
			}
		}

		listen() {
			const { el, part } = this;
			this.mark( 0, 'is-at', true );
			this.rows.forEach( ( li, i ) => {
				li.addEventListener( 'pointerenter', ( e ) => {
					if ( e.pointerType === 'mouse' && this.wide ) {
						clearTimeout( this.wait );
						this.wait = setTimeout( () => this.open( i ), 60 );
					}
				} );
				li.addEventListener( 'focusin', () => this.wide && this.open( i ) );
			} );
			el.addEventListener( 'pointermove', ( e ) => {
				if ( e.pointerType !== 'mouse' || ! this.wide || this.calm ) {
					return;
				}
				const b = el.getBoundingClientRect(), x = e.clientX - b.left, y = e.clientY - b.top;
				part.style.setProperty( '--lx', x + 'px' );
				part.style.setProperty( '--ly', y + 'px' );
				if ( this.tag ) {
					this.tag.style.translate = `${ ( ( x / b.width - 0.5 ) * 18 ).toFixed( 1 ) }px ${ ( ( y / b.height - 0.5 ) * 12 ).toFixed( 1 ) }px`;
				}
			} );
			el.addEventListener( 'pointerleave', () => {
				clearTimeout( this.wait );
				[ '--lx', '--ly' ].forEach( ( k ) => part.style.removeProperty( k ) );
				if ( this.tag ) {
					this.tag.style.translate = '';
				}
			} );
			const seen = ( on ) => {
				this.near = on;
				if ( on && this.tag ) {
					this.tag.classList.add( 'is-in' );
				}
			};
			if ( window.IntersectionObserver ) {
				new window.IntersectionObserver( ( [ e ] ) => seen( e.isIntersecting ), { threshold: 0.3 } ).observe( el );
			} else {
				seen( true );
			}
		}
	}

	window.cnckaranPosts = S.widget( 'posts', '[data-ck-po]', ( el ) => new Posts( el ) );
}() );
