<?php
use Cnckaran_Core\Widgets\Brands\Brands;

test( 'brands: names until the logos arrive', function () {
	$html = widget_html( Brands::class );
	T::eq( 16, substr_count( $html, 'ck-br__name' ) );
	T::contains( '<small class="ck-br__note" dir="auto">MORI SEIKI</small>', $html );
	T::not_contains( '<a ', widget_html( Brands::class, [ 'fits' => '' ] ) );
} );

test( 'brands: manual logo, scale, link', function () {
	$html = widget_html( Brands::class, [ 'brands' => [
		[ 'brand_name' => 'HAAS', 'brand_image' => [ 'id' => 7, 'url' => 'x' ], 'brand_scale' => [ 'size' => 40 ], 'brand_link' => [ 'url' => 'https://h.test/' ] ],
		[ 'brand_name' => 'X', 'brand_image' => [ 'id' => '', 'url' => 'https://e.test/placeholder.png' ] ],
		[ 'brand_name' => '' ],
	], 'fits' => '' ] );
	T::contains( '<li class="ck-br__item has-logo"><a class="ck-br__tile" href="https://h.test/"', $html );
	T::contains( 'alt="HAAS"', $html );
	T::contains( 'style="max-width:40%"', $html );
	T::eq( 2, substr_count( $html, '<li' ), 'empty row skipped' );
	T::not_contains( 'placeholder.png', $html );
} );

test( 'brands: gallery and WooCommerce brands', function () {
	$GLOBALS['wp_meta'][ 9 ]['_wp_attachment_image_alt'] = 'MAZAK';
	$html = widget_html( Brands::class, [ 'source' => 'gallery', 'gallery' => [ [ 'id' => 9, 'url' => 'x' ], [ 'id' => 0 ] ] ] );
	T::eq( 1, substr_count( $html, '<li' ) );
	T::contains( 'alt="MAZAK"', $html );

	test_term( 21, 'OKUMA &amp; Co', 3 );
	test_term( 22, 'EMPTY', 0 );
	$GLOBALS['wp_term_meta'][21]['thumbnail_id'] = 11;
	$html = widget_html( Brands::class, [ 'source' => 'taxonomy' ] );
	T::contains( 'logo-11-medium.png', $html );
	T::contains( 'alt="OKUMA &amp; Co"', $html, 'decoded once' );
	T::contains( 'href="https://shop.test/product-category/21/"', $html );
	T::not_contains( 'EMPTY', $html );
} );

test( 'brands: parts that fit each brand', function () {
	$GLOBALS['wp_object_taxonomies']['product'] = [ 'pa_machine-brand' => (object) [ 'label' => 'برند دستگاه' ] ];
	new WP_Term( 31, 'MORI-SEIKI', 'pa_machine-brand', 'mori-seiki' );
	new WP_Term( 32, 'Mazak', 'pa_machine-brand', 'mazak' );
	foreach ( [ 1 => [ 31, 32 ], 2 => [ 32 ] ] as $id => $terms ) {
		$GLOBALS['wc_products'][ $id ] = new WC_Product( $id, [ 'name' => 'قطعهٔ ' . $id, 'price' => '1000' ] );
		$GLOBALS['wp_post_terms'][ $id ]['pa_machine-brand'] = $terms;
	}
	$html = widget_html( Brands::class, [ 'fits_max' => 1 ] );
	T::contains( 'data-name="DMG MORI" data-fits="1" data-n="1"', $html, 'the note is a second name' );
	T::contains( 'data-name="MAZAK" data-fits="1" data-n="2"', $html, 'cut to the maximum, counted in full' );
	T::contains( 'data-name="OKUMA" data-fits="" data-n="0"', $html );
	T::contains( '۲ قطعه', $html );
	T::eq( 14, substr_count( $html, 'با استعلام</em>' ) );
	T::eq( 1, substr_count( $html, '<li data-id="1">' ), 'one card per part' );
	T::not_contains( 'data-id="2"', $html );
	T::contains( 'data-text="قطعه برای {brand}"', $html );
	T::not_contains( 'ck-br__fits', widget_html( Brands::class, [ 'fits_taxonomy' => 'nope' ] ) );
} );

test( 'brands: escaping and controls', function () {
	T::not_contains( '<script', widget_html( Brands::class, [ 'brands' => [ [ 'brand_name' => '<script>', 'brand_note' => '<script>' ] ] ] ) );
	check_widget_controls( Brands::class, 'brands', [ 'brands/class-config.php', 'brands/class-source.php' ] );
} );
