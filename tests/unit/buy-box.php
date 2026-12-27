<?php
use Cnckaran_Core\Products\Buy_Box;
use Cnckaran_Core\Products\Live_Price;
use Cnckaran_Core\Products\Navasan;
use Cnckaran_Core\Site\Store;
use Cnckaran_Core\Support\Flags;

function bb_product( array $props = [] ): WC_Product {
	return new WC_Product( 70, $props + [ 'price' => '520000', 'regular' => '520000' ] );
}

function bb_facts( array $attrs ): string {
	$GLOBALS['product'] = bb_product( [ 'attrs' => $attrs ] );
	ob_start();
	Buy_Box::facts();
	return (string) ob_get_clean();
}

test( 'live price: only a background change makes it live, and it goes stale', function () {
	$at = static function (): array { return Live_Price::data( bb_product() ); };
	Live_Price::watch( 1, 70, '_price' );
	T::eq( [ 0, '' ], [ $at()['at'], $at()['state'] ], 'edited by hand' );
	$GLOBALS['wp_doing_cron'] = true;
	Live_Price::watch( 1, 70, '_stock' );
	T::eq( '', $at()['state'], 'another meta' );
	Live_Price::watch( 1, 70, '_price' );
	$GLOBALS['wp_doing_cron'] = false;
	T::eq( 'live', $at()['state'] );
	T::true( abs( time() - $at()['at'] ) < 5 );

	update_post_meta( 70, Live_Price::META, time() - 2 * DAY_IN_SECONDS );
	T::eq( 'live', $at()['state'], 'another product was updated just now: the rate is fresh' );
	update_option( Live_Price::OPTION, time() - 2 * DAY_IN_SECONDS );
	T::eq( 'old', $at()['state'] );
	Store::save( [ 'live' => [ 'hours' => 72 ] ] );
	T::eq( 'live', $at()['state'] );
	Store::save( [ 'live' => [ 'on' => false ] ] );
	T::eq( '', $at()['state'] );
} );

/** نوسان: ارز 188 و دفترچهٔ بررسی‌ها */
function bb_navasan( int $check, int $update = 0 ): object {
	return $GLOBALS['mns'] = new class( $check, $update ) {
		public $checked = [];
		private $at;
		public function __construct( ...$at ) { $this->at = $at; }
		public function get_currencies() { return [ $this ]; }
		public function get_currency( $id ) { return 188 === $id ? $this : false; }
		public function get_check_time() { return $this->at[0]; }
		public function get_update_time() { return $this->at[1]; }
		public function get_product( $id ) { $this->id = $id; return $this; }
		public $id;
		public function check_product_price() { $this->checked[] = $this->id; }
	};
}

function mns_navasan() {
	if ( empty( $GLOBALS['mns'] ) ) {
		throw new Error( 'not ready' );
	}
	return $GLOBALS['mns'];
}

test( 'live price: Navasan gives the time of its own rate', function () {
	$at = time() - 90;
	bb_navasan( $at, $at - 50 );
	T::eq( '', Live_Price::data( bb_product() )['state'], 'a product priced by hand in toman' );
	T::true( ! Navasan::sync( bb_product() ) );
	update_post_meta( 70, '_mnswmc_active', 'yes' );
	update_post_meta( 70, '_mnswmc_currency_id', '188' );
	$data = Live_Price::data( bb_product( [ 'price' => '520045.506' ] ) );
	T::eq( [ $at, 'live', 520046.0 ], [ $data['at'], $data['state'], $data['amount'] ] );
	T::eq( $at, Live_Price::latest() );
	T::true( Navasan::sync( bb_product() ) );
	T::eq( [ 70 ], $GLOBALS['mns']->checked );
	$GLOBALS['mns'] = null;
	T::eq( 0, Live_Price::latest(), 'an incompatible version never breaks the page' );
} );

test( 'buy box: price, or an honest «ask»', function () {
	$html = Buy_Box::price( bb_product() );
	T::contains( 'data-ck-price="70" data-url="https://shop.test/wp-json/cnckaran/v1/price/" data-at="0" data-amount="520000"', $html );
	T::contains( 'data-state="" hidden', $html, 'nothing is claimed before a rate plugin has run' );
	T::contains( '<p class="ck-buy__note" hidden>', $html );
	$ask = Buy_Box::price( bb_product( [ 'price' => '' ] ) );
	T::contains( 'قیمت با استعلام', $ask );
	T::not_contains( 'data-ck-price', $ask );
} );

test( 'buy box: facts of the part, origin with its flag', function () {
	$html = bb_facts( [ 'pa_origin' => [ 'ژاپن' ], 'pa_machine-brand' => [ 'A', 'B', 'C', 'D' ] ] );
	T::contains( '<li class="ck-facts__flag"><i><svg', $html );
	T::contains( '>ژاپن</b>', $html );
	T::contains( '<li class="ck-facts__wide">', $html );
	T::contains( '>A، B، C، D</b>', $html );
	T::eq( 2, substr_count( $html, '<li' ), 'no empty facts' );
	T::eq( '', bb_facts( [] ) );
	T::not_contains( '<script', bb_facts( [ 'pa_origin' => [ '<script>' ] ] ) );
	T::not_contains( 'ck-facts__flag', bb_facts( [ 'pa_origin' => [ 'نارنیا' ] ] ) );
} );

test( 'flags: spelling variants', function () {
	foreach ( [ 'کره جنوبی', 'كره', 'امریکا', 'ایالات متحده آمریکا', 'انگلستان', 'بریتانیا', 'چین' ] as $name ) {
		T::contains( '<svg', Flags::svg( $name ), $name );
	}
	T::eq( '', Flags::svg( '' ) );
} );

test( 'buy box: country for search engines', function () {
	T::eq( 'ژاپن', Buy_Box::structured( [], bb_product( [ 'attrs' => [ 'pa_origin' => [ 'ژاپن' ] ] ] ) )['countryOfOrigin']['name'] );
	T::eq( [], Buy_Box::structured( [], bb_product() ) );
} );
