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

test( 'stock: countries by count, extras wait hidden, no price asks', function () {
	stock_shop();
	$html = widget_html( Stock::class, [ 'posts_per_page' => 2 ] );
	T::eq( 4, substr_count( $html, 'data-ck-item' ) );
	T::eq( 2, substr_count( $html, 'is-extra' ) );
	T::contains( 'data-show="2"', $html );
	T::contains( 'aria-pressed="true">همه<small>۴</small>', $html );
	T::eq( true, strpos( $html, 'data-from="ژاپن"' ) < strpos( $html, 'data-from="تایوان"' ), 'the biggest country first' );
	T::contains( 'ساخت ژاپن', $html );
	T::eq( 1, substr_count( $html, 'data-ck-ask' ) );
	T::contains( 'href="#quote"', $html );
	T::eq( 3, substr_count( $html, '<b class="ck-lt__badge">' ) );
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
