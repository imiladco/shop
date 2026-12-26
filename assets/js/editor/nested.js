/**
 * ویرایشگر المنتور: ثبت هیرو، «سکشن دوتکه» و «سکشن برند» به‌عنوان عنصر
 * تودرتو، تا کانتینرهایشان ساخته شوند و هرکدام داخل اسلات هم‌شماره بنشینند.
 *
 * اسلایدهای هیرو کم و زیاد و جابه‌جا هم می‌شوند؛ آن کار را خود المنتور روی
 * کانتینرها انجام می‌دهد و settle() فقط جایشان را روی صفحه درست می‌کند.
 */
( function () {
	'use strict';

	/** نام ویجت => کلاس جای کانتینرها */
	var TYPES = { 'cnckaran-hero': '.ck-he__slide', 'cnckaran-joint': '.ck-jo__slot', 'cnckaran-identity': '.ck-id__slot' };

	var done = false;

	/** محتوای پیش‌فرض با شناسهٔ تازه؛ شیء پیکربندی بین همهٔ نمونه‌ها مشترک است و نباید دست بخورد */
	function fresh( element ) {
		return Object.assign( {}, element, {
			id: window.elementorCommon.helpers.getUniqueId(),
			settings: Object.assign( {}, element.settings ),
			elements: ( element.elements || [] ).map( fresh ),
		} );
	}

	function register() {
		var el = window.elementor;
		var Base = el && el.modules && el.modules.elements && el.modules.elements.types && el.modules.elements.types.NestedElementBase;
		// تا پیش از آماده شدن، NestedElementBase یک Promise است
		if ( done || typeof Base !== 'function' || ! el.elementsManager ) {
			return;
		}
		done = true;

		var nested = window.$e && window.$e.components.get( 'nested-elements' );
		var parts = ( nested && nested.exports ) || {};

		Object.keys( TYPES ).forEach( function ( type ) {
			var slot = TYPES[ type ];
			var View = parts.NestedView ? class extends parts.NestedView {
				attachBuffer( compositeView, buffer ) {
					var $body = this.getChildViewContainer( compositeView );
					$body.find( slot ).each( function () {
						if ( buffer.firstChild ) {
							this.appendChild( buffer.firstChild );
						}
					} );
					$body.append( buffer );
				}

				/** «افزودن اسلاید» کانتینر خالی می‌فرستد؛ با محتوای آماده شروع شود */
				addElement( data, options ) {
					var blank = this.model.config.defaults.ck_blank;
					if ( blank && data && ! ( data instanceof window.Backbone.Model ) && ! data.settings && ! data.elements ) {
						data = Object.assign( fresh( blank ), data );
						data.settings._title = data._title || data.settings._title;
					}
					return super.addElement( data, options );
				}

				onAddChild( ...args ) {
					if ( super.onAddChild ) {
						super.onAddChild( ...args );
					}
					this.settle();
				}

				onRemoveChild( ...args ) {
					if ( super.onRemoveChild ) {
						super.onRemoveChild( ...args );
					}
					this.settle();
				}

				/** هر کانتینر در اسلات هم‌شمارهٔ مدلش؛ ترتیب نماها هم همان، چون المنتور با شماره پیدایشان می‌کند */
				settle() {
					if ( this.isBuffering || ! this.collection || this.isDestroyed ) {
						return;
					}
					var slots = this.$el.find( slot ), views = {}, children = this.children;
					this.collection.each( function ( model, i ) {
						var view = children.findByModel( model );
						if ( ! view ) {
							return;
						}
						view._index = i;
						views[ view.cid ] = view;
						if ( slots[ i ] && view.el.parentNode !== slots[ i ] ) {
							slots[ i ].appendChild( view.el );
						}
					} );
					if ( Object.keys( views ).length === children.length ) {
						children._views = views;
					}
				}
			} : null;

			el.elementsManager.registerElementType( new ( class extends Base {
				getType() {
					return type;
				}

				getView() {
					return View || super.getView();
				}

				getModel() {
					var Model = super.getModel();
					return class extends Model {
						getDefaultChildren() {
							return this.config.defaults.elements.map( function ( element ) {
								return Object.assign( fresh( element ), { isLocked: true } );
							} );
						}
					};
				}
			} )() );
		} );
	}

	if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/nested-element-type-loaded', register );
	}
	register();
}() );
