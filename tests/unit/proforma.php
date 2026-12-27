<?php
use Cnckaran_Core\Products\Proforma;
use Cnckaran_Core\Site\Store;

function pf_product( array $props = [] ): WC_Product {
	return new WC_Product( 70, $props + [ 'name' => 'هولدر "VDI30"', 'sku' => 'CK-1', 'price' => '100', 'regular' => '100' ] );
}

/** پیام رمزگشایی‌شدهٔ پیوند واتساپ */
function pf_text( string $html ): string {
	return preg_match( '~href="https://wa\.me/989121110001\?text=([^"]*)"~', $html, $m ) ? rawurldecode( $m[1] ) : '';
}

test( 'proforma: a line whose placeholder is empty is dropped', function () {
	T::eq( "الف\nپایان", Proforma::fill( "الف\r\nکد: [ک]\nپایان", [ '[ک]' => '' ] ) );
	T::eq( "کد: ۵", Proforma::fill( 'کد: [ک]', [ '[ک]' => '۵' ] ) );
} );

test( 'proforma: whatsapp link carries the product and keeps line breaks', function () {
	Store::save( [ 'chats' => [ [ 'network' => 'whatsapp', 'value' => '۰۹۱۲ ۱۱۱ ۰۰۰۱' ] ] ] );
	$html = Proforma::attributes( pf_product() );
	$text = pf_text( $html );
	T::contains( "\nهولدر \"VDI30\"\nکد: CK-1\nقیمت روی سایت: 100 تومان\nhttps://shop.test/?p=70", $text );
	T::not_contains( '[', $text, 'no placeholder left' );
	T::contains( '[تعداد]', $html, 'template for the browser' );
	T::contains( 'target="_blank" rel="noopener nofollow"', $html );
	T::not_contains( 'کد:', pf_text( Proforma::attributes( pf_product( [ 'sku' => '' ] ) ) ) );
} );

test( 'proforma: its own number wins; without WhatsApp it calls, without a phone it is the product page', function () {
	Store::save( [ 'chats' => [ [ 'network' => 'whatsapp', 'value' => '09121110001' ] ], 'proforma' => [ 'phone' => '09351112233' ] ] );
	T::contains( 'https://wa.me/989351112233?text=', Proforma::attributes( pf_product() ) );
	Store::save( [ 'phones' => [ [ 'number' => '021 6632 7131' ] ] ] );
	T::eq( ' href="tel:02166327131" rel="nofollow"', Proforma::attributes( pf_product() ) );
	Store::save( [ 'chats' => [ [ 'network' => 'whatsapp', 'value' => '09120000000' ] ] ] );
	T::eq( ' href="https://shop.test/product/70" rel="nofollow"', Proforma::attributes( pf_product() ), 'the sample number is never dialled' );
} );

test( 'proforma: list buttons', function () {
	$link = '<a href="?add-to-cart=70" class="button product_type_simple add_to_cart_button ajax_add_to_cart add-to-cart-loop" data-product_id="70" aria-label="افزودن"><span>متن</span></a>';
	$html = Proforma::loop_link( $link, pf_product() );
	T::contains( '<a class="button product_type_simple add-to-cart-loop ck-pf" href="https://shop.test/', $html );
	T::contains( '><span>متن</span></a>', $html );
	T::not_contains( 'add_to_cart', $html );
	T::not_contains( 'data-product_id', $html );
	T::eq( 'درخواست پیش‌فاکتور', Proforma::loop_text( 'x', pf_product() ) );

	foreach ( [ [ 'price' => '' ], [ 'in_stock' => false ], [ 'type' => 'variable' ] ] as $props ) {
		T::eq( 'مشاهده محصول', Proforma::loop_text( 'x', pf_product( $props ) ) );
		T::eq( $link, Proforma::loop_link( $link, pf_product( $props ) ) );
	}
	T::eq( 'x', Proforma::loop_text( 'x', pf_product( [ 'type' => 'external' ] ) ) );
} );

test( 'proforma: slider card, and back to the cart when switched off', function () {
	$html = card( [ 'price' => '10' ] );
	T::contains( '<a class="ck-card__add ck-pf" href="https://shop.test/', $html );
	T::not_contains( 'add_to_cart', $html );
	Store::save( [ 'proforma' => [ 'on' => false ] ] );
	T::contains( 'ajax_add_to_cart', card( [ 'price' => '10' ] ) );
} );

test( 'proforma: hooks follow the switch', function () {
	$GLOBALS['wp_filters'] = [];
	Store::save( [ 'proforma' => [ 'on' => false ] ] );
	Proforma::hook();
	T::true( isset( $GLOBALS['wp_filters']['woocommerce_variable_price_html'] ) );
	T::false( isset( $GLOBALS['wp_filters']['wc_get_template'] ) );
	Store::save( [] );
	Proforma::hook();
	T::eq( CNCKARAN_CORE_PATH . 'templates/proforma.php', apply_filters( 'wc_get_template', 'a.php', 'single-product/add-to-cart/simple.php' ) );
	T::eq( 'a.php', apply_filters( 'wc_get_template', 'a.php', 'single-product/add-to-cart/variable.php' ) );
	$GLOBALS['wp_filters'] = [];
} );

test( 'proforma: variable products show the lowest price', function () {
	$GLOBALS['wc_products'][1] = new WC_Product( 1, [ 'price' => '590', 'regular' => '590' ] );
	$GLOBALS['wc_products'][2] = new WC_Product( 2, [ 'price' => '680', 'regular' => '680' ] );
	$price = static function ( array $ids ): string { return Proforma::lowest_price( 'range', pf_product( [ 'type' => 'variable', 'children' => $ids ] ) ); };
	T::contains( 'ck-from', $price( [ 1, 2 ] ) );
	T::contains( '590', $price( [ 1, 2 ] ) );
	T::not_contains( '680', $price( [ 1, 2 ] ) );
	T::not_contains( 'ck-from', $price( [ 1 ] ) );
	T::eq( 'range', $price( [] ), 'no visible variation: leave it' );
} );

test( 'proforma: product page template', function () {
	$render = static function ( array $props ): string {
		$GLOBALS['product'] = pf_product( $props );
		ob_start();
		include CNCKARAN_CORE_PATH . 'templates/proforma.php';
		unset( $GLOBALS['product'] );
		return (string) ob_get_clean();
	};
	$simple = $render( [] );
	T::contains( '<form class="cart"><div class="quantity">', $simple );
	T::contains( '<a class="button alt ck-pf" href="https://shop.test/', $simple );
	T::not_contains( 'add-to-cart"', $simple );
	T::not_contains( 'submit', $simple );
	T::contains( 'ck-pf', $render( [ 'price' => '' ] ), 'no price: still askable' );
	$out = $render( [ 'in_stock' => false ] );
	T::contains( 'out-of-stock', $out );
	T::not_contains( 'class="qty"', $out );
	$variable = $render( [ 'type' => 'variable' ] );
	T::contains( 'class="variation_id"', $variable );
	T::not_contains( '<form', $variable, 'variable.php already opened it' );
} );
