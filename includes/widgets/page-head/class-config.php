<?php
namespace Cnckaran_Core\Widgets\Page_Head;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر سربرگ برگه. */
final class Config {

	/** @var string */
	public $kicker = '';

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h1';

	/** @var string */
	public $text = '';

	/** @var array<string,array{text:string,link:array}> primary، ghost */
	public $buttons = [];

	/** @var int شناسهٔ عکس؛ فقط وقتی side = image */
	public $image = 0;

	/** @var string */
	public $nav_label = '';

	/** @var array<int,array{text:string,link:array,item:array}> */
	public $links = [];

	public static function from_settings( array $s ): self {
		$c            = new self();
		$c->kicker    = self::text( $s['kicker'] ?? '' );
		$c->title     = self::text( $s['title'] ?? '' );
		$c->title_tag = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ], true ) ? $s['title_tag'] : 'h1';
		$c->text      = self::text( $s['text'] ?? '' );
		foreach ( [ 'primary' => [ $s['primary_text'] ?? '', $s['primary_link'] ?? [] ], 'ghost' => [ $s['ghost_text'] ?? '', $s['ghost_link'] ?? [] ] ] as $key => [ $text, $link ] ) {
			if ( '' !== self::text( $text ) ) {
				$c->buttons[ $key ] = [ 'text' => self::text( $text ), 'link' => is_array( $link ) ? $link : [] ];
			}
		}
		if ( 'image' === ( $s['side'] ?? '' ) ) {
			$c->image = absint( $s['image']['id'] ?? 0 );

			return $c;
		}
		$c->nav_label = self::text( $s['nav_label'] ?? '' );
		foreach ( (array) ( $s['links'] ?? [] ) as $item ) {
			$text = is_array( $item ) ? self::text( $item['link_text'] ?? '' ) : '';
			if ( '' !== $text ) {
				$c->links[] = [ 'text' => $text, 'link' => is_array( $item['link_url'] ?? null ) ? $item['link_url'] : [], 'item' => $item ];
			}
		}

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
