<?php
/**
 * Automatic extra discount: 10% off when the cart total is over $1,000.
 * Loaded from evolve-shop-rules.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/** Cart total that must be exceeded (default 1000). */
function evolve_discount_threshold() {
	return (float) apply_filters( 'evolve_discount_threshold', 1000 );
}

/** Discount percentage (default 10). */
function evolve_discount_percent() {
	return (float) apply_filters( 'evolve_discount_percent', 10 );
}

/**
 * Total of the products in the cart.
 * Read from the item prices, so the free product (price 0) is already
 * taken into account.
 */
function evolve_discount_cart_total( $cart ) {
	$total = 0;
	foreach ( $cart->get_cart() as $item ) {
		$total += (float) $item['data']->get_price() * (int) $item['quantity'];
	}
	return round( $total, wc_get_price_decimals() );
}

/** Discount amount, or 0 when the cart total is not over the threshold. */
function evolve_discount_amount( $cart ) {
	$total = evolve_discount_cart_total( $cart );

	if ( $total <= evolve_discount_threshold() ) {
		return 0;
	}

	return round( $total * evolve_discount_percent() / 100, wc_get_price_decimals() );
}

/* =========================================================
 * Apply the discount as a negative fee.
 * WooCommerce runs this on EVERY cart calculation (add, remove,
 * quantity change, page load), so the discount appears and
 * disappears automatically.
 * ======================================================= */
add_action( 'woocommerce_cart_calculate_fees', function ( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}

	$discount = evolve_discount_amount( $cart );

	if ( $discount > 0 ) {
		$cart->add_fee(
			sprintf( 'Extra %s%% discount', evolve_discount_percent() ),
			-$discount,
			false
		);
	}
} );

/* =========================================================
 * Tell the customer when the discount is added or removed.
 * A session flag remembers the last state, so each message is
 * shown only once per change.
 * ======================================================= */
add_action( 'woocommerce_after_calculate_totals', function ( $cart ) {
	if ( ( is_admin() && ! wp_doing_ajax() ) || ! WC()->session ) {
		return;
	}

	// Empty cart (for example after an order): reset quietly.
	if ( $cart->is_empty() ) {
		WC()->session->set( 'evolve_discount_active', false );
		return;
	}

	$active = evolve_discount_amount( $cart ) > 0;
	$was    = (bool) WC()->session->get( 'evolve_discount_active', false );

	if ( $active === $was ) {
		return;
	}

	WC()->session->set( 'evolve_discount_active', $active );

	if ( $active ) {
		wc_add_notice(
			sprintf(
				/* translators: 1: cart total limit, 2: discount percent */
				__( 'Your cart is over %1$s, so an extra %2$s%% discount has been applied.', 'evolve-shop-rules' ),
				wc_price( evolve_discount_threshold() ),
				evolve_discount_percent()
			),
			'success'
		);
	} else {
		wc_add_notice(
			sprintf(
				/* translators: 1: cart total limit, 2: discount percent */
				__( 'Your cart total is now %1$s or less, so the extra %2$s%% discount was removed.', 'evolve-shop-rules' ),
				wc_price( evolve_discount_threshold() ),
				evolve_discount_percent()
			),
			'notice'
		);
	}
}, 20 );