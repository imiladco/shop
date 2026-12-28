<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Cnckaran_Core\Support\Icons;
use Cnckaran_Core\Support\Terms;
use Cnckaran_Core\Site\Bind;
use Cnckaran_Core\Widgets\Social\Networks;
use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های محتوای هدر سایت. */
trait Content_Controls {

	private function register_content_controls(): void {
		$this->band_controls();
		$this->top_controls();
		$this->rail_controls();
		$this->stock_controls();
		$this->dock_controls();
		$this->contact_controls();
		$this->quote_controls();
		$this->craft_controls();
	}

	private function text_control( string $id, string $label, string $default, array $extra = [] ): void {
		$this->add_control( $id, $extra + [
			'label'       => $label,
			'type'        => Controls_Manager::TEXT,
			'default'     => $default,
			'dynamic'     => [ 'active' => true ],
			'label_block' => true,
		] );
	}

	private function switch_control( string $id, string $label, string $description = '' ): void {
		$this->add_control( $id, [ 'label' => $label, 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'description' => $description ] );
	}

	private function link_control( string $id, string $label = '' ): void {
		$this->add_control( $id, [ 'label' => '' !== $label ? $label : esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
	}

	/** آیکون یک دکمه؛ همان سه کلید item_icon */
	private function button_icon_controls( string $prefix, string $default ): void {
		$this->add_control( $prefix . '_type', [
			'label'   => esc_html__( 'آیکون', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'default' => 'design',
			'options' => [
				'none'   => esc_html__( 'بدون آیکون', 'cnckaran-core' ),
				'design' => esc_html__( 'آیکون‌های طرح', 'cnckaran-core' ),
				'custom' => esc_html__( 'انتخاب از کتابخانه / آپلود SVG', 'cnckaran-core' ),
			],
		] );
		$this->add_control( $prefix . '_design', [ 'label' => esc_html__( 'آیکون طرح', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => $default, 'options' => Icons::options(), 'condition' => [ $prefix . '_type' => 'design' ] ] );
		$this->add_control( $prefix, [ 'label' => esc_html__( 'انتخاب آیکون', 'cnckaran-core' ), 'type' => Controls_Manager::ICONS, 'skin' => 'inline', 'condition' => [ $prefix . '_type' => 'custom' ] ] );
	}

	/** @param array<int|string,string> $defaults متن‌های آماده؛ با $icon، کلید هرکدام آیکون آن است */
	private function link_list( string $id, string $label, string $prefix, array $defaults, bool $icon = false ): void {
		$row = new Repeater();
		$row->add_control( $prefix . '_text', [ 'label' => esc_html__( 'متن', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'لینک تازه', 'cnckaran-core' ), 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
		$row->add_control( $prefix . '_link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ] ] );
		if ( $icon ) {
			$this->item_icon_controls( $row, $prefix . '_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'read' );
		}
		$rows = [];
		foreach ( $defaults as $design => $text ) {
			$rows[] = [ $prefix . '_text' => $text ] + ( $icon ? [ $prefix . '_icon_type' => 'design', $prefix . '_icon_design' => $design ] : [] );
		}
		$this->add_control( $id, [
			'label'       => $label,
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ ' . $prefix . '_text }}}',
			'default'     => $rows,
		] );
	}

	private function band_controls(): void {
		$on = [ 'show_band' => 'yes' ];
		$this->start_controls_section( 'section_band', [ 'label' => esc_html__( 'نوار بالا', 'cnckaran-core' ) ] );
		$this->switch_control( 'show_band', esc_html__( 'نمایش نوار', 'cnckaran-core' ) );
		$row = new Repeater();
		$row->add_control( 'band_text', [ 'label' => esc_html__( 'متن', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
		$this->add_control( 'band_texts', [
			'label'       => esc_html__( 'جمله‌ها (یکی‌یکی می‌آیند)', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'title_field' => '{{{ band_text }}}',
			'default'     => [
				[ 'band_text' => esc_html__( 'تخصص ما، اطمینان شما', 'cnckaran-core' ) ],
				[ 'band_text' => esc_html__( 'ارسال تا یک روز کاری با پست پیشتاز', 'cnckaran-core' ) ],
				[ 'band_text' => esc_html__( 'تعویض قطعه بابت هر ایراد', 'cnckaran-core' ) ],
			],
			'condition'   => $on,
		] );
		foreach ( [
			1 => esc_html__( 'عکس قطعه، راست', 'cnckaran-core' ),
			2 => esc_html__( 'عکس قطعه، راستِ وسط (فقط دسکتاپ)', 'cnckaran-core' ),
			3 => esc_html__( 'عکس قطعه، چپِ وسط', 'cnckaran-core' ),
			4 => esc_html__( 'عکس قطعه، چپ (فقط دسکتاپ)', 'cnckaran-core' ),
		] as $i => $label ) {
			$this->add_control( 'band_image_' . $i, [ 'label' => $label, 'type' => Controls_Manager::MEDIA, 'condition' => $on ] );
		}
		$this->end_controls_section();
	}

	private function top_controls(): void {
		$this->start_controls_section( 'section_top', [ 'label' => esc_html__( 'لوگو، منو و جستجو', 'cnckaran-core' ) ] );
		$this->switch_control( 'stick_top', esc_html__( 'چسبیدن به بالای صفحه', 'cnckaran-core' ), esc_html__( 'در قالب «هدر» المنتور کار می‌کند؛ با پایین رفتن جمع‌وجور می‌شود و با بالا آمدن برمی‌گردد.', 'cnckaran-core' ) );
		$this->add_control( 'logo_source', [
			'label'     => esc_html__( 'لوگو', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'options'   => [ 'design' => esc_html__( 'لوگوی سی‌ان‌سی کاران', 'cnckaran-core' ), 'image' => esc_html__( 'تصویر دلخواه', 'cnckaran-core' ) ],
			'default'   => 'design',
			'separator' => 'before',
		] );
		$this->add_control( 'logo_image', [ 'label' => esc_html__( 'تصویر', 'cnckaran-core' ), 'type' => Controls_Manager::MEDIA, 'condition' => [ 'logo_source' => 'image' ] ] );
		$this->text_control( 'logo_tagline', esc_html__( 'شعار زیر لوگو', 'cnckaran-core' ), esc_html__( 'انتخاب حرفه‌ای، کیفیت واقعی', 'cnckaran-core' ) );
		$this->link_list( 'pages', esc_html__( 'منو (دسکتاپ)', 'cnckaran-core' ), 'page', [ esc_html__( 'استوک وارداتی', 'cnckaran-core' ), esc_html__( 'دربارهٔ ما', 'cnckaran-core' ), esc_html__( 'بلاگ', 'cnckaran-core' ) ] );
		$this->switch_control( 'show_search', esc_html__( 'جستجو', 'cnckaran-core' ) );
		$this->text_control( 'search_placeholder', esc_html__( 'متن راهنمای جستجو', 'cnckaran-core' ), esc_html__( 'نام یا کد قطعه', 'cnckaran-core' ), [ 'condition' => [ 'show_search' => 'yes' ] ] );
		$this->kit_heading( 'heading_call', esc_html__( 'دکمهٔ استعلام (دسکتاپ و ناو موبایل)', 'cnckaran-core' ) );
		$this->text_control( 'call_text', esc_html__( 'متن', 'cnckaran-core' ), esc_html__( 'استعلام قیمت', 'cnckaran-core' ) );
		$this->link_control( 'call_link' );
		$this->button_icon_controls( 'call_icon', 'nav-tag' );
		$this->end_controls_section();
	}

	private function rail_controls(): void {
		$this->start_controls_section( 'section_rail', [ 'label' => esc_html__( 'ریل دسته‌ها', 'cnckaran-core' ) ] );
		$this->text_control( 'all_text', esc_html__( 'خانهٔ اول', 'cnckaran-core' ), esc_html__( 'انبار قطعات', 'cnckaran-core' ) );
		$this->link_control( 'all_link', esc_html__( 'لینک همهٔ قطعات', 'cnckaran-core' ) );

		$row = new Repeater();
		$row->add_control( 'item_category', [ 'label' => esc_html__( 'دستهٔ محصول', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT2, 'label_block' => true, 'options' => Terms::editor_options( 'product_cat' ), 'default' => '', 'description' => esc_html__( 'لینک و تعداد موجودی از همین دسته می‌آید.', 'cnckaran-core' ) ] );
		$row->add_control( 'item_text', [ 'label' => esc_html__( 'متن', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true, 'description' => esc_html__( 'خالی = نام دسته.', 'cnckaran-core' ) ] );
		$row->add_control( 'item_link', [ 'label' => esc_html__( 'لینک دیگر', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'dynamic' => [ 'active' => true ], 'description' => esc_html__( 'خالی = صفحهٔ دسته.', 'cnckaran-core' ) ] );
		$this->item_icon_controls( $row, 'item_icon', esc_html__( 'آیکون', 'cnckaran-core' ), 'duo-base' );
		$default = [];
		foreach ( [
			'duo-base'   => __( 'بیس‌های تارت', 'cnckaran-core' ),
			'duo-shim'   => __( 'زیرهولدری', 'cnckaran-core' ),
			'duo-bush'   => __( 'بوش‌های تبدیل', 'cnckaran-core' ),
			'duo-collet' => __( 'کولت‌ها', 'cnckaran-core' ),
			'duo-nozzle' => __( 'نازل‌های آب‌صابون', 'cnckaran-core' ),
			'duo-tool'   => __( 'ابزارآلات', 'cnckaran-core' ),
		] as $icon => $text ) {
			$default[] = [ 'item_text' => $text, 'item_icon_type' => 'design', 'item_icon_design' => $icon ];
		}
		$this->add_control( 'items', [ 'label' => esc_html__( 'دسته‌ها', 'cnckaran-core' ), 'type' => Controls_Manager::REPEATER, 'fields' => $row->get_controls(), 'title_field' => '{{{ item_text || "' . esc_html__( 'نام دسته', 'cnckaran-core' ) . '" }}}', 'default' => $default ] );

		$this->kit_heading( 'heading_make', esc_html__( 'قطعهٔ نارنجی (ریل و ناو موبایل)', 'cnckaran-core' ) );
		$this->text_control( 'make_text', esc_html__( 'متن', 'cnckaran-core' ), esc_html__( 'سفارش ساخت', 'cnckaran-core' ) );
		$this->link_control( 'make_link' );
		$this->button_icon_controls( 'make_icon', 'nav-compass' );
		$this->end_controls_section();
	}

	private function stock_controls(): void {
		$this->start_controls_section( 'section_stock', [ 'label' => esc_html__( 'پنل انبار', 'cnckaran-core' ) ] );
		$this->add_control( 'stock_help', [
			'type'            => Controls_Manager::RAW_HTML,
			'raw'             => esc_html__( 'تعدادها خودکار از محصول‌های موجودِ هر دسته خوانده می‌شود. برای تفکیک «نو» و «استوک» ترم هرکدام را انتخاب کنید.', 'cnckaran-core' ),
			'content_classes' => 'elementor-panel-alert elementor-panel-alert-info',
		] );
		foreach ( [ 'new_term' => esc_html__( 'ترم «نو»', 'cnckaran-core' ), 'used_term' => esc_html__( 'ترم «استوک»', 'cnckaran-core' ) ] as $id => $label ) {
			$this->add_control( $id, [ 'label' => $label, 'type' => Controls_Manager::SELECT2, 'label_block' => true, 'options' => Terms::product_term_options(), 'default' => '' ] );
		}
		$this->add_control( 'few', [ 'label' => esc_html__( 'نمایش جمع از این تعداد به بالا', 'cnckaran-core' ), 'type' => Controls_Manager::NUMBER, 'default' => 10, 'min' => 0, 'description' => esc_html__( 'کمتر از این، به‌جای عدد «همهٔ قطعات» نوشته می‌شود.', 'cnckaran-core' ) ] );
		$this->add_control( 'stock_photo', [ 'label' => esc_html__( 'عکس پنل', 'cnckaran-core' ), 'type' => Controls_Manager::MEDIA ] );
		$this->link_list( 'depot_pages', esc_html__( 'لینک‌های پایین انبار (موبایل)', 'cnckaran-core' ), 'depot_page', [ 'truck' => esc_html__( 'پیگیری سفارش', 'cnckaran-core' ), 'read' => esc_html__( 'بلاگ', 'cnckaran-core' ), 'logo' => esc_html__( 'دربارهٔ ما', 'cnckaran-core' ) ], true );
		$this->end_controls_section();
	}

	private function dock_controls(): void {
		$this->start_controls_section( 'section_dock', [ 'label' => esc_html__( 'ناو موبایل', 'cnckaran-core' ) ] );
		$this->switch_control( 'show_dock', esc_html__( 'نمایش ناو', 'cnckaran-core' ) );
		foreach ( [
			'home'  => [ esc_html__( 'خانه', 'cnckaran-core' ), esc_html__( 'خانه', 'cnckaran-core' ) ],
			'stock' => [ esc_html__( 'انبار', 'cnckaran-core' ), esc_html__( 'انبار', 'cnckaran-core' ) ],
			'quote' => [ esc_html__( 'استعلام', 'cnckaran-core' ), esc_html__( 'استعلام', 'cnckaran-core' ) ],
			'tel'   => [ esc_html__( 'تماس', 'cnckaran-core' ), esc_html__( 'تماس', 'cnckaran-core' ) ],
		] as $key => [ $label, $default ] ) {
			$this->text_control( 'dock_' . $key, $label, $default, [ 'condition' => [ 'show_dock' => 'yes' ], 'label_block' => false ] );
		}
		$this->add_control( 'dock_help', [ 'type' => Controls_Manager::RAW_HTML, 'raw' => esc_html__( 'متن خالی = بدون آن دکمه. لینک «استعلام» از دکمهٔ استعلام و دکمهٔ وسط از قطعهٔ نارنجی ریل می‌آید.', 'cnckaran-core' ), 'content_classes' => 'elementor-descriptor' ] );
		$this->end_controls_section();
	}

	private function contact_controls(): void {
		$this->start_controls_section( 'section_contact', [ 'label' => esc_html__( 'راه‌های تماس', 'cnckaran-core' ) ] );
		$this->add_control( 'source', Bind::control( [ 'site' => esc_html__( 'تنظیمات سایت', 'cnckaran-core' ) ] ) );
		$this->text_control( 'whatsapp', esc_html__( 'شمارهٔ واتساپ', 'cnckaran-core' ), '', [ 'condition' => Bind::manual(), 'description' => esc_html__( 'پنجرهٔ استعلام، فرم تماس و راهنمای جستجو پیامشان را به این شماره می‌فرستند. خالی = هر سه پنهان.', 'cnckaran-core' ) ] );
		$this->switch_control( 'show_call_form', esc_html__( 'فرم «ما زنگ می‌زنیم»', 'cnckaran-core' ) );
		$this->text_control( 'call_title', esc_html__( 'عنوان فرم', 'cnckaran-core' ), esc_html__( 'شماره بگذارید، ما زنگ می‌زنیم', 'cnckaran-core' ), [ 'condition' => [ 'show_call_form' => 'yes' ] ] );

		$row = new Repeater();
		$row->add_control( 'phone_text', [ 'label' => esc_html__( 'شماره', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
		$row->add_control( 'phone_number', [ 'label' => esc_html__( 'شمارهٔ شماره‌گیری', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true, 'description' => esc_html__( 'خالی = همان شماره.', 'cnckaran-core' ) ] );
		$this->add_control( 'phones', [
			'label'       => esc_html__( 'شماره‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'condition'   => Bind::manual(),
			'title_field' => '{{{ phone_text }}}',
			'default'     => [ [ 'phone_text' => '۰۲۱ ۰۰۰۰ ۰۰۰۱' ], [ 'phone_text' => '۰۲۱ ۰۰۰۰ ۰۰۰۲' ], [ 'phone_text' => '۰۹۱۲ ۰۰۰ ۰۰۰۰' ] ],
		] );

		$row = new Repeater();
		$row->add_control( 'network', [ 'label' => esc_html__( 'پیام‌رسان', 'cnckaran-core' ), 'type' => Controls_Manager::SELECT, 'default' => 'whatsapp', 'options' => array_diff_key( Networks::options(), [ Networks::CUSTOM => 1 ] ) ] );
		$row->add_control( 'network_value', [ 'label' => esc_html__( 'شناسه، شماره یا لینک', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => '', 'dynamic' => [ 'active' => true ], 'label_block' => true ] );
		$this->add_control( 'networks', [
			'label'       => esc_html__( 'پیام‌رسان‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::REPEATER,
			'fields'      => $row->get_controls(),
			'condition'   => Bind::manual(),
			'title_field' => '{{{ network }}}',
			'default'     => [ [ 'network' => 'whatsapp' ], [ 'network' => 'telegram' ], [ 'network' => 'rubika' ], [ 'network' => 'bale' ] ],
		] );
		$this->end_controls_section();
	}
}
