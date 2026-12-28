<?php
namespace Cnckaran_Core\Widgets\Make;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر سکشن ساخت سفارشی. */
final class Config {

	public const STARTS = [ 'file', 'photo', 'text' ];

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h2';

	/** @var string */
	public $text = '';

	/** @var array<string,array{text:string,link:array}> primary، ghost */
	public $buttons = [];

	/** @var bool دکمهٔ اول در موبایل هم بماند؟ ردیف‌ها همان کار را می‌کنند */
	public $primary_small = false;

	/** @var array<int,array{start:string,title:string,text:string,button:string,link:array,image:int}> */
	public $rows = [];

	public static function from_settings( array $s ): self {
		$c                = new self();
		$c->title         = self::text( $s['title'] ?? '' );
		$c->title_tag     = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'h4', 'h5', 'h6', 'div' ], true ) ? $s['title_tag'] : 'h2';
		$c->text          = self::text( $s['text'] ?? '' );
		$c->primary_small = 'yes' === ( $s['primary_small'] ?? '' );
		$c->buttons       = [
			'primary' => [ 'text' => self::text( $s['primary_text'] ?? '' ), 'link' => self::link( $s['primary_link'] ?? [] ) ],
			'ghost'   => [ 'text' => self::text( $s['ghost_text'] ?? '' ), 'link' => self::link( $s['ghost_link'] ?? [] ) ],
		];

		foreach ( (array) ( $s['rows'] ?? [] ) as $item ) {
			if ( ! is_array( $item ) ) {
				continue;
			}
			$row = [
				'start'  => in_array( $item['row_start'] ?? '', self::STARTS, true ) ? $item['row_start'] : '',
				'title'  => self::text( $item['row_title'] ?? '' ),
				'text'   => self::text( $item['row_text'] ?? '' ),
				'button' => self::text( $item['row_button'] ?? '' ),
				'link'   => self::link( $item['row_link'] ?? [] ),
				'image'  => absint( $item['row_image']['id'] ?? 0 ),
			];
			if ( '' !== $row['title'] ) {
				$c->rows[] = $row;
			}
		}

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}

	private static function link( $value ): array {
		return is_array( $value ) ? $value : [];
	}
}
