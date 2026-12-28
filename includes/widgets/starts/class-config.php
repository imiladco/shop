<?php
namespace Cnckaran_Core\Widgets\Starts;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر راه‌های شروع. */
final class Config {

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h2';

	/** @var string */
	public $text = '';

	/** @var array<int,array{art:string,image:int,title:string,text:string,button:string,link:array}> */
	public $items = [];

	public static function from_settings( array $s ): self {
		$c            = new self();
		$c->title     = self::text( $s['title'] ?? '' );
		$c->title_tag = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'div' ], true ) ? $s['title_tag'] : 'h2';
		$c->text      = self::text( $s['text'] ?? '' );
		foreach ( (array) ( $s['items'] ?? [] ) as $item ) {
			$title = is_array( $item ) ? self::text( $item['item_title'] ?? '' ) : '';
			if ( '' !== $title ) {
				$art        = self::text( $item['item_art'] ?? '' );
				$c->items[] = [ 'art' => $art, 'image' => 'image' === $art ? absint( $item['item_image']['id'] ?? 0 ) : 0, 'title' => $title, 'text' => self::text( $item['item_text'] ?? '' ), 'button' => self::text( $item['item_button'] ?? '' ), 'link' => is_array( $item['item_link'] ?? null ) ? $item['item_link'] : [] ];
			}
		}

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
