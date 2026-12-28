<?php
namespace Cnckaran_Core\Widgets\Trust;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → آیتم‌های معتبر «خرید مطمئن». */
final class Config {

	/** @var array<int,array{label:string,value:string,text:string,main:bool,button:string,raw:array}> */
	public $items = [];

	/** @var string */
	public $title_tag = 'h3';

	/** @var bool ورود پله‌ای هنگام رسیدن به دید */
	public $entrance = true;

	/** @var bool قاب‌ها در هم قفل شوند */
	public $joints = true;

	public static function from_settings( array $s ): self {
		$c            = new self();
		$c->title_tag = in_array( $s['title_tag'] ?? '', [ 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ], true ) ? $s['title_tag'] : 'h3';
		$c->entrance  = 'yes' === ( $s['entrance'] ?? 'yes' );
		$c->joints    = 'yes' === ( $s['joints'] ?? 'yes' );

		foreach ( (array) ( $s['items'] ?? [] ) as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$row = [
				'label'  => self::text( $item['item_label'] ?? '' ),
				'value'  => self::text( $item['item_value'] ?? '' ),
				'text'   => self::text( $item['item_text'] ?? '' ),
				'main'   => 'yes' === ( $item['item_main'] ?? '' ),
				'button' => self::text( $item['button_text'] ?? '' ),
				'raw'    => $item,
			];
			if ( '' !== $row['label'] . $row['value'] . $row['text'] ) {
				$c->items[] = $row;
			}
		}

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
