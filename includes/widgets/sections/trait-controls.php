<?php
namespace Cnckaran_Core\Widgets\Sections;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های پرسش‌ها و بندها. پیش‌فرض‌های طرح در assets/css/widgets/sections.css. */
trait Controls {

	private function register_content_controls(): void {
		$faq = [ 'look' => 'faq' ];
		$doc = [ 'look' => 'doc' ];
		$this->start_controls_section( 'section_items', [ 'label' => esc_html__( 'محتوا', 'cnckaran-core' ) ] );
		$this->add_control( 'look', [ 'label' => esc_html__( 'ظاهر', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'faq', 'options' => [ 'faq' => esc_html__( 'پرسش‌های بازشو', 'cnckaran-core' ), 'doc' => esc_html__( 'سند با بندهای شماره‌دار', 'cnckaran-core' ) ] ] );
		$row = new Repeater();
		$row->add_control( 'item_title', [ 'label' => esc_html__( 'پرسش یا عنوان بند', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
		$row->add_control( 'item_group', [ 'label' => esc_html__( 'گروه', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'description' => esc_html__( 'پرسش‌های هم‌گروه زیر یک زبانه می‌آیند.', 'cnckaran-core' ) ] );
		$row->add_control( 'item_text', [ 'label' => esc_html__( 'متن', 'cnckaran-core' ), 'type' => Controls_Manager::WYSIWYG, 'default' => '', 'dynamic' => [ 'active' => true ] ] );
		$this->add_control( 'items', [
			'label'       => esc_html__( 'ردیف‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ item_title }}}',
			'default'     => [
				[ 'item_title' => __( 'پرسش نمونه', 'cnckaran-core' ), 'item_text' => __( 'پاسخ را اینجا بنویسید.', 'cnckaran-core' ) ],
			],
		] );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان‌ها', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => [ 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ] ] );
		$this->add_control( 'all_tab', [ 'label' => esc_html__( 'متن زبانهٔ همه', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'همه', 'cnckaran-core' ), 'condition' => $faq, 'description' => esc_html__( 'خالی = بدون زبانه.', 'cnckaran-core' ) ] );
		$this->add_control( 'first_open', [ 'label' => esc_html__( 'اولی باز باشد', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition' => $faq ] );
		$this->add_control( 'schema', [ 'label' => esc_html__( 'معرفی پرسش‌ها به گوگل', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition' => $faq ] );
		$this->add_control( 'index_title', [ 'label' => esc_html__( 'عنوان فهرست', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'در این برگه', 'cnckaran-core' ), 'condition' => $doc ] );
		$this->add_control( 'stamp', [ 'label' => esc_html__( 'تاریخ به‌روزرسانی', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'condition' => $doc ] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-qa';
		$px   = [ 'size_units' => [ 'px' ] ];
		$faq  = [ 'look' => 'faq' ];
		$doc  = [ 'look' => 'doc' ];

		$this->style_section( 'section_style_box', esc_html__( 'بستر', 'cnckaran-core' ) );
		$this->kit_background( 'bed_bg', $root . ' .ck-qa__bed' );
		$this->kit_color( 'strip_bg', esc_html__( 'پس‌زمینهٔ نوار زبانه‌ها', 'cnckaran-core' ), $root . ' .ck-qa__strip', 'background: {{VALUE}};' );
		$this->kit_size( 'box_pad', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $root, '--ck-qa-pad: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->kit_size( 'box_radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-qa-r: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->kit_size( 'item_gap', esc_html__( 'فاصلهٔ ردیف‌ها', 'cnckaran-core' ), $root . ' .ck-qa__list', 'gap: {{SIZE}}px;', [ 0, 40 ], $px );
		$this->end_controls_section();

		$this->style_section( 'section_style_tabs', esc_html__( 'زبانه‌ها', 'cnckaran-core' ), $faq );
		$this->kit_typography( 'tab_typography', $root . ' .ck-qa__tabs button' );
		$this->kit_color( 'tab_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root . ' .ck-qa__tabs button' );
		$this->kit_color( 'tab_color_on', esc_html__( 'رنگ انتخاب‌شده', 'cnckaran-core' ), $root . ' .ck-qa__tabs button[aria-pressed=true]' );
		$this->end_controls_section();

		$this->style_section( 'section_style_index', esc_html__( 'فهرست', 'cnckaran-core' ), $doc );
		$this->kit_typography( 'index_typography', $root . ' .ck-qa__index a' );
		$this->kit_color( 'index_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root . ' .ck-qa__index a' );
		$this->kit_color( 'index_color_on', esc_html__( 'رنگ بندِ در حال خواندن', 'cnckaran-core' ), $root . ' .ck-qa__index a[aria-current]' );
		$this->end_controls_section();

		$item = $root . ' .ck-qa__item';
		$this->style_section( 'section_style_item', esc_html__( 'ردیف', 'cnckaran-core' ) );
		$this->kit_radius( 'item_radius', $item );
		$this->kit_typography( 'item_title_typography', $item . ' .ck-qa__title' );
		$this->kit_typography( 'item_text_typography', $item . ' .ck-qa__text' );
		$build = function ( string $state ) use ( $item ): callable {
			return function ( string $suffix ) use ( $item, $state ) {
				$this->kit_background( 'item_bg' . $suffix, $item . $state );
				$this->kit_color( 'item_title_color' . $suffix, esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $item . $state . ' .ck-qa__title' );
				$this->kit_color( 'item_text_color' . $suffix, esc_html__( 'رنگ متن', 'cnckaran-core' ), $item . $state . ' .ck-qa__text' );
				$this->kit_color( 'item_sign_color' . $suffix, esc_html__( 'رنگ شماره یا نشانه', 'cnckaran-core' ), $item . $state . ' :is(.ck-qa__sign, .ck-qa__no)' );
				$this->kit_color( 'item_sign_bg' . $suffix, esc_html__( 'پس‌زمینهٔ شماره یا نشانه', 'cnckaran-core' ), $item . $state . ' :is(.ck-qa__sign, .ck-qa__no)', 'background-color: {{VALUE}};' );
			};
		};
		$this->kit_states( 'item_states', [ 'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ], 'open' => [ esc_html__( 'پرسش باز', 'cnckaran-core' ), $build( '[open]' ) ] ] );
		$this->end_controls_section();
	}
}
