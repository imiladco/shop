<?php
namespace Cnckaran_Core\Widgets\Hero;

use Elementor\Controls_Manager;
use Elementor\Group_Control_Typography;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های استایل هیرو. پیش‌فرض‌های طرح در assets/css/widgets/hero.css. */
trait Style_Controls {

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-he';

		$this->register_stage_style( $root );
		$this->register_part_style( $root );
		$this->register_title_style( $root );
		$this->register_dock_style( $root );
		$this->register_hero_button_style( $root );
		$this->register_list_style( $root );
		$this->register_pager_style( $root );

		$this->style_section( 'section_style_skeleton', esc_html__( 'اسکلتون', 'cnckaran-core' ), [ 'skeleton' => 'yes' ] );
		$this->add_skeleton_look( $root );
		$this->end_controls_section();
	}

	private function register_stage_style( string $root ): void {
		$px = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_stage', esc_html__( 'قاب و عکس', 'cnckaran-core' ) );
		$this->add_responsive_control( 'height', [
			'label'       => esc_html__( 'ارتفاع', 'cnckaran-core' ),
			'type'        => Controls_Manager::SLIDER,
			'size_units'  => [ 'px', 'vh', 'vw' ],
			'range'       => [ 'px' => [ 'min' => 360, 'max' => 900 ], 'vh' => [ 'min' => 40, 'max' => 100 ], 'vw' => [ 'min' => 20, 'max' => 160 ] ],
			'description' => esc_html__( 'خالی = خودکار بر پایهٔ ارتفاع نمایشگر.', 'cnckaran-core' ),
			'selectors'   => [ $root => '--ck-he-h: {{SIZE}}{{UNIT}};' ],
		] );
		$this->kit_size( 'radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-he-r: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->add_control( 'veil_color', [
			'label'       => esc_html__( 'رنگ سایهٔ پشت متن', 'cnckaran-core' ),
			'type'        => Controls_Manager::COLOR,
			'alpha'       => false,
			'selectors'   => [ $root => '--ck-he-veil: {{VALUE}};' ],
		] );
		$this->kit_number( 'veil_opacity', esc_html__( 'شدت سایه', 'cnckaran-core' ), $root, '--ck-he-veil-o: {{SIZE}};', [ 0, 1, 0.05 ] );
		$this->kit_number( 'veil_blur', esc_html__( 'محو شدن عکس پشت متن', 'cnckaran-core' ), $root, '--ck-he-blur: {{SIZE}}px;', [ 0, 40 ] );
		$this->end_controls_section();
	}

	private function register_part_style( string $root ): void {
		$px = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_part', esc_html__( 'قطعهٔ آبی', 'cnckaran-core' ) );
		$this->add_responsive_control( 'part_scale', [
			'label'       => esc_html__( 'بزرگی قطعه', 'cnckaran-core' ),
			'type'        => Controls_Manager::SLIDER,
			'range'       => [ 'px' => [ 'min' => 0.6, 'max' => 1.5, 'step' => 0.01 ] ],
			'description' => esc_html__( 'عنوان هم با قطعه بزرگ و کوچک می‌شود.', 'cnckaran-core' ),
			'selectors'   => [ $root => '--ck-he-scale: {{SIZE}};' ],
		] );
		$this->kit_size( 'part_gap', esc_html__( 'شکاف قطعه و عکس', 'cnckaran-core' ), $root, '--ck-he-gap: {{SIZE}}px;', [ 0, 30 ], $px );
		$this->kit_heading( 'heading_part_colors', esc_html__( 'رویهٔ قطعه', 'cnckaran-core' ) );
		$this->kit_color( 'part_color_1', esc_html__( 'رنگ روشن (بالا)', 'cnckaran-core' ), $root, '--ck-he-c1: {{VALUE}};' );
		$this->kit_color( 'part_color_2', esc_html__( 'رنگ میانی', 'cnckaran-core' ), $root, '--ck-he-c2: {{VALUE}};' );
		$this->kit_color( 'part_color_3', esc_html__( 'رنگ تیره (پایین)', 'cnckaran-core' ), $root, '--ck-he-c3: {{VALUE}};' );
		$this->kit_color( 'part_light', esc_html__( 'نور دنبال ماوس', 'cnckaran-core' ), $root, '--ck-he-light: {{VALUE}};' );
		$this->kit_heading( 'heading_part_rim', esc_html__( 'لبهٔ قطعه', 'cnckaran-core' ) );
		$this->kit_color( 'rim_color_1', esc_html__( 'لبهٔ روشن', 'cnckaran-core' ), $root, '--ck-he-rim1: {{VALUE}};' );
		$this->kit_color( 'rim_color_2', esc_html__( 'لبهٔ تیره', 'cnckaran-core' ), $root, '--ck-he-rim2: {{VALUE}};' );
		$this->kit_heading( 'heading_trim', esc_html__( 'نوارهای کنار هشت‌ضلعی', 'cnckaran-core' ) );
		$this->kit_color( 'trim_color_1', esc_html__( 'نوار اول', 'cnckaran-core' ), $root, '--ck-he-trim1: {{VALUE}};' );
		$this->kit_color( 'trim_color_2', esc_html__( 'نوار دوم', 'cnckaran-core' ), $root, '--ck-he-trim2: {{VALUE}};' );
		$this->end_controls_section();
	}

	private function register_title_style( string $root ): void {
		$this->style_section( 'section_style_title', esc_html__( 'عنوان', 'cnckaran-core' ) );
		$this->add_responsive_control( 'title_size', [
			'label'       => esc_html__( 'اندازه', 'cnckaran-core' ),
			'type'        => Controls_Manager::SLIDER,
			'range'       => [ 'px' => [ 'min' => 30, 'max' => 130 ] ],
			'description' => esc_html__( 'اندازه در مقیاس کامل قطعه (پیش‌فرض ۸۴). اگر عنوان از قطعه بیرون بزند خودش کوچک می‌شود.', 'cnckaran-core' ),
			'selectors'   => [ $root => '--ck-he-title: {{SIZE}};' ],
		] );
		$this->kit_number( 'title_ratio', esc_html__( 'نسبت سطر اول به دوم', 'cnckaran-core' ), $root, '--ck-he-line1: {{SIZE}};', [ 0.4, 1, 0.05 ] );
		$this->add_group_control( Group_Control_Typography::get_type(), [
			'name'     => 'title_typography',
			'selector' => $root . ' .ck-he__title',
			'exclude'  => [ 'font_size' ],
		] );
		$this->kit_color( 'title_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root . ' .ck-he__title' );
		$this->kit_color( 'title_color_1', esc_html__( 'رنگ سطر اول', 'cnckaran-core' ), $root . ' .ck-he__title:not(.is-single) .ck-he__line:first-child' );
		$this->end_controls_section();
	}

	private function register_dock_style( string $root ): void {
		$this->style_section( 'section_style_dock', esc_html__( 'متن پایین', 'cnckaran-core' ) );
		$this->kit_typography( 'heading_typography', $root . ' .ck-he__heading' );
		$this->kit_color( 'heading_color', esc_html__( 'رنگ تیتر', 'cnckaran-core' ), $root . ' .ck-he__heading' );
		$this->kit_heading( 'heading_dock_text', esc_html__( 'توضیح', 'cnckaran-core' ) );
		$this->kit_typography( 'text_typography', $root . ' .ck-he__text' );
		$this->kit_color( 'text_color', esc_html__( 'رنگ توضیح', 'cnckaran-core' ), $root . ' .ck-he__text' );
		$this->kit_size( 'dock_gap', esc_html__( 'فاصلهٔ متن تا دکمه‌ها', 'cnckaran-core' ), $root . ' .ck-he__say', 'gap: {{SIZE}}px;', [ 0, 50 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'dock_bottom', esc_html__( 'فاصله از پایین قاب', 'cnckaran-core' ), $root, '--ck-he-bottom: {{SIZE}}px;', [ 0, 100 ], [ 'size_units' => [ 'px' ] ] );
		$this->end_controls_section();
	}

	private function register_hero_button_style( string $root ): void {
		$button = $root . ' .ck-he__button';

		$this->style_section( 'section_style_button', esc_html__( 'دکمه‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'button_typography', $button );
		$this->kit_size( 'button_height', esc_html__( 'ارتفاع', 'cnckaran-core' ), $button, 'min-height: {{SIZE}}px;', [ 30, 90 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_padding( 'button_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $button );
		$this->kit_radius( 'button_radius', $button );
		$this->kit_size( 'buttons_gap', esc_html__( 'فاصلهٔ دو دکمه', 'cnckaran-core' ), $root . ' .ck-he__buttons', 'gap: {{SIZE}}px;', [ 0, 40 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'button_icon_size', esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), $root . ' .ck-he__button-icon', 'font-size: {{SIZE}}px;', [ 8, 50 ], [ 'size_units' => [ 'px' ] ] );

		foreach ( [ 'primary' => esc_html__( 'دکمهٔ اصلی', 'cnckaran-core' ), 'secondary' => esc_html__( 'دکمهٔ دوم', 'cnckaran-core' ) ] as $kind => $label ) {
			$one = $root . ' .ck-he__button--' . $kind;
			$this->kit_heading( 'heading_' . $kind, $label );
			$build = function ( string $selector ) use ( $kind ): callable {
				return function ( string $suffix ) use ( $selector, $kind ) {
					$this->kit_color( $kind . '_color' . $suffix, esc_html__( 'رنگ متن', 'cnckaran-core' ), $selector );
					$this->kit_background( $kind . '_bg' . $suffix, $selector );
					$this->kit_color( $kind . '_ring' . $suffix, esc_html__( 'رنگ خط دور', 'cnckaran-core' ), $selector, '--ck-he-ring: {{VALUE}};' );
				};
			};
			$this->kit_states( $kind . '_tabs', [
				'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( $one ) ],
				'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( $one . ':hover' ) ],
			] );
		}
		$this->end_controls_section();
	}

	private function register_list_style( string $root ): void {
		$way  = $root . ' .ck-he__way';
		$icon = $root . ' .ck-he__way-icon';

		$this->style_section( 'section_style_list', esc_html__( 'فهرست راه‌ها', 'cnckaran-core' ) );
		$this->kit_size( 'list_width', esc_html__( 'عرض فهرست (دسکتاپ و تبلت)', 'cnckaran-core' ), $root, '--ck-he-list-w: {{SIZE}}{{UNIT}};', [ 200, 800 ] );
		$this->kit_color( 'list_line', esc_html__( 'خط بین سطرها', 'cnckaran-core' ), $root, '--ck-he-list-line: {{VALUE}};' );
		$this->kit_typography( 'list_title_typography', $root . ' .ck-he__way-title' );
		$this->kit_color( 'list_title_color', esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $root . ' .ck-he__way-title' );
		$this->kit_typography( 'list_text_typography', $root . ' .ck-he__way-text' );
		$this->kit_color( 'list_text_color', esc_html__( 'رنگ توضیح', 'cnckaran-core' ), $root . ' .ck-he__way-text' );
		$this->kit_color( 'list_arrow_color', esc_html__( 'رنگ فلش', 'cnckaran-core' ), $root . ' .ck-he__way-arrow' );
		$this->kit_heading( 'heading_list_icon', esc_html__( 'آیکون', 'cnckaran-core' ) );
		$this->kit_size( 'list_icon_box', esc_html__( 'اندازهٔ قاب', 'cnckaran-core' ), $root, '--ck-he-chip: {{SIZE}}px;', [ 20, 120 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_size( 'list_icon_size', esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), $icon, 'font-size: {{SIZE}}px;', [ 8, 80 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_radius( 'list_icon_radius', $icon );
		$this->kit_states( 'list_icon_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $icon ) {
				$this->kit_color( 'list_icon_color', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $icon );
				$this->kit_color( 'list_icon_bg', esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $icon, 'background-color: {{VALUE}};' );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $way ) {
				$this->kit_color( 'list_icon_color_hover', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $way . ':hover .ck-he__way-icon' );
				$this->kit_color( 'list_icon_bg_hover', esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $way . ':hover .ck-he__way-icon', 'background-color: {{VALUE}};' );
			} ],
		] );
		$this->end_controls_section();
	}

	private function register_pager_style( string $root ): void {
		$ctl = $root . ' .ck-he__ctl';

		$this->style_section( 'section_style_pager', esc_html__( 'کنترل‌های اسلایدر', 'cnckaran-core' ) );
		$this->kit_heading( 'heading_lines', esc_html__( 'خط‌های پیشرفت', 'cnckaran-core' ), [ 'show_lines' => 'yes' ] );
		$this->kit_color( 'line_color', esc_html__( 'رنگ خط', 'cnckaran-core' ), $root, '--ck-he-line: {{VALUE}};', [ 'show_lines' => 'yes' ] );
		$this->kit_color( 'line_color_active', esc_html__( 'رنگ پیشرفت', 'cnckaran-core' ), $root, '--ck-he-line-on: {{VALUE}};', [ 'show_lines' => 'yes' ] );
		$this->kit_size( 'line_height', esc_html__( 'ضخامت', 'cnckaran-core' ), $root, '--ck-he-line-h: {{SIZE}}px;', [ 1, 10 ], [ 'size_units' => [ 'px' ], 'condition' => [ 'show_lines' => 'yes' ] ] );
		$this->kit_size( 'pager_width', esc_html__( 'عرض مجموعه (دسکتاپ)', 'cnckaran-core' ), $root, '--ck-he-pager-w: {{SIZE}}px;', [ 120, 600 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_heading( 'heading_ctl', esc_html__( 'دکمه‌ها', 'cnckaran-core' ) );
		$this->kit_size( 'ctl_icon_size', esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), $ctl . ' .ck-he__ctl-icon', 'font-size: {{SIZE}}px;', [ 8, 40 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_radius( 'ctl_radius', $ctl );
		$this->kit_states( 'ctl_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $ctl ) {
				$this->kit_color( 'ctl_color', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $ctl );
				$this->kit_color( 'ctl_bg', esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $ctl, 'background-color: {{VALUE}};' );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $ctl ) {
				$this->kit_color( 'ctl_color_hover', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $ctl . ':hover' );
				$this->kit_color( 'ctl_bg_hover', esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $ctl . ':hover', 'background-color: {{VALUE}};' );
			} ],
		] );
		$this->end_controls_section();
	}
}
