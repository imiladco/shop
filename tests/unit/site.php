<?php
use Cnckaran_Core\Site\Bind;
use Cnckaran_Core\Site\Scan;
use Cnckaran_Core\Site\Schema;
use Cnckaran_Core\Site\Store;
use Cnckaran_Core\Widgets\Site_Header\Site_Header;
use Cnckaran_Core\Widgets\Social\Social;

function site_data( array $more = [] ): array {
	return Store::save( $more + [
		'phones'   => [ [ 'id' => 'p1', 'number' => '02166327131', 'label' => 'فروش' ], [ 'id' => 'p2', 'number' => '09121112233', 'on' => false ] ],
		'chats'    => [ [ 'id' => 'c1', 'network' => 'whatsapp', 'value' => 'https://wa.me/989121112233?text=x' ], [ 'id' => 'c2', 'network' => 'telegram', 'value' => 'https://t.me/' ], [ 'id' => 'c3', 'network' => 'bale', 'value' => 'cnckaran' ] ],
		'pages'    => [ [ 'id' => 's1', 'network' => 'instagram', 'value' => 'cnckaran', 'label' => 'پیج ما' ] ],
		'messages' => [ 'quote' => 'درود، قیمت:' ],
	] );
}

test( 'site: cleaning keeps ids, drops junk, turns a WhatsApp link into its number', function () {
	$data = site_data();
	T::eq( '989121112233', $data['chats'][0]['value'] );
	T::eq( $data, Store::clean( $data ), 'cleaning twice changes nothing' );
	$data = Store::clean( [
		'phones' => [ [ 'number' => '021<b>1</b>' ], 'x', [ 'number' => '' ], [ 'id' => 'p1', 'number' => '5' ], [ 'id' => 'p1', 'number' => '6' ] ],
		'pages'  => [ [ 'network' => 'nope', 'value' => 'x' ] ],
		'email'  => 'bad', 'map' => 'javascript:1', 'hours' => [ [ 'on' => 1, 'from' => '99:00', 'to' => '18:30' ] ],
	] );
	T::eq( 3, count( array_unique( array_column( $data['phones'], 'id' ) ) ), 'ids are unique' );
	T::eq( 'p1', $data['phones'][1]['id'], 'a saved id is not taken by a new row' );
	T::eq( [], $data['pages'] );
	T::eq( [ '', '' ], [ $data['email'], $data['map'] ] );
	T::eq( [ 'on' => true, 'from' => '09:00', 'to' => '18:30' ], $data['hours'][0] );
	T::eq( Store::defaults(), Store::clean( [] ), 'empty input is the defaults' );
} );

test( 'site: only complete rows that are on reach the site', function () {
	site_data();
	T::eq( [ 'p1' ], array_column( Store::rows( 'phones' ), 'id' ) );
	T::eq( [ 'c1', 'c3' ], array_column( Store::rows( 'chats' ), 'id' ), 'https://t.me/ has no channel' );
	T::true( Store::sample( '+98 912 000 0000' ) );
	T::true( Store::sample( '+982100000001' ) );
	T::false( Store::sample( '09121112233' ) );
	T::eq( [ '021 6632 7131', '0912 111 2233', '۰۲۱-۱' ], array_map( [ Store::class, 'display' ], [ '02166327131', '09121112233', '۰۲۱-۱' ] ) );
} );

test( 'site: options of version 0.8 are carried over', function () {
	$GLOBALS['wp_options'] = [ 'cnckaran_proforma' => 'no', 'cnckaran_proforma_phone' => '09121112233', 'cnckaran_proforma_label' => 'قیمت' ];
	Store::flush();
	T::false( Store::ready() );
	T::eq( '989121112233', Store::whatsapp() );
	T::eq( [ false, 'قیمت' ], [ Store::all()['proforma']['on'], Store::all()['proforma']['label'] ] );
} );

test( 'site: working hours in one line', function () {
	$day = [ 'on' => true, 'from' => '09:00', 'to' => '17:30' ];
	Store::save( [ 'hours' => [ $day, $day, $day, $day, $day, [ 'on' => true, 'from' => '09:00', 'to' => '13:00' ], [] ] ] );
	T::eq( 'شنبه تا چهارشنبه ۹ تا ۱۷:۳۰، پنج‌شنبه ۹ تا ۱۳', Store::hours_text() );
	Store::save( [] );
	T::eq( '', Store::hours_text() );
} );

