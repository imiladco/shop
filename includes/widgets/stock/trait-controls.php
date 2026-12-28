<?php
namespace Cnckaran_Core\Widgets\Stock;

use Cnckaran_Core\Support\Terms;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های سکشن استوک. پیش‌فرض‌های طرح در assets/css/widgets/stock.css. */
trait Controls {

	private function text_field( string $id, string $label, string $default = '', array $extra = [] ): void {
		$this->add_control( $id, $extra + [ 'label' => $label, 'type' => Controls_Manager::TEXT, 'default' => $default, 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
	}

	private function register_content_controls(): void {
		$this->start_controls_section( 'section_head', [ 'label' => esc_html__( 'عنوان', 'cnckaran-core' ) ] );
		$this->text_field( 'title', esc_html__( 'عنوان', 'cnckaran-core' ), esc_html__( 'استوک وارداتی', 'cnckaran-core' ) );
		$this->text_field( 'description', esc_html__( 'توضیح', 'cnckaran-core' ), esc_html__( 'قطعهٔ اصل دست‌دوم، با ضمانت تعویض', 'cnckaran-core' ) );
		$this->add_control( 'title_tag', [
			'label'   => esc_html__( 'تگ HTML عنوان', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'h2',
			'options' => [ 'h1' => 'H1', 'h2' => 'H2', 'h3' => 'H3', 'h4' => 'H4', 'h5' => 'H5', 'h6' => 'H6', 'div' => 'div' ],
		] );
		$this->item_icon_controls( $this, 'head_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'nav-globe' );
		$this->text_field( 'button_text', esc_html__( 'متن دکمه', 'cnckaran-core' ), esc_html__( 'همهٔ استوک‌ها در فروشگاه', 'cnckaran-core' ), [ 'separator' => 'before' ] );
		$this->add_control( 'button_link', [ 'label' => esc_html__( 'لینک دکمه', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		$this->item_icon_controls( $this, 'button_icon', esc_html__( 'آیکون دکمه', 'cnckaran-core' ), 'arrow-left' );
		$this->end_controls_section();

		$this->start_controls_section( 'section_parts', [ 'label' => esc_html__( 'قطعه‌ها', 'cnckaran-core' ) ] );
		$this->add_control( 'product_terms', [
			'label'       => esc_html__( 'ویژگی یا برچسب', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT2,
			'multiple'    => true,
			'label_block' => true,
			'options'     => Terms::product_term_options(),
			'default'     => [],
			'description' => esc_html__( 'مثلاً وضعیت: استوک. خالی = همهٔ محصولات.', 'cnckaran-core' ),
		] );
		$this->add_control( 'categories', [
			'label'       => esc_html__( 'فقط از این دسته‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT2,
			'multiple'    => true,
			'label_block' => true,
			'options'     => Terms::editor_options( 'product_cat' ),
			'default'     => [],
		] );
		$this->add_control( 'posts_per_page', [ 'label' => esc_html__( 'تعداد قطعه در هر کشور', 'cnckaran-core' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 12, 'default' => 6 ] );
		$this->add_control( 'orderby', [
			'label'   => esc_html__( 'مرتب‌سازی', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'date',
			'options' => [
				'date'       => esc_html__( 'جدیدترین', 'cnckaran-core' ),
				'popularity' => esc_html__( 'پرفروش‌ترین', 'cnckaran-core' ),
				'price'      => esc_html__( 'ارزان‌ترین', 'cnckaran-core' ),
				'price-desc' => esc_html__( 'گران‌ترین', 'cnckaran-core' ),
				'title'      => esc_html__( 'نام', 'cnckaran-core' ),
				'menu_order' => esc_html__( 'ترتیب دستی ووکامرس', 'cnckaran-core' ),
			],
		] );
		$this->add_control( 'order', [
			'label'     => esc_html__( 'جهت', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => 'DESC',
			'options'   => [ 'DESC' => esc_html__( 'نزولی', 'cnckaran-core' ), 'ASC' => esc_html__( 'صعودی', 'cnckaran-core' ) ],
			'condition' => [ 'orderby' => [ 'date', 'title', 'menu_order' ] ],
		] );
		$this->add_control( 'hide_out_of_stock', [ 'label' => esc_html__( 'پنهان کردن ناموجودها', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes' ] );
		$this->end_controls_section();

		$this->start_controls_section( 'section_tabs', [ 'label' => esc_html__( 'کشورها', 'cnckaran-core' ) ] );
		$this->add_control( 'tab_taxonomy', [
			'label'       => esc_html__( 'از کدام ویژگی', 'cnckaran-core' ),
			'type'        => Controls_Manager::SELECT,
			'default'     => 'pa_origin',
			'options'     => ( is_admin() ? Terms::product_taxonomies() : [] ) + [ 'pa_origin' => esc_html__( 'کشور سازنده', 'cnckaran-core' ) ],
			'description' => esc_html__( 'هم زبانه‌ها و هم برچسب روی عکس از همین می‌آید.', 'cnckaran-core' ),
		] );
		$this->add_control( 'show_tabs', [ 'label' => esc_html__( 'نمایش زبانه‌ها', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'description' => esc_html__( 'با کمتر از دو کشور خودش پنهان می‌شود.', 'cnckaran-core' ) ] );
		$this->text_field( 'all_tab', esc_html__( 'متن زبانهٔ اول', 'cnckaran-core' ), esc_html__( 'همه', 'cnckaran-core' ), [ 'condition' => [ 'show_tabs' => 'yes' ] ] );
		$this->text_field( 'badge_prefix', esc_html__( 'پیش از نام کشور روی عکس', 'cnckaran-core' ), esc_html__( 'ساخت', 'cnckaran-core' ) );
		$this->end_controls_section();

		$this->start_controls_section( 'section_card', [ 'label' => esc_html__( 'کارت', 'cnckaran-core' ) ] );
		$this->add_control( 'image_size', [
			'label'   => esc_html__( 'اندازهٔ فایل عکس', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'woocommerce_thumbnail',
			'options' => [ 'woocommerce_thumbnail' => esc_html__( 'بندانگشتی فروشگاه', 'cnckaran-core' ), 'medium' => esc_html__( 'متوسط', 'cnckaran-core' ), 'woocommerce_single' => esc_html__( 'صفحهٔ محصول', 'cnckaran-core' ) ],
		] );
		$this->text_field( 'ask_text', esc_html__( 'دکمهٔ محصول بی‌قیمت', 'cnckaran-core' ), esc_html__( 'استعلام', 'cnckaran-core' ) );
		$this->add_control( 'ask_link', [
			'label'       => esc_html__( 'لینک استعلام', 'cnckaran-core' ),
			'type'        => Controls_Manager::URL,
			'dynamic'     => [ 'active' => true ],
			'default'     => [ 'url' => '#quote' ],
			'description' => esc_html__( 'اگر پنجرهٔ استعلام هدر روشن باشد همان باز می‌شود. {name}، {sku} و {url} جای مشخصات محصول‌اند.', 'cnckaran-core' ),
		] );
		$this->text_field( 'ask_note', esc_html__( 'به‌جای قیمت', 'cnckaran-core' ), esc_html__( 'قیمت روز', 'cnckaran-core' ) );
		$this->text_field( 'out_note', esc_html__( 'متن ناموجود', 'cnckaran-core' ), esc_html__( 'ناموجود', 'cnckaran-core' ) );
		$this->end_controls_section();
	}

	private function register_style_controls(): void {
		$this->style_section( 'section_style_skeleton', esc_html__( 'اسکلتون (هنگام فیلتر)', 'cnckaran-core' ) );
		$this->add_skeleton_look( '{{WRAPPER}} .ck-lt' );
		$this->end_controls_section();

		$root = '{{WRAPPER}} .ck-lt';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->style_section( 'section_style_box', esc_html__( 'قاب سکشن', 'cnckaran-core' ) );
		$this->kit_heading( 'heading_strip', esc_html__( 'نوار بالا', 'cnckaran-core' ) );
		$this->kit_background( 'strip_bg', $root . ' .ck-lt__strip' );
		$this->kit_size( 'strip_height', esc_html__( 'ارتفاع', 'cnckaran-core' ), $root, '--ck-lt-strip: {{SIZE}}px;', [ 48, 160 ], $px );
		$this->kit_heading( 'heading_bed', esc_html__( 'بستر کارت‌ها', 'cnckaran-core' ) );
		$this->kit_background( 'bed_bg', $root . ' .ck-lt__bed' );
		$this->kit_size( 'bed_padding', esc_html__( 'فاصلهٔ داخلی', 'cnckaran-core' ), $root, '--ck-lt-pad: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->kit_size( 'box_radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-lt-r: {{SIZE}}px;', [ 0, 60 ], $px );
		$this->kit_size( 'joint_gap', esc_html__( 'شکاف نوار و بستر', 'cnckaran-core' ), $root, '--ck-lt-slot: {{SIZE}}px;', [ 0, 24 ], $px );
		$this->kit_number( 'nose', esc_html__( 'اندازهٔ زبانه', 'cnckaran-core' ), $root, '--ck-lt-nose: {{SIZE}};', [ 0.3, 1, 0.05 ] );
		$this->end_controls_section();

		$this->style_section( 'section_style_head', esc_html__( 'عنوان', 'cnckaran-core' ) );
		$this->kit_typography( 'title_typography', $root . ' .ck-lt__title' );
		$this->kit_color( 'title_color', esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $root . ' .ck-lt__title' );
		$this->kit_typography( 'desc_typography', $root . ' .ck-lt__desc' );
		$this->kit_color( 'desc_color', esc_html__( 'رنگ توضیح', 'cnckaran-core' ), $root . ' .ck-lt__desc' );
		$this->kit_color( 'icon_color', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $root . ' .ck-lt__icon' );
		$this->kit_color( 'icon_bg', esc_html__( 'پس‌زمینهٔ آیکون', 'cnckaran-core' ), $root . ' .ck-lt__icon', 'background-color: {{VALUE}};' );
		$this->end_controls_section();

		$tab = $root . ' .ck-lt__from button';
		$this->style_section( 'section_style_tabs', esc_html__( 'کشورها', 'cnckaran-core' ) );
		$this->kit_typography( 'tab_typography', $tab );
		$this->kit_states( 'tab_states', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $tab ) {
				$this->kit_color( 'tab_color', esc_html__( 'رنگ', 'cnckaran-core' ), $tab );
				$this->kit_color( 'tab_count_color', esc_html__( 'رنگ تعداد', 'cnckaran-core' ), $tab . ' small' );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $tab ) {
				$this->kit_color( 'tab_color_hover', esc_html__( 'رنگ', 'cnckaran-core' ), $tab . ':hover' );
			} ],
			'active' => [ esc_html__( 'فعال', 'cnckaran-core' ), function () use ( $tab ) {
				$this->kit_color( 'tab_color_active', esc_html__( 'رنگ', 'cnckaran-core' ), $tab . '[aria-pressed=true]' );
			} ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_list', esc_html__( 'چیدمان کارت‌ها', 'cnckaran-core' ) );
		$this->add_responsive_control( 'columns', [ 'label' => esc_html__( 'تعداد ستون (دسکتاپ)', 'cnckaran-core' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 4, 'placeholder' => 3, 'selectors' => [ $root => '--ck-lt-n: {{VALUE}};' ] ] );
		$this->add_responsive_control( 'lines', [ 'label' => esc_html__( 'تعداد ردیف کشیدنی (موبایل)', 'cnckaran-core' ), 'type' => Controls_Manager::NUMBER, 'min' => 1, 'max' => 3, 'placeholder' => 2, 'selectors' => [ $root => '--ck-lt-lines: {{VALUE}};' ] ] );
		$this->kit_size( 'gap', esc_html__( 'فاصلهٔ کارت‌ها', 'cnckaran-core' ), $root, '--ck-lt-gap: {{SIZE}}px;', [ 0, 40 ], $px );
		$this->end_controls_section();

		$item = $root . ' .ck-lt__item';
		$this->style_section( 'section_style_card', esc_html__( 'کارت', 'cnckaran-core' ) );
		$this->kit_background( 'card_bg', $item . ' .ck-lt__face' );
		$this->kit_size( 'card_radius', esc_html__( 'گردی گوشه', 'cnckaran-core' ), $root, '--ck-lt-cr: {{SIZE}}px;', [ 0, 40 ], $px );
		$this->kit_size( 'card_height', esc_html__( 'کمینهٔ ارتفاع', 'cnckaran-core' ), $item, 'min-height: {{SIZE}}px;', [ 120, 320 ], $px );
		$this->kit_size( 'media_width', esc_html__( 'عرض عکس', 'cnckaran-core' ), $root, '--ck-lt-media: {{SIZE}}px;', [ 80, 240 ], $px );
		$this->kit_background( 'media_bg', $item . ' .ck-lt__media' );
		$this->kit_radius( 'media_radius', $item . ' .ck-lt__media' );
		foreach ( [
			'badge' => [ esc_html__( 'برچسب کشور', 'cnckaran-core' ), '.ck-lt__badge' ],
			'cat'   => [ esc_html__( 'دسته', 'cnckaran-core' ), '.ck-lt__cat' ],
			'name'  => [ esc_html__( 'نام', 'cnckaran-core' ), '.ck-lt__name a' ],
			'price' => [ esc_html__( 'قیمت', 'cnckaran-core' ), '.ck-card__now' ],
			'note'  => [ esc_html__( 'به‌جای قیمت', 'cnckaran-core' ), '.ck-card__note' ],
		] as $key => [ $label, $class ] ) {
			$this->kit_heading( 'heading_' . $key, $label );
			$this->kit_typography( $key . '_typography', $item . ' ' . $class );
			$this->kit_color( $key . '_color', esc_html__( 'رنگ', 'cnckaran-core' ), $item . ' ' . $class );
		}
		$this->kit_color( 'badge_bg', esc_html__( 'پس‌زمینهٔ برچسب', 'cnckaran-core' ), $item . ' .ck-lt__badge', 'background-color: {{VALUE}};' );
		$this->end_controls_section();

		$go  = $item . ':not(.is-ask) .ck-lt__get';
		$ask = $item . ' a.ck-lt__get';
		$all = $root . ' .ck-lt__all';
		$this->style_section( 'section_style_buttons', esc_html__( 'دکمه‌ها', 'cnckaran-core' ) );
		$this->kit_size( 'get_size', esc_html__( 'اندازهٔ دکمهٔ گوشهٔ کارت', 'cnckaran-core' ), $root, '--ck-lt-get: {{SIZE}}px;', [ 36, 80 ], $px );
		$this->kit_typography( 'ask_typography', $ask );
		$this->kit_typography( 'all_typography', $all );
		$this->kit_radius( 'all_radius', $all );
		$build = function ( string $hover ) use ( $item, $go, $ask, $all ): callable {
			return function ( string $suffix ) use ( $item, $go, $ask, $all, $hover ) {
				foreach ( [
					'go'  => [ esc_html__( 'پیکان', 'cnckaran-core' ), '' !== $hover ? $item . ':not(.is-ask):hover .ck-lt__get' : $go ],
					'ask' => [ esc_html__( 'استعلام', 'cnckaran-core' ), $ask . $hover ],
					'all' => [ esc_html__( 'همهٔ استوک‌ها', 'cnckaran-core' ), $all . $hover ],
				] as $key => [ $label, $selector ] ) {
					$this->kit_color( $key . '_color' . $suffix, $label . ': ' . esc_html__( 'رنگ', 'cnckaran-core' ), $selector );
					$this->kit_color( $key . '_bg' . $suffix, $label . ': ' . esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $selector, 'background-color: {{VALUE}};' );
				}
			};
		};
		$this->kit_states( 'button_states', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), $build( '' ) ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), $build( ':hover' ) ],
		] );
		$this->end_controls_section();
	}
}
