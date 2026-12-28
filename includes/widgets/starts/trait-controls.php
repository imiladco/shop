<?php
namespace Cnckaran_Core\Widgets\Starts;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های راه‌های شروع. پیش‌فرض‌های طرح در assets/css/widgets/starts.css. */
trait Controls {

	private function register_content_controls(): void {
		$text = static function ( string $label, string $default = '', string $type = Controls_Manager::TEXT, array $condition = [] ): array {
			return [ 'label' => $label, 'type' => $type, 'default' => $default, 'dynamic' => [ 'active' => true ], 'label_block' => true, 'condition' => $condition ];
		};

		$this->start_controls_section( 'section_items', [ 'label' => esc_html__( 'محتوا', 'cnckaran-core' ) ] );
		$this->add_control( 'title', $text( esc_html__( 'عنوان', 'cnckaran-core' ), __( 'کارتان را از همین‌جا شروع کنید', 'cnckaran-core' ) ) );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ] ] );
		$this->add_control( 'text', $text( esc_html__( 'توضیح', 'cnckaran-core' ), __( 'لازم نیست منتظر جواب تلفن بمانید. درخواستتان را بنویسید تا به دست کارشناس برسد.', 'cnckaran-core' ), Controls_Manager::TEXTAREA ) );
		$row = new Repeater();
		$row->add_control( 'item_art', [ 'label' => esc_html__( 'نقاشی', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'part', 'options' => [ 'part' => esc_html__( 'بوش فلزی', 'cnckaran-core' ), 'draft' => esc_html__( 'نقشهٔ بوش', 'cnckaran-core' ), 'parcel' => esc_html__( 'بسته', 'cnckaran-core' ), 'image' => esc_html__( 'تصویر خودم', 'cnckaran-core' ), 'none' => esc_html__( 'هیچ', 'cnckaran-core' ) ] ] );
		$row->add_control( 'item_image', [ 'label' => esc_html__( 'تصویر', 'cnckaran-core' ), 'type' => Controls_Manager::MEDIA, 'condition' => [ 'item_art' => 'image' ] ] );
		$row->add_control( 'item_title', $text( esc_html__( 'عنوان', 'cnckaran-core' ) ) );
		$row->add_control( 'item_text', $text( esc_html__( 'توضیح', 'cnckaran-core' ) ) );
		$row->add_control( 'item_button', $text( esc_html__( 'متن لینک', 'cnckaran-core' ) ) );
		$row->add_control( 'item_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'description' => esc_html__( '#quote پنجرهٔ استعلام و #craft پنجرهٔ سفارش ساخت را باز می‌کند.', 'cnckaran-core' ) ] );
		$make = static function ( string $art, string $title, string $about, string $button, string $url ): array {
			return [ 'item_art' => $art, 'item_title' => $title, 'item_text' => $about, 'item_button' => $button, 'item_link' => [ 'url' => $url ] ];
		};
		$this->add_control( 'items', [
			'label'       => esc_html__( 'ردیف‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ item_title }}}',
			'default'     => [
				$make( 'part', __( 'استعلام قیمت', 'cnckaran-core' ), __( 'نام قطعه و تعداد کافی است', 'cnckaran-core' ), __( 'شروع استعلام', 'cnckaran-core' ), '#quote' ),
				$make( 'draft', __( 'سفارش ساخت', 'cnckaran-core' ), __( 'نقشه، نمونه یا ایده‌تان را بگویید', 'cnckaran-core' ), __( 'ثبت سفارش', 'cnckaran-core' ), '#craft' ),
				$make( 'parcel', __( 'پیگیری سفارش', 'cnckaran-core' ), __( 'وضعیت سفارش در حساب شما', 'cnckaran-core' ), __( 'دیدن سفارش‌ها', 'cnckaran-core' ), '/my-account/orders/' ),
			],
		] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-gt';
		$this->style_section( 'section_style_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		foreach ( [ 'title' => esc_html__( 'رنگ عنوان', 'cnckaran-core' ), 'text' => esc_html__( 'رنگ توضیح', 'cnckaran-core' ), 'name' => esc_html__( 'رنگ عنوان ردیف', 'cnckaran-core' ), 'about' => esc_html__( 'رنگ توضیح ردیف', 'cnckaran-core' ), 'more' => esc_html__( 'رنگ لینک', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_typography( $key . '_typography', $root . ' .ck-gt__' . $key );
			$this->kit_color( $key . '_color', $label, $root . ' .ck-gt__' . $key );
		}
		$this->end_controls_section();

		$this->style_section( 'section_style_art', esc_html__( 'نقاشی و خط‌ها', 'cnckaran-core' ) );
		$this->kit_size( 'art_width', esc_html__( 'عرض نقاشی', 'cnckaran-core' ), $root, '--ck-gt-art: {{SIZE}}px;', [ 60, 320 ], [ 'size_units' => [ 'px' ] ] );
		$this->kit_color( 'line_color', esc_html__( 'رنگ خط‌ها', 'cnckaran-core' ), $root, '--ck-line-2: {{VALUE}};' );
		$this->end_controls_section();
	}
}
