<?php
namespace Cnckaran_Core\Widgets\Assembly;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «زمینه‌های فعالیت»: مجموعه‌ای از قطعه‌ها که با اسکرول از هم باز می‌شود. */
class Assembly extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-assembly';
	}

	public function get_title(): string {
		return esc_html__( 'زمینه‌های فعالیت', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-navigation-horizontal';
	}

	public function get_keywords(): array {
		return [ 'services', 'parts', 'assembly', 'خدمات', 'زمینه', 'فعالیت', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-assembly' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-assembly' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );
			$links = [];
			foreach ( $c->items as $i => $item ) {
				$links[ $i ] = $this->link_attrs( 'ck_as_link_' . $i, $item['link'] );
			}
			echo Renderer::render( $c, $links ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
