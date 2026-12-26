/**
 * ویرایشگر المنتور: ثبت «سکشن دوتکه» و «سکشن برند» به‌عنوان عنصر تودرتو،
 * تا کانتینرهایشان ساخته شوند و هرکدام داخل اسلات هم‌شماره بنشینند.
 */
( function () {
	'use strict';

	/** نام ویجت => کلاس جای کانتینرها */
	var TYPES = { 'cnckaran-joint': '.ck-jo__slot', 'cnckaran-identity': '.ck-id__slot' };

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
