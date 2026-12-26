<?php
namespace Cnckaran_Core\Widgets\Identity;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های سکشن برند. پیش‌فرض‌های طرح در assets/css/widgets/identity.css. */
trait Controls {

	private function register_content_controls(): void {
		$this->start_controls_section( 'section_identity', [ 'label' => esc_html__( 'سکشن', 'cnckaran-core' ) ] );
		$this->add_control( 'help', [
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => esc_html__( 'محتوا را مستقیم روی صفحه ویرایش کنید: چهار کانتینر دارد (لوگو، دربارهٔ برند، ادامه، شبکه‌ها) و هر ویجتی داخلشان می‌نشیند. قطعهٔ آبی با پهنای لوگو اندازه می‌شود؛ روی موبایل کل سکشن آبی می‌شود.', 'cnckaran-core' ),
			'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
		] );
		$this->add_control( 'fold', [
			'label'   => esc_html__( 'بخش ادامه', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'options' => [
				Config::CLOSED => esc_html__( 'بسته، با دکمه باز شود', 'cnckaran-core' ),
				Config::OPEN   => esc_html__( 'همیشه باز', 'cnckaran-core' ),
				Config::NONE   => esc_html__( 'بدون این بخش', 'cnckaran-core' ),
			],
			'default' => Config::CLOSED,
		] );
		$closed = [ 'fold' => Config::CLOSED ];
		$this->add_control( 'more_text', [ 'label' => esc_html__( 'متن دکمه', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'مشاهدهٔ بیشتر', 'cnckaran-core' ), 'condition' => $closed ] );
		$this->add_control( 'less_text', [ 'label' => esc_html__( 'متن دکمه وقتی باز است', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'بستن', 'cnckaran-core' ), 'condition' => $closed ] );
		$this->add_control( 'preview_fold', [
			'label'       => esc_html__( 'در ویرایشگر باز باشد', 'cnckaran-core' ),
			'description' => esc_html__( 'فقط برای ویرایش محتوا؛ روی سایت بسته شروع می‌شود.', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'default'     => 'yes',
			'condition'   => $closed,
		] );
		foreach ( [
			'show_passes'   => esc_html__( 'خط‌های مسیر ابزار', 'cnckaran-core' ),
			'show_entrance' => esc_html__( 'جا افتادن قطعه هنگام رسیدن', 'cnckaran-core' ),
			'show_trace'    => esc_html__( 'نور نارنجی دور قطعه', 'cnckaran-core' ),
			'show_light'    => esc_html__( 'نور دنبال ماوس', 'cnckaran-core' ),
			'show_halo'     => esc_html__( 'نقش نشان در موبایل', 'cnckaran-core' ),
		] as $id => $label ) {
			$this->add_control( $id, [ 'label' => $label, 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		}
		$this->add_control( 'aria_label', [ 'label' => esc_html__( 'نام بخش برای صفحه‌خوان', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '' ] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-id';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_layout', esc_html__( 'چیدمان', 'cnckaran-core' ) );
		$this->kit_size( 'min_height', esc_html__( 'کمینهٔ ارتفاع نوار', 'cnckaran-core' ), $root, '--ck-id-min: {{SIZE}}px;', [ 80, 400 ], $px );
		$this->kit_size( 'side', esc_html__( 'فاصلهٔ محتوا از کناره‌ها', 'cnckaran-core' ), $root, '--ck-id-side: {{SIZE}}px;', [ 0, 100 ], $px );
		$this->kit_size( 'columns_gap', esc_html__( 'فاصلهٔ ستون‌ها', 'cnckaran-core' ), $root, '--ck-id-col: {{SIZE}}px;', [ 0, 120 ], $px );
		$this->kit_size( 'story_top', esc_html__( 'فاصلهٔ بالای بخش ادامه', 'cnckaran-core' ), $root . ' .ck-id__slot--story', 'padding-top: {{SIZE}}px;', [ 0, 120 ], $px );
		$this->kit_size( 'gap', esc_html__( 'شکاف قطعه و نوار', 'cnckaran-core' ), $root, '--ck-id-gap: {{SIZE}}px;', [ 0, 40 ], $px );
		$this->kit_size( 'radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-id-r: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->kit_size( 'neck', esc_html__( 'طول زبانه', 'cnckaran-core' ), $root, '--ck-id-neck: {{SIZE}}px;', [ 30, 300 ], $px );
		$this->end_controls_section();

		$this->style_section( 'section_style_part', esc_html__( 'قطعهٔ آبی', 'cnckaran-core' ) );
		foreach ( [
			'part_color_1' => [ esc_html__( 'رنگ روشن (بالا)', 'cnckaran-core' ), '--ck-id-c1' ],
			'part_color_2' => [ esc_html__( 'رنگ میانی', 'cnckaran-core' ), '--ck-id-c2' ],
			'part_color_3' => [ esc_html__( 'رنگ تیره (پایین)', 'cnckaran-core' ), '--ck-id-c3' ],
			'rim_color_1'  => [ esc_html__( 'لبهٔ روشن', 'cnckaran-core' ), '--ck-id-rim1' ],
			'rim_color_2'  => [ esc_html__( 'لبهٔ تیره', 'cnckaran-core' ), '--ck-id-rim2' ],
			'light_color'  => [ esc_html__( 'نور روی قطعه', 'cnckaran-core' ), '--ck-id-light' ],
		] as $id => $row ) {
			$this->kit_color( $id, $row[0], $root, $row[1] . ': {{VALUE}};' );
		}
		$this->end_controls_section();

		$this->style_section( 'section_style_plate', esc_html__( 'نوار روشن', 'cnckaran-core' ) );
		$this->kit_color( 'plate_color', esc_html__( 'رنگ زمینه', 'cnckaran-core' ), $root, '--ck-id-plate: {{VALUE}};' );
		$lines = [ 'show_passes' => 'yes' ];
		$this->kit_heading( 'heading_passes', esc_html__( 'خط‌های مسیر ابزار', 'cnckaran-core' ), $lines );
		$this->kit_color( 'pass_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root, '--ck-id-line: {{VALUE}};', $lines );
		$this->kit_color( 'pass_color_lit', esc_html__( 'رنگ زیر ماوس', 'cnckaran-core' ), $root, '--ck-id-line-lit: {{VALUE}};', $lines );
		$this->kit_number( 'pass_strength', esc_html__( 'پررنگی', 'cnckaran-core' ), $root, '--ck-id-strength: {{SIZE}};', [ 0.05, 1, 0.05 ], $lines );
		$this->kit_number( 'pass_count', esc_html__( 'تعداد', 'cnckaran-core' ), $root, '--ck-id-count: {{SIZE}};', [ 1, 20 ], $lines );
		$this->kit_number( 'pass_step', esc_html__( 'فاصلهٔ خط‌ها', 'cnckaran-core' ), $root, '--ck-id-step: {{SIZE}};', [ 3, 40 ], $lines );
		$this->kit_color( 'trace_color', esc_html__( 'رنگ نور متحرک', 'cnckaran-core' ), $root, '--ck-id-spark: {{VALUE}};', [ 'show_trace' => 'yes' ] );
		$this->end_controls_section();

		$this->style_section( 'section_style_more', esc_html__( 'دکمهٔ مشاهدهٔ بیشتر', 'cnckaran-core' ), [ 'fold' => Config::CLOSED ] );
		$this->kit_typography( 'more_typography', $root . ' .ck-id__more' );
		$this->kit_color( 'more_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root, '--ck-id-more-color: {{VALUE}};' );
		$this->kit_color( 'more_color_hover', esc_html__( 'رنگ زیر ماوس', 'cnckaran-core' ), $root, '--ck-id-more-hover: {{VALUE}};' );
		$this->kit_color( 'more_color_stacked', esc_html__( 'رنگ در موبایل (روی آبی)', 'cnckaran-core' ), $root, '--ck-id-more-stacked: {{VALUE}};' );
		$this->end_controls_section();

		$this->style_section( 'section_style_stacked', esc_html__( 'موبایل (روی آبی)', 'cnckaran-core' ) );
		$this->kit_color( 'stacked_text', esc_html__( 'رنگ متن', 'cnckaran-core' ), $root, '--ck-id-text: {{VALUE}};' );
		$this->kit_color( 'halo_color', esc_html__( 'رنگ نقش نشان', 'cnckaran-core' ), $root, '--ck-id-halo: {{VALUE}};', [ 'show_halo' => 'yes' ] );
		$this->kit_color( 'tile_bg', esc_html__( 'زمینهٔ دکمهٔ شبکه‌ها', 'cnckaran-core' ), $root, '--ck-id-tile: {{VALUE}};' );
		$this->kit_color( 'tile_ring', esc_html__( 'خط دور دکمهٔ شبکه‌ها', 'cnckaran-core' ), $root, '--ck-id-tile-ring: {{VALUE}};' );
		$this->kit_color( 'tile_text', esc_html__( 'رنگ متن دکمهٔ شبکه‌ها', 'cnckaran-core' ), $root, '--ck-id-tile-text: {{VALUE}};' );
		$this->end_controls_section();
	}
}
