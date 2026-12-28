<?php
namespace Cnckaran_Core\Widgets\Sections;

use Cnckaran_Core\Support\Icons;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های پرسش‌ها و بندها. پیش‌فرض‌های طرح در assets/css/widgets/sections.css. */
trait Controls {

	private function register_content_controls(): void {
		$faq  = [ 'look' => 'faq' ];
		$text = static function ( string $label ) use ( $faq ): array {
			return [ 'label' => $label, 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true, 'condition' => $faq ];
		};
		$this->start_controls_section( 'section_items', [ 'label' => esc_html__( 'محتوا', 'cnckaran-core' ) ] );
		$this->add_control( 'look', [ 'label' => esc_html__( 'ظاهر', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'faq', 'options' => [ 'faq' => esc_html__( 'پرسش‌های بازشو', 'cnckaran-core' ), 'doc' => esc_html__( 'سند با بندهای شماره‌دار', 'cnckaran-core' ) ] ] );
		$row = new Repeater();
		$row->add_control( 'item_title', [ 'label' => esc_html__( 'پرسش یا عنوان بند', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
		$row->add_control( 'item_group', [ 'label' => esc_html__( 'گروه', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'description' => esc_html__( 'پرسش‌های هم‌گروه زیر یک عنوان می‌آیند و فهرست گروه‌ها کنارشان می‌ماند.', 'cnckaran-core' ) ] );
		$row->add_control( 'item_icon', [ 'label' => esc_html__( 'آیکون گروه', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => '', 'options' => [ '' => esc_html__( 'از پرسش اول گروه', 'cnckaran-core' ) ] + Icons::options() ] );
		$row->add_control( 'item_text', [ 'label' => esc_html__( 'متن', 'cnckaran-core' ), 'type' => Controls_Manager::WYSIWYG, 'default' => '', 'dynamic' => [ 'active' => true ], 'description' => esc_html__( 'در سند، فهرست شماره‌دار به شکل مرحله‌های در هم قفل‌شده می‌آید.', 'cnckaran-core' ) ] );
		$row->add_control( 'item_anchor', [ 'label' => esc_html__( 'نشانی در برگه', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'description' => esc_html__( 'انگلیسی، مثل c6؛ برای لینک دادن به #c6.', 'cnckaran-core' ) ] );
		$row->add_control( 'item_memory', [ 'label' => esc_html__( 'جعبهٔ حافظهٔ مرورگر زیر متن', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => '', 'description' => esc_html__( 'فقط در سند؛ جستجوها و فهرست استعلام بازدیدکننده را می‌شمارد و پاک می‌کند.', 'cnckaran-core' ) ] );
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
		$this->add_control( 'first_open', [ 'label' => esc_html__( 'اولی باز باشد', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition' => $faq ] );
		$this->add_control( 'schema', [ 'label' => esc_html__( 'معرفی پرسش‌ها به گوگل', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition' => $faq ] );
		$this->kit_heading( 'heading_head', esc_html__( 'سربرگ کنار پرسش‌ها', 'cnckaran-core' ), $faq );
		$this->add_control( 'head', $text( esc_html__( 'عنوان', 'cnckaran-core' ) ) + [ 'description' => esc_html__( 'وقتی پرسش‌ها گروه ندارند.', 'cnckaran-core' ) ] );
		$this->add_control( 'head_text', $text( esc_html__( 'توضیح', 'cnckaran-core' ) ) );
		$this->add_control( 'more_text', $text( esc_html__( 'متن لینک', 'cnckaran-core' ) ) );
		$this->add_control( 'more_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'condition' => $faq ] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-qa';
		$px   = [ 'size_units' => [ 'px' ] ];
		$faq  = [ 'look' => 'faq' ];
		$doc  = [ 'look' => 'doc' ];

		$this->style_section( 'section_style_box', esc_html__( 'چیدمان', 'cnckaran-core' ) );
		$this->kit_size( 'aside_width', esc_html__( 'عرض ستون کنار', 'cnckaran-core' ), $root, '--ck-qa-aside: {{SIZE}}px;', [ 160, 500 ], $px );
		$this->kit_size( 'item_gap', esc_html__( 'فاصلهٔ عمودی ردیف‌ها', 'cnckaran-core' ), $root, '--ck-qa-pad: {{SIZE}}px;', [ 0, 80 ], $px );
		$this->kit_color( 'line_color', esc_html__( 'رنگ خط‌ها', 'cnckaran-core' ), $root, '--ck-line-2: {{VALUE}};' );
		$this->kit_color( 'mark_color', esc_html__( 'رنگ کهربایی', 'cnckaran-core' ), $root, '--ck-qa-mark: {{VALUE}};' );
		$this->end_controls_section();

		$this->style_section( 'section_style_topics', esc_html__( 'گروه‌ها و سربرگ', 'cnckaran-core' ), $faq );
		$this->kit_typography( 'heading_typography', $root . ' .ck-qa__heading' );
		$this->kit_color( 'heading_color', esc_html__( 'رنگ عنوان گروه', 'cnckaran-core' ), $root . ' .ck-qa__heading' );
		$this->kit_typography( 'topic_typography', $root . ' .ck-qa__topics a' );
		$this->kit_color( 'topic_color', esc_html__( 'رنگ فهرست', 'cnckaran-core' ), $root . ' .ck-qa__topics a' );
		$this->kit_color( 'topic_color_on', esc_html__( 'رنگ گروهِ در حال خواندن', 'cnckaran-core' ), $root . ' .ck-qa__topics a[aria-current]' );
		$this->end_controls_section();

		$this->style_section( 'section_style_index', esc_html__( 'فهرست بندها', 'cnckaran-core' ), $doc );
		$this->kit_typography( 'index_typography', $root . ' .ck-qa__index a' );
		$this->kit_color( 'index_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root . ' .ck-qa__index a' );
		$this->end_controls_section();

		$item = $root . ' .ck-qa__item';
		$this->style_section( 'section_style_item', esc_html__( 'ردیف', 'cnckaran-core' ) );
		$this->kit_typography( 'item_title_typography', $item . ' .ck-qa__title' );
		$this->kit_typography( 'item_text_typography', $item . ' .ck-qa__text' );
		$build = function ( string $state ) use ( $item ): callable {
			return function ( string $suffix ) use ( $item, $state ) {
				$this->kit_color( 'item_title_color' . $suffix, esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $item . $state . ' .ck-qa__title' );
				$this->kit_color( 'item_text_color' . $suffix, esc_html__( 'رنگ متن', 'cnckaran-core' ), $item . $state . ' .ck-qa__text' );
				$this->kit_color( 'item_sign_color' . $suffix, esc_html__( 'رنگ شماره یا نشانه', 'cnckaran-core' ), $item . $state . ' :is(.ck-qa__sign, .ck-qa__no)' );
				$this->kit_color( 'item_sign_bg' . $suffix, esc_html__( 'پس‌زمینهٔ نشانه', 'cnckaran-core' ), $item . $state . ' .ck-qa__sign', 'background-color: {{VALUE}};' );
			};
		};
		$this->kit_states( 'item_states', [ 'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ], 'open' => [ esc_html__( 'پرسش باز', 'cnckaran-core' ), $build( '[open]' ) ] ] );
		$this->end_controls_section();
	}
}
