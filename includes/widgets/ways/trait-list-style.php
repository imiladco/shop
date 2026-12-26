<?php
namespace Cnckaran_Core\Widgets\Ways;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** استایل فهرست راه‌ها؛ هم در خود ویجت و هم در هیرو (برای همهٔ اسلایدها یک‌جا). */
trait List_Style {

	/**
	 * @param string $scope پیشوند انتخابگر اجزا
	 * @param string $vars  عنصری که متغیرها رویش می‌نشینند
	 */
	private function list_look( string $scope, string $vars ): void {
		$way  = $scope . ' .ck-wy__way';
		$icon = $scope . ' .ck-wy__icon';
		$px   = [ 'size_units' => [ 'px' ] ];

		$this->kit_color( 'list_line', esc_html__( 'خط بین سطرها', 'cnckaran-core' ), $vars, '--ck-wy-line: {{VALUE}};' );
		$this->kit_typography( 'list_title_typography', $scope . ' .ck-wy__title' );
		$this->kit_color( 'list_title_color', esc_html__( 'رنگ عنوان', 'cnckaran-core' ), $scope . ' .ck-wy__title' );
		$this->kit_typography( 'list_text_typography', $scope . ' .ck-wy__text' );
		$this->kit_color( 'list_text_color', esc_html__( 'رنگ توضیح', 'cnckaran-core' ), $scope . ' .ck-wy__text' );
		$this->kit_color( 'list_arrow_color', esc_html__( 'رنگ فلش', 'cnckaran-core' ), $scope . ' .ck-wy__arrow' );
		$this->kit_heading( 'heading_list_icon', esc_html__( 'آیکون', 'cnckaran-core' ) );
		$this->kit_size( 'list_icon_box', esc_html__( 'اندازهٔ قاب', 'cnckaran-core' ), $icon, 'width: {{SIZE}}px; height: {{SIZE}}px;', [ 20, 120 ], $px );
		$this->kit_size( 'list_icon_size', esc_html__( 'اندازهٔ آیکون', 'cnckaran-core' ), $icon, 'font-size: {{SIZE}}px;', [ 8, 80 ], $px );
		$this->kit_radius( 'list_icon_radius', $icon );
		$this->kit_states( 'list_icon_tabs', [
			'normal' => [ esc_html__( 'عادی', 'cnckaran-core' ), function () use ( $icon ) {
				$this->kit_color( 'list_icon_color', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $icon );
				$this->kit_color( 'list_icon_bg', esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $icon, 'background-color: {{VALUE}};' );
			} ],
			'hover'  => [ esc_html__( 'هاور', 'cnckaran-core' ), function () use ( $way ) {
				$this->kit_color( 'list_icon_color_hover', esc_html__( 'رنگ آیکون', 'cnckaran-core' ), $way . ':hover .ck-wy__icon' );
				$this->kit_color( 'list_icon_bg_hover', esc_html__( 'پس‌زمینه', 'cnckaran-core' ), $way . ':hover .ck-wy__icon', 'background-color: {{VALUE}};' );
			} ],
		] );
	}
}
