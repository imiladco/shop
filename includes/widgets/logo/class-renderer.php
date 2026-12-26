<?php
namespace Cnckaran_Core\Widgets\Logo;

use Cnckaran_Core\Support\Attrs;
use Cnckaran_Core\Support\Brand;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**  .ck-lg > (a|span).ck-lg__box > .ck-lg__mark · .ck-lg__side( .ck-lg__word · .ck-lg__tagline )  */
final class Renderer {

	/**
	 * @param string $image  <img> لوگوی بارگذاری‌شده؛ خالی = لوگوی طرح
	 * @param array<string,string> $link
	 */
	public static function render( Config $c, string $image, array $link ): string {
		$tagline = '' !== $c->tagline ? '<span class="ck-lg__tagline">' . esc_html( $c->tagline ) . '</span>' : '';
		$mark    = '';
		$word    = $image;
		if ( '' === $image ) {
			$mark = $c->mark ? Brand::mark() : '';
			$word = $c->word ? Brand::word() : '';
		}
		if ( '' === $mark . $word . $tagline ) {
			return '';
		}

		// نقاشی‌ها متن ندارند؛ نام برند برای صفحه‌خوان
		$name = '' === $image ? '<span class="ck-lg__name">' . esc_html( Brand::NAME ) . '</span>' : '';
		$tag  = '' !== ( $link['href'] ?? '' ) ? 'a' : 'span';

		return '<div class="ck-lg"><' . $tag . ' class="ck-lg__box"' . Attrs::html( $link ) . '>' . $name . $mark
			. ( '' !== $word . $tagline ? '<span class="ck-lg__side">' . $word . $tagline . '</span>' : '' )
			. '</' . $tag . '></div>';
	}
}
