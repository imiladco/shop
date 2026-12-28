<?php
use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Widgets\Site_Header\Craft;
use Cnckaran_Core\Widgets\Site_Header\Quote;
use Cnckaran_Core\Widgets\Site_Header\Search;
use Cnckaran_Core\Widgets\Site_Header\Site_Header;
use Cnckaran_Core\Widgets\Site_Header\Stock;

/** دو دسته، پنج محصول، ویژگی نو/استوک */
function header_shop(): void {
	$GLOBALS['wp_object_taxonomies']['product'] = [ 'pa_condition' => (object) [ 'label' => 'وضعیت' ], 'product_cat' => (object) [ 'label' => 'دسته' ] ];
	test_term( 10, 'بیس &amp; تارت', 3 );
	test_term( 11, 'بوش', 2 );
	test_term( 12, 'زیردستهٔ بوش', 1, 11 );
	new WP_Term( 22, 'استوک', 'pa_condition', 'stock' );
	new WP_Term( 23, 'نو', 'pa_condition', rawurlencode( 'نو' ) );
	foreach ( [ 1, 2, 3, 4, 5 ] as $id ) {
		$GLOBALS['wp_query_posts'][] = $id;
	}
	$GLOBALS['wp_is']['objects'] = [ 10 => [ 1, 2, 99 ], 11 => [ 3 ], 12 => [ 3, 4 ], 23 => [ 1, 3 ], 22 => [ 2, 4 ] ];
}

function header_data( string $html ): array {
	preg_match( '/data-ck-hd="([^"]*)"/', $html, $m );
	return json_decode( html_entity_decode( $m[1], ENT_QUOTES, 'UTF-8' ), true );
}

test( 'site header: design defaults, usable without script', function () {
	$html = widget_html( Site_Header::class );
	T::contains( 'class="ck-hd ck-hd--sticky ck-hd--dock"', $html );
	T::eq( 6, substr_count( $html, 'class="ck-hd__st"' ) );
	T::eq( 7, substr_count( $html, 'ck-hd__cell"' ) + substr_count( $html, 'ck-hd__sum' ) );
	T::contains( '--n:3;--say:ck-hd-say-3', $html );
	T::contains( 'action="https://shop.test/"', $html );
	T::contains( 'name="post_type" value="product"', $html );
	T::contains( 'با استعلام', $html, 'a category without stock asks for a quote' );
	T::contains( 'همهٔ قطعات', $html, 'a small total is not shown as a number' );
	T::not_contains( '<form class="ck-hd__form"', $html, 'the call form needs a WhatsApp number' );
	T::contains( '<form class="ck-hd__form"', widget_html( Site_Header::class, [ 'whatsapp' => '09121112233' ] ) );
	T::eq( 'all', header_data( $html )['home'] );
	T::contains( 'href="tel:', $html );
	preg_match_all( '/ id="([^"]+)"/', $html, $m );
	T::eq( count( $m[1] ), count( array_unique( $m[1] ) ), 'unique ids' );
} );

test( 'site header: parts switch off', function () {
	$html = widget_html( Site_Header::class, [ 'show_band' => '', 'show_search' => '', 'show_dock' => '', 'stick_top' => '', 'make_text' => '', 'call_text' => '' ] );
	foreach ( [ 'ck-hd__band', 'ck-hd__search', 'ck-hd__pod', 'ck-hd__depot', 'ck-hd__make', 'ck-hd__end', 'ck-hd--sticky' ] as $part ) {
		T::not_contains( $part, $html );
	}
	$html = widget_html( Site_Header::class, [ 'items' => [], 'dock_tel' => '', 'dock_quote' => '' ] );
	foreach ( [ 'ck-hd__rail', 'ck-hd__recall', 'data-pod="stock"', 'data-pod="tel"', 'data-pod="quote"' ] as $part ) {
		T::not_contains( $part, $html );
	}
	T::not_contains( '--say:', widget_html( Site_Header::class, [ 'band_texts' => [ [ 'band_text' => 'یکی' ] ] ] ), 'one sentence stands still' );
} );

test( 'site header: phone tools and page pills', function () {
	$html = widget_html( Site_Header::class );
	T::contains( 'ck-hd__tools is-pair', $html );
	T::contains( 'class="ck-hd__back"', $html );
	preg_match( '/<nav class="ck-hd__depot-pages".*?<\/nav>/s', $html, $m );
	T::eq( 3, substr_count( $m[0], 'ck-hd__page-icon' ) );
	$html = widget_html( Site_Header::class, [ 'show_dock' => '' ] );
	T::not_contains( 'is-pair', $html );
	T::not_contains( 'ck-hd__menu', $html, 'nothing to open without the dock' );
	T::not_contains( 'ck-hd__find', widget_html( Site_Header::class, [ 'show_search' => '' ] ) );
} );

