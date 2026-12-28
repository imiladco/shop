<?php
namespace Cnckaran_Core\Widgets\Facts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر مشخصه‌ها. */
final class Config {

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h2';

	/** @var string */
	public $text = '';

	/** @var array<string,array{text:string,link:array}> primary، ghost */
	public $buttons = [];

	/** @var string متنی که دکمهٔ دوم به‌جای رفتن به لینک کپی می‌کند */
	public $copy = '';

	/** @var array<int,array{label:string,value:string,note:string,accent:bool,link:array}> */
	public $items = [];

	public static function from_settings( array $s ): self {
		$c            = new self();
		$c->title     = self::text( $s['title'] ?? '' );
		$c->title_tag = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'div' ], true ) ? $s['title_tag'] : 'h2';
		$c->text      = self::text( $s['text'] ?? '' );
		$c->copy      = self::text( $s['ghost_copy'] ?? '' );
		foreach ( [ 'primary' => [ $s['primary_text'] ?? '', $s['primary_link'] ?? [] ], 'ghost' => [ $s['ghost_text'] ?? '', $s['ghost_link'] ?? [] ] ] as $key => [ $text, $link ] ) {
			if ( '' !== self::text( $text ) ) {
				$c->buttons[ $key ] = [ 'text' => self::text( $text ), 'link' => is_array( $link ) ? $link : [] ];
			}
		}
		foreach ( (array) ( $s['items'] ?? [] ) as $item ) {
			$value = is_array( $item ) ? self::text( $item['item_value'] ?? '' ) : '';
			if ( '' !== $value ) {
				$c->items[] = [ 'label' => self::text( $item['item_label'] ?? '' ), 'value' => $value, 'note' => self::text( $item['item_note'] ?? '' ), 'accent' => 'yes' === ( $item['item_accent'] ?? '' ), 'link' => is_array( $item['item_link'] ?? null ) ? $item['item_link'] : [] ];
			}
		}

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
