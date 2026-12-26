<?php
namespace Cnckaran_Core\Widgets\Hero_Title;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → عنوان معتبر. */
final class Config {

	/** @var string[] یک یا دو سطر */
	public $lines = [];

	/** @var string */
	public $title_tag = 'h2';

	public static function from_settings( array $s ): self {
		$c = new self();
		foreach ( [ $s['line_1'] ?? '', $s['line_2'] ?? '' ] as $line ) {
			$line = is_scalar( $line ) ? trim( (string) $line ) : '';
			if ( '' !== $line ) {
				$c->lines[] = $line;
			}
		}
		$c->title_tag = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'div' ], true ) ? $s['title_tag'] : 'h2';

		return $c;
	}
}
