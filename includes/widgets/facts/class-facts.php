<?php
namespace Cnckaran_Core\Widgets\Facts;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «مشخصه‌ها»: چند مقدار مهم کنار هم، با عنوان و دو دکمه؛ دکمهٔ دوم می‌تواند متنی را کپی کند. */
class Facts extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-facts';
	}

	public function get_title(): string {
		return esc_html__( 'مشخصه‌ها', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-columns';
	}

	public function get_keywords(): array {
		return [ 'facts', 'address', 'مشخصات', 'نشانی', 'خلاصه', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-facts' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-copy' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c     = Config::from_settings( $this->get_settings_for_display() );
			$links = $rows = [];
			foreach ( $c->buttons as $key => $button ) {
				$links[ $key ] = $this->link_attrs( 'ck_fc_' . $key, $button['link'] );
			}
			foreach ( $c->items as $i => $item ) {
				$rows[ $i ] = $this->link_attrs( 'ck_fc_item_' . $i, $item['link'] );
			}
			echo Renderer::render( $c, $links, $rows ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
