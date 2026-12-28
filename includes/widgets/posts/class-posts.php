<?php
namespace Cnckaran_Core\Widgets\Posts;

use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «مطالب بلاگ»: فهرست مطلب‌ها کنار عکسِ مطلبِ باز. */
class Posts extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Item_Icon;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-posts';
	}

	public function get_title(): string {
		return esc_html__( 'مطالب بلاگ', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-post-list';
	}

	public function get_keywords(): array {
		return [ 'posts', 'blog', 'news', 'بلاگ', 'مقاله', 'مطلب', 'نوشته', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-post-list' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-posts' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c     = Config::from_settings( $this->get_settings_for_display() );
			$items = [];
			foreach ( Source::posts( $c ) as $post ) {
				$item         = Source::item( $post );
				$icon         = isset( $c->icons[ $item['category_id'] ] ) ? self::item_icon( $c->icons[ $item['category_id'] ], 'category_icon', '' ) : '';
				$item['sign'] = '' !== $icon ? $icon : Icons::wrap( Icons::design( 'read' ), '' );
				$items[]      = $item;
			}
			if ( ! $items ) {
				$this->editor_notice( __( 'هنوز مطلبی منتشر نشده؛ این بخش در سایت پنهان است.', 'cnckaran-core' ) );
			}
			echo Renderer::render( $c, $items ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
