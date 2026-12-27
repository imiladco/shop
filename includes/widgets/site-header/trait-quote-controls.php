<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** محتوا و استایل پنجرهٔ استعلام. پیش‌فرض‌های طرح در assets/css/widgets/quote*.css. */
trait Quote_Controls {

	private function quote_controls(): void {
		$on = [ 'show_quote' => 'yes' ];
		$this->start_controls_section( 'section_quote', [ 'label' => esc_html__( 'پنجرهٔ استعلام', 'cnckaran-core' ) ] );
		$this->switch_control( 'show_quote', esc_html__( 'باز شدن پنجره با دکمهٔ استعلام', 'cnckaran-core' ), esc_html__( 'دکمهٔ هدر، «استعلام» ناو موبایل، دکمهٔ «استعلام» کارت محصول‌ها و هر لینکی با نشانی ‎#quote‎ همین پنجره را باز می‌کند. به «شمارهٔ واتساپ» در «راه‌های تماس» نیاز دارد؛ بدون آن، لینک خود دکمه‌ها کار می‌کند.', 'cnckaran-core' ) );
		$this->add_control( 'quote_photo', [ 'label' => esc_html__( 'عکس', 'cnckaran-core' ), 'type' => Controls_Manager::MEDIA, 'condition' => $on ] );
		foreach ( [
			'quote_title'     => [ esc_html__( 'عنوان', 'cnckaran-core' ), esc_html__( 'استعلام قیمت', 'cnckaran-core' ) ],
			'quote_text'      => [ esc_html__( 'توضیح', 'cnckaran-core' ), esc_html__( 'هر قطعه‌ای که در سایت پیدا نکردید؛ یکی یا چندتا.', 'cnckaran-core' ) ],
			'quote_hint'      => [ esc_html__( 'نمونه در خانهٔ نوشتن', 'cnckaran-core' ), esc_html__( 'مثلاً ۴ عدد کولت استوک برای هاس', 'cnckaran-core' ) ],
			'quote_drop'      => [ esc_html__( 'متن روی عکس', 'cnckaran-core' ), esc_html__( 'عکس قطعه را دارید؟', 'cnckaran-core' ) ],
			'quote_drop_note' => [ esc_html__( 'توضیح روی عکس', 'cnckaran-core' ), esc_html__( 'هر چند تا هست، اینجا بگذارید', 'cnckaran-core' ) ],
		] as $id => [ $label, $default ] ) {
			$this->text_control( $id, $label, $default, [ 'condition' => $on ] );
		}
		$this->add_control( 'quote_makes', [
			'label'       => esc_html__( 'برندهای دستگاه', 'cnckaran-core' ),
			'type'        => Controls_Manager::TEXTAREA,
			'rows'        => 8,
			'default'     => Quote::MAKES,
			'description' => esc_html__( 'هر برند در یک سطر، بعد از دونقطه نام‌های دیگرش. وقتی کاربر یکی را بنویسد شناخته می‌شود.', 'cnckaran-core' ),
			'condition'   => $on,
		] );
		$this->end_controls_section();
	}

	private function quote_style_controls( string $root ): void {
		$this->style_section( 'section_style_quote', esc_html__( 'پنجرهٔ استعلام', 'cnckaran-core' ), [ 'show_quote' => 'yes' ] );
		$this->hd_sizes( [
			'quote_width'  => [ esc_html__( 'عرض (دسکتاپ)', 'cnckaran-core' ), '--ck-q-w', [ 860, 1300 ] ],
			'quote_height' => [ esc_html__( 'ارتفاع (دسکتاپ)', 'cnckaran-core' ), '--ck-q-h', [ 500, 760 ] ],
		] );
		$this->hd_colors( [
			'quote_frame'    => [ esc_html__( 'قاب', 'cnckaran-core' ), '--ck-q-frame' ],
			'quote_blue_1'   => [ esc_html__( 'آبی روشن', 'cnckaran-core' ), '--ck-q-c1' ],
			'quote_blue_2'   => [ esc_html__( 'آبی میانی', 'cnckaran-core' ), '--ck-q-c2' ],
			'quote_blue_3'   => [ esc_html__( 'آبی تیره', 'cnckaran-core' ), '--ck-q-c3' ],
			'quote_color'    => [ esc_html__( 'متن', 'cnckaran-core' ), '--ck-q-on' ],
			'quote_backdrop' => [ esc_html__( 'پردهٔ پشت (دسکتاپ)', 'cnckaran-core' ), '--ck-q-veil' ],
		] );
		$this->kit_heading( 'heading_style_quote_text', esc_html__( 'متن‌ها', 'cnckaran-core' ) );
		foreach ( [ 'title' => '.ck-q__title', 'lead' => '.ck-q__lead', 'word' => '.ck-q__add :is(.ck-q__word, .ck-q__ink)', 'ways' => '.ck-q__ways a' ] as $id => $part ) {
			$this->kit_typography( 'quote_' . $id . '_typography', $root . ' .ck-q ' . $part );
		}
		$this->kit_heading( 'heading_style_quote_fields', esc_html__( 'خانه‌ها و دکمهٔ ارسال (پنل تماس هم)', 'cnckaran-core' ) );
		$this->kit_typography( 'quote_send_typography', $root . ' button.ck-hd__send' );
		$this->hd_sizes( [ 'field_radius' => [ esc_html__( 'گردی گوشه', 'cnckaran-core' ), '--ck-hd-fld-r', [ 0, 31 ] ] ] );
		$this->hd_colors( [
			'field_bg'         => [ esc_html__( 'زمینهٔ خانه', 'cnckaran-core' ), '--ck-hd-fld-bg' ],
			'field_color'      => [ esc_html__( 'نوشتهٔ خانه', 'cnckaran-core' ), '--ck-hd-fld-color' ],
			'field_label'      => [ esc_html__( 'برچسب خانه', 'cnckaran-core' ), '--ck-hd-fld-label' ],
			'send_bg'          => [ esc_html__( 'زمینهٔ دکمه', 'cnckaran-core' ), '--ck-hd-send-bg' ],
			'send_bg_hover'    => [ esc_html__( 'زمینهٔ دکمه، هاور', 'cnckaran-core' ), '--ck-hd-send-bg-hover' ],
			'send_color'       => [ esc_html__( 'متن دکمه', 'cnckaran-core' ), '--ck-hd-send-color' ],
			'quote_way_bg'     => [ esc_html__( 'زیر راه تماس، هاور', 'cnckaran-core' ), '--ck-q-pin' ],
			'quote_way_color'  => [ esc_html__( 'متن راه تماس، هاور', 'cnckaran-core' ), '--ck-q-pin-color' ],
			'quote_badge_bg'   => [ esc_html__( 'نشان تعداد روی دکمه', 'cnckaran-core' ), '--ck-hd-badge' ],
		] );
		$this->end_controls_section();
	}
}
