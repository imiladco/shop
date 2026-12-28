<?php
namespace Cnckaran_Core\Widgets\Assembly;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر زمینه‌های فعالیت. */
final class Config {

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h2';

	/** @var string */
	public $text = '';

	/** @var array<int,array{part:string,title:string,text:string,link:array}> */
	public $items = [];

	public static function from_settings( array $s ): self {
		$c            = new self();
		$c->title     = self::text( $s['title'] ?? '' );
		$c->title_tag = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'h4', 'div' ], true ) ? $s['title_tag'] : 'h2';
		$c->text      = self::text( $s['text'] ?? '' );
		foreach ( (array) ( $s['items'] ?? [] ) as $item ) {
			$title = is_array( $item ) ? self::text( $item['item_title'] ?? '' ) : '';
			if ( '' !== $title ) {
				$part       = self::text( $item['item_part'] ?? '' );
				$c->items[] = [ 'part' => Parts::has( $part ) ? $part : 'base', 'title' => $title, 'text' => self::text( $item['item_text'] ?? '' ), 'link' => is_array( $item['item_link'] ?? null ) ? $item['item_link'] : [] ];
			}
		}

		return $c;
	}

	/** یک پله پایین‌تر از عنوان بخش */
	public function item_tag(): string {
		return [ 'h1' => 'h2', 'h2' => 'h3', 'h3' => 'h4', 'h4' => 'h5' ][ $this->title_tag ] ?? 'h3';
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
