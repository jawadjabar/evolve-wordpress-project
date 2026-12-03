<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! mfdash_is_admin_user() ) return;

$customer_id = isset( $_GET['customer_id'] ) ? absint( $_GET['customer_id'] ) : 0;
$customer    = $customer_id ? get_userdata( $customer_id ) : false;

// Only real customers can be opened here (never an admin or another role)
if ( ! $customer || ! in_array( 'customer', (array) $customer->roles, true ) ) {
    echo '<div class="mfdash-notice is-error">That customer could not be found.</div>';
    echo '<a class="mfdash-btn mfdash-btn--outline" href="' . esc_url( mfdash_tab_url( 'admindashboard', 'customers' ) ) . '">Back to Customers</a>';
    return;
}

$phone = get_user_meta( $customer_id, 'billing_phone', true );
if ( ! $phone ) {
    $phone = get_user_meta( $customer_id, 'phone', true );
}

// Billing address from WooCommerce
$wc_customer = new WC_Customer( $customer_id );
$address     = WC()->countries->get_formatted_address( [
    'first_name' => $wc_customer->get_billing_first_name(),
    'last_name'  => $wc_customer->get_billing_last_name(),
    'company'    => $wc_customer->get_billing_company(),
    'address_1'  => $wc_customer->get_billing_address_1(),
    'address_2'  => $wc_customer->get_billing_address_2(),
    'city'       => $wc_customer->get_billing_city(),
    'state'      => $wc_customer->get_billing_state(),
    'postcode'   => $wc_customer->get_billing_postcode(),
    'country'    => $wc_customer->get_billing_country(),
] );

// Only this customer's orders
$orders = wc_get_orders( [
    'customer_id' => $customer_id,
    'limit'       => 20,
    'orderby'     => 'date',
    'order'       => 'DESC',
] );
?>

<div class="mfdash-head">
    <h1><?php echo esc_html( $customer->display_name ); ?></h1>
    <a class="mfdash-link" href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'customers' ) ); ?>">← Back to Customers</a>
</div>

<?php mfdash_notice(); ?>

<div class="mfdash-stats">
    <div class="mfdash-stat">
        <span class="mfdash-stat-label">Orders</span>
        <strong class="mfdash-stat-value"><?php echo esc_html( wc_get_customer_order_count( $customer_id ) ); ?></strong>
    </div>
    <div class="mfdash-stat">
        <span class="mfdash-stat-label">Total Spent</span>
        <strong class="mfdash-stat-value"><?php echo wp_kses_post( wc_price( wc_get_customer_total_spent( $customer_id ) ) ); ?></strong>
    </div>
</div>

<div class="mfdash-grid">

    <div class="mfdash-box">
        <h3>Contact</h3>
        <p><?php echo esc_html( $customer->user_email ); ?></p>
        <p><?php echo esc_html( $phone ?: 'No phone number.' ); ?></p>
        <p>Joined <?php echo esc_html( mysql2date( 'd M Y', $customer->user_registered ) ); ?></p>
    </div>

    <div class="mfdash-box">
        <h3>Billing Address</h3>
        <p><?php echo wp_kses_post( $address ?: 'No address saved yet.' ); ?></p>
    </div>

</div>

<h2>Orders</h2>

<?php if ( $orders ) : ?>

    <div class="mfdash-table-wrap">
        <table class="mfdash-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $orders as $order ) :
                    if ( ! $order instanceof WC_Order ) continue; ?>
                    <tr>
                        <td>#<?php echo esc_html( $order->get_order_number() ); ?></td>
                        <td><?php echo esc_html( $order->get_date_created() ? $order->get_date_created()->date_i18n( 'd M Y' ) : '' ); ?></td>
                        <td>
                            <span class="mfdash-badge mfdash-badge--<?php echo esc_attr( $order->get_status() ); ?>">
                                <?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>
                            </span>
                        </td>
                        <td><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></td>
                        <td>
                            <div class="mfdash-actions">
                                <a href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'order-view', [ 'order_id' => $order->get_id() ] ) ); ?>">View</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php else : ?>

    <div class="mfdash-empty">This customer has not placed any orders yet.</div>

<?php endif; ?>