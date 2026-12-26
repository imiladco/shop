<?php
namespace Cnckaran_Core\Widgets\Brands;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * فهرست برندها از سه منبع با یک خروجی یکسان.
 *
 * خروجی هر برند: name، note، image (شناسهٔ پیوست)، image_url (پشتیبان)،
 * scale (درصد یا ۰)، link (مقدار کنترل URL).
 */
final class Source {

	/** @return array<int,array{name:string,note:string,image:int,image_url:string,scale:int,link:array}> */
	public static function items( Config $c ): array {
		switch ( $c->source ) {
			case Config::GALLERY:
				return array_map( [ self::class, 'from_image' ], $c->gallery );
			case Config::TAXONOMY:
				return self::from_taxonomy( $c );
		}

		$out = [];
		foreach ( $c->rows as $row ) {
			$image = is_array( $row['brand_image'] ?? null ) ? $row['brand_image'] : [];
			$url   = (string) ( $image['url'] ?? '' );
			$scale = $row['brand_scale'] ?? 0;
			$item  = [
				'name'      => trim( (string) ( $row['brand_name'] ?? '' ) ),
				'note'      => trim( (string) ( $row['brand_note'] ?? '' ) ),
				'image'     => absint( $image['id'] ?? 0 ),
				// تصویر جانگهدار المنتور لوگو نیست
				'image_url' => false === strpos( $url, 'placeholder.png' ) ? $url : '',
				'scale'     => absint( is_array( $scale ) ? ( $scale['size'] ?? 0 ) : $scale ),
				'link'      => is_array( $row['brand_link'] ?? null ) ? $row['brand_link'] : [],
			];
			if ( '' !== $item['name'] || $item['image'] || '' !== $item['image_url'] ) {
				$out[] = $item;
			}
		}

		return $out;
	}

	private static function from_image( int $id ): array {
		$alt = trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) );

		return self::item( '' !== $alt ? $alt : get_the_title( $id ), $id );
	}

	private static function from_taxonomy( Config $c ): array {
		if ( ! taxonomy_exists( $c->taxonomy ) ) {
			return [];
		}

		$terms = get_terms( [ 'taxonomy' => $c->taxonomy, 'hide_empty' => $c->hide_empty, 'number' => $c->limit ] );
		if ( is_wp_error( $terms ) || ! is_array( $terms ) ) {
			return [];
		}

		return array_map( static function ( $term ) {
			$url = get_term_link( $term );

			return self::item(
				html_entity_decode( (string) $term->name, ENT_QUOTES, 'UTF-8' ),
				absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) ),
				is_wp_error( $url ) ? '' : (string) $url
			);
		}, array_slice( $terms, 0, $c->limit ) );
	}

	private static function item( string $name, int $image, string $url = '' ): array {
		return [ 'name' => $name, 'note' => '', 'image' => $image, 'image_url' => '', 'scale' => 0, 'link' => [ 'url' => $url ] ];
	}
}
