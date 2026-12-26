<?php
namespace Cnckaran_Core\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** ساخت دادهٔ عنصرهای المنتور (کانتینر و ویجت) برای محتوای پیش‌فرض. */
trait Element_Builder {

	private static function container( string $title, array $elements, array $settings = [] ): array {
		$zero = [ 'unit' => 'px', 'top' => '0', 'right' => '0', 'bottom' => '0', 'left' => '0', 'isLinked' => true ];

		return [
			'elType'   => 'container',
			'settings' => $settings + [
				'_title'        => $title,
				'content_width' => 'full',
				'flex_gap'      => self::gap( 10 ),
				'padding'       => $zero,
			],
			'elements' => $elements,
		];
	}

	private static function widget( string $type, array $settings ): array {
		return [ 'elType' => 'widget', 'widgetType' => $type, 'settings' => $settings, 'elements' => [] ];
	}

	private static function gap( int $row, ?int $column = null ): array {
		$column = $column ?? $row;

		return [ 'unit' => 'px', 'size' => $row, 'column' => (string) $column, 'row' => (string) $row, 'isLinked' => $row === $column ];
	}

	/** ستون‌های مساوی یا الگوی دلخواه CSS */
	private static function tracks( string $css ): array {
		return [ 'unit' => 'custom', 'size' => $css, 'sizes' => [] ];
	}
}
