/**
 * تست رفتاری هیرو، سکشن دوتکه، سکشن برند، فهرست لینک و برندها:  node tests/js/widgets.mjs
 */
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import assert from 'node:assert/strict';

const { JSDOM } = createRequire( import.meta.url )( 'jsdom' );
const root = new URL( '../../', import.meta.url ).pathname;
const source = ( name ) => readFileSync( root + 'assets/js/' + name + '.js', 'utf8' );
const widget = ( name, settings = {}, children = [] ) => execFileSync( 'php', [ root + 'tests/js/widget-fixture.php', name, JSON.stringify( settings ), JSON.stringify( children ) ], { encoding: 'utf8' } );
const tick = ( ms ) => new Promise( ( r ) => setTimeout( r, ms ) );

const demo = ( name, settings ) => { process.env.DEMO = '1'; try { return widget( name, settings ); } finally { delete process.env.DEMO; } };

/** سند jsdom هنوز «در حال بارگذاری» است؛ همان init عمومی را صدا بزن */
const start = ( w ) => [ 'Hero', 'Joint', 'Links', 'Brands', 'Identity', 'SiteHeader', 'Stock', 'Make', 'Posts', 'Trust', 'PageHead', 'Sections', 'Showcase', 'Assembly', 'Blueprint', 'Intro', 'Hours' ].forEach( ( name ) => w[ 'cnckaran' + name ]?.init() );

function page( html, scripts, { width = 1200, height = 560, reduced = false, small = false } = {} ) {
	const w = new JSDOM( `<html dir="rtl"><body>${ html }</body></html>`, { runScripts: 'outside-only', url: 'https://shop.test/' } ).window;
	const media = [];
	w.TextEncoder = TextEncoder; // jsdom ندارد
	w.matchMedia = ( query ) => {
		const m = { query, matches: /reduced-motion/.test( query ) ? reduced : /max-width/.test( query ) ? small : false, listeners: [], addEventListener( e, fn ) { this.listeners.push( fn ); } };
		media.push( m );
		return m;
	};
	Object.defineProperties( w.HTMLElement.prototype, {
		clientWidth: { get: () => width }, clientHeight: { get: () => height },
		offsetWidth: { get() { return this.classList.contains( 'ck-jo__slot--part' ) ? 400 : 200; } }, offsetHeight: { get: () => 60 },
	} );
	scripts.forEach( ( s ) => w.eval( source( s ) ) );
	start( w );
	const q = ( s ) => w.document.querySelector( s );
	return { w, q, all: ( s ) => [ ...w.document.querySelectorAll( s ) ], media };
}

const HERO = [ 'shape', 'widgets/hero' ];
const PHOTOS = { slides: [ { form: 'dovetail', image: { id: 1, url: 'x' } }, { form: 'plate' }, { form: 'flange', image: { id: 2, url: 'x' } } ] };
const TITLE = '<div class="e-con"><div class="e-con ck-he-part"><h2 class="ck-ht"><span class="ck-ht__line"><span>یک</span></span> <span class="ck-ht__line"><span>دو</span></span></h2></div><div class="e-con ck-he-foot">متن</div></div>';
const hero = ( settings, count = settings.slides.length ) => widget( 'Hero\\Hero', settings, Array( count ).fill( TITLE ) );

