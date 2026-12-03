<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! mfdash_is_admin_user() ) return;

$paged = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;

// Status filter (all statuses WooCommerce knows about)
$statuses = [];
foreach ( wc_get_order_statuses() as $key => $label ) {
    $statuses[ str_replace( 'wc-', '', $key ) ] = $label;
}

$filter = isset( $_GET['status'] ) ? sanitize_key( wp_unslash( $_GET['status'] ) ) : '';
if ( $filter && ! isset( $statuses[ $filter ] ) ) {
    $filter = '';
}

$result = wc_get_orders( [
    'status'   => $filter ? [ $filter ] : array_keys( $statuses ),
    'limit'    => 10,
    'paged'    => $paged,
    'paginate' => true,
    'orderby'  => 'date',
    'order'    => 'DESC',
] );

$orders    = $result->orders;
$max_pages = (int) $result->max_num_pages;
?>

<div class="mfdash-head">
    <h1>Orders</h1>
</div>

<?php mfdash_notice(); ?>

<div class="mfdash-filters">
    <a href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'orders' ) ); ?>"
       class="<?php echo '' === $filter ? 'is-active' : ''; ?>">All</a>

    <?php foreach ( $statuses as $key => $label ) : ?>
        <a href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'orders', [ 'status' => $key ] ) ); ?>"
           class="<?php echo $key === $filter ? 'is-active' : ''; ?>">
            <?php echo esc_html( $label ); ?>
        </a>
    <?php endforeach; ?>
</div>

<?php if ( $orders ) : ?>

    <div class="mfdash-table-wrap">
        <table class="mfdash-table">
            <thead>
                <tr>
                    <th>Order</th>
                    <th>Customer</th>
                    <th>Date</th>
                    <th>Items</th>
                    <th>Status</th>
                    <th>Total</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $orders as $order ) :
                    if ( ! $order instanceof WC_Order ) continue;

                    $customer_name = trim( $order->get_billing_first_name() . ' ' . $order->get_billing_last_name() );
                    ?>
                    <tr>
                        <td>#<?php echo esc_html( $order->get_order_number() ); ?></td>
                        <td><?php echo esc_html( $customer_name ?: 'Guest' ); ?></td>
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
                                <a href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'order-view', [ 'order_id' => $order->get_id() ] ) ); ?>">View</a>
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
            $base_args = $filter ? [ 'status' => $filter ] : [];

            echo wp_kses_post( paginate_links( [
                'base'      => mfdash_tab_url( 'admindashboard', 'orders', $base_args ) . '&paged=%#%',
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

    <div class="mfdash-empty">No orders found.</div>

<?php endif; ?>