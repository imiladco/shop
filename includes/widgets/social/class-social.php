<?php
namespace Cnckaran_Core\Widgets\Social;

use Cnckaran_Core\Site\Bind;
use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «شبکه‌های اجتماعی»: کاشی‌های پیام‌رسان در سکشن «کدام قطعه» و
 * دکمه‌های «کانال تلگرام / پیج اینستاگرام» در فوتر.
 */
class Social extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-social';
	}

	public function get_title(): string {
		return esc_html__( 'شبکه‌های اجتماعی', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-social-icons';
	}

	public function get_keywords(): array {
		return [ 'social', 'whatsapp', 'telegram', 'instagram', 'rubika', 'bale', 'واتساپ', 'تلگرام', 'اینستاگرام', 'روبیکا', 'بله', 'شبکه', 'پیام‌رسان', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-social' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c     = Config::from_settings( Bind::social( $this->get_settings_for_display() ) );
			$edit  = $this->is_edit_mode();
			$icons = [];
			$empty = 0;
			foreach ( $c->items as $i => $item ) {
				$custom = is_array( $item['raw']['item_icon'] ?? null ) ? $item['raw']['item_icon'] : [];
				$inner  = Icons::inner( Icons::CUSTOM, $custom, '' );
				$icons[ $i ] = Icons::wrap( '' !== $inner ? $inner : Icons::design( $item['network'] ), 'ck-so__icon', $c->original_colors );
				$empty += (int) ( '' === $item['url'] );
			}

			if ( $empty ) {
				$this->editor_notice( __( 'برای بعضی شبکه‌ها شناسه یا لینک ننوشته‌اید؛ آن‌ها روی سایت نمایش داده نمی‌شوند.', 'cnckaran-core' ) );
			}
			echo Renderer::render( $c, $icons, $edit ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
