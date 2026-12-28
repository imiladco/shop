/**
 * پرسش‌ها و بندها: فهرست گروه‌ها با خواندن جلو می‌رود، جستجوی «سربرگ با قطعه» پرسش‌ها را غربال
 * می‌کند، و در سند مرحله‌ها در هم قفل می‌شوند و جعبهٔ حافظه می‌شمارد و پاک می‌کند.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	const MARK = 'ck-find';

	/** هم‌طول با متن اصلی، تا جای واژه‌ها برای رنگ زدن عوض نشود */
	const fold = ( t ) => t.replace( /[۰-۹٠-٩]/g, ( d ) => String( d.charCodeAt( 0 ) & 15 ) ).replace( /ي/g, 'ی' ).replace( /ك/g, 'ک' ).replace( /[آأإ]/g, 'ا' ).replace( /\u200c/g, ' ' ).toLowerCase();
	const plain = ( t ) => fold( t ).replace( /[ًٌٍَُِّْٔ]/g, '' ).replace( /[؟?،.؛:«»()]/g, ' ' ).replace( /\s+/g, ' ' ).trim();

	/** واژه‌های پیداشده، بی‌آنکه متن دست بخورد */
	function paint( items, words ) {
		const { CSS, Highlight } = window;
		if ( ! CSS || ! CSS.highlights || ! Highlight ) {
			return;
		}
		const ranges = [];
		items.forEach( ( el ) => {
			const walk = document.createTreeWalker( el, 4 ); // متن‌ها
			for ( let node = walk.nextNode(); node; node = walk.nextNode() ) {
				const text = fold( node.data );
				words.forEach( ( word ) => {
					for ( let at = text.indexOf( word ); at >= 0; at = text.indexOf( word, at + word.length ) ) {
						const range = new Range();
						range.setStart( node, at );
						range.setEnd( node, at + word.length );
						ranges.push( range );
					}
				} );
			}
		} );
		CSS.highlights.set( MARK, new Highlight( ...ranges ) );
	}

	function questions( el ) {
		const items = [ ...el.querySelectorAll( '.ck-qa__item' ) ], groups = [ ...el.querySelectorAll( '.ck-qa__group' ) ];
		const words = new Map( items.map( ( item ) => {
			const heading = item.closest( '.ck-qa__group' ) && item.closest( '.ck-qa__group' ).querySelector( '.ck-qa__heading' );
			return [ item, plain( ( heading ? heading.textContent + ' ' : '' ) + item.textContent ) ];
		} ) );
		const reveal = () => { // لینکی که به یک پرسش می‌رسد همان را باز می‌کند
			const item = items.find( ( e ) => '#' + e.id === decodeURIComponent( location.hash ) );
			if ( item ) {
				item.open = true;
			}
		};
		reveal();
		window.addEventListener( 'hashchange', reveal );

		// همهٔ واژه‌ها باید در پرسش، پاسخ یا گروهش باشند؛ وقتی یکی دو تا ماند باز می‌شوند
		window.addEventListener( 'cnckaran:find', ( e ) => {
			const asked = plain( e.detail.text ).split( ' ' ).filter( ( w ) => w.length > 1 );
			const hits = items.filter( ( item ) => asked.every( ( w ) => words.get( item ).includes( w ) ) );
			items.forEach( ( item ) => {
				item.hidden = asked.length > 0 && ! hits.includes( item );
				item.open = asked.length > 0 && hits.length < 3 && hits.includes( item );
			} );
			groups.forEach( ( group ) => {
				group.hidden = ! group.querySelector( '.ck-qa__item:not([hidden])' );
			} );
			paint( asked.length ? hits : [], asked );
			e.detail.found = asked.length ? ( e.detail.found || 0 ) + hits.length : null;
			e.detail.at = e.detail.at || el;
		} );

		const topics = el.querySelector( '.ck-qa__topics' );
		if ( ! topics ) {
			return;
		}
		const links = [ ...topics.querySelectorAll( 'a' ) ], named = links.map( ( a ) => document.getElementById( a.hash.slice( 1 ) ) );
		const follow = () => {
			let n = 0;
			named.forEach( ( group, i ) => {
				if ( ! group.hidden && group.getBoundingClientRect().top < window.innerHeight * 0.4 ) {
					n = i;
				}
			} );
			links.forEach( ( a, i ) => ( i === n ? a.setAttribute( 'aria-current', 'true' ) : a.removeAttribute( 'aria-current' ) ) );
			topics.style.setProperty( '--n', n );
		};
		let due = 0;
		window.addEventListener( 'scroll', () => {
			due = due || requestAnimationFrame( () => {
				due = 0;
				follow();
			} );
		}, { passive: true } );
		follow();
	}

	/** هر مرحله زبانه‌ای دارد که در مرحلهٔ بعد می‌نشیند */
	function chain( el, list ) {
		const steps = [ ...list.children ], pad = 30;
		S.seat( list, () => {
			const wide = ! S.small( el ), gap = 8, R = 18;
			let seat = null;
			steps.forEach( ( e, i ) => {
				const l = e.offsetLeft, r = l + e.offsetWidth, t = e.offsetTop, b = t + e.offsetHeight, m = wide ? ( t + b ) / 2 : l + ( r - l ) * 0.78, last = i === steps.length - 1;
				const [ a, w, d ] = wide ? [ 13, 21, 16 ] : [ 16, 25, 14 ];
				const tongue = last ? [] : wide ? [ [ l, m + a, 4, 1 ], [ l - d, m + w, 5 ], [ l - d, m - w, 5 ], [ l, m - a, 4, 1 ] ] : [ [ m + a, b, 4, 1 ], [ m + w, b + d, 5 ], [ m - w, b + d, 5 ], [ m - a, b, 4, 1 ] ];
				const pts = wide ? [ [ l, t, R ], [ r, t, R ], ...( seat || [] ), [ r, b, R ], [ l, b, R ], ...tongue ] : [ [ l, t, R ], ...( seat || [] ), [ r, t, R ], [ r, b, R ], ...tongue, [ l, b, R ] ];
				e.style.setProperty( '--ck-qa-step', S.clip( pts.map( ( [ x, y, ...o ] ) => [ x - l + pad, y - t + pad, ...o ] ) ) );
				if ( ! last ) {
					const o = S.grow( pts, gap ), at = o.length - ( wide ? 4 : 5 );
					seat = o.slice( at, at + 4 ).reverse();
				}
			} );
		} );
	}

	function memory( box ) {
		const rows = [ ...box.querySelectorAll( '[data-key]' ) ], button = box.querySelector( 'button' ), said = button.querySelector( 'button > span:last-child' );
		const many = ( { store, key } ) => {
			try {
				return JSON.parse( window[ store ].getItem( key ) || '[]' ).length;
			} catch ( e ) {
				return 0;
			}
		};
		const count = () => {
			let all = 0;
			rows.forEach( ( e ) => {
				const n = many( e.dataset );
				all += n;
				e.textContent = n ? n.toLocaleString( 'fa-IR' ) : 'خالی';
			} );
			button.disabled = ! all;
			said.textContent = all ? 'پاک کردن این‌ها' : 'چیزی ذخیره نشده';
		};
		button.addEventListener( 'click', () => {
			rows.forEach( ( { dataset } ) => {
				try {
					window[ dataset.store ].removeItem( dataset.key );
				} catch ( e ) {}
			} );
			window.dispatchEvent( new CustomEvent( 'cnckaran:forget' ) );
			count();
			if ( window.cnckaranSay ) {
				window.cnckaranSay( 'حافظهٔ این مرورگر پاک شد' );
			}
		} );
		box.hidden = false;
		count();
		window.addEventListener( 'focus', count );
		if ( window.IntersectionObserver ) {
			new window.IntersectionObserver( count ).observe( box );
		}
	}

	function doc( el ) {
		el.querySelectorAll( '.ck-qa__text > ol' ).forEach( ( list ) => chain( el, list ) );
		el.querySelectorAll( '.ck-qa__memory' ).forEach( memory );
	}

	window.cnckaranSections = S.widget( 'sections', '[data-ck-qa]', ( el ) => ( el.classList.contains( 'is-doc' ) ? doc : questions )( el ) );
}() );
