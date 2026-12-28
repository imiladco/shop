<?php
namespace Cnckaran_Core\Widgets\Facts;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های مشخصه‌ها. پیش‌فرض‌های طرح در assets/css/widgets/facts.css. */
trait Controls {

	private function register_content_controls(): void {
		$text = static function ( string $label, string $default = '', string $type = Controls_Manager::TEXT, array $condition = [] ): array {
			return [ 'label' => $label, 'type' => $type, 'default' => $default, 'dynamic' => [ 'active' => true ], 'label_block' => true, 'condition' => $condition ];
		};

		$this->start_controls_section( 'section_items', [ 'label' => esc_html__( 'محتوا', 'cnckaran-core' ) ] );
		$this->add_control( 'title', $text( esc_html__( 'عنوان', 'cnckaran-core' ) ) );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ] ] );
		$this->add_control( 'text', $text( esc_html__( 'توضیح', 'cnckaran-core' ) ) );
		$row = new Repeater();
		$row->add_control( 'item_label', $text( esc_html__( 'نام', 'cnckaran-core' ) ) );
		$row->add_control( 'item_value', $text( esc_html__( 'مقدار', 'cnckaran-core' ) ) );
		$row->add_control( 'item_note', $text( esc_html__( 'توضیح', 'cnckaran-core' ) ) );
		$row->add_control( 'item_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$row->add_control( 'item_accent', [ 'label' => esc_html__( 'مقدار کهربایی', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => '' ] );
		$make = static function ( string $label, string $value, string $note ): array {
			return [ 'item_label' => $label, 'item_value' => $value, 'item_note' => $note ];
		};
		$this->add_control( 'items', [
			'label'       => esc_html__( 'خانه‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ item_label }}}: {{{ item_value }}}',
			'default'     => [
				$make( __( 'ارسال', 'cnckaran-core' ), __( 'تا یک روز کاری', 'cnckaran-core' ), __( 'پس از تسویهٔ فاکتور', 'cnckaran-core' ) ),
				$make( __( 'کالای ایراددار', 'cnckaran-core' ), __( 'تعویض', 'cnckaran-core' ), __( 'نو باشد یا استوک', 'cnckaran-core' ) ),
				$make( __( 'پشتیبانی', 'cnckaran-core' ), __( '۱۰ سال', 'cnckaran-core' ), __( 'تعمیر و تأمین قطعات', 'cnckaran-core' ) ),
			],
		] );
		foreach ( [ 'primary' => esc_html__( 'دکمهٔ اول', 'cnckaran-core' ), 'ghost' => esc_html__( 'دکمهٔ دوم', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_heading( 'heading_' . $key, $label );
			$this->add_control( $key . '_text', $text( esc_html__( 'متن', 'cnckaran-core' ) ) );
			$this->add_control( $key . '_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		}
		$this->add_control( 'ghost_copy', $text( esc_html__( 'متنی که کپی شود', 'cnckaran-core' ), '', Controls_Manager::TEXTAREA ) + [ 'description' => esc_html__( 'اگر پر باشد، دکمهٔ دوم این متن را کپی می‌کند و لینکش کنار می‌رود.', 'cnckaran-core' ) ] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-fc';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		foreach ( [ 'title' => esc_html__( 'رنگ عنوان', 'cnckaran-core' ), 'text' => esc_html__( 'رنگ توضیح', 'cnckaran-core' ), 'label' => esc_html__( 'رنگ نام خانه', 'cnckaran-core' ), 'value' => esc_html__( 'رنگ مقدار', 'cnckaran-core' ), 'note' => esc_html__( 'رنگ توضیح خانه', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_typography( $key . '_typography', $root . ' .ck-fc__' . $key );
			$this->kit_color( $key . '_color', $label, $root . ' .ck-fc__' . $key );
		}
		$this->kit_color( 'accent_color', esc_html__( 'رنگ مقدار کهربایی', 'cnckaran-core' ), $root . ' .is-accent .ck-fc__value' );
		$this->kit_color( 'line_color', esc_html__( 'رنگ خط‌ها', 'cnckaran-core' ), $root, '--ck-line-2: {{VALUE}};' );
		$this->kit_size( 'list_top', esc_html__( 'فاصلهٔ خانه‌ها از خط بالا', 'cnckaran-core' ), $root . ' .ck-fc__list', 'padding-top: {{SIZE}}px;', [ 0, 80 ], $px );
		$this->end_controls_section();

		$button = $root . ' .ck-fc__button';
		$this->style_section( 'section_style_buttons', esc_html__( 'دکمه‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'button_typography', $button );
		$this->kit_radius( 'button_radius', $button );
		$build = function ( string $hover ) use ( $button ): callable {
			return function ( string $suffix ) use ( $button, $hover ) {
				foreach ( [ 'primary' => esc_html__( 'اول', 'cnckaran-core' ), 'ghost' => esc_html__( 'دوم', 'cnckaran-core' ) ] as $key => $label ) {
					$this->kit_color( $key . '_color' . $suffix, $label . ': ' . esc_html__( 'رنگ', 'cnckaran-core' ), $button . '.is-' . $key . $hover );
					$this->kit_color( $key . '_bg' . $suffix, $label . ': ' . esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $button . '.is-' . $key . $hover, 'background-color: {{VALUE}};' );
				}
			};
		};
		$this->kit_states( 'button_states', [ 'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ], 'hover' => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( ':hover' ) ] ] );
		$this->end_controls_section();
	}
}
