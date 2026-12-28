<?php
namespace Cnckaran_Core\Widgets\Intro;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر سربرگ با قطعه. */
final class Config {

	/** @var string یکی از Drawing::names() */
	public $object = 'door';

	/** @var string none | contact | search | doc */
	public $kind = 'none';

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h1';

	/** @var string */
	public $text = '';

	/** @var string زیر شمارهٔ بزرگ */
	public $phone_note = '';

	/** @var bool باز و بسته بودن دفتر */
	public $status = true;

	/** @var string */
	public $placeholder = '';

	/** @var string */
	public $ask = '';

	/** @var string */
	public $print = '';

	/** @var string */
	public $stamp = '';

	/** @var array<string,array{text:string,link:array}> primary، ghost */
	public $buttons = [];

	public static function from_settings( array $s ): self {
		$c              = new self();
		$c->object      = in_array( $s['object'] ?? '', Drawing::names(), true ) ? $s['object'] : 'door';
		$c->kind        = in_array( $s['kind'] ?? '', [ 'contact', 'search', 'doc' ], true ) ? $s['kind'] : 'none';
		$c->title       = self::text( $s['title'] ?? '' );
		$c->title_tag   = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'div' ], true ) ? $s['title_tag'] : 'h1';
		$c->text        = self::text( $s['text'] ?? '' );
		$c->phone_note  = self::text( $s['phone_note'] ?? '' );
		$c->status      = 'yes' === ( $s['status'] ?? 'yes' );
		$c->placeholder = self::text( $s['placeholder'] ?? '' );
		$c->ask         = self::text( $s['ask'] ?? '' );
		$c->print       = self::text( $s['print'] ?? '' );
		$c->stamp       = self::text( $s['stamp'] ?? '' );
		foreach ( [ 'primary' => [ $s['primary_text'] ?? '', $s['primary_link'] ?? [] ], 'ghost' => [ $s['ghost_text'] ?? '', $s['ghost_link'] ?? [] ] ] as $key => [ $text, $link ] ) {
			if ( '' !== self::text( $text ) ) {
				$c->buttons[ $key ] = [ 'text' => self::text( $text ), 'link' => is_array( $link ) ? $link : [] ];
			}
		}

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
