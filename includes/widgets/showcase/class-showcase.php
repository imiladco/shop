<?php
namespace Cnckaran_Core\Widgets\Showcase;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «معرفی با نشان»: نشان، پنجره‌ای به عکس دستگاه؛ کنار عنوان، متن، دکمه‌ها و مشخصات. */
class Showcase extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-showcase';
	}

	public function get_title(): string {
		return esc_html__( 'معرفی با نشان', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-image-rollover';
	}

	public function get_keywords(): array {
		return [ 'about', 'hero', 'logo', 'درباره ما', 'معرفی', 'نشان', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-showcase' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-showcase' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );
			$photo = $c->photo ? (string) wp_get_attachment_image_url( $c->photo, 'full' ) : '';
			$links = [];
			foreach ( $c->buttons as $key => $button ) {
				$links[ $key ] = $this->link_attrs( 'ck_sw_' . $key, $button['link'] );
			}
			echo Renderer::render( $c, 'ck-sw-' . $this->get_id(), $photo, $links ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
