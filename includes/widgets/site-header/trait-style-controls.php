<?php
namespace Cnckaran_Core\Widgets\Site_Header;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** کنترل‌های استایل هدر سایت. پیش‌فرض‌های طرح در assets/css/widgets/site-header*.css. */
trait Style_Controls {

	private function register_style_controls(): void {
		$root = '{{WRAPPER}} .ck-hd';

		$this->style_section( 'section_style_layout', esc_html__( 'چیدمان', 'cnckaran-core' ) );
		$this->hd_sizes( [
			'width'      => [ esc_html__( 'بیشینهٔ عرض محتوا', 'cnckaran-core' ), '--ck-hd-w', [ 300, 1920 ] ],
			'side'       => [ esc_html__( 'فاصله از کنار صفحه', 'cnckaran-core' ), '--ck-hd-side', [ 0, 80 ] ],
			'top_height' => [ esc_html__( 'ارتفاع ردیف لوگو', 'cnckaran-core' ), '--ck-hd-top-h', [ 48, 160 ] ],
			'top_gap'    => [ esc_html__( 'فاصلهٔ بخش‌های ردیف', 'cnckaran-core' ), '--ck-hd-gap', [ 0, 80 ] ],
			'after'      => [ esc_html__( 'فاصلهٔ زیر هدر', 'cnckaran-core' ), '--ck-hd-after', [ 0, 120 ] ],
		] );
		$this->hd_colors( [ 'bg' => [ esc_html__( 'پس‌زمینه', 'cnckaran-core' ), '--ck-hd-bg' ] ] );
		$this->end_controls_section();

		$band = [ 'show_band' => 'yes' ];
		$this->style_section( 'section_style_band', esc_html__( 'نوار بالا', 'cnckaran-core' ), $band );
		$this->hd_sizes( [ 'band_height' => [ esc_html__( 'ارتفاع', 'cnckaran-core' ), '--ck-hd-band-h', [ 24, 140 ] ] ] );
		$this->kit_typography( 'band_typography', $root . ' .ck-hd__says' );
		$this->hd_colors( [
			'band_color' => [ esc_html__( 'رنگ متن', 'cnckaran-core' ), '--ck-hd-band-color' ],
			'band_bg'    => [ esc_html__( 'رنگ دو سر', 'cnckaran-core' ), '--ck-hd-band-bg' ],
			'band_bg_2'  => [ esc_html__( 'رنگ وسط', 'cnckaran-core' ), '--ck-hd-band-bg-2' ],
		] );
		$this->kit_number( 'band_time', esc_html__( 'زمان هر جمله (ثانیه)', 'cnckaran-core' ), $root, '--ck-hd-say: {{SIZE}};', [ 2, 15, 0.5 ] );
		$this->end_controls_section();

		$this->style_section( 'section_style_logo', esc_html__( 'لوگو', 'cnckaran-core' ) );
		$this->hd_sizes( [
			'logo_mark'  => [ esc_html__( 'ارتفاع نشان', 'cnckaran-core' ), '--ck-lg-mark-h', [ 16, 120 ] ],
			'logo_word'  => [ esc_html__( 'عرض نام', 'cnckaran-core' ), '--ck-lg-word-w', [ 60, 400 ] ],
			'logo_width' => [ esc_html__( 'عرض تصویر دلخواه', 'cnckaran-core' ), '--ck-lg-img-w', [ 30, 400 ] ],
		] );
		$this->hd_colors( [
			'logo_mark_color'    => [ esc_html__( 'رنگ نشان', 'cnckaran-core' ), '--ck-lg-mark' ],
			'logo_word_color'    => [ esc_html__( 'رنگ نام', 'cnckaran-core' ), '--ck-lg-word' ],
			'logo_accent_color'  => [ esc_html__( 'رنگ حرف n', 'cnckaran-core' ), '--ck-lg-accent' ],
			'logo_tagline_color' => [ esc_html__( 'رنگ شعار', 'cnckaran-core' ), '--ck-lg-tagline' ],
		] );
		$this->kit_typography( 'logo_tagline_typography', $root . ' .ck-lg .ck-lg__tagline' );
		$this->end_controls_section();

		$this->style_section( 'section_style_pages', esc_html__( 'منو', 'cnckaran-core' ) );
		$this->kit_typography( 'pages_typography', $root . ' .ck-hd__pages' );
		$this->hd_sizes( [ 'pages_gap' => [ esc_html__( 'فاصلهٔ لینک‌ها', 'cnckaran-core' ), '--ck-hd-pages-gap', [ 0, 80 ] ] ] );
		$this->hd_colors( [ 'pages_color' => [ esc_html__( 'رنگ', 'cnckaran-core' ), '--ck-hd-page' ], 'pages_color_hover' => [ esc_html__( 'رنگ هاور', 'cnckaran-core' ), '--ck-hd-page-hover' ] ] );
		$this->end_controls_section();

		$this->style_section( 'section_style_search', esc_html__( 'جستجو', 'cnckaran-core' ), [ 'show_search' => 'yes' ] );
		$this->kit_typography( 'search_typography', $root . ' input.ck-hd__q' );
		$this->hd_sizes( [ 'search_height' => [ esc_html__( 'ارتفاع', 'cnckaran-core' ), '--ck-hd-q-h', [ 32, 90 ] ], 'search_radius' => [ esc_html__( 'گردی گوشه', 'cnckaran-core' ), '--ck-hd-q-r', [ 0, 45 ] ] ] );
		$this->hd_colors( [
			'search_bg'    => [ esc_html__( 'پس‌زمینه', 'cnckaran-core' ), '--ck-hd-q-bg' ],
			'search_ring'  => [ esc_html__( 'خط دور', 'cnckaran-core' ), '--ck-hd-q-ring' ],
			'search_color' => [ esc_html__( 'رنگ متن', 'cnckaran-core' ), '--ck-hd-q-color' ],
			'search_hint'  => [ esc_html__( 'رنگ متن راهنما', 'cnckaran-core' ), '--ck-hd-q-hint' ],
			'search_focus' => [ esc_html__( 'رنگ هنگام نوشتن', 'cnckaran-core' ), '--ck-hd-q-focus' ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_buttons', esc_html__( 'دکمه‌ها', 'cnckaran-core' ) );
		$this->kit_heading( 'heading_style_call', esc_html__( 'استعلام (دسکتاپ)', 'cnckaran-core' ) );
		$this->kit_typography( 'call_typography', $root . ' .ck-hd__call' );
		$this->hd_sizes( [ 'call_height' => [ esc_html__( 'ارتفاع', 'cnckaran-core' ), '--ck-hd-call-h', [ 32, 90 ] ], 'call_radius' => [ esc_html__( 'گردی گوشه', 'cnckaran-core' ), '--ck-hd-call-r', [ 0, 45 ] ] ] );
		$this->hd_colors( [
			'call_color'    => [ esc_html__( 'رنگ متن', 'cnckaran-core' ), '--ck-hd-call-color' ],
			'call_bg'       => [ esc_html__( 'پس‌زمینه', 'cnckaran-core' ), '--ck-hd-call-bg' ],
			'call_bg_hover' => [ esc_html__( 'پس‌زمینهٔ هاور', 'cnckaran-core' ), '--ck-hd-call-bg-hover' ],
		] );
		$this->kit_heading( 'heading_style_menu', esc_html__( 'منو و جستجو (موبایل)', 'cnckaran-core' ) );
		$this->hd_colors( [
			'menu_color' => [ esc_html__( 'خط‌های منو', 'cnckaran-core' ), '--ck-hd-menu-color' ],
			'menu_bg'    => [ esc_html__( 'پس‌زمینهٔ منو', 'cnckaran-core' ), '--ck-hd-menu-bg' ],
			'find_color' => [ esc_html__( 'آیکون جستجو', 'cnckaran-core' ), '--ck-hd-find-color' ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_parts', esc_html__( 'قطعهٔ آبی و نارنجی', 'cnckaran-core' ) );
		$this->hd_colors( [
			'blue_1'  => [ esc_html__( 'آبی روشن', 'cnckaran-core' ), '--ck-hd-c1' ],
			'blue_2'  => [ esc_html__( 'آبی میانی', 'cnckaran-core' ), '--ck-hd-c2' ],
			'blue_3'  => [ esc_html__( 'آبی تیره', 'cnckaran-core' ), '--ck-hd-c3' ],
			'blue_on' => [ esc_html__( 'متن روی آبی', 'cnckaran-core' ), '--ck-hd-on' ],
			'amber'   => [ esc_html__( 'نارنجی', 'cnckaran-core' ), '--ck-hd-amber' ],
			'amber_2' => [ esc_html__( 'نارنجی هاور', 'cnckaran-core' ), '--ck-hd-amber-2' ],
			'navy'    => [ esc_html__( 'سرمه‌ای (متن روی نارنجی، آیکون‌ها)', 'cnckaran-core' ), '--ck-hd-navy' ],
			'duo'     => [ esc_html__( 'رنگ دوم آیکون‌ها', 'cnckaran-core' ), '--ck-icon-duo' ],
		] );
		$this->end_controls_section();

		$this->style_section( 'section_style_rail', esc_html__( 'ریل دسته‌ها', 'cnckaran-core' ) );
		$this->kit_typography( 'rail_typography', $root . ' .ck-hd__plate a.ck-hd__st' );
		$this->hd_colors( [ 'rail_color' => [ esc_html__( 'رنگ متن', 'cnckaran-core' ), '--ck-hd-st' ], 'rail_bg' => [ esc_html__( 'زمینهٔ ریل', 'cnckaran-core' ), '--ck-hd-plate' ] ] );
		$this->hd_sizes( [ 'rail_icon' => [ esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), '--ck-hd-st-icon', [ 14, 48 ] ], 'make_width' => [ esc_html__( 'عرض قطعهٔ نارنجی', 'cnckaran-core' ), '--ck-hd-make', [ 80, 260 ] ] ] );
		$this->kit_heading( 'heading_style_make', esc_html__( 'متن قطعهٔ نارنجی', 'cnckaran-core' ) );
		$this->kit_typography( 'make_typography', $root . ' .ck-hd__make' );
		$this->kit_heading( 'heading_style_store', esc_html__( 'پنل انبار', 'cnckaran-core' ) );
		$this->kit_typography( 'store_number_typography', $root . ' .ck-hd__cell:not(.ck-hd__sum) .ck-hd__num' );
		$this->kit_typography( 'store_text_typography', $root . ' .ck-hd__cell > span' );
		$this->hd_colors( [ 'store_pin' => [ esc_html__( 'زمینهٔ زیر ماوس', 'cnckaran-core' ), '--ck-hd-pin' ], 'store_pin_color' => [ esc_html__( 'متن زیر ماوس', 'cnckaran-core' ), '--ck-hd-pin-color' ] ] );
		$this->end_controls_section();

		$dock = [ 'show_dock' => 'yes' ];
		$this->style_section( 'section_style_dock', esc_html__( 'ناو موبایل', 'cnckaran-core' ), $dock );
		$this->kit_typography( 'dock_typography', $root . ' .ck-hd__pod-in' );
		$this->hd_sizes( [
			'dock_width'  => [ esc_html__( 'بیشینهٔ عرض', 'cnckaran-core' ), '--ck-hd-pod-w', [ 280, 767 ] ],
			'dock_height' => [ esc_html__( 'ارتفاع', 'cnckaran-core' ), '--ck-hd-pod-h', [ 46, 100 ] ],
			'dock_bottom' => [ esc_html__( 'فاصله از پایین صفحه', 'cnckaran-core' ), '--ck-hd-pod-b', [ 0, 60 ] ],
			'dock_radius' => [ esc_html__( 'گردی گوشه', 'cnckaran-core' ), '--ck-hd-pod-r', [ 0, 40 ] ],
			'dock_icon'   => [ esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), '--ck-hd-pod-icon', [ 14, 40 ] ],
		] );
		$this->hd_colors( [ 'dock_color' => [ esc_html__( 'رنگ متن', 'cnckaran-core' ), '--ck-hd-pod-color' ], 'dock_bg' => [ esc_html__( 'قاب ناو', 'cnckaran-core' ), '--ck-hd-pod-frame' ], 'dock_plate' => [ esc_html__( 'زمینهٔ ناو', 'cnckaran-core' ), '--ck-hd-pod-bg' ] ] );
		$this->kit_heading( 'heading_style_depot', esc_html__( 'پنل انبار', 'cnckaran-core' ) );
		$this->kit_typography( 'depot_number_typography', $root . ' .ck-hd__depot li .ck-hd__num' );
		$this->kit_typography( 'depot_text_typography', $root . ' .ck-hd__depot li a > span' );
		$this->hd_sizes( [ 'depot_radius' => [ esc_html__( 'گردی کاشی', 'cnckaran-core' ), '--ck-hd-tile-r', [ 0, 40 ] ], 'veil_blur' => [ esc_html__( 'بلور پشت پنل‌ها', 'cnckaran-core' ), '--ck-hd-veil-blur', [ 0, 40 ] ] ] );
		$this->hd_colors( [ 'depot_tile' => [ esc_html__( 'زمینهٔ کاشی', 'cnckaran-core' ), '--ck-hd-tile' ], 'veil' => [ esc_html__( 'پردهٔ پشت پنل‌ها', 'cnckaran-core' ), '--ck-hd-veil' ] ] );
		$this->end_controls_section();

		$this->quote_style_controls( $root );
		$this->craft_style_controls( $root );
	}

	/** @param array<string,array{0:string,1:string,2:int[]}> $rows شناسه => [برچسب، متغیر CSS، بازه] */
	private function hd_sizes( array $rows ): void {
		foreach ( $rows as $id => [ $label, $var, $range ] ) {
			$this->kit_size( $id, $label, '{{WRAPPER}} .ck-hd', $var . ': {{SIZE}}px;', $range, [ 'size_units' => [ 'px' ] ] );
		}
	}

	/** @param array<string,array{0:string,1:string}> $rows شناسه => [برچسب، متغیر CSS] */
	private function hd_colors( array $rows ): void {
		foreach ( $rows as $id => [ $label, $var ] ) {
			$this->kit_color( $id, $label, '{{WRAPPER}} .ck-hd', $var . ': {{VALUE}};' );
		}
	}
}
