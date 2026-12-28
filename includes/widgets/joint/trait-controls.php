<?php
namespace Cnckaran_Core\Widgets\Joint;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های سکشن دوتکه. پیش‌فرض‌های طرح در assets/css/widgets/joint.css. */
trait Controls {

	private function register_content_controls(): void {
		$this->start_controls_section( 'section_joint', [ 'label' => esc_html__( 'سکشن', 'cnckaran-core' ) ] );
		$this->add_control( 'help', [
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => esc_html__( 'محتوا را مستقیم روی صفحه ویرایش کنید: این سکشن دو کانتینر دارد و هر ویجتی داخلشان می‌نشیند. زبانهٔ آبی خودش را با آخرین سطر تیتر هماهنگ می‌کند؛ روی موبایل زبانه پایین می‌آید و اولین ویجتِ صفحهٔ سرمه‌ای را در بر می‌گیرد.', 'cnckaran-core' ),
			'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
		] );
		foreach ( [
			'show_passes'   => esc_html__( 'خط‌های مسیر ابزار', 'cnckaran-core' ),
			'show_entrance' => esc_html__( 'جا افتادن قطعه هنگام رسیدن', 'cnckaran-core' ),
			'show_trace'    => esc_html__( 'نور نارنجی دور قطعه', 'cnckaran-core' ),
			'show_light'    => esc_html__( 'نور دنبال ماوس', 'cnckaran-core' ),
		] as $id => $label ) {
			$this->add_control( $id, [ 'label' => $label, 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		}
		$this->add_control( 'aria_label', [ 'label' => esc_html__( 'نام بخش برای صفحه‌خوان', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->add_control( 'hide_on', [
			'label'       => esc_html__( 'در این برگه‌ها نباشد', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT2,
			'multiple'    => true,
			'label_block' => true,
			'default'     => [],
			'options'     => is_admin() ? wp_list_pluck( get_pages(), 'post_title', 'ID' ) : [],
			'description' => esc_html__( 'برای فوتر؛ مثلاً در «تماس با ما» که همین شماره‌ها را خودش دارد.', 'cnckaran-core' ),
		] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-jo';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_layout', esc_html__( 'چیدمان', 'cnckaran-core' ) );
		$this->kit_size( 'part_width', esc_html__( 'عرض قطعهٔ آبی', 'cnckaran-core' ), $root, '--ck-jo-w: {{SIZE}}{{UNIT}};', [ 180, 700 ], [ 'size_units' => [ 'px', '%' ], 'description' => esc_html__( 'در چیدمان کنار هم؛ درصد از عرض سکشن.', 'cnckaran-core' ) ] );
		$this->kit_size( 'headline', esc_html__( 'اندازهٔ تیتر', 'cnckaran-core' ), $root, '--ck-jo-headline: {{SIZE}}px;', [ 16, 90 ], $px );
		$this->kit_size( 'min_height', esc_html__( 'کمینهٔ ارتفاع', 'cnckaran-core' ), $root, '--ck-jo-min: {{SIZE}}px;', [ 0, 700 ], $px );
		$this->kit_size( 'gap', esc_html__( 'شکاف قطعه و صفحه', 'cnckaran-core' ), $root, '--ck-jo-gap: {{SIZE}}px;', [ 0, 40 ], $px );
		$this->kit_size( 'radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-jo-r: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->kit_size( 'tongue', esc_html__( 'کمینهٔ طول زبانه', 'cnckaran-core' ), $root, '--ck-jo-tongue: {{SIZE}}px;', [ 20, 260 ], $px );
		$this->kit_padding( 'part_padding', esc_html__( 'فاصلهٔ داخلی قطعه', 'cnckaran-core' ), $root . ' .ck-jo__slot--part' );
		$this->kit_size( 'plate_gap', esc_html__( 'فاصلهٔ محتوا از زبانه', 'cnckaran-core' ), $root, '--ck-jo-clear: {{SIZE}}px;', [ 0, 160 ], $px );
		$this->kit_size( 'plate_side', esc_html__( 'فاصلهٔ محتوا از لبهٔ بیرونی', 'cnckaran-core' ), $root, '--ck-jo-side: {{SIZE}}px;', [ 0, 160 ], $px );
		$this->end_controls_section();

		$this->style_section( 'section_style_part', esc_html__( 'قطعهٔ آبی', 'cnckaran-core' ) );
		foreach ( [
			'part_color_1' => [ esc_html__( 'رنگ روشن (بالا)', 'cnckaran-core' ), '--ck-jo-c1' ],
			'part_color_2' => [ esc_html__( 'رنگ میانی', 'cnckaran-core' ), '--ck-jo-c2' ],
			'part_color_3' => [ esc_html__( 'رنگ تیره (پایین)', 'cnckaran-core' ), '--ck-jo-c3' ],
			'rim_color_1'  => [ esc_html__( 'لبهٔ روشن', 'cnckaran-core' ), '--ck-jo-rim1' ],
			'rim_color_2'  => [ esc_html__( 'لبهٔ تیره', 'cnckaran-core' ), '--ck-jo-rim2' ],
			'light_color'  => [ esc_html__( 'نور روی قطعه', 'cnckaran-core' ), '--ck-jo-light' ],
			'part_text'    => [ esc_html__( 'رنگ پیش‌فرض متن', 'cnckaran-core' ), '--ck-jo-text' ],
		] as $id => $row ) {
			$this->kit_color( $id, $row[0], $root, $row[1] . ': {{VALUE}};' );
		}
		$this->end_controls_section();

		$this->style_section( 'section_style_plate', esc_html__( 'صفحهٔ سرمه‌ای', 'cnckaran-core' ) );
		$this->kit_color( 'plate_color', esc_html__( 'رنگ زمینه', 'cnckaran-core' ), $root, '--ck-jo-plate: {{VALUE}};' );
		$this->kit_color( 'plate_glow', esc_html__( 'روشنایی گوشه', 'cnckaran-core' ), $root, '--ck-jo-glow: {{VALUE}};' );
		$lines = [ 'show_passes' => 'yes' ];
		$this->kit_heading( 'heading_passes', esc_html__( 'خط‌های مسیر ابزار', 'cnckaran-core' ), $lines );
		$this->kit_color( 'pass_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root, '--ck-jo-line: {{VALUE}};', $lines );
		$this->kit_color( 'pass_color_lit', esc_html__( 'رنگ زیر ماوس', 'cnckaran-core' ), $root, '--ck-jo-line-lit: {{VALUE}};', $lines );
		$this->kit_number( 'pass_strength', esc_html__( 'پررنگی', 'cnckaran-core' ), $root, '--ck-jo-strength: {{SIZE}};', [ 0.05, 1, 0.05 ], $lines );
		$this->kit_number( 'pass_count', esc_html__( 'تعداد', 'cnckaran-core' ), $root, '--ck-jo-count: {{SIZE}};', [ 1, 40 ], $lines );
		$this->kit_number( 'pass_step', esc_html__( 'فاصلهٔ خط‌ها', 'cnckaran-core' ), $root, '--ck-jo-step: {{SIZE}};', [ 4, 50 ], $lines );
		$this->kit_color( 'trace_color', esc_html__( 'رنگ نور دور قطعه', 'cnckaran-core' ), $root, '--ck-jo-spark: {{VALUE}};', $lines + [ 'show_trace' => 'yes' ] );
		$this->end_controls_section();

		$this->style_section( 'section_style_key', esc_html__( 'داخل زبانه در موبایل', 'cnckaran-core' ) );
		$this->kit_size( 'key_width', esc_html__( 'عرض ویجت داخل زبانه', 'cnckaran-core' ), $root, '--ck-jo-key-w: {{SIZE}}{{UNIT}};', [ 120, 700 ], [ 'size_units' => [ 'px', '%' ] ] );
		$this->kit_color( 'key_tile_bg', esc_html__( 'زمینهٔ کاشی‌ها', 'cnckaran-core' ), $root, '--ck-jo-key-bg: {{VALUE}};' );
		$this->kit_color( 'key_tile_color', esc_html__( 'رنگ متن کاشی‌ها', 'cnckaran-core' ), $root, '--ck-jo-key-color: {{VALUE}};' );
		$this->kit_color( 'key_tile_icon', esc_html__( 'رنگ آیکون کاشی‌ها', 'cnckaran-core' ), $root, '--ck-jo-key-icon: {{VALUE}};' );
		$this->end_controls_section();
	}
}
