<?php
namespace Cnckaran_Core\Widgets\Hero;

use Cnckaran_Core\Widgets\Nested_Content;
use Cnckaran_Core\Widgets\Widget_Helpers;
use Cnckaran_Core\Widgets\Ways\List_Style;
use Elementor\Modules\NestedElements\Base\Widget_Nested_Base;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «اسلایدر هیرو»: قطعهٔ آبی که در گوشهٔ عکس جا می‌افتد و از اسلایدی به
 * اسلاید بعد شکل عوض می‌کند.
 *
 * پنل فقط قاب هر اسلاید (شکل قطعه و عکس) را دارد؛ محتوایش یک کانتینر واقعی
 * المنتور است و هر ویجتی می‌گیرد.
 *
 *   تنظیمات → Config → Renderer (+ کانتینرها) → hero.js (هندسه، تغییر شکل، پخش)
 *   محتوای آماده و تبدیل دادهٔ نسخه‌های قبل: Slide_Content
 *   ویرایشگر: content_template() + assets/js/editor/nested.js
 */
class Hero extends Widget_Nested_Base {

	use Widget_Helpers;
	use Nested_Content;
	use \Cnckaran_Core\Support\Style_Kit;
	use \Cnckaran_Core\Support\Skeleton_Controls;
	use List_Style;
	use Content_Controls;
	use Style_Controls;

	public function __construct( $data = [], $args = null ) {
		parent::__construct( is_array( $data ) && $data ? Slide_Content::upgrade( $data ) : $data, $args );
	}

	public function get_name(): string {
		return 'cnckaran-hero';
	}

