<?php
/**
 * Plugin Name: Evolve Shop Rules
 * Description: Purchase restrictions for the Evolve store: maximum products per customer, 1 of each product, free 5th product, and a reset time. Settings are under WooCommerce → Purchase Rules.
 * Version:     1.0.0
 * Author:      Jawad Jabar
 * Text Domain: evolve-shop-rules
 * Requires Plugins: woocommerce
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

const EVOLVE_RULES_OPT_LIMIT = 'mfdash_purchase_limit';
const EVOLVE_RULES_OPT_RESET = 'mfdash_restriction_reset_hours';




function evolve_rules_limit() {
	return max( 1, (int) get_option( EVOLVE_RULES_OPT_LIMIT, 5 ) );
}
function evolve_rules_reset_hours() {
	return max( 1, (int) get_option( EVOLVE_RULES_OPT_RESET, 24 ) );
}

function evolve_rules_free_position() {
	return evolve_rules_limit();
}

function evolve_rules_already_purchased( $email = '' ) {
	$args = array(
		'limit'        => -1,
		'status'       => array( 'processing', 'on-hold', 'completed' ),
		'date_created' => '>' . ( time() - evolve_rules_reset_hours() * HOUR_IN_SECONDS ),
		'return'       => 'objects',
	);

	if ( is_user_logged_in() ) {
		$args['customer_id'] = get_current_user_id();
	} elseif ( is_email( $email ) ) {
		$args['billing_email'] = $email;
	} else {
		return 0;
	}

	$count = 0;
	foreach ( wc_get_orders( $args ) as $order ) {
		foreach ( $order->get_items() as $item ) {
			$count += (int) $item->get_quantity();
		}
	}
	return $count;
}

function evolve_rules_remaining( $email = '' ) {
	return max( 0, evolve_rules_limit() - evolve_rules_already_purchased( $email ) );
}

function evolve_rules_limit_message() {
	return sprintf(
		__( 'You have reached the purchase limit of %1$d products. Your limit resets %2$d hours after your last order.', 'evolve-shop-rules' ),
		evolve_rules_limit(),
		evolve_rules_reset_hours()
	);
}

add_filter( 'woocommerce_is_sold_individually', '__return_true' );

add_filter( 'woocommerce_add_to_cart_validation', function ( $passed, $product_id, $quantity ) {
	if ( ! $passed || ! WC()->cart ) {
		return $passed;
	}

	
	if ( (int) $quantity > 1 ) {
		wc_add_notice( __( 'You can only buy 1 of each product.', 'evolve-shop-rules' ), 'error' );
		return false;
	}

	foreach ( WC()->cart->get_cart() as $item ) {
		if ( (int) $item['product_id'] === (int) $product_id ) {
			wc_add_notice( __( 'This product is already in your cart. You can only buy 1 of each product.', 'evolve-shop-rules' ), 'error' );
			return false;
		}
	}

	$remaining = evolve_rules_remaining();
	if ( $remaining <= 0 ) {
		wc_add_notice( evolve_rules_limit_message(), 'error' );
		return false;
	}
	if ( count( WC()->cart->get_cart() ) >= $remaining ) {
		wc_add_notice(
			sprintf(

				_n( 'You can only buy %d more product right now.', 'You can only buy %d more products right now.', $remaining, 'evolve-shop-rules' ),
				$remaining
			) . ' ' . __( 'Remove a product from your cart to add a different one.', 'evolve-shop-rules' ),
			'error'
		);
		return false;
	}

	return $passed;
}, 10, 3 );

add_action( 'woocommerce_add_to_cart', function () {
	if ( WC()->cart && count( WC()->cart->get_cart() ) === evolve_rules_free_position() ) {
		wc_add_notice( __( 'Great news! Your last product is free.', 'evolve-shop-rules' ), 'success' );
	}
} );


add_filter( 'woocommerce_update_cart_validation', function ( $passed, $cart_item_key, $values, $quantity ) {
	if ( (int) $quantity > 1 ) {
		wc_add_notice( __( 'You can only buy 1 of each product.', 'evolve-shop-rules' ), 'error' );
		return false;
	}
	return $passed;
}, 10, 4 );


add_action( 'woocommerce_check_cart_items', function () {
	if ( ! WC()->cart ) {
		return;
	}

	foreach ( WC()->cart->get_cart() as $item ) {
		if ( (int) $item['quantity'] > 1 ) {
			wc_add_notice(
				sprintf(
					/* translators: %s: product name */
					__( 'You can only buy 1 of "%s". Please lower the quantity to 1.', 'evolve-shop-rules' ),
					$item['data']->get_name()
				),
				'error'
			);
		}
	}

	$remaining = evolve_rules_remaining();
	if ( $remaining <= 0 && WC()->cart->get_cart_contents_count() > 0 ) {
		wc_add_notice( evolve_rules_limit_message(), 'error' );
	} elseif ( count( WC()->cart->get_cart() ) > $remaining ) {
		wc_add_notice(
			sprintf(
				/* translators: %d: number of products */
				_n( 'You can only buy %d product right now. Please remove some products from your cart.', 'You can only buy %d products right now. Please remove some products from your cart.', $remaining, 'evolve-shop-rules' ),
				$remaining
			),
			'error'
		);
	}
} );


