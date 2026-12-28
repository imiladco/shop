<?php
namespace Cnckaran_Core;

use Cnckaran_Core\Support\Responsive;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ثبت (نه صف‌کردن) دارایی‌ها. هر ویجت با get_style_depends و
 * get_script_depends اعلام می‌کند چه می‌خواهد و المنتور فقط در صفحه‌ای
 * که آن ویجت هست صفشان می‌کند.
 */
final class Assets {

	/** پایهٔ مشترک (آیکون، راهنمای ویرایشگر)؛ همهٔ استایل‌های ویجت به آن وابسته‌اند */
	private const COMMON = 'cnckaran-common';

	/** هندل => مسیر نسبی */
	private const STYLES = [
		'cnckaran-section-header' => 'assets/css/widgets/section-header.css',
		'cnckaran-product-slider' => 'assets/css/widgets/product-slider.css',
		'cnckaran-icon-header'    => 'assets/css/widgets/icon-header.css',
		'cnckaran-hero'           => 'assets/css/widgets/hero.css',
		'cnckaran-hero-title'     => 'assets/css/widgets/hero-title.css',
		'cnckaran-button'         => 'assets/css/widgets/button.css',
		'cnckaran-ways'           => 'assets/css/widgets/ways.css',
		'cnckaran-trust'          => 'assets/css/widgets/trust.css',
		'cnckaran-brands'         => 'assets/css/widgets/brands.css',
		'cnckaran-joint'          => 'assets/css/widgets/joint.css',
		'cnckaran-stock'          => 'assets/css/widgets/stock.css',
		'cnckaran-make'           => 'assets/css/widgets/make.css',
		'cnckaran-post-list'      => 'assets/css/widgets/post-list.css', // نه cnckaran-posts؛ پوسته استایل بلاگ را با همان نام دارد
		'cnckaran-page-head'      => 'assets/css/widgets/page-head.css',
		'cnckaran-sections'       => 'assets/css/widgets/sections.css',
		'cnckaran-showcase'        => 'assets/css/widgets/showcase.css',
		'cnckaran-assembly'        => 'assets/css/widgets/assembly.css',
		'cnckaran-blueprint'       => 'assets/css/widgets/blueprint.css',
		'cnckaran-intro'          => 'assets/css/widgets/intro.css',
		'cnckaran-facts'          => 'assets/css/widgets/facts.css',
		'cnckaran-hours'          => 'assets/css/widgets/hours.css',
		'cnckaran-starts'         => 'assets/css/widgets/starts.css',
		'cnckaran-logo'           => 'assets/css/widgets/logo.css',
		'cnckaran-identity'       => 'assets/css/widgets/identity.css',
		'cnckaran-social'         => 'assets/css/widgets/social.css',
		'cnckaran-links'          => 'assets/css/widgets/links.css',
		'cnckaran-site-header'    => 'assets/css/widgets/site-header.css',
		'cnckaran-quote'          => 'assets/css/widgets/quote.css',
		'cnckaran-craft'          => 'assets/css/widgets/craft.css',
	];

	/**
	 * استایل‌هایی که فقط زیر مرز یک دستگاه لازم‌اند (name.mobile.css). مرز از
	 * تنظیمات المنتور می‌آید، نه عدد ثابت؛ پس اگر سایت موبایل را از ۱۲۰۰
	 * شروع کند، ویجت‌ها هم همان‌جا عوض می‌شوند.
	 */
	private const DEVICE_STYLES = [
		'desktop' => [ 'site-header', 'quote', 'craft', 'post-list' ], // بالاتر از مرز موبایل
		'tablet' => [ 'trust', 'brands' ],
		'mobile' => [ 'section-header', 'product-slider', 'icon-header', 'trust', 'brands', 'stock', 'make', 'post-list', 'page-head', 'sections', 'showcase', 'assembly', 'blueprint', 'intro', 'facts', 'hours', 'starts', 'joint', 'identity', 'social', 'links', 'site-header', 'quote', 'craft' ],
	];

