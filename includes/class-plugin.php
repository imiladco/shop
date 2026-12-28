<?php
namespace Cnckaran_Core;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * نقطهٔ شروع افزونه. فقط سیم‌کشی می‌کند؛ منطق در کلاس‌های تخصصی است.
 */
final class Plugin {

	/** @var self|null */
	private static $instance = null;

	/** @var string[] */
	private $errors = [];

	public static function boot(): void {
		if ( null === self::$instance ) {
			self::$instance = new self();
		}
	}

	public static function instance(): ?self {
		return self::$instance;
	}

	private function __construct() {
		// ترجمه روی init؛ زودتر از آن، وردپرس ۶.۷+ نوتیس just-in-time می‌دهد
		add_action( 'init', [ $this, 'load_textdomain' ] );

		$this->errors = Requirements::core_errors();

		if ( $this->errors ) {
			add_action( 'admin_notices', [ $this, 'render_errors' ] );
			return;
		}

		( new Assets() )->hook();
		( new Widgets_Manager() )->hook();
		Site\Page::hook();
		Products\Proforma::hook();
		Products\Live_Price::hook();
		Products\Buy_Box::hook();
		Widgets\Product_Slider\Rest::hook();
		Widgets\Stock\Rest::hook();
		Widgets\Site_Header\Search::hook();
		Widgets\Product_Slider\Listing_Styles::hook();
		add_action( 'init', [ self::class, 'refresh_css' ], 99 );
	}

	/** CSS ساختهٔ المنتور انتخابگرهای ویجت‌ها را در خود دارد؛ با هر نسخهٔ تازه یک بار از نو ساخته شود */
	public static function refresh_css(): void {
		if ( CNCKARAN_CORE_VERSION === get_option( 'cnckaran_core_version' ) ) {
			return;
		}
		update_option( 'cnckaran_core_version', CNCKARAN_CORE_VERSION );
		$files = \Elementor\Plugin::$instance->files_manager ?? null;
		if ( $files && method_exists( $files, 'clear_cache' ) ) {
			$files->clear_cache();
		}
	}

	public function load_textdomain(): void {
		load_plugin_textdomain( 'cnckaran-core', false, dirname( plugin_basename( CNCKARAN_CORE_FILE ) ) . '/languages' );
	}

	public function render_errors(): void {
		if ( ! current_user_can( 'activate_plugins' ) ) {
			return;
		}

		foreach ( $this->errors as $error ) {
			printf( '<div class="notice notice-warning"><p>%s</p></div>', esc_html( $error ) );
		}
	}
}
