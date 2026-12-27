<?php
namespace Cnckaran_Core\Widgets\Social;

use Cnckaran_Core\Site\Bind;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های شبکه‌های اجتماعی. پیش‌فرض‌های طرح در assets/css/widgets/social.css. */
trait Controls {

	private function register_content_controls(): void {
		$this->start_controls_section( 'section_items', [ 'label' => esc_html__( 'شبکه‌ها', 'cnckaran-core' ) ] );

		$this->add_control( 'look', [
			'label'       => esc_html__( 'ظاهر', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'label_block' => true,
			'default'     => Config::TILES,
			'options'     => [
				Config::TILES => esc_html__( 'کاشی (پیام‌رسان‌ها روی زمینهٔ سرمه‌ای)', 'cnckaran-core' ),
				Config::PILLS => esc_html__( 'دکمه (کانال تلگرام، پیج اینستاگرام)', 'cnckaran-core' ),
				Config::ICONS => esc_html__( 'فقط آیکون', 'cnckaran-core' ),
			],
		] );

		$this->add_control( 'source', Bind::control( [
			'chats' => esc_html__( 'تنظیمات سایت: راه‌های گفتگو', 'cnckaran-core' ),
			'pages' => esc_html__( 'تنظیمات سایت: کانال‌ها و صفحه‌ها', 'cnckaran-core' ),
		] ) );
		$manual = Bind::manual();

		$item = new Repeater();
		$item->add_control( 'network', [
			'label'   => esc_html__( 'شبکه', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'telegram',
			'options' => Networks::options(),
		] );
		$item->add_control( 'item_value', [
			'label'       => esc_html__( 'شناسه، شماره یا لینک', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'label_block' => true,
			'dynamic'     => [ 'active' => true ],
			'placeholder' => 'cnckaran ، 0912… ، https://…',
		] );
		$item->add_control( 'item_text', [
			'label'       => esc_html__( 'متن', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'label_block' => true,
			'dynamic'     => [ 'active' => true ],
			'placeholder' => esc_html__( 'خالی = نام شبکه', 'cnckaran-core' ),
		] );
		$item->add_control( 'item_icon', [
			'label'       => esc_html__( 'آیکون دیگر', 'cnckaran-core' ),
			'type'        => Controls_Manager::ICONS,
			'skin'        => 'inline',
			'description' => esc_html__( 'خالی = آیکون خود شبکه.', 'cnckaran-core' ),
		] );

		$this->add_control( 'items', [
			'label'       => esc_html__( 'فهرست', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $item->get_controls(),
			'condition'   => $manual,
			'title_field' => '{{{ item_text || network }}}',
			'default'     => [ [ 'network' => 'whatsapp' ], [ 'network' => 'telegram' ], [ 'network' => 'rubika' ], [ 'network' => 'bale' ] ],
		] );
		$this->add_control( 'whatsapp_message', [
			'label'       => esc_html__( 'پیام آمادهٔ واتساپ', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'label_block' => true,
			'condition'   => $manual,
			'description' => esc_html__( 'فقط وقتی برای واتساپ شماره نوشته‌اید، نه لینک کامل.', 'cnckaran-core' ),
		] );
		$this->add_control( 'new_tab', [
			'label'   => esc_html__( 'باز شدن در زبانهٔ تازه', 'cnckaran-core' ),
			'type'    => Controls_Manager::SWITCHER,
			'default' => 'yes',
		] );
		$this->add_control( 'aria_label', [
			'label'       => esc_html__( 'نام فهرست برای صفحه‌خوان', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'placeholder' => esc_html__( 'شبکه‌های اجتماعی', 'cnckaran-core' ),
		] );

		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root  = '{{WRAPPER}} .ck-so';
		$link  = $root . ' .ck-so__link';
		$hover = $link . ':hover';

		$this->style_section( 'section_style_layout', esc_html__( 'چیدمان', 'cnckaran-core' ) );
		$this->add_responsive_control( 'columns', [
			'label'       => esc_html__( 'تعداد ستون', 'cnckaran-core' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 1,
			'max'         => 10,
			'description' => esc_html__( 'خالی = کاشی‌ها همه در یک ردیف، دکمه‌ها به اندازهٔ متنشان.', 'cnckaran-core' ),
			'selectors'   => [ $root => 'display: grid; grid-template-columns: repeat({{VALUE}}, minmax(0, 1fr));' ],
		] );
		$this->kit_size( 'gap', esc_html__( 'فاصله', 'cnckaran-core' ), $root, 'gap: {{SIZE}}{{UNIT}};', [ 0, 60 ] );
		$this->add_responsive_control( 'align', [
			'label'                => esc_html__( 'چینش', 'cnckaran-core' ),
			'type'                 => Controls_Manager::CHOOSE,
			'options'              => [
				'start'  => [ 'title' => esc_html__( 'راست', 'cnckaran-core' ), 'icon' => 'eicon-text-align-right' ],
				'center' => [ 'title' => esc_html__( 'وسط', 'cnckaran-core' ), 'icon' => 'eicon-text-align-center' ],
				'end'    => [ 'title' => esc_html__( 'چپ', 'cnckaran-core' ), 'icon' => 'eicon-text-align-left' ],
			],
			'selectors_dictionary' => [ 'start' => 'flex-start', 'center' => 'center', 'end' => 'flex-end' ],
			'selectors'            => [ $root => 'justify-content: {{VALUE}};' ],
			'condition'            => [ 'look!' => Config::TILES ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_box', esc_html__( 'قاب', 'cnckaran-core' ) );
		$this->kit_size( 'box_height', esc_html__( 'کمینهٔ ارتفاع', 'cnckaran-core' ), $link, 'min-height: {{SIZE}}px;', [ 24, 200 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_padding( 'box_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $link );
		$this->kit_radius( 'box_radius', $link );
		$this->kit_size( 'box_gap', esc_html__( 'آیکون ↔ متن', 'cnckaran-core' ), $link, 'gap: {{SIZE}}px;', [ 0, 40 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'ring_width', esc_html__( 'ضخامت خط دور', 'cnckaran-core' ), $link, '--ck-so-ring-w: {{SIZE}}px;', [ 0, 6, 0.5 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_states( 'box_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $link ) {
				$this->kit_background( 'box_bg', $link );
				$this->kit_color( 'ring_color', esc_html__( 'رنگ خط دور', 'cnckaran-core' ), $link, '--ck-so-ring: {{VALUE}};' );
				$this->kit_shadow( 'box_shadow', $link );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $hover ) {
				$this->kit_background( 'box_bg_hover', $hover );
				$this->kit_color( 'ring_color_hover', esc_html__( 'رنگ خط دور', 'cnckaran-core' ), $hover, '--ck-so-ring: {{VALUE}};' );
				$this->kit_shadow( 'box_shadow_hover', $hover );
			} ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_icon', esc_html__( 'آیکون و متن', 'cnckaran-core' ) );
		$this->kit_size( 'icon_size', esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), $root . ' .ck-so__icon', 'font-size: {{SIZE}}px;', [ 8, 80 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_typography( 'text_typography', $root . ' .ck-so__text' );
		$this->kit_states( 'text_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $root ) {
				$this->kit_color( 'icon_color', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $root . ' .ck-so__icon' );
				$this->kit_color( 'text_color', esc_html__( 'رنگ متن', 'cnckaran-core' ), $root . ' .ck-so__text' );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $hover ) {
				$this->kit_color( 'icon_color_hover', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $hover . ' .ck-so__icon' );
				$this->kit_color( 'text_color_hover', esc_html__( 'رنگ متن', 'cnckaran-core' ), $hover . ' .ck-so__text' );
			} ],
		] );
		$this->add_control( 'icons_original_colors', [
			'label'       => esc_html__( 'حفظ رنگ‌های اصلی SVGها', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'separator'   => 'before',
			'description' => esc_html__( 'برای آیکون چندرنگ آپلودی.', 'cnckaran-core' ),
		] );
		$this->end_controls_section();
	}
}
