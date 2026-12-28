<?php
/** خروجی واقعی یک ویجت:  php widget-fixture.php 'Hero\\Hero' '{"autoplay":""}' '["کانتینر ۱","کانتینر ۲"]' */
require __DIR__ . '/../bootstrap.php';
wp_reset_test_state();

final class Fixture_Child {
	private $html;
	public function __construct( string $html ) { $this->html = $html; }
	public function print_element(): void { echo $this->html; }
}

// DEMO=1: سه قطعه از دو کشور با برند دستگاه، و دو مطلب
if ( getenv( 'DEMO' ) ) {
	$GLOBALS['wp_object_taxonomies']['product'] = [ 'pa_machine-brand' => (object) [ 'label' => 'برند دستگاه' ] ];
	test_term( 41, 'ژاپن' );
	test_term( 42, 'آلمان' );
	new WP_Term( 31, 'MAZAK', 'pa_machine-brand', 'mazak' );
	foreach ( [ 1 => 41, 2 => 42, 3 => 41 ] as $id => $land ) {
		$GLOBALS['wc_products'][ $id ]   = new WC_Product( $id, [ 'name' => 'قطعهٔ ' . $id, 'price' => 2 === $id ? '' : '1000' ] );
		$GLOBALS['wp_post_terms'][ $id ] = [ 'pa_origin' => [ $land ], 'pa_machine-brand' => 3 === $id ? [] : [ 31 ] ];
	}
	test_term( 51, 'نگهداری' );
	foreach ( [ 61, 62 ] as $id ) {
		$GLOBALS['wp_posts'][ $id ]               = new WP_Post( $id, 'post' );
		$GLOBALS['wp_posts'][ $id ]->post_title   = 'مطلب ' . $id;
		$GLOBALS['wp_posts'][ $id ]->post_content = str_repeat( 'واژه ', 61 === $id ? 100 : 900 );
		$GLOBALS['wp_post_terms'][ $id ]          = [ 'category' => [ 51 ] ];
	}
}

echo widget_html(
	'Cnckaran_Core\\Widgets\\' . $argv[1],
	json_decode( $argv[2] ?? '{}', true ),
	array_map( static function ( $html ) { return new Fixture_Child( $html ); }, json_decode( $argv[3] ?? '[]', true ) )
);
