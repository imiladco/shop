<?php
use Cnckaran_Core\Assets;
use Cnckaran_Core\Widgets\Product_Slider\Config;

test( 'assets: device styles follow the site breakpoints', function () {
	$parts = Assets::device_parts( 'trust', [ 'desktop' => null, 'tablet' => 1201, 'mobile' => 1200 ] );
	T::eq( [ 'tablet', 'mobile' ], array_keys( $parts ), 'large to small' );
	T::eq( '(max-width: 1200px)', $parts['mobile']['media'] );
	T::eq( [ 'mobile' ], array_keys( Assets::device_parts( 'trust', [ 'desktop' => null, 'mobile' => 767 ] ) ), 'tablet switched off' );
	T::eq( [], Assets::device_parts( 'button', [ 'desktop' => null, 'mobile' => 767 ] ) );
} );

test( 'assets: every device style exists and no widget css hard-codes a device', function () {
	$dir = dirname( __DIR__, 2 ) . '/';
	foreach ( glob( $dir . 'assets/css/widgets/*.css' ) as $file ) {
		$name = basename( $file, '.css' );
		T::eq( 0, preg_match( '/max-width: (767|1024)px/', (string) file_get_contents( $file ) ), $name );
		if ( false === strpos( $name, '.' ) ) {
			foreach ( Assets::device_parts( $name, [ 'tablet' => 1024, 'mobile' => 767 ] ) as $part ) {
				T::eq( true, is_file( $dir . $part['path'] ), $part['path'] );
			}
		}
	}
} );

test( 'slider: a wide mobile range shows more cards, css and swiper agree', function () {
	$devices = [ 'desktop' => null, 'tablet' => 1201, 'mobile' => 1200 ];
	$bp      = (array) Config::from_settings( [], $devices )->swiper( $devices )['breakpoints'];
	T::eq( [ 480, 620, 768, 1201, 1202 ], array_keys( $bp ) );
	T::eq( 3.255, $bp[768]['slidesPerView'] );

	$css = (string) file_get_contents( dirname( __DIR__, 2 ) . '/assets/css/widgets/product-slider.mobile.css' );
	foreach ( Config::FIT as $min => $ratio ) {
		T::eq( 1, preg_match( '/min-width: ' . $min . 'px\) \{\s*\.ck-ps--fit \{\s*--ck-ps-fit: ' . preg_quote( (string) $ratio, '/' ) . ';/', $css ), "$min" );
	}

	$one = Config::from_settings( [ 'slides_per_view_mobile' => 1 ], $devices );
	T::eq( false, $one->fits(), 'a full-width card stays full width' );
	T::eq( [ 1201, 1202 ], array_keys( (array) $one->swiper( $devices )['breakpoints'] ) );
} );

test( 'assets: the style handle of the child theme stays free', function () {
	$source = file_get_contents( CNCKARAN_CORE_PATH . 'includes/class-assets.php' );
	$styles = substr( $source, 0, strpos( $source, 'DEVICE_STYLES' ) );
	T::not_contains( "'cnckaran-posts' ", $styles, 'the theme enqueues its blog css under this name' );
} );

test( 'assets: text sizes come from one scale', function () {
	foreach ( glob( CNCKARAN_CORE_PATH . 'assets/css/{,widgets/}*.css', GLOB_BRACE ) as $file ) {
		$css = file_get_contents( $file );
		T::eq( 0, preg_match( '/font-size: \d+\.\d+px/', $css ), basename( $file ) . ' has a half-pixel size' );
		T::eq( 0, preg_match( '/font-weight: 900/', $css ), basename( $file ) . ' uses the black weight' );
	}
} );
