<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! mfdash_is_admin_user() ) return; // safety check

/* ---------- Numbers ---------- */

// Revenue from paid orders (processing + completed)
$paid_orders = wc_get_orders( [
    'status' => [ 'processing', 'completed' ],
    'limit'  => -1,
    'return' => 'objects',
] );

$revenue = 0;
foreach ( $paid_orders as $paid_order ) {
    $revenue += (float) $paid_order->get_total();
}

// Order counts
$total_orders      = count( wc_get_orders( [ 'limit' => -1, 'return' => 'ids' ] ) );
$pending_orders    = count( wc_get_orders( [ 'status' => [ 'pending', 'on-hold', 'processing' ], 'limit' => -1, 'return' => 'ids' ] ) );

// Products and customers
$product_counts = wp_count_posts( 'product' );
$total_products = isset( $product_counts->publish ) ? (int) $product_counts->publish : 0;

$customer_count = count( get_users( [ 'role' => 'customer', 'fields' => 'ID' ] ) );

// Latest 5 orders
$recent_orders = wc_get_orders( [
    'limit'   => 5,
    'orderby' => 'date',
    'order'   => 'DESC',
] );
?>

<h1>Overview</h1>

<div class="mfdash-stats">

    <div class="mfdash-stat">
        <span class="mfdash-stat-label">Revenue</span>
        <strong class="mfdash-stat-value"><?php echo wp_kses_post( wc_price( $revenue ) ); ?></strong>
    </div>

    <div class="mfdash-stat">
        <span class="mfdash-stat-label">Orders</span>
        <strong class="mfdash-stat-value"><?php echo esc_html( $total_orders ); ?></strong>
        <small><?php echo esc_html( $pending_orders ); ?> need attention</small>
    </div>

    <div class="mfdash-stat">
        <span class="mfdash-stat-label">Products</span>
        <strong class="mfdash-stat-value"><?php echo esc_html( $total_products ); ?></strong>
    </div>

    <div class="mfdash-stat">
        <span class="mfdash-stat-label">Customers</span>
        <strong class="mfdash-stat-value"><?php echo esc_html( $customer_count ); ?></strong>
    </div>

</div>

<div class="mfdash-head">
    <h2>Recent Orders</h2>
    <a class="mfdash-link" href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'orders' ) ); ?>">View all</a>
</div>

<?php if ( $recent_orders ) : ?>
    <div class="mfdash-table-wrap">
        <table class="mfdash-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $recent_orders as $order ) : ?>
                    <tr>
                        <td>#<?php echo esc_html( $order->get_order_number() ); ?></td>
                        <td><?php echo esc_html( trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() ) ?: 'Guest' ); ?></td>
                        <td><?php echo esc_html( $order->get_date_created() ? $order->get_date_created()->date_i18n( 'd M Y' ) : '' ); ?></td>
                        <td>
                            <span class="mfdash-badge mfdash-badge--<?php echo esc_attr( $order->get_status() ); ?>">
                                <?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>
                            </span>
                        </td>
                        <td><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php else : ?>
    <p>No orders yet.</p>
<?php endif; ?>