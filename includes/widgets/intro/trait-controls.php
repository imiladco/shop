<?php
namespace Cnckaran_Core\Widgets\Intro;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های سربرگ با قطعه. پیش‌فرض‌های طرح در assets/css/widgets/intro.css. */
trait Controls {

	private function register_content_controls(): void {
		$text = static function ( string $label, string $default = '', string $type = Controls_Manager::TEXT, array $condition = [] ): array {
			return [ 'label' => $label, 'type' => $type, 'default' => $default, 'dynamic' => [ 'active' => true ], 'label_block' => true, 'condition' => $condition ];
		};

		$this->start_controls_section( 'section_say', [ 'label' => esc_html__( 'محتوا', 'cnckaran-core' ) ] );
		$this->add_control( 'object', [ 'label' => esc_html__( 'قطعه', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'door', 'options' => [ 'door' => esc_html__( 'در', 'cnckaran-core' ), 'question' => esc_html__( 'علامت سؤال', 'cnckaran-core' ), 'square' => esc_html__( 'گونیا', 'cnckaran-core' ), 'lock' => esc_html__( 'قفل', 'cnckaran-core' ) ] ] );
		$this->add_control( 'kind', [ 'label' => esc_html__( 'زیر عنوان چه بیاید؟', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'none', 'options' => [ 'none' => esc_html__( 'فقط متن و دکمه‌ها', 'cnckaran-core' ), 'contact' => esc_html__( 'شماره‌ها و پیام‌رسان‌ها', 'cnckaran-core' ), 'search' => esc_html__( 'جستجو در پرسش‌ها', 'cnckaran-core' ), 'doc' => esc_html__( 'چاپ و تاریخ', 'cnckaran-core' ) ] ] );
		$this->add_control( 'title', $text( esc_html__( 'عنوان', 'cnckaran-core' ), __( 'عنوان برگه', 'cnckaran-core' ) ) );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h1', 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ] ] );
		$this->add_control( 'text', $text( esc_html__( 'توضیح', 'cnckaran-core' ), '', Controls_Manager::TEXTAREA ) );
		$this->add_control( 'phone_note', $text( esc_html__( 'توضیح شمارهٔ اصلی', 'cnckaran-core' ), __( 'تلفن دفتر، برای مشاوره و سفارش', 'cnckaran-core' ), Controls_Manager::TEXT, [ 'kind' => 'contact' ] ) + [ 'description' => esc_html__( 'شماره‌ها، پیام‌رسان‌ها و ساعت کاری از «تنظیمات سایت» می‌آیند؛ شمارهٔ اول بزرگ است.', 'cnckaran-core' ) ] );
		$this->add_control( 'status', [ 'label' => esc_html__( 'باز یا بسته بودن دفتر', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition' => [ 'kind' => 'contact' ] ] );
		$this->add_control( 'placeholder', $text( esc_html__( 'متن کادر جستجو', 'cnckaran-core' ), __( 'پرسشتان را بنویسید', 'cnckaran-core' ), Controls_Manager::TEXT, [ 'kind' => 'search' ] ) );
		$this->add_control( 'ask', $text( esc_html__( 'دکمهٔ واتساپ', 'cnckaran-core' ), __( 'بپرسید', 'cnckaran-core' ), Controls_Manager::TEXT, [ 'kind' => 'search' ] ) );
		$this->add_control( 'print', $text( esc_html__( 'دکمهٔ چاپ', 'cnckaran-core' ), __( 'چاپ یا ذخیرهٔ PDF', 'cnckaran-core' ), Controls_Manager::TEXT, [ 'kind' => 'doc' ] ) );
		$this->add_control( 'stamp', $text( esc_html__( 'تاریخ به‌روزرسانی', 'cnckaran-core' ), '', Controls_Manager::TEXT, [ 'kind' => 'doc' ] ) );
		foreach ( [ 'primary' => esc_html__( 'دکمهٔ اول', 'cnckaran-core' ), 'ghost' => esc_html__( 'دکمهٔ دوم', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_heading( 'heading_' . $key, $label );
			$this->add_control( $key . '_text', $text( esc_html__( 'متن', 'cnckaran-core' ) ) );
			$this->add_control( $key . '_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		}
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-in';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_sheet', esc_html__( 'قطعه و نقشه', 'cnckaran-core' ) );
		$this->kit_size( 'sheet_height', esc_html__( 'ارتفاع', 'cnckaran-core' ), $root, '--ck-in-h: {{SIZE}}px;', [ 160, 800 ], $px );
		foreach ( [ 'ink' => esc_html__( 'رنگ خط‌های اصلی', 'cnckaran-core' ), 'dim' => esc_html__( 'رنگ اندازه‌ها', 'cnckaran-core' ), 'cut' => esc_html__( 'رنگ خط برش', 'cnckaran-core' ), 'grid' => esc_html__( 'رنگ شبکهٔ پشت', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_color( 'sheet_' . $key, $label, $root, '--ck-in-' . $key . ': {{VALUE}};' );
		}
		$this->end_controls_section();

		$this->style_section( 'section_style_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		foreach ( [ 'title' => esc_html__( 'رنگ عنوان', 'cnckaran-core' ), 'text' => esc_html__( 'رنگ توضیح', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_typography( $key . '_typography', $root . ' .ck-in__' . $key );
			$this->kit_color( $key . '_color', $label, $root . ' .ck-in__' . $key );
		}
		$this->end_controls_section();

		$contact = [ 'kind' => 'contact' ];
		$this->style_section( 'section_style_contact', esc_html__( 'تماس', 'cnckaran-core' ), $contact );
		$this->kit_typography( 'big_typography', $root . ' .ck-in__big' );
		$this->kit_color( 'big_color', esc_html__( 'رنگ شمارهٔ اصلی', 'cnckaran-core' ), $root . ' .ck-in__big' );
		$this->kit_typography( 'cell_typography', $root . ' .ck-in__cell' );
		$this->kit_color( 'cell_color', esc_html__( 'رنگ شماره‌های دیگر', 'cnckaran-core' ), $root . ' .ck-in__cell' );
		$this->kit_color( 'chat_color', esc_html__( 'رنگ پیام‌رسان‌ها', 'cnckaran-core' ), $root . ' .ck-in__chat a' );
		$this->kit_color( 'chat_bg', esc_html__( 'پس‌زمینهٔ پیام‌رسان‌ها', 'cnckaran-core' ), $root . ' .ck-in__chat a', 'background-color: {{VALUE}};' );
		$this->kit_radius( 'chat_radius', $root . ' .ck-in__chat a' );
		$this->end_controls_section();

		$button = $root . ' .ck-in__button';
		$this->style_section( 'section_style_buttons', esc_html__( 'دکمه‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'button_typography', $button );
		$this->kit_radius( 'button_radius', $button );
		$build = function ( string $hover ) use ( $button ): callable {
			return function ( string $suffix ) use ( $button, $hover ) {
				foreach ( [ 'primary' => esc_html__( 'آبی', 'cnckaran-core' ), 'line' => esc_html__( 'خط‌دار', 'cnckaran-core' ) ] as $key => $label ) {
					$this->kit_color( $key . '_color' . $suffix, $label . ': ' . esc_html__( 'رنگ', 'cnckaran-core' ), $button . '.is-' . $key . $hover );
					$this->kit_color( $key . '_bg' . $suffix, $label . ': ' . esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $button . '.is-' . $key . $hover, 'background-color: {{VALUE}};' );
				}
			};
		};
		$this->kit_states( 'button_states', [ 'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ], 'hover' => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( ':hover' ) ] ] );
		$this->end_controls_section();
	}
}
