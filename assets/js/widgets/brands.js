/**
 * برندها: اسکلتون هر کاشی تا رسیدن لوگویش، رسیدن صفحه‌کلید به ردیف کشیدنی
 * (فقط وقتی واقعاً چیزی برای کشیدن هست)، و باز شدن قطعه‌های برندِ زده‌شده.
 */
( function () {
	'use strict';

	const S = window.cnckaranShape;
	let count = 0;

	function skeleton( el ) {
		el.querySelectorAll( '.has-logo' ).forEach( ( item ) => {
			const img = item.querySelector( 'img' );
			if ( ! img || img.complete ) {
				return;
			}
			const done = () => item.classList.remove( 'is-loading' );
			item.classList.add( 'is-loading' );
			img.addEventListener( 'load', done, { once: true } );
			img.addEventListener( 'error', done, { once: true } );
		} );
	}

	function reach( list ) {
		const check = () => {
			if ( list.scrollWidth > list.clientWidth + 1 && getComputedStyle( list ).overflowX === 'auto' ) {
				list.setAttribute( 'tabindex', '0' );
			} else {
				list.removeAttribute( 'tabindex' );
			}
		};
		if ( window.ResizeObserver ) {
			new window.ResizeObserver( check ).observe( list );
		} else {
			check();
		}
	}

	class Fits {
		constructor( el, panel ) {
			const q = ( s ) => panel.querySelector( s );
			this.panel = panel;
			this.tiles = [ ...el.querySelectorAll( '.ck-br__tile' ) ];
			this.section = q( 'section' );
			this.title = q( '.ck-br__title' );
			this.ask = q( '.ck-br__ask' );
			this.all = q( '.ck-br__all' );
			this.list = q( '.ck-br__parts' );
			this.store = {};
			el.querySelectorAll( 'template' ).forEach( ( t ) => [ ...t.content.children ].forEach( ( li ) => {
				this.store[ li.dataset.id ] = li;
			} ) );
			panel.id = panel.id || 'ck-br-fits-' + ( ++count );
			this.calm = S.media( '(prefers-reduced-motion: reduce)' );

			this.tiles.forEach( ( tile ) => {
				tile.setAttribute( 'aria-expanded', 'false' );
				tile.setAttribute( 'aria-controls', panel.id );
				tile.addEventListener( 'click', ( e ) => {
					if ( ! ( e.ctrlKey || e.metaKey || e.shiftKey ) ) { // تب تازه همان صفحهٔ برند است
						e.preventDefault();
						this.pick( tile );
					}
				} );
				if ( tile.tagName === 'A' ) {
					tile.setAttribute( 'role', 'button' );
					tile.addEventListener( 'keydown', ( e ) => {
						if ( e.key === ' ' ) {
							e.preventDefault();
							tile.click();
						}
					} );
				}
			} );
			q( '.ck-br__close' ).addEventListener( 'click', () => this.close() );
			el.addEventListener( 'keydown', ( e ) => {
				if ( e.key === 'Escape' && this.on ) {
					this.close();
				}
			} );
		}

		/** همان برند دوباره = بستن */
		pick( tile ) {
			this.on = tile && tile !== this.on ? tile : null;
			this.tiles.forEach( ( t ) => t.setAttribute( 'aria-expanded', String( t === this.on ) ) );
			this.panel.classList.toggle( 'is-in', !! this.on );
			if ( this.on ) {
				this.fill( tile.dataset );
				if ( tile.scrollIntoView && S.small( tile ) ) {
					tile.scrollIntoView( { block: 'nearest', inline: 'nearest', behavior: this.calm ? 'auto' : 'smooth' } );
				}
			}
		}

		fill( { name, fits, n } ) {
			const { title, ask, all, list, store, on } = this, ids = fits ? fits.split( ',' ).filter( ( id ) => store[ id ] ) : [];
			title.firstElementChild.textContent = title.firstElementChild.dataset[ ids.length ? 'has' : 'none' ];
			title.lastElementChild.textContent = name;
			this.section.setAttribute( 'aria-label', title.textContent );
			if ( ask ) {
				ask.dataset.want = ask.dataset.text.replace( '{brand}', name );
			}
			if ( all ) {
				all.hidden = ! ( on.href && +n > ids.length );
				all.href = on.href || '#';
			}
			list.replaceChildren( ...ids.map( ( id ) => document.importNode( store[ id ], true ) ) );
			if ( ! this.calm && list.animate ) {
				[ ...list.children ].forEach( ( li, i ) => li.animate( { opacity: [ 0, 1 ], translate: [ '0 12px', '0 0' ] }, { duration: 320, delay: 80 + i * 40, easing: 'cubic-bezier(.2,.8,.2,1)', fill: 'backwards' } ) );
			}
		}

		close() {
			const was = this.on;
			this.pick( null );
			if ( was ) {
				was.focus( { preventScroll: true } );
			}
		}
	}

	window.cnckaranBrands = S.widget( 'brands', '[data-ck-br]', ( el ) => {
		const panel = el.querySelector( '.ck-br__fits' );
		skeleton( el );
		reach( el.querySelector( '.ck-br__list' ) );
		if ( panel ) {
			new Fits( el, panel );
		}
	} );
}() );
