<?php
namespace Cnckaran_Core\Widgets\Icon_Header;

use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «سربرگ آیکون»: یک ویجت، پنج ظاهر.
 *
 * سربرگ «استوک وارداتی»، تیتر دوسطری سکشن «کدام قطعه»، شماره‌های تماس و
 * دکمه‌های «کانال تلگرام / پیج اینستاگرام» همه آیکون + عنوان + توضیح + لینک
 * هستند و فقط چیدمانشان فرق دارد.
 */
class Icon_Header extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Widgets\Header\Content_Controls;
	use \Cnckaran_Core\Widgets\Header\Style_Controls;
	use Look_Controls;

	public function get_name(): string {
		return 'cnckaran-icon-header';
	}

	public function get_title(): string {
		return esc_html__( 'سربرگ آیکون', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-icon-box';
	}

	public function get_keywords(): array {
		return [ 'heading', 'icon', 'box', 'button', 'phone', 'سربرگ', 'عنوان', 'آیکون', 'تیتر', 'تلفن', 'استوک', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-section-header', 'cnckaran-icon-header' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-icon-header' ];
	}

	protected function register_controls(): void {
		$this->register_look_content();
		$this->register_look_style();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );

			if ( $c->is_box() && ! $c->box_link ) {
				$this->editor_notice( __( 'لینک خالی است؛ این دکمه فعلاً به جایی نمی‌رود.', 'cnckaran-core' ) );
			}

			$icons = [
				'icon'      => Icons::wrap( Icons::inner( $c->icon_type, $c->icon, $c->icon_design ), 'ck-sh__icon', $c->original_colors ),
				'link_icon' => Icons::wrap( Icons::inner( $c->link_icon_type, $c->link_icon, 'chevron-left' ), 'ck-sh__link-icon', $c->original_colors ),
			];

			echo Renderer::render( $c, $icons, $this->link_attrs( 'ck_sh_link', $c->is_box() ? $c->box_link : $c->link ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
