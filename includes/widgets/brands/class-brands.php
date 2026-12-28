<?php
namespace Cnckaran_Core\Widgets\Brands;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «برندها»: لوگوی برندهای سازگار؛ شبکه روی دسکتاپ، دو ردیف کشیدنی روی موبایل. */
class Brands extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Skeleton_Controls;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-brands';
	}

	public function get_title(): string {
		return esc_html__( 'برندها', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-gallery-grid';
	}

	public function get_keywords(): array {
		return [ 'brands', 'logos', 'makers', 'gallery', 'برند', 'لوگو', 'سازنده', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-brands' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-brands' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c     = Config::from_settings( $this->get_settings_for_display() );
			$items = Source::items( $c );
			$links = [];
			foreach ( $items as $i => $item ) {
				$links[ $i ] = $this->link_attrs( 'ck_br_link_' . $i, $item['link'] );
			}

			if ( ! $items ) {
				$this->editor_notice( __( 'برندی برای نمایش نیست.', 'cnckaran-core' ) );
			}
			echo Renderer::render( $c, $items, $links, $this->is_edit_mode(), Fits::find( $c, $items ), $this->link_attrs( 'ck_br_ask', $c->ask_link ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
