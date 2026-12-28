<?php
namespace Cnckaran_Core\Widgets\Starts;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «راه‌های شروع»: چند کار با نقاشی: استعلام، سفارش ساخت، پیگیری. */
class Starts extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-starts';
	}

	public function get_title(): string {
		return esc_html__( 'راه‌های شروع', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-info-box';
	}

	public function get_keywords(): array {
		return [ 'actions', 'quote', 'استعلام', 'سفارش ساخت', 'پیگیری', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-starts' ];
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
				$parts[ $i ] = [
					'attrs' => $this->link_attrs( 'ck_gt_' . $i, $item['link'] ),
					'image' => $item['image'] ? (string) wp_get_attachment_image( $item['image'], 'medium', false, [ 'loading' => 'lazy' ] ) : '',
				];
			}
			echo Renderer::render( $c, $parts, 'ck-gt-' . $this->get_id() ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
