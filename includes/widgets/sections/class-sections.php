<?php
namespace Cnckaran_Core\Widgets\Sections;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «پرسش‌ها و بندها»: سوالات متداولِ بازشو، یا سندی با بندهای شماره‌دار و فهرست. */
class Sections extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-sections';
	}

	public function get_title(): string {
		return esc_html__( 'پرسش‌ها و بندها', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-help-o';
	}

	public function get_keywords(): array {
		return [ 'faq', 'accordion', 'terms', 'privacy', 'سوالات متداول', 'قوانین', 'حریم خصوصی', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-sections' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-sections' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );
			echo Renderer::render( $c, 'ck-qa-' . $this->get_id(), $this->link_attrs( 'ck_qa_more', $c->more_link ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
