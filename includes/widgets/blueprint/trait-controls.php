<?php
namespace Cnckaran_Core\Widgets\Blueprint;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های رویکرد با نقشه. پیش‌فرض‌های طرح در assets/css/widgets/blueprint.css. */
trait Controls {

	private function register_content_controls(): void {
		$text = static function ( string $label, string $default = '', string $type = Controls_Manager::TEXT ): array {
			return [ 'label' => $label, 'type' => $type, 'default' => $default, 'dynamic' => [ 'active' => true ], 'label_block' => true ];
		};
		$this->start_controls_section( 'section_say', [ 'label' => esc_html__( 'محتوا', 'cnckaran-core' ) ] );
		$this->add_control( 'kicker', $text( esc_html__( 'نوشتهٔ بالای تیتر', 'cnckaran-core' ), __( 'رویکرد ما', 'cnckaran-core' ) ) );
		$this->add_control( 'title', $text( esc_html__( 'تیتر', 'cnckaran-core' ), __( "تأمین یک قطعهٔ مناسب،\nتنها یک معامله نیست.", 'cnckaran-core' ), Controls_Manager::TEXTAREA ) );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML تیتر', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'div' => 'div' ] ] );
		$this->add_control( 'text', $text( esc_html__( 'توضیح', 'cnckaran-core' ), __( 'گامی مؤثر در افزایش دقت، کیفیت و بهره‌وری تولید مشتریان است.', 'cnckaran-core' ), Controls_Manager::TEXTAREA ) );
		$this->add_control( 'photo', [ 'label' => esc_html__( 'عکس نیمهٔ فلزی', 'cnckaran-core' ), 'type' => Controls_Manager::MEDIA, 'description' => esc_html__( 'عکس مربع و بی‌پس‌زمینهٔ همین فلنج. بدون عکس، فولاد ساده کشیده می‌شود.', 'cnckaran-core' ) ] );
		$row = new Repeater();
		$row->add_control( 'point_title', $text( esc_html__( 'عنوان', 'cnckaran-core' ) ) );
		$row->add_control( 'point_text', $text( esc_html__( 'توضیح', 'cnckaran-core' ) ) );
		$this->add_control( 'points', [
			'label'       => esc_html__( 'نکته‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ point_title }}}',
			'default'     => [
				[ 'point_title' => __( 'تخصص فنی', 'cnckaran-core' ), 'point_text' => __( 'شناخت تجهیزات و برندهای مختلف CNC', 'cnckaran-core' ) ],
				[ 'point_title' => __( 'راهکار متناسب با نیاز', 'cnckaran-core' ), 'point_text' => __( 'قطعهٔ نو، استوک یا ساخت سفارشی', 'cnckaran-core' ) ],
				[ 'point_title' => __( 'همراهی بلندمدت', 'cnckaran-core' ), 'point_text' => __( 'رابطه‌ای قابل‌اعتماد با صنعتگران', 'cnckaran-core' ) ],
			],
		] );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-bp';

		$this->style_section( 'section_style_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		foreach ( [ 'kicker' => esc_html__( 'رنگ نوشتهٔ بالا', 'cnckaran-core' ), 'title' => esc_html__( 'رنگ تیتر', 'cnckaran-core' ), 'text' => esc_html__( 'رنگ توضیح', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_typography( $key . '_typography', $root . ' .ck-bp__' . $key );
			$this->kit_color( $key . '_color', $label, $root . ' .ck-bp__' . $key );
		}
		$this->end_controls_section();

		$this->style_section( 'section_style_points', esc_html__( 'نکته‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'point_typography', $root . ' .ck-bp__point' );
		$this->kit_color( 'point_color', esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $root . ' .ck-bp__point' );
		$this->kit_typography( 'about_typography', $root . ' .ck-bp__points p' );
		$this->kit_color( 'about_color', esc_html__( 'رنگ توضیح', 'cnckaran-core' ), $root . ' .ck-bp__points p' );
		$this->kit_color( 'point_line', esc_html__( 'رنگ خط بین نکته‌ها', 'cnckaran-core' ), $root, '--ck-line-2: {{VALUE}};' );
		$this->end_controls_section();

		$this->style_section( 'section_style_sheet', esc_html__( 'نقشه', 'cnckaran-core' ) );
		$this->kit_size( 'sheet_width', esc_html__( 'بیشینهٔ عرض', 'cnckaran-core' ), $root . ' .ck-bp__sheet', 'max-width: {{SIZE}}px;', [ 200, 800 ], [ 'size_units' => [ 'px' ] ] );
		foreach ( [ 'ink' => esc_html__( 'رنگ خط قطعه', 'cnckaran-core' ), 'dim' => esc_html__( 'رنگ اندازه‌ها', 'cnckaran-core' ), 'cut' => esc_html__( 'رنگ خط برش', 'cnckaran-core' ), 'grid' => esc_html__( 'رنگ شبکهٔ پس‌زمینه', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_color( 'sheet_' . $key, $label, $root, '--ck-bp-' . $key . ': {{VALUE}};' );
		}
		$this->end_controls_section();
	}
}
