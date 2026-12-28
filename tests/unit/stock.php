<?php
use Cnckaran_Core\Widgets\Stock\Stock;

/** چهار قطعه: دو ژاپنی، یک تایوانی بی‌قیمت، یکی بی‌کشور */
function stock_shop(): void {
	test_term( 41, 'تایوان' );
	test_term( 42, 'ژاپن' );
	foreach ( [ 1 => [ 42, '900' ], 2 => [ 41, '' ], 3 => [ 42, '500' ], 4 => [ 0, '700' ] ] as $id => [ $land, $price ] ) {
		$GLOBALS['wc_products'][ $id ] = new WC_Product( $id, [ 'name' => 'قطعهٔ ' . $id, 'price' => $price ] );
		$GLOBALS['wp_post_terms'][ $id ]['pa_origin'] = $land ? [ $land ] : [];
	}
}

test( 'stock: countries count every part, only the first cards are printed', function () {
	stock_shop();
	$html = widget_html( Stock::class, [ 'posts_per_page' => 2 ] );
	T::eq( 2, substr_count( $html, 'data-ck-item' ) );
	T::eq( 1, substr_count( $html, 'is-wait' ), 'one empty card to copy from' );
	T::contains( 'data-show="2"', $html );
	T::contains( 'data-term="0" data-n="4" aria-pressed="true">همه<small>۴</small>', $html );
	T::contains( 'data-term="42" data-n="2"', $html );
	T::eq( true, strpos( $html, 'data-term="42"' ) < strpos( $html, 'data-term="41"' ), 'the biggest country first' );
	T::contains( 'ساخت ژاپن', $html );
	T::eq( 1, substr_count( $html, 'data-ck-ask' ) );
	T::contains( 'href="#quote"', $html );
} );

test( 'stock: no cards for a widget that was never saved', function () {
	class_exists( 'WP_REST_Request' ) || eval( 'class WP_REST_Request {}' );
	$request = new class() extends WP_REST_Request {
		public function get_param( $key ) { return [ 'post_id' => 7, 'element_id' => 'nope', 'term' => 42 ][ $key ]; }
	};
	$error = Cnckaran_Core\Widgets\Stock\Rest::handle( $request );
	T::eq( 'widget_not_found', $error->get_error_code() );
} );

test( 'stock: one country needs no tabs, nothing to show renders nothing', function () {
	T::eq( '', widget_html( Stock::class ) );
	stock_shop();
	T::not_contains( 'ck-lt__from', widget_html( Stock::class, [ 'show_tabs' => '' ] ) );
	unset( $GLOBALS['wc_products'][2] );
	T::not_contains( 'ck-lt__from', widget_html( Stock::class ) );
} );

test( 'stock: escaping and controls', function () {
	$GLOBALS['wc_products'][1] = new WC_Product( 1, [ 'name' => '<script>', 'price' => '' ] );
	T::not_contains( '<script', widget_html( Stock::class, [ 'title' => '<script>', 'ask_text' => '<script>', 'button_text' => '<script>' ] ) );
	check_widget_controls( Stock::class, 'stock', [ 'stock/class-config.php' ] );
} );
