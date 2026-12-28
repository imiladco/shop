<?php
namespace Cnckaran_Core\Widgets;

use Cnckaran_Core\Widgets_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * رفتار مشترک ویجت‌ها. trait است، چون ویجت‌های تودرتو از کلاس پایهٔ
 * nested المنتور ارث می‌برند، نه از Widget_Base ما.
 */
trait Widget_Helpers {

	public function get_categories(): array {
		return [ Widgets_Manager::CATEGORY ];
	}

	protected function is_edit_mode(): bool {
		$elementor = \Elementor\Plugin::$instance;

		return ( isset( $elementor->editor ) && $elementor->editor->is_edit_mode() )
			|| ( isset( $elementor->preview ) && $elementor->preview->is_preview_mode() );
	}

	/** پیام راهنما فقط در ویرایشگر؛ بازدیدکننده هیچ‌وقت نمی‌بیند */
	protected function editor_notice( string $message ): void {
		if ( $this->is_edit_mode() ) {
			printf( '<div class="ck-editor-notice">%s</div>', esc_html( $message ) );
		}
	}

	/**
	 * ویژگی‌های لینک را خودِ المنتور می‌سازد تا target، nofollow، ویژگی‌های
	 * سفارشی و لینک‌های پویا (مثل باز کردن پاپ‌آپ) درست کار کنند.
	 *
	 * @param array $link مقدار کنترل URL المنتور
	 * @return array<string,string>
	 */
	protected function link_attrs( string $key, array $link ): array {
		if ( '' === trim( (string) ( $link['url'] ?? '' ) ) ) {
			return [];
		}

		$this->add_link_attributes( $key, $link );

		$attrs = [];
		foreach ( (array) $this->get_render_attributes( $key ) as $name => $values ) {
			$attrs[ $name ] = implode( ' ', (array) $values );
		}

		return $attrs;
	}

	/** سندی که ویجت داخلش ذخیره شده؛ مسیر ایجکس تنظیمات را از همان می‌خواند */
	protected function document_id(): int {
		$document = \Elementor\Plugin::$instance->documents->get_current();

		return $document ? (int) $document->get_main_id() : (int) get_the_ID();
	}

	/** خطای یک ویجت هرگز صفحه را نمی‌خواباند: لاگ می‌شود و مدیر در ویرایشگر می‌بیند */
	protected function guard( callable $render ): void {
		$level = ob_get_level();
		try {
			$render();
		} catch ( \Throwable $e ) {
			while ( ob_get_level() > $level ) {
				ob_end_clean();
			}
			if ( defined( 'WP_DEBUG' ) && WP_DEBUG ) {
				error_log( 'CNC Karan Core ' . $this->get_name() . ': ' . $e->getMessage() . ' @ ' . $e->getFile() . ':' . $e->getLine() ); // phpcs:ignore WordPress.PHP.DevelopmentFunctions
			}
			$this->editor_notice( __( 'خطا در نمایش ویجت؛ جزئیات در debug.log.', 'cnckaran-core' ) );
		}
	}
}
