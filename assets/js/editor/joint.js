/**
 * ویرایشگر المنتور: ثبت «سکشن دوتکه» به‌عنوان عنصر تودرتو، تا دو کانتینرش
 * ساخته شوند و هرکدام داخل .ck-jo__slot هم‌شماره بنشینند.
 */
( function () {
	'use strict';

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

		var View = parts.NestedView ? class extends parts.NestedView {
			attachBuffer( compositeView, buffer ) {
				var $body = this.getChildViewContainer( compositeView );
				$body.children( '.ck-jo__slot' ).each( function () {
					if ( buffer.firstChild ) {
						this.appendChild( buffer.firstChild );
					}
				} );
				$body.append( buffer );
			}
		} : null;

		el.elementsManager.registerElementType( new ( class extends Base {
			getType() {
				return 'cnckaran-joint';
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
	}

	if ( window.jQuery ) {
		window.jQuery( window ).on( 'elementor/nested-element-type-loaded', register );
	}
	register();
}() );
