<?php
namespace Cnckaran_Core\Widgets\Intro;

use Cnckaran_Core\Widgets\Widget_Base;
use Cnckaran_Core\Site\Store;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «سربرگ با قطعه»: عنوان برگه کنار قطعه‌ای که نیمی نقشه و نیمی جسم واقعی است. */
class Intro extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-intro';
	}

	public function get_title(): string {
		return esc_html__( 'سربرگ با قطعه', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-header';
	}

	public function get_keywords(): array {
		return [ 'hero', 'contact', 'faq', 'terms', 'سربرگ', 'تماس با ما', 'سوالات', 'قوانین', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-intro' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-intro' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c     = Config::from_settings( $this->get_settings_for_display() );
			$links = [];
			foreach ( $c->buttons as $key => $button ) {
				$links[ $key ] = $this->link_attrs( 'ck_in_' . $key, $button['link'] );
			}
			if ( 'contact' === $c->kind && ! Store::rows( 'phones' ) ) {
				$this->editor_notice( __( 'هنوز شماره‌ای در «تنظیمات سایت» ننوشته‌اید.', 'cnckaran-core' ) );
			}
			$site = [ 'phones' => Store::rows( 'phones' ), 'chats' => Store::rows( 'chats' ), 'hours' => array_filter( Store::hours_minutes() ) ? Store::hours_minutes() : [] ];
			echo Renderer::render( $c, 'ck-in-' . $this->get_id(), $links, $site ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
