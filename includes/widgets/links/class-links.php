<?php
namespace Cnckaran_Core\Widgets\Links;

use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Support\Responsive;
use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «فهرست لینک»: «دسترسی سریع» و «دستهٔ محصولات» فوتر. */
class Links extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Item_Icon;
	use Controls;

	public function get_name(): string {
		return 'cnckaran-links';
	}

	public function get_title(): string {
		return esc_html__( 'فهرست لینک', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-editor-list-ul';
	}

	public function get_keywords(): array {
		return [ 'links', 'menu', 'footer', 'categories', 'list', 'فوتر', 'دسترسی سریع', 'دسته محصولات', 'منو', 'لینک', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-links' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-links' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$s     = $this->get_settings_for_display();
			$c     = Config::from_settings( $s );
			$items = Source::items( $c );

			if ( ! $items ) {
				$this->editor_notice( Config::MENU === $c->source ? __( 'منو انتخاب نشده یا خالی است.', 'cnckaran-core' ) : __( 'لینکی برای نمایش نیست.', 'cnckaran-core' ) );
				return;
			}

			$shared = self::item_icon( $s, 'shared_icon', 'ck-ln__icon', $c->original_colors );
			$parts  = [];
			foreach ( $items as $i => $item ) {
				$icon = '';
				if ( Config::MANUAL === $c->source ) {
					$icon = self::item_icon( $item['raw'], 'link_icon', 'ck-ln__icon', $c->original_colors );
				} elseif ( $item['image'] ) {
					$icon = (string) wp_get_attachment_image( $item['image'], 'thumbnail', false, [ 'class' => 'ck-ln__image', 'alt' => '', 'loading' => 'lazy' ] );
				}
				$parts[ $i ] = [
					'icon'  => '' !== $icon ? $icon : $shared,
					'attrs' => $this->link_attrs( 'ck_ln_' . $i, $item['link'] ),
				];
			}

			$devices = Responsive::devices();
			$fold    = 'none' === $c->fold ? 0 : (int) ( $devices[ $c->fold ] ?? 767 );

			echo Renderer::render( $c, $items, $parts, self::item_icon( $s, 'title_icon', 'ck-ln__title-icon', $c->original_colors ), 'ck-ln-' . $this->get_id(), $fold ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
