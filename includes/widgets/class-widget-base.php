<?php
namespace Cnckaran_Core\Widgets;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * پایهٔ مشترک همهٔ ویجت‌های سی‌ان‌سی کاران؛ هر رفتار عمومی فقط یک جا تعریف شود.
 */
abstract class Widget_Base extends \Elementor\Widget_Base {

	use Widget_Helpers;

	/*
	 * عمداً has_widget_inner_wrapper() و is_dynamic_content() بازتعریف
	 * نمی‌شوند:
	 *  - has_widget_inner_wrapper = false ویجت را به پشتهٔ کنترل
	 *    «common-optimized» می‌برد. افزونه‌هایی که به تب Advanced کنترل
	 *    اضافه می‌کنند (مثل Dynamic Visibility جت‌انجین) فقط به «common»
	 *    قلاب می‌زنند و پنل المنتور روی لودینگ می‌ماند.
	 *  - is_dynamic_content در المنتور به‌طور پیش‌فرض true است.
	 */
}
