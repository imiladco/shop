<?php
namespace Cnckaran_Core\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** مشترک ویجت‌هایی که محتوایشان کانتینر واقعی المنتور است (هیرو، سکشن دوتکه، سکشن برند). */
trait Nested_Content {

	use Element_Builder;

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