const tests = {
	'shape: a square with sharp corners, grown by 5'() {
		const { w } = page( '', [ 'shape' ] );
		const S = w.cnckaranShape;
		const grown = S.grow( [ [ 0, 0, 2 ], [ 10, 0, 0 ], [ 10, 10, 0 ], [ 0, 10, 4, 1 ] ], 5 ).map( ( p ) => [ ...p.slice( 0, 3 ) ] );
		assert.deepEqual( JSON.parse( JSON.stringify( grown ) ), [ [ -5, -5, 7 ], [ 15, -5, 5 ], [ 15, 15, 5 ], [ -5, 15, 0 ] ] );
		assert.ok( ! /NaN|Infinity/.test( S.path( [ [ 0, 0, 0 ], [ 10, 0, 0 ], [ 20, 0, 5 ], [ 20, 10, 50 ] ] ) ), 'straight joints and huge radii stay finite' );
	},

	'hero: cuts the part, the photo and every slide shape'() {
		const t = page( hero( PHOTOS ), HERO, { reduced: true } );
		assert.ok( t.q( '.ck-he' ).classList.contains( 'is-ready' ) );
		const it = t.q( '.ck-he' ).ckHero;
		const commands = new Set();
		for ( let i = 0; i < 3; i++ ) {
			it.show( i );
			const clip = t.q( '.ck-he__seat' ).style.clipPath || it.seat.getAttribute( 'style' ) || '';
			assert.ok( ! /NaN/.test( clip ) );
		}
		[ 'dovetail', 'flange', 'octagon' ].forEach( ( form ) => {
			let path = '';
			const clip = t.w.cnckaranShape.clip;
			t.w.cnckaranShape.clip = ( pts, holes ) => { path = clip( pts, holes ); return path; };
			it.form = form;
			t.q( '.ck-he__stage' ).dataset.form = form;
			const seen = [];
			t.w.cnckaranShape.clip = ( pts, holes ) => { seen.push( clip( pts, holes ).replace( /[^MLCZ]/g, '' ) ); return ''; };
			it.draw();
			t.w.cnckaranShape.clip = clip;
			commands.add( seen[ 1 ] );
		} );
		assert.equal( commands.size, 1, 'all forms share one command list, so the browser can morph between them' );
	},

	async 'hero: paging, photo kept by a slide without one, wrap around'() {
		const t = page( hero( PHOTOS ), HERO );
		const on = ( s ) => t.all( s ).findIndex( ( e ) => e.classList.contains( 'is-on' ) );
		assert.equal( t.q( '.ck-he' ).classList.contains( 'is-held' ), false );
		t.q( '[data-turn="1"]' ).click();
		assert.equal( on( '.ck-he__slide' ), 1 );
		assert.equal( on( '.ck-he__img' ), 0, 'the blue slide keeps the first photo behind it' );
		assert.ok( t.q( '.ck-he__stage' ).classList.contains( 'is-full' ) );
		assert.ok( ! t.q( '.ck-he' ).classList.contains( 'is-held' ), 'turning a page by hand keeps the autoplay' );
		assert.equal( t.q( '.ck-he__slides' ).getAttribute( 'aria-live' ), 'polite' );
		t.q( '[data-turn="1"]' ).click();
		assert.equal( on( '.ck-he__img' ), 1 );
		t.q( '[data-turn="1"]' ).click(); // فلنج → زبانه: از صفحهٔ کامل رد می‌شود
		assert.equal( t.q( '.ck-he__stage' ).dataset.form, 'plate' );
		await tick( 560 );
		assert.equal( on( '.ck-he__slide' ), 0 );
		assert.equal( t.q( '.ck-he__stage' ).dataset.form, 'dovetail' );
		assert.equal( t.q( '[aria-current]' ).dataset.to, '0' );
	},

	'hero: the clock turns the page, keyboard follows RTL, reduced motion waits'() {
		const t = page( hero( PHOTOS ), HERO );
		t.q( '.ck-he__clock' ).dispatchEvent( new t.w.Event( 'animationend' ) );
		assert.equal( t.q( '.ck-he' ).ckHero.at, 1 );
		assert.ok( ! t.q( '.ck-he' ).classList.contains( 'is-held' ) );
		t.q( '.ck-he__pager' ).dispatchEvent( new t.w.KeyboardEvent( 'keydown', { key: 'ArrowRight' } ) );
		assert.equal( t.q( '.ck-he' ).ckHero.at, 0 );
		t.q( '[data-play]' ).click();
		assert.ok( t.q( '.ck-he' ).classList.contains( 'is-held' ), 'only the pause button stops it' );
		t.q( '[data-play]' ).click();
		assert.ok( ! t.q( '.ck-he' ).classList.contains( 'is-held' ) );

		const calm = page( hero( PHOTOS ), HERO, { reduced: true } );
		assert.ok( calm.q( '.ck-he' ).classList.contains( 'is-held' ) );
		assert.equal( calm.q( '[data-play]' ).getAttribute( 'aria-label' ), 'پخش خودکار' );
	},

	'hero: one slide and no pager still draws'() {
		const t = page( hero( { slides: [ { form: 'octagon' } ] } ), HERO );
		assert.ok( t.q( '.ck-he' ).classList.contains( 'is-ready' ) );
	},

	'hero: titles inside the containers are fitted, empty slides are fine'() {
		const t = page( hero( PHOTOS, 2 ), HERO, { width: 1150 } );
		const wide = t.all( '.ck-ht' ).map( ( e ) => e.style.getPropertyValue( '--fit' ) );
		assert.deepEqual( wide, [ '1.000', '1.000' ] );
		const small = page( hero( PHOTOS ), HERO, { width: 300 } ); // متن ۲۰۰ پیکسلی در قطعهٔ کوچک
		assert.deepEqual( small.all( '.ck-ht' ).map( ( e ) => Number( e.style.getPropertyValue( '--fit' ) ) < 1 ), [ true, false, true ], 'the full blue slide has room to spare' );

		const deep = page( hero( PHOTOS, 2 ), HERO, { width: 1150 } ); // عنوانِ تو رفته جای کمتری دارد
		deep.q( '.ck-he-part' ).style.right = '400px';
		deep.q( '.ck-he' ).ckHero.redraw();
		assert.ok( Number( deep.q( '.ck-ht' ).style.getPropertyValue( '--fit' ) ) < 1 );
	},

	'joint: tool paths, spark and the wrapped widget'() {
		const box = ( inner ) => `<div class="elementor-element e-con" data-element_type="container">${ inner }</div>`;
		const el = ( id ) => `<div class="elementor-element" data-element_type="widget" id="${ id }">x</div>`;
		const t = page( widget( 'Joint\\Joint', {}, [ box( el( 'a' ) ), box( '<div class="elementor-element-overlay"></div>' + el( 'chats' ) + el( 'phones' ) ) ] ), [ 'shape', 'widgets/joint' ], { reduced: true } );
		assert.ok( t.q( '.ck-jo' ).classList.contains( 'is-ready' ) );
		assert.equal( t.q( '.ck-jo__key' ).id, 'chats', 'the editor overlay is not mistaken for content' );
		assert.equal( t.q( '.ck-jo__passes.is-lit' ).children.length, 18 );
		assert.equal( t.all( '.ck-jo__spark' ).length, 1 );
		assert.ok( ! /NaN/.test( t.q( '.ck-jo__passes' ).innerHTML ) );
		const empty = page( widget( 'Joint\\Joint' ), [ 'shape', 'widgets/joint' ] );
		assert.ok( empty.q( '.ck-jo' ).classList.contains( 'is-ready' ), 'empty containers do not break it' );
	},

	'identity: the strip runs on under the part only while the story is open'() {
		const t = page( widget( 'Identity\\Identity', {}, [ '<p>L</p>', '<p>A</p>', '<p>S</p>', '<p>X</p>' ] ), [ 'shape', 'widgets/identity' ], { reduced: true, height: 140 } );
		const id = t.q( '.ck-id' ).ckIdentity;
		assert.ok( t.q( '.ck-id' ).classList.contains( 'is-ready' ) );
		assert.equal( t.q( '.ck-id__passes.is-lit' ).children.length, 3 );
		assert.equal( t.all( '.ck-id__spark' ).length, 1 );
		const corners = () => {
			let n = 0;
			const clip = t.w.cnckaranShape.clip;
			t.w.cnckaranShape.clip = ( pts ) => { const d = clip( pts ); assert.ok( ! /NaN/.test( d ) ); n = n || pts.length; return d; };
			id.draw();
			t.w.cnckaranShape.clip = clip;
			return n;
		};
		assert.equal( corners(), 10, 'open: two extra corners below the part' );
		Object.defineProperty( id.fold, 'offsetHeight', { value: 0 } );
		assert.equal( corners(), 8 );
	},

	'identity: the button opens, closes and renames itself'() {
		const t = page( widget( 'Identity\\Identity' ), [ 'shape', 'widgets/identity' ] );
		const b = t.q( '.ck-id__more' );
		assert.equal( b.textContent, 'مشاهدهٔ بیشتر' );
		b.click();
		assert.ok( t.q( '.ck-id' ).classList.contains( 'is-open' ) );
		assert.equal( b.getAttribute( 'aria-expanded' ), 'true' );
		assert.equal( b.textContent, 'بستن' );
		t.w.HTMLElement.prototype.scrollIntoView = () => {};
		b.click();
		assert.equal( b.getAttribute( 'aria-expanded' ), 'false' );
		const none = page( widget( 'Identity\\Identity', { fold: 'none', show_passes: '', show_halo: '' } ), [ 'shape', 'widgets/identity' ] );
		assert.ok( none.q( '.ck-id' ).classList.contains( 'is-ready' ) );
	},

	'links: fold on small screens, open on the rest'() {
		const t = page( widget( 'Links\\Links' ), [ 'widgets/links' ], { small: true } );
		assert.equal( t.q( 'details' ).open, false );
		assert.ok( t.q( '.ck-ln' ).classList.contains( 'is-foldable' ) );
		t.media[ 0 ].matches = false;
		t.media[ 0 ].listeners.forEach( ( fn ) => fn() );
		assert.equal( t.q( 'details' ).open, true );
		assert.equal( t.q( 'summary' ).getAttribute( 'tabindex' ), '-1' );
	},

	'brands: a tile waits only for its own logo'() {
		const html = widget( 'Brands\\Brands', { brands: [ { brand_name: 'A', brand_image: { id: 1, url: 'x' } }, { brand_name: 'B' } ] } );
		const t = page( html, [ 'shape' ] );
		Object.defineProperty( t.w.HTMLImageElement.prototype, 'complete', { get: () => false } );
		t.w.eval( source( 'widgets/brands' ) );
		start( t.w );
		assert.deepEqual( t.all( '.ck-br__item' ).map( ( e ) => e.classList.contains( 'is-loading' ) ), [ true, false ] );
		t.q( 'img' ).dispatchEvent( new t.w.Event( 'error' ) );
		assert.equal( t.all( '.is-loading' ).length, 0, 'a broken logo does not shimmer forever' );
	},

	'brands: a tile opens its parts, again or Escape closes them'() {
		const html = demo( 'Brands\\Brands', { brands: [ { brand_name: 'Mazak', brand_link: { url: 'https://shop.test/mazak' } }, { brand_name: 'EMAG' } ], fits_max: 1 } );
		const { w, q, all } = page( html, [ 'shape', 'widgets/brands' ], { reduced: true } );
		const [ mazak, emag ] = all( '.ck-br__tile' ), click = ( e, o = {} ) => { const ev = new w.MouseEvent( 'click', { bubbles: true, cancelable: true, ...o } ); e.dispatchEvent( ev ); return ev.defaultPrevented; };
		const open = () => q( '.ck-br__fits' ).classList.contains( 'is-in' );
		assert.ok( click( mazak ) && open() );
		assert.equal( all( '.ck-br__parts li' ).length, 1 );
		assert.ok( ! q( '.ck-br__all' ).hidden, 'two parts, one shown' );
		assert.equal( q( '.ck-br__ask' ).dataset.want, 'قطعه برای Mazak' );
		assert.equal( mazak.getAttribute( 'aria-expanded' ), 'true' );
		click( emag );
		assert.ok( open() && ! all( '.ck-br__parts li' ).length && q( '.ck-br__all' ).hidden );
		assert.equal( mazak.getAttribute( 'aria-expanded' ), 'false' );
		click( emag );
		assert.ok( ! open() );
		click( mazak );
		mazak.dispatchEvent( new w.KeyboardEvent( 'keydown', { key: 'Escape', bubbles: true } ) );
		assert.ok( ! open() && w.document.activeElement === mazak );
	},

	async 'stock: a country is fetched once, empty cards hold its place'() {
		const { w, q, all } = page( demo( 'Stock\\Stock', { posts_per_page: 2 } ), [ 'shape', 'widgets/stock' ], { reduced: true } );
		const asked = [], names = () => all( '.ck-lt__list > *' ).map( ( li ) => ( li.classList.contains( 'is-wait' ) ? '…' : li.textContent.trim() ) );
		let answer = ( n ) => Promise.resolve( { ok: true, json: () => Promise.resolve( { count: 1, html: `<li class="ck-lt__item"><i></i><span class="ck-lt__get"></span>${ n }</li>` } ) } );
		w.HTMLElement.prototype.scrollTo = () => {};
		w.fetch = ( url ) => {
			const term = new URL( url ).searchParams.get( 'term' );
			asked.push( term );
			return answer( term );
		};
		q( '.ck-lt' ).ckReady || w.cnckaranStock.init();
		assert.ok( q( '.ck-lt' ).classList.contains( 'is-ready' ) );
		assert.ok( ! /NaN/.test( q( '.ck-lt__bed' ).getAttribute( 'style' ) ) );
		const [ , one, two ] = all( '.ck-lt__from button' ), before = names(), t = one.dataset.term;
		one.click();
		assert.deepEqual( names(), Array( Math.min( 2, +one.dataset.n ) ).fill( '…' ) );
		assert.equal( q( '.ck-lt' ).getAttribute( 'aria-busy' ), 'true' );
		await tick( 380 );
		assert.deepEqual( names(), [ t ] );
		assert.ok( ! q( '.ck-lt' ).hasAttribute( 'aria-busy' ) && q( '.ck-lt__say' ).textContent );
		all( '.ck-lt__from button' )[ 0 ].click();
		assert.deepEqual( names(), before, 'all comes back without asking' );
		one.click();
		assert.deepEqual( [ names(), asked ], [ [ t ], [ t ] ], 'kept, not asked twice' );
		answer = () => Promise.reject( new Error( 'offline' ) );
		two.click();
		await tick( 40 );
		assert.deepEqual( [ names(), one.getAttribute( 'aria-pressed' ) ], [ [ t ], 'true' ], 'no network: the last country stays' );
		assert.equal( all( '.ck-lt__from [aria-pressed=true]' ).length, 1 );
	},

	'sections: search leaves the questions that match'() {
		const items = [ [ 'قیمت قطعهٔ كولت؟', 'خرید', 'پیش‌فاکتور' ], [ 'کی می‌رسد؟', 'ارسال', 'تا ۲ روز' ], [ 'با چه؟', 'ارسال', 'پست' ] ].map( ( [ item_title, item_group, item_text ] ) => ( { item_title, item_group, item_text } ) );
		const { w, q, all } = page( widget( 'Intro\\Intro', { kind: 'search', object: 'question' } ) + widget( 'Sections\\Sections', { items } ), [ 'shape', 'cut', 'clock', 'widgets/intro', 'widgets/sections' ], { reduced: true } );
		const ask = ( text ) => {
			q( '.ck-in__find input' ).value = text;
			q( '.ck-in__find input' ).dispatchEvent( new w.Event( 'input' ) );
			return all( '.ck-qa__item' ).map( ( e ) => ( e.hidden ? 0 : e.open ? 2 : 1 ) ).join( '' );
		};
		assert.equal( ask( 'کولت' ), '200', 'arabic kaf' );
		assert.ok( all( '.ck-qa__group' )[ 1 ].hidden );
		assert.equal( ask( '2 روز' ).slice( 1 ), '20' );
		assert.equal( ask( 'ارسال' ), '022', 'the topic counts' );
		assert.equal( ask( 'هیچ' ), '000' );
		assert.match( q( '.ck-in__told' ).textContent, /اینجا نیست/ );
		assert.equal( ask( '' ), '111' );
		assert.equal( q( '.ck-in__told' ).textContent, '' );
	},

	'sections: steps lock together, browser memory counts and clears'() {
		const html = widget( 'Sections\\Sections', { look: 'doc', items: [ { item_title: 'الف', item_text: '<ol><li>یک</li><li>دو</li><li>سه</li></ol>', item_memory: 'yes' } ] } );
		const t = page( html, [ 'shape' ], { reduced: true } );
		t.w.sessionStorage.setItem( 'ck-quote', '[{"name":"x"},{"name":"y"}]' );
		let forgot = 0;
		t.w.addEventListener( 'cnckaran:forget', () => forgot++ );
		t.w.eval( source( 'widgets/sections' ) );
		start( t.w );
		t.all( '.ck-qa__text > ol > li' ).forEach( ( li ) => assert.match( li.getAttribute( 'style' ) || '', /ck-qa-step: ?path\((?!.*NaN)/ ) );
		const says = () => t.all( '[data-key]' ).map( ( e ) => e.textContent );
		assert.deepEqual( says(), [ 'خالی', '۲' ] );
		t.q( '.ck-qa__memory button' ).click();
		assert.deepEqual( [ says(), forgot, t.q( '.ck-qa__memory button' ).disabled, t.w.sessionStorage.length ], [ [ 'خالی', 'خالی' ], 1, true, 0 ] );
	},

	'clock: open, closed and the next working day, in Tehran'() {
		const { w } = page( '', [ 'clock' ] );
		const day = [ 540, 1050 ], hours = [ day, day, day, day, day, null, null ];
		const at = ( iso ) => w.cnckaranClock.state( hours, new Date( iso + '+03:30' ) );
		assert.deepEqual( [ at( '2026-12-28T10:00' ).day, at( '2026-12-28T10:00' ).text ], [ 2, 'دفتر باز است، تا ساعت ۱۷:۳۰' ] );
		assert.match( at( '2026-12-28T08:00' ).text, /امروز از ساعت ۹$/ );
		assert.match( at( '2026-12-28T18:00' ).text, /فردا از/ );
		assert.match( at( '2026-12-30T18:00' ).text, /؛ شنبه از/ );
		assert.match( at( '2027-01-01T10:00' ).text, /فردا از/ );
		assert.equal( w.cnckaranClock.state( Array( 7 ).fill( null ) ).text, '' );
	},

	async 'copy: the text, the link of a clause, a phone only by mouse'() {
		const { w, q } = page( '<button data-ck-copy="الف"></button><a id="l" href="#c2" data-ck-copy></a><a id="t" href="tel:+98" data-ck-copy="021"></a>', [ 'copy' ] );
		const got = [];
		Object.defineProperty( w.navigator, 'clipboard', { value: { writeText: async ( t ) => got.push( t ) } } );
		q( 'button' ).click();
		q( '#l' ).click();
		const tap = new w.MouseEvent( 'click', { bubbles: true, cancelable: true, detail: 1 } );
		let left;
		w.addEventListener( 'click', ( e ) => {
			left = ! e.defaultPrevented;
			e.preventDefault();
		} );
		q( '#t' ).dispatchEvent( tap );
		await tick( 5 );
		assert.deepEqual( got, [ 'الف', 'https://shop.test/#c2' ] );
		assert.ok( left, 'a tap without a mouse still calls' );
		assert.ok( q( '.ck-toast.is-on' ) );
	},

	'about: still without motion; the cut line turns the drawing to metal'() {
		for ( const [ name, script ] of [ [ 'Showcase\\Showcase', 'showcase' ], [ 'Assembly\\Assembly', 'assembly' ], [ 'Blueprint\\Blueprint', 'blueprint' ] ] ) {
			const t = page( widget( name, {} ), [ 'shape', 'cut', 'widgets/' + script ], { reduced: true } );
			assert.ok( ! /(--p|--grow|--d|stroke-dash)/.test( t.w.document.body.innerHTML ), name );
		}
		const t = page( widget( 'Blueprint\\Blueprint', {} ), [ 'shape', 'cut' ] );
		let see;
		const frames = [];
		t.w.IntersectionObserver = class { constructor( fn ) { see = fn; } observe() {} disconnect() {} };
		t.w.requestAnimationFrame = ( fn ) => frames.push( fn );
		t.w.eval( source( 'widgets/blueprint' ) );
		start( t.w );
		const metal = t.q( '.ck-bp-win-metal' );
		assert.equal( metal.getAttribute( 'width' ), '70' );
		see( [ { isIntersecting: true } ] );
		frames.shift()( 1 );
		frames.shift()( 5000 );
		assert.equal( metal.getAttribute( 'width' ), '400' );
		assert.equal( t.q( '.ck-bp-late' ).style.opacity, '' );
		assert.equal( frames.length, 0 );
	},

	'make and trust: cut to fit, no NaN'() {
		for ( const [ name, script ] of [ [ 'Make\\Make', 'make' ], [ 'Trust\\Trust', 'trust' ], [ 'Page_Head\\Page_Head', 'page-head' ] ] ) {
			const t = page( widget( name, {} ), [ 'shape', 'widgets/' + script ] );
			const cells = t.all( '.ck-ma__part, .ck-ma__plate, .ck-tr__cell, .ck-pg__part, .ck-pg__plate' );
			assert.ok( cells.length > 1 );
			assert.ok( t.q( '.ck-ma.is-ready, .ck-tr.is-cut, .ck-pg.is-ready' ) );
			cells.forEach( ( e ) => assert.ok( ! /NaN|Infinity/.test( e.getAttribute( 'style' ) || '' ) ) );
		}
	},

	async 'posts: focus opens a post, its category and time follow'() {
		const { w, q, all } = page( demo( 'Posts\\Posts', {} ), [ 'shape', 'widgets/posts' ], { reduced: true } );
		assert.equal( q( '.ck-po__float .is-min b' ).textContent, '۱' );
		assert.ok( q( '.ck-po__ink' ).inert && ! q( '.ck-po__ink a[href]' ), 'the white copy is only for the eye' );
		all( '.ck-po__list .ck-po__item' )[ 1 ].querySelector( 'a' ).dispatchEvent( new w.FocusEvent( 'focusin', { bubbles: true } ) );
		assert.deepEqual( all( '.ck-po__list .ck-po__item' ).map( ( e ) => e.classList.contains( 'is-at' ) ), [ false, true ] );
		assert.equal( q( '.ck-po__float .is-min b' ).textContent, '۵' );
		assert.ok( ! /NaN/.test( q( '.ck-po' ).getAttribute( 'style' ) ) );
	},

	async 'site header: the search grows over the row on phones'() {
		const { w, q } = page( widget( 'Site_Header\\Site_Header', {} ), [ 'shape', 'widgets/site-header' ], { reduced: true, small: true } );
		const row = q( '.ck-hd__row' ), on = () => row.classList.contains( 'is-find' );
		q( '.ck-hd__find' ).click();
		assert.ok( on() && w.document.activeElement === q( '.ck-hd__q' ) );
		q( '.ck-hd__back' ).click();
		assert.ok( ! on() && w.document.activeElement === q( '.ck-hd__find' ) );
		assert.equal( q( '.ck-hd__find' ).getAttribute( 'aria-expanded' ), 'false' );
		q( '.ck-hd__find' ).click();
		w.document.body.click();
		assert.ok( ! on(), 'outside closes it' );
		q( '.ck-hd__menu' ).click();
		assert.ok( q( '.ck-hd__depot' ).classList.contains( 'is-in' ) );
	},

	async 'site header: panel, search, dock and call form'() {
		const html = widget( 'Site_Header\\Site_Header', { whatsapp: '09121112233' } );
		const t = page( html, [ 'shape', 'widgets/site-header' ], { reduced: true } );
		t.w.requestAnimationFrame = ( fn ) => t.w.setTimeout( () => fn( t.w.performance.now() ), 0 );
		t.w.cancelAnimationFrame = t.w.clearTimeout;
		const { w, q, all } = t, click = ( s ) => q( s ).dispatchEvent( new w.MouseEvent( 'click', { bubbles: true, cancelable: true } ) );
		const key = ( el, k ) => el.dispatchEvent( new w.KeyboardEvent( 'keydown', { key: k, bubbles: true, cancelable: true } ) );
		assert.ok( q( '.ck-hd' ).classList.contains( 'is-live' ) );

		click( '[data-pod=stock]' );
		assert.ok( q( '.ck-hd__depot' ).classList.contains( 'is-in' ) );
		assert.equal( q( '[data-pod=stock]' ).getAttribute( 'aria-expanded' ), 'true' );
		assert.equal( q( '.ck-hd__bar' ).inert, true );
		click( '[data-pod=tel]' );
		assert.ok( ! q( '.ck-hd__depot' ).classList.contains( 'is-in' ) && q( '.ck-hd__pod' ).classList.contains( 'is-calling' ), 'one panel at a time' );

		const form = q( '.ck-hd__form' ), send = () => form.dispatchEvent( new w.Event( 'submit', { bubbles: true, cancelable: true } ) );
		let opened = '';
		w.open = ( url ) => { opened = url; };
		form.elements.phone.value = '۰۹۱۲';
		send();
		assert.ok( ! opened && q( '.ck-hd__fld.is-bad' ), 'a short number is refused' );
		form.elements.phone.value = '+۹۸ ۹۱۲ ۱۱۱ ۲۲۳۳';
		send();
		assert.ok( decodeURIComponent( opened ).includes( '۰۹۱۲۱۱۱۲۲۳۳' ) && ! q( '.ck-hd__fld.is-bad' ) );
		key( w.document, 'Escape' );
		assert.equal( q( '.ck-hd__bar' ).inert, false );

		let asked = [];
		w.fetch = ( url ) => {
			asked.push( url );
			const items = /zz/.test( url ) ? [] : [ { name: 'کولت ER۳۲ <b>', url: 'https://shop.test/p', image: '', note: 'x' } ];
			return Promise.resolve( { ok: true, json: () => Promise.resolve( { items } ) } );
		};
		const input = q( '.ck-hd__q' ), type = async ( v ) => { input.value = v; input.dispatchEvent( new w.Event( 'input', { bubbles: true } ) ); await tick( 260 ); };
		await type( 'er32' );
		assert.equal( q( '.ck-hd__sugg mark' ).textContent, 'ER۳۲', 'digits match across scripts' );
		assert.equal( q( '.ck-hd__sugg a b b' ), null, 'names are text, not html' );
		key( input, 'ArrowDown' );
		assert.equal( q( '.ck-hd__sugg [aria-selected=true]' ).id, input.getAttribute( 'aria-activedescendant' ) );
		await type( 'ER۳۲' );
		assert.equal( asked.length, 1, 'the same words are asked once' );
		await type( 'zz<i>' );
		assert.ok( q( '.ck-hd__none' ) && ! q( '.ck-hd__none i' ) );
		assert.ok( decodeURIComponent( q( '.ck-hd__none-ask' ).href ).includes( 'zz<i>' ) );

		const hd = q( '.ck-hd' ).ckHeader;
		q( '.ck-hd' ).remove();
		w.cnckaranSiteHeader.init();
		assert.equal( all( '.ck-hd' ).length, 0 );
		asked = [];
		key( w.document, 'Escape' );
		assert.ok( hd.off.length && ! asked.length );
	},

	async 'quote: reads words, keeps the list, writes the letter'() {
		const html = widget( 'Site_Header\\Site_Header', { whatsapp: '09121112233' } );
		const card = '<div class="ck-card"><h3 class="ck-card__title"><a href="https://shop.test/p1">بیس تارت VDI30</a></h3><a class="ck-card__ask" href="https://wa.me/1">استعلام</a></div>';
		const t = page( html + card, [ 'shape', 'widgets/pair', 'widgets/quote' ], { reduced: true } );
		const { w, q } = t, dlg = q( '.ck-q' );
		w.requestAnimationFrame = ( fn ) => w.setTimeout( () => fn( w.performance.now() ), 0 );
		w.cancelAnimationFrame = w.clearTimeout;
		// jsdom پنجره را نشان نمی‌دهد
		Object.assign( w.HTMLDialogElement.prototype, {
			show() { this.open = true; }, showModal() { this.open = true; this.wasModal = true; },
			close() { this.open = false; this.dispatchEvent( new w.Event( 'close' ) ); },
		} );
		w.eval( source( 'widgets/site-header' ) );
		w.cnckaranSiteHeader.init();
		const hd = q( '.ck-hd' ).ckHeader, it = hd.quote, click = ( e ) => e.dispatchEvent( new w.MouseEvent( 'click', { bubbles: true, cancelable: true } ) );
		const read = ( text ) => { const { marks, brand, ...rest } = it.read( text ); return JSON.parse( JSON.stringify( rest ) ); };

		assert.deepEqual( read( '۴ عدد کولت استوک برای هاس' ), { n: 4, kind: 'استوک', make: 'HAAS', name: 'کولت' } );
		assert.deepEqual( read( 'بوش x3 برای مازاک qt-15' ), { n: 3, make: 'MAZAK QT-15', name: 'بوش' } );
		assert.deepEqual( read( 'هولدر ۴ تا ۶' ), { n: 1, name: 'هولدر ۴ تا ۶' }, 'a range is not a count' );
		assert.deepEqual( read( 'نوار دی‌ام‌جی' ), { n: 1, make: 'DMG MORI', name: 'نوار' }, 'whole words only' );
		assert.deepEqual( read( '۲ عدد' ), { n: 1, name: '۲ عدد' }, 'nothing left for a name' );

		click( q( '[data-pod=quote]' ) );
		assert.ok( dlg.open && ! dlg.wasModal && hd.dock.at === 'quote' );
		click( q( '[data-pod=tel]' ) );
		assert.ok( ! dlg.open && hd.dock.at === 'tel', 'one panel at a time' );
		click( q( '[data-pod=quote]' ) );

		const word = q( '.ck-q__word' );
		word.value = 'بوش ۱،۵، ';
		const paste = new w.Event( 'paste', { bubbles: true, cancelable: true } );
		paste.clipboardData = { getData: () => '۲ عدد بوش ۱،۵\r\n<b>x</b>\n', files: [] };
		word.dispatchEvent( paste );
		assert.deepEqual( [ ...it.items ].map( ( e ) => [ e.name, e.n ] ), [ [ 'بوش ۱،۵', 3 ], [ '<b>x</b>', 1 ] ], 'twins add up' );
		assert.equal( q( '.ck-q__list b' ), null, 'names are text, not html' );
		assert.equal( q( '.ck-hd__badge' ).textContent, '۲' );
		click( q( '.ck-card__ask' ) );
		click( q( '.ck-card__ask' ) );
		assert.equal( it.items.length, 3, 'a product is listed once' );
		assert.ok( q( '.ck-card__ask' ).classList.contains( 'is-in' ) );
		click( q( '.ck-q__list [data-id]:last-child [data-by="-1"]' ) );
		assert.equal( JSON.parse( w.sessionStorage.getItem( 'ck-quote' ) ).length, 2 );

		let opened = '';
		w.open = ( url ) => { opened = decodeURIComponent( url ); };
		const form = q( '.ck-q__form' ), send = async () => { form.dispatchEvent( new w.Event( 'submit', { bubbles: true, cancelable: true } ) ); await tick( 5 ); };
		form.elements.phone.value = '۰۹۱۲';
		await send();
		assert.ok( ! opened && form.querySelector( '.is-bad' ) );
		form.elements.phone.value = '+۹۸۹۱۲۱۱۱۲۲۳۳';
		await send();
		assert.ok( opened.startsWith( 'https://wa.me/989121112233?text=' ) && opened.includes( '۱. بیس تارت VDI30، ۱ عدد' ) && opened.includes( 'تماس: ۰۹۱۲۱۱۱۲۲۳۳' ) );
		assert.ok( form.hidden && ! q( '.ck-q__done' ).hidden );
		click( q( '.ck-q__done button' ) );
		assert.ok( ! it.items.length && ! form.hidden && q( '.ck-hd__badge' ).hidden );

		q( '.ck-hd' ).remove();
		w.cnckaranSiteHeader.init();
		const ask = new w.MouseEvent( 'click', { bubbles: true, cancelable: true } );
		q( '.ck-card__ask' ).dispatchEvent( ask );
		assert.ok( ! ask.defaultPrevented, 'without the dialog the link works again' );
	},

	'sketch: reads the part, its metal, sizes and count'() {
		const { w } = page( '', [ 'shape', 'widgets/pair', 'widgets/sketch', 'widgets/qr' ] );
		const read = ( text ) => { const p = w.cnckaranSketch.measure( text, w.cnckaranPair.count ); return JSON.parse( JSON.stringify( { kind: p.kind, metal: p.metal && p.metal[ 0 ], n: p.n, z: p.z, pieces: p.pieces, know: p.know } ) ); };
		assert.deepEqual( read( '2 عدد بوش برنجی، قطر 60، طول 140' ), { kind: 'bush', metal: 'برنج', n: 0, z: 0, pieces: 2, know: { D: 60, L: 140, h: 0, n: 0, z: 0 } } );
		assert.deepEqual( read( 'فلنج آلومینیومی، قطر 160، 6 سوراخ' ).know, { D: 160, L: 0, h: 0, n: 6, z: 0 } );
		assert.deepEqual( read( 'قطر 60 سوراخ 20' ), { kind: 'bush', n: 0, z: 0, pieces: 1, know: { D: 60, L: 0, h: 20, n: 0, z: 0 } }, 'a hole size is not a count' );
		assert.deepEqual( read( 'ورق 90 در 60 در 12' ).know, { L: 90, W: 60, T: 12 } );
		assert.equal( read( 'سلام، قیمت می‌خواهم' ).kind, undefined );
		[ 'پیچ M12 طول 80', 'مهره', 'چرخ دنده 24 دندانه', 'شفت طول 0', 'ورق 1000 در 1 در 1', 'واشر قطر 5 سوراخ 90', 'صفحه 9 سوراخ' ].forEach( ( t ) => {
			const p = w.cnckaranSketch.measure( t, w.cnckaranPair.count );
			assert.ok( ! /NaN|Infinity|undefined/.test( w.cnckaranSketch.plot( p, p.to, -70 ) ), t );
		} );
		assert.ok( w.cnckaranQr( 'https://wa.me/989121112233' ).startsWith( 'M2 2h' ) );
		assert.equal( w.cnckaranQr( 'x'.repeat( 107 ) ), '', 'too long for the code' );
	},

	async 'dock: back closes, a pull closes, a short screen is not a keyboard'() {
		const { w, q } = page( widget( 'Site_Header\\Site_Header', { whatsapp: '09121112233' } ), [ 'shape', 'widgets/pair', 'widgets/quote' ], { reduced: true } );
		w.requestAnimationFrame = ( fn ) => w.setTimeout( () => fn( w.performance.now() ), 0 );
		w.cancelAnimationFrame = w.clearTimeout;
		Object.assign( w.HTMLDialogElement.prototype, {
			show() { this.open = true; }, showModal() { this.open = true; },
			close() { this.open = false; this.dispatchEvent( new w.Event( 'close' ) ); },
		} );
		const guards = new Set();
		w.CloseWatcher = class { constructor() { guards.add( this ); } destroy() { guards.delete( this ); } back() { guards.delete( this ); this.onclose(); } };
		const view = w.visualViewport = Object.assign( new w.EventTarget(), { height: 300, scale: 1, offsetTop: 0 } );
		w.innerHeight = 340;
		w.eval( source( 'widgets/site-header' ) );
		w.cnckaranSiteHeader.init();
		const { dock, quote } = q( '.ck-hd' ).ckHeader, back = () => [ ...guards ][ 0 ].back();

		assert.equal( guards.size, 0, 'nothing open: back leaves the page' );
		for ( const name of [ 'stock', 'tel', 'quote' ] ) {
			dock.pick( name );
			assert.ok( dock.at === name && guards.size === 1, name );
			back();
			assert.ok( dock.at === '' && guards.size === 0 && ! quote.dlg.open, name + ' is closed by back' );
		}
		w.innerHeight = 560;
		dock.pick( 'stock' );
		assert.ok( q( '.ck-hd__pod.is-slim' ), 'a short screen: icons only while a panel is open' );
		dock.open( '' );
		assert.ok( ! q( '.ck-hd__pod.is-slim' ), 'and whole again after it' );
		w.innerHeight = 340;
		dock.pick( 'stock' );
		dock.pick( 'tel' );
		assert.equal( guards.size, 1, 'one guard, however many panels were swapped' );
		view.dispatchEvent( new w.Event( 'resize' ) );
		assert.ok( ! q( '.is-writing' ), 'a phone on its side is short without a keyboard' );
		q( '.ck-hd__form input' ).focus();
		view.dispatchEvent( new w.Event( 'resize' ) );
		assert.ok( q( '.is-writing' ), 'writing: only the form stays' );
		dock.open( '' );
		assert.equal( guards.size, 0 );

		const touch = ( el, type, y, x = 0 ) => {
			const e = Object.assign( new w.Event( type, { bubbles: true, cancelable: true } ), { touches: type === 'touchend' ? [] : [ { clientX: x, clientY: y } ] } );
			el.dispatchEvent( e );
			return e.defaultPrevented;
		};
		const depot = q( '.ck-hd__depot' );
		dock.pick( 'stock' );
		touch( depot, 'touchstart', 0 );
		assert.ok( ! touch( depot, 'touchmove', 3 ), 'a tap may tremble' );
		assert.ok( touch( depot, 'touchmove', 200 ) );
		assert.equal( depot.style.translate, '0 200px' );
		touch( depot, 'touchend' );
		assert.ok( dock.at === '' && ! depot.style.translate, 'pulled down: closed' );
		dock.pick( 'stock' );
		depot.scrollTop = 50;
		touch( depot, 'touchstart', 0 );
		assert.ok( ! touch( depot, 'touchmove', 200 ), 'scrolled: the finger scrolls' );
		depot.scrollTop = 0;
		touch( depot, 'touchstart', 0 );
		assert.ok( ! touch( depot, 'touchmove', -80 ) && ! touch( depot, 'touchmove', 200 ), 'up first: a scroll to the end' );
		assert.equal( dock.at, 'stock' );
	},

	async 'craft: one dialog at a time, words and files, writes the letter'() {
		const html = widget( 'Site_Header\\Site_Header', { whatsapp: '09121112233', make_link: { url: 'https://shop.test/#make' } } );
		const links = '<a class="ck-bt__box" href="#make">ساخت</a><a id="plain" href="#make">بخش ساخت</a>';
		const { w, q } = page( html + links, [ 'shape', 'widgets/pair', 'widgets/quote', 'widgets/sketch', 'widgets/qr', 'widgets/craft' ], { reduced: true } );
		w.requestAnimationFrame = ( fn ) => w.setTimeout( () => fn( w.performance.now() ), 0 );
		w.cancelAnimationFrame = w.clearTimeout;
		Object.assign( w.HTMLDialogElement.prototype, {
			show() { this.open = true; }, showModal() { this.open = true; },
			close() { this.open = false; this.dispatchEvent( new w.Event( 'close' ) ); },
		} );
		w.URL.revokeObjectURL = () => {};
		w.eval( source( 'widgets/site-header' ) );
		w.cnckaranSiteHeader.init();
		const hd = q( '.ck-hd' ).ckHeader, dlg = q( '.ck-q--make' ), it = hd.craft;
		const click = ( e ) => { const ev = new w.MouseEvent( 'click', { bubbles: true, cancelable: true } ); e.dispatchEvent( ev ); return ev.defaultPrevented; };

		assert.ok( click( q( '.ck-hd__amber' ) ) && dlg.open && hd.dock.at === 'make' );
		assert.ok( q( '.ck-hd__amber' ).classList.contains( 'is-open' ) && dlg.classList.contains( 'is-demo' ) );
		assert.ok( q( '.ck-mk__draw path' ), 'the sample is drawn' );
		assert.ok( q( '.ck-mk__more .ck-icon svg' ), 'the label keeps its icon' );
		click( q( '[data-pod=quote]' ) );
		assert.ok( ! dlg.open && hd.quote.dlg.open && hd.dock.at === 'quote' );
		click( q( '.ck-hd__amber' ) );
		assert.ok( dlg.open && ! hd.quote.dlg.open );
		click( q( '.ck-hd__amber' ) );
		assert.ok( ! dlg.open && hd.dock.at === '', 'the same stop closes it' );
		assert.ok( ! click( q( '#plain' ) ) && ! dlg.open, 'a plain link still goes to the section' );
		let scrolled = 0;
		w.document.addEventListener( 'click', () => scrolled++ ); // جای اسکرول نرم المنتور
		assert.ok( click( q( '.ck-bt__box' ) ) && dlg.open );
		assert.equal( scrolled, 0, 'the page behind stays where it is' );

		it.text.value = '۲ عدد بوش <b>برنجی</b> قطر ۶۰';
		it.text.dispatchEvent( new w.Event( 'input', { bubbles: true } ) );
		assert.ok( dlg.classList.contains( 'is-sized' ) && ! dlg.classList.contains( 'is-demo' ) );
		assert.equal( q( '.ck-mk__ink b' ), null, 'text, not html' );
		assert.equal( q( '.ck-mk__ink' ).textContent, it.text.value );
		it.take( [ new w.File( [ 'x' ], '<i>a.dwg' ), new w.File( [ 'x' ], 'b.pdf' ) ] );
		assert.equal( w.document.querySelectorAll( '.ck-mk__files li' ).length, 2 );
		assert.equal( q( '.ck-mk__files i i, .ck-mk__files span i' ), null );
		click( q( '[data-drop="0"]' ) );
		assert.deepEqual( [ ...it.files ].map( ( e ) => e.name ), [ 'b.pdf' ] );

		let opened = '';
		w.open = ( url ) => { opened = decodeURIComponent( url ); };
		const send = async () => { it.form.dispatchEvent( new w.Event( 'submit', { bubbles: true, cancelable: true } ) ); await tick( 5 ); };
		await send();
		assert.ok( ! opened && it.form.querySelector( '.is-bad' ), 'a number is needed' );
		it.form.elements.phone.value = '09121112233';
		await send();
		assert.equal( opened, 'https://wa.me/989121112233?text=سلام، سفارش ساخت قطعه دارم.\n۲ عدد بوش <b>برنجی</b> قطر ۶۰\nنقشه یا عکس را هم می‌فرستم.\nتماس: ۰۹۱۲۱۱۱۲۲۳۳' );
		assert.ok( it.form.hidden && it.done.textContent.includes( 'فایل را هم' ) );
		click( dlg.querySelector( '.ck-q__done button' ) );
		assert.ok( ! it.form.hidden && ! it.files.length && ! it.text.value );
	},
};

let failed = 0;
for ( const [ name, fn ] of Object.entries( tests ) ) {
	try {
		await fn();
		console.log( 'ok   ' + name );
	} catch ( e ) {
		failed++;
		console.error( 'FAIL ' + name + '\n' + e.stack );
	}
}
console.log( `${ Object.keys( tests ).length - failed } passed, ${ failed } failed` );
process.exit( failed ? 1 : 0 );
