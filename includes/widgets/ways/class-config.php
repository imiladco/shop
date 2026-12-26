<?php
namespace Cnckaran_Core\Widgets\Ways;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → سطرهای معتبر فهرست راه‌ها. */
final class Config {

	/** @var array<int,array{title:string,text:string,raw:array}> */
	public $items = [];

	public static function from_settings( array $s ): self {
		$c = new self();
		foreach ( (array) ( $s['list'] ?? [] ) as $row ) {
			$title = is_array( $row ) ? self::text( $row['list_title'] ?? '' ) : '';
			if ( '' !== $title ) {
				$c->items[] = [ 'title' => $title, 'text' => self::text( $row['list_text'] ?? '' ), 'raw' => $row ];
			}
		}

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
