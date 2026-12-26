<?php
namespace Cnckaran_Core\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** مشترک ویجت‌هایی که محتوایشان کانتینر واقعی المنتور است (سکشن دوتکه، سکشن برند). */
trait Nested_Content {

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

	/** @return string[] HTML کانتینرها به ترتیب */
	private function children_html( int $count ): array {
		$html = [];
		for ( $i = 0; $i < $count; $i++ ) {
			ob_start();
			$this->print_child( $i );
			$html[] = (string) ob_get_clean();
		}

		return $html;
	}

	protected function get_default_repeater_title_setting_key(): string {
		return '';
	}

	protected function get_default_children_title(): string {
		return esc_html__( 'بخش %d', 'cnckaran-core' );
	}
}
