<?php
namespace Cnckaran_Core\Widgets\Showcase;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** تنظیمات خام المنتور → پیکربندی معتبر معرفی با نشان. */
final class Config {

	/** @var string */
	public $title = '';

	/** @var string */
	public $title_tag = 'h1';

	/** @var string[] هر سطر یک بند */
	public $text = [];

	/** @var int شناسهٔ عکس درون نشان؛ 0 = فولاد ساده */
	public $photo = 0;

	/** @var bool حلقهٔ مدرج پشت نشان */
	public $dial = true;

	/** @var bool */
	public $motion = true;

	/** @var array<string,array{text:string,link:array}> primary، ghost */
	public $buttons = [];

	/** @var array<int,array{label:string,value:string,note:string}> */
	public $facts = [];

	public static function from_settings( array $s ): self {
		$c            = new self();
		$c->title     = self::text( $s['title'] ?? '' );
		$c->title_tag = in_array( $s['title_tag'] ?? '', [ 'h1', 'h2', 'h3', 'div' ], true ) ? $s['title_tag'] : 'h1';
		$c->text      = array_values( array_filter( array_map( 'trim', explode( "\n", self::text( $s['text'] ?? '' ) ) ), 'strlen' ) );
		$c->photo     = absint( $s['photo']['id'] ?? 0 );
		$c->dial      = 'yes' === ( $s['dial'] ?? 'yes' );
		$c->motion    = 'yes' === ( $s['motion'] ?? 'yes' );
		foreach ( [ 'primary' => [ $s['primary_text'] ?? '', $s['primary_link'] ?? [] ], 'ghost' => [ $s['ghost_text'] ?? '', $s['ghost_link'] ?? [] ] ] as $key => [ $text, $link ] ) {
			if ( '' !== self::text( $text ) ) {
				$c->buttons[ $key ] = [ 'text' => self::text( $text ), 'link' => is_array( $link ) ? $link : [] ];
			}
		}
		foreach ( (array) ( $s['facts'] ?? [] ) as $item ) {
			$fact = is_array( $item ) ? [ 'label' => self::text( $item['fact_label'] ?? '' ), 'value' => self::text( $item['fact_value'] ?? '' ), 'note' => self::text( $item['fact_note'] ?? '' ) ] : [ 'value' => '' ];
			if ( '' !== $fact['value'] ) {
				$c->facts[] = $fact;
			}
		}

		return $c;
	}

	private static function text( $value ): string {
		return is_scalar( $value ) ? trim( (string) $value ) : '';
	}
}
