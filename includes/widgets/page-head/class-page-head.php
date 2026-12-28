<?php
namespace Cnckaran_Core\Widgets\Page_Head;

use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «سربرگ برگه»: عنوان برگه روی قطعهٔ آبی، کنار فهرست برگه‌های هم‌خانواده یا یک عکس. */
class Page_Head extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Item_Icon;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-page-head';
	}

	public function get_title(): string {
		return esc_html__( 'سربرگ برگه', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-archive-title';
	}

	public function get_keywords(): array {
		return [ 'page', 'title', 'heading', 'برگه', 'سربرگ', 'عنوان', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-page-head' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-page-head' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$s     = $this->get_settings_for_display();
			$c     = Config::from_settings( $s );
			$parts = [
				'key'     => self::item_icon( $s, 'key_icon', 'ck-pg__key' ),
				'image'   => $c->image ? (string) wp_get_attachment_image( $c->image, 'large', false, [ 'class' => 'ck-pg__photo', 'loading' => 'eager' ] ) : '',
				'buttons' => [],
				'links'   => [],
			];
			foreach ( $c->buttons as $key => $button ) {
				$parts['buttons'][ $key ] = [ 'icon' => self::item_icon( $s, $key . '_icon', 'ck-pg__button-icon' ), 'attrs' => $this->link_attrs( 'ck_pg_' . $key, $button['link'] ) ];
			}
			foreach ( $c->links as $i => $link ) {
				$parts['links'][ $i ] = [ 'icon' => self::item_icon( $link['item'], 'link_icon', 'ck-pg__link-icon' ), 'attrs' => $this->link_attrs( 'ck_pg_link_' . $i, $link['link'] ) ];
			}
			echo Renderer::render( $c, $parts, (string) get_permalink( get_queried_object_id() ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
