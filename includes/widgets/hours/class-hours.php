<?php
namespace Cnckaran_Core\Widgets\Hours;

use Cnckaran_Core\Widgets\Widget_Base;
use Cnckaran_Core\Site\Store;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «ساعت کاری»: هفت روز هفته از تنظیمات سایت، با نشانهٔ همین لحظه. */
class Hours extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-hours';
	}

	public function get_title(): string {
		return esc_html__( 'ساعت کاری', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-clock-o';
	}

	public function get_keywords(): array {
		return [ 'hours', 'contact', 'ساعت', 'روزهای کاری', 'تماس', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-hours' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-hours' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );
			if ( ! array_filter( Store::hours_minutes() ) ) {
				$this->editor_notice( __( 'ساعت کاری را در «تنظیمات سایت» بنویسید؛ تا آن وقت این بخش روی سایت نمی‌آید.', 'cnckaran-core' ) );
			}
			echo Renderer::render( $c, Store::all()['hours'], Store::hours_minutes() ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
