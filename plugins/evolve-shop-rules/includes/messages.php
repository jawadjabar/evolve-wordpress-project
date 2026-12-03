<?php
/**
 * Extra customer messages for the shop rules (Step 9).
 * Loaded from evolve-shop-rules.php.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Tell the customer when the free product is lost
 * (for example after removing a product from the cart).
 * A session flag remembers the last state, so the message shows once.
 * The "free product unlocked" message already comes from the add-to-cart rule.
 */
add_action( 'woocommerce_after_calculate_totals', function ( $cart ) {
	if ( ( is_admin() && ! wp_doing_ajax() ) || ! WC()->session ) {
		return;
	}

	// Empty cart (for example after an order): reset quietly.
	if ( $cart->is_empty() ) {
		WC()->session->set( 'evolve_free_active', false );
		return;
	}

	$has_free = false;
	foreach ( $cart->get_cart() as $item ) {
		if ( ! empty( $item['evolve_free'] ) ) {
			$has_free = true;
			break;
		}
	}

	$was_free = (bool) WC()->session->get( 'evolve_free_active', false );

	if ( $has_free === $was_free ) {
		return;
	}

	WC()->session->set( 'evolve_free_active', $has_free );

	if ( $was_free && ! $has_free ) {
		wc_add_notice(
			sprintf(
				/* translators: %d: number of products needed for the free product */
				__( 'Your free product is no longer free because your cart has fewer than %d products. The item stays in your cart at its normal price.', 'evolve-shop-rules' ),
				evolve_rules_free_position()
			),
			'notice'
		);
	}
}, 30 );