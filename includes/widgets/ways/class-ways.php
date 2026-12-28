<?php
namespace Cnckaran_Core\Widgets\Ways;

use Cnckaran_Core\Widgets\Widget_Base;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «فهرست راه‌ها»: سطرهای آیکون‌دار «قطعهٔ نو / استوک / ساخت سفارشی».
 * رنگش از متن اطراف می‌آید، پس روی آبیِ هیرو سفید و روی صفحهٔ روشن تیره است.
 */
class Ways extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Item_Icon;
	use List_Style;

	public function get_name(): string {
		return 'cnckaran-ways';
	}

	public function get_title(): string {
		return esc_html__( 'فهرست راه‌ها', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-icon-list';
	}

	public function get_keywords(): array {
		return [ 'list', 'icon', 'services', 'فهرست', 'لیست', 'خدمات', 'هیرو', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-ways' ];
	}

	/** @return array<int,array<string,string>> سطرهای طرح؛ هیرو هم از همین می‌سازد */
	public static function design_rows(): array {
		$row = static function ( string $title, string $text, string $icon ): array {
			return [ 'list_title' => $title, 'list_text' => $text, 'list_icon_type' => 'design', 'list_icon_design' => $icon ];
		};

		return [
			$row( __( 'قطعهٔ نو', 'cnckaran-core' ), __( 'هولدر، بوش و کولت از انبار', 'cnckaran-core' ), 'box' ),
			$row( __( 'استوک وارداتی', 'cnckaran-core' ), __( 'قطعهٔ اصل دست‌دوم، با ضمانت تعویض', 'cnckaran-core' ), 'globe' ),
			$row( __( 'ساخت سفارشی', 'cnckaran-core' ), __( 'از روی نمونه یا نقشهٔ شما', 'cnckaran-core' ), 'cog' ),
		];
	}

	protected function register_controls(): void {
		$this->start_controls_section( 'section_list', [ 'label' => esc_html__( 'سطرها', 'cnckaran-core' ) ] );
		$item = new Repeater();
		$item->add_control( 'list_title', [ 'label' => esc_html__( 'عنوان', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'عنوان', 'cnckaran-core' ), 'label_block' => true, 'dynamic' => [ 'active' => true ] ] );
		$item->add_control( 'list_text', [ 'label' => esc_html__( 'توضیح', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'label_block' => true, 'dynamic' => [ 'active' => true ] ] );
		$item->add_control( 'list_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$this->item_icon_controls( $item, 'list_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'box' );
		$this->add_control( 'list', [ 'label' => esc_html__( 'سطرها', 'cnckaran-core' ), 'type' => Controls_Manager::REPEATER, 'fields' => $item->get_controls(), 'title_field' => '{{{ list_title }}}', 'default' => self::design_rows() ] );
		$this->end_controls_section();

		$root = '{{WRAPPER}} .ck-wy';
		$this->style_section( 'section_style_list', esc_html__( 'فهرست راه‌ها', 'cnckaran-core' ) );
		$this->kit_size( 'row_height', esc_html__( 'کمینهٔ ارتفاع سطر', 'cnckaran-core' ), $root . ' .ck-wy__way', 'min-height: {{SIZE}}px;', [ 30, 200 ], [ 'size_units' => [ 'px' ] ] );
		$this->list_look( $root, $root );
		$this->end_controls_section();
	}

	protected function render(): void {
		$this->guard( function () {
			$c     = Config::from_settings( $this->get_settings_for_display() );
			$parts = [];
			foreach ( $c->items as $i => $item ) {
				$parts[ $i ] = [
					'icon'  => self::item_icon( $item['raw'], 'list_icon', 'ck-wy__icon' ),
					'attrs' => $this->link_attrs( 'ck_wy_' . $i, is_array( $item['raw']['list_link'] ?? null ) ? $item['raw']['list_link'] : [] ),
				];
			}
			if ( ! $parts ) {
				$this->editor_notice( __( 'سطری تعریف نشده است.', 'cnckaran-core' ) );
			}

			echo Renderer::render( $c, $parts ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}
}
