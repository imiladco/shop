<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** محتوا و استایل پنجرهٔ سفارش ساخت. پیش‌فرض‌های طرح در assets/css/widgets/craft*.css. */
trait Craft_Controls {

	private function craft_controls(): void {
		$on = [ 'show_craft' => 'yes' ];
		$this->start_controls_section( 'section_craft', [ 'label' => esc_html__( 'پنجرهٔ سفارش ساخت', 'cnckaran-core' ) ] );
		$this->switch_control( 'show_craft', esc_html__( 'باز شدن پنجره با «سفارش ساخت»', 'cnckaran-core' ), esc_html__( 'قطعهٔ نارنجی هدر و ناو موبایل، ویجت «دکمه» با نشانی ‎#make‎ و هر لینکی با نشانی ‎#craft‎ همین پنجره را باز می‌کند. به «شمارهٔ واتساپ» در «راه‌های تماس» نیاز دارد؛ بدون آن، لینک خود دکمه‌ها کار می‌کند.', 'cnckaran-core' ) );
		foreach ( [
			'craft_title'     => [ esc_html__( 'عنوان', 'cnckaran-core' ), esc_html__( 'سفارش ساخت', 'cnckaran-core' ) ],
			'craft_text'      => [ esc_html__( 'توضیح', 'cnckaran-core' ), esc_html__( 'چند کلمه یا یک عکس کافی است؛ بقیه را تلفنی می‌پرسیم.', 'cnckaran-core' ) ],
			'craft_label'     => [ esc_html__( 'برچسب خانهٔ نوشتن', 'cnckaran-core' ), esc_html__( 'چه قطعه‌ای می‌خواهید؟', 'cnckaran-core' ) ],
			'craft_drop'      => [ esc_html__( 'متن روی کاغذ نقشه', 'cnckaran-core' ), esc_html__( 'نقشه یا عکس قطعه را اینجا بگذارید', 'cnckaran-core' ) ],
			'craft_drop_note' => [ esc_html__( 'توضیح روی کاغذ نقشه', 'cnckaran-core' ), esc_html__( 'اگر ندارید، فقط بنویسید', 'cnckaran-core' ) ],
		] as $id => [ $label, $default ] ) {
			$this->text_control( $id, $label, $default, [ 'condition' => $on ] );
		}
		$this->add_control( 'craft_samples', [
			'label'       => esc_html__( 'نمونه‌ها', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXTAREA,
			'rows'        => 4,
			'default'     => Craft::SAMPLES,
			'description' => esc_html__( 'هر سطر یک نمونه. تا خانه خالی است خودشان نوشته و کشیده می‌شوند. نقشه این‌ها را می‌شناسد: بوش، شفت، پیچ، مهره، واشر، فلنج، چرخ‌دنده، ورق و بلوک.', 'cnckaran-core' ),
			'condition'   => $on,
		] );
		$this->end_controls_section();
	}

	private function craft_style_controls( string $root ): void {
		$this->style_section( 'section_style_craft', esc_html__( 'پنجرهٔ سفارش ساخت', 'cnckaran-core' ), [ 'show_craft' => 'yes' ] );
		$this->hd_sizes( [
			'craft_width'  => [ esc_html__( 'عرض (دسکتاپ)', 'cnckaran-core' ), '--ck-mk-w', [ 860, 1300 ] ],
			'craft_height' => [ esc_html__( 'ارتفاع (دسکتاپ)', 'cnckaran-core' ), '--ck-mk-h', [ 430, 760 ] ],
		] );
		$this->hd_colors( [
			'craft_amber_1' => [ esc_html__( 'نارنجی روشن', 'cnckaran-core' ), '--ck-mk-c1' ],
			'craft_amber_2' => [ esc_html__( 'نارنجی میانی', 'cnckaran-core' ), '--ck-mk-c2' ],
			'craft_amber_3' => [ esc_html__( 'نارنجی تیره', 'cnckaran-core' ), '--ck-mk-c3' ],
			'craft_color'   => [ esc_html__( 'متن', 'cnckaran-core' ), '--ck-mk-on' ],
		] );
		$this->kit_heading( 'heading_style_craft_sheet', esc_html__( 'کاغذ نقشه', 'cnckaran-core' ) );
		$this->hd_colors( [
			'craft_sheet_1' => [ esc_html__( 'آبی روشن', 'cnckaran-core' ), '--ck-mk-s1' ],
			'craft_sheet_2' => [ esc_html__( 'آبی تیره', 'cnckaran-core' ), '--ck-mk-s2' ],
			'craft_line'    => [ esc_html__( 'خط نقشه و نوشته', 'cnckaran-core' ), '--ck-mk-line' ],
			'craft_size'    => [ esc_html__( 'خط اندازه', 'cnckaran-core' ), '--ck-mk-size' ],
		] );
		$this->kit_heading( 'heading_style_craft_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		foreach ( [ 'title' => '.ck-q__title', 'lead' => '.ck-q__lead', 'what' => '.ck-mk__what :is(textarea, .ck-mk__ink)', 'ways' => '.ck-q__ways a', 'send' => 'button.ck-hd__send' ] as $id => $part ) {
			$this->kit_typography( 'craft_' . $id . '_typography', $root . ' .ck-q--make.ck-q ' . $part );
		}
		$this->kit_heading( 'heading_style_craft_send', esc_html__( 'دکمهٔ ارسال', 'cnckaran-core' ) );
		$this->hd_colors( [
			'craft_send_bg'       => [ esc_html__( 'زمینه', 'cnckaran-core' ), '--ck-mk-send' ],
			'craft_send_bg_hover' => [ esc_html__( 'زمینه، هاور', 'cnckaran-core' ), '--ck-mk-send-hover' ],
			'craft_send_color'    => [ esc_html__( 'متن', 'cnckaran-core' ), '--ck-mk-send-color' ],
		] );
		$this->end_controls_section();
	}
}
