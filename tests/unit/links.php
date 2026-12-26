<?php
use Cnckaran_Core\Widgets\Links\Links;

test( 'links: design defaults', function () {
	$html = widget_html( Links::class );
	T::eq( 9, substr_count( $html, '<li' ) );
	T::contains( '<details class="ck-ln__group" open><summary', $html, 'open from the server: readable without script' );
	T::contains( 'data-fold="767"', $html );
	T::contains( '--ck-ln-half:5', $html );
	T::contains( '<h3 class="ck-ln__title"', $html );
	T::not_contains( '<details', widget_html( Links::class, [ 'fold' => 'none' ] ) );
	T::contains( 'data-fold="1024"', widget_html( Links::class, [ 'fold' => 'tablet' ] ) );
	T::contains( 'aria-label=', widget_html( Links::class, [ 'title' => '' ] ) );
} );

test( 'links: WordPress menu, first level only', function () {
	$item = static function ( $title, $url, $parent = 0, $target = '' ) {
		return (object) [ 'title' => $title, 'url' => $url, 'menu_item_parent' => $parent, 'target' => $target, 'type' => 'post_type', 'object_id' => 3 ];
	};
	$GLOBALS['wp_menu_items'][4] = [ $item( 'فروشگاه &amp; انبار', 'https://shop.test/shop/' ), $item( 'زیرمنو', 'https://shop.test/x/', '12' ), $item( 'بلاگ', 'https://b.test/', '0', '_blank' ) ];
	$html = widget_html( Links::class, [ 'source' => 'menu', 'menu' => '4' ] );
	T::eq( 2, substr_count( $html, '<li' ) );
	T::contains( 'فروشگاه &amp; انبار', $html );
	T::contains( 'target="_blank"', $html );
	T::eq( '', widget_html( Links::class, [ 'source' => 'menu', 'menu' => '99' ] ) );
} );

test( 'links: product categories', function () {
	test_term( 10, 'بیس تارت', 5 );
	test_term( 11, 'خالی', 0 );
	test_term( 12, 'زیردسته', 2, 10 );
	test_term( 15, 'دسته‌بندی نشده', 4 );
	update_option( 'default_product_cat', 15 );
	$html = widget_html( Links::class, [ 'source' => 'categories', 'show_count' => 'yes' ] );
	T::contains( 'href="https://shop.test/product-category/10/"', $html );
	T::contains( '<span class="ck-ln__count">5</span>', $html );
	T::eq( 1, substr_count( $html, '<li' ), 'empty, child and default categories stay out' );
	T::contains( 'خالی', widget_html( Links::class, [ 'source' => 'categories', 'categories' => [ '11' ] ] ), 'picked by hand: shown even when empty' );
	$GLOBALS['wp_term_meta'][10]['thumbnail_id'] = 8;
	T::contains( 'ck-ln__image', widget_html( Links::class, [ 'source' => 'categories', 'category_image' => 'yes' ] ) );
} );

test( 'links: escaping and controls', function () {
	T::not_contains( '<script', widget_html( Links::class, [ 'title' => '<script>', 'links' => [ [ 'link_text' => '<script>' ] ] ] ) );
	check_widget_controls( Links::class, 'links', [ 'links/class-config.php', 'links/class-source.php' ] );
} );
