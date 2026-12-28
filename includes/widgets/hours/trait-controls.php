<?php
namespace Cnckaran_Core\Widgets\Hours;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های ساعت کاری. پیش‌فرض‌های طرح در assets/css/widgets/hours.css. */
trait Controls {

	private function register_content_controls(): void {
		$text = static function ( string $label, string $default = '', string $type = Controls_Manager::TEXT, array $condition = [] ): array {
			return [ 'label' => $label, 'type' => $type, 'default' => $default, 'dynamic' => [ 'active' => true ], 'label_block' => true, 'condition' => $condition ];
		};

		$this->start_controls_section( 'section_hours', [ 'label' => esc_html__( 'محتوا', 'cnckaran-core' ) ] );
		$this->add_control( 'title', $text( esc_html__( 'عنوان', 'cnckaran-core' ), __( 'ساعت کاری', 'cnckaran-core' ) ) + [ 'description' => esc_html__( 'ساعت‌ها از «تنظیمات سایت» می‌آیند و نشانهٔ امروز به وقت تهران است.', 'cnckaran-core' ) ] );
		$this->add_control( 'title_tag', [ 'label' => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'h2', 'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'div' => 'div' ] ] );
		$this->add_control( 'closed', $text( esc_html__( 'متن روز تعطیل', 'cnckaran-core' ), __( 'تعطیل', 'cnckaran-core' ) ) );
		$this->add_control( 'today', $text( esc_html__( 'متن کنار امروز', 'cnckaran-core' ), __( 'امروز', 'cnckaran-core' ) ) );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-hr';
		$this->style_section( 'section_style_hours', esc_html__( 'ساعت کاری', 'cnckaran-core' ) );
		foreach ( [ 'title' => esc_html__( 'رنگ عنوان', 'cnckaran-core' ), 'day' => esc_html__( 'رنگ روز', 'cnckaran-core' ), 'time' => esc_html__( 'رنگ ساعت', 'cnckaran-core' ) ] as $key => $label ) {
			$this->kit_typography( $key . '_typography', $root . ' .ck-hr__' . $key );
			$this->kit_color( $key . '_color', $label, $root . ' .ck-hr__' . $key );
		}
		$this->kit_color( 'bar_color', esc_html__( 'رنگ نوار روزهای کاری', 'cnckaran-core' ), $root, '--ck-hr-bar: {{VALUE}};' );
		$this->kit_color( 'now_color', esc_html__( 'رنگ نشانهٔ همین لحظه', 'cnckaran-core' ), $root, '--ck-hr-now: {{VALUE}};' );
		$this->end_controls_section();
	}
}
