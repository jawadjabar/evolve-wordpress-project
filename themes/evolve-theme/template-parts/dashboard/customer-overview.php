<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! is_user_logged_in() || mfdash_is_admin_user() ) return; // safety check

$user    = wp_get_current_user();
$user_id = $user->ID;

$first_name = $user->first_name ?: $user->display_name;

// Numbers (this customer only)
$order_count = wc_get_customer_order_count( $user_id );
$total_spent = wc_get_customer_total_spent( $user_id );

$open_orders = count( wc_get_orders( [
    'customer_id' => $user_id,
    'status'      => [ 'pending', 'on-hold', 'processing' ],
    'limit'       => -1,
    'return'      => 'ids',
] ) );

// Latest 3 orders (this customer only)
$recent_orders = wc_get_orders( [
    'customer_id' => $user_id,
    'limit'       => 3,
    'orderby'     => 'date',
    'order'       => 'DESC',
] );

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>

<h1>Hello, <?php echo esc_html( $first_name ); ?></h1>
<p>Welcome to your account. Here you can see your orders and update your details.</p>

<?php mfdash_notice(); ?>

<div class="mfdash-stats">

    <div class="mfdash-stat">
        <span class="mfdash-stat-label">Orders</span>
        <strong class="mfdash-stat-value"><?php echo esc_html( $order_count ); ?></strong>
    </div>

    <div class="mfdash-stat">
        <span class="mfdash-stat-label">Total Spent</span>
        <strong class="mfdash-stat-value"><?php echo wp_kses_post( wc_price( $total_spent ) ); ?></strong>
    </div>

    <div class="mfdash-stat">
        <span class="mfdash-stat-label">Open Orders</span>
        <strong class="mfdash-stat-value"><?php echo esc_html( $open_orders ); ?></strong>
        <small>Waiting or being prepared</small>
    </div>

</div>

<div class="mfdash-head">
    <h2>Recent Orders</h2>
    <?php if ( $recent_orders ) : ?>
        <a class="mfdash-link" href="<?php echo esc_url( mfdash_tab_url( 'customerdashboard', 'orders' ) ); ?>">View all</a>
    <?php endif; ?>
</div>

<?php if ( $recent_orders ) : ?>

    <div class="mfdash-table-wrap">
        <table class="mfdash-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Status</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $recent_orders as $order ) :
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
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

<?php else : ?>

    <div class="mfdash-empty">
        You have not placed any orders yet.
        <br><br>
        <a class="mfdash-btn" href="<?php echo esc_url( $shop_url ); ?>">Start Shopping</a>
    </div>

<?php endif; ?>

<div class="mfdash-form-actions">
    <a class="mfdash-btn" href="<?php echo esc_url( mfdash_tab_url( 'customerdashboard', 'details' ) ); ?>">My Details</a>
    <a class="mfdash-btn mfdash-btn--outline" href="<?php echo esc_url( mfdash_tab_url( 'customerdashboard', 'orders' ) ); ?>">My Orders</a>
    <a class="mfdash-btn mfdash-btn--outline" href="<?php echo esc_url( $shop_url ); ?>">Continue Shopping</a>
</div>