test( 'site: the header reads everything from it, once it is saved', function () {
	$own  = [ 'whatsapp' => '09350000001', 'call_link' => [ 'url' => 'https://wa.me/989120000000?text=x' ] ];
	$html = widget_html( Site_Header::class, $own );
	T::contains( '989350000001', $html, 'not saved yet: the widget keeps its own values' );
	site_data();
	$html = widget_html( Site_Header::class, $own );
	T::not_contains( '9350000001', $html );
	T::not_contains( '9120000000', $html );
	T::contains( 'href="tel:02166327131"', $html );
	T::contains( '021 6632 7131</bdi>', $html );
	T::contains( 'href="https://ble.ir/cnckaran" data-way="bale"', $html );
	T::eq( 'https://wa.me/989121112233', header_data( $html )['chat'] );
	T::eq( 'درود، قیمت:', header_data( $html )['says']['quote'] );
	T::contains( '989350000001', widget_html( Site_Header::class, $own + [ 'source' => Bind::MANUAL ] ) );
	T::eq( 'https://shop.test/contact', Bind::header( [ 'call_link' => [ 'url' => 'https://shop.test/contact' ] ] )['call_link']['url'], 'a page of your own stays' );
} );

test( 'site: the social widget shows chats or pages', function () {
	site_data();
	$chats = widget_html( Social::class );
	T::contains( 'https://wa.me/989121112233"', $chats );
	T::not_contains( 'instagram', $chats );
	T::contains( '>پیج ما<', widget_html( Social::class, [ 'source' => 'pages' ] ) );
	T::contains( 'https://t.me/own', widget_html( Social::class, [ 'source' => Bind::MANUAL, 'items' => [ [ 'network' => 'telegram', 'item_value' => 'own' ] ] ] ) );
} );

test( 'site: dynamic tag values', function () {
	site_data( [ 'email' => 'a@b.test' ] );
	T::eq( 'tel:02166327131', Bind::value( 'phone:p1', true ) );
	T::contains( '021 6632 7131', Bind::value( 'phone:p1', false ) );
	T::eq( '', Bind::value( 'phone:p2', true ), 'switched off' );
	T::eq( 'https://wa.me/989121112233?text=%D8%B3%20{name}', Bind::value( 'net:c1', true, 'س {name}' ) );
	T::eq( 'mailto:a@b.test', Bind::value( 'email', true ) );
	T::eq( '', Bind::value( 'nope', true ) . Bind::value( 'nope', false ) );
	T::true( isset( Bind::options( true )['net:s1'], Bind::options( false )['hours'] ) );
} );

test( 'site: hand-written links are found and connected', function () {
	site_data();
	$items = [];
	$out   = Scan::walk( [
		[ 'elType' => 'container', 'settings' => [ 'link' => [ 'url' => 'tel:+982166327131' ] ], 'elements' => [
			[ 'widgetType' => 'cnckaran-icon-header', 'settings' => [ 'title' => '۰۲۱ ۶۶۳۲ ۷۱۳۱', 'text' => '۱۴۰۴' ] ],
			[ 'widgetType' => 'cnckaran-links', 'settings' => [ 'items' => [ [ 'link' => [ 'url' => 'https://instagram.com/' ] ], [ 'link' => [ 'url' => 'https://wa.me/989120000000?text=%D8%B3+{name}' ] ], [ 'link' => [ 'url' => 'https://t.me/other' ] ], [ 'link' => [ 'url' => '/shop' ] ] ] ] ],
			[ 'widgetType' => 'cnckaran-site-header', 'settings' => [ 'source' => 'manual', 'call_link' => [ 'url' => 'tel:1' ], 'phones' => [ [ 'phone_text' => '02166327131' ] ] ] ],
		] ],
	], $items );
	T::eq( [ true, true, true, true, false, true ], array_column( $items, 'match' ) );
	T::contains( rawurlencode( '"phone:p1"' ), $out[0]['settings']['__dynamic__']['link'] );
	T::contains( 'name="ck-site-text"', $out[0]['elements'][0]['settings']['__dynamic__']['title'] );
	$rows = $out[0]['elements'][1]['settings']['items'];
	T::contains( rawurlencode( 'net:s1' ), $rows[0]['__dynamic__']['link'] );
	T::contains( rawurlencode( '{name}' ), $rows[1]['__dynamic__']['link'], 'the message of the link is kept' );
	T::false( isset( $rows[2]['__dynamic__'] ) || isset( $rows[3]['__dynamic__'] ) );
	T::false( isset( $out[0]['elements'][2]['settings']['source'] ) );
	$again = [];
	Scan::walk( $out, $again );
	T::eq( [ 'https://t.me/other' ], array_column( $again, 'value' ), 'nothing is connected twice' );
} );

test( 'site: business card for search engines', function () {
	site_data( [ 'address' => 'تهران' ] );
	$card = Schema::data();
	T::eq( [ '02166327131', [ 'https://instagram.com/cnckaran' ] ], [ $card['telephone'], $card['sameAs'] ] );
	T::eq( 'تهران', $card['address']['streetAddress'] );
	T::false( isset( $card['email'] ) || isset( $card['openingHoursSpecification'] ) );
} );