	public function get_title(): string {
		return esc_html__( 'اسلایدر هیرو', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-slider-full-screen';
	}

	public function get_keywords(): array {
		return [ 'hero', 'slider', 'banner', 'slides', 'هیرو', 'اسلایدر', 'بنر', 'اسلاید', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-hero' ];
	}

	public function get_script_depends(): array {
		return [ 'cnckaran-hero' ];
	}

	/* ---------------- کانتینرها ---------------- */

	protected function get_default_children_elements(): array {
		return Slide_Content::defaults();
	}

	protected function get_default_repeater_title_setting_key(): string {
		return 'slide_title';
	}

	protected function get_default_children_title(): string {
		return esc_html__( 'اسلاید %d', 'cnckaran-core' );
	}

	protected function get_default_children_placeholder_selector(): string {
		return '.ck-he__slides';
	}

	protected function get_default_children_container_placeholder_selector(): string {
		return '.ck-he__slide';
	}

	/** ck_blank: محتوای اسلاید تازه؛ nested.js هنگام «افزودن اسلاید» می‌گذارد */
	protected function get_initial_config(): array {
		$config = parent::get_initial_config();

		$config['defaults']['ck_blank'] = Slide_Content::blank();

		return $config;
	}

	/* ---------------- کنترل و رندر ---------------- */

	protected function register_controls(): void {
		$this->register_content_controls();
		$this->register_style_controls();
	}

	protected function render(): void {
		$this->guard( function () {
			$c = Config::from_settings( $this->get_settings_for_display() );
			if ( ! $c->slides ) {
				return;
			}

			$images = [];
			$first  = true;
			foreach ( $c->slides as $i => $slide ) {
				$images[ $i ] = $this->image( $c, $slide, $first );
				$first        = $first && '' === $images[ $i ];
			}

			echo Renderer::render( $c, $images, $this->children_html( count( $c->slides ) ), 'ck-he-' . $this->get_id(), $this->is_edit_mode() ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes; children are Elementor elements.
		} );
	}

	/** همان اسکلت Renderer؛ کانتینرها را ویرایشگر داخل .ck-he__slide می‌گذارد */
	protected function content_template(): void {
		// phpcs:disable WordPress.Security.EscapeOutput -- مارکاپ ثابت خودمان
		?>
		<#
		var forms = [], shots = [], images = [], need = false, last = null,
			on = function ( key ) { return 'yes' === settings[ key ]; },
			percent = function ( value ) { var n = parseFloat( value && value.size ); return ( isNaN( n ) ? 50 : Math.min( 100, Math.max( 0, n ) ) ) + '%'; },
			delay = Math.min( 30, Math.max( 2, parseFloat( settings.autoplay_delay && settings.autoplay_delay.size ) || 7 ) ) * 1000;
		_.each( settings.slides, function ( slide ) {
			var url = slide.image && slide.image.url ? slide.image.url : '', form = _.contains( <?php echo wp_json_encode( Config::FORMS ); ?>, slide.form ) ? slide.form : 'dovetail';
			if ( url && -1 === url.indexOf( 'placeholder.png' ) ) {
				images.push( { url: url, position: percent( slide.focus_x ) + ' ' + percent( slide.focus_y ) } );
				last = images.length - 1;
			} else if ( null === last && 'plate' !== form ) {
				need = true;
			}
			forms.push( form );
			shots.push( last );
		} );
		var paged = forms.length > 1, data = JSON.stringify( { autoplay: false, swipe: on( 'swipe' ), parallax: on( 'parallax' ), forms: forms, images: shots } );
		if ( need ) { #><div class="ck-editor-notice"><?php echo esc_html__( 'بعضی اسلایدها هنوز عکس ندارند؛ در «اسلایدها» عکس هرکدام را انتخاب کنید (عرض پیشنهادی ۱۵۰۰ پیکسل یا بیشتر).', 'cnckaran-core' ); ?></div><# }
		if ( forms.length ) { #>
		<section class="ck-he<# if ( paged ) { #> ck-he--paged<# } if ( on( 'drift' ) ) { #> ck-he--drift<# } if ( on( 'skeleton' ) ) { #> ck-he--sk<# if ( on( 'skeleton_preview' ) ) { #> is-sk-preview<# } } #>" aria-label="{{ settings.aria_label }}" style="--ck-he-delay:{{ delay }}ms" data-ck-he="{{ data }}">
			<div class="ck-he__stage" data-form="{{ forms[0] }}">
				<div class="ck-he__pic"><# _.each( images, function ( image, i ) { #><img class="ck-he__img<# if ( 0 === i ) { #> is-on<# } #>" src="{{ image.url }}" alt="" style="object-position:{{ image.position }}"><# } ); #><?php echo Renderer::cover(); ?></div>
				<div class="ck-he__seat"><i></i></div>
				<div class="ck-he__slides" id="ck-he-{{ view.getID() }}"><# _.each( forms, function ( form, i ) { #><div class="ck-he__slide<# if ( 0 === i ) { #> is-on<# } #>" role="group" data-form="{{ form }}"></div><# } ); #></div>
				<# if ( paged ) { #><div class="ck-he__pager"><# if ( on( 'show_lines' ) ) { _.each( settings.slides, function ( slide, i ) { #><button type="button" class="ck-he__dot" data-to="{{ i }}" aria-label="{{ slide.slide_title }}"<# if ( 0 === i ) { #> aria-current="true"<# } #>><i></i></button><# } ); }
				if ( on( 'show_arrows' ) || ( on( 'autoplay' ) && on( 'show_play' ) ) ) { #><div class="ck-he__ctls"><# if ( on( 'show_arrows' ) ) { #><?php echo Renderer::arrows(); ?><# } if ( on( 'autoplay' ) && on( 'show_play' ) ) { #><?php echo Renderer::play(); ?><# } #></div><# } #><span class="ck-he__clock" aria-hidden="true"></span></div><# } #>
			</div><?php echo Renderer::probe(); ?>
		</section>
		<# } #>
		<?php
		// phpcs:enable
	}

	/** عکس اول بزرگ‌ترین عنصر صفحه است (LCP): فوری و با اولویت بالا؛ بقیه پس از آن */
	private function image( Config $c, array $slide, bool $first ): string {
		$attrs = [
			'class'         => 'ck-he__img skip-lazy' . ( $first ? ' is-on' : '' ),
			'alt'           => '',
			'loading'       => $first ? 'eager' : 'lazy',
			'fetchpriority' => $first ? 'high' : 'low',
			'decoding'      => $first ? 'sync' : 'async',
			'data-no-lazy'  => '1',
			'style'         => 'object-position:' . $slide['position'],
			// روی موبایل قاب بلند است و عکس افقی، پس عکس پهن‌تر از صفحه لازم است
			'sizes'         => '(max-width: 640px) 860px, (max-width: 1280px) 100vw, 1280px',
		];

		if ( $slide['image'] ) {
			$html = (string) wp_get_attachment_image( $slide['image'], $c->image_size, false, $attrs );
			if ( '' !== $html ) {
				return $html;
			}
		}
		if ( '' === $slide['image_url'] ) {
			return '';
		}

		unset( $attrs['sizes'] );
		$html = '<img src="' . esc_url( $slide['image_url'] ) . '"';
		foreach ( $attrs as $name => $value ) {
			$html .= ' ' . $name . '="' . esc_attr( $value ) . '"';
		}

		return $html . '>';
	}
}
