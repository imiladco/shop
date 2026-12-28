<?php
namespace Cnckaran_Core\Widgets\Make;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های سکشن ساخت سفارشی. پیش‌فرض‌های طرح در assets/css/widgets/make.css. */
trait Controls {

	private function register_content_controls(): void {
		$craft = [ 'url' => '#craft' ];
		$this->start_controls_section( 'section_say', [ 'label' => esc_html__( 'قطعهٔ کهربایی', 'cnckaran-core' ) ] );
		$this->add_control( 'title', [ 'label' => esc_html__( 'عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'ساخت قطعهٔ سفارشی', 'cnckaran-core' ), 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div' ] ] );
		$this->add_control( 'text', [ 'label' => esc_html__( 'توضیح', 'cnckaran-core' ), 'type' => Controls_Manager::TEXTAREA, 'default' => esc_html__( 'قطعه‌ای را که در بازار پیدا نمی‌شود برایتان می‌سازیم. هرچه دارید بفرستید؛ کارشناس بررسی می‌کند و قیمت می‌دهد.', 'cnckaran-core' ), 'dynamic' => [ 'active' => true ] ] );
		$this->item_icon_controls( $this, 'key_icon', esc_html__( 'آیکون روی زبانه', 'cnckaran-core' ), 'nav-compass' );

		$this->kit_heading( 'heading_primary', esc_html__( 'دکمهٔ اول', 'cnckaran-core' ) );
		$this->add_control( 'primary_text', [ 'label' => esc_html__( 'متن', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'ثبت سفارش ساخت', 'cnckaran-core' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'primary_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'default' => $craft, 'dynamic' => [ 'active' => true ], 'description' => esc_html__( 'با #craft پنجرهٔ سفارش ساختِ هدر باز می‌شود.', 'cnckaran-core' ) ] );
		$this->item_icon_controls( $this, 'primary_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'arrow-left' );
		$this->add_control( 'primary_small', [ 'label' => esc_html__( 'در موبایل هم بماند', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => '', 'description' => esc_html__( 'در موبایل سه ردیف زیرش همین پنجره را باز می‌کنند.', 'cnckaran-core' ) ] );

		$this->kit_heading( 'heading_ghost', esc_html__( 'دکمهٔ دوم', 'cnckaran-core' ) );
		$this->add_control( 'ghost_text', [ 'label' => esc_html__( 'متن', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'تماس با کارشناس', 'cnckaran-core' ), 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'ghost_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'placeholder' => 'tel:+98…' ] );
		$this->item_icon_controls( $this, 'ghost_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'headset' );
		$this->end_controls_section();

		$this->start_controls_section( 'section_rows', [ 'label' => esc_html__( 'چه در دست دارید', 'cnckaran-core' ) ] );
		$row = new Repeater();
		$row->add_control( 'row_title', [ 'label' => esc_html__( 'عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
		$row->add_control( 'row_text', [ 'label' => esc_html__( 'توضیح', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
		$row->add_control( 'row_button', [ 'label' => esc_html__( 'متن دکمه', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'ارسال', 'cnckaran-core' ), 'dynamic' => [ 'active' => true ] ] );
		$row->add_control( 'row_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'default' => $craft, 'dynamic' => [ 'active' => true ] ] );
		$row->add_control( 'row_start', [
			'label'       => esc_html__( 'نقاشی و شروع پنجره', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'file',
			'options'     => [ 'file' => esc_html__( 'نقشه', 'cnckaran-core' ), 'photo' => esc_html__( 'عکس قطعه', 'cnckaran-core' ), 'text' => esc_html__( 'فقط نوشته', 'cnckaran-core' ) ],
			'description' => esc_html__( 'پنجره از همان‌جا شروع می‌شود: انتخاب فایل یا نوشتن.', 'cnckaran-core' ),
		] );
		$row->add_control( 'row_image', [ 'label' => esc_html__( 'عکس به‌جای نقاشی', 'cnckaran-core' ), 'type' => Controls_Manager::MEDIA ] );
		$make = static function ( string $title, string $text, string $button, string $start ) use ( $craft ): array {
			return [ 'row_title' => $title, 'row_text' => $text, 'row_button' => $button, 'row_link' => $craft, 'row_start' => $start ];
		};
		$this->add_control( 'rows', [
			'label'       => esc_html__( 'ردیف‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ row_title }}}',
			'default'     => [
				$make( __( 'نقشه دارید', 'cnckaran-core' ), __( 'DWG، DXF، STEP یا PDF', 'cnckaran-core' ), __( 'ارسال نقشه', 'cnckaran-core' ), 'file' ),
				$make( __( 'نمونه‌اش را دارید', 'cnckaran-core' ), __( 'عکسش کافی است', 'cnckaran-core' ), __( 'ارسال عکس', 'cnckaran-core' ), 'photo' ),
				$make( __( 'فقط ایده‌اش را دارید', 'cnckaran-core' ), __( 'طراحی و نقشه‌اش با ما', 'cnckaran-core' ), __( 'نوشتن سفارش', 'cnckaran-core' ), 'text' ),
			],
		] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-ma';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_box', esc_html__( 'قاب سکشن', 'cnckaran-core' ) );
		$this->kit_heading( 'heading_part', esc_html__( 'قطعهٔ کهربایی', 'cnckaran-core' ) );
		$this->kit_background( 'part_bg', $root . ' .ck-ma__part > i' );
		$this->kit_color( 'part_edge', esc_html__( 'رنگ لبه', 'cnckaran-core' ), $root . ' .ck-ma__part', 'background: {{VALUE}};' );
		$this->kit_padding( 'part_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $root . ' .ck-ma__say' );
		$this->kit_heading( 'heading_plate', esc_html__( 'صفحهٔ زیر', 'cnckaran-core' ) );
		$this->kit_background( 'plate_bg', $root . ' .ck-ma__plate' );
		$this->kit_color( 'passes_color', esc_html__( 'رنگ خط‌های دور زبانه', 'cnckaran-core' ), $root . ' .ck-ma__passes', 'stroke: {{VALUE}};' );
		$this->kit_size( 'box_radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-ma-r: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->kit_size( 'joint_gap', esc_html__( 'شکاف دو تکه', 'cnckaran-core' ), $root, '--ck-ma-slot: {{SIZE}}px;', [ 0, 24 ], $px );
		$this->kit_color( 'key_color', esc_html__( 'رنگ آیکون زبانه', 'cnckaran-core' ), $root . ' .ck-ma__key' );
		$this->kit_size( 'key_size', esc_html__( 'اندازهٔ آیکون زبانه', 'cnckaran-core' ), $root . ' .ck-ma__key', 'font-size: {{SIZE}}px;', [ 12, 60 ], $px );
		$this->end_controls_section();

		$this->style_section( 'section_style_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'title_typography', $root . ' .ck-ma__title' );
		$this->kit_color( 'title_color', esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $root . ' .ck-ma__title' );
		$this->kit_typography( 'text_typography', $root . ' .ck-ma__text' );
		$this->kit_color( 'text_color', esc_html__( 'رنگ توضیح', 'cnckaran-core' ), $root . ' .ck-ma__text' );
		$this->end_controls_section();

		$button = $root . ' .ck-ma__button';
		$this->style_section( 'section_style_buttons', esc_html__( 'دکمه‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'button_typography', $button );
		$this->kit_size( 'button_height', esc_html__( 'ارتفاع', 'cnckaran-core' ), $button, 'min-height: {{SIZE}}px;', [ 32, 80 ], $px );
		$this->kit_radius( 'button_radius', $button );
		$build = function ( string $hover ) use ( $button ): callable {
			return function ( string $suffix ) use ( $button, $hover ) {
				foreach ( [ 'primary' => esc_html__( 'اول', 'cnckaran-core' ), 'ghost' => esc_html__( 'دوم', 'cnckaran-core' ) ] as $key => $label ) {
					$this->kit_color( $key . '_color' . $suffix, $label . ': ' . esc_html__( 'رنگ', 'cnckaran-core' ), $button . '.is-' . $key . $hover );
					$this->kit_color( $key . '_bg' . $suffix, $label . ': ' . esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $button . '.is-' . $key . $hover, 'background-color: {{VALUE}};' );
				}
				$this->kit_color( 'ghost_ring' . $suffix, esc_html__( 'خط دور دکمهٔ دوم', 'cnckaran-core' ), $button . '.is-ghost' . $hover, '--ck-ma-ring: {{VALUE}};' );
			};
		};
		$this->kit_states( 'button_states', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( ':hover' ) ],
		] );
		$this->end_controls_section();

		$row = $root . ' .ck-ma__row';
		$this->style_section( 'section_style_rows', esc_html__( 'ردیف‌ها', 'cnckaran-core' ) );
		$this->kit_size( 'row_gap', esc_html__( 'فاصلهٔ ردیف‌ها', 'cnckaran-core' ), $root . ' .ck-ma__rows', 'gap: {{SIZE}}px;', [ 0, 40 ], $px );
		$this->kit_radius( 'row_radius', $row );
		$this->kit_typography( 'row_title_typography', $row . ' b' );
		$this->kit_typography( 'row_text_typography', $row . ' small' );
		$this->kit_typography( 'row_button_typography', $row . ' .ck-ma__go' );
		$build = function ( string $hover ) use ( $row ): callable {
			return function ( string $suffix ) use ( $row, $hover ) {
				$this->kit_background( 'row_bg' . $suffix, $row . $hover );
				$this->kit_color( 'row_title_color' . $suffix, esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $row . $hover . ' b' );
				$this->kit_color( 'row_text_color' . $suffix, esc_html__( 'رنگ توضیح', 'cnckaran-core' ), $row . $hover . ' small' );
				$this->kit_color( 'row_button_color' . $suffix, esc_html__( 'رنگ دکمه', 'cnckaran-core' ), $row . $hover . ' .ck-ma__go' );
				$this->kit_color( 'row_button_bg' . $suffix, esc_html__( 'پس‌زمینهٔ دکمه', 'cnckaran-core' ), $row . $hover . ' .ck-ma__go', 'background-color: {{VALUE}};' );
			};
		};
		$this->kit_states( 'row_states', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( ':hover' ) ],
		] );
		$this->kit_heading( 'heading_art', esc_html__( 'نقاشی', 'cnckaran-core' ) );
		$this->kit_background( 'art_bg', $row . ' .ck-ma__art' );
		$this->kit_radius( 'art_radius', $row . ' .ck-ma__art' );
		$this->end_controls_section();
	}
}
