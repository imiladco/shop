<?php
namespace Cnckaran_Core\Widgets\Hero_Title;

use Cnckaran_Core\Widgets\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «عنوان هیرو»: عنوان دوسطری که داخل اسلاید با قطعهٔ آبی بزرگ و کوچک
 * می‌شود و اگر از آن بیرون بزند، hero.js کوچکش می‌کند. بیرون از هیرو هم یک
 * عنوان دوسطری معمولی است.
 */
class Hero_Title extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;

	public function get_name(): string {
		return 'cnckaran-hero-title';
	}

	public function get_title(): string {
		return esc_html__( 'عنوان هیرو (دوسطری)', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-t-letter-bold';
	}

	public function get_keywords(): array {
		return [ 'title', 'heading', 'hero', 'عنوان', 'تیتر', 'هیرو', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-hero-title' ];
	}

	protected function register_controls(): void {
		$text = static function ( string $label, string $default ): array {
			return [ 'label' => $label, 'type' => Controls_Manager::TEXT, 'default' => $default, 'label_block' => true, 'dynamic' => [ 'active' => true ] ];
		};

		$this->start_controls_section( 'section_title', [ 'label' => esc_html__( 'عنوان', 'cnckaran-core' ) ] );
		$this->add_control( 'line_1', $text( esc_html__( 'سطر اول (کوچک‌تر)', 'cnckaran-core' ), esc_html__( 'سطر اول،', 'cnckaran-core' ) ) );
		$this->add_control( 'line_2', $text( esc_html__( 'سطر دوم (بزرگ)', 'cnckaran-core' ), esc_html__( 'عنوان اسلاید', 'cnckaran-core' ) ) );
		$this->add_control( 'title_tag', [
			'label'       => esc_html__( 'تگ عنوان', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'h2',
			'options'     => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ],
			'description' => esc_html__( 'در هر صفحه فقط یک H1 بگذارید؛ معمولاً اسلاید اول.', 'cnckaran-core' ),
		] );
		$this->end_controls_section();

		$root = '{{WRAPPER}} .ck-ht.ck-ht';
		$this->style_section( 'section_style_title', esc_html__( 'عنوان', 'cnckaran-core' ) );
		$this->add_responsive_control( 'size', [
			'label'       => esc_html__( 'اندازه', 'cnckaran-core' ),
			'type'        => Controls_Manager::SLIDER,
			'range'       => [ 'px' => [ 'min' => 30, 'max' => 130 ] ],
			'description' => esc_html__( 'اندازه در مقیاس کامل قطعه (پیش‌فرض ۸۴).', 'cnckaran-core' ),
			'selectors'   => [ '{{WRAPPER}}' => '--ck-he-title: {{SIZE}};' ],
		] );
		$this->kit_number( 'ratio', esc_html__( 'نسبت سطر اول به دوم', 'cnckaran-core' ), '{{WRAPPER}}', '--ck-he-line1: {{SIZE}};', [ 0.4, 1, 0.05 ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [ 'name' => 'typography', 'selector' => $root, 'exclude' => [ 'font_size' ] ] );
		$this->kit_color( 'color', esc_html__( 'رنگ', 'cnckaran-core' ), $root );
		$this->kit_color( 'color_1', esc_html__( 'رنگ سطر اول', 'cnckaran-core' ), $root . ':not(.is-single) .ck-ht__line:first-child' );
		$this->end_controls_section();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );
			if ( ! $c->lines ) {
				$this->editor_notice( __( 'متن عنوان خالی است.', 'cnckaran-core' ) );
			}

			echo Renderer::render( $c ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