test( 'site header: stock per category, new and used', function () {
	header_shop();
	$html = widget_html( Site_Header::class, [ 'new_term' => '23', 'used_term' => '22', 'few' => 2, 'items' => [ [ 'item_category' => '10' ], [ 'item_category' => '11', 'item_text' => 'بوش‌ها' ], [ 'item_text' => 'دیگر', 'item_link' => [ 'url' => 'https://shop.test/x/' ] ] ] ] );
	$data = header_data( $html );
	T::eq( [ 5, 2, 2 ], $data['all'] );
	T::eq( [ [ 2, 1, 1 ], [ 2, 1, 1 ], [ 0, 0, 0 ] ], $data['items'], 'children count, unavailable products do not' );
	T::eq( [ '', 'filter_condition=' . rawurlencode( 'نو' ), 'filter_condition=stock' ], $data['filters'] );
	T::contains( 'بیس &amp; تارت', $html, 'category name, encoded once' );
	T::contains( 'href="https://shop.test/product-category/10/"', $html );
	T::contains( 'href="https://shop.test/x/"', $html );
	T::eq( 3, substr_count( $html, 'type="radio"' ) );
	T::not_contains( 'type="radio"', widget_html( Site_Header::class, [ 'new_term' => '23' ] ), 'no choice without both' );

	$GLOBALS['wp_query_posts'] = [];
	T::eq( [ 5, 2, 2 ], Stock::tally( [ 10, 11 ], 23, 22 )[0], 'cached' );
	T::eq( '', Stock::filter_query( 0 ) );
	T::eq( '', Stock::filter_query( 10 ), 'a category is not a condition' );
} );

test( 'site header: the blue part sits where the visitor is', function () {
	header_shop();
	$items = [ 'items' => [ [ 'item_category' => '10' ], [ 'item_category' => '11' ] ] ];

	$GLOBALS['wp_is']['is_front_page'] = true;
	$html = widget_html( Site_Header::class, $items );
	T::eq( [ 'all', 'home' ], [ header_data( $html )['home'], header_data( $html )['pod'] ] );
	T::contains( 'data-pod="home" href="https://shop.test/" aria-current="page"', $html );

	$GLOBALS['wp_is'] = [ 'is_tax' => true ];
	$GLOBALS['wp_queried'] = (object) [ 'ID' => 12 ];
	$html = widget_html( Site_Header::class, $items );
	T::eq( [ '1', 'stock' ], [ header_data( $html )['home'], header_data( $html )['pod'] ], 'a child category lights its parent' );
	T::eq( 1, substr_count( $html, 'aria-current="page"' ) );

	$GLOBALS['wp_is'] = [ 'is_product' => true ];
	T::eq( 'stock', header_data( widget_html( Site_Header::class, $items ) )['pod'] );
	$GLOBALS['wp_is'] = [];
	T::eq( '', header_data( widget_html( Site_Header::class, $items ) )['pod'] );
} );

test( 'site header: search reads Persian and Latin digits alike', function () {
	T::eq( [ 'ER۳۲', 'ER32' ], Search::variants( ' ER۳۲ ' ) );
	T::eq( [ 'كولت', 'کولت' ], Search::variants( 'كولت' ) );
	T::eq( [], Search::variants( '  ' ) );
	foreach ( [ 1 => 'کولت ER32', 2 => 'کولت ER۳۲ بلند', 3 => 'بیس' ] as $id => $name ) {
		$p        = new WC_Product( $id );
		$p->name  = $name;
		$p->price = $p->regular = '1000';
		$GLOBALS['wc_products'][ $id ] = $p;
	}
	$GLOBALS['wc_products'][4]             = new WC_Product( 4 );
	$GLOBALS['wc_products'][4]->name       = 'کولت ER32 پنهان';
	$GLOBALS['wc_products'][4]->is_visible = false;
	$found = Search::find( 'er۳۲' );
	T::eq( [ 'کولت ER۳۲ بلند', 'کولت ER32' ], array_column( $found, 'name' ), 'hidden products stay hidden' );
	T::contains( '۱٬۰۰۰', $found[0]['note'] );
	T::contains( '۱٬۰۰۰', $found[0]['price'] );
	T::eq( [], Search::find( 'نیست' ) );

	$GLOBALS['wc_products'][1]->attrs = [ 'pa_brand' => [ 'HAAS', 'DMG MORI' ], 'pa_condition' => [ 'استوک' ] ];
	$GLOBALS['wc_products'][2]->attrs = [ 'pa_brand' => [ 'HAAS' ] ];
	T::eq( [ 'کولت ER32' ], array_column( Search::find( 'er32', [ 'haas', 'استوک' ] ), 'name' ), 'every word must be an attribute of the product' );
	T::eq( [], Search::find( 'er32', [ 'MORI' ] ), 'whole names only' );
	$GLOBALS['wc_products'][2]->price = '';
	T::eq( '', array_column( Search::find( 'er32' ), 'price', 'name' )['کولت ER۳۲ بلند'], 'no price, so it can be asked for' );
} );

