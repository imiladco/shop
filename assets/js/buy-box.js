/**
 * جعبهٔ خرید محصول: قیمت تازه بی‌بارگذاری صفحه، زمانش، قیمت گزینهٔ انتخاب‌شده و
 * جمع تعداد. حالت در خود DOM است، پس نمایش سریع هم بدون راه‌اندازی کار می‌کند.
 */
( function () {
	'use strict';

	const EVERY = 60000, now = {}; // now[ id ] = آخرین پاسخ
	let skew = 0; // ساعت سرور منهای ساعت مرورگر

	const fa = ( n ) => n.toLocaleString( 'fa-IR' );
	const date = ( at, o ) => new Date( at * 1000 ).toLocaleString( 'fa-IR-u-ca-persian', { timeZone: 'Asia/Tehran', ...o } );
	const day = ( at ) => date( at, { month: 'long', day: 'numeric' } );
	const clock = ( at ) => date( at, { hour: '2-digit', minute: '2-digit', hourCycle: 'h23' } );

	function ago( at ) {
		const s = Math.max( 0, Date.now() / 1000 + skew - at ), hours = Math.floor( s / 3600 );
		if ( s < 90 ) {
			return 'همین حالا';
		}
		if ( s < 3600 ) {
			return `${ fa( Math.floor( s / 60 ) ) } دقیقه پیش`;
		}
		return hours < 24 ? `${ fa( hours ) } ساعت پیش` : 'در ' + day( at );
	}

	/** زمان و جمع، از روی data-at و data-amount و تعداد فرم */
	function paint( box ) {
		const at = +box.dataset.at, time = box.querySelector( 'time' ), sum = box.querySelector( '.ck-buy__sum' );
		if ( time && at ) {
			time.dateTime = new Date( at * 1000 ).toISOString();
			time.textContent = 'به‌روزرسانی ' + ago( at );
			time.title = `${ day( at ) } ساعت ${ clock( at ) }`; // زمان دقیق، برای پیام پیش‌فاکتور هم
		}
		const qty = box.parentNode.querySelector( 'input.qty' ), n = qty ? parseInt( qty.value, 10 ) || 1 : 1, unit = box.querySelector( '.woocommerce-Price-currencySymbol' );
		sum.hidden = n < 2 || ! +box.dataset.amount || !! box.querySelector( '.ck-from' );
		sum.textContent = sum.hidden ? '' : `جمع ${ fa( n ) } عدد: ${ fa( n * box.dataset.amount ) } ${ unit ? unit.textContent : '' }`;
	}

	/** قیمت از مقدار قبلی تا تازه می‌شمارد؛ خروجی سرور همان لحظه در جایش است و آخرش دست‌نخورده برمی‌گردد */
	function count( price, from, to ) {
		const amounts = price.querySelectorAll( '.amount' );
		if ( amounts.length !== 1 || ! from || ! to || from === to || ! window.matchMedia || window.matchMedia( '(prefers-reduced-motion: reduce)' ).matches ) {
			return;
		}
		const walk = document.createTreeWalker( amounts[ 0 ], 4 ), begin = performance.now(); // 4 = متن
		let node;
		while ( ( node = walk.nextNode() ) && ! /\d/.test( node.data ) );
		if ( ! node ) {
			return;
		}
		const final = node.data, number = final.match( /\d.*\d|\d/ )[ 0 ], sep = ( number.match( /\D/ ) || [ '' ] )[ 0 ];
		price.setAttribute( 'aria-busy', 'true' ); // صفحه‌خوان فقط عدد آخر را بخواند
		requestAnimationFrame( function step( t ) {
			const k = Math.min( 1, Math.max( 0, ( t - begin ) / 700 ) );
			if ( node.isConnected ) {
				node.data = k === 1 ? final : final.replace( number, String( Math.round( from + ( to - from ) * ( 1 - ( 1 - k ) ** 3 ) ) ).replace( /\B(?=(\d{3})+$)/g, sep ) );
			}
			if ( k < 1 && node.isConnected ) {
				requestAnimationFrame( step );
			} else {
				price.removeAttribute( 'aria-busy' );
			}
		} );
	}

	function show( box, data ) {
		const price = box.querySelector( '.ck-buy__now' ), from = +box.dataset.amount, changed = box.dataset.seen && from !== data.amount;
		if ( data.html && price.innerHTML !== data.html ) {
			price.innerHTML = data.html; // خروجی wc_price از سرور خودمان
			count( price, from, data.amount );
		}
		if ( data.state !== undefined ) {
			const badge = box.querySelector( '.ck-live' ), note = box.querySelector( '.ck-buy__note' );
			box.dataset.at = data.at;
			badge.dataset.state = data.state;
			badge.hidden = ! data.state;
			badge.dataset.beat = badge.dataset.beat === '0' ? '1' : '0';
			if ( note ) {
				note.hidden = data.state !== 'live';
			}
		}
		box.dataset.amount = data.amount;
		if ( changed ) {
			price.classList.remove( 'is-new' );
			void price.offsetWidth;
			price.classList.add( 'is-new' );
		}
		paint( box );
	}

	async function refresh( box ) {
		const id = box.dataset.ckPrice;
		try {
			const r = await fetch( `${ box.dataset.url }${ id }${ box.dataset.url.includes( '?' ) ? '&' : '?' }t=${ Math.floor( Date.now() / 30000 ) }`, { cache: 'no-store', credentials: 'omit' } );
			if ( ! r.ok ) {
				return;
			}
			const data = await r.json();
			skew = data.now - Date.now() / 1000;
			now[ id ] = data;
			if ( box.dataset.ckPrice === id ) { // تا جواب برسد گزینهٔ دیگری انتخاب نشده
				show( box, data );
				box.dataset.seen = '1';
			}
		} catch ( e ) {} // همان قیمت صفحه می‌ماند
	}

	const all = () => document.querySelectorAll( '[data-ck-price]' );
	const near = ( el ) => el.closest( '.ck-buy' ) && el.closest( '.ck-buy' ).querySelector( '[data-ck-price]' );

	function tick() {
		if ( ! document.hidden ) {
			all().forEach( refresh );
		}
	}

	/* ---------- گزینه‌ها و تعداد ---------- */

	function pick( form, id, data ) {
		const box = near( form );
		if ( ! box ) {
			return;
		}
		if ( ! box.base ) {
			box.base = { id: box.dataset.ckPrice, html: box.querySelector( '.ck-buy__now' ).innerHTML, amount: +box.dataset.amount };
		}
		delete box.dataset.seen;
		box.dataset.ckPrice = id || box.base.id;
		show( box, now[ box.dataset.ckPrice ] || data || box.base );
		if ( id ) {
			refresh( box );
		}
	}

	// ووکامرس این رویدادها را فقط با jQuery خبر می‌دهد
	if ( window.jQuery ) {
		window.jQuery( document )
			.on( 'found_variation', 'form.variations_form', ( e, v ) => pick( e.currentTarget, v.variation_id, { html: v.price_html, amount: v.display_price } ) )
			.on( 'reset_data', 'form.variations_form', ( e ) => pick( e.currentTarget ) );
	}
	[ 'input', 'change' ].forEach( ( type ) => document.addEventListener( type, ( e ) => {
		const box = e.target.matches && e.target.matches( 'input.qty' ) && near( e.target );
		if ( box ) {
			paint( box );
		}
	} ) );

	// نمایش سریع بعداً به صفحه اضافه می‌شود
	new MutationObserver( () => all().forEach( ( box ) => {
		if ( ! box.dataset.on ) {
			box.dataset.on = '1';
			paint( box );
			refresh( box );
		}
	} ) ).observe( document.body, { childList: true, subtree: true } );
	all().forEach( ( box ) => {
		box.dataset.on = '1';
		paint( box );
	} );
	tick();
	setInterval( tick, EVERY );
	document.addEventListener( 'visibilitychange', tick );
}() );
