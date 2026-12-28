<?php
namespace Cnckaran_Core\Widgets\Showcase;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های معرفی با نشان. پیش‌فرض‌های طرح در assets/css/widgets/showcase.css. */
trait Controls {

	private function register_content_controls(): void {
		$text = static function ( string $label, string $default = '', string $type = Controls_Manager::TEXT ): array {
			return [ 'label' => $label, 'type' => $type, 'default' => $default, 'dynamic' => [ 'active' => true ], 'label_block' => true ];
		};

		$this->start_controls_section( 'section_say', [ 'label' => esc_html__( 'متن', 'cnckaran-core' ) ] );
		$this->add_control( 'title', $text( esc_html__( 'عنوان', 'cnckaran-core' ), __( "تخصص در صنعت،\nتعهد به کیفیت", 'cnckaran-core' ), Controls_Manager::TEXTAREA ) );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h1', 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ] ] );
		$this->add_control( 'text', $text( esc_html__( 'توضیح', 'cnckaran-core' ), __( 'مجموعه CNC KARAN با تمرکز بر تأمین، فروش و ساخت تجهیزات و قطعات ماشین‌آلات CNC، همراه صنعتگران و واحدهای تولیدی است.', 'cnckaran-core' ), Controls_Manager::TEXTAREA ) + [ 'description' => esc_html__( 'هر سطر یک بند می‌شود.', 'cnckaran-core' ) ] );
		foreach ( [ 'primary' => [ esc_html__( 'دکمهٔ اول', 'cnckaran-core' ), __( 'مشاهدهٔ قطعات', 'cnckaran-core' ), '/shop/' ], 'ghost' => [ esc_html__( 'دکمهٔ دوم', 'cnckaran-core' ), __( 'تماس با کارشناس', 'cnckaran-core' ), '/contact-us/' ] ] as $key => [ $label, $default, $url ] ) {
			$this->kit_heading( 'heading_' . $key, $label );
			$this->add_control( $key . '_text', $text( esc_html__( 'متن', 'cnckaran-core' ), $default ) );
			$this->add_control( $key . '_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'default' => [ 'url' => $url ] ] );
		}
		$this->end_controls_section();

		$this->start_controls_section( 'section_mark', [ 'label' => esc_html__( 'نشان', 'cnckaran-core' ) ] );
		$this->add_control( 'photo', [ 'label' => esc_html__( 'عکس درون نشان', 'cnckaran-core' ), 'type' => Controls_Manager::MEDIA, 'description' => esc_html__( 'عکس افقی، دست‌کم ۱۵۰۰ پیکسل. بدون عکس، نشان از فولاد ساده است.', 'cnckaran-core' ) ] );
		$this->add_control( 'dial', [ 'label' => esc_html__( 'حلقهٔ مدرج پشت نشان', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$this->add_control( 'motion', [ 'label' => esc_html__( 'حرکت', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'description' => esc_html__( 'ابزار دور نشان، برق فلز و چرخش با ماوس.', 'cnckaran-core' ) ] );
		$this->end_controls_section();

		$this->start_controls_section( 'section_facts', [ 'label' => esc_html__( 'مشخصات', 'cnckaran-core' ) ] );
		$row = new Repeater();
		$row->add_control( 'fact_label', $text( esc_html__( 'نام', 'cnckaran-core' ) ) );
		$row->add_control( 'fact_value', $text( esc_html__( 'مقدار', 'cnckaran-core' ) ) );
		$row->add_control( 'fact_note', $text( esc_html__( 'توضیح', 'cnckaran-core' ) ) );
		$make = static function ( string $label, string $value, string $note ): array {
			return [ 'fact_label' => $label, 'fact_value' => $value, 'fact_note' => $note ];
		};
		$this->add_control( 'facts', [
			'label'       => esc_html__( 'ردیف‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ fact_label }}}: {{{ fact_value }}}',
			'default'     => [
				$make( __( 'سابقهٔ تخصصی', 'cnckaran-core' ), __( 'از سال ۱۴۰۳', 'cnckaran-core' ), __( 'در حوزهٔ لوازم CNC', 'cnckaran-core' ) ),
				$make( __( 'پشتیبانی', 'cnckaran-core' ), __( '۱۰ سال', 'cnckaran-core' ), __( 'تعمیر، تأمین قطعات و پشتیبانی', 'cnckaran-core' ) ),
				$make( __( 'جواز کسب', 'cnckaran-core' ), __( 'رسمی', 'cnckaran-core' ), __( 'اتحادیهٔ ماشین‌کاران تهران', 'cnckaran-core' ) ),
				$make( __( 'نام حقوقی', 'cnckaran-core' ), __( 'کوشش صنعت اسلامی', 'cnckaran-core' ), __( 'با نام تجاری CNC KARAN', 'cnckaran-core' ) ),
			],
		] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-sw';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_mark', esc_html__( 'نشان', 'cnckaran-core' ) );
		$this->kit_size( 'mark_size', esc_html__( 'اندازه', 'cnckaran-core' ), $root, '--ck-sw-mark: {{SIZE}}px;', [ 160, 800 ], $px );
		$this->kit_size( 'mark_depth', esc_html__( 'ضخامت', 'cnckaran-core' ), $root, '--ck-sw-depth: {{SIZE}};', [ 0, 2, 0.05 ], $px );
		foreach ( [
			'body'  => esc_html__( 'رنگ بدنه', 'cnckaran-core' ),
			'body2' => esc_html__( 'رنگ لبهٔ بدنه', 'cnckaran-core' ),
			'halo'  => esc_html__( 'رنگ هاله', 'cnckaran-core' ),
			'dial'  => esc_html__( 'رنگ حلقهٔ مدرج', 'cnckaran-core' ),
			'tool'  => esc_html__( 'رنگ ابزار و کمان حلقه', 'cnckaran-core' ),
		] as $key => $label ) {
			$this->kit_color( 'mark_' . $key, $label, $root, '--ck-sw-' . $key . ': {{VALUE}};' );
		}
		$this->end_controls_section();

		$this->style_section( 'section_style_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		foreach ( [ 'title' => esc_html__( 'رنگ عنوان', 'cnckaran-core' ), 'text' => esc_html__( 'رنگ توضیح', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_typography( $key . '_typography', $root . ' .ck-sw__' . $key );
			$this->kit_color( $key . '_color', $label, $root . ' .ck-sw__' . $key );
		}
		$this->kit_size( 'text_gap', esc_html__( 'فاصلهٔ توضیح از عنوان', 'cnckaran-core' ), $root . ' .ck-sw__text', 'margin-top: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->end_controls_section();

		$button = $root . ' .ck-sw__button';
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

		$facts = $root . ' .ck-sw__facts';
		$this->style_section( 'section_style_facts', esc_html__( 'مشخصات', 'cnckaran-core' ) );
		foreach ( [ 'label' => [ esc_html__( 'رنگ نام', 'cnckaran-core' ), 'dt' ], 'value' => [ esc_html__( 'رنگ مقدار', 'cnckaran-core' ), 'dd' ], 'note' => [ esc_html__( 'رنگ توضیح', 'cnckaran-core' ), 'small' ] ] as $key => [ $label, $tag ] ) {
			$this->kit_typography( 'fact_' . $key . '_typography', $facts . ' ' . $tag );
			$this->kit_color( 'fact_' . $key . '_color', $label, $facts . ' ' . $tag );
		}
		$this->kit_color( 'fact_line', esc_html__( 'رنگ خط‌ها', 'cnckaran-core' ), $root, '--ck-line-2: {{VALUE}};' );
		$this->kit_size( 'fact_top', esc_html__( 'فاصله از بالا', 'cnckaran-core' ), $facts, 'margin-top: {{SIZE}}px;', [ 0, 120 ], $px );
		$this->end_controls_section();
	}
}
