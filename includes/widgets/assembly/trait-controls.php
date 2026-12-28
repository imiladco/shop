<?php
namespace Cnckaran_Core\Widgets\Assembly;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های زمینه‌های فعالیت. پیش‌فرض‌های طرح در assets/css/widgets/assembly.css. */
trait Controls {

	private function register_content_controls(): void {
		$text = static function ( string $label, string $default = '' ): array {
			return [ 'label' => $label, 'type' => Controls_Manager::TEXT, 'default' => $default, 'dynamic' => [ 'active' => true ], 'label_block' => true ];
		};
		$this->start_controls_section( 'section_items', [ 'label' => esc_html__( 'محتوا', 'cnckaran-core' ) ] );
		$this->add_control( 'title', $text( esc_html__( 'عنوان', 'cnckaran-core' ), __( 'زمینه‌های فعالیت', 'cnckaran-core' ) ) );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ] ] );
		$this->add_control( 'text', $text( esc_html__( 'توضیح', 'cnckaran-core' ), __( 'از تأمین قطعهٔ آماده تا ساخت سفارشی', 'cnckaran-core' ) ) );
		$row = new Repeater();
		$row->add_control( 'item_part', [ 'label' => esc_html__( 'قطعه', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'base', 'options' => Parts::options() ] );
		$row->add_control( 'item_title', $text( esc_html__( 'عنوان', 'cnckaran-core' ) ) );
		$row->add_control( 'item_text', $text( esc_html__( 'توضیح', 'cnckaran-core' ) ) );
		$row->add_control( 'item_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$make = static function ( string $part, string $title, string $about ): array {
			return [ 'item_part' => $part, 'item_title' => $title, 'item_text' => $about ];
		};
		$this->add_control( 'items', [
			'label'       => esc_html__( 'زمینه‌ها، از راست به چپ', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ item_title }}}',
			'default'     => [
				$make( 'base', __( 'بیس تارت و هولدر', 'cnckaran-core' ), __( 'تأمین و فروش انواع بیس تارت و هولدرهای CNC', 'cnckaran-core' ) ),
				$make( 'bush', __( 'زیره هولدر و بوش تبدیل', 'cnckaran-core' ), __( 'عرضهٔ انواع زیره هولدر و بوش‌های تبدیل در سایزهای مختلف', 'cnckaran-core' ) ),
				$make( 'collet', __( 'تجهیزات و لوازم جانبی', 'cnckaran-core' ), __( 'تأمین تجهیزات و لوازم جانبی ماشین‌آلات CNC', 'cnckaran-core' ) ),
				$make( 'flange', __( 'قطعات نو و استوک', 'cnckaran-core' ), __( 'عرضهٔ قطعات نو و استوک وارداتی', 'cnckaran-core' ) ),
				$make( 'gear', __( 'ساخت قطعه', 'cnckaran-core' ), __( 'پذیرش سفارش ساخت قطعات صنعتی و CNC', 'cnckaran-core' ) ),
				$make( 'draft', __( 'طراحی و نقشه‌کشی', 'cnckaran-core' ), __( 'طراحی و نقشه‌کشی قطعات سفارشی متناسب با نیاز مشتری', 'cnckaran-core' ) ),
			],
		] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-as';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_head', esc_html__( 'سربرگ', 'cnckaran-core' ) );
		foreach ( [ 'title' => esc_html__( 'رنگ عنوان', 'cnckaran-core' ), 'text' => esc_html__( 'رنگ توضیح', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_typography( $key . '_typography', $root . ' .ck-as__' . $key );
			$this->kit_color( $key . '_color', $label, $root . ' .ck-as__' . $key );
		}
		$this->end_controls_section();

		$this->style_section( 'section_style_parts', esc_html__( 'قطعه‌ها', 'cnckaran-core' ) );
		$this->kit_size( 'part_height', esc_html__( 'اندازهٔ قطعه', 'cnckaran-core' ), $root, '--ck-as-h: {{SIZE}}px;', [ 80, 420 ], $px );
		$this->kit_color( 'axis_color', esc_html__( 'رنگ محور', 'cnckaran-core' ), $root, '--ck-as-axis: {{VALUE}};' );
		$this->kit_color( 'grid_color', esc_html__( 'رنگ شبکهٔ پس‌زمینه', 'cnckaran-core' ), $root, '--ck-as-grid: {{VALUE}};' );
		$this->kit_color( 'shadow_color', esc_html__( 'رنگ سایه', 'cnckaran-core' ), $root, '--ck-as-shadow: {{VALUE}};' );
		$this->kit_color( 'draft_color', esc_html__( 'رنگ خط نقشه', 'cnckaran-core' ), $root, '--ck-as-draft: {{VALUE}};' );
		$this->end_controls_section();

		$this->style_section( 'section_style_items', esc_html__( 'نوشته‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'name_typography', $root . ' .ck-as__name' );
		$this->kit_typography( 'about_typography', $root . ' .ck-as__say p' );
		$this->kit_color( 'about_color', esc_html__( 'رنگ توضیح', 'cnckaran-core' ), $root . ' .ck-as__say p' );
		$build = function ( string $state ) use ( $root ): callable {
			return function ( string $suffix ) use ( $root, $state ) {
				$this->kit_color( 'name_color' . $suffix, esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $root . ' .ck-as__item' . $state . ' .ck-as__name' );
				$this->kit_color( 'pin_color' . $suffix, esc_html__( 'رنگ خط اتصال', 'cnckaran-core' ), $root . ' .ck-as__item' . $state, '--ck-as-pin: {{VALUE}};' );
			};
		};
		$this->kit_states( 'item_states', [ 'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ], 'hover' => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( ':hover' ) ] ] );
		$this->end_controls_section();
	}
}
