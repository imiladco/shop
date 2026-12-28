/**
 * پنجرهٔ «سفارش ساخت»: چند کلمه دربارهٔ قطعه و یک شماره؛ نقشه و عکس اختیاری است.
 * هم‌زمان با نوشتن، قطعه روی کاغذ نقشه کشیده می‌شود ( sketch.js ). تا خانه خالی
 * است، نمونه‌ها خودشان نوشته می‌شوند. پوستهٔ پنجره در pair.js است؛ هدر آن را می‌سازد:
 *   window.cnckaranCraft( hd, dialog, kit )
 */
( function () {
	'use strict';

	const Pair = window.cnckaranPair;
	const SIZE = 25e6; // فایل بزرگ‌تر در پیام‌رسان‌ها هم نمی‌رود

	class Craft extends Pair {
		constructor( hd, dlg, kit ) {
			super( hd, dlg, kit );
			const q = ( s ) => dlg.querySelector( s );
			this.stop = 'make';
			this.says = { files: 'فایل را هم همان‌جا بگذارید.', failed: 'متن کپی نشد؛ در واتساپ خودش آماده است.', whatsapp: 'متن در واتساپ آماده است؛ فقط ارسال را بزنید.', copied: 'متن سفارش کپی شد؛ در گفتگو بچسبانید.', manual: 'متن آماده است. فایل را هم در همان گفتگو بفرستید.' };
			this.text = this.form.elements.what;
			this.ink = q( '.ck-mk__ink' );
			this.pen = q( '.ck-mk__draw' );
			this.sheets = q( '.ck-mk__files' );
			this.more = q( '.ck-mk__more > :last-child' );
			this.sign = q( '.ck-q__sign' );
			this.code = q( '.ck-mk__qr' );
			this.file = q( '.ck-mk__file' );
			this.samples = hd.data.samples || [];
			this.turn = 0;
			this.files = [];
			this.shown = null;
			this.listen();
			this.opens( 'a[href="#craft"], .ck-bt__box[href$="#make"]', '.ck-hd__make', ( a ) => this.open( a.dataset.start ) );
			this.write();
		}

		/* ---------- نقشه ---------- */

		/** نقشه نرم به اندازهٔ تازه می‌رود؛ قطعهٔ تازه با یک چرخش می‌آید */
		sketch( text ) {
			const S = window.cnckaranSketch, part = S.measure( this.en( text ), Pair.count );
			cancelAnimationFrame( this.raf );
			if ( ! part.kind ) {
				this.shown = null;
				return part;
			}
			const key = JSON.stringify( [ part.to, part.metal, part.n, part.z, part.know ] ), same = !! this.shown && this.shown.kind === part.kind;
			const from = same ? this.shown.at : { ...part.to, L: part.to.L * 0.5 }, still = this.hd.calm || ( same && this.shown.key === key && this.shown.rest );
			if ( ! same && ! this.hd.calm && this.dlg.open ) {
				this.sign.querySelector( '.ck-icon' ).animate( { rotate: [ '0deg', '-28deg', '0deg' ] }, { duration: 620, easing: 'cubic-bezier(.3,1.5,.5,1)' } );
			}
			this.shown = { kind: part.kind, at: from, key };
			this.pen.classList.toggle( 'is-metal', !! part.metal );
			let t0;
			const step = ( t ) => {
				t0 = t0 === undefined ? t : t0;
				const x = still ? 1 : Math.min( 1, Math.max( 0, ( t - t0 ) / 560 ) ), p = 1 - Math.pow( 1 - x, 3 ), at = {};
				Object.keys( part.to ).forEach( ( k ) => {
					const a = from[ k ] === undefined ? part.to[ k ] : from[ k ];
					at[ k ] = a + ( part.to[ k ] - a ) * p;
				} );
				this.shown.at = at;
				this.shown.rest = x === 1;
				this.pen.innerHTML = S.plot( part, at, same ? 0 : ( 1 - p ) * -70 );
				if ( x < 1 ) {
					this.raf = requestAnimationFrame( step );
				}
			};
			step( performance.now() );
			return part;
		}

		/** تا خانه خالی است نمونه خودش نوشته می‌شود و نقشه دنبالش می‌آید؛ از یک خط راهنما گویاتر است */
		demo( i ) {
			clearTimeout( this.timer );
			const text = this.samples[ this.turn ], idle = !! text && this.dlg.open && ! this.form.hidden && ! this.text.value && ! this.files.length, calm = this.hd.calm;
			this.dlg.classList.toggle( 'is-demo', idle );
			if ( ! idle ) {
				return;
			}
			const next = calm ? text.length : ( i || 0 ) + 1;
			this.text.placeholder = 'مثلاً ' + text.slice( 0, next );
			if ( /[\s،]/.test( text[ next ] || ' ' ) ) {
				this.sketch( text.slice( 0, next ) );
			}
			if ( ! calm ) {
				this.timer = next < text.length ? setTimeout( () => this.demo( next ), 55 ) : setTimeout( () => {
					this.turn = ( this.turn + 1 ) % this.samples.length;
					this.demo();
				}, 2600 );
			}
		}

		/* ---------- نوشته و فایل‌ها ---------- */

		/** واژه‌های فهمیده‌شده رنگی می‌شوند، و هر متن پنجره با آنچه داریم جور می‌شود */
		write() {
			const { dlg, safe } = this, text = this.text.value, what = text.trim(), n = this.files.length, told = !! what || n > 0;
			const part = what ? this.sketch( text ) : { marks: [], pieces: 1 }, tally = n || ( part.pieces > 1 ? part.pieces : 0 );
			dlg.classList.toggle( 'is-sized', !! part.kind );
			dlg.classList.toggle( 'has-files', n > 0 );
			dlg.classList.toggle( 'is-some', tally > 0 );
			if ( tally ) {
				this.roll( this.sign.querySelector( 'b' ), tally, this.hd.calm );
				this.sign.querySelector( 'p > span' ).textContent = n ? 'فایل' : 'عدد';
			}
			let at = 0;
			this.ink.innerHTML = part.marks.sort( ( a, b ) => a[ 0 ] - b[ 0 ] ).map( ( [ a, b ] ) => {
				if ( a < at ) {
					return '';
				}
				const s = safe( text.slice( at, a ) ) + `<mark>${ safe( text.slice( a, b ) ) }</mark>`;
				at = b;
				return s;
			} ).join( '' ) + safe( text.slice( at ) );
			this.ink.scrollTop = this.text.scrollTop;
			this.more.textContent = n ? 'افزودن فایل' : 'افزودن نقشه یا عکس';
			this.send.textContent = told ? 'ارسال سفارش' : 'با من تماس بگیرید';
			this.say.textContent = this.form.hidden ? 'یا مستقیم در پیام‌رسان بپرسید' : told ? 'یا بدون شماره، همین را در پیام‌رسان بفرستید' : 'یا مستقیم در پیام‌رسان بفرستید';
			this.demo();
		}

		list() {
			const { safe, icons } = this;
			this.sheets.innerHTML = this.files.map( ( e, i ) => {
				const name = safe( e.name );
				return '<li>' + ( e.url ? `<img src="${ e.url }" alt="${ name }">` : `<b dir="ltr">${ safe( ( e.name.split( '.' ).pop() || '' ).toUpperCase().slice( 0, 5 ) ) }</b><span dir="ltr">${ name }</span>` )
					+ ( e.note ? `<small>${ safe( e.note ) }</small>` : '' ) + `<button type="button" data-drop="${ i }" aria-label="حذف ${ name }">${ icons.close }</button></li>`;
			} ).join( '' );
			this.write();
		}

		take( files ) {
			[ ...files ].forEach( ( file ) => {
				const e = { photo: file, name: file.name, url: '', note: file.size > SIZE ? 'فایل بزرگ است؛ شاید نرود' : '' };
				this.files.push( e );
				if ( file.type.indexOf( 'image/' ) === 0 ) {
					Pair.look( file ).then( ( seen ) => {
						if ( ! this.files.includes( e ) ) {
							URL.revokeObjectURL( seen.url );
							return;
						}
						e.url = seen.url;
						e.note = seen.url ? seen.note : e.note; // نقشه با اندازهٔ اصلی خودش می‌رود
						this.list();
					} );
				}
			} );
			this.list();
		}

		/* ---------- فرستادن ---------- */

		ready() {
			return !! this.text.value.trim() || this.files.length > 0;
		}

		pictured() {
			return this.files.length > 0;
		}

		letter( phone ) {
			return [ this.hd.data.says.craft, this.text.value.trim(), this.files.length && 'نقشه یا عکس را هم می‌فرستم.', phone && `تماس: ${ this.fa( phone ) }` ].filter( Boolean ).join( '\n' );
		}

		submit() {
			if ( this.phone.check() ) {
				this.mail( this.files.length === 1 && this.files[ 0 ].url && this.files[ 0 ].photo, this.files.length );
			}
		}

		sent() {
			this.pic.inert = true;
			this.write();
		}

		restart() {
			this.files.forEach( ( e ) => e.url && URL.revokeObjectURL( e.url ) );
			this.files = [];
			this.fresh();
			this.pic.inert = false;
			this.list();
		}

		/* ---------- پنجره ---------- */

		plate( typing, short ) {
			return typing || short ? 128 : 226;
		}

		seat() {
			this.pen.setAttribute( 'viewBox', this.hd.wide ? '0 0 340 330' : '10 14 330 252' );
			super.seat();
		}

		/** @param {string} [start] چه چیزی دارد: file | photo | text؛ با فایل، صفحه‌کلید گوشی بی‌خود باز نشود */
		open( start ) {
			this.rise();
			this.write();
			this.focus( /file|photo/.test( start || '' ) ? this.file : this.text );
		}

		/** نقشه یا عکس بیشتر وقت‌ها روی گوشی است؛ کد پیام‌رسان روی کاغذ می‌آید تا همان‌جا باز شود */
		point( a ) {
			const d = a && a.dataset.way && this.hd.wide ? window.cnckaranQr( a.ckHref || a.href ) : '';
			this.code.classList.toggle( 'is-in', !! d );
			if ( d ) {
				this.code.querySelector( 'path' ).setAttribute( 'd', d );
				this.code.querySelector( 'small' ).textContent = `${ a.textContent.trim() } باز می‌شود؛ عکس را همان‌جا بفرستید`;
			}
		}

		listen() {
			const { text, file, hd } = this, on = hd.on.bind( hd );
			on( text, 'input', () => this.write() );
			on( text, 'scroll', () => {
				this.ink.scrollTop = text.scrollTop;
			} );
			on( text, 'keydown', ( e ) => {
				if ( e.key === 'Enter' && ! e.shiftKey && ! e.isComposing ) {
					e.preventDefault();
					this.form.elements.phone.focus();
				}
			} );
			on( file, 'change', () => {
				this.take( file.files );
				file.value = '';
			} );
			on( this.sheets, 'click', ( e ) => {
				const b = e.target.closest( '[data-drop]' );
				if ( b ) {
					const [ gone ] = this.files.splice( +b.dataset.drop, 1 );
					URL.revokeObjectURL( gone.url );
					this.list();
					file.focus( { preventScroll: true } );
				}
			} );
			on( this.dlg, 'close', () => clearTimeout( this.timer ) );
			on( this.done.querySelector( 'button' ), 'click', () => {
				this.restart();
				text.focus();
			} );
			hd.off.push( () => {
				clearTimeout( this.timer );
				cancelAnimationFrame( this.raf );
			} );
		}
	}

	window.cnckaranCraft = ( hd, dlg, kit ) => new Craft( hd, dlg, kit );
}() );
