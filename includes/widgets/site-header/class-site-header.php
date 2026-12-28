<?php
namespace Cnckaran_Core\Widgets\Site_Header;

use Cnckaran_Core\Site\Bind;
use Cnckaran_Core\Site\Store;
use Cnckaran_Core\Support\Responsive;
use Cnckaran_Core\Widgets\Logo;
use Cnckaran_Core\Widgets\Widget_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «هدر سایت»: نوار بالا، لوگو، منو، جستجوی زنده، ریل دسته‌ها با پنل
 * انبار، و ناو پایین موبایل؛ همه یک‌جا، برای قالب Header المنتور.
 *
 *   تنظیمات → Config → (Stock، لینک‌ها، آیکون‌ها) → Renderer (+ Quote، Craft) → site-header.js (+ quote.js، craft.js)
 */
class Site_Header extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Item_Icon;
	use Content_Controls;
	use Style_Controls;
	use Quote_Controls;
	use Craft_Controls;

	public function get_name(): string {
		return 'cnckaran-site-header';
	}

	public function get_title(): string {
		return esc_html__( 'هدر سایت و ناو موبایل', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-header';
	}

	public function get_keywords(): array {
		return [ 'header', 'menu', 'nav', 'search', 'mobile', 'هدر', 'سربرگ', 'منو', 'جستجو', 'ناوبری', 'موبایل', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-site-header', 'cnckaran-quote', 'cnckaran-craft' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-site-header' ];
	}

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$s     = Bind::header( $this->get_settings_for_display() );
			$c     = Config::from_settings( $s );
			$tally = Stock::tally( array_values( array_filter( array_column( $c->items, 'category' ) ) ), $c->new_term, $c->used_term );
			$parts = [
				'logo'        => $this->logo( $s ),
				'band'        => array_map( static function ( $id ) {
					return $id ? (string) wp_get_attachment_image( $id, 'medium', false, [ 'alt' => '', 'loading' => 'eager', 'fetchpriority' => 'low' ] ) : '';
				}, $c->band_images ),
				'photo'       => $c->photo ? (string) wp_get_attachment_image( $c->photo, 'large', false, [ 'alt' => '', 'loading' => 'lazy' ] ) : '',
				'quote'       => $c->quote_photo ? (string) wp_get_attachment_image( $c->quote_photo, 'large', false, [ 'alt' => '', 'loading' => 'lazy' ] ) : '',
				'pages'       => $this->links( 'page', $c->pages ),
				'depot_pages' => $this->links( 'depot', $c->depot_pages, 'depot_page_icon' ),
				'all'         => $this->link_attrs( 'ck_hd_all', $c->all_link ),
				'items'       => $this->items( $c, $tally ),
				'buttons'     => $this->buttons( $c, $s ),
				'tally'       => $tally[0],
			];
			$parts += self::place( $c );

			echo Renderer::render( $c, $parts, 'ck-hd-' . $this->get_id(), $this->data( $c, $parts ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}

	/** همان رندر ویجت لوگو، با کنترل‌های logo_* همین ویجت */
	private function logo( array $s ): string {
		$c     = Logo\Config::from_settings( [
			'source'  => $s['logo_source'] ?? '',
			'image'   => $s['logo_image'] ?? [],
			'tagline' => $s['logo_tagline'] ?? '',
		] );
		$image = $c->custom ? Logo\Logo::image( $c->image ) : '';
		if ( $c->custom && '' === $image ) {
			$this->editor_notice( __( 'تصویر لوگو انتخاب نشده؛ فعلاً لوگوی طرح نمایش داده می‌شود.', 'cnckaran-core' ) );
		}

		return Logo\Renderer::render( $c, $image, [ 'href' => home_url( '/' ), 'rel' => 'home' ] );
	}

	private function links( string $key, array $rows, string $icon = '' ): array {
		$out = [];
		foreach ( $rows as $i => $row ) {
			$out[] = [ 'text' => $row['text'], 'attrs' => $this->link_attrs( 'ck_hd_' . $key . '_' . $i, $row['link'] ), 'icon' => '' !== $icon ? self::item_icon( $row['raw'], $icon, 'ck-hd__page-icon' ) : '' ];
		}

		return $out;
	}

	private function items( Config $c, array $tally ): array {
		$out = [];
		foreach ( $c->items as $i => $item ) {
			$term  = $item['category'] ? get_term( $item['category'], 'product_cat' ) : null;
			$term  = $term && ! is_wp_error( $term ) ? $term : null;
			$attrs = $this->link_attrs( 'ck_hd_item_' . $i, $item['link'] );
			if ( ! $attrs && $term ) {
				$url   = get_term_link( $term );
				$attrs = is_wp_error( $url ) ? [] : [ 'href' => (string) $url ];
			}
			$out[] = [
				'text'  => '' !== $item['text'] ? $item['text'] : ( $term ? html_entity_decode( (string) $term->name, ENT_QUOTES, 'UTF-8' ) : '' ),
				'icon'  => self::item_icon( $item['raw'], 'item_icon', 'ck-hd__item-icon' ),
				'attrs' => $attrs,
				'tally' => $tally[ $item['category'] ?: -1 ] ?? [ 0, 0, 0 ],
			];
		}

		return $out;
	}

	private function buttons( Config $c, array $s ): array {
		$out = [];
		foreach ( $c->buttons as $key => $button ) {
			$out[ $key ] = [
				'text'  => $button['text'],
				'attrs' => $this->link_attrs( 'ck_hd_' . $key, $button['link'] ),
				'icon'  => self::item_icon( $s, $key . '_icon', 'ck-hd__' . $key . '-icon' ),
			];
		}

		return $out;
	}

	/** قطعهٔ آبی کجا بنشیند: home = خانهٔ ریل (شمارهٔ دسته یا all)، pod = خانهٔ ناو موبایل یا خالی */
	private static function place( Config $c ): array {
		$home = 'all';
		$pod  = is_front_page() ? 'home' : '';
		if ( is_tax( 'product_cat' ) ) {
			$pod  = 'stock';
			$here = (int) get_queried_object_id();
			$line = array_merge( [ $here ], (array) get_ancestors( $here, 'product_cat', 'taxonomy' ) );
			foreach ( $line as $id ) {
				$i = array_search( (int) $id, array_column( $c->items, 'category' ), true );
				if ( false !== $i ) {
					$home = (string) $i;
					break;
				}
			}
		} elseif ( is_shop() || is_product() ) {
			$pod = 'stock';
		}

		return [ 'home' => $home, 'pod' => $pod ];
	}

	/** آنچه اسکریپت لازم دارد */
	private function data( Config $c, array $parts ): array {
		$devices = Responsive::devices();

		return [
			'edge'    => (int) ( $devices['mobile'] ?? 767 ),
			'home'    => $parts['home'],
			'pod'     => $parts['pod'],
			'all'     => $parts['tally'],
			'items'   => array_column( $parts['items'], 'tally' ),
			'filters' => [ '', Stock::filter_query( $c->new_term ), Stock::filter_query( $c->used_term ) ],
			'few'     => $c->few,
			'search'  => Search::url(),
			'chat'    => $c->whatsapp,
			'says'    => [ 'quote' => Store::message( 'quote' ), 'craft' => Store::message( 'craft' ) ],
			'ask'     => (string) ( $parts['buttons']['call']['attrs']['href'] ?? '' ),
			'makes'   => $c->makes,
			'samples' => $c->samples,
		];
	}
}
