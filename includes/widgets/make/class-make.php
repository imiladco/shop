<?php
namespace Cnckaran_Core\Widgets\Make;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «ساخت قطعهٔ سفارشی»: پیشنهاد ساخت، کنار آنچه مشتری در دست دارد. */
class Make extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Item_Icon;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-make';
	}

	public function get_title(): string {
		return esc_html__( 'سکشن ساخت سفارشی', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-call-to-action';
	}

	public function get_keywords(): array {
		return [ 'custom', 'make', 'order', 'ساخت', 'سفارشی', 'نقشه', 'سفارش', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-make' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-make' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$s     = $this->get_settings_for_display();
			$c     = Config::from_settings( $s );
			$parts = [ 'key' => self::item_icon( $s, 'key_icon', 'ck-ma__key' ), 'buttons' => [], 'rows' => [] ];
			foreach ( $c->buttons as $key => $button ) {
				$parts['buttons'][ $key ] = [
					'icon'  => self::item_icon( $s, $key . '_icon', 'ck-ma__button-icon' ),
					'attrs' => $this->link_attrs( 'ck_ma_' . $key, $button['link'] ),
				];
			}
			foreach ( $c->rows as $i => $row ) {
				$parts['rows'][ $i ] = [
					'attrs' => $this->link_attrs( 'ck_ma_row_' . $i, $row['link'] ),
					'image' => $row['image'] ? (string) wp_get_attachment_image( $row['image'], 'medium', false, [ 'alt' => '', 'loading' => 'lazy' ] ) : '',
				];
			}
			echo Renderer::render( $c, $parts, 'ck-ma-' . $this->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
