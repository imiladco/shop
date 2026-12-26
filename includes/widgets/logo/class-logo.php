<?php
namespace Cnckaran_Core\Widgets\Logo;

use Cnckaran_Core\Widgets\Widget_Base;
use Elementor\Controls_Manager;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ویجت «لوگو»: نشان، نام و شعار سی‌ان‌سی کاران به‌صورت برداری، یا لوگوی
 * بارگذاری‌شده. رنگ‌ها متغیرند تا روی قطعهٔ آبی سکشن برند خودش سفید شود.
 */
class Logo extends Widget_Base {

	use \Cnckaran_Core\Support\Style_Kit;

	public function get_name(): string {
		return 'cnckaran-logo';
	}

	public function get_title(): string {
		return esc_html__( 'لوگو', 'cnckaran-core' );
	}

	public function get_icon(): string {
		return 'eicon-logo';
	}

	public function get_keywords(): array {
		return [ 'logo', 'brand', 'لوگو', 'برند', 'نشان', 'سی‌ان‌سی کاران' ];
	}

	public function get_style_depends(): array {
		return [ 'cnckaran-logo' ];
	}

	protected function register_controls(): void {
		$design = [ 'source' => 'design' ];

		$this->start_controls_section( 'section_logo', [ 'label' => esc_html__( 'لوگو', 'cnckaran-core' ) ] );
		$this->add_control( 'source', [
			'label'   => esc_html__( 'لوگو', 'cnckaran-core' ),
			'type'    => Controls_Manager::SELECT,
			'options' => [
				'design' => esc_html__( 'لوگوی سی‌ان‌سی کاران', 'cnckaran-core' ),
				'image'  => esc_html__( 'تصویر دلخواه', 'cnckaran-core' ),
			],
			'default' => 'design',
		] );
		$this->add_control( 'image', [ 'label' => esc_html__( 'تصویر', 'cnckaran-core' ), 'type' => Controls_Manager::MEDIA, 'condition' => [ 'source' => 'image' ] ] );
		$this->add_control( 'show_mark', [ 'label' => esc_html__( 'نشان', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition' => $design ] );
		$this->add_control( 'show_word', [ 'label' => esc_html__( 'نام لاتین', 'cnckaran-core' ), 'type' => Controls_Manager::SWITCHER, 'default' => 'yes', 'condition' => $design ] );
		$this->add_control( 'tagline', [ 'label' => esc_html__( 'شعار', 'cnckaran-core' ), 'type' => Controls_Manager::TEXT, 'default' => esc_html__( 'تخصص ما، اطمینان شما', 'cnckaran-core' ), 'label_block' => true ] );
		$this->add_control( 'link', [ 'label' => esc_html__( 'لینک', 'cnckaran-core' ), 'type' => Controls_Manager::URL, 'description' => esc_html__( 'در هدر، نشانی صفحهٔ اصلی را بگذارید.', 'cnckaran-core' ) ] );
		$this->end_controls_section();

		$root = '{{WRAPPER}} .ck-lg';
		$px   = [ 'size_units' => [ 'px' ] ];
		$this->style_section( 'section_style_logo', esc_html__( 'لوگو', 'cnckaran-core' ) );
		$this->add_responsive_control( 'align', [
			'label'     => esc_html__( 'چینش', 'cnckaran-core' ),
			'type'      => Controls_Manager::CHOOSE,
			'options'   => [
				'flex-start' => [ 'title' => esc_html__( 'شروع', 'cnckaran-core' ), 'icon' => 'eicon-h-align-right' ],
				'center'     => [ 'title' => esc_html__( 'وسط', 'cnckaran-core' ), 'icon' => 'eicon-h-align-center' ],
				'flex-end'   => [ 'title' => esc_html__( 'پایان', 'cnckaran-core' ), 'icon' => 'eicon-h-align-left' ],
			],
			'selectors' => [ $root => 'justify-content: {{VALUE}};' ],
		] );
		$this->kit_size( 'mark_size', esc_html__( 'ارتفاع نشان', 'cnckaran-core' ), $root, '--ck-lg-mark-h: {{SIZE}}px;', [ 16, 200 ], $px + [ 'condition' => $design ] );
		$this->kit_size( 'word_size', esc_html__( 'عرض نام', 'cnckaran-core' ), $root, '--ck-lg-word-w: {{SIZE}}px;', [ 60, 600 ], $px + [ 'condition' => $design ] );
		$this->kit_size( 'image_width', esc_html__( 'عرض تصویر', 'cnckaran-core' ), $root, '--ck-lg-img-w: {{SIZE}}px;', [ 30, 600 ], $px + [ 'condition' => [ 'source' => 'image' ] ] );
		$this->kit_size( 'gap', esc_html__( 'فاصلهٔ نشان و نام', 'cnckaran-core' ), $root, '--ck-lg-gap: {{SIZE}}px;', [ 0, 60 ], $px + [ 'condition' => $design ] );
		$this->kit_color( 'mark_color', esc_html__( 'رنگ نشان', 'cnckaran-core' ), $root, '--ck-lg-mark: {{VALUE}};', $design );
		$this->kit_color( 'word_color', esc_html__( 'رنگ نام', 'cnckaran-core' ), $root, '--ck-lg-word: {{VALUE}};', $design );
		$this->kit_color( 'accent_color', esc_html__( 'رنگ حرف n', 'cnckaran-core' ), $root, '--ck-lg-accent: {{VALUE}};', $design );
		$this->kit_heading( 'heading_tagline', esc_html__( 'شعار', 'cnckaran-core' ) );
		$this->kit_typography( 'tagline_typography', $root . ' .ck-lg__tagline' );
		$this->kit_color( 'tagline_color', esc_html__( 'رنگ', 'cnckaran-core' ), $root, '--ck-lg-tagline: {{VALUE}};' );
		$this->kit_size( 'tagline_gap', esc_html__( 'فاصله از نام', 'cnckaran-core' ), $root, '--ck-lg-tagline-gap: {{SIZE}}px;', [ 0, 40 ], $px );
		$this->end_controls_section();
	}

	protected function render(): void {
		$this->guard( function () {
			$c     = Config::from_settings( $this->get_settings_for_display() );
			$image = $c->custom ? self::image( $c->image ) : '';
			if ( $c->custom && '' === $image ) {
				$this->editor_notice( __( 'تصویر لوگو انتخاب نشده؛ فعلاً لوگوی طرح نمایش داده می‌شود.', 'cnckaran-core' ) );
			}

			echo Renderer::render( $c, $image, $this->link_attrs( 'ck_lg_link', $c->link ) ); // phpcs:ignore WordPress.Security.EscapeOutput -- Renderer escapes.
		} );
	}

	private static function image( array $image ): string {
		$id = (int) ( $image['id'] ?? 0 );
		if ( ! $id ) {
			return '';
		}
		$attrs = [ 'class' => 'ck-lg__img' ];
		if ( '' === trim( (string) get_post_meta( $id, '_wp_attachment_image_alt', true ) ) ) {
			$attrs['alt'] = get_bloginfo( 'name' );
		}

		return (string) wp_get_attachment_image( $id, 'full', false, $attrs );
	}
}
