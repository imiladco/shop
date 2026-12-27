<?php
/**
 * محیط تست بدون وردپرس: فقط همان توابعی که کد واقعاً صدا می‌زند، با
 * رفتار کمینه ولی وفادار به اصل.
 */

define( 'ABSPATH', __DIR__ . '/' );
define( 'CNCKARAN_CORE_PATH', dirname( __DIR__ ) . '/' );
define( 'CNCKARAN_CORE_URL', 'https://example.test/wp-content/plugins/cnckaran-core/' );
define( 'CNCKARAN_CORE_VERSION', 'test' );

require CNCKARAN_CORE_PATH . 'includes/class-autoloader.php';
\Cnckaran_Core\Autoloader::register( 'Cnckaran_Core', CNCKARAN_CORE_PATH . 'includes' );

require __DIR__ . '/stubs/wordpress.php';
require __DIR__ . '/stubs/woocommerce.php';
require __DIR__ . '/stubs/elementor.php';

/* ---------------- اجراکنندهٔ تست ---------------- */

final class T {
	public static $pass = 0;
	public static $fail = [];
	public static $current = '';

	public static function eq( $expected, $actual, string $message = '' ): void {
		if ( $expected === $actual ) {
			self::$pass++;
			return;
		}
		self::$fail[] = sprintf( "%s: %s\n    expected: %s\n    actual:   %s", self::$current, $message, var_export( $expected, true ), var_export( $actual, true ) );
	}

	public static function true( $actual, string $message = '' ): void {
		self::eq( true, (bool) $actual, $message );
	}

	public static function false( $actual, string $message = '' ): void {
		self::eq( false, (bool) $actual, $message );
	}

	public static function contains( string $needle, string $haystack, string $message = '' ): void {
		self::eq( true, false !== strpos( $haystack, $needle ), $message . ' — «' . $needle . '» in output' );
	}

	public static function not_contains( string $needle, string $haystack, string $message = '' ): void {
		self::eq( false, false !== strpos( $haystack, $needle ), $message . ' — «' . $needle . '» NOT in output' );
	}

	public static function match( string $pattern, string $haystack, string $message = '' ): void {
		self::true( 1 === preg_match( $pattern, $haystack ), $message ?: 'no match for ' . $pattern . ' in ' . substr( $haystack, 0, 4000 ) );
	}
}

/** @var array<string,callable> */
$GLOBALS['cnckaran_tests'] = [];

function test( string $name, callable $fn ): void {
	$GLOBALS['cnckaran_tests'][ $name ] = $fn;
}

/* ---------------- کمک‌های مشترک ویجت‌ها ---------------- */

/** کنترل‌های ثبت‌شدهٔ یک ویجت به ترتیب فراخوانی */
function widget_controls( string $class ): array {
	$w = new $class();
	$m = new ReflectionMethod( $w, 'register_controls' );
	$m->setAccessible( true );
	$m->invoke( $w );

	return $w->log;
}

/** خروجی ویجت با پیش‌فرض‌های خودش، مثل وقتی تازه روی صفحه گذاشته شده */
function widget_html( string $class, array $settings = [], array $children = [] ): string {
	$w        = new $class();
	$defaults = [];
	foreach ( widget_controls( $class ) as $c ) {
		if ( array_key_exists( 'default', $c[2] ) ) {
			$defaults[ $c[1] ] = $c[2]['default'];
		}
	}
	$w->settings = $settings + $defaults;
	if ( $children ) {
		$w->children = $children;
	}
	ob_start();
	$w->render_public();

	return (string) ob_get_clean();
}

/** ساختار کنترل‌ها سالم، نام‌ها یکتا و برابر فهرست ذخیره‌شده، و Config فقط نام‌های موجود را می‌خواند */
function check_widget_controls( string $class, string $fixture, array $config_files ): void {
	$open = 0; $tabs = 0; $names = []; $list = []; $needs = [];
	foreach ( widget_controls( $class ) as [ $type, $name, $args ] ) {
		if ( 'section' === $type ) { T::eq( 0, $open, "nested {$name}" ); $open++; }
		if ( 'end_section' === $type ) { $open--; }
		if ( 'tabs' === $type ) { $tabs++; }
		if ( 'end_tabs' === $type ) { $tabs--; }
		if ( in_array( $type, [ 'control', 'responsive', 'group' ], true ) ) { T::eq( 1, $open, "{$name} outside section" ); }
		// این شناسه‌ها مال تب «پیشرفته»ی المنتور پرو است و مقدار ما را بی‌صدا عوض می‌کند
		T::false( in_array( $name, [ 'sticky', 'sticky_on', 'sticky_offset', 'sticky_parent', 'custom_css' ], true ), "{$name} belongs to Elementor Pro" );
		if ( null !== $name ) { T::false( isset( $names[ $name ] ), "duplicate {$name}" ); $names[ $name ] = true; }
		if ( in_array( $type, [ 'control', 'responsive', 'group', 'section' ], true ) ) { $list[] = $name; }
		if ( in_array( $args['type'] ?? '', [ 'repeater', 'nested-elements-repeater' ], true ) ) {
			foreach ( array_keys( $args['fields'] ) as $field ) {
				$names[ $field ] = true;
				$list[]          = $name . '.' . $field;
			}
		}
		foreach ( array_keys( ( $args['condition'] ?? [] ) ) as $key ) {
			$needs[ rtrim( $key, '!' ) ] = $name;
		}
	}
	T::eq( 0, $open );
	T::eq( 0, $tabs );
	foreach ( $needs as $key => $name ) {
		T::true( isset( $names[ $key ] ), "{$name} depends on unknown {$key}" );
	}

	$file = __DIR__ . '/fixtures/' . $fixture . '-controls.txt';
	if ( getenv( 'UPDATE_FIXTURES' ) ) {
		file_put_contents( $file, implode( "\n", $list ) . "\n" );
	}
	T::eq( array_filter( explode( "\n", (string) file_get_contents( $file ) ) ), $list );

	foreach ( $config_files as $path ) {
		preg_match_all( "/\\$(?:s|row|item)\['([a-z_0-9]+)'\]/", (string) file_get_contents( CNCKARAN_CORE_PATH . 'includes/widgets/' . $path ), $m );
		foreach ( array_unique( $m[1] ) as $key ) {
			T::true( isset( $names[ $key ] ) || in_array( $key, [ 'raw', 'text', 'url', 'network', 'network_text', 'name', 'note', 'image', 'image_url', 'scale', 'link', 'label', 'value', 'count', 'current', 'category' ], true ), "{$path} reads unknown setting {$key}" );
		}
	}
}
