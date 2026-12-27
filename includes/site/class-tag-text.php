<?php
namespace Cnckaran_Core\Site;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تگ پویای المنتور: شماره، نشانی، ساعت کاری… در هر ویجت متنی */
class Tag_Text extends \Elementor\Core\DynamicTags\Tag {

	public const GROUP = 'cnckaran-site';

	public function get_name() {
		return Bind::TEXT;
	}

	public function get_title() {
		return esc_html__( 'اطلاعات تماس', 'cnckaran-core' );
	}

	public function get_group() {
		return self::GROUP;
	}

	public function get_categories() {
		return [ \Elementor\Modules\DynamicTags\Module::TEXT_CATEGORY ];
	}

	protected function register_controls() {
		$this->add_control( 'key', [ 'label' => esc_html__( 'کدام؟', 'cnckaran-core' ), 'type' => \Elementor\Controls_Manager::SELECT, 'options' => Bind::options( false ) ] );
	}

	public function render() {
		echo nl2br( esc_html( Bind::value( (string) $this->get_settings( 'key' ), false ) ) );
	}
}
