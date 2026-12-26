<?php
/** خروجی واقعی یک ویجت:  php widget-fixture.php 'Hero\\Hero' '{"autoplay":""}' '["کانتینر ۱","کانتینر ۲"]' */
require __DIR__ . '/../bootstrap.php';
wp_reset_test_state();

final class Fixture_Child {
	private $html;
	public function __construct( string $html ) { $this->html = $html; }
	public function print_element(): void { echo $this->html; }
}

echo widget_html(
	'Cnckaran_Core\\Widgets\\' . $argv[1],
	json_decode( $argv[2] ?? '{}', true ),
	array_map( static function ( $html ) { return new Fixture_Child( $html ); }, json_decode( $argv[3] ?? '[]', true ) )
);
