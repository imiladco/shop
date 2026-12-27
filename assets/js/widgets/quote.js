/**
 * پنجرهٔ استعلام: لیستی از قطعه‌ها که نوشته، انتخاب، عکاسی یا از کارت محصول
 * فرستاده می‌شوند. لیست می‌تواند خالی بماند؛ آن‌وقت فقط شماره می‌رود.
 * پیام آماده در واتساپ باز می‌شود. هدر آن را می‌سازد و ابزارهایش را می‌دهد:
 *   window.cnckaranQuote( hd, dialog, kit ) → { open, shut, close, isOpen, stop }
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	const KEY = 'ck-quote';
	const WORDS = [ 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه', 'ده' ];
	const COUNT = `(?:\\d{1,4}|${ WORDS.join( '|' ) })\\s*(?:عدد|تا(?!\\s*\\d)|دانه|دونه)|[x×]\\s*\\d{1,4}|\\d{1,4}\\s*[x×]`;
	const KINDS = { نو: 'نو|آکبند', استوک: 'استوک|کارکرده|دست ?دوم' };
	const SPRING = 'cubic-bezier(.3,1.35,.5,1)', SOFT = 'cubic-bezier(.2,.8,.2,1)';

	class Quote {
		constructor( hd, dlg, kit ) {
			const q = ( s ) => dlg.querySelector( s );
			Object.assign( this, kit, { hd, dlg, kit } );
			this.form = q( '.ck-q__form' );
			this.text = this.form.elements.part;
			this.pic = q( '.ck-q__pic' );
			this.part = q( '.ck-q__part' );
			this.inner = q( '.ck-q__in' );
			this.list = q( '.ck-q__list ul' );
			this.pick = q( '.ck-q__pick' );
			this.ink = q( '.ck-q__ink' );
			this.hint = q( '.ck-q__hint' );
			this.make = q( '.ck-q__make' );
			this.send = q( '.ck-hd__send' );
			this.done = q( '.ck-q__done' );
			this.ways = q( '.ck-q__ways' );
			this.say = q( '.ck-q__say' );
			this.pin = q( '.ck-q__pin' );
			this.photo = q( '.ck-q__pic > img' );
			this.ours = this.photo ? this.photo.getAttribute( 'src' ) : '';
			this.badges = [ ...hd.el.querySelectorAll( '.ck-hd__badge' ) ];
			this.icons = {};
			q( '.ck-q__icons' ).content.querySelectorAll( '[data-icon]' ).forEach( ( e ) => {
				this.icons[ e.dataset.icon ] = e.innerHTML;
			} );
			this.makes = hd.data.makes.map( ( [ id, names ] ) => [ id, [ id, ...names ].map( ( n ) => n.replace( /[.*+?^${}()|[\]\\]/g, '\\$&' ).replace( /[\s\u200c]+/g, ' ?' ) ).sort( ( a, b ) => b.length - a.length ).join( '|' ) ] );
			this.found = new Map();
			this.uid = 0;
			this.items = this.recall();
			this.phone = kit.phone( hd, this.form.elements.phone, () => this.advise() );
			this.listenWords();
			this.listenList();
			this.listenWays();
			this.listenDialog();
			this.draw();
		}

		get isOpen() {
			return this.dlg.open;
		}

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

		/**
		 * تعداد، نو یا استوک، و دستگاه را از جمله بیرون می‌کشد؛ بقیه نام قطعه است.
		 * عدد تنها و بازه («۴ تا ۶») در نام می‌ماند.
		 */
		read( text ) {
			const t = this.en( text ).replace( /\u200c/g, ' ' ), marks = [], it = { n: 1 };
			const take = ( m ) => !! m && ! marks.some( ( [ a, b ] ) => m.at < b && m.at + m.text.length > a ) && !! marks.push( [ m.at, m.at + m.text.length ] );
			const n = Quote.find( t, COUNT );
			if ( take( n ) ) {
				const digits = n.text.match( /\d+/ ), word = WORDS.filter( ( w ) => n.text.indexOf( w ) === 0 ).pop();
				it.n = Math.max( 1, digits ? +digits[ 0 ] : WORDS.indexOf( word ) + 1 );
			}
			Object.keys( KINDS ).forEach( ( kind ) => {
				if ( take( Quote.find( t, KINDS[ kind ] ) ) && ! it.kind ) {
					it.kind = kind;
				}
			} );
			this.makes.some( ( [ id, names ] ) => {
				// بعد از «برای»، مدل هم با برند می‌آید
				const full = Quote.find( t, `(?:برای|دستگاه)\\s+(?:دستگاه\\s+)?(?:${ names })((?:\\s+[a-z]{0,5}-?\\d[\\w-]*)?)` );
				const hit = take( full || Quote.find( t, names ) );
				if ( hit ) {
					it.brand = id;
					it.make = id + ( full ? full.groups[ 0 ].toUpperCase() : '' );
				}
				return hit;
			} );
			marks.sort( ( a, b ) => a[ 0 ] - b[ 0 ] );
			let at = 0, rest = '';
			marks.forEach( ( [ a, b ] ) => {
				rest += text.slice( at, a ) + ' ';
				at = b;
			} );
			it.name = ( rest + text.slice( at ) ).replace( /\s+/g, ' ' ).trim();
			return it.name ? { ...it, marks } : { name: text.trim(), n: 1, marks: [] };
		}

		/** هر سطر، نقطه‌ویرگول یا ویرگول یک قطعه؛ ویرگولِ میان دو رقم نه */
		static split( text ) {
			const digit = ( c ) => /[\d۰-۹]/.test( c || '' );
			return text.replace( /[،,]/g, ( c, i ) => digit( text[ i - 1 ] ) && digit( text[ i + 1 ] ) ? c : '\n' ).split( /[\n؛;]+/ ).map( ( t ) => t.trim() ).filter( Boolean );
		}

		last() {
			return Quote.split( this.text.value ).pop() || '';
		}

		norm( t ) {
			return this.en( t ).toLowerCase().replace( /[\s\u200c]+/g, '' );
		}

		/* ---------- لیست ---------- */

		recall() {
			try {
				return JSON.parse( sessionStorage.getItem( KEY ) || '[]' ).filter( ( it ) => it && it.name ).map( ( it ) => ( { ...it, n: Math.max( 1, +it.n || 1 ), id: ++this.uid } ) );
			} catch ( e ) {
				return [];
			}
		}

		keep() {
			try {
				sessionStorage.setItem( KEY, JSON.stringify( this.items.filter( ( it ) => it.name ).map( ( { name, n, make, kind, page, img } ) => ( { name, n, make, kind, page, img } ) ) ) );
			} catch ( e ) {} // حالت خصوصی؛ لیست فقط در همین صفحه می‌ماند
		}

		has( page ) {
			return !! page && this.items.some( ( it ) => it.page === page );
		}

		put( { marks, brand, ...it } ) {
			const same = ( e ) => [ this.norm( e.name ), e.make, e.kind ].join();
			const twin = ! it.photo && this.items.find( ( e ) => ! e.photo && same( e ) === same( it ) );
			if ( twin ) {
				twin.n = Math.min( 9999, twin.n + it.n );
				this.draw( twin.id );
				return;
			}
			this.items.unshift( { ...it, id: ++this.uid, n: Math.max( 1, it.n || 1 ) } );
			this.draw( this.uid );
		}

		count( id, by ) {
			const it = this.items.find( ( e ) => e.id === id );
			it.n += by;
			if ( it.n < 1 ) {
				if ( it.url ) {
					URL.revokeObjectURL( it.url );
				}
				this.items = this.items.filter( ( e ) => e !== it );
			}
			this.draw();
		}

		static extra( it, safe ) {
			return [ it.make && `<bdi>${ safe( it.make ) }</bdi>`, it.kind && safe( it.kind ) ].filter( Boolean ).join( '، ' );
		}

		row( it ) {
			const { safe, fa, icons } = this, extra = Quote.extra( it, safe ), src = it.url || it.img, label = it.photo ? 'عوض کردن عکس' : 'افزودن عکس';
			return `<li data-id="${ it.id }"><button type="button" class="ck-q__th" aria-label="${ label }" title="${ label }">${ src ? `<img src="${ safe( src ) }" alt="">` : icons.camera }</button>`
				+ `<span class="ck-q__nm"><input type="text" value="${ safe( it.name ) }" aria-label="نام قطعه" placeholder="${ this.hd.wide ? 'نام قطعه، اگر می‌دانید' : 'نام قطعه' }">${ it.note ? `<small class="is-warn">${ safe( it.note ) }</small>` : extra ? `<small>${ extra }</small>` : '' }</span>`
				+ `<span class="ck-q__step"><button type="button" data-by="1" aria-label="یکی بیشتر">${ icons.plus }</button><input type="text" data-n inputmode="numeric" maxlength="4" value="${ fa( it.n ) }" aria-label="تعداد"><button type="button" data-by="-1" aria-label="${ it.n > 1 ? 'یکی کمتر' : 'حذف از لیست' }">${ it.n > 1 ? icons.minus : icons.close }</button></span></li>`;
		}

		draw( fresh ) {
			const { list, dlg, items } = this, draft = list.querySelector( '.is-draft' );
			const was = new Map( [ ...list.querySelectorAll( '[data-id]' ) ].map( ( li ) => [ +li.dataset.id, li.offsetTop - list.scrollTop ] ) );
			const on = document.activeElement && document.activeElement.closest( '.ck-q__list [data-by]' );
			const back = on && [ on.closest( 'li' ).dataset.id, on.dataset.by ];
			list.innerHTML = items.map( ( it ) => this.row( it ) ).join( '' );
			if ( back ) {
				( list.querySelector( `[data-id="${ back[ 0 ] }"] [data-by="${ back[ 1 ] }"]` ) || this.text ).focus( { preventScroll: true } );
			}
			if ( items[ 0 ] && fresh === items[ 0 ].id ) {
				list.scrollTop = 0;
			}
			dlg.classList.toggle( 'is-some', items.length > 0 );
			dlg.classList.toggle( 'has-list', items.length > 0 );
			if ( dlg.open && ! this.hd.calm ) {
				list.querySelectorAll( '[data-id]' ).forEach( ( li ) => this.arrive( li, +li.dataset.id, was, fresh, draft ) );
			}
			this.sketch();
			this.plate( items.find( ( it ) => it.url ) );
			this.sync();
			this.fade();
		}

		/** قطعهٔ تازه از زبانهٔ آبی بیرون می‌آید و بقیه جا باز می‌کنند */
		arrive( li, id, was, fresh, draft ) {
			const from = was.get( id ), move = from === undefined ? 0 : from - li.offsetTop + this.list.scrollTop;
			if ( id === fresh && draft ) {
				li.animate( { scale: [ 0.97, 1.03, 1 ] }, { duration: 340, easing: 'ease-out' } );
			} else if ( from === undefined ) {
				li.animate( { translate: [ '150px -96px', '0 0' ], scale: [ 0.5, 1 ], opacity: [ 0, 1 ] }, { duration: 520, easing: SPRING } );
			} else if ( move ) {
				li.animate( { translate: [ `0 ${ move }px`, '0 0' ] }, { duration: 320, easing: SOFT } );
			} else if ( id === fresh ) {
				li.animate( { scale: [ 1, 1.04, 1 ] }, { duration: 300 } );
			}
		}

		/** ردیف هم‌زمان با نوشتن شکل می‌گیرد */
		sketch() {
			const { list, dlg, safe } = this, text = this.last();
			let li = list.querySelector( '.is-draft' );
			if ( ! text ) {
				if ( li ) {
					li.remove();
				}
				dlg.classList.toggle( 'has-list', this.items.length > 0 );
				return;
			}
			const it = this.read( text ), extra = Quote.extra( it, safe );
			if ( ! li ) {
				list.insertAdjacentHTML( 'afterbegin', '<li class="is-draft" aria-hidden="true"></li>' );
				li = list.firstChild;
				dlg.classList.add( 'has-list' );
				list.scrollTop = 0;
				if ( dlg.open && ! this.hd.calm ) {
					li.animate( { translate: [ '60px -40px', '0 0' ], opacity: [ 0, 1 ] }, { duration: 260, easing: SOFT } );
				}
			}
			li.innerHTML = `<span class="ck-q__th">${ this.icons.camera }</span><span class="ck-q__nm"><b>${ safe( it.name ) }</b>${ extra ? `<small>${ extra }</small>` : '' }</span><output>${ this.fa( it.n ) }</output>`;
		}

		/** عکس خود کاربر جای عکس پنجره می‌نشیند */
		plate( it ) {
			const src = it && it.url || this.ours;
			if ( ! this.photo || this.photo.getAttribute( 'src' ) === src ) {
				return;
			}
			// srcset بر src مقدم است
			this.set = this.set === undefined ? this.photo.getAttribute( 'srcset' ) : this.set;
			if ( src === this.ours && this.set ) {
				this.photo.setAttribute( 'srcset', this.set );
			} else {
				this.photo.removeAttribute( 'srcset' );
			}
			this.photo.src = src;
			if ( ! this.hd.calm ) {
				this.photo.animate( { opacity: [ 0, 1 ], scale: [ 1.06, 1 ] }, { duration: 420, easing: SOFT } );
			}
		}

		fade() {
			if ( ! this.hd.wide ) {
				this.seat();
			}
			this.list.classList.toggle( 'is-deep', this.list.scrollHeight - this.list.scrollTop - this.list.clientHeight > 6 );
		}

		sync() {
			const n = this.items.length, number = this.dlg.querySelector( '.ck-q__sign b' );
			if ( n ) {
				this.roll( number, n, this.hd.calm );
			}
			this.badges.forEach( ( b ) => {
				b.hidden = ! n;
				b.textContent = this.fa( n );
				b.setAttribute( 'aria-label', `، ${ this.fa( n ) } قلم در لیست` );
			} );
			this.advise();
			this.say.textContent = n && ! this.form.hidden ? 'یا بدون شماره، همین لیست را در پیام‌رسان بفرستید' : 'یا مستقیم بپرسید';
			document.querySelectorAll( '.ck-card__ask' ).forEach( ( a ) => a.classList.toggle( 'is-in', this.has( Quote.card( a ).page ) ) );
			this.keep();
		}

		/** یک خط: مهم‌ترین چیزی که هنوز کم است */
		advise() {
			const { items, form, hint } = this, pending = this.text.value.trim(), wide = this.hd.wide;
			const vague = items.find( ( it ) => it.name && ! it.photo && ! it.page && ! /\d/.test( this.en( it.name ) ) );
			this.send.textContent = items.length || pending ? 'ارسال استعلام' : 'با من تماس بگیرید';
			if ( pending ) {
				hint.textContent = ( wide ? 'Enter بزنید' : '+ را بزنید' ) + ' تا به لیست برود؛ قطعهٔ بعدی را هم بنویسید.';
			} else if ( ! items.length ) {
				hint.textContent = 'فقط شماره هم کافی است؛ ما زنگ می‌زنیم.';
			} else if ( vague ) {
				hint.textContent = `عکس، کد یا اندازهٔ «${ vague.name }» قیمت را دقیق می‌کند.`;
			} else if ( wide && ! form.elements.machine.value.trim() && items.some( ( it ) => ! it.make && ! it.page ) ) {
				hint.textContent = 'مدل دستگاه را هم بنویسید تا قطعه دقیقاً سر جایش بنشیند.';
			} else {
				hint.textContent = this.phone.valid() ? 'همه‌چیز کامل است؛ بفرستید.' : 'شماره بگذارید؛ قیمت همه را با یک تماس می‌گوییم.';
			}
		}

		/* ---------- پیشنهاد هنگام نوشتن ---------- */

		/** واژه‌های فهمیده‌شده پشت نوشته رنگی می‌شوند؛ آنچه در فروشگاه هست با قیمت می‌آید */
		offer() {
			const { safe, ink } = this, all = this.text.value, text = this.last(), { name, brand, kind, marks } = this.read( text ), from = all.lastIndexOf( text );
			let at = 0;
			ink.innerHTML = safe( all.slice( 0, from ) ) + marks.map( ( [ a, b ] ) => {
				const t = safe( text.slice( at, a ) ) + `<mark>${ safe( text.slice( a, b ) ) }</mark>`;
				at = b;
				return t;
			} ).join( '' ) + safe( text.slice( at ) );
			ink.scrollLeft = this.text.scrollLeft;
			this.sketch();
			this.fade();
			this.advise();

			clearTimeout( this.wait );
			this.asked = this.norm( name ).length > 1 && this.hd.data.search ? [ name, brand, kind ].join( '|' ) : '';
			if ( ! this.asked ) {
				this.show( [] );
			} else if ( this.found.has( this.asked ) ) {
				this.show( this.found.get( this.asked ) );
			} else {
				this.wait = setTimeout( () => this.ask( this.asked, name, [ brand, kind ].filter( Boolean ) ), 220 );
			}
		}

		ask( key, name, having ) {
			const url = this.hd.data.search, query = [ 'q=' + encodeURIComponent( name ), ...having.map( ( v ) => 'has[]=' + encodeURIComponent( v ) ) ].join( '&' );
			window.fetch( url + ( url.indexOf( '?' ) < 0 ? '?' : '&' ) + query )
				.then( ( r ) => r.ok ? r.json() : Promise.reject() )
				.then( ( data ) => {
					this.found.set( key, ( data.items || [] ).slice( 0, 3 ) );
					if ( this.asked === key && document.activeElement === this.text ) {
						this.show( this.found.get( key ) );
					}
				} )
				.catch( () => this.asked === key && this.show( [] ) );
		}

		show( hits ) {
			const { safe, pick } = this;
			this.hits = hits;
			pick.hidden = ! hits.length;
			pick.innerHTML = '<p>همین حالا در سایت هست</p>' + hits.map( ( p, i ) => {
				const body = ( p.image ? `<img src="${ safe( p.image ) }" alt="" width="40" height="40">` : '<span class="is-blank"></span>' ) + `<b>${ safe( p.name ) }</b><small>${ p.price ? safe( p.price ) : 'افزودن به لیست' }</small>`;
				return p.price ? `<a href="${ safe( p.url ) }">${ body }</a>` : `<button type="button" data-hit="${ i }">${ body }</button>`;
			} ).join( '' );
		}

		clear() {
			this.text.value = '';
			this.offer();
		}

		/** نوشتهٔ درون خانه به لیست می‌رود */
		typed() {
			const all = Quote.split( this.text.value ).reverse();
			this.clear();
			all.forEach( ( t ) => this.put( this.read( t ) ) );
		}

		/* ---------- عکس ---------- */

		/** کوچک می‌شود و دیده می‌شود: تاریک یا تار بودن را همین حالا بگوییم بهتر است */
		async look( it, file ) {
			if ( it.url ) {
				URL.revokeObjectURL( it.url );
			}
			Object.assign( it, { photo: file, url: '', note: '' } );
			try {
				const bmp = await window.createImageBitmap( file );
				const canvas = ( max, read ) => {
					const k = Math.min( 1, max / Math.max( bmp.width, bmp.height ) );
					const c = Object.assign( document.createElement( 'canvas' ), { width: Math.max( 1, Math.round( bmp.width * k ) ), height: Math.max( 1, Math.round( bmp.height * k ) ) } );
					c.getContext( '2d', { willReadFrequently: read } ).drawImage( bmp, 0, 0, c.width, c.height );
					return c;
				};
				it.note = Quote.judge( canvas( 640, true ) );
				if ( file.size > 6e5 ) {
					const blob = await new Promise( ( ok ) => canvas( 1600, false ).toBlob( ok, 'image/jpeg', 0.85 ) );
					it.photo = blob ? new File( [ blob ], 'photo.jpg', { type: 'image/jpeg' } ) : file;
				}
				it.url = URL.createObjectURL( it.photo );
			} catch ( e ) {
				it.note = 'عکس پیوست شد'; // قالبی که این مرورگر نشان نمی‌دهد
			}
			if ( ! this.items.includes( it ) ) {
				URL.revokeObjectURL( it.url ); // تا آماده شود، از لیست رفته بود
				return;
			}
			this.draw();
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

		/** نامی که نوشته شده با عکس اول می‌رود */
		shoot( files ) {
			const pics = [ ...files ].filter( ( f ) => f.type.indexOf( 'image/' ) === 0 || /\.hei[cf]$/i.test( f.name ) );
			if ( ! pics.length || this.form.hidden ) {
				return;
			}
			const it = this.read( this.text.value );
			this.clear();
			pics.reverse().forEach( ( file, i ) => {
				this.put( { ...( i === pics.length - 1 ? it : { name: '', n: 1 } ), photo: file } );
				this.look( this.items[ 0 ], file );
			} );
		}

		/* ---------- فرستادن ---------- */

		machine() {
			return [ this.form.elements.machine.value.trim(), this.make.hidden ? '' : `(${ this.make.textContent })` ].filter( Boolean ).join( ' ' );
		}

		letter( phone ) {
			const { items, fa } = this, kind = this.form.querySelector( '.ck-q__kind :checked' ).value;
			return [
				items.length ? 'سلام، قیمت این قطعه‌ها را می‌خواهم:' : 'سلام، برای استعلام قیمت با من تماس بگیرید.',
				...items.map( ( it, i ) => `${ fa( i + 1 ) }. ${ [ it.name || 'قطعهٔ داخل عکس', `${ fa( it.n ) } عدد`, it.kind, it.make ].filter( Boolean ).join( '، ' ) }` ),
				this.machine() && `دستگاه: ${ this.machine() }`,
				items.length && kind && `نو یا استوک: ${ kind }`,
				phone && `تماس: ${ fa( phone ) }`,
			].filter( Boolean ).join( '\n' );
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

		async submit() {
			if ( this.text.value.trim() ) {
				this.typed();
			}
			if ( ! this.phone.check() ) {
				return;
			}
			const pics = this.items.filter( ( it ) => it.photo );
			const copied = pics.length === 1 && Quote.toClipboard( pics[ 0 ].photo ); // همین حالا، داخل کلیک؛ وگرنه مرورگر نمی‌گذارد
			window.open( this.link( this.hd.data.chat, this.letter( this.phone.number() ) ), '_blank', 'noopener' );
			this.finish( ! pics.length ? 'متن آماده است؛ فقط دکمهٔ ارسال را بزنید.' : await copied ? 'متن آماده است. عکس هم کپی شد؛ در همان گفتگو بچسبانید و بفرستید.' : 'متن آماده است. عکس‌ها را هم در همان گفتگو بفرستید.' );
		}

		finish( text ) {
			this.done.querySelector( 'p' ).textContent = text;
			this.form.hidden = true;
			this.done.hidden = false;
			this.list.inert = true;
			this.sync();
			if ( ! this.hd.calm ) {
				this.part.animate( { translate: [ '34px 0', '0 0' ] }, { duration: 620, easing: 'cubic-bezier(.3,1.5,.5,1)' } );
			}
			this.done.querySelector( 'button' ).focus( { preventScroll: true } );
		}

		restart() {
			this.items.forEach( ( it ) => it.url && URL.revokeObjectURL( it.url ) );
			this.items = [];
			this.form.reset();
			this.phone.clear();
			this.make.hidden = true;
			this.list.inert = false;
			this.form.hidden = false;
			this.done.hidden = true;
			this.offer();
			this.draw();
		}

		/* ---------- پنجره: دو قطعهٔ درهم‌نشسته ---------- */

		/** لبه‌ها: پهلوبه‌پهلو در دسکتاپ، روی هم در موبایل */
		seat() {
			const { dlg, part, pic } = this;
			if ( ! dlg.open ) {
				return;
			}
			let keys;
			if ( this.hd.wide ) {
				const W = dlg.offsetWidth, H = dlg.offsetHeight, x = W - this.inner.offsetWidth;
				keys = S.sideKey( { W, H, x, tip: x - 112, cy: 132, a: 50, b: 66, R: 28, F: 18, r: 18, gap: 10 } );
			} else {
				const typing = dlg.classList.contains( 'is-typing' ), n = this.list.children.length, short = innerHeight < 740;
				const P = n ? 136 + Math.min( typing ? 1 : short ? 2 : 3, n ) * 68 : typing ? 96 : short ? 128 : 176;
				dlg.style.setProperty( '--p', P + 'px' );
				const W = part.offsetWidth, H = part.offsetHeight;
				dlg.style.setProperty( '--h', H + 'px' );
				keys = S.sideKey( { W: H, H: W, x: P, tip: P - 46, cy: 92, a: 38, b: 50, R: 26, F: 14, r: 16, gap: 8 } ).map( this.lie );
			}
			part.style.clipPath = S.clip( keys[ 0 ] );
			pic.style.clipPath = S.clip( keys[ 1 ] );
		}

		open( it ) {
			const { dlg } = this, page = document.documentElement;
			if ( ! this.done.hidden ) {
				this.restart();
			}
			this.stay();
			this.sync();
			this.point();
			if ( ! this.modal ) {
				this.hd.dock.open( 'quote' ); // شاید هنوز در حال رفتن بود و ناو آزاد شده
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
			this.offer();
			if ( it && ! this.has( it.page ) ) {
				this.put( it );
			}
			( it && this.hd.wide ? this.form.elements.phone : this.dlg.querySelector( '.ck-q__title' ) ).focus( { preventScroll: true } );
		}

		shut() {
			const { dlg, hd } = this;
			if ( ! dlg.open || this.leaving ) {
				return;
			}
			if ( hd.calm ) {
				dlg.close();
				return;
			}
			this.leaving = dlg.animate( hd.wide ? { opacity: [ 1, 0 ], translate: [ '0 0', '0 10px' ] } : { translate: [ '0 0', '0 100%' ] }, { duration: hd.wide ? 150 : 220, easing: 'ease-in' } );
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

		/** زمینهٔ سفید زیر راه تماسی که ماوس رویش است */
		point( a ) {
			this.ways.querySelectorAll( 'a' ).forEach( ( e ) => e.classList.toggle( 'is-on', e === a ) );
			if ( ! a ) {
				this.pin.classList.remove( 'is-in' );
				return;
			}
			Object.entries( { px: a.offsetLeft, py: a.offsetTop, pw: a.offsetWidth, ph: a.offsetHeight } ).forEach( ( [ n, x ] ) => this.pin.style.setProperty( '--' + n, x + 'px' ) );
			requestAnimationFrame( () => this.pin.classList.toggle( 'is-in', a.classList.contains( 'is-on' ) ) );
		}

		static card( ask ) {
			const card = ask.closest( '.ck-card' ), title = card && card.querySelector( '.ck-card__title a' ), img = card && card.querySelector( 'img' );
			return title ? { name: title.textContent.trim(), n: 1, page: title.href, img: img ? img.currentSrc || img.src : '' } : {};
		}

		/* ---------- شنونده‌ها ---------- */

		listenWords() {
			const { form, text, pick, hd, dlg } = this, on = hd.on.bind( hd ), add = dlg.querySelector( '.ck-q__add' ), file = dlg.querySelector( '.ck-q__file' );
			on( text, 'input', ( e ) => {
				if ( ! e.isComposing && /[؛;]$|[^\d۰-۹\s][،,]$|[،,]\s$/.test( text.value ) ) {
					this.typed();
				} else {
					this.offer();
				}
			} );
			on( text, 'scroll', () => {
				this.ink.scrollLeft = text.scrollLeft;
			} );
			on( text, 'keydown', ( e ) => {
				if ( e.key === 'Enter' && ! e.isComposing && text.value.trim() ) {
					e.preventDefault();
					this.typed();
				}
			} );
			on( text, 'paste', ( e ) => {
				const t = e.clipboardData.getData( 'text' );
				if ( /\n/.test( t.trim() ) ) {
					e.preventDefault();
					text.value += t.replace( /\s*\n\s*/g, '؛' ); // خانهٔ یک‌سطری سطرها را می‌بلعد
					this.typed();
				}
			} );
			on( dlg.querySelector( '.ck-q__plus' ), 'click', () => {
				this.typed();
				text.focus();
			} );
			on( file, 'change', () => {
				this.shoot( file.files );
				file.value = '';
			} );
			on( pick, 'mousedown', ( e ) => e.preventDefault() ); // خانهٔ نوشتن فوکوس را نگه می‌دارد
			on( pick, 'click', ( e ) => {
				const b = e.target.closest( 'button' );
				if ( b ) {
					const hit = this.hits[ b.dataset.hit ], { n } = this.read( text.value );
					this.clear();
					this.put( { name: hit.name, n, page: hit.url, img: hit.image } );
					text.focus();
				}
			} );
			on( add, 'focusout', ( e ) => {
				if ( ! add.contains( e.relatedTarget ) ) {
					pick.hidden = true;
				}
			} );
			on( text, 'focus', () => this.offer() );
			on( add, 'keydown', ( e ) => {
				const all = [ text, ...pick.querySelectorAll( 'a, button' ) ], i = all.indexOf( document.activeElement ), to = { ArrowDown: i + 1, ArrowUp: i - 1 }[ e.key ];
				if ( e.key === 'Escape' && ! pick.hidden ) {
					e.preventDefault();
					e.stopPropagation();
					text.focus();
					pick.hidden = true;
				}
				if ( to !== undefined && i > -1 && ! pick.hidden && all[ to ] ) {
					e.preventDefault();
					all[ to ].focus();
				}
			} );
			on( form.elements.machine, 'input', () => {
				const v = form.elements.machine.value, t = this.en( v ).replace( /\u200c/g, ' ' ), hit = this.makes.find( ( [ , names ] ) => Quote.find( t, names ) );
				this.make.hidden = ! hit || v.toUpperCase().includes( hit[ 0 ].toUpperCase() );
				this.make.textContent = hit ? hit[ 0 ] : '';
				this.advise();
			} );
			on( form, 'submit', ( e ) => {
				e.preventDefault();
				this.submit();
			} );
			on( this.done.querySelector( 'button' ), 'click', () => {
				this.restart();
				text.focus();
			} );
		}

		listenList() {
			const { list, hd, dlg, pic } = this, on = hd.on.bind( hd ), one = dlg.querySelector( '.ck-q__one' );
			const of = ( e ) => {
				const li = e.target.closest( '[data-id]' );
				return li && this.items.find( ( it ) => it.id === +li.dataset.id );
			};
			let target;
			on( list, 'scroll', () => this.fade(), { passive: true } );
			on( list, 'click', ( e ) => {
				const by = e.target.closest( '[data-by]' ), it = of( e );
				if ( by ) {
					this.count( it.id, +by.dataset.by );
				} else if ( it && e.target.closest( '.ck-q__th' ) ) {
					target = it;
					one.click();
				}
			} );
			on( one, 'change', () => {
				if ( one.files[ 0 ] && this.items.includes( target ) ) {
					this.look( target, one.files[ 0 ] );
				}
				one.value = '';
			} );
			[ 'pointerover', 'focusin' ].forEach( ( type ) => on( list, type, ( e ) => {
				const it = of( e );
				if ( it && it.url ) {
					this.plate( it );
				}
				if ( type === 'focusin' && e.target.matches( '[data-n]' ) ) {
					e.target.select();
				}
			} ) );
			on( list, 'input', ( e ) => {
				const it = of( e );
				if ( e.target.matches( '[data-n]' ) ) {
					const n = this.en( e.target.value ).replace( /\D/g, '' );
					e.target.value = this.fa( n );
					it.n = Math.max( 1, +n );
				} else {
					it.name = e.target.value.trim();
				}
				this.sync();
			} );
			on( list, 'change', ( e ) => {
				if ( e.target.matches( '[data-n]' ) ) {
					this.draw();
				}
			} );
			on( list, 'keydown', ( e ) => {
				if ( e.key === 'Enter' && e.target.matches( 'input' ) ) {
					e.preventDefault();
					this.text.focus();
				}
			} );
			[ 'dragenter', 'dragover', 'dragleave', 'drop' ].forEach( ( type ) => on( dlg, type, ( e ) => {
				e.preventDefault();
				pic.classList.toggle( 'is-over', type === 'dragenter' || type === 'dragover' );
				if ( type === 'drop' ) {
					this.shoot( e.dataTransfer.files );
				}
			} ) );
			on( dlg, 'paste', ( e ) => {
				if ( e.clipboardData.files.length ) {
					e.preventDefault();
					this.shoot( e.clipboardData.files );
				}
			} );
		}

		listenWays() {
			const { ways, hd } = this, on = hd.on.bind( hd ), mouse = S.media( '(hover: hover) and (pointer: fine)' );
			ways.querySelectorAll( 'a' ).forEach( ( a ) => {
				on( a, 'pointerenter', ( e ) => e.pointerType !== 'touch' && this.point( a ) );
				on( a, 'focus', () => a.matches( ':focus-visible' ) && this.point( a ) );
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

		/** لیست با پیام‌رسان می‌رود: واتساپ متن را در لینک می‌گیرد، بقیه از کلیپ‌بورد */
		through( a ) {
			a.ckHref = a.ckHref || a.href;
			a.href = a.ckHref;
			if ( this.form.hidden ) {
				return;
			}
			if ( this.text.value.trim() ) {
				this.typed();
			}
			if ( ! this.items.length ) {
				return;
			}
			const pics = this.items.some( ( it ) => it.photo ) ? ' عکس‌ها را هم همان‌جا بفرستید.' : '', failed = () => {
				this.say.textContent = 'لیست کپی نشد؛ در واتساپ خودش آماده است.';
			};
			if ( a.dataset.way === 'whatsapp' ) {
				a.href = this.link( a.ckHref, this.letter() );
				this.say.textContent = 'لیست در واتساپ آماده است؛ فقط ارسال را بزنید.' + pics;
			} else if ( window.navigator.clipboard ) {
				window.navigator.clipboard.writeText( this.letter() ).then( () => {
					this.say.textContent = 'لیست کپی شد؛ در گفتگو بچسبانید.' + pics;
				}, failed );
			} else {
				failed();
			}
		}

		/** میز کار شماره‌گیر ندارد؛ با ماوس، کلیک شماره را کپی می‌کند */
		copy( a ) {
			const text = a.querySelector( 'bdi' ), icon = a.querySelector( '.ck-icon' );
			a.ckLabel = a.ckLabel || [ text.textContent, icon.innerHTML ];
			window.navigator.clipboard.writeText( a.getAttribute( 'href' ).replace( /^tel:/, '' ).replace( /^\+98/, '0' ) ).then( () => {
				text.textContent = 'کپی شد';
				icon.innerHTML = this.done.querySelector( '.ck-icon' ).innerHTML;
				clearTimeout( a.ckWait );
				a.ckWait = setTimeout( () => {
					[ text.textContent, icon.innerHTML ] = a.ckLabel;
				}, 1600 );
			}, () => {
				window.location.href = a.href;
			} );
		}

		listenDialog() {
			const { dlg, hd } = this, on = hd.on.bind( hd ), view = window.visualViewport;
			on( dlg.querySelector( '.ck-q__x' ), 'click', () => this.shut() );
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
				if ( hd.dock && hd.dock.at === 'quote' ) {
					hd.dock.open( '' );
				}
			} );
			on( dlg, 'click', ( e ) => {
				const b = dlg.getBoundingClientRect();
				if ( e.target === dlg && this.modal && e.detail && ( e.clientX < b.left || e.clientX > b.right || e.clientY < b.top || e.clientY > b.bottom ) ) {
					this.shut();
				}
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
					dlg.classList.toggle( 'is-typing', view.height < 520 );
					this.seat();
				} );
			}
			// کارت محصول، «استعلام همین قطعه» در جستجو، و هر لینک ‎#quote‎ در صفحه
			on( document, 'click', ( e ) => {
				const a = e.target.closest && e.target.closest( '.ck-card__ask, [data-want], a[href="#quote"], .ck-hd__call' );
				if ( ! a || e.defaultPrevented || e.ctrlKey || e.metaKey || e.shiftKey || ( a.matches( '.ck-hd__call' ) && ! hd.el.contains( a ) ) ) {
					return;
				}
				e.preventDefault();
				const it = a.matches( '.ck-card__ask' ) ? Quote.card( a ) : a.dataset.want ? this.read( a.dataset.want ) : null;
				if ( hd.search ) {
					hd.search.close();
				}
				this.open( it && it.name ? it : null );
			}, document.body.classList.contains( 'elementor-editor-active' ) ); // ویرایشگر کلیک را در راه نگه می‌دارد؛ زودتر از آن
		}
	}

	window.cnckaranQuote = ( hd, dlg, kit ) => new Quote( hd, dlg, kit );
}() );
