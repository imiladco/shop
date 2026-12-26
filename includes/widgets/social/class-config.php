<?php
namespace Cnckaran_Core\Widgets\Social;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → فهرست معتبر شبکه‌ها. */
final class Config {

	/** کاشی: آیکون بالای نام (واتساپ، تلگرام، روبیکا، بله) */
	public const TILES = 'tiles';
	/** دکمه: آیکون کنار نام (کانال تلگرام، پیج اینستاگرام) */
	public const PILLS = 'pills';
	/** فقط آیکون */
	public const ICONS = 'icons';

	/** @var string */
	public $look = self::TILES;

	/** @var string */
	public $label = '';

	/** @var bool */
	public $new_tab = true;

	/** @var bool */
	public $original_colors = false;

	/** @var array<int,array{network:string,text:string,url:string,raw:array}> */
	public $items = [];

	public static function from_settings( array $s ): self {
		$c          = new self();
		$c->look    = in_array( $s['look'] ?? '', [ self::PILLS, self::ICONS ], true ) ? $s['look'] : self::TILES;
		$c->label   = trim( (string) ( $s['aria_label'] ?? '' ) );
		$c->new_tab = 'yes' === ( $s['new_tab'] ?? 'yes' );
		$c->original_colors = 'yes' === ( $s['icons_original_colors'] ?? '' );
		$message    = trim( (string) ( $s['whatsapp_message'] ?? '' ) );

		foreach ( (array) ( $s['items'] ?? [] ) as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$network = Networks::key( $item['network'] ?? '' );
			$text    = trim( (string) ( $item['item_text'] ?? '' ) );
			$text    = '' !== $text ? $text : Networks::label( $network );
			$c->items[] = [
				'network' => $network,
				'text'    => $text,
				'url'     => Networks::url( $network, (string) ( $item['item_value'] ?? '' ), $message ),
				'raw'     => $item,
			];
		}

		return $c;
	}
}
