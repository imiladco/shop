<?php
namespace Cnckaran_Core\Widgets\Hero;

use Elementor\Controls_Manager;
use Elementor\Modules\NestedElements\Controls\Control_Nested_Repeater;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های محتوای هیرو. نام کنترل‌ها در دادهٔ صفحه ذخیره می‌شود؛ عوض نشود. */
trait Content_Controls {

	private function register_content_controls(): void {
		$this->register_slides_section();
		$this->register_motion_section();
		$this->register_extras_section();
	}

	private function register_slides_section(): void {
		$focus = static function ( string $label ): array {
			return [ 'label' => $label, 'type' => Controls_Manager::SLIDER, 'size_units' => [ '%' ], 'range' => [ '%' => [ 'min' => 0, 'max' => 100 ] ], 'default' => [ 'unit' => '%', 'size' => 50 ] ];
		};

		$this->start_controls_section( 'section_slides', [ 'label' => esc_html__( 'اسلایدها', 'cnckaran-core' ) ] );

		$slide = new Repeater();
		$slide->add_control( 'slide_title', [
			'label'       => esc_html__( 'نام اسلاید', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => esc_html__( 'اسلاید', 'cnckaran-core' ),
			'label_block' => true,
			'dynamic'     => [ 'active' => true ],
			'description' => esc_html__( 'در این فهرست و برای صفحه‌خوان. متن، دکمه و هر محتوای دیگر را روی خود اسلاید ویرایش کنید؛ هر اسلاید یک کانتینر المنتور است.', 'cnckaran-core' ),
		] );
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

		$this->add_control( 'slides', [
			'label'       => esc_html__( 'اسلایدها', 'cnckaran-core' ),
			'type'        => Control_Nested_Repeater::CONTROL_TYPE,
			'fields'      => $slide->get_controls(),
			'title_field' => '{{{ slide_title }}}',
			'default'     => array_map( static function ( array $row ): array {
				return array_intersect_key( Slide_Content::frame( $row ), [ 'slide_title' => 1, 'form' => 1, 'focus_y' => 1 ] );
			}, Slide_Content::design() ),
			'button_text' => esc_html__( 'افزودن اسلاید', 'cnckaran-core' ),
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

	private function register_motion_section(): void {
		$switch = function ( string $id, string $label, string $note = '', array $condition = [], string $default = 'yes' ): void {
			$this->add_control( $id, [ 'label' => $label, 'type' => Controls_Manager::SWITCHER, 'default' => $default, 'description' => $note, 'condition' => $condition ] );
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
		$switch( 'pause_hover', esc_html__( 'مکث وقتی ماوس روی آن است', 'cnckaran-core' ), esc_html__( 'هیرو بیشتر صفحه را می‌گیرد؛ با این گزینه تا ماوس روی آن باشد اسلاید عوض نمی‌شود.', 'cnckaran-core' ), $auto, '' );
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
		$this->start_controls_section( 'section_extras', [ 'label' => esc_html__( 'اسکلتون و دسترسی', 'cnckaran-core' ) ] );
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
