<?php
namespace Cnckaran_Core\Widgets\Stock;

use Cnckaran_Core\Products\Card;
use Cnckaran_Core\Widgets\Product_Slider\Items;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** قطعه‌های استوک و کشورهایشان */
final class Parts {

	private const COUNT_LIMIT = 500;

	/** @return array<int,array{land:string,mode:string,url:string,name:string,category:string,image:string,price:string,ask:string}> */
	public static function items( Config $c, int $term = 0 ): array {
		$card = new Card( $c->card );
		$out  = [];
		foreach ( Items::query( $c, $term ? [ 'term' => $term ] : [] )->posts as $post ) {
			$product = wc_get_product( $post->ID );
			if ( ! $product instanceof \WC_Product ) {
				continue;
			}
			$name  = (string) $product->get_name();
			$url   = (string) $product->get_permalink();
			$mode  = Card::mode( $product );
			$out[] = [
				'land'     => self::land( $c, (int) $product->get_id() ),
				'mode'     => $mode,
				'url'      => $url,
				'name'     => $name,
				'category' => Card::category_name( (int) $product->get_id() ),
				'image'    => $card->image( $product, $name ),
				'price'    => $card->price( $product, $mode ),
				'ask'      => Card::fill( trim( (string) ( $c->ask_link['url'] ?? '' ) ), $product, $url, $name ),
			];
		}

		return $out;
	}

	private static function land( Config $c, int $id ): string {
		$terms = '' !== $c->taxonomy && taxonomy_exists( $c->taxonomy ) ? get_the_terms( $id, $c->taxonomy ) : [];

		return is_array( $terms ) && $terms ? html_entity_decode( (string) $terms[0]->name, ENT_QUOTES, 'UTF-8' ) : '';
	}

	/**
	 * شمار قطعه‌های هر کشور، از همهٔ محصول‌های همین سکشن نه فقط کارت‌های روی صفحه.
	 *
	 * @return array{total:int,lands:array<int,array{name:string,count:int}>} شناسهٔ ترم => کشور، پرترین اول
	 */
	public static function lands( Config $c ): array {
		$out = [ 'total' => 0, 'lands' => [] ];
		if ( ! $c->tabs || ! taxonomy_exists( $c->taxonomy ) ) {
			return $out;
		}
		$all          = clone $c;
		$all->count   = self::COUNT_LIMIT;
		$all->orderby = 'date';
		foreach ( Items::query( $all )->posts as $post ) {
			$out['total']++;
			foreach ( array_slice( (array) ( get_the_terms( $post->ID, $c->taxonomy ) ?: [] ), 0, 1 ) as $term ) {
				$id                  = (int) $term->term_id;
				$out['lands'][ $id ] = [
					'name'  => html_entity_decode( (string) $term->name, ENT_QUOTES, 'UTF-8' ),
					'count' => ( $out['lands'][ $id ]['count'] ?? 0 ) + 1,
				];
			}
		}
		uasort( $out['lands'], static function ( $a, $b ) {
			return $b['count'] <=> $a['count']; // پایدار: هم‌تعدادها به ترتیب محصول‌ها
		} );

		return $out;
	}
}
