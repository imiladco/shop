<?php
namespace Cnckaran_Core\Widgets\Blueprint;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «رویکرد با نقشه»: قطعه‌ای که نیمی نقشه و نیمی فلز است، کنار تیتر و نکته‌ها. */
class Blueprint extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-blueprint';
	}

	public function get_title(): string {
		return esc_html__( 'رویکرد با نقشه', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-pencil';
	}

	public function get_keywords(): array {
		return [ 'about', 'approach', 'drawing', 'رویکرد', 'نقشه', 'درباره ما', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-blueprint' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-blueprint' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );
			$photo = $c->photo ? (string) wp_get_attachment_image_url( $c->photo, 'full' ) : '';
			echo Renderer::render( $c, 'ck-bp-' . $this->get_id(), $photo ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
