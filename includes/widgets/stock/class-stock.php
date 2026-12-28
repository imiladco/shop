<?php
namespace Cnckaran_Core\Widgets\Stock;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «استوک وارداتی»: قطعه‌های دست‌دوم، با زبانهٔ کشورها. */
class Stock extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Item_Icon;
	use \Cnckaran_Core\Support\Skeleton_Controls;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-stock';
	}

	public function get_title(): string {
		return esc_html__( 'سکشن استوک وارداتی', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-products';
	}

	public function get_keywords(): array {
		return [ 'stock', 'used', 'products', 'استوک', 'وارداتی', 'دست‌دوم', 'کشور', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-stock' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-stock' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$s     = $this->get_settings_for_display();
			$c     = Config::from_settings( $s );
			$items = Parts::items( $c );
			if ( ! $items ) {
				$this->editor_notice( __( 'محصولی با این شرط‌ها پیدا نشد؛ سکشن در سایت پنهان است.', 'cnckaran-core' ) );
			}
			echo Renderer::render( $c, $items, [ // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
				'icon'        => self::item_icon( $s, 'head_icon', 'ck-lt__icon' ),
				'button_icon' => self::item_icon( $s, 'button_icon', 'ck-lt__all-icon' ),
				'button'      => $this->link_attrs( 'ck_lt_button', $c->button_link ),
			], $items ? Parts::lands( $c ) : [ 'total' => 0, 'lands' => [] ], [ 'rest' => Rest::url(), 'post' => $this->document_id(), 'element' => $this->get_id() ] );
		} );
	}
}
