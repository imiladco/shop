<?php
namespace Cnckaran_Core\Widgets\Trust;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های «آیتم‌های خرید مطمئن». پیش‌فرض‌های طرح در assets/css/widgets/trust.css. */
trait Controls {

	private function register_content_controls(): void {
		$this->start_controls_section( 'section_items', [ 'label' => esc_html__( 'آیتم‌ها', 'cnckaran-core' ) ] );

		$item = new Repeater();
		$item->add_control( 'item_label', [
			'label'       => esc_html__( 'برچسب', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => esc_html__( 'زمان ارسال', 'cnckaran-core' ),
			'dynamic'     => [ 'active' => true ],
			'label_block' => true,
		] );
		$item->add_control( 'item_value', [
			'label'       => esc_html__( 'متن درشت', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => esc_html__( '۱ روز کاری', 'cnckaran-core' ),
			'dynamic'     => [ 'active' => true ],
			'label_block' => true,
		] );
		$item->add_control( 'item_text', [
			'label'       => esc_html__( 'توضیح', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => '',
			'dynamic'     => [ 'active' => true ],
			'label_block' => true,
		] );
		$this->item_icon_controls( $item, 'item_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'truck' );
		$item->add_control( 'item_main', [
			'label'       => esc_html__( 'آیتم شاخص', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'separator'   => 'before',
			'description' => esc_html__( 'قاب سرمه‌ای و پهن‌تر، مثل «پشتیبانی ۱۰ سال».', 'cnckaran-core' ),
		] );
		$item->add_control( 'button_text', [
			'label'     => esc_html__( 'متن دکمه', 'cnckaran-core' ),
			'type'      => Controls_Manager::TEXT,
			'default'   => '',
			'separator' => 'before',
			'dynamic'   => [ 'active' => true ],
		] );
		$item->add_control( 'button_link', [
			'label'       => esc_html__( 'لینک دکمه', 'cnckaran-core' ),
			'type'        => Controls_Manager::URL,
			'dynamic'     => [ 'active' => true ],
			'placeholder' => 'tel:+98…',
			'condition'   => [ 'button_text!' => '' ],
		] );
		$this->item_icon_controls( $item, 'button_icon', esc_html__( 'آیکون دکمه', 'cnckaran-core' ), '', [ 'button_text!' => '' ] );

		$row = static function ( string $label, string $value, string $text, string $icon, array $extra = [] ): array {
			return $extra + [ 'item_label' => $label, 'item_value' => $value, 'item_text' => $text, 'item_icon_type' => 'design', 'item_icon_design' => $icon ];
		};
		$this->add_control( 'items', [
			'label'       => esc_html__( 'آیتم‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $item->get_controls(),
			'title_field' => '{{{ item_label }}} · {{{ item_value }}}',
			'default'     => [
				$row( __( 'زمان ارسال', 'cnckaran-core' ), __( '۱ روز کاری', 'cnckaran-core' ), __( 'همزمان با تسویهٔ فاکتور', 'cnckaran-core' ), 'truck' ),
				$row( __( 'روش ارسال', 'cnckaran-core' ), __( 'پست پیشتاز', 'cnckaran-core' ), __( 'با کد رهگیری پست', 'cnckaran-core' ), 'box' ),
				$row( __( 'ضمانت کالا', 'cnckaran-core' ), __( 'تعویض', 'cnckaran-core' ), __( 'بابت هر ایراد، پس از دریافت', 'cnckaran-core' ), 'rotate' ),
				$row( __( 'پشتیبانی', 'cnckaran-core' ), __( '۱۰ سال', 'cnckaran-core' ), __( 'تعمیر و تأمین قطعات', 'cnckaran-core' ), 'wrench', [
					'item_main'          => 'yes',
					'button_text'        => __( 'تماس با پشتیبانی', 'cnckaran-core' ),
					'button_icon_type'   => 'design',
					'button_icon_design' => 'headset',
				] ),
			],
		] );
		$this->add_control( 'title_tag', [
			'label'   => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'h3',
			'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div' ],
		] );
		$this->add_control( 'entrance', [
			'label'       => esc_html__( 'ورود پله‌ای', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'default'     => 'yes',
			'description' => esc_html__( 'بار اولی که دیده می‌شوند یکی‌یکی سر جایشان می‌نشینند (فقط دسکتاپ).', 'cnckaran-core' ),
		] );

		$this->add_control( 'joints', [
			'label'       => esc_html__( 'قاب‌های قفل‌شده', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'default'     => 'yes',
			'description' => esc_html__( 'هر قاب با زبانه‌ای در قاب کناری جا می‌افتد. در این حالت سایه و خط دور قاب دیده نمی‌شود.', 'cnckaran-core' ),
		] );

		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root   = '{{WRAPPER}} .ck-tr';
		$item   = $root . ' .ck-tr__item';
		$main   = $root . ' .ck-tr__item.is-main';
		$plain  = $root . ' .ck-tr__item:not(.is-main)';
		$cell   = ' .ck-tr__cell';
		$cells  = '"icon label button" "value value button" "text text button"';

		$this->style_section( 'section_style_layout', esc_html__( 'چیدمان', 'cnckaran-core' ) );
		$this->add_responsive_control( 'layout', [
			'label'                => esc_html__( 'چیدمان', 'cnckaran-core' ),
			'type'                 => Controls_Manager::CHOOSE,
			'default'              => 'row',
			'tablet_default'       => 'grid',
			'mobile_default'       => 'list',
			'toggle'               => false,
			'options'              => [
				'row'  => [ 'title' => esc_html__( 'همه در یک ردیف', 'cnckaran-core' ), 'icon' => 'eicon-navigation-horizontal' ],
				'grid' => [ 'title' => esc_html__( 'ستونی؛ آیتم شاخص تمام‌عرض', 'cnckaran-core' ), 'icon' => 'eicon-gallery-grid' ],
				'list' => [ 'title' => esc_html__( 'فهرست پیوسته', 'cnckaran-core' ), 'icon' => 'eicon-bullet-list' ],
			],
			'selectors_dictionary' => [
				'row'  => '--ck-tr-cols: var(--ck-tr-tracks); --ck-tr-span: auto; --ck-tr-join: 0; --ck-tr-areas: ' . $cells . '; --ck-tr-label: var(--ck-t2); --ck-tr-button: end;',
				'grid' => '--ck-tr-cols: repeat(var(--ck-tr-n), minmax(0, 1fr)); --ck-tr-span: 1 / -1; --ck-tr-join: 0; --ck-tr-areas: ' . $cells . '; --ck-tr-label: var(--ck-t2); --ck-tr-button: end;',
				'list' => '--ck-tr-cols: minmax(0, 1fr); --ck-tr-span: auto; --ck-tr-join: 1; --ck-tr-areas: "icon label value" "icon text value" "button button button"; --ck-tr-label: var(--ck-ink); --ck-tr-button: stretch;',
			],
			'selectors'            => [ $root => '{{VALUE}}' ],
		] );
		$this->add_responsive_control( 'columns', [
			'label'       => esc_html__( 'تعداد ستون', 'cnckaran-core' ),
			'type'        => Controls_Manager::NUMBER,
			'min'         => 1,
			'max'         => 6,
			'placeholder' => 3,
			'description' => esc_html__( 'برای چیدمان ستونی.', 'cnckaran-core' ),
			'selectors'   => [ $root => '--ck-tr-n: {{VALUE}};' ],
		] );
		$this->kit_size( 'gap', esc_html__( 'فاصلهٔ آیتم‌ها', 'cnckaran-core' ), $root, '--ck-tr-gap: {{SIZE}}px;', [ 0, 60 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_number( 'main_width', esc_html__( 'عرض آیتم شاخص نسبت به بقیه', 'cnckaran-core' ), $root, '--ck-tr-main-width: {{SIZE}}fr;', [ 1, 4, 0.1 ] );
		$this->kit_padding( 'item_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $item );
		$this->kit_size( 'item_radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-tr-radius: {{SIZE}}px;', [ 0, 60 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'value_gap', esc_html__( 'فاصلهٔ برچسب تا متن درشت', 'cnckaran-core' ), $root, '--ck-tr-value-gap: {{SIZE}}px;', [ 0, 40 ], [ 'size_units' => [ 'px' ] ] );
		$this->end_controls_section();

		$this->style_section( 'section_style_item', esc_html__( 'قاب', 'cnckaran-core' ) );
		$this->kit_states( 'item_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $plain, $cell ) {
				$this->kit_background( 'item_bg', $plain . $cell );
				$this->kit_shadow( 'item_shadow', $plain . $cell );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $plain, $cell ) {
				$this->kit_background( 'item_bg_hover', $plain . ':hover' . $cell );
				$this->kit_shadow( 'item_shadow_hover', $plain . ':hover' . $cell );
			} ],
			'main'   => [ esc_html__( 'شاخص', 'cnckaran-core' ), function () use ( $main, $cell ) {
				$this->kit_background( 'item_bg_main', $main . $cell );
				$this->kit_shadow( 'item_shadow_main', $main . $cell );
			} ],
		] );
		$this->kit_border( 'item_border', $item . $cell );
		$this->kit_color( 'line_color', esc_html__( 'خط بین آیتم‌ها در فهرست', 'cnckaran-core' ), $root, '--ck-tr-line: {{VALUE}};' );
		$this->end_controls_section();

		$this->style_section( 'section_style_icon', esc_html__( 'آیکون', 'cnckaran-core' ) );
		$icon = ' .ck-tr__icon';
		$this->kit_size( 'icon_size', esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), $root . $icon, 'font-size: {{SIZE}}px;', [ 8, 80 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'icon_box', esc_html__( 'اندازهٔ قاب', 'cnckaran-core' ), $root . $icon, 'width: {{SIZE}}px; height: {{SIZE}}px;', [ 10, 120 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_radius( 'icon_radius', $root . $icon );
		$this->kit_color( 'icon_color', esc_html__( 'رنگ', 'cnckaran-core' ), $plain . $icon );
		$this->kit_color( 'icon_bg', esc_html__( 'پس‌زمینهٔ قاب', 'cnckaran-core' ), $plain . $icon, 'background-color: {{VALUE}};' );
		$this->kit_color( 'icon_color_main', esc_html__( 'رنگ در آیتم شاخص', 'cnckaran-core' ), $main . $icon );
		$this->kit_color( 'icon_bg_main', esc_html__( 'پس‌زمینهٔ قاب در آیتم شاخص', 'cnckaran-core' ), $main . $icon, 'background-color: {{VALUE}};' );
		$this->end_controls_section();

		$this->style_section( 'section_style_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		foreach ( [ 'label' => esc_html__( 'برچسب', 'cnckaran-core' ), 'value' => esc_html__( 'متن درشت', 'cnckaran-core' ), 'text' => esc_html__( 'توضیح', 'cnckaran-core' ) ] as $part => $label ) {
			$this->kit_heading( 'heading_' . $part, $label );
			$this->kit_typography( $part . '_typography', $root . ' .ck-tr__' . $part );
			$this->kit_color( $part . '_color', esc_html__( 'رنگ', 'cnckaran-core' ), $plain . ' .ck-tr__' . $part );
			$this->kit_color( $part . '_color_main', esc_html__( 'رنگ در آیتم شاخص', 'cnckaran-core' ), $main . ' .ck-tr__' . $part );
		}
		$this->kit_typography( 'value_typography_main', $main . ' .ck-tr__value' );
		$this->end_controls_section();

		$button = $root . ' .ck-tr__button';
		$this->style_section( 'section_style_button', esc_html__( 'دکمه', 'cnckaran-core' ) );
		$this->kit_typography( 'button_typography', $button );
		$this->kit_states( 'button_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $button ) {
				$this->kit_color( 'button_color', esc_html__( 'رنگ متن', 'cnckaran-core' ), $button );
				$this->kit_color( 'button_icon_color', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $button . ' .ck-tr__button-icon' );
				$this->kit_background( 'button_bg', $button );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $button ) {
				$this->kit_color( 'button_color_hover', esc_html__( 'رنگ متن', 'cnckaran-core' ), $button . ':hover' );
				$this->kit_color( 'button_icon_color_hover', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $button . ':hover .ck-tr__button-icon' );
				$this->kit_background( 'button_bg_hover', $button . ':hover' );
			} ],
		] );
		$this->kit_size( 'button_icon_size', esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), $button . ' .ck-tr__button-icon', 'font-size: {{SIZE}}px;', [ 8, 60 ], [ 'size_units' => [ 'px' ], 'separator' => 'before' ] );
		$this->kit_size( 'button_gap', esc_html__( 'آیکون ↔ متن', 'cnckaran-core' ), $button, 'gap: {{SIZE}}px;', [ 0, 40 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'button_height', esc_html__( 'ارتفاع', 'cnckaran-core' ), $button, 'min-height: {{SIZE}}px;', [ 24, 90 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_padding( 'button_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $button );
		$this->kit_radius( 'button_radius', $button );
		$this->kit_border( 'button_border', $button );
		$this->end_controls_section();
	}
}
