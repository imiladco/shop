/**
 * پنجرهٔ دوتکه: قطعه‌ای رنگی که زبانه‌اش در صفحهٔ کناری می‌نشیند. باز و بسته
 * شدن، لبه‌ها، راه‌های تماس، عکس و خواندن تعداد، مشترک میان «استعلام» (quote.js)
 * و «سفارش ساخت» (craft.js). آن دو این‌ها را دارند:
 *   stop نام خانه‌اش در ناو · cy ارتفاع زبانه در دسکتاپ · plate() ارتفاع صفحه در موبایل
 *   ready() چیزی برای فرستادن هست؟ · letter( phone ) متن پیام · restart() از نو · says متن‌های راه تماس
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	const WORDS = [ 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه', 'ده' ];
	const COUNT = `(?:\\d{1,4}|${ WORDS.join( '|' ) })\\s*(?:عدد|تا(?!\\s*\\d)|دانه|دونه)|[x×]\\s*\\d{1,4}|\\d{1,4}\\s*[x×]`;

	class Pair {
		constructor( hd, dlg, kit ) {
			const q = ( s ) => dlg.querySelector( s );
			Object.assign( this, kit, { hd, dlg } );
			this.form = q( '.ck-q__form' );
			this.pic = q( '.ck-q__pic' );
			this.part = q( '.ck-q__part' );
			this.inner = q( '.ck-q__in' );
			this.send = q( '.ck-hd__send' );
			this.done = q( '.ck-q__done' );
			this.ways = q( '.ck-q__ways' );
			this.say = q( '.ck-q__say' );
			this.icons = {};
			q( '.ck-q__icons' ).content.querySelectorAll( '[data-icon]' ).forEach( ( e ) => {
				this.icons[ e.dataset.icon ] = e.innerHTML;
			} );
			this.phone = kit.phone( hd, this.form.elements.phone, () => this.advise() );
			this.listenWays();
			this.listenDialog();
		}

		advise() {}

		point() {}

		/** پشت ناو موبایل، یا روی همهٔ صفحه؟ */
		get modal() {
			return this.hd.wide || ! this.hd.dock;
		}

		/* ---------- خواندن نوشته ---------- */

		/** واژه‌ای کامل، نه تکه‌ای از واژهٔ دیگر */
		static find( text, pattern ) {
			const m = text.match( new RegExp( `(^|\\s)(${ pattern })(?!\\S)`, 'i' ) );
			return m ? { at: m.index + m[ 1 ].length, text: m[ 2 ], groups: m.slice( 3 ) } : null;
		}

		/** «۴ عدد»، «دو تا»، «x3»؛ عدد تنها و بازه («۴ تا ۶») تعداد نیست */
		static count( text ) {
			const m = Pair.find( text, COUNT );
			if ( ! m ) {
				return null;
			}
			const digits = m.text.match( /\d+/ ), word = WORDS.filter( ( w ) => m.text.indexOf( w ) === 0 ).pop();
			return { ...m, n: Math.max( 1, digits ? +digits[ 0 ] : WORDS.indexOf( word ) + 1 ) };
		}

		/* ---------- عکس ---------- */

		/** کوچک می‌شود و دیده می‌شود: تاریک یا تار بودن را همین حالا بگوییم بهتر است */
		static async look( file ) {
			const out = { photo: file, url: '', note: '' };
			try {
				const bmp = await window.createImageBitmap( file );
				const canvas = ( max, read ) => {
					const k = Math.min( 1, max / Math.max( bmp.width, bmp.height ) );
					const c = Object.assign( document.createElement( 'canvas' ), { width: Math.max( 1, Math.round( bmp.width * k ) ), height: Math.max( 1, Math.round( bmp.height * k ) ) } );
					c.getContext( '2d', { willReadFrequently: read } ).drawImage( bmp, 0, 0, c.width, c.height );
					return c;
				};
				out.note = Pair.judge( canvas( 640, true ) );
				if ( file.size > 6e5 ) {
					const blob = await new Promise( ( ok ) => canvas( 1600, false ).toBlob( ok, 'image/jpeg', 0.85 ) );
					out.photo = blob ? new File( [ blob ], 'photo.jpg', { type: 'image/jpeg' } ) : file;
				}
				out.url = URL.createObjectURL( out.photo );
			} catch ( e ) {
				out.note = 'عکس پیوست شد'; // قالبی که این مرورگر نشان نمی‌دهد
			}
			return out;
		}

		/** تیزی را تکه‌تکه می‌سنجد، تا قطعهٔ واضح جلوی زمینهٔ محو رد نشود */
		static judge( canvas ) {
			const { width: w, height: h } = canvas, d = canvas.getContext( '2d' ).getImageData( 0, 0, w, h ).data, grey = new Float32Array( w * h ), crisp = [];
			let light = 0;
			for ( let i = 0; i < grey.length; i++ ) {
				grey[ i ] = d[ i * 4 ] * 0.3 + d[ i * 4 + 1 ] * 0.59 + d[ i * 4 + 2 ] * 0.11;
				light += grey[ i ] / grey.length;
			}
			for ( let y = 1; y + 40 < h; y += 40 ) {
				for ( let x = 1; x + 40 < w; x += 40 ) {
					let edge = 0;
					for ( let j = y; j < y + 40; j++ ) {
						for ( let i = x; i < x + 40; i++ ) {
							const o = j * w + i;
							edge += Math.pow( 4 * grey[ o ] - grey[ o - 1 ] - grey[ o + 1 ] - grey[ o - w ] - grey[ o + w ], 2 ) / 1600;
						}
					}
					crisp.push( edge );
				}
			}
			crisp.sort( ( a, b ) => b - a );
			return light < 38 ? 'عکس تاریک است؛ عوضش کنید' : crisp[ 2 ] < 30 ? 'عکس تار است؛ عوضش کنید' : '';
		}

		/** لینک واتساپ عکس نمی‌برد، ولی کلیپ‌بورد می‌برد */
		static async toClipboard( file ) {
			try {
				const png = window.createImageBitmap( file ).then( ( bmp ) => {
					const c = Object.assign( document.createElement( 'canvas' ), { width: bmp.width, height: bmp.height } );
					c.getContext( '2d' ).drawImage( bmp, 0, 0 );
					return new Promise( ( ok ) => c.toBlob( ok, 'image/png' ) );
				} );
				await window.navigator.clipboard.write( [ new window.ClipboardItem( { 'image/png': png } ) ] );
				return true;
			} catch ( e ) {
				return false;
			}
		}

		/* ---------- فرستادن ---------- */

		/** پیام آماده در واتساپ باز می‌شود؛ یک عکس هم کپی می‌شود (همین حالا، داخل کلیک؛ وگرنه مرورگر نمی‌گذارد) */
		async mail( pic, many ) {
			const copied = pic && Pair.toClipboard( pic );
			window.open( this.link( this.hd.data.chat, this.letter( this.phone.number() ) ), '_blank', 'noopener' );
			this.finish( ! many ? 'متن آماده است؛ فقط دکمهٔ ارسال را بزنید.' : await copied ? 'متن آماده است. عکس هم کپی شد؛ در همان گفتگو بچسبانید و بفرستید.' : this.says.manual );
		}

		finish( text ) {
			this.done.querySelector( 'p' ).textContent = text;
			this.form.hidden = true;
			this.done.hidden = false;
			this.sent();
			if ( ! this.hd.calm ) {
				this.part.animate( { translate: [ '34px 0', '0 0' ] }, { duration: 620, easing: 'cubic-bezier(.3,1.5,.5,1)' } );
			}
			this.done.querySelector( 'button' ).focus( { preventScroll: true } );
		}

		/** فرم خالی، پس از فرستادن */
		fresh() {
			this.form.reset();
			this.phone.clear();
			this.form.hidden = false;
			this.done.hidden = true;
		}

		/* ---------- پنجره ---------- */

		/** لبه‌ها: پهلوبه‌پهلو در دسکتاپ، روی هم در موبایل */
		seat() {
			const { dlg, part, pic } = this;
			if ( ! dlg.open ) {
				return;
			}
			let keys;
			if ( this.hd.wide ) {
				const W = dlg.offsetWidth, H = dlg.offsetHeight, x = W - this.inner.offsetWidth;
				keys = S.sideKey( { W, H, x, tip: x - 112, cy: this.cy || H / 2, a: 50, b: 66, R: 28, F: 18, r: 18, gap: 10 } );
			} else {
				const P = this.plate( dlg.classList.contains( 'is-typing' ) || innerHeight < 480, innerHeight < 740 );
				dlg.style.setProperty( '--p', P + 'px' );
				const W = part.offsetWidth, H = part.offsetHeight;
				dlg.style.setProperty( '--h', H + 'px' );
				keys = S.sideKey( { W: H, H: W, x: P, tip: P - 46, cy: 92, a: 38, b: 50, R: 26, F: 14, r: 16, gap: 8 } ).map( this.lie );
			}
			part.style.clipPath = S.clip( keys[ 0 ] );
			pic.style.clipPath = S.clip( keys[ 1 ] );
		}

		rise() {
			const { dlg } = this, page = document.documentElement;
			if ( ! this.done.hidden ) {
				this.restart();
			}
			this.stay();
			this.point();
			if ( ! this.modal ) {
				this.hd.dock.open( this.stop ); // شاید هنوز در حال رفتن بود و ناو آزاد شده
			}
			if ( ! dlg.open ) {
				if ( this.modal ) {
					// نوار اسکرول که می‌رود، صفحه جابه‌جا نشود
					const bar = innerWidth - page.clientWidth;
					if ( bar ) {
						page.style[ page.getBoundingClientRect().left > 0 ? 'paddingLeft' : 'paddingRight' ] = bar + 'px';
					}
					dlg.showModal();
				} else {
					dlg.show();
				}
			}
			this.seat();
		}

		/** روی گوشی عنوان فوکوس می‌گیرد، تا صفحه‌کلید خودبه‌خود باز نشود */
		focus( field ) {
			( field && this.hd.wide ? field : this.dlg.querySelector( '.ck-q__title' ) ).focus( { preventScroll: true } );
		}

		/** from = تا کجا پایین کشیده شده */
		shut( from = 0 ) {
			const { dlg, hd } = this;
			if ( ! dlg.open || this.leaving ) {
				return;
			}
			if ( hd.calm ) {
				dlg.close();
				return;
			}
			this.leaving = dlg.animate( hd.wide ? { opacity: [ 1, 0 ], translate: [ '0 0', '0 10px' ] } : { translate: [ `0 ${ from }px`, '0 100%' ] }, { duration: hd.wide ? 150 : 220, easing: 'ease-in' } );
			this.leaving.finished.then( () => {
				this.leaving = null;
				dlg.close();
			}, () => {} );
		}

		/** بسته شدنِ نیمه‌کاره لغو می‌شود */
		stay() {
			if ( this.leaving ) {
				this.leaving.cancel();
				this.leaving = null;
			}
		}

		/** بی‌حرکت؛ وقتی اندازهٔ صفحه از مرز موبایل می‌گذرد */
		close() {
			this.stay();
			if ( this.dlg.open ) {
				this.dlg.close();
			}
		}

		listenDialog() {
			const { dlg, hd } = this, on = hd.on.bind( hd ), view = window.visualViewport;
			on( dlg.querySelector( '.ck-q__x' ), 'click', () => this.shut() );
			if ( hd.dock ) {
				hd.dock.pull( dlg, ( y ) => this.shut( y ) );
			}
			on( dlg, 'cancel', ( e ) => {
				if ( e.target === dlg ) { // انصراف از انتخاب فایل هم همین نام را دارد
					e.preventDefault();
					this.shut();
				}
			} );
			on( dlg, 'close', () => {
				document.documentElement.style.paddingLeft = document.documentElement.style.paddingRight = '';
				[ '--kb', '--vh' ].forEach( ( v ) => dlg.style.removeProperty( v ) );
				dlg.classList.remove( 'is-typing' );
				if ( hd.dock && hd.dock.at === this.stop ) {
					hd.dock.open( '' );
				}
			} );
			on( dlg, 'click', ( e ) => {
				const b = dlg.getBoundingClientRect();
				if ( e.target === dlg && this.modal && e.detail && ( e.clientX < b.left || e.clientX > b.right || e.clientY < b.top || e.clientY > b.bottom ) ) {
					this.shut();
				}
			} );
			[ 'dragenter', 'dragover', 'dragleave', 'drop' ].forEach( ( type ) => on( dlg, type, ( e ) => {
				e.preventDefault();
				this.pic.classList.toggle( 'is-over', type === 'dragenter' || type === 'dragover' );
				if ( type === 'drop' && ! this.form.hidden ) {
					this.take( e.dataTransfer.files );
				}
			} ) );
			on( dlg, 'paste', ( e ) => {
				if ( e.clipboardData.files.length && ! this.form.hidden ) {
					e.preventDefault();
					this.take( e.clipboardData.files );
				}
			} );
			on( this.form, 'submit', ( e ) => {
				e.preventDefault();
				this.submit();
			} );
			if ( window.ResizeObserver ) {
				const see = new window.ResizeObserver( () => requestAnimationFrame( () => this.seat() ) );
				see.observe( this.part );
				hd.off.push( () => see.disconnect() );
			}
			// صفحه‌کلید گوشی باز شود، برگه روی آن می‌ایستد و فقط آنچه نوشته می‌شود می‌ماند
			if ( view ) {
				on( view, 'resize', () => {
					if ( hd.wide || ! dlg.open ) {
						return;
					}
					dlg.style.setProperty( '--kb', Math.max( 0, innerHeight - view.height - view.offsetTop ) + 'px' );
					dlg.style.setProperty( '--vh', view.height + 'px' );
					dlg.classList.toggle( 'is-typing', this.typing( view ) );
					this.seat();
				} );
			}
		}

		/**
		 * کلیک روی هرچه با selector جور است، پنجره را باز می‌کند؛ own فقط داخل همین هدر.
		 * اسکرول نرم قالب‌ها لینک ‎#‎ را پیش از ما لغو می‌کند، پس آن لغو به حساب نمی‌آید؛
		 * و روی body است تا به اسکرول المنتور (روی document) نرسد. در ویرایشگر زودتر از خود آن.
		 */
		opens( selector, own, fn ) {
			const { hd } = this;
			hd.on( document.body, 'click', ( e ) => {
				const a = e.target.closest && e.target.closest( selector + ', ' + own );
				if ( ! a || ( e.defaultPrevented && ! a.hash ) || e.ctrlKey || e.metaKey || e.shiftKey || ( a.matches( own ) && ! hd.el.contains( a ) ) ) {
					return;
				}
				e.preventDefault();
				if ( a.hash ) {
					e.stopPropagation();
				}
				if ( hd.search ) {
					hd.search.close();
				}
				fn( a );
			}, document.body.classList.contains( 'elementor-editor-active' ) );
		}

		/* ---------- پیام‌رسان‌ها ---------- */

		listenWays() {
			const { ways, hd } = this, on = hd.on.bind( hd ), mouse = S.media( '(hover: hover) and (pointer: fine)' );
			ways.querySelectorAll( 'a' ).forEach( ( a ) => {
				on( a, 'pointerenter', ( e ) => e.pointerType !== 'touch' && this.point( a ) );
				on( a, 'focus', () => a.matches( ':focus-visible' ) && this.point( a ) );
				on( a, 'blur', () => this.point() );
			} );
			on( ways, 'pointerleave', () => this.point() );
			on( ways, 'click', ( e ) => {
				const a = e.target.closest( 'a' );
				if ( a && a.dataset.way ) {
					this.through( a );
				} else if ( a && mouse && e.detail && window.navigator.clipboard ) {
					e.preventDefault();
					this.copy( a );
				}
			} );
		}

		/** همان پیام با پیام‌رسان می‌رود: واتساپ متن را در لینک می‌گیرد، بقیه از کلیپ‌بورد */
		through( a ) {
			a.ckHref = a.ckHref || a.href;
			a.href = a.ckHref;
			if ( this.form.hidden || ! this.ready() ) {
				return;
			}
			const { says } = this, more = this.pictured() ? ' ' + says.files : '', failed = () => {
				this.say.textContent = says.failed;
			};
			if ( a.dataset.way === 'whatsapp' ) {
				a.href = this.link( a.ckHref, this.letter() );
				this.say.textContent = says.whatsapp + more;
			} else if ( window.navigator.clipboard ) {
				window.navigator.clipboard.writeText( this.letter() ).then( () => {
					this.say.textContent = says.copied + more;
				}, failed );
			} else {
				failed();
			}
		}
	}

	window.cnckaranPair = Pair;
}() );
