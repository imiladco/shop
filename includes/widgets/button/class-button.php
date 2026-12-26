<?php
namespace Cnckaran_Core\Widgets\Button;

use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Widgets\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ویجت «دکمه»: دکمه‌های طرح (سفید، شیشه‌ای، آبی). در اسلایدهای هیرو از پیش هست و همه‌جا کار می‌کند. */
class Button extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;

	public function get_name(): string {
		return 'cnckaran-button';
	}

	public function get_title(): string {
		return esc_html__( 'دکمه', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-button';
	}

	public function get_keywords(): array {
		return [ 'button', 'link', 'cta', 'دکمه', 'لینک', 'هیرو', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-button' ];
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_button', [ 'label' => esc_html__( 'دکمه', 'cnckaran-core' ) ] );
		$this->add_control( 'look', [
			'label'   => esc_html__( 'ظاهر', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => Config::SOLID,
			'options' => [
				Config::SOLID => esc_html__( 'سفید (روی زمینهٔ تیره)', 'cnckaran-core' ),
				Config::GHOST => esc_html__( 'شیشه‌ای (روی زمینهٔ تیره)', 'cnckaran-core' ),
				Config::BRAND => esc_html__( 'آبی (روی زمینهٔ روشن)', 'cnckaran-core' ),
				Config::OUTLINE => esc_html__( 'سفید با خط دور (روی زمینهٔ روشن)', 'cnckaran-core' ),
			],
		] );
		$this->add_control( 'text', [ 'label' => esc_html__( 'متن', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'مشاهدهٔ قطعات', 'cnckaran-core' ), 'label_block' => true, 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'icon_type', [
			'label'   => esc_html__( 'آیکون', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'none',
			'options' => [
				'none'   => esc_html__( 'بدون آیکون', 'cnckaran-core' ),
				'design' => esc_html__( 'آیکون‌های طرح', 'cnckaran-core' ),
				'custom' => esc_html__( 'انتخاب از کتابخانه / آپلود SVG', 'cnckaran-core' ),
			],
		] );
		$this->add_control( 'icon_design', [ 'label' => esc_html__( 'آیکون طرح', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'arrow-left', 'options' => Icons::options(), 'condition' => [ 'icon_type' => 'design' ] ] );
		$this->add_control( 'icon', [ 'label' => esc_html__( 'انتخاب آیکون', 'cnckaran-core' ), 'type' => Controls_Manager::ICONS, 'skin' => 'inline', 'condition' => [ 'icon_type' => 'custom' ] ] );
		$this->add_control( 'icon_position', [
			'label'     => esc_html__( 'جای آیکون', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'after',
			'options'   => [
				'after'  => esc_html__( 'بعد از متن', 'cnckaran-core' ),
				'before' => esc_html__( 'قبل از متن', 'cnckaran-core' ),
			],
			'condition' => [ 'icon_type!' => 'none' ],
		] );
		$this->end_controls_section();

		$box = '{{WRAPPER}} .ck-bt .ck-bt__box';
		$px  = [ 'size_units' => [ 'px' ] ];
		$this->style_section( 'section_style_button', esc_html__( 'دکمه', 'cnckaran-core' ) );
		$this->kit_typography( 'typography', $box );
		$this->kit_size( 'height', esc_html__( 'ارتفاع', 'cnckaran-core' ), $box, 'min-height: {{SIZE}}px;', [ 30, 90 ], $px );
		$this->kit_padding( 'box_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $box );
		$this->kit_radius( 'box_radius', $box );
		$this->kit_size( 'icon_size', esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), $box . ' .ck-bt__icon', 'font-size: {{SIZE}}px;', [ 8, 50 ], $px );
		$this->kit_size( 'icon_gap', esc_html__( 'فاصلهٔ آیکون', 'cnckaran-core' ), $box, 'gap: {{SIZE}}px;', [ 0, 40 ], $px );
		$build = function ( string $selector ): callable {
			return function ( string $suffix ) use ( $selector ) {
				$this->kit_color( 'color' . $suffix, esc_html__( 'رنگ متن', 'cnckaran-core' ), $selector );
				$this->kit_background( 'bg' . $suffix, $selector );
				$this->kit_color( 'ring' . $suffix, esc_html__( 'رنگ خط دور', 'cnckaran-core' ), $selector, '--ck-bt-ring: {{VALUE}};' );
			};
		};
		$this->kit_states( 'button_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( $box ) ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( $box . ':hover' ) ],
		] );
		$this->end_controls_section();
	}

	protected function render(): void {
		$this->guard( function () {
			$c    = Config::from_settings( $this->get_settings_for_display() );
			$icon = Icons::wrap( Icons::inner( $c->icon_type, $c->icon, $c->icon_design ), 'ck-bt__icon' );

			echo Renderer::render( $c, $icon, $this->link_attrs( 'ck_bt_link', $c->link ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
