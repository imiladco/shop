<?php
namespace Cnckaran_Core\Widgets\Links;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * لینک‌ها از فهرست دستی، منوی وردپرس یا دسته‌های محصول؛ خروجی یکسان:
 * text، link (مقدار کنترل URL)، image (شناسهٔ پیوست یا ۰)، count (یا null)،
 * raw (ردیف خام برای آیکون) و current.
 */
final class Source {

	/** @return array<int,array{text:string,link:array,image:int,count:?int,raw:array,current:bool}> */
	public static function items( Config $c ): array {
		switch ( $c->source ) {
			case Config::MENU:
				return self::from_menu( $c );
			case Config::CATEGORIES:
				return self::from_categories( $c );
		}

		$out = [];
		foreach ( $c->rows as $row ) {
			$text = trim( (string) ( $row['link_text'] ?? '' ) );
			if ( '' !== $text ) {
				$out[] = self::item( $text, is_array( $row['link_url'] ?? null ) ? $row['link_url'] : [], $row );
			}
		}

		return $out;
	}

	private static function from_menu( Config $c ): array {
		$items = $c->menu ? wp_get_nav_menu_items( $c->menu ) : [];
		$out   = [];
		foreach ( is_array( $items ) ? $items : [] as $menu_item ) {
			// فهرست فوتر یک‌سطحی است؛ زیرمنوها نمی‌آیند
			if ( (int) $menu_item->menu_item_parent ) {
				continue;
			}
			$item            = self::item( html_entity_decode( (string) $menu_item->title, ENT_QUOTES, 'UTF-8' ), [
				'url'         => (string) $menu_item->url,
				'is_external' => '_blank' === $menu_item->target ? 'on' : '',
			] );
			$item['current'] = 'custom' !== $menu_item->type && (int) $menu_item->object_id > 0 && (int) $menu_item->object_id === (int) get_queried_object_id();
			$out[]           = $item;
		}

		return $out;
	}

	private static function from_categories( Config $c ): array {
		$args = [ 'taxonomy' => 'product_cat', 'hide_empty' => $c->hide_empty ];
		if ( $c->categories ) {
			$args += [ 'include' => $c->categories, 'orderby' => 'include' ];
			$args['hide_empty'] = false; // مدیر خودش انتخاب کرده
		} else {
			$args['number'] = $c->limit;
			if ( 'parents' === $c->level ) {
				$args['parent'] = 0;
			}
			$default = absint( get_option( 'default_product_cat', 0 ) );
			if ( $default ) {
				$args['exclude'] = [ $default ];
			}
		}

		$terms = taxonomy_exists( 'product_cat' ) ? get_terms( $args ) : [];
		$out   = [];
		foreach ( is_array( $terms ) ? $terms : [] as $term ) {
			$url = get_term_link( $term );
			if ( is_wp_error( $url ) ) {
				continue;
			}
			$item            = self::item( html_entity_decode( (string) $term->name, ENT_QUOTES, 'UTF-8' ), [ 'url' => (string) $url ] );
			$item['image']   = $c->category_image ? absint( get_term_meta( $term->term_id, 'thumbnail_id', true ) ) : 0;
			$item['count']   = $c->show_count ? (int) $term->count : null;
			$out[]           = $item;
		}

		return $out;
	}

	private static function item( string $text, array $link, array $raw = [] ): array {
		return [ 'text' => $text, 'link' => $link, 'image' => 0, 'count' => null, 'raw' => $raw, 'current' => false ];
	}
}