	/** استایلی که روی استایل ویجت دیگری سوار است و باید بعد از آن بیاید */
	private const STYLE_DEPS = [
		'cnckaran-icon-header' => [ 'cnckaran-section-header' ],
		'cnckaran-site-header' => [ 'cnckaran-logo' ],
		'cnckaran-quote'       => [ 'cnckaran-site-header' ],
		'cnckaran-craft'       => [ 'cnckaran-quote' ],
	];

	/** هندل => [مسیر نسبی, وابستگی‌ها] */
	private const SCRIPTS = [
		'cnckaran-section-header' => [ 'assets/js/widgets/section-header.js', [] ],
		'cnckaran-product-slider' => [ 'assets/js/widgets/product-slider.js', [] ],
		'cnckaran-icon-header'    => [ 'assets/js/widgets/icon-header.js', [] ],
		'cnckaran-shape'          => [ 'assets/js/shape.js', [] ],
		'cnckaran-hero'           => [ 'assets/js/widgets/hero.js', [ 'cnckaran-shape' ] ],
		'cnckaran-trust'          => [ 'assets/js/widgets/trust.js', [ 'cnckaran-shape' ] ],
		'cnckaran-brands'         => [ 'assets/js/widgets/brands.js', [ 'cnckaran-shape' ] ],
		'cnckaran-stock'          => [ 'assets/js/widgets/stock.js', [ 'cnckaran-shape' ] ],
		'cnckaran-make'           => [ 'assets/js/widgets/make.js', [ 'cnckaran-shape' ] ],
		'cnckaran-posts'          => [ 'assets/js/widgets/posts.js', [ 'cnckaran-shape' ] ],
		'cnckaran-page-head'      => [ 'assets/js/widgets/page-head.js', [ 'cnckaran-shape' ] ],
		'cnckaran-sections'       => [ 'assets/js/widgets/sections.js', [ 'cnckaran-shape', 'cnckaran-copy' ] ],
		'cnckaran-showcase'        => [ 'assets/js/widgets/showcase.js', [ 'cnckaran-shape' ] ],
		'cnckaran-assembly'        => [ 'assets/js/widgets/assembly.js', [ 'cnckaran-shape' ] ],
		'cnckaran-blueprint'       => [ 'assets/js/widgets/blueprint.js', [ 'cnckaran-cut' ] ],
		'cnckaran-cut'            => [ 'assets/js/cut.js', [ 'cnckaran-shape' ] ],
		'cnckaran-clock'          => [ 'assets/js/clock.js', [] ],
		'cnckaran-copy'           => [ 'assets/js/copy.js', [] ],
		'cnckaran-intro'          => [ 'assets/js/widgets/intro.js', [ 'cnckaran-cut', 'cnckaran-clock', 'cnckaran-copy' ] ],
		'cnckaran-hours'          => [ 'assets/js/widgets/hours.js', [ 'cnckaran-shape', 'cnckaran-clock' ] ],
		'cnckaran-joint'          => [ 'assets/js/widgets/joint.js', [ 'cnckaran-shape' ] ],
		'cnckaran-identity'       => [ 'assets/js/widgets/identity.js', [ 'cnckaran-shape' ] ],
		'cnckaran-links'          => [ 'assets/js/widgets/links.js', [] ],
		'cnckaran-site-header'    => [ 'assets/js/widgets/site-header.js', [ 'cnckaran-shape', 'cnckaran-quote', 'cnckaran-craft' ] ],
		'cnckaran-pair'           => [ 'assets/js/widgets/pair.js', [ 'cnckaran-shape' ] ],
		'cnckaran-quote'          => [ 'assets/js/widgets/quote.js', [ 'cnckaran-pair' ] ],
		'cnckaran-sketch'         => [ 'assets/js/widgets/sketch.js', [] ],
		'cnckaran-qr'             => [ 'assets/js/widgets/qr.js', [] ],
		'cnckaran-craft'          => [ 'assets/js/widgets/craft.js', [ 'cnckaran-pair', 'cnckaran-sketch', 'cnckaran-qr' ] ],
	];

	public function hook(): void {
		add_action( 'elementor/frontend/after_register_styles', [ $this, 'register_styles' ] );
		add_action( 'elementor/frontend/after_register_scripts', [ $this, 'register_scripts' ] );
		// بعد از nested-elements المنتور
		add_action( 'elementor/editor/before_enqueue_scripts', [ $this, 'editor_scripts' ], 20 );
		add_action( 'wp_head', [ self::class, 'noscript' ], 99 );
	}

