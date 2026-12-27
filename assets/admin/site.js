/**
 * صفحهٔ «تنظیمات سایت».
 *
 * کادر چسباندن هر لینک یا شماره‌ای را می‌شناسد و سر جایش می‌گذارد؛ پیش‌نمایش
 * با تایپ زنده عوض می‌شود؛ ذخیره بی‌بارگذاری است (Ctrl+S هم).
 */
( function () {
	'use strict';

	const boot = window.cnckaranSite, root = document.getElementById( 'cks' );
	if ( ! boot || ! root ) {
		return;
	}

	const NET = boot.networks, copy = ( o ) => JSON.parse( JSON.stringify( o ) );
	let data = copy( boot.data ), saved = JSON.stringify( data ), ready = boot.ready, section = 'contact', busy = false, asking = false, scan = null;

	/* ---------- ابزار ---------- */

	const ICON = {
		phone: '<path d="M6.5 3h3L11 7.5 9 9a12 12 0 0 0 6 6l1.5-2 4.5 1.500v3a2.500 2.500 0 0 1-2.700 2.500A17 17 0 0 1 4 5.700 2.500 2.500 0 0 1 6.500 3z"/>',
		chat: '<path d="M20 11.500a8 8 0 0 1-11.700 7.100L4 20l1.400-4.200A8 8 0 1 1 20 11.500z"/>',
		file: '<path d="M14 3H7a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h10a2 2 0 0 0 2-2V8zM14 3v5h5M9 13h6M9 17h4"/>',
		pin: '<path d="M12 21s7-5.600 7-11a7 7 0 1 0-14 0c0 5.400 7 11 7 11z"/><circle cx="12" cy="10" r="2.500"/>',
		link: '<path d="M10 14a4 4 0 0 0 6 .4l3-3a4 4 0 0 0-5.700-5.700l-1 1M14 10a4 4 0 0 0-6-.4l-3 3a4 4 0 0 0 5.700 5.700l1-1"/>',
		drag: '<path d="M9 6h.01M15 6h.01M9 12h.01M15 12h.01M9 18h.01M15 18h.01" stroke-width="3"/>',
		trash: '<path d="M5 7h14M10 4h4M7 7l1 13h8l1-13M10 11v5M14 11v5"/>',
		open: '<path d="M14 5h5v5M19 5l-8 8M17 14v4a1 1 0 0 1-1 1H6a1 1 0 0 1-1-1V8a1 1 0 0 1 1-1h4"/>',
		check: '<path d="m5 12.500 4.5 4.5L19 7.5"/>',
		warn: '<path d="M12 4 2.500 20h19zM12 10v4M12 17h.01"/>',
		spark: '<path d="M12 3l1.900 5.600L19.500 10.500l-5.600 1.900L12 18l-1.900-5.600L4.5 10.500l5.600-1.900zM19 16v4M17 18h4"/>',
		box: '<path d="m12 3 8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9"/>',
		mail: '<path d="M4 6h16v12H4zM4 7l8 6 8-6"/>',
	};
	const icon = ( n ) => `<svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">${ ICON[ n ] }</svg>`;

	/** el( 'div.class', { on… , html, … }, …فرزندها ) */
	function el( tag, props, ...kids ) {
		const [ name, ...classes ] = tag.split( '.' ), e = document.createElement( name );
		e.className = classes.join( ' ' );
		Object.entries( props || {} ).forEach( ( [ k, v ] ) => {
			if ( k.startsWith( 'on' ) ) {
				e.addEventListener( k.slice( 2 ), v );
			} else if ( k === 'html' ) {
				e.innerHTML = v; // فقط آیکون‌های خود افزونه
			} else if ( k in e ) {
				e[ k ] = v;
			} else if ( v !== false && v !== null ) {
				e.setAttribute( k, v );
			}
		} );
		e.append( ...kids.flat().filter( ( x ) => x !== null && x !== false && x !== undefined ) );
		return e;
	}

	const en = ( s ) => String( s ).replace( /[۰-۹]/g, ( d ) => d.charCodeAt( 0 ) - 1776 ).replace( /[٠-٩]/g, ( d ) => d.charCodeAt( 0 ) - 1632 );
	const fa = ( s ) => String( s ).replace( /\d/g, ( d ) => String.fromCharCode( 1776 + +d ) );
	/** همتای Networks::phone */
	const tel = ( s ) => en( s ).replace( /[^\d+]/g, '' );
	const world = ( s ) => tel( s ).replace( /^\+/, '' ).replace( /^00/, '' ).replace( /^0(9\d{9})$/, '98$1' );
	const mobile = ( s ) => /^989\d{9}$/.test( world( s ) );
	const bare = ( s ) => tel( s ).replace( /^((\+|00)?98|0)/, '' );
	/** همتای Store::display */
	const pretty = ( s ) => s.replace( /^(09\d\d)(\d{3})(\d{4})$/, '$1 $2 $3' ).replace( /^(0\d\d)(\d{4})(\d{4})$/, '$1 $2 $3' );
	const real = ( s ) => ! /^(912|21)0{6,7}\d$/.test( bare( s ) ); // ۰۹۱۲۰۰۰۰۰۰۰ و ۰۲۱۰۰۰۰۰۰۰۱ نمونه‌اند

	const numeric = ( v ) => /^[\d۰-۹٠-٩\s+()-]+$/.test( v ) && /^\d{10,15}$/.test( world( v ) );

	/** همتای Networks::url برای پیش‌نمایش */
	const url = ( row ) => {
		const v = row.value.trim();
		if ( ! v || /^https?:\/\//i.test( v ) ) {
			return v;
		}
		if ( row.network === 'whatsapp' || ( row.network === 'telegram' && numeric( v ) ) ) {
			return ( row.network === 'whatsapp' ? 'https://wa.me/' : 'https://t.me/+' ) + world( v );
		}
		return NET[ row.network ].pattern.replace( '{v}', encodeURIComponent( v.replace( /^@/, '' ) ) );
	};
	const goodPhone = ( s ) => /^\d{8,15}$/.test( world( s ) ) && real( s );
	/** همتای Networks::valid؛ قاعدهٔ هر شبکه آنجا نوشته شده */
	const valid = ( row ) => {
		const v = row.value.trim();
		if ( row.network === 'whatsapp' ) {
			return goodPhone( v );
		}
		if ( /^(https?:)?\/\/|^[\w-]+(\.[\w-]+)*\.[a-z]{2,}\//i.test( v ) ) {
			return /^(?:(?:https?:)?\/\/)?[^/]+\/[^/?#]/i.test( v );
		}
		return ( row.network === 'telegram' && numeric( v ) ) || /^@?(?=.*[a-z])[\w.-]+(\/[\w.\-@]+)*$/i.test( v );
	};
	const whatsapp = () => data.chats.find( ( r ) => r.network === 'whatsapp' && r.on && valid( r ) );
	const newId = ( list ) => {
		const p = { phones: 'p', chats: 'c', pages: 's' }[ list ];
		let n = 1;
		while ( data[ list ].some( ( r ) => r.id === p + n ) ) {
			n++;
		}
		return p + n;
	};

	/* ---------- شناختن لینک و شماره ---------- */

	const HOSTS = { 'wa.me': 'whatsapp', 'api.whatsapp.com': 'whatsapp', 't.me': 'telegram', 'telegram.me': 'telegram', 'instagram.com': 'instagram', 'rubika.ir': 'rubika', 'ble.ir': 'bale', 'eitaa.com': 'eitaa', 'aparat.com': 'aparat', 'youtube.com': 'youtube', 'youtu.be': 'youtube', 'linkedin.com': 'linkedin', 'x.com': 'x', 'twitter.com': 'x' };
	const CHATS = [ 'whatsapp', 'telegram', 'rubika', 'bale', 'eitaa' ];

	/** @return {{ list, row }|{ field, value }|null} */
	function detect( raw ) {
		const text = raw.trim();
		if ( /^[^\s@/]+@[^\s@]+\.[a-z]{2,}$/i.test( text ) ) {
			return { field: 'email', value: text };
		}
		if ( /^(tel:)?[\d۰-۹٠-٩+()\s-]{8,20}$/i.test( text ) ) {
			return goodPhone( text ) ? { list: 'phones', row: { number: text.replace( /^tel:/i, '' ), label: '' } } : null;
		}
		const m = text.match( /^(?:https?:\/\/)?(?:www\.|m\.)?([a-z0-9.-]+\.[a-z]{2,})(\/\S*)?$/i );
		if ( ! m ) {
			return null;
		}
		const host = m[ 1 ].toLowerCase(), path = ( m[ 2 ] || '' ).replace( /^\/|\/$/g, '' );
		if ( /neshan|balad|goo\.gl$|google\.[a-z.]+$/.test( host ) ) {
			return { field: 'map', value: 'https://' + text.replace( /^https?:\/\//i, '' ) };
		}
		const network = HOSTS[ host ];
		if ( ! network || ! path ) {
			return null;
		}
		const id = path.split( '?' )[ 0 ].replace( /\/$/, '' );
		const value = network === 'whatsapp' ? ( path.match( /(\d{10,15})/ ) || [] )[ 1 ] : /^@?[\w.-]+$/.test( id ) && ! [ 'youtube', 'linkedin' ].includes( network ) ? id.replace( /^@/, '' ) : 'https://' + m[ 1 ] + '/' + id;
		// واتساپ همیشه راه گفتگوست؛ دومین تلگرام یا بله، کانال است
		const taken = data.chats.some( ( r ) => r.network === network && valid( r ) );
		return value ? { list: network === 'whatsapp' || ( CHATS.includes( network ) && ! taken ) ? 'chats' : 'pages', row: { network, value, label: '' } } : null;
	}

	const known = ( hit ) => hit.field ? data[ hit.field ] === hit.value
		: hit.list === 'phones' ? data.phones.some( ( r ) => bare( r.number ) === bare( hit.row.number ) )
			: [ ...data.chats, ...data.pages ].some( ( r ) => r.network === hit.row.network && url( r ) === url( hit.row ) );

	/** @return {string} چه شد؟ */
	function put( text ) {
		const done = [], lost = [];
		text.split( /[\n,،]+/ ).map( ( t ) => t.trim() ).filter( Boolean ).forEach( ( t ) => {
			const hit = detect( t );
			if ( ! hit ) {
				lost.push( t );
			} else if ( known( hit ) ) {
				done.push( 'تکراری بود' );
			} else if ( hit.field ) {
				data[ hit.field ] = hit.value;
				done.push( hit.field === 'email' ? 'ایمیل ثبت شد' : 'نقشه ثبت شد' );
			} else if ( hit.row.network && data[ hit.list ].some( ( r ) => r.network === hit.row.network && ! valid( r ) ) ) {
				const blank = data[ hit.list ].find( ( r ) => r.network === hit.row.network && ! valid( r ) ); // ردیف نمونه یا نیمه‌کاره
				Object.assign( blank, { value: hit.row.value, on: true } );
				done.push( NET[ blank.network ].label + ' کامل شد' );
			} else {
				data[ hit.list ].push( { id: newId( hit.list ), on: true, ...hit.row } );
				done.push( ( hit.list === 'phones' ? 'شماره' : NET[ hit.row.network ].label ) + ' اضافه شد' );
			}
		} );
		draw();
		return { ok: done.join( '، ' ), lost };
	}

	/* ---------- اجزا ---------- */

	const field = ( label, input, hint ) => el( 'label.cks-field', {}, el( 'span', {}, label ), input, hint && el( 'small', {}, hint ) );
	const text = ( obj, key, props = {} ) => el( props.rows ? 'textarea' : 'input', { ...( props.rows ? {} : { type: 'text' } ), value: obj[ key ], ...props, oninput( e ) {
		obj[ key ] = props.type === 'number' ? +e.target.value : e.target.value;
		if ( props.after ) {
			props.after( e.target );
		}
		touch();
	} } );
	const toggle = ( obj, key, label, after ) => el( 'label.cks-switch', { title: label }, el( 'input', { type: 'checkbox', checked: obj[ key ], 'aria-label': label, onchange( e ) {
		obj[ key ] = e.target.checked;
		if ( after ) {
			after();
		}
		touch();
	} } ), el( 'i' ) );
	const card = ( title, note, ...kids ) => el( 'section.cks-card', {}, el( 'header', {}, el( 'h2', {}, title ), note && el( 'p', {}, note ) ), ...kids );

	/** ردیف‌های جابه‌جاشدنی؛ با ماوس و با کلیدهای بالا و پایین روی دستگیره */
	function rows( list, make, empty ) {
		const box = el( 'ul.cks-rows' ), items = data[ list ];
		const move = ( from, to ) => {
			if ( to >= 0 && to < items.length && from !== to ) {
				items.splice( to, 0, items.splice( from, 1 )[ 0 ] );
				draw();
				const grip = root.querySelector( `[data-list="${ list }"] li:nth-child(${ to + 1 }) .cks-grip` );
				if ( grip ) {
					grip.focus();
				}
			}
		};
		box.dataset.list = list;
		items.forEach( ( row, i ) => {
			const li = el( 'li' + ( row.on ? '' : '.is-off' ), {
				ondragover: ( e ) => {
					if ( box.from !== undefined ) {
						e.preventDefault();
						li.classList.add( 'is-over' );
					}
				},
				ondragleave: () => li.classList.remove( 'is-over' ),
				ondrop: ( e ) => {
					e.preventDefault();
					if ( box.from !== undefined ) {
						move( box.from, i );
					}
				},
				ondragend: () => {
					li.draggable = false;
					delete box.from;
				},
				ondragstart: () => {
					box.from = i;
				},
			} );
			li.append(
				el( 'button.cks-grip', { type: 'button', html: icon( 'drag' ), 'aria-label': 'جابه‌جایی؛ با کلیدهای بالا و پایین', onpointerdown: () => {
					li.draggable = true;
				}, onpointerup: () => {
					li.draggable = false;
				}, onkeydown: ( e ) => {
					const step = { ArrowUp: -1, ArrowDown: 1 }[ e.key ];
					if ( step ) {
						e.preventDefault();
						move( i, i + step );
					}
				} } ),
				...make( row, li ),
				toggle( row, 'on', 'نمایش در سایت', () => li.classList.toggle( 'is-off', ! row.on ) ),
				el( 'button.cks-del', { type: 'button', html: icon( 'trash' ), 'aria-label': 'حذف', onclick: () => {
					items.splice( i, 1 );
					draw();
					toast( 'حذف شد', () => {
						items.splice( i, 0, row );
						draw();
					} );
				} } )
			);
			box.append( li );
		} );
		return items.length ? box : el( 'p.cks-empty', {}, empty );
	}

	const mark = ( input, ok ) => {
		input.classList.toggle( 'is-bad', !! input.value.trim() && ! ok );
		return input;
	};

	function phoneRow( row ) {
		const kind = el( 'span.cks-kind' ), wa = el( 'button.cks-wa', { type: 'button', onclick: () => {
			const at = data.chats.find( ( r ) => r.network === 'whatsapp' );
			if ( at ) {
				Object.assign( at, { value: row.number, on: true } );
			} else {
				data.chats.unshift( { id: newId( 'chats' ), network: 'whatsapp', value: row.number, label: '', on: true } );
			}
			draw();
			toast( `واتساپ سایت شد ${ fa( tel( row.number ) ) }` );
		} } );
		const sync = () => {
			const is = whatsapp(), mine = is && bare( is.value ) === bare( row.number );
			kind.textContent = ! row.number.trim() ? '' : mobile( row.number ) ? 'موبایل' : 'ثابت';
			wa.hidden = ! mobile( row.number );
			wa.classList.toggle( 'is-on', !! mine );
			wa.innerHTML = NET.whatsapp.icon;
			wa.append( mine ? 'واتساپ سایت' : 'واتساپ دارد؟' );
		};
		sync();
		const number = text( row, 'number', { dir: 'ltr', inputMode: 'tel', placeholder: '0912 000 0000', 'aria-label': 'شماره', className: 'cks-main', after: ( i ) => {
			mark( i, goodPhone( i.value ) );
			sync();
		} } );
		return [ el( 'span.cks-badge', { html: icon( 'phone' ) } ), mark( number, goodPhone( row.number ) ), text( row, 'label', { placeholder: 'نام: فروش، انبار…', 'aria-label': 'نام شماره' } ), kind, wa ];
	}

	function netRow( row ) {
		const badge = el( 'span.cks-badge.cks-badge--' + row.network, { html: NET[ row.network ].icon } );
		const go = el( 'a.cks-go', { target: '_blank', rel: 'noopener', html: icon( 'open' ), 'aria-label': 'باز کردن', title: 'امتحان کنید' } );
		const why = el( 'small.cks-why', {}, `${ NET[ row.network ].label } لینک با شماره ندارد و این ردیف روی سایت نمی‌آید. در برنامه، تنظیمات، «شناسهٔ کاربری» را بسازید و همان را اینجا بنویسید.` );
		const sync = () => {
			go.href = url( row ) || '#';
			go.hidden = ! valid( row );
			why.hidden = row.network === 'whatsapp' || row.network === 'telegram' || ! numeric( row.value );
		};
		sync();
		const value = text( row, 'value', { dir: 'ltr', placeholder: row.network === 'whatsapp' ? '0912 000 0000' : row.network === 'telegram' ? 'شناسه یا شماره' : 'شناسه، بدون @', 'aria-label': NET[ row.network ].label, className: 'cks-main', after: ( i ) => {
			const hit = i.value.includes( '/' ) && detect( i.value );
			if ( hit && hit.row && hit.row.network === row.network ) {
				i.value = row.value = hit.row.value; // از لینک کامل، شناسه‌اش
			}
			mark( i, valid( row ) );
			sync();
		} } );
		return [ badge, mark( value, valid( row ) ), text( row, 'label', { placeholder: NET[ row.network ].label, 'aria-label': 'متن روی سایت' } ), go, why ];
	}

	const adder = ( list, keys ) => el( 'div.cks-add', {}, el( 'span', {}, 'افزودن:' ), keys.map( ( key ) => el( 'button', { type: 'button', title: NET[ key ].label, 'aria-label': 'افزودن ' + NET[ key ].label, html: NET[ key ].icon, onclick: () => {
		data[ list ].push( { id: newId( list ), network: key, value: '', label: '', on: true } );
		draw();
		root.querySelector( `[data-list="${ list }"] li:last-child .cks-main` ).focus();
	} } ) ) );

	/* ---------- بخش‌ها ---------- */

	const SECTIONS = {
		contact: [ 'تماس', 'phone', () => [
			card( 'شماره‌های تماس', 'به همین ترتیب در هدر، پنجره‌های تماس و فوتر می‌آیند. اولی شمارهٔ اصلی است.',
				rows( 'phones', phoneRow, 'هنوز شماره‌ای نیست؛ در کادر بالا بچسبانید یا دکمهٔ زیر را بزنید.' ),
				el( 'button.cks-more', { type: 'button', onclick: () => {
					data.phones.push( { id: newId( 'phones' ), number: '', label: '', on: true } );
					draw();
					root.querySelector( '[data-list="phones"] li:last-child .cks-main' ).focus();
				} }, '+ شمارهٔ تازه' ) ),
			card( 'ایمیل و نام', '', el( 'div.cks-two', {}, field( 'نام کسب‌وکار', text( data, 'name' ) ), field( 'ایمیل', text( data, 'email', { dir: 'ltr', type: 'email', placeholder: 'info@…' } ) ) ) ),
		] ],
		social: [ 'شبکه‌ها', 'chat', () => [
			card( 'راه‌های گفتگو', 'کاشی‌های فوتر، پنجرهٔ تماس، استعلام و سفارش ساخت.', rows( 'chats', netRow, 'واتساپ را اضافه کنید تا استعلام و پیش‌فاکتور به آن برسد.' ), adder( 'chats', CHATS ) ),
			card( 'کانال‌ها و صفحه‌ها', 'دکمه‌های «کانال تلگرام» و «پیج اینستاگرام» پایین سایت.', rows( 'pages', netRow, 'کانال یا صفحه‌ای نیست.' ), adder( 'pages', Object.keys( NET ).filter( ( k ) => k !== 'whatsapp' ) ) ),
		] ],
		messages: [ 'پیش‌فاکتور و پیام‌ها', 'file', () => {
			const p = data.proforma, area = text( p, 'message', { rows: 11, 'aria-label': 'متن پیام پیش‌فاکتور', onfocus: () => {
				area.used = true;
			} } );
			const chip = ( token ) => el( 'button.cks-chip', { type: 'button', onclick: () => {
				const at = area.used ? area.selectionStart : area.value.length;
				area.setRangeText( token, at, area.used ? area.selectionEnd : at, 'end' );
				area.dispatchEvent( new Event( 'input' ) );
				area.focus();
			} }, token );
			return [
				card( 'درخواست پیش‌فاکتور', 'جای «افزودن به سبد خرید» می‌نشیند و مستقیم واتساپ را با این پیام باز می‌کند.',
					el( 'div.cks-line', {}, toggle( p, 'on', 'پیش‌فاکتور به‌جای سبد خرید' ), el( 'span', {}, 'به‌جای سبد خرید نمایش داده شود' ) ),
					el( 'div.cks-two', {}, field( 'متن دکمه', text( p, 'label' ) ), field( 'شمارهٔ جدا برای پیش‌فاکتور', text( p, 'phone', { dir: 'ltr', placeholder: whatsapp() ? tel( whatsapp().value ) : 'همان واتساپ سایت', after: ( i ) => mark( i, goodPhone( i.value ) ) } ), 'خالی = واتساپ سایت' ) ),
					field( 'متن پیام', area, 'خطی که مقدارش خالی باشد در پیام نمی‌آید.' ),
					el( 'div.cks-chips', {}, TOKENS.map( chip ), el( 'button.cks-reset', { type: 'button', onclick: () => {
						p.message = boot.defaults.proforma.message;
						draw();
					} }, 'متن پیش‌فرض' ) ) ),
				card( 'شروع پیام‌های دیگر', 'ادامهٔ پیام را خود سایت از چیزی که مشتری نوشته می‌سازد.',
					field( 'پنجرهٔ استعلام قیمت', text( data.messages, 'quote' ) ),
					field( 'پنجرهٔ سفارش ساخت', text( data.messages, 'craft' ) ),
					field( 'دکمهٔ استعلام، وقتی پنجره باز نشود', text( data.messages, 'ask' ) ),
					field( 'واتساپ فوتر', text( data.messages, 'chat', { placeholder: 'خالی = گفتگوی بدون متن آماده' } ) ) ),
			];
		} ],
		product: [ 'صفحهٔ محصول', 'box', () => {
			const live = data.live, lacks = boot.noOrigin;
			return [
				card( 'قیمت لحظه‌ای', 'وقتی افزونهٔ ارزی قیمت‌ها را به‌روز کند، نوار سبز با زمان دقیقش بالای قیمت می‌آید و قیمت هر دقیقه خودش تازه می‌شود.',
					el( 'div.cks-line', {}, toggle( live, 'on', 'نمایش قیمت لحظه‌ای', drawSide ), el( 'span', {}, boot.priceAt ? `آخرین به‌روزرسانی قیمت‌ها: ${ new Date( boot.priceAt * 1000 ).toLocaleString( 'fa-IR' ) }` : 'هنوز هیچ افزونه‌ای قیمت‌ها را در پس‌زمینه به‌روز نکرده؛ تا آن موقع نوار پنهان است.' ) ),
					el( 'div.cks-two', {}, field( 'متن نوار', text( live, 'label' ) ), field( 'تا چند ساعت «لحظه‌ای» است؟', text( live, 'hours', { type: 'number', min: 1, max: 720, dir: 'ltr' } ), 'بعد از آن، نوار نارنجی می‌شود و فقط زمان آخرین به‌روزرسانی را می‌گوید.' ) ),
					field( 'توضیح زیر قیمت', text( live, 'note' ), 'خالی = بدون توضیح' ) ),
				card( 'آیتم‌های زیر عنوان محصول', 'هر کدام را روشن یا خاموش کنید. روی همهٔ محصولات اعمال می‌شود؛ محصولی که مقداری نداشته باشد، آن آیتم را نشان نمی‌دهد.',
					el( 'div.cks-facts', {}, facts().map( ( fact, i, all ) => el( 'div.cks-line', {}, toggle( fact, 'on', boot.attributes[ fact.key ], () => {
						data.facts = all.filter( ( f ) => f.on ).map( ( f ) => f.key );
					} ), el( 'span', {}, boot.attributes[ fact.key ] ) ) ) ) ),
				lacks.length ? card( `کشور سازندهٔ ${ fa( lacks.length ) } محصول خالی است`, 'مشتری صنعتی اول همین را می‌پرسد؛ ویژگی «کشور سازنده» را در این محصولات پر کنید.', el( 'div.cks-chips', {}, lacks.map( ( p ) => el( 'a.cks-chip', { href: p.edit, target: '_blank', rel: 'noopener' }, p.title ) ) ) ) : '',
			];
		} ],
		place: [ 'نشانی و ساعت کاری', 'pin', () => [
			card( 'نشانی', 'با تگ پویای «تنظیمات سایت» در هر ویجت المنتور می‌نشیند.',
				field( 'نشانی', text( data, 'address', { rows: 3 } ) ),
				el( 'div.cks-two', {}, field( 'کد پستی', text( data, 'postcode', { dir: 'ltr' } ) ), field( 'لینک نقشه', text( data, 'map', { dir: 'ltr', placeholder: 'نشان، بلد یا گوگل' } ) ) ) ),
			card( 'ساعت کاری', '', el( 'div.cks-hours', {}, data.hours.map( ( day, i ) => el( 'div' + ( day.on ? '' : '.is-off' ), {},
				toggle( day, 'on', boot.days[ i ], draw ), el( 'b', {}, boot.days[ i ] ),
				...( day.on ? [ text( day, 'from', { type: 'time', 'aria-label': 'از' } ), el( 'span', {}, 'تا' ), text( day, 'to', { type: 'time', 'aria-label': 'تا' } ),
					i < 6 && el( 'button.cks-reset', { type: 'button', onclick: () => {
						data.hours.slice( i + 1, 5 ).forEach( ( d ) => Object.assign( d, day ) );
						draw();
					}, hidden: i > 3 }, 'تا چهارشنبه همین' ) ] : [ el( 'span', {}, 'تعطیل' ) ] ) ) ) ) ),
			card( 'معرفی به گوگل', '', el( 'div.cks-line', {}, toggle( data, 'schema', 'کارت کسب‌وکار' ), el( 'span', {}, 'نام، شماره، نشانی، ساعت کاری و شبکه‌ها به‌صورت کارت کسب‌وکار (Schema.org) در صفحهٔ اصلی باشد' ) ) ),
		] ],
		links: [ 'اتصال به سایت', 'link', linksPanel ],
	};
	/** ویژگی‌ها با جای ثابت؛ خاموش‌کردن یکی ردیفش را جابه‌جا نمی‌کند */
	let factOrder;
	const facts = () => {
		factOrder = factOrder || [ ...new Set( [ ...data.facts, ...Object.keys( boot.attributes ) ] ) ].filter( ( k ) => boot.attributes[ k ] );
		return factOrder.map( ( key ) => ( { key, on: data.facts.includes( key ) } ) );
	};
	const TOKENS = [ '[نام محصول]', '[کد محصول]', '[متغیرهای انتخابی]', '[تعداد]', '[قیمت]', '[لینک محصول]' ];

	const WIDGETS = { 'cnckaran-site-header': 'هدر سایت', 'cnckaran-social': 'شبکه‌های اجتماعی', 'cnckaran-icon-header': 'سربرگ آیکون / شماره', 'cnckaran-button': 'دکمه', 'cnckaran-joint': 'سکشن دوتکه', 'cnckaran-trust': 'خرید مطمئن' };
	const short = ( v ) => {
		try {
			return decodeURI( v ).replace( /^https?:\/\/(www\.)?/, '' ).slice( 0, 44 );
		} catch ( e ) {
			return v.slice( 0, 44 );
		}
	};

	/** آنچه در طراحی‌ها هست و در تنظیمات نیست */
	const fresh = () => [ ...new Set( scan.flatMap( ( p ) => p.items ).filter( ( i ) => ! i.match ).map( ( i ) => i.value.replace( /^(tel|mailto):/i, '' ) ) ) ].filter( ( v ) => {
		const hit = detect( v );
		return hit && ! known( hit );
	} );

	function linksPanel() {
		const auto = card( 'همیشه از همین‌جا خوانده می‌شود', '', el( 'ul.cks-uses', {}, [ 'هدر و ناو موبایل: تماس، واتساپ، پیام‌رسان‌ها', 'پنجرهٔ استعلام قیمت و سفارش ساخت', 'دکمهٔ پیش‌فاکتور: فروشگاه، محصول، نمایش سریع، اسلایدر', 'ویجت شبکه‌های اجتماعی', 'تگ پویای «تنظیمات سایت» در هر ویجت المنتور' ].map( ( t ) => el( 'li', {}, el( 'i', { html: icon( 'check' ) } ), t ) ) ) );
		if ( ! scan ) {
			ask( 'GET' );
			return [ auto, card( 'شماره‌ها و لینک‌های دستی', 'در حال گشتن طراحی‌های المنتور…', el( 'div.cks-load' ) ) ];
		}
		const all = scan.flatMap( ( p ) => p.items ), can = all.filter( ( i ) => i.match ).length;
		const add = fresh();
		return [ auto, card( 'شماره‌ها و لینک‌های دستی', all.length ? 'این‌ها در خود طراحی نوشته شده‌اند و با تغییر تنظیمات عوض نمی‌شوند.' : 'چیزی پیدا نشد؛ همه‌چیز به تنظیمات وصل است.',
			add.length ? el( 'div.cks-found', {}, el( 'p', {}, 'این‌ها هنوز در تنظیمات نیستند:' ), add.map( ( v ) => el( 'button.cks-chip', { type: 'button', dir: 'ltr', onclick: () => put( v ) }, '+ ' + short( v ) ) ) ) : null,
			scan.map( ( p ) => el( 'div.cks-post', {}, el( 'a', { href: p.edit, target: '_blank', rel: 'noopener' }, p.title ), el( 'ul', {}, p.items.map( ( i ) => el( 'li', {}, el( 'span', {}, WIDGETS[ i.widget ] || i.widget || 'کانتینر' ), el( 'code', { dir: 'auto' }, short( i.value ) ), el( 'em' + ( i.match ? '.is-ok' : '' ), {}, i.match ? 'آمادهٔ اتصال' : 'در تنظیمات نیست' ) ) ) ) ) ),
			can ? el( 'div.cks-acts', {},
				el( 'button.cks-btn', { type: 'button', disabled: busy || asking || dirty(), onclick: () => ask( 'POST' ) }, `اتصال خودکار ${ fa( can ) } مورد` ),
				el( 'small', {}, dirty() ? 'اول تغییرها را ذخیره کنید.' : 'نسخهٔ قبلی هر صفحه در تاریخچهٔ المنتور می‌ماند.' ) ) : null ) ];
	}

	async function ask( method ) {
		if ( asking ) {
			return;
		}
		asking = true;
		try {
			const at = saved, got = await window.wp.apiFetch( { path: '/cnckaran/v1/site/scan', method } );
			scan = at === saved ? got : null; // وسط گشتن، تنظیمات عوض شد: دوباره
			if ( method === 'POST' ) {
				toast( 'وصل شد؛ از این به بعد خودکار به‌روز می‌شوند.' );
			}
		} catch ( e ) {
			scan = scan || [];
			toast( 'نشد: ' + ( e.message || 'خطای شبکه' ) );
		}
		asking = false;
		if ( section === 'links' ) {
			draw();
		}
	}

	/* ---------- پیش‌نمایش و سلامت ---------- */

	const side = el( 'aside.cks-side' );

	function fill( template, values ) {
		return template.split( '\n' ).filter( ( line ) => ! Object.keys( values ).some( ( t ) => ! values[ t ] && line.includes( t ) ) ).map( ( line ) => Object.keys( values ).reduce( ( s, t ) => s.split( t ).join( values[ t ] ), line ) ).join( '\n' );
	}

	function health() {
		const wa = whatsapp(), bad = [ ...data.chats, ...data.pages ].filter( ( r ) => r.on && ! valid( r ) ), out = [];
		const go = ( s ) => () => {
			section = s;
			draw();
		};
		if ( ! wa ) {
			out.push( [ 'واتساپ ثبت نشده؛ پیش‌فاکتور به تماس تلفنی می‌رود و پنجرهٔ استعلام خاموش می‌ماند.', go( data.phones.some( ( p ) => mobile( p.number ) ) ? 'contact' : 'social' ), true ] );
		}
		if ( ! data.phones.some( ( p ) => p.on && goodPhone( p.number ) ) ) {
			out.push( [ 'شمارهٔ تماس معتبری نیست.', go( 'contact' ), true ] );
		}
		if ( bad.length ) {
			out.push( [ `${ [ ...new Set( bad.map( ( r ) => NET[ r.network ].label ) ) ].join( '، ' ) } کامل نیست.`, go( 'social' ), true ] );
		}
		if ( ! data.address ) {
			out.push( [ 'نشانی خالی است.', go( 'place' ) ] );
		}
		if ( ! data.hours.some( ( d ) => d.on ) ) {
			out.push( [ 'ساعت کاری خالی است.', go( 'place' ) ] );
		}
		return out;
	}

	function drawSide() {
		const wa = whatsapp(), issues = health(), kids = [];
		if ( section === 'messages' ) {
			const s = boot.sample, letter = fill( data.proforma.message, { '[نام محصول]': s.name, '[کد محصول]': s.sku, '[متغیرهای انتخابی]': s.options, '[تعداد]': '۲', '[قیمت]': s.price, '[لینک محصول]': s.link } );
			const to = data.proforma.phone && goodPhone( data.proforma.phone ) ? data.proforma.phone : wa && wa.value;
			kids.push( el( 'div.cks-phone', {},
				el( 'header', {}, el( 'span', { html: NET.whatsapp.icon } ), el( 'div', {}, el( 'b', {}, data.name ), el( 'small', { dir: 'ltr' }, to ? fa( '+' + world( to ) ) : 'شماره ثبت نشده' ) ) ),
				el( 'div.cks-talk', {}, el( 'p', {}, letter, el( 'time', {}, '۱۰:۲۴ ✓✓' ) ) ) ),
				el( 'a.cks-btn.cks-btn--soft', { target: '_blank', rel: 'noopener', hidden: ! to, href: to ? 'https://wa.me/' + world( to ) + '?text=' + encodeURIComponent( letter ) : '#' }, 'ارسال آزمایشی' ) );
		} else if ( section === 'product' ) {
			kids.push( el( 'div.cks-buy', {}, data.live.on && el( 'p.cks-pulse', {}, el( 'i' ), el( 'b', {}, data.live.label ), el( 'span', {}, '۳ دقیقه پیش' ) ), el( 'p', {}, el( 'span', {}, 'قیمت هر عدد' ), el( 'strong', {}, boot.sample.price ) ), data.live.on && data.live.note && el( 'small', {}, data.live.note ) ) );
		} else {
			const chats = data.chats.filter( ( r ) => r.on && valid( r ) ), pages = data.pages.filter( ( r ) => r.on && valid( r ) ), phones = data.phones.filter( ( r ) => r.on && goodPhone( r.number ) );
			const name = ( r ) => r.label || NET[ r.network ].label;
			kids.push( el( 'div.cks-look', {}, el( 'small', {}, 'روی سایت این‌طور می‌آید' ),
				el( 'div.cks-tiles', {}, chats.map( ( r ) => el( 'span', {}, el( 'i', { html: NET[ r.network ].icon } ), name( r ) ) ) ),
				el( 'div.cks-tels', {}, phones.map( ( r ) => el( 'span', { dir: 'ltr' }, fa( pretty( r.number ) ) ) ) ),
				el( 'div.cks-pills', {}, pages.map( ( r ) => el( 'span', {}, el( 'i', { html: NET[ r.network ].icon } ), name( r ) ) ) ),
				! chats.length && ! phones.length && ! pages.length && el( 'p', {}, 'هنوز چیزی برای نمایش نیست.' ) ) );
		}
		kids.push( el( 'div.cks-health', {}, el( 'h3', {}, issues.length ? 'برای کامل شدن' : 'همه‌چیز کامل است' ), issues.length
			? el( 'ul', {}, issues.map( ( [ t, go, hot ] ) => el( 'li' + ( hot ? '.is-hot' : '' ), {}, el( 'button', { type: 'button', onclick: go }, el( 'i', { html: icon( hot ? 'warn' : 'spark' ) } ), el( 'span', {}, t ) ) ) ) )
			: el( 'p', {}, 'سایت همین اطلاعات را نشان می‌دهد.' ) ) );
		side.replaceChildren( ...kids );
	}

	/* ---------- ذخیره ---------- */

	const dirty = () => JSON.stringify( data ) !== saved;
	const state = el( 'span.cks-state', { role: 'status' } ), save = el( 'button.cks-btn', { type: 'button', onclick: push }, 'ذخیره' ), undo = el( 'button.cks-reset', { type: 'button', onclick: () => {
		data = JSON.parse( saved );
		draw();
	} }, 'برگرداندن' );

	function touch() {
		const d = dirty();
		save.disabled = busy || ( ! d && ready );
		save.classList.toggle( 'is-busy', busy );
		undo.hidden = ! d || busy;
		state.textContent = busy ? 'در حال ذخیره…' : d ? 'تغییر ذخیره‌نشده' : ready ? 'ذخیره شده' : 'هنوز ذخیره نشده؛ سایت فعلاً اطلاعات دستی را نشان می‌دهد';
		state.className = 'cks-state' + ( d || ! ready ? ' is-dirty' : '' );
		drawSide();
	}

	async function push() {
		if ( busy || ( ! dirty() && ready ) ) {
			return;
		}
		busy = true;
		const sent = JSON.stringify( data );
		touch();
		try {
			const got = await window.wp.apiFetch( { path: '/cnckaran/v1/site', method: 'POST', data } );
			const still = JSON.stringify( data ) === sent;
			saved = JSON.stringify( got );
			ready = true;
			scan = null;
			busy = false;
			if ( still ) {
				data = got; // وسط ذخیره چیزی ننوشته بودند
				draw();
			} else {
				touch();
			}
			toast( 'ذخیره شد؛ کل سایت به‌روز است.' );
		} catch ( e ) {
			busy = false;
			touch();
			toast( 'ذخیره نشد: ' + ( e.message || 'اتصال اینترنت را ببینید' ) );
		}
	}

	const tip = el( 'div.cks-toast', { role: 'status', hidden: true } );
	let timer;
	function toast( message, back ) {
		tip.replaceChildren( message, ...( back ? [ el( 'button', { type: 'button', onclick: () => {
			tip.hidden = true;
			back();
		} }, 'برگردان' ) ] : [] ) );
		tip.hidden = false;
		clearTimeout( timer );
		timer = setTimeout( () => {
			tip.hidden = true;
		}, back ? 7000 : 3500 );
	}

	/* ---------- قاب ---------- */

	const nav = el( 'nav.cks-nav', { 'aria-label': 'بخش‌ها' } ), main = el( 'div.cks-main-col' );
	const paste = el( 'input', { type: 'text', placeholder: 'هر شماره، لینک شبکه، ایمیل یا نقشه‌ای را اینجا بچسبانید…', 'aria-label': 'چسباندن هوشمند', onkeydown: ( e ) => {
		if ( e.key === 'Enter' ) {
			take();
		}
	}, onpaste: ( e ) => {
		const clip = ( e.clipboardData || window.clipboardData ).getData( 'text' );
		if ( ! paste.value && clip ) {
			e.preventDefault();
			paste.value = clip.replace( /\s*\n\s*/g, '، ' );
			take();
		}
	} } );

	function take() {
		if ( ! paste.value.trim() ) {
			return;
		}
		const { ok, lost } = put( paste.value );
		paste.value = lost.join( '، ' );
		toast( [ ok, lost.length && `نشناختم: ${ lost.join( '، ' ) }` ].filter( Boolean ).join( ' · ' ) );
	}

	function draw() {
		nav.replaceChildren( ...Object.entries( SECTIONS ).map( ( [ key, [ title, i ] ] ) => el( 'button', { type: 'button', 'aria-current': key === section ? 'page' : false, onclick: () => {
			section = key;
			draw();
		} }, el( 'i', { html: icon( i ) } ), title ) ) );
		main.replaceChildren( ...SECTIONS[ section ][ 2 ]() );
		touch();
	}

	root.replaceChildren(
		el( 'header.cks-top', {}, el( 'div', {}, el( 'h1', {}, 'تنظیمات سایت' ), el( 'p', {}, 'یک بار اینجا بنویسید؛ هدر، فوتر، پنجره‌ها و پیش‌فاکتور همه از همین‌جا می‌خوانند.' ) ), el( 'div.cks-save', {}, state, undo, save ) ),
		el( 'div.cks-paste', {}, el( 'i', { html: icon( 'spark' ) } ), paste, el( 'button.cks-btn.cks-btn--soft', { type: 'button', onclick: take }, 'بگذار سر جایش' ) ),
		el( 'div.cks-body', {}, nav, main, side ), tip
	);
	root.removeAttribute( 'aria-busy' );
	draw();
	if ( ! ready ) {
		// بار اول: شماره و لینک‌های واقعی را از خود سایت برمی‌دارد
		ask( 'GET' ).then( () => {
			const found = fresh();
			if ( found.length && ! dirty() ) {
				put( found.join( '\n' ) );
				toast( `${ fa( found.length ) } مورد از طراحی فعلی سایت خوانده شد؛ ببینید و ذخیره کنید.` );
			}
		} );
	}

	document.addEventListener( 'keydown', ( e ) => {
		if ( ( e.ctrlKey || e.metaKey ) && ( e.code === 'KeyS' ) ) {
			e.preventDefault();
			push();
		}
	} );
	window.addEventListener( 'beforeunload', ( e ) => {
		if ( dirty() ) {
			e.preventDefault();
		}
	} );
}() );
