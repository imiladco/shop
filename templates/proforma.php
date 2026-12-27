<?php
/**
 * دکمهٔ درخواست پیش‌فاکتور؛ جای simple.php و variation-add-to-cart-button.php
 * ووکامرس. دکمهٔ submit و فیلد add-to-cart عمداً نیستند، پس Enter در فیلد
 * تعداد هم چیزی به سبد اضافه نمی‌کند.
 *
 * محصول بی‌قیمت یا ناموجود هم دکمه دارد: همان‌هاست که باید پرسیده شوند.
 */

use Cnckaran_Core\Products\Proforma;

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

global $product;

if ( ! $product instanceof \WC_Product ) {
	return;
}

$variable = $product->is_type( 'variable' );

if ( ! $variable ) {
	echo wc_get_stock_html( $product ); // phpcs:ignore WordPress.Security.EscapeOutput -- خروجی ووکامرس
}

echo $variable ? '<div class="woocommerce-variation-add-to-cart variations_button">' : '<form class="cart">';

if ( $variable || $product->is_in_stock() ) {
	do_action( 'woocommerce_before_add_to_cart_quantity' );
	woocommerce_quantity_input( [
		'min_value' => $product->get_min_purchase_quantity(),
		'max_value' => $product->get_max_purchase_quantity(),
	] );
	do_action( 'woocommerce_after_add_to_cart_quantity' );
}

echo '<a class="button alt ck-pf"' . Proforma::attributes( $product ) . '>' . esc_html( Proforma::label() ) . '</a>'; // phpcs:ignore WordPress.Security.EscapeOutput -- escape شده در attributes

if ( $variable ) {
	// اسکریپت ووکامرس شناسهٔ گزینهٔ انتخاب‌شده را اینجا می‌نویسد و گالری از رویش عوض می‌شود
	echo '<input type="hidden" name="product_id" value="' . absint( $product->get_id() ) . '"><input type="hidden" name="variation_id" class="variation_id" value="0">';
}

echo $variable ? '</div>' : '</form>';