	/** بدون جاوااسکریپت هیچ‌چیز «آماده» نمی‌شود؛ اسکلتون نباید محتوا را بپوشاند */
	public static function noscript(): void {
		if ( is_admin() ) {
			return;
		}
		echo '<noscript><style>.ck-ps__skeleton{display:none!important}.ck-ps__viewport{opacity:1!important}.ck-sh--sk [class*="ck-sh__"]::after{display:none!important}.ck-id__fold{grid-template-rows:1fr!important}.ck-id__fold>div{visibility:visible!important}.ck-id__more{display:none!important}</style></noscript>' . "\n";
	}

	public function register_styles(): void {
		wp_register_style( self::COMMON, CNCKARAN_CORE_URL . 'assets/css/common.css', [], self::version( 'assets/css/common.css' ) );

		$devices = Responsive::devices();

		foreach ( self::STYLES as $handle => $path ) {
			$deps  = array_merge( [ self::COMMON ], self::STYLE_DEPS[ $handle ] ?? [] );
			$parts = self::device_parts( substr( $handle, strlen( 'cnckaran-' ) ), $devices );

			if ( ! $parts ) {
				wp_register_style( $handle, CNCKARAN_CORE_URL . $path, $deps, self::version( $path ) );
				continue;
			}

			// هندل اصلی فقط گروه است: پایه و بعد دستگاه‌ها، از بزرگ به کوچک
			$previous = $handle . '-base';
			wp_register_style( $previous, CNCKARAN_CORE_URL . $path, $deps, self::version( $path ) );
			foreach ( $parts as $device => $part ) {
				wp_register_style( $handle . '-' . $device, CNCKARAN_CORE_URL . $part['path'], [ $previous ], self::version( $part['path'] ), $part['media'] );
				$previous = $handle . '-' . $device;
			}
			wp_register_style( $handle, false, [ $previous ], CNCKARAN_CORE_VERSION );
		}
	}

	/**
	 * @param array<string,int|null> $devices خروجی Responsive::devices()
	 * @return array<string,array{path:string,media:string}>
	 */
	public static function device_parts( string $name, array $devices ): array {
		$parts = [];
		foreach ( self::DEVICE_STYLES as $device => $names ) {
			$desktop = 'desktop' === $device;
			$edge    = (int) ( $devices[ $desktop ? 'mobile' : $device ] ?? 0 );
			// تبلتِ خاموش در المنتور یعنی مرزی برایش نیست
			if ( in_array( $name, $names, true ) && $edge ) {
				$parts[ $device ] = [
					'path'  => 'assets/css/widgets/' . $name . '.' . $device . '.css',
					'media' => $desktop ? '(min-width: ' . ( $edge + 1 ) . 'px)' : '(max-width: ' . $edge . 'px)',
				];
			}
		}

		return $parts;
	}

	public function register_scripts(): void {
		foreach ( self::SCRIPTS as $handle => $script ) {
			wp_register_script(
				$handle,
				CNCKARAN_CORE_URL . $script[0],
				$script[1],
				self::version( $script[0] ),
				[ 'in_footer' => true, 'strategy' => 'defer' ]
			);
		}
	}

	public function editor_scripts(): void {
		if ( Requirements::has( 'nested-elements' ) ) {
			wp_enqueue_script( 'cnckaran-editor-nested', CNCKARAN_CORE_URL . 'assets/js/editor/nested.js', [ 'nested-elements', 'jquery' ], self::version( 'assets/js/editor/nested.js' ), true );
		}
	}

	/** در حالت دیباگ، زمان تغییر فایل؛ تا کش مرورگر کد کهنه نگه ندارد */
	private static function version( string $path ): string {
		if ( defined( 'SCRIPT_DEBUG' ) && SCRIPT_DEBUG ) {
			$mtime = @filemtime( CNCKARAN_CORE_PATH . $path ); // phpcs:ignore WordPress.PHP.NoSilencedErrors
			if ( $mtime ) {
				return (string) $mtime;
			}
		}

		return CNCKARAN_CORE_VERSION;
	}
}
