<?php
namespace Cnckaran_Core\Widgets\Hero;

use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «اسلایدر هیرو»: قطعهٔ آبی که در گوشهٔ عکس جا می‌افتد و از اسلایدی به
 * اسلاید بعد شکل عوض می‌کند.
 *
 *   تنظیمات → Config → Renderer → hero.js (هندسهٔ قطعه، تغییر شکل، پخش)
 */
class Hero extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Item_Icon;
	use \Cnckaran_Core\Support\Skeleton_Controls;
	use Content_Controls;
	use Style_Controls;

	public function get_name(): string {
		return 'cnckaran-hero';
	}

	public function get_title(): string {
		return esc_html__( 'اسلایدر هیرو', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-slider-full-screen';
	}

	public function get_keywords(): array {
		return [ 'hero', 'slider', 'banner', 'slides', 'هیرو', 'اسلایدر', 'بنر', 'اسلاید', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-hero' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-hero' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );
			if ( ! $c->slides ) {
				$this->editor_notice( __( 'اسلایدی تعریف نشده؛ از «اسلایدها» اضافه کنید.', 'cnckaran-core' ) );
				return;
			}

			$images = [];
			$links  = [];
			$first  = true;
			$need   = false;
			foreach ( $c->slides as $i => $slide ) {
				$images[ $i ] = $this->image( $c, $slide, $first );
				$first        = $first && '' === $images[ $i ];
				$need         = $need || ( '' === $images[ $i ] && 'plate' !== $slide['form'] );
				$links[ $i ]  = [];
				foreach ( $slide['buttons'] as $kind => $button ) {
					$links[ $i ][ $kind ] = $this->link_attrs( 'ck_he_' . $kind . '_' . $i, $button['link'] );
				}
			}

			$list = [];
			foreach ( $c->list as $i => $item ) {
				$list[ $i ] = [
					'icon'  => self::item_icon( $item['raw'], 'list_icon', 'ck-he__way-icon' ),
					'attrs' => $this->link_attrs( 'ck_he_list_' . $i, is_array( $item['raw']['list_link'] ?? null ) ? $item['raw']['list_link'] : [] ),
				];
			}

			if ( $need ) {
				$this->editor_notice( __( 'بعضی اسلایدها هنوز عکس ندارند؛ در «اسلایدها» عکس هرکدام را انتخاب کنید (عرض پیشنهادی ۱۵۰۰ پیکسل یا بیشتر).', 'cnckaran-core' ) );
			}

			$icon = Icons::wrap( Icons::inner( $c->button_icon_type, $c->button_icon, 'arrow-left' ), 'ck-he__button-icon' );
			echo Renderer::render( $c, $images, $links, $list, $icon, 'ck-he-' . $this->get_id(), $this->is_edit_mode() ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}

	/** عکس اول بزرگ‌ترین عنصر صفحه است (LCP): فوری و با اولویت بالا؛ بقیه پس از آن */
	private function image( Config $c, array $slide, bool $first ): string {
		$attrs = [
			'class'         => 'ck-he__img skip-lazy' . ( $first ? ' is-on' : '' ),
			'alt'           => '',
			'loading'       => $first ? 'eager' : 'lazy',
			'fetchpriority' => $first ? 'high' : 'low',
			'decoding'      => $first ? 'sync' : 'async',
			'data-no-lazy'  => '1',
			'style'         => 'object-position:' . $slide['position'],
			// روی موبایل قاب بلند است و عکس افقی، پس عکس پهن‌تر از صفحه لازم است
			'sizes'         => '(max-width: 640px) 860px, (max-width: 1280px) 100vw, 1280px',
		];

		if ( $slide['image'] ) {
			$html = (string) wp_get_attachment_image( $slide['image'], $c->image_size, false, $attrs );
			if ( '' !== $html ) {
				return $html;
			}
		}
		if ( '' === $slide['image_url'] ) {
			return '';
		}

		unset( $attrs['sizes'] );
		$html = '<img src="' . esc_url( $slide['image_url'] ) . '"';
		foreach ( $attrs as $name => $value ) {
			$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}

		return $html . '>';
	}
}
