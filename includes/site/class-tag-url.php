<?php
namespace Cnckaran_Core\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تگ پویای المنتور: لینک تماس، پیام‌رسان، شبکه، ایمیل و نقشه در هر کنترل لینک */
class Tag_Url extends \Elementor\Core\DynamicTags\Data_Tag {

	public function get_name() {
		return Bind::URL;
	}

	public function get_title() {
		return esc_html__( 'لینک تماس و شبکه‌ها', 'cnckaran-core' );
	}

	public function get_group() {
		return Tag_Text::GROUP;
	}

	public function get_categories() {
		return [ \Elementor\Modules\DynamicTags\Module::URL_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control( 'key', [ 'label' => esc_html__( 'کدام؟', 'cnckaran-core' ), 'type' => \Elementor\Controls_Manager::SELECT, 'options' => Bind::options( true ) ] );
		$this->add_control( 'text', [ 'label' => esc_html__( 'پیام آمادهٔ واتساپ', 'cnckaran-core' ), 'type' => \Elementor\Controls_Manager::TEXTAREA, 'description' => esc_html__( 'خالی = پیام تنظیمات سایت.', 'cnckaran-core' ) ] );
	}

	public function get_value( array $options = [] ) {
		return Bind::value( (string) $this->get_settings( 'key' ), true, (string) $this->get_settings( 'text' ) );
	}
}