test( 'site header: quote dialog needs a WhatsApp number', function () {
	$html = widget_html( Site_Header::class );
	T::not_contains( '<dialog', $html );
	T::contains( '<a class="ck-hd__stop" data-pod="quote"', $html, 'the dock keeps its link' );
	$on   = [ 'whatsapp' => '09121112233', 'networks' => [ [ 'network' => 'whatsapp' ], [ 'network' => 'telegram' ], [ 'network' => 'bale', 'network_value' => 'x' ] ] ];
	$html = widget_html( Site_Header::class, $on );
	T::eq( 1, substr_count( $html, '<dialog class="ck-q"' ) );
	T::contains( '<button type="button" class="ck-hd__stop" data-pod="quote" aria-expanded="false"', $html );
	T::eq( 2, substr_count( $html, 'ck-hd__badge' ) );
	T::contains( 'href="https://wa.me/989121112233" data-way="whatsapp"', $html, 'an empty WhatsApp row uses the number' );
	T::eq( 2, substr_count( explode( 'ck-q--make', $html )[0], 'data-way=' ), 'a messenger without an address is left out' );
	T::eq( 17, count( header_data( $html )['makes'] ) );
	preg_match_all( '/ id="([^"]+)"/', $html, $m );
	T::eq( count( $m[1] ), count( array_unique( $m[1] ) ), 'unique ids' );
	T::not_contains( '<dialog', widget_html( Site_Header::class, $on + [ 'show_quote' => '', 'show_craft' => '' ] ) );
	T::contains( '<dialog class="ck-q"', widget_html( Site_Header::class, $on + [ 'show_dock' => '' ] ) );
	$bad = '"><script>x</script>';
	T::not_contains( '<script', widget_html( Site_Header::class, $on + [ 'quote_title' => $bad, 'quote_text' => $bad, 'quote_hint' => $bad, 'quote_drop' => $bad, 'quote_drop_note' => $bad, 'quote_makes' => $bad ] ) );
	T::eq( [ [ 'HAAS', [ 'هاس', 'هس' ] ], [ 'X', [] ] ], Quote::makes( " HAAS : هاس، هس ,\r\n\n: بی‌نام\nX" ) );
} );

test( 'site header: craft dialog needs a WhatsApp number', function () {
	$html = widget_html( Site_Header::class );
	T::not_contains( 'ck-q--make', $html );
	T::not_contains( 'aria-haspopup', $html, 'without the dialog it stays a plain link' );
	$on   = [ 'whatsapp' => '09121112233', 'networks' => [ [ 'network' => 'whatsapp' ] ] ];
	$html = widget_html( Site_Header::class, $on );
	T::eq( 1, substr_count( $html, 'class="ck-q ck-q--make"' ) );
	T::eq( 3, count( header_data( $html )['samples'] ) );
	preg_match_all( '/ id="([^"]+)"/', $html, $m );
	T::eq( count( $m[1] ), count( array_unique( $m[1] ) ), 'unique ids' );
	preg_match_all( '/ (?:for|aria-labelledby)="([^"]+)"/', $html, $f );
	T::eq( [], array_values( array_diff( $f[1], $m[1] ) ), 'labels point at something' );
	T::not_contains( 'ck-q--make', widget_html( Site_Header::class, $on + [ 'show_craft' => '' ] ) );
	T::contains( 'ck-q--make', widget_html( Site_Header::class, $on + [ 'show_quote' => '' ] ), 'works without the quote dialog' );
	$bad = '"><script>x</script>';
	T::not_contains( '<script', widget_html( Site_Header::class, $on + [ 'craft_title' => $bad, 'craft_text' => $bad, 'craft_label' => $bad, 'craft_drop' => $bad, 'craft_drop_note' => $bad, 'craft_samples' => $bad ] ) );
	T::eq( [ 'الف', 'ب' ], Craft::samples( " الف \r\n\nب\n" ) );
} );

test( 'site header: new icons render', function () {
	foreach ( [ 'nav-home', 'nav-home-on', 'nav-hall', 'nav-hall-on', 'nav-tag', 'nav-tag-on', 'nav-phone', 'nav-phone-on', 'nav-compass', 'nav-mobile', 'nav-globe', 'duo-base', 'duo-shim', 'duo-bush', 'duo-collet', 'duo-nozzle', 'duo-tool', 'search', 'close', 'camera', 'minus' ] as $name ) {
		T::contains( '<svg', Icons::design( $name ), $name );
	}
} );

test( 'site header: escaping and controls', function () {
	$bad = '"><script>x</script>';
	T::not_contains( '<script', widget_html( Site_Header::class, [ 'all_text' => $bad, 'make_text' => $bad, 'call_text' => $bad, 'search_placeholder' => $bad, 'call_title' => $bad, 'whatsapp' => '0912', 'logo_tagline' => $bad, 'items' => [ [ 'item_text' => $bad ] ], 'phones' => [ [ 'phone_text' => $bad ] ], 'pages' => [ [ 'page_text' => $bad, 'page_link' => [ 'url' => 'javascript:x' ] ] ], 'band_texts' => [ [ 'band_text' => $bad ] ] ] ) );
	check_widget_controls( Site_Header::class, 'site-header', [ 'site-header/class-config.php' ] );
} );
