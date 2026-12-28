<?php
namespace Cnckaran_Core\Support;

use Elementor\Controls_Manager;
use Elementor\Repeater;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * انتخاب آیکون داخل ردیف‌های تکرارشونده: بدون آیکون، آیکون طرح، یا
 * کتابخانهٔ المنتور / SVG.
 */
trait Item_Icon {

	/**
	 * @param Repeater|\Elementor\Widget_Base $repeater ردیف تکرارشونده، یا خود ویجت
	 * @param array<string,string> $designs خالی = همهٔ آیکون‌های طرح
	 */
	private function item_icon_controls( $repeater, string $prefix, string $label, string $default, array $condition = [], array $designs = [] ): void {
		$repeater->add_control( $prefix . '_type', [
			'label'     => $label,
			'type'      => Controls_Manager::SELECT,
			'default'   => '' !== $default ? 'design' : 'none',
			'separator' => 'before',
			'options'   => [
				'none'   => esc_html__( 'بدون آیکون', 'cnckaran-core' ),
				'design' => esc_html__( 'آیکون‌های طرح', 'cnckaran-core' ),
				'custom' => esc_html__( 'انتخاب از کتابخانه / آپلود SVG', 'cnckaran-core' ),
			],
			'condition' => $condition,
		] );
		$repeater->add_control( $prefix . '_design', [
			'label'     => esc_html__( 'آیکون طرح', 'cnckaran-core' ),
			'type'      => Controls_Manager::SELECT,
			'default'   => '' !== $default ? $default : 'check',
			'options'   => $designs ? $designs : Icons::options(),
			'condition' => $condition + [ $prefix . '_type' => 'design' ],
		] );
		$repeater->add_control( $prefix, [
			'label'     => esc_html__( 'انتخاب آیکون', 'cnckaran-core' ),
			'type'      => Controls_Manager::ICONS,
			'skin'      => 'inline',
			'condition' => $condition + [ $prefix . '_type' => 'custom' ],
		] );
	}

	/** HTML آیکون یک ردیف داخل span.ck-icon؛ رشتهٔ خالی اگر آیکونی نیست */
	private static function item_icon( array $item, string $prefix, string $class, bool $original = false ): string {
		$type = Icons::type( $item[ $prefix . '_type' ] ?? 'none' );
		$icon = is_array( $item[ $prefix ] ?? null ) ? $item[ $prefix ] : [];

		$design = (string) ( $item[ $prefix . '_design' ] ?? '' );
		if ( Icons::DESIGN === $type && '' !== $design ) {
			$class .= ' ck-i-' . sanitize_html_class( $design ); // حرکت هاور هر آیکون با خودش فرق دارد
		}

		return Icons::wrap( Icons::inner( $type, $icon, $design ), $class, $original );
	}
}
