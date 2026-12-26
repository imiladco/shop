<?php
namespace Cnckaran_Core\Widgets\Links;

use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Support\Terms;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های فهرست لینک. پیش‌فرض‌های طرح در assets/css/widgets/links.css. */
trait Controls {

	private function register_content_controls(): void {
		$this->start_controls_section( 'section_title', [ 'label' => esc_html__( 'عنوان', 'cnckaran-core' ) ] );
		$this->add_control( 'title', [
			'label'       => esc_html__( 'عنوان', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => esc_html__( 'دسترسی سریع', 'cnckaran-core' ),
			'dynamic'     => [ 'active' => true ],
			'label_block' => true,
		] );
		$this->add_control( 'title_tag', [
			'label'   => esc_html__( 'تگ HTML', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'h3',
			'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div' ],
		] );
		$this->own_icon_controls( 'title_icon', esc_html__( 'آیکون عنوان', 'cnckaran-core' ), 'grid' );
		$this->add_control( 'fold', [
			'label'       => esc_html__( 'تا شدن (آکاردئون)', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'mobile',
			'separator'   => 'before',
			'options'     => [
				'none'   => esc_html__( 'همیشه باز', 'cnckaran-core' ),
				'mobile' => esc_html__( 'روی موبایل', 'cnckaran-core' ),
				'tablet' => esc_html__( 'روی موبایل و تبلت', 'cnckaran-core' ),
			],
			'condition'   => [ 'title!' => '' ],
		] );
		$this->end_controls_section();

		$categories = [ 'source' => Config::CATEGORIES ];
		$this->start_controls_section( 'section_links', [ 'label' => esc_html__( 'لینک‌ها', 'cnckaran-core' ) ] );
		$this->add_control( 'source', [
			'label'   => esc_html__( 'منبع', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => Config::MANUAL,
			'options' => [
				Config::MANUAL     => esc_html__( 'فهرست دستی', 'cnckaran-core' ),
				Config::MENU       => esc_html__( 'منوی وردپرس', 'cnckaran-core' ),
				Config::CATEGORIES => esc_html__( 'دسته‌های محصول', 'cnckaran-core' ),
			],
		] );

		$link = new Repeater();
		$link->add_control( 'link_text', [
			'label'       => esc_html__( 'متن', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => esc_html__( 'لینک تازه', 'cnckaran-core' ),
			'dynamic'     => [ 'active' => true ],
			'label_block' => true,
		] );
		$link->add_control( 'link_url', [
			'label'   => esc_html__( 'لینک', 'cnckaran-core' ),
			'type'    => Controls_Manager::URL,
			'dynamic' => [ 'active' => true ],
		] );
		$this->item_icon_controls( $link, 'link_icon', esc_html__( 'آیکون', 'cnckaran-core' ), '' );

		$this->add_control( 'links', [
			'label'       => esc_html__( 'فهرست', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $link->get_controls(),
			'title_field' => '{{{ link_text }}}',
			'default'     => array_map( static function ( $text ) {
				return [ 'link_text' => $text ];
			}, [
				__( 'فروشگاه', 'cnckaran-core' ), __( 'پیگیری سفارش', 'cnckaran-core' ), __( 'روش‌های ارسال', 'cnckaran-core' ),
				__( 'سوالات متداول', 'cnckaran-core' ), __( 'تماس با ما', 'cnckaran-core' ), __( 'بلاگ', 'cnckaran-core' ),
				__( 'دربارهٔ ما', 'cnckaran-core' ), __( 'قوانین و مقررات', 'cnckaran-core' ), __( 'حریم خصوصی', 'cnckaran-core' ),
			] ),
			'condition'   => [ 'source' => Config::MANUAL ],
		] );
		$this->add_control( 'menu', [
			'label'       => esc_html__( 'منو', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'options'     => $this->menu_options(),
			'default'     => '',
			'description' => esc_html__( 'فقط سطح اول منو نمایش داده می‌شود.', 'cnckaran-core' ),
			'condition'   => [ 'source' => Config::MENU ],
		] );
		$this->add_control( 'categories', [
			'label'       => esc_html__( 'دسته‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT2,
			'multiple'    => true,
			'label_block' => true,
			'options'     => Terms::editor_options( 'product_cat' ),
			'default'     => [],
			'description' => esc_html__( 'به همین ترتیب نمایش داده می‌شوند. خالی = خودکار.', 'cnckaran-core' ),
			'condition'   => $categories,
		] );
		$this->add_control( 'level', [
			'label'     => esc_html__( 'سطح', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'parents',
			'options'   => [ 'parents' => esc_html__( 'فقط دسته‌های اصلی', 'cnckaran-core' ), 'all' => esc_html__( 'همهٔ دسته‌ها', 'cnckaran-core' ) ],
			'condition' => $categories,
		] );
		$this->add_control( 'limit', [
			'label'     => esc_html__( 'بیشینهٔ تعداد', 'cnckaran-core' ),
			'type'      => Controls_Manager::NUMBER,
			'default'   => 12,
			'min'       => 1,
			'max'       => 60,
			'condition' => $categories,
		] );
		$this->add_control( 'hide_empty', [
			'label'     => esc_html__( 'پنهان کردن دستهٔ خالی', 'cnckaran-core' ),
			'type'      => Controls_Manager::SWITCHER,
			'default'   => 'yes',
			'condition' => $categories,
		] );
		$this->add_control( 'show_count', [
			'label'     => esc_html__( 'تعداد محصول', 'cnckaran-core' ),
			'type'      => Controls_Manager::SWITCHER,
			'condition' => $categories,
		] );
		$this->add_control( 'category_image', [
			'label'     => esc_html__( 'تصویر دسته به‌جای آیکون', 'cnckaran-core' ),
			'type'      => Controls_Manager::SWITCHER,
			'condition' => $categories,
		] );
		$this->own_icon_controls( 'shared_icon', esc_html__( 'آیکون همهٔ لینک‌ها', 'cnckaran-core' ), '' );
		$this->end_controls_section();
	}

	/** همان انتخاب آیکون ردیف‌ها، برای خود ویجت */
	private function own_icon_controls( string $prefix, string $label, string $default ): void {
		$this->add_control( $prefix . '_type', [
			'label'     => $label,
			'type'      => Controls_Manager::SELECT,
			'default'   => '' !== $default ? 'design' : 'none',
			'separator' => 'before',
			'options'   => [
				'none'   => esc_html__( 'بدون آیکون', 'cnckaran-core' ),
				'design' => esc_html__( 'آیکون‌های طرح', 'cnckaran-core' ),
				'custom' => esc_html__( 'انتخاب از کتابخانه / آپلود SVG', 'cnckaran-core' ),
			],
		] );
		$this->add_control( $prefix . '_design', [
			'label'     => esc_html__( 'آیکون طرح', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => '' !== $default ? $default : 'check',
			'options'   => Icons::options(),
			'condition' => [ $prefix . '_type' => 'design' ],
		] );
		$this->add_control( $prefix, [
			'label'     => esc_html__( 'انتخاب آیکون', 'cnckaran-core' ),
			'type'      => Controls_Manager::ICONS,
			'skin'      => 'inline',
			'condition' => [ $prefix . '_type' => 'custom' ],
		] );
	}

	/** فقط در پیشخوان؛ روی سایت خواندن منوها برای ثبت کنترل بیهوده است */
	private function menu_options(): array {
		$options = [ '' => esc_html__( 'انتخاب کنید', 'cnckaran-core' ) ];
		if ( is_admin() && function_exists( 'wp_get_nav_menus' ) ) {
			foreach ( wp_get_nav_menus() as $menu ) {
				$options[ $menu->term_id ] = $menu->name;
			}
		}

		return $options;
	}

	private function register_style_controls(): void {
		$root  = '{{WRAPPER}} .ck-ln';
		$link  = $root . ' .ck-ln__link';
		$hover = $link . ':hover';
		$title = $root . ' .ck-ln__title';

		$this->style_section( 'section_style_title', esc_html__( 'عنوان', 'cnckaran-core' ), [ 'title!' => '' ] );
		$this->kit_typography( 'title_typography', $title );
		$this->kit_color( 'title_color', esc_html__( 'رنگ', 'cnckaran-core' ), $title );
		$this->kit_size( 'title_gap', esc_html__( 'فاصله تا لینک‌ها', 'cnckaran-core' ), $root, '--ck-ln-title-gap: {{SIZE}}px;', [ 0, 60 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_heading( 'heading_title_icon', esc_html__( 'آیکون', 'cnckaran-core' ) );
		$this->kit_size( 'title_icon_size', esc_html__( 'اندازه', 'cnckaran-core' ), $root . ' .ck-ln__title-icon', 'font-size: {{SIZE}}px;', [ 8, 60 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_color( 'title_icon_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root . ' .ck-ln__title-icon' );
		$this->kit_size( 'title_icon_gap', esc_html__( 'فاصله از عنوان', 'cnckaran-core' ), $title, 'gap: {{SIZE}}px;', [ 0, 40 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_heading( 'heading_fold', esc_html__( 'حالت تاشو', 'cnckaran-core' ), [ 'fold!' => 'none' ] );
		$this->kit_size( 'fold_height', esc_html__( 'ارتفاع سطر عنوان', 'cnckaran-core' ), $root, '--ck-ln-fold-h: {{SIZE}}px;', [ 30, 100 ], [ 'size_units' => [ 'px' ], 'condition' => [ 'fold!' => 'none' ] ] );
		$this->kit_color( 'fold_line', esc_html__( 'خط زیر', 'cnckaran-core' ), $root, '--ck-ln-fold-line: {{VALUE}};', [ 'fold!' => 'none' ] );
		$this->kit_color( 'chevron_color', esc_html__( 'رنگ فلش', 'cnckaran-core' ), $root . ' .ck-ln__chevron', 'color: {{VALUE}};', [ 'fold!' => 'none' ] );
		$this->kit_size( 'chevron_size', esc_html__( 'اندازهٔ فلش', 'cnckaran-core' ), $root . ' .ck-ln__chevron', 'font-size: {{SIZE}}px;', [ 8, 40 ], [ 'size_units' => [ 'px' ], 'condition' => [ 'fold!' => 'none' ] ] );
		$this->end_controls_section();

		$this->style_section( 'section_style_layout', esc_html__( 'چیدمان', 'cnckaran-core' ) );
		$this->add_responsive_control( 'rows', [
			'label'       => esc_html__( 'تعداد لینک در هر ستون', 'cnckaran-core' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 1,
			'max'         => 30,
			'placeholder' => 3,
			'description' => esc_html__( 'لینک بعدی ستون تازه‌ای کنارش باز می‌کند. موبایل اگر خالی باشد خودکار دو ستونه می‌شود.', 'cnckaran-core' ),
			'selectors'   => [ $root => '--ck-ln-rows: {{VALUE}};' ],
		] );
		$this->kit_size( 'row_height', esc_html__( 'ارتفاع هر سطر', 'cnckaran-core' ), $root, '--ck-ln-row: {{SIZE}}px;', [ 20, 90 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'column_gap', esc_html__( 'فاصلهٔ ستون‌ها', 'cnckaran-core' ), $root . ' .ck-ln__list', 'column-gap: {{SIZE}}{{UNIT}};' );
		$this->kit_size( 'indent', esc_html__( 'تورفتگی فهرست', 'cnckaran-core' ), $root, '--ck-ln-indent: {{SIZE}}px;', [ 0, 80 ], [
			'size_units'  => [ 'px' ],
			'description' => esc_html__( 'لینک‌های بی‌آیکون زیر متن عنوان می‌ایستند؛ برای «دستهٔ محصولات» که آیکون دارد صفر است.', 'cnckaran-core' ),
		] );
		$this->add_responsive_control( 'stretch', [
			'label'                => esc_html__( 'عرض ستون‌ها', 'cnckaran-core' ),
			'type'                 => Controls_Manager::CHOOSE,
			'options'              => [
				'fit'  => [ 'title' => esc_html__( 'اندازهٔ متن', 'cnckaran-core' ), 'icon' => 'eicon-shrink' ],
				'full' => [ 'title' => esc_html__( 'هم‌عرض، تمام فضا', 'cnckaran-core' ), 'icon' => 'eicon-grow' ],
			],
			'selectors_dictionary' => [ 'fit' => 'max-content', 'full' => 'minmax(0, 1fr)' ],
			'selectors'            => [ $root . ' .ck-ln__list' => 'grid-auto-columns: {{VALUE}};' ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_link', esc_html__( 'لینک', 'cnckaran-core' ) );
		$this->kit_typography( 'link_typography', $link );
		$this->kit_states( 'link_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $link, $root ) {
				$this->kit_color( 'link_color', esc_html__( 'رنگ', 'cnckaran-core' ), $link );
				$this->kit_color( 'icon_color', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $root . ' .ck-ln__icon' );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $hover, $root ) {
				$this->kit_color( 'link_color_hover', esc_html__( 'رنگ', 'cnckaran-core' ), $hover );
				$this->kit_color( 'icon_color_hover', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $hover . ' .ck-ln__icon' );
				$this->kit_color( 'mark_color', esc_html__( 'خط کوتاه کنار لینک', 'cnckaran-core' ), $root, '--ck-ln-mark: {{VALUE}};' );
			} ],
			'active' => [ esc_html__( 'صفحهٔ فعلی', 'cnckaran-core' ), function () use ( $root ) {
				$this->kit_color( 'link_color_active', esc_html__( 'رنگ', 'cnckaran-core' ), $root, '--ck-ln-current: {{VALUE}};' );
			} ],
		] );
		$this->kit_size( 'icon_size', esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), $root, '--ck-ln-icon: {{SIZE}}px;', [ 8, 80 ], [ 'size_units' => [ 'px' ], 'separator' => 'before' ] );
		$this->kit_size( 'icon_gap', esc_html__( 'آیکون ↔ متن', 'cnckaran-core' ), $link, 'gap: {{SIZE}}px;', [ 0, 40 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_color( 'count_color', esc_html__( 'رنگ تعداد', 'cnckaran-core' ), $root . ' .ck-ln__count', 'color: {{VALUE}};', [ 'show_count' => 'yes' ] );
		$this->add_control( 'icons_original_colors', [
			'label'       => esc_html__( 'حفظ رنگ‌های اصلی SVGها', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'description' => esc_html__( 'برای آیکون چندرنگ آپلودی.', 'cnckaran-core' ),
		] );
		$this->end_controls_section();
	}
}
