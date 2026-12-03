<?php
/**
 * Notices and messages (Step 9)
 *
 * 1. Our own AJAX "Add to cart" for the shop and slider cards, so success and
 *    error messages appear on the same page (as pop-up messages) instead of
 *    sending the customer to another page.
 * 2. Any WooCommerce notice that is still waiting when a page finishes loading
 *    (shop, home, gallery...) is shown as a pop-up message in the footer.
 *    Pages that print their own notices (cart, checkout, product, my account)
 *    keep showing them inline, as normal.
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* ---------- Script ---------- */
add_action( 'wp_enqueue_scripts', function () {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return;
	}

	wp_enqueue_script(
		'evolve-notices',
		get_template_directory_uri() . '/assets/js/notices.js',
		[],
		filemtime( get_template_directory() . '/assets/js/notices.js' ),
		true
	);

	wp_localize_script( 'evolve-notices', 'evolveNotices', [
		'ajaxUrl' => admin_url( 'admin-ajax.php' ),
		'nonce'   => wp_create_nonce( 'evolve_cart' ),
		'adding'  => 'Adding...',
		'added'   => 'Added',
		'error'   => 'Something went wrong. Please try again.',
	] );
}, 20 );

/* ---------- Pop-up message area (printed in the footer) ---------- */
add_action( 'wp_footer', function () {
	if ( ! function_exists( 'wc_print_notices' ) ) {
		return;
	}

	$html = '';
	if ( function_exists( 'wc_notice_count' ) && wc_notice_count() > 0 ) {
		$html = wc_print_notices( true );   // returns the messages and clears them
	}

	echo '<div class="evolve-toasts" id="evolveToasts" aria-live="polite">';
	if ( $html ) {
		echo '<div class="evolve-toast">' . $html . '<button type="button" class="evolve-toast__close" aria-label="Close message">&times;</button></div>';
	}
	echo '</div>';
}, 5 );

/* ---------- AJAX add to cart ---------- */
add_action( 'wp_ajax_evolve_add_to_cart',        'evolve_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_evolve_add_to_cart', 'evolve_ajax_add_to_cart' );

function evolve_ajax_add_to_cart() {
	check_ajax_referer( 'evolve_cart', 'nonce' );

	$product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
	$product    = $product_id ? wc_get_product( $product_id ) : false;

	if ( ! $product || 'publish' !== get_post_status( $product_id ) ) {
		wc_add_notice( 'Sorry, this product is no longer available.', 'error' );

	} elseif ( ! $product->is_purchasable() || ! $product->is_in_stock() ) {
		wc_add_notice( sprintf( '"%s" cannot be purchased right now.', $product->get_name() ), 'error' );

	} elseif ( WC()->cart->add_to_cart( $product_id, 1 ) ) {
		// Standard "X has been added to your cart" message with a View cart button.
		wc_add_to_cart_message( array( $product_id => 1 ) );
	}
	// If add_to_cart() returned false, the restriction rules already added an error notice.

	$has_error = wc_notice_count( 'error' ) > 0;
	$html      = wc_print_notices( true );

	if ( $has_error ) {
		wp_send_json_error( array( 'html' => $html ) );
	}

	wp_send_json_success( array(
		'html'       => $html,
		'cart_count' => WC()->cart->get_cart_contents_count(),
	) );
}