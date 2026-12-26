<?php
namespace Cnckaran_Core\Widgets\Trust;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «آیتم‌های خرید مطمئن»: زمان ارسال، روش ارسال، ضمانت، پشتیبانی. */
class Trust extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Item_Icon;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-trust';
	}

	public function get_title(): string {
		return esc_html__( 'آیتم‌های خرید مطمئن', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-info-box';
	}

	public function get_keywords(): array {
		return [ 'trust', 'features', 'icon box', 'guarantee', 'خرید مطمئن', 'ضمانت', 'ارسال', 'ویژگی', 'پشتیبانی', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-trust' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-trust' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c     = Config::from_settings( $this->get_settings_for_display() );
			$parts = [];
			foreach ( $c->items as $i => $item ) {
				$link        = is_array( $item['raw']['button_link'] ?? null ) ? $item['raw']['button_link'] : [];
				$parts[ $i ] = [
					'icon'        => self::item_icon( $item['raw'], 'item_icon', 'ck-tr__icon' ),
					'button_icon' => self::item_icon( $item['raw'], 'button_icon', 'ck-tr__button-icon' ),
					'attrs'       => $this->link_attrs( 'ck_tr_button_' . $i, $link ),
				];
			}

			if ( ! $c->items ) {
				$this->editor_notice( __( 'هنوز آیتمی ندارد.', 'cnckaran-core' ) );
			}
			echo Renderer::render( $c, $parts ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
