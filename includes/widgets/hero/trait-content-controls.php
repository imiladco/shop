<?php
namespace Cnckaran_Core\Widgets\Hero;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های محتوای هیرو. نام کنترل‌ها در دادهٔ صفحه ذخیره می‌شود؛ عوض نشود. */
trait Content_Controls {

	private function register_content_controls(): void {
		$this->register_slides_section();
		$this->register_list_section();
		$this->register_motion_section();
		$this->register_extras_section();
	}

	private function register_slides_section(): void {
		$text = static function ( string $label, string $default = '', array $extra = [] ): array {
			return $extra + [ 'label' => $label, 'type' => Controls_Manager::TEXT, 'default' => $default, 'label_block' => true, 'dynamic' => [ 'active' => true ] ];
		};
		$focus = static function ( string $label ): array {
			return [ 'label' => $label, 'type' => Controls_Manager::SLIDER, 'size_units' => [ '%' ], 'range' => [ '%' => [ 'min' => 0, 'max' => 100 ] ], 'default' => [ 'unit' => '%', 'size' => 50 ] ];
		};

		$this->start_controls_section( 'section_slides', [ 'label' => esc_html__( 'اسلایدها', 'cnckaran-core' ) ] );

		$slide = new Repeater();
		$slide->add_control( 'form', [
			'label'   => esc_html__( 'شکل قطعه', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'dovetail',
			'options' => [
				'dovetail' => esc_html__( 'زبانهٔ دم‌چلچله‌ای', 'cnckaran-core' ),
				'plate'    => esc_html__( 'صفحهٔ کامل آبی', 'cnckaran-core' ),
				'octagon'  => esc_html__( 'هشت‌ضلعی لوگو', 'cnckaran-core' ),
				'flange'   => esc_html__( 'فلنج سوراخ‌دار', 'cnckaran-core' ),
			],
		] );
		$slide->add_control( 'image', [
			'label'       => esc_html__( 'عکس', 'cnckaran-core' ),
			'type'        => Controls_Manager::MEDIA,
			'dynamic'     => [ 'active' => true ],
			'description' => esc_html__( 'خالی = همان عکس اسلاید قبل. برای «صفحهٔ کامل آبی» لازم نیست.', 'cnckaran-core' ),
		] );
		$slide->add_control( 'focus_x', $focus( esc_html__( 'نقطهٔ مهم عکس: افقی', 'cnckaran-core' ) ) );
		$slide->add_control( 'focus_y', $focus( esc_html__( 'نقطهٔ مهم عکس: عمودی', 'cnckaran-core' ) ) );
		$slide->add_control( 'line_1', $text( esc_html__( 'عنوان، سطر اول (کوچک‌تر)', 'cnckaran-core' ), '', [ 'separator' => 'before' ] ) );
		$slide->add_control( 'line_2', $text( esc_html__( 'عنوان، سطر دوم (بزرگ)', 'cnckaran-core' ), esc_html__( 'عنوان اسلاید', 'cnckaran-core' ) ) );
		$slide->add_control( 'heading', $text( esc_html__( 'تیتر پایین', 'cnckaran-core' ) ) );
		$slide->add_control( 'text', $text( esc_html__( 'توضیح پایین', 'cnckaran-core' ) ) );
		foreach ( [ 'primary' => esc_html__( 'دکمهٔ اصلی', 'cnckaran-core' ), 'secondary' => esc_html__( 'دکمهٔ دوم', 'cnckaran-core' ) ] as $kind => $label ) {
			$slide->add_control( $kind . '_text', $text( $label, '', [ 'separator' => 'before' ] ) );
			$slide->add_control( $kind . '_link', [
				'label'     => esc_html__( 'لینک', 'cnckaran-core' ),
				'type'      => Controls_Manager::URL,
				'dynamic'   => [ 'active' => true ],
				'condition' => [ $kind . '_text!' => '' ],
			] );
		}
		$slide->add_control( 'show_list', [
			'label'       => esc_html__( 'نمایش فهرست', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'separator'   => 'before',
			'description' => esc_html__( 'فهرستِ بخش «فهرست راه‌ها» روی این اسلاید می‌آید؛ برای «صفحهٔ کامل آبی» ساخته شده.', 'cnckaran-core' ),
		] );

		$this->add_control( 'slides', [
			'label'       => esc_html__( 'اسلایدها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $slide->get_controls(),
			'title_field' => '{{{ line_1 }}} {{{ line_2 }}}',
			'default'     => [
				[
					'form'           => 'dovetail',
					'line_1'         => __( 'قطعهٔ CNC،', 'cnckaran-core' ),
					'line_2'         => __( 'دقیقاً سر جایش', 'cnckaran-core' ),
					'heading'        => __( 'هولدر، بیس تارت، بوش و کولت', 'cnckaran-core' ),
					'text'           => __( 'نو یا استوک، درست به اندازهٔ دستگاه شما.', 'cnckaran-core' ),
					'primary_text'   => __( 'مشاهدهٔ قطعات', 'cnckaran-core' ),
					'secondary_text' => __( 'سفارش ساخت', 'cnckaran-core' ),
				],
				[
					'form'           => 'plate',
					'line_1'         => __( 'نو، استوک،', 'cnckaran-core' ),
					'line_2'         => __( 'یا سفارشی', 'cnckaran-core' ),
					'heading'        => __( 'برای هر قطعه، سه راه دارید', 'cnckaran-core' ),
					'text'           => __( 'در انتخاب بهترینش کنارتان هستیم.', 'cnckaran-core' ),
					'primary_text'   => __( 'مشاهدهٔ قطعات', 'cnckaran-core' ),
					'secondary_text' => __( 'مشاورهٔ خرید', 'cnckaran-core' ),
					'show_list'      => 'yes',
				],
				[
					'form'           => 'octagon',
					'line_1'         => __( 'امروز سفارش،', 'cnckaran-core' ),
					'line_2'         => __( 'فردا ارسال', 'cnckaran-core' ),
					'heading'        => __( 'تا یک روز کاری، با پست پیشتاز', 'cnckaran-core' ),
					'text'           => __( 'اگر ایرادی داشت، تعویضش می‌کنیم.', 'cnckaran-core' ),
					'primary_text'   => __( 'مشاهدهٔ قطعات', 'cnckaran-core' ),
					'secondary_text' => __( 'شرایط خرید', 'cnckaran-core' ),
					'focus_y'        => [ 'unit' => '%', 'size' => 88 ],
				],
				[
					'form'           => 'flange',
					'line_1'         => __( 'پیدا نمی‌شود؟', 'cnckaran-core' ),
					'line_2'         => __( 'ما می‌سازیم', 'cnckaran-core' ),
					'heading'        => __( 'نمونه یا نقشه‌اش را بفرستید', 'cnckaran-core' ),
					'text'           => __( 'طراحی، نقشه‌کشی و ساختش با ما.', 'cnckaran-core' ),
					'primary_text'   => __( 'سفارش ساخت', 'cnckaran-core' ),
					'secondary_text' => __( 'تماس با ما', 'cnckaran-core' ),
					'focus_y'        => [ 'unit' => '%', 'size' => 62 ],
				],
			],
		] );
		$this->add_control( 'title_tag', [
			'label'       => esc_html__( 'تگ عنوان اسلاید اول', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'h1',
			'options'     => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ],
			'description' => esc_html__( 'اگر صفحه H1 دیگری دارد H2 بگذارید.', 'cnckaran-core' ),
		] );
		$this->add_control( 'image_size', [
			'label'       => esc_html__( 'اندازهٔ فایل عکس', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'full',
			'options'     => [ 'full' => esc_html__( 'اصلی', 'cnckaran-core' ), '2048x2048' => '2048', '1536x1536' => '1536', 'large' => esc_html__( 'بزرگ', 'cnckaran-core' ) ],
			'description' => esc_html__( 'مرورگر خودش برای هر صفحه نسخهٔ مناسب را برمی‌دارد.', 'cnckaran-core' ),
		] );
		$this->end_controls_section();
	}

	private function register_list_section(): void {
		$this->start_controls_section( 'section_list', [ 'label' => esc_html__( 'فهرست راه‌ها', 'cnckaran-core' ) ] );

		$item = new Repeater();
		$item->add_control( 'list_title', [ 'label' => esc_html__( 'عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'عنوان', 'cnckaran-core' ), 'label_block' => true, 'dynamic' => [ 'active' => true ] ] );
		$item->add_control( 'list_text', [ 'label' => esc_html__( 'توضیح', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'dynamic' => [ 'active' => true ] ] );
		$item->add_control( 'list_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$this->item_icon_controls( $item, 'list_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'box' );

		$row = static function ( string $title, string $text, string $icon ): array {
			return [ 'list_title' => $title, 'list_text' => $text, 'list_icon_type' => 'design', 'list_icon_design' => $icon ];
		};
		$this->add_control( 'list', [
			'label'       => esc_html__( 'سطرها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $item->get_controls(),
			'title_field' => '{{{ list_title }}}',
			'default'     => [
				$row( __( 'قطعهٔ نو', 'cnckaran-core' ), __( 'هولدر، بوش و کولت از انبار', 'cnckaran-core' ), 'box' ),
				$row( __( 'استوک وارداتی', 'cnckaran-core' ), __( 'دست‌دوم، با ضمانت تعویض', 'cnckaran-core' ), 'globe' ),
				$row( __( 'ساخت سفارشی', 'cnckaran-core' ), __( 'از روی نمونه یا نقشهٔ شما', 'cnckaran-core' ), 'cog' ),
			],
		] );
		$this->end_controls_section();
	}

	private function register_motion_section(): void {
		$switch = function ( string $id, string $label, string $note = '', array $condition = [] ): void {
			$this->add_control( $id, [ 'label' => $label, 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'description' => $note, 'condition' => $condition ] );
		};
		$auto   = [ 'autoplay' => 'yes' ];

		$this->start_controls_section( 'section_motion', [ 'label' => esc_html__( 'پخش و حرکت', 'cnckaran-core' ) ] );
		$switch( 'autoplay', esc_html__( 'پخش خودکار', 'cnckaran-core' ), esc_html__( 'در ویرایشگر خاموش است. برای کسی که «کاهش حرکت» را روشن کرده پخش نمی‌شود.', 'cnckaran-core' ) );
		$this->add_control( 'autoplay_delay', [
			'label'     => esc_html__( 'زمان هر اسلاید (ثانیه)', 'cnckaran-core' ),
			'type'      => Controls_Manager::SLIDER,
			'range'     => [ 'px' => [ 'min' => 2, 'max' => 30, 'step' => 0.5 ] ],
			'default'   => [ 'unit' => 'px', 'size' => 7 ],
			'condition' => $auto,
		] );
		$switch( 'pause_hover', esc_html__( 'مکث وقتی ماوس روی آن است', 'cnckaran-core' ), '', $auto );
		$switch( 'swipe', esc_html__( 'کشیدن با انگشت', 'cnckaran-core' ) );
		$switch( 'entrance', esc_html__( 'جا افتادن قطعه هنگام ورود', 'cnckaran-core' ) );
		$switch( 'parallax', esc_html__( 'عمق عکس و نور دنبال ماوس', 'cnckaran-core' ) );
		$switch( 'drift', esc_html__( 'نزدیک شدن آرام عکس', 'cnckaran-core' ) );
		$switch( 'leave', esc_html__( 'باز شدن قطعه هنگام پایین رفتن صفحه', 'cnckaran-core' ) );

		$this->kit_heading( 'heading_controls', esc_html__( 'کنترل‌ها', 'cnckaran-core' ) );
		$switch( 'show_lines', esc_html__( 'خط‌های پیشرفت', 'cnckaran-core' ) );
		$switch( 'show_arrows', esc_html__( 'فلش‌ها', 'cnckaran-core' ) );
		$switch( 'show_play', esc_html__( 'دکمهٔ توقف و پخش', 'cnckaran-core' ), '', $auto );
		$this->end_controls_section();
	}

	private function register_extras_section(): void {
		$this->start_controls_section( 'section_extras', [ 'label' => esc_html__( 'آیکون دکمه و اسکلتون', 'cnckaran-core' ) ] );
		$this->add_control( 'button_icon_type', [
			'label'   => esc_html__( 'آیکون دکمهٔ اصلی', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'design',
			'options' => [ 'none' => esc_html__( 'بدون آیکون', 'cnckaran-core' ), 'design' => esc_html__( 'پیکان (طرح)', 'cnckaran-core' ), 'custom' => esc_html__( 'انتخاب از کتابخانه / آپلود SVG', 'cnckaran-core' ) ],
		] );
		$this->add_control( 'button_icon', [ 'label' => esc_html__( 'انتخاب آیکون', 'cnckaran-core' ), 'type' => Controls_Manager::ICONS, 'skin' => 'inline', 'condition' => [ 'button_icon_type' => 'custom' ] ] );
		$this->add_control( 'aria_label', [ 'label' => esc_html__( 'نام بخش برای صفحه‌خوان', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'placeholder' => esc_html__( 'معرفی', 'cnckaran-core' ) ] );
		$this->add_control( 'skeleton', [
			'label'       => esc_html__( 'اسکلتون تا رسیدن عکس اول', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'default'     => 'yes',
			'separator'   => 'before',
			'description' => esc_html__( 'متن‌ها از همان لحظهٔ اول دیده می‌شوند؛ فقط جای عکس درخشش دارد.', 'cnckaran-core' ),
		] );
		$this->add_skeleton_preview();
		$this->end_controls_section();
	}
}
