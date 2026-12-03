<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! is_user_logged_in() || mfdash_is_admin_user() ) return;

$user_id = get_current_user_id();
$paged   = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;

// Only this customer's orders
$result = wc_get_orders( [
    'customer_id' => $user_id,
    'limit'       => 10,
    'paged'       => $paged,
    'paginate'    => true,
    'orderby'     => 'date',
    'order'       => 'DESC',
] );

$orders    = $result->orders;
$max_pages = (int) $result->max_num_pages;

$shop_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' );
?>

<div class="mfdash-head">
    <h1>My Orders</h1>
</div>

<?php mfdash_notice(); ?>

<?php if ( $orders ) : ?>

    <div class="mfdash-table-wrap">
        <table class="mfdash-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Date</th>
                    <th>Items</th>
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
                        <td><?php echo esc_html( $order->get_item_count() ); ?></td>
                        <td>
                            <span class="mfdash-badge mfdash-badge--<?php echo esc_attr( $order->get_status() ); ?>">
                                <?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>
                            </span>
                        </td>
                        <td><?php echo wp_kses_post( $order->get_formatted_order_total() ); ?></td>
                        <td>
                            <div class="mfdash-actions">
                                <a href="<?php echo esc_url( mfdash_tab_url( 'customerdashboard', 'order-view', [ 'order_id' => $order->get_id() ] ) ); ?>">View</a>
                            </div>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>

    <?php if ( $max_pages > 1 ) : ?>
        <div class="mfdash-pagination">
            <?php
            echo wp_kses_post( paginate_links( [
                'base'      => mfdash_tab_url( 'customerdashboard', 'orders' ) . '&paged=%#%',
                'format'    => '',
                'current'   => $paged,
                'total'     => $max_pages,
                'prev_text' => '←',
                'next_text' => '→',
            ] ) );
            ?>
        </div>
    <?php endif; ?>

<?php else : ?>

    <div class="mfdash-empty">
        You have not placed any orders yet.
        <br><br>
        <a class="mfdash-btn" href="<?php echo esc_url( $shop_url ); ?>">Start Shopping</a>
    </div>

<?php endif; ?>