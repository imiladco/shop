/**
 * تست رفتاری جعبهٔ خرید:  node tests/js/buy-box.mjs
 */
import { readFileSync } from 'node:fs';
import { createRequire } from 'node:module';
import assert from 'node:assert/strict';

const { JSDOM } = createRequire( import.meta.url )( 'jsdom' );
const source = readFileSync( new URL( '../../assets/js/buy-box.js', import.meta.url ), 'utf8' );
const tick = () => new Promise( ( ok ) => setTimeout( ok, 5 ) );
const secs = () => Math.floor( Date.now() / 1000 );
const amount = ( n ) => `<span class="amount">${ n } <span class="woocommerce-Price-currencySymbol">تومان</span></span>`;
const html = ( id = 7 ) => `<div class="ck-buy"><div data-ck-price="${ id }" data-url="/p/" data-at="0" data-amount="100"><p class="ck-live" data-state="" hidden><i></i><b>لحظه‌ای</b><time></time></p><strong class="ck-buy__now">${ amount( 100 ) }</strong><p class="ck-buy__sum" hidden></p><p class="ck-buy__note" hidden>نرخ</p></div><form class="variations_form"><input class="qty" value="1"></form></div>`;

async function page( reply, before = () => {} ) {
	const w = new JSDOM( html(), { runScripts: 'outside-only', url: 'https://shop.test/', pretendToBeVisual: true } ).window, asked = [], on = {};
	w.fetch = async ( url ) => {
		asked.push( url.match( /p\/(\d+)/ )[ 1 ] );
		return { ok: true, json: async () => ( { now: secs(), ...reply( asked.at( -1 ) ) } ) };
	};
	w.jQuery = () => ( { on( name, sel, fn ) {
		on[ name ] = fn;
		return this;
	} } );
	w.setInterval = () => 0;
	before( w );
	w.eval( source );
	await tick();
	const $ = ( q ) => w.document.querySelector( q );
	return { w, $, asked, fire: ( name, v ) => on[ name ]( { currentTarget: $( 'form' ) }, v ), qty: ( v ) => {
		$( '.qty' ).value = v;
		$( '.qty' ).dispatchEvent( new w.Event( 'change', { bubbles: true } ) );
	} };
}
const live = ( n, ago = 0 ) => ( { html: amount( n ), amount: n, at: secs() - ago, state: 'live' } );

const tests = {
	async 'a cached page gets the fresh price and its time'() {
		const { $ } = await page( () => live( 120, 600 ) );
		assert.match( $( '.ck-buy__now' ).textContent, /120/ );
		assert.ok( ! $( '.ck-live' ).hidden && ! $( '.ck-buy__note' ).hidden );
		assert.match( $( 'time' ).textContent, /^به‌روزرسانی ۱۰ دقیقه پیش$/ );
		assert.match( $( 'time' ).title, /^[۰-۹]+ \S+ ساعت [۰-۹]{1,2}:[۰-۹]{2}$/ );
	},
	async 'a changed price counts up and ends on exactly what the server sent'() {
		const reply = { ...live( 9 ), html: amount( '2٬750٬000' ), amount: 2750000 };
		const { $ } = await page( () => reply, ( w ) => {
			w.matchMedia = () => ( { matches: false } );
		} );
		await new Promise( ( ok ) => setTimeout( ok, 250 ) );
		const now = $( '.ck-buy__now' ), mid = +now.textContent.replace( /\D/g, '' );
		assert.ok( mid > 100 && mid < 2750000, `${ mid }` );
		assert.equal( now.getAttribute( 'aria-busy' ), 'true' );
		await new Promise( ( ok ) => setTimeout( ok, 700 ) );
		assert.equal( now.innerHTML, reply.html );
		assert.ok( ! now.hasAttribute( 'aria-busy' ) );
	},
	async 'a stale price is not called live'() {
		const { $ } = await page( () => ( { ...live( 100, 3 * 86400 ), state: 'old' } ) );
		assert.equal( $( '.ck-live' ).dataset.state, 'old' );
		assert.ok( $( '.ck-buy__note' ).hidden );
		assert.match( $( 'time' ).textContent, /^به‌روزرسانی در [۰-۹]+ \S+$/ );
		const today = await page( () => live( 100, 3.5 * 3600 ) );
		assert.equal( today.$( 'time' ).textContent, 'به‌روزرسانی ۳ ساعت پیش' );
	},
	async 'quantity adds up'() {
		const { $, qty } = await page( () => live( 1500 ) );
		assert.ok( $( '.ck-buy__sum' ).hidden );
		qty( 3 );
		assert.equal( $( '.ck-buy__sum' ).textContent, 'جمع ۳ عدد: ۴٬۵۰۰ تومان' );
	},
	async 'the chosen option sets the price, its own live price follows, clearing goes back'() {
		const { $, fire, asked } = await page( ( id ) => ( id === '9' ? live( 95 ) : live( 100 ) ) );
		fire( 'found_variation', { variation_id: 9, price_html: `<span class="price">${ amount( 90 ) }</span>`, display_price: 90 } );
		assert.match( $( '.ck-buy__now' ).textContent, /90/ );
		await tick();
		assert.match( $( '.ck-buy__now' ).textContent, /95/ );
		assert.equal( asked.join(), '7,9' );
		fire( 'reset_data' );
		assert.match( $( '.ck-buy__now' ).textContent, /100/ );
		assert.equal( $( '[data-ck-price]' ).dataset.ckPrice, '7' );
	},
	async 'quick view: a box added later wakes up by itself'() {
		const { w, asked } = await page( () => live( 1 ) );
		w.document.body.insertAdjacentHTML( 'beforeend', html( 8 ) );
		await tick();
		assert.equal( asked.join(), '7,8' );
	},
	async 'a failed request keeps the price of the page'() {
		const { $ } = await page( () => {
			throw new Error( 'x' );
		} );
		assert.match( $( '.ck-buy__now' ).textContent, /100/ );
	},
};

let failed = 0;
for ( const [ name, fn ] of Object.entries( tests ) ) {
	try {
		await fn();
	} catch ( e ) {
		failed++;
		console.error( 'FAIL', name, '\n', e.message );
	}
}
console.log( `${ Object.keys( tests ).length - failed } passed, ${ failed } failed` );
process.exit( failed ? 1 : 0 );
