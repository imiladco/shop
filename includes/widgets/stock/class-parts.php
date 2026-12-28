<?php
namespace Cnckaran_Core\Widgets\Stock;

use Cnckaran_Core\Products\Card;
use Cnckaran_Core\Widgets\Product_Slider\Items;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** قطعه‌های استوک و کشورهایشان */
final class Parts {

	/** @return array<int,array{land:string,mode:string,url:string,name:string,category:string,image:string,price:string,ask:string}> */
	public static function items( Config $c ): array {
		$card = new Card( $c->card );
		$out  = [];
		foreach ( Items::query( $c )->posts as $post ) {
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

	/** @return array<string,int> کشور => تعداد، پرترین اول */
	public static function lands( array $items ): array {
		$lands = [];
		foreach ( array_filter( array_column( $items, 'land' ), 'strlen' ) as $land ) {
			$lands[ $land ] = ( $lands[ $land ] ?? 0 ) + 1;
		}
		arsort( $lands ); // پایدار: هم‌تعدادها به ترتیب محصول‌ها

		return $lands;
	}
}