add_action( 'woocommerce_after_checkout_validation', function ( $data, $errors ) {
	if ( is_user_logged_in() || empty( $data['billing_email'] ) || ! WC()->cart ) {
		return;
	}

	$remaining = evolve_rules_remaining( $data['billing_email'] );
	if ( count( WC()->cart->get_cart() ) > $remaining ) {
		$errors->add( 'evolve_limit', evolve_rules_limit_message() );
	}
}, 10, 2 );


add_action( 'woocommerce_before_calculate_totals', function ( $cart ) {
	if ( is_admin() && ! wp_doing_ajax() ) {
		return;
	}

	$position = evolve_rules_free_position();
	$index    = 0;

	foreach ( $cart->get_cart() as $key => $item ) {
		$index++;

		$real = wc_get_product( $item['variation_id'] ? $item['variation_id'] : $item['product_id'] );
		if ( ! $real ) {
			continue;
		}

		$is_free = ( $index === $position && $position > 1 );

		$item['data']->set_price( $is_free ? 0 : $real->get_price() );
		$cart->cart_contents[ $key ]['evolve_free'] = $is_free;
	}
}, 20 );

add_filter( 'woocommerce_cart_item_name', function ( $name, $cart_item ) {
	if ( ! empty( $cart_item['evolve_free'] ) ) {
		$name .= ' <span class="free-badge">Free</span>';
	}
	return $name;
}, 10, 2 );


add_action( 'admin_init', function () {
	register_setting( 'evolve_rules', EVOLVE_RULES_OPT_LIMIT, array(
		'type'              => 'integer',
		'sanitize_callback' => function ( $v ) { return max( 1, absint( $v ) ); },
		'default'           => 5,
	) );
	register_setting( 'evolve_rules', EVOLVE_RULES_OPT_RESET, array(
		'type'              => 'integer',
		'sanitize_callback' => function ( $v ) { return max( 1, absint( $v ) ); },
		'default'           => 24,
	) );
} );

add_action( 'admin_menu', function () {
	add_submenu_page(
		'woocommerce',
		'Purchase Rules',
		'Purchase Rules',
		'manage_woocommerce',
		'evolve-purchase-rules',
		'evolve_rules_settings_page'
	);
} );

function evolve_rules_settings_page() {
	if ( ! current_user_can( 'manage_woocommerce' ) ) {
		return;
	}
	?>
	<div class="wrap">
		<h1>Purchase Rules</h1>
		<form method="post" action="options.php">
			<?php settings_fields( 'evolve_rules' ); ?>
			<table class="form-table" role="presentation">
				<tr>
					<th scope="row"><label for="evolve_purchase_limit">Purchase restriction limit</label></th>
					<td>
						<input type="number" min="1" id="evolve_purchase_limit" name="<?php echo esc_attr( EVOLVE_RULES_OPT_LIMIT ); ?>" value="<?php echo esc_attr( evolve_rules_limit() ); ?>" class="small-text" />
						<p class="description">Maximum number of different products a customer can buy (1 of each). The last product in this limit is free (with 5, the 5th product is free).</p>
					</td>
				</tr>
				<tr>
					<th scope="row"><label for="evolve_reset_hours">Restriction reset time (hours)</label></th>
					<td>
						<input type="number" min="1" id="evolve_reset_hours" name="<?php echo esc_attr( EVOLVE_RULES_OPT_RESET ); ?>" value="<?php echo esc_attr( evolve_rules_reset_hours() ); ?>" class="small-text" />
						<p class="description">Products bought in the last X hours count toward the limit. After X hours the customer can buy again.</p>
					</td>
				</tr>
			</table>
			<?php submit_button(); ?>
		</form>
	</div>
	<?php
}

require_once plugin_dir_path( __FILE__ ) . 'includes/discount.php';

require_once plugin_dir_path( __FILE__ ) . 'includes/messages.php';


