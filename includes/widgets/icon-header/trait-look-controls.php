<?php
namespace Cnckaran_Core\Widgets\Icon_Header;

use Cnckaran_Core\Support\Icons;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های سربرگ آیکون؛ بخش‌های مشترک از Widgets\Header می‌آیند. */
trait Look_Controls {

	private function register_look_content(): void {
		$box = [ 'look' => Config::BOXES ];

		$this->start_controls_section( 'section_heading', [ 'label' => esc_html__( 'محتوا', 'cnckaran-core' ) ] );

		$this->add_control( 'look', [
			'label'       => esc_html__( 'ظاهر', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'label_block' => true,
			'default'     => Config::SECTION,
			'options'     => [
				Config::SECTION  => esc_html__( 'سربرگ بخش (استوک وارداتی، برندها)', 'cnckaran-core' ),
				Config::HEADLINE => esc_html__( 'تیتر دوسطری (کدام قطعه…)', 'cnckaran-core' ),
				Config::BUTTON   => esc_html__( 'دکمهٔ آیکون‌دار (کانال تلگرام، اینستاگرام)', 'cnckaran-core' ),
				Config::DIAL     => esc_html__( 'شمارهٔ تماس', 'cnckaran-core' ),
				Config::DIAL_LG  => esc_html__( 'شمارهٔ تماس اصلی (بزرگ)', 'cnckaran-core' ),
			],
		] );

		$this->add_control( 'kicker', [
			'label'       => esc_html__( 'سطر اول (کوچک‌تر)', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => '',
			'dynamic'     => [ 'active' => true ],
			'label_block' => true,
			'condition'   => [ 'look' => Config::HEADLINE ],
		] );

		$this->add_control( 'title', [
			'label'       => esc_html__( 'عنوان', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXT,
			'default'     => esc_html__( 'استوک وارداتی', 'cnckaran-core' ),
			'dynamic'     => [ 'active' => true ],
			'label_block' => true,
		] );

		$this->add_control( 'title_tag', [
			'label'   => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'h2',
			'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div', 'span' => 'span', 'p' => 'p' ],
			'description' => esc_html__( 'برای دکمه‌ها و شماره‌ها span بگذارید تا در فهرست تیترهای صفحه نیاید.', 'cnckaran-core' ),
		] );

		$this->add_control( 'description', [
			'label'   => esc_html__( 'توضیح', 'cnckaran-core' ),
			'type'    => Controls_Manager::TEXTAREA,
			'rows'    => 2,
			'default' => esc_html__( 'قطعهٔ اصل دست‌دوم، با ضمانت تعویض', 'cnckaran-core' ),
			'dynamic' => [ 'active' => true ],
		] );

		$this->add_control( 'show_divider', [
			'label'     => esc_html__( 'خط بین عنوان و توضیح', 'cnckaran-core' ),
			'type'      => Controls_Manager::SWITCHER,
			'default'   => 'yes',
			'condition' => [ 'look' => Config::SECTION ],
		] );

		$this->add_control( 'box_link', [
			'label'       => esc_html__( 'لینک', 'cnckaran-core' ),
			'type'        => Controls_Manager::URL,
			'dynamic'     => [ 'active' => true ],
			'placeholder' => 'https://t.me/… ، tel:+98…',
			'condition'   => $box,
		] );

		$this->add_control( 'copy_tel', [
			'label'       => esc_html__( 'کپی شماره روی کامپیوتر', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'default'     => 'yes',
			'description' => esc_html__( 'برای لینک‌های tel: با کلیک ماوس شماره کپی می‌شود؛ روی موبایل تماس می‌گیرد.', 'cnckaran-core' ),
			'condition'   => $box,
		] );

		$this->add_icon_controls( 'icon', '', [], Icons::options() );

		$this->add_control( 'entrance', [
			'label'       => esc_html__( 'جا افتادن هنگام دیده شدن', 'cnckaran-core' ),
			'type'        => Controls_Manager::SWITCHER,
			'default'     => '',
			'description' => esc_html__( 'فقط کامپیوتر و یک بار. چند سربرگ زیر هم، یکی‌یکی می‌آیند.', 'cnckaran-core' ),
			'condition'   => [ 'look' => [ Config::SECTION, Config::HEADLINE ] ],
		] );

		$this->end_controls_section();

		$this->register_link_section( [ 'tabs' => false, 'short' => '', 'condition' => [ 'look' => Config::SECTION ] ] );
	}

	private function register_look_style(): void {
		$section = [ 'look' => Config::SECTION ];

		$this->register_head_style( false, $section );
		$this->register_headline_style();
		$this->register_box_style();
		$this->register_icon_style( 'soft', $section );
		$this->register_text_style();
		$this->register_link_style( $section );
	}

	private function register_headline_style(): void {
		$headline = '{{WRAPPER}} .ck-sh--headline';

		$this->style_section( 'section_style_headline', esc_html__( 'تیتر دوسطری', 'cnckaran-core' ), [ 'look' => Config::HEADLINE ] );

		$this->kit_typography( 'kicker_typography', $headline . ' .ck-sh__kicker' );
		$this->kit_color( 'kicker_color', esc_html__( 'رنگ سطر اول', 'cnckaran-core' ), $headline . ' .ck-sh__kicker' );
		$this->kit_size( 'headline_gap', esc_html__( 'فاصلهٔ تیتر تا توضیح', 'cnckaran-core' ), $headline . ' .ck-sh__title + .ck-sh__desc', 'margin-top: {{SIZE}}{{UNIT}};' );
		$this->kit_size( 'headline_icon_gap', esc_html__( 'فاصلهٔ آیکون تا تیتر', 'cnckaran-core' ), $headline . ' .ck-sh__icon', 'margin-bottom: {{SIZE}}{{UNIT}};' );
		$this->add_responsive_control( 'headline_align', [
			'label'                => esc_html__( 'چینش', 'cnckaran-core' ),
			'type'                 => Controls_Manager::CHOOSE,
			'options'              => $this->look_align_options(),
			'selectors_dictionary' => [
				'start'  => 'text-align: start; --ck-sh-items: flex-start;',
				'center' => 'text-align: center; --ck-sh-items: center;',
				'end'    => 'text-align: end; --ck-sh-items: flex-end;',
			],
			'selectors'            => [ $headline => '{{VALUE}}' ],
		] );

		$this->end_controls_section();
	}

	private function register_box_style(): void {
		$box   = '{{WRAPPER}} .ck-sh--box .ck-sh__head';
		$hover = $box . ':hover';

		$this->style_section( 'section_style_box', esc_html__( 'قاب', 'cnckaran-core' ), [ 'look' => Config::BOXES ] );

		$this->add_responsive_control( 'box_direction', [
			'label'                => esc_html__( 'جای آیکون', 'cnckaran-core' ),
			'type'                 => Controls_Manager::CHOOSE,
			'options'              => [
				'beside' => [ 'title' => esc_html__( 'کنار متن', 'cnckaran-core' ), 'icon' => 'eicon-h-align-right' ],
				'above'  => [ 'title' => esc_html__( 'بالای متن', 'cnckaran-core' ), 'icon' => 'eicon-v-align-top' ],
			],
			'selectors_dictionary' => [ 'beside' => 'flex-direction: row; text-align: start;', 'above' => 'flex-direction: column; text-align: center;' ],
			'selectors'            => [ $box => '{{VALUE}}' ],
		] );
		$this->add_responsive_control( 'box_justify', [
			'label'                => esc_html__( 'چینش (آیکون کنار متن)', 'cnckaran-core' ),
			'type'                 => Controls_Manager::CHOOSE,
			'options'              => $this->look_align_options(),
			'selectors_dictionary' => [ 'start' => 'flex-start', 'center' => 'center', 'end' => 'flex-end' ],
			'selectors'            => [ $box => 'justify-content: {{VALUE}};' ],
		] );
		$this->add_responsive_control( 'box_width', [
			'label'                => esc_html__( 'عرض', 'cnckaran-core' ),
			'type'                 => Controls_Manager::CHOOSE,
			'options'              => [
				'fit'  => [ 'title' => esc_html__( 'اندازهٔ محتوا', 'cnckaran-core' ), 'icon' => 'eicon-shrink' ],
				'full' => [ 'title' => esc_html__( 'تمام عرض', 'cnckaran-core' ), 'icon' => 'eicon-grow' ],
			],
			'selectors_dictionary' => [ 'fit' => 'max-content', 'full' => '100%' ],
			'selectors'            => [ $box => 'width: {{VALUE}};' ],
		] );
		$this->kit_size( 'box_height', esc_html__( 'کمینهٔ ارتفاع', 'cnckaran-core' ), $box, 'min-height: {{SIZE}}{{UNIT}};', [ 30, 200 ], [ 'size_units' => [ 'px', 'em' ] ] );
		$this->kit_size( 'box_gap', esc_html__( 'آیکون ↔ متن', 'cnckaran-core' ), $box, 'gap: {{SIZE}}{{UNIT}};', [ 0, 60 ] );
		$this->kit_padding( 'box_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $box );
		$this->kit_radius( 'box_radius', $box );

		$this->kit_states( 'box_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $box ) {
				$this->kit_background( 'box_bg', $box );
				$this->kit_color( 'box_ring', esc_html__( 'رنگ خط دور', 'cnckaran-core' ), $box, '--ck-sh-ring: {{VALUE}};' );
				$this->kit_shadow( 'box_shadow', $box );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $hover ) {
				$this->kit_background( 'box_bg_hover', $hover );
				$this->kit_color( 'box_ring_hover', esc_html__( 'رنگ خط دور', 'cnckaran-core' ), $hover, '--ck-sh-ring: {{VALUE}};' );
				$this->kit_color( 'box_title_hover', esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $hover . ' .ck-sh__title' );
				$this->kit_color( 'box_desc_hover', esc_html__( 'رنگ توضیح', 'cnckaran-core' ), $hover . ' .ck-sh__desc' );
				$this->kit_color( 'box_icon_hover', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $hover . ' .ck-sh__icon' );
			} ],
		] );
		$this->kit_size( 'box_ring_width', esc_html__( 'ضخامت خط دور', 'cnckaran-core' ), $box, '--ck-sh-ring-w: {{SIZE}}px;', [ 0, 6, 0.5 ], [ 'size_units' => [ 'px' ], 'separator' => 'before' ] );

		$this->end_controls_section();
	}

	private function look_align_options(): array {
		return [
			'start'  => [ 'title' => esc_html__( 'راست', 'cnckaran-core' ), 'icon' => 'eicon-text-align-right' ],
			'center' => [ 'title' => esc_html__( 'وسط', 'cnckaran-core' ), 'icon' => 'eicon-text-align-center' ],
			'end'    => [ 'title' => esc_html__( 'چپ', 'cnckaran-core' ), 'icon' => 'eicon-text-align-left' ],
		];
	}
}
