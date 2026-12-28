<?php
namespace Cnckaran_Core\Widgets\Brands;

use Cnckaran_Core\Support\Terms;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های برندها. پیش‌فرض‌های طرح در assets/css/widgets/brands.css. */
trait Controls {

	private function register_content_controls(): void {
		$manual   = [ 'source' => Config::MANUAL ];
		$taxonomy = [ 'source' => Config::TAXONOMY ];

		$this->start_controls_section( 'section_brands', [ 'label' => esc_html__( 'برندها', 'cnckaran-core' ) ] );

		$this->add_control( 'source', [
			'label'   => esc_html__( 'منبع', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => Config::MANUAL,
			'options' => [
				Config::MANUAL   => esc_html__( 'فهرست دستی', 'cnckaran-core' ),
				Config::GALLERY  => esc_html__( 'انتخاب گروهی لوگوها', 'cnckaran-core' ),
				Config::TAXONOMY => esc_html__( 'برندهای ووکامرس', 'cnckaran-core' ),
			],
		] );

		$brand = new Repeater();
		$brand->add_control( 'brand_name', [
			'label'       => esc_html__( 'نام', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => '',
			'label_block' => true,
			'description' => esc_html__( 'تا لوگو نگذارید خود نام نمایش داده می‌شود.', 'cnckaran-core' ),
		] );
		$brand->add_control( 'brand_image', [
			'label'   => esc_html__( 'لوگو', 'cnckaran-core' ),
			'type'    => Controls_Manager::MEDIA,
			'dynamic' => [ 'active' => true ],
		] );
		$brand->add_control( 'brand_scale', [
			'label'       => esc_html__( 'بیشینهٔ عرض لوگو (٪)', 'cnckaran-core' ),
			'type'        => Controls_Manager::SLIDER,
			'size_units'  => [ '%' ],
			'range'       => [ '%' => [ 'min' => 10, 'max' => 100 ] ],
			'description' => esc_html__( 'برای هم‌وزن دیده شدن لوگوهای کشیده و مربعی.', 'cnckaran-core' ),
		] );
		$brand->add_control( 'brand_note', [
			'label' => esc_html__( 'نوشتهٔ زیر لوگو', 'cnckaran-core' ),
			'type'  => Controls_Manager::TEXT,
		] );
		$brand->add_control( 'brand_link', [
			'label'   => esc_html__( 'لینک', 'cnckaran-core' ),
			'type'    => Controls_Manager::URL,
			'dynamic' => [ 'active' => true ],
		] );

		$names = [ 'DMG MORI', 'MAZAK', 'OKUMA', 'HAAS', 'FANUC', 'MAKINO', 'HYUNDAI WIA', 'CITIZEN', 'NAKAMURA-TOME', 'TAKISAWA', 'TAKAMAZ', 'TORNOS', 'EMAG', 'HARDINGE', 'GOODWAY', 'TAKANG' ];
		$this->add_control( 'brands', [
			'label'       => esc_html__( 'فهرست', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $brand->get_controls(),
			'title_field' => '{{{ brand_name }}}',
			'default'     => array_map( static function ( $name ) {
				return [ 'brand_name' => $name, 'brand_note' => 'DMG MORI' === $name ? 'MORI SEIKI' : '' ];
			}, $names ),
			'condition'   => $manual,
		] );
		$this->add_control( 'gallery', [
			'label'       => esc_html__( 'لوگوها', 'cnckaran-core' ),
			'type'        => Controls_Manager::GALLERY,
			'default'     => [],
			'show_label'  => false,
			'description' => esc_html__( 'نام هر برند از «متن جایگزین» همان تصویر خوانده می‌شود.', 'cnckaran-core' ),
			'condition'   => [ 'source' => Config::GALLERY ],
		] );

		$this->add_control( 'taxonomy', [
			'label'     => esc_html__( 'طبقه‌بندی', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'product_brand',
			'options'   => ( is_admin() ? Terms::product_taxonomies() : [] ) + [ 'product_brand' => esc_html__( 'برند', 'cnckaran-core' ) ],
			'condition' => $taxonomy,
		] );
		$this->add_control( 'limit', [
			'label'     => esc_html__( 'بیشینهٔ تعداد', 'cnckaran-core' ),
			'type'      => Controls_Manager::NUMBER,
			'default'   => 16,
			'min'       => 1,
			'max'       => 60,
			'condition' => $taxonomy,
		] );
		$this->add_control( 'hide_empty', [
			'label'     => esc_html__( 'فقط برندهای دارای محصول', 'cnckaran-core' ),
			'type'      => Controls_Manager::SWITCHER,
			'default'   => 'yes',
			'condition' => $taxonomy,
		] );

		$this->add_control( 'image_size', [
			'label'     => esc_html__( 'اندازهٔ فایل لوگو', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'medium',
			'options'   => [ 'thumbnail' => esc_html__( 'بندانگشتی', 'cnckaran-core' ), 'medium' => esc_html__( 'متوسط', 'cnckaran-core' ), 'full' => esc_html__( 'اصلی', 'cnckaran-core' ) ],
			'separator' => 'before',
		] );
		$this->add_control( 'aria_label', [
			'label'       => esc_html__( 'نام فهرست برای صفحه‌خوان', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => esc_html__( 'برندها', 'cnckaran-core' ),
		] );
		$this->end_controls_section();

		$fits = [ 'fits' => 'yes' ];
		$text = function ( string $id, string $label, string $default, string $about = '' ) use ( $fits ): void {
			$this->add_control( $id, [ 'label' => $label, 'type' => Controls_Manager::TEXT, 'default' => $default, 'label_block' => true, 'description' => $about, 'condition' => $fits ] );
		};
		$this->start_controls_section( 'section_fits', [ 'label' => esc_html__( 'قطعه‌های هر برند', 'cnckaran-core' ) ] );
		$this->add_control( 'fits', [
			'label'       => esc_html__( 'تعداد قطعه‌های هر برند', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'default'     => 'yes',
			'description' => esc_html__( 'برند با نامش پیدا می‌شود؛ «نوشتهٔ زیر لوگو» هم نام دوم همان برند حساب می‌شود.', 'cnckaran-core' ),
		] );
		$this->add_control( 'tap', [
			'label'       => esc_html__( 'با زدن برند', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'panel',
			'options'     => [ 'panel' => esc_html__( 'قطعه‌هایش همان‌جا باز شود', 'cnckaran-core' ), 'page' => esc_html__( 'به صفحهٔ برند برود', 'cnckaran-core' ) ],
			'description' => esc_html__( 'صفحهٔ هر برند، لینک همان ردیف است.', 'cnckaran-core' ),
			'condition'   => $fits,
		] );
		$this->add_control( 'fits_taxonomy', [
			'label'     => esc_html__( 'از کدام ویژگی محصول', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'pa_machine-brand',
			'options'   => ( is_admin() ? Terms::product_taxonomies() : [] ) + [ 'pa_machine-brand' => esc_html__( 'برند دستگاه', 'cnckaran-core' ) ],
			'condition' => $fits,
		] );
		$this->add_control( 'fits_max', [ 'label' => esc_html__( 'بیشینهٔ قطعه در پنل', 'cnckaran-core' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 24, 'default' => 8, 'condition' => $fits ] );
		$text( 'count_text', esc_html__( 'تعداد روی کاشی', 'cnckaran-core' ), esc_html__( '{n} قطعه', 'cnckaran-core' ) );
		$text( 'none_text', esc_html__( 'کاشیِ بدون قطعه', 'cnckaran-core' ), esc_html__( 'با استعلام', 'cnckaran-core' ) );
		$text( 'fits_title', esc_html__( 'عنوان پنل، پیش از نام برند', 'cnckaran-core' ), esc_html__( 'قطعه‌های سازگار با', 'cnckaran-core' ) );
		$text( 'fits_empty', esc_html__( 'عنوان پنلِ بدون قطعه', 'cnckaran-core' ), esc_html__( 'قطعه برای', 'cnckaran-core' ) );
		$text( 'all_text', esc_html__( 'لینک صفحهٔ برند', 'cnckaran-core' ), esc_html__( 'همهٔ قطعه‌های این برند', 'cnckaran-core' ), esc_html__( 'وقتی قطعه‌ها از بیشینه بیشترند و کاشی لینک دارد.', 'cnckaran-core' ) );
		$text( 'ask_text', esc_html__( 'دکمهٔ استعلام', 'cnckaran-core' ), esc_html__( 'استعلام قطعهٔ دیگر', 'cnckaran-core' ) );
		$this->add_control( 'ask_link', [ 'label' => esc_html__( 'لینک استعلام', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'default' => [ 'url' => '#quote' ], 'condition' => $fits ] );
		$text( 'ask_want', esc_html__( 'متن آمادهٔ استعلام', 'cnckaran-core' ), esc_html__( 'قطعه برای {brand}', 'cnckaran-core' ), esc_html__( 'در پنجرهٔ استعلام نوشته می‌شود.', 'cnckaran-core' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_skeleton', [ 'label' => esc_html__( 'اسکلتون', 'cnckaran-core' ) ] );
		$this->add_control( 'skeleton', [
			'label'       => esc_html__( 'اسکلتون تا رسیدن لوگو', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'default'     => 'yes',
		] );
		$this->add_skeleton_preview();
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root  = '{{WRAPPER}} .ck-br';
		$tile  = $root . ' .ck-br__tile';
		$hover = $tile . ':hover';
		$logo  = $root . ' .ck-br__logo';

		$this->style_section( 'section_style_layout', esc_html__( 'چیدمان', 'cnckaran-core' ) );
		$this->add_responsive_control( 'layout', [
			'label'                => esc_html__( 'چیدمان', 'cnckaran-core' ),
			'type'                 => Controls_Manager::CHOOSE,
			'default'              => 'grid',
			'tablet_default'       => 'scroll',
			'mobile_default'       => 'scroll',
			'toggle'               => false,
			'options'              => [
				'grid'   => [ 'title' => esc_html__( 'شبکه', 'cnckaran-core' ), 'icon' => 'eicon-gallery-grid' ],
				'scroll' => [ 'title' => esc_html__( 'ردیف کشیدنی', 'cnckaran-core' ), 'icon' => 'eicon-slider-push' ],
			],
			'selectors_dictionary' => [
				'grid'   => '--ck-br-flow: row; --ck-br-cols: repeat(var(--ck-br-n), minmax(0, 1fr)); --ck-br-rows: none; --ck-br-over: visible; --ck-br-pull: 0px;',
				'scroll' => '--ck-br-flow: column; --ck-br-cols: none; --ck-br-rows: repeat(var(--ck-br-lines), auto); --ck-br-over: auto; --ck-br-pull: var(--ck-br-bleed);',
			],
			'selectors'            => [ $root => '{{VALUE}}' ],
		] );
		$this->add_responsive_control( 'columns', [
			'label'       => esc_html__( 'ستون‌های شبکه', 'cnckaran-core' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 1,
			'max'         => 12,
			'placeholder' => 8,
			'selectors'   => [ $root => '--ck-br-n: {{VALUE}};' ],
		] );
		$this->add_responsive_control( 'lines', [
			'label'       => esc_html__( 'تعداد ردیف کشیدنی', 'cnckaran-core' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 1,
			'max'         => 4,
			'placeholder' => 2,
			'selectors'   => [ $root => '--ck-br-lines: {{VALUE}};' ],
		] );
		$this->kit_size( 'tile_width', esc_html__( 'عرض کاشی در ردیف کشیدنی', 'cnckaran-core' ), $root, '--ck-br-w: {{SIZE}}px;', [ 60, 260 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'bleed', esc_html__( 'بیرون‌زدگی ردیف کشیدنی از لبه‌ها', 'cnckaran-core' ), $root, '--ck-br-bleed: {{SIZE}}px;', [ 0, 60 ], [
			'size_units'  => [ 'px' ],
			'description' => esc_html__( 'برابر فاصلهٔ کناری صفحه بگذارید تا لوگوها تا لبهٔ نمایشگر بروند.', 'cnckaran-core' ),
		] );
		$this->kit_size( 'gap', esc_html__( 'فاصلهٔ کاشی‌ها', 'cnckaran-core' ), $root, '--ck-br-gap: {{SIZE}}px;', [ 0, 60 ], [ 'size_units' => [ 'px' ] ] );
		$this->end_controls_section();

		$this->style_section( 'section_style_tile', esc_html__( 'کاشی', 'cnckaran-core' ) );
		$this->kit_size( 'tile_height', esc_html__( 'ارتفاع', 'cnckaran-core' ), $tile, 'height: {{SIZE}}px;', [ 40, 260 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_padding( 'tile_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $tile );
		$this->kit_radius( 'tile_radius', $tile );
		$this->kit_size( 'ring_width', esc_html__( 'ضخامت خط دور', 'cnckaran-core' ), $root, '--ck-br-ring-w: {{SIZE}}px;', [ 0, 6, 0.5 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_states( 'tile_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $root, $tile ) {
				$this->kit_background( 'tile_bg', $tile );
				$this->kit_color( 'ring_color', esc_html__( 'رنگ خط دور', 'cnckaran-core' ), $root, '--ck-br-ring: {{VALUE}};' );
				$this->kit_color( 'tile_shadow_color', esc_html__( 'رنگ سایه', 'cnckaran-core' ), $tile, '--ck-br-shadow: {{VALUE}};' );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $hover ) {
				$this->kit_background( 'tile_bg_hover', $hover );
				$this->kit_color( 'ring_color_hover', esc_html__( 'رنگ خط دور', 'cnckaran-core' ), $hover, '--ck-br-ring: {{VALUE}};' );
				$this->kit_color( 'tile_shadow_color_hover', esc_html__( 'رنگ سایه', 'cnckaran-core' ), $hover, '--ck-br-shadow: {{VALUE}};' );
			} ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_logo', esc_html__( 'لوگو', 'cnckaran-core' ) );
		$this->add_control( 'logo_width', [
			'label'       => esc_html__( 'بیشینهٔ عرض', 'cnckaran-core' ),
			'type'        => Controls_Manager::SLIDER,
			'size_units'  => [ '%', 'px' ],
			'range'       => [ '%' => [ 'min' => 10, 'max' => 100 ], 'px' => [ 'min' => 20, 'max' => 240 ] ],
			'selectors'   => [ $logo => 'max-width: {{SIZE}}{{UNIT}};' ],
			'description' => esc_html__( 'عرضی که برای خود یک برند نوشته شده مقدم است.', 'cnckaran-core' ),
		] );
		$this->kit_size( 'logo_height', esc_html__( 'بیشینهٔ ارتفاع', 'cnckaran-core' ), $logo, 'max-height: {{SIZE}}{{UNIT}};', [ 10, 160 ], [ 'size_units' => [ 'px', '%' ] ] );
		$this->kit_states( 'logo_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $root ) {
				$this->kit_number( 'logo_gray', esc_html__( 'بی‌رنگی', 'cnckaran-core' ), $root, '--ck-br-gray: {{SIZE}};', [ 0, 1, 0.05 ] );
				$this->kit_number( 'logo_opacity', esc_html__( 'شفافیت', 'cnckaran-core' ), $root, '--ck-br-opacity: {{SIZE}};', [ 0.1, 1, 0.02 ] );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $hover ) {
				$this->kit_number( 'logo_gray_hover', esc_html__( 'بی‌رنگی', 'cnckaran-core' ), $hover, '--ck-br-gray: {{SIZE}};', [ 0, 1, 0.05 ] );
				$this->kit_number( 'logo_opacity_hover', esc_html__( 'شفافیت', 'cnckaran-core' ), $hover, '--ck-br-opacity: {{SIZE}};', [ 0.1, 1, 0.02 ] );
			} ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_text', esc_html__( 'نوشته‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'name_typography', $root . ' .ck-br__name' );
		$this->kit_color( 'name_color', esc_html__( 'رنگ نام (وقتی لوگو نیست)', 'cnckaran-core' ), $root . ' .ck-br__name' );
		$this->kit_heading( 'heading_note', esc_html__( 'نوشتهٔ زیر لوگو', 'cnckaran-core' ) );
		$this->kit_typography( 'note_typography', $root . ' .ck-br__note' );
		$this->kit_color( 'note_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root . ' .ck-br__note' );
		$this->kit_size( 'note_gap', esc_html__( 'فاصله از لوگو', 'cnckaran-core' ), $tile, 'gap: {{SIZE}}px;', [ 0, 30 ], [ 'size_units' => [ 'px' ] ] );
		$this->end_controls_section();

		$has   = [ 'fits' => 'yes' ];
		$count = $root . ' .ck-br__count';
		$open  = $root . ' .ck-br__tile[aria-expanded=true]';
		$this->style_section( 'section_style_count', esc_html__( 'تعداد قطعه', 'cnckaran-core' ), $has );
		$this->kit_typography( 'count_typography', $count );
		$this->kit_color( 'count_color', esc_html__( 'رنگ', 'cnckaran-core' ), $count );
		$this->kit_color( 'count_color_open', esc_html__( 'رنگ در هاور و برندِ باز', 'cnckaran-core' ), $root . ' .ck-br__tile:is(:hover, [aria-expanded=true]) .ck-br__count' );
		$this->kit_color( 'ring_color_open', esc_html__( 'خط دور برندِ باز', 'cnckaran-core' ), $open, '--ck-br-ring: {{VALUE}};' );
		$this->end_controls_section();

		$panel = $root . ' .ck-br__fits section';
		$fit   = $root . ' .ck-br__fit';
		$this->style_section( 'section_style_fits', esc_html__( 'پنل قطعه‌ها', 'cnckaran-core' ), $has );
		$this->kit_background( 'panel_bg', $panel );
		$this->kit_padding( 'panel_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $panel );
		$this->kit_radius( 'panel_radius', $panel );
		$this->kit_typography( 'panel_title_typography', $root . ' .ck-br__title' );
		$this->kit_color( 'panel_title_color', esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $root . ' .ck-br__title' );
		$this->kit_heading( 'heading_fit', esc_html__( 'کارت قطعه', 'cnckaran-core' ) );
		$this->add_responsive_control( 'fits_columns', [ 'label' => esc_html__( 'ستون‌ها', 'cnckaran-core' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 6, 'placeholder' => 4, 'selectors' => [ $root . ' .ck-br__parts' => 'grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ] ] );
		$this->kit_background( 'fit_bg', $fit );
		$this->kit_radius( 'fit_radius', $fit );
		$this->kit_typography( 'fit_name_typography', $root . ' .ck-br__part' );
		$this->kit_color( 'fit_name_color', esc_html__( 'رنگ نام', 'cnckaran-core' ), $root . ' .ck-br__part' );
		$this->kit_typography( 'fit_price_typography', $root . ' .ck-br__cost' );
		$this->kit_color( 'fit_price_color', esc_html__( 'رنگ قیمت', 'cnckaran-core' ), $root . ' .ck-br__cost' );
		$ask = $root . ' .ck-br__ask';
		$this->kit_heading( 'heading_ask', esc_html__( 'دکمهٔ استعلام', 'cnckaran-core' ) );
		$this->kit_typography( 'ask_typography', $ask );
		$this->kit_radius( 'ask_radius', $ask );
		$build = function ( string $state ) use ( $ask ): callable {
			return function ( string $suffix ) use ( $ask, $state ) {
				$this->kit_color( 'ask_color' . $suffix, esc_html__( 'رنگ متن', 'cnckaran-core' ), $ask . $state );
				$this->kit_color( 'ask_bg' . $suffix, esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $ask . $state, 'background-color: {{VALUE}};' );
			};
		};
		$this->kit_states( 'ask_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( ':hover' ) ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_skeleton', esc_html__( 'اسکلتون', 'cnckaran-core' ), [ 'skeleton' => 'yes' ] );
		$this->add_skeleton_look( $root );
		$this->kit_size( 'skeleton_height', esc_html__( 'ارتفاع شکل', 'cnckaran-core' ), $root, '--ck-br-sk-h: {{SIZE}}px;', [ 6, 80 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'skeleton_radius', esc_html__( 'گردی شکل', 'cnckaran-core' ), $root, '--ck-sk-radius: {{SIZE}}px;', [ 0, 40 ], [ 'size_units' => [ 'px' ] ] );
		$this->end_controls_section();
	}
}
