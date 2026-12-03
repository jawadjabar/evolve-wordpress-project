<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! mfdash_is_admin_user() ) return;

$order_id = isset( $_GET['order_id'] ) ? absint( $_GET['order_id'] ) : 0;
$order    = $order_id ? wc_get_order( $order_id ) : false;

if ( ! $order instanceof WC_Order ) {
    echo '<div class="mfdash-notice is-error">That order could not be found.</div>';
    echo '<a class="mfdash-btn mfdash-btn--outline" href="' . esc_url( mfdash_tab_url( 'admindashboard', 'orders' ) ) . '">Back to Orders</a>';
    return;
}

$statuses = [];
foreach ( wc_get_order_statuses() as $key => $label ) {
    $statuses[ str_replace( 'wc-', '', $key ) ] = $label;
}
?>

<div class="mfdash-head">
    <h1>Order #<?php echo esc_html( $order->get_order_number() ); ?></h1>
    <a class="mfdash-link" href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'orders' ) ); ?>">← Back to Orders</a>
</div>

<?php mfdash_notice(); ?>

<p>
    Placed on <?php echo esc_html( $order->get_date_created() ? $order->get_date_created()->date_i18n( 'd M Y, H:i' ) : '' ); ?>
    &middot;
    <span class="mfdash-badge mfdash-badge--<?php echo esc_attr( $order->get_status() ); ?>">
        <?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>
    </span>
</p>

<!-- Change status -->
<div class="mfdash-box">
    <h3>Change Status</h3>

    <form class="mfdash-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">
        <input type="hidden" name="action" value="mfdash_update_order_status">
        <input type="hidden" name="order_id" value="<?php echo esc_attr( $order->get_id() ); ?>">
        <input type="hidden" name="mfdash_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mfdash_order_status_' . $order->get_id() ) ); ?>">

        <div class="mfdash-field">
            <label for="status">Order Status</label>
            <select id="status" name="status">
                <?php foreach ( $statuses as $key => $label ) : ?>
                    <option value="<?php echo esc_attr( $key ); ?>" <?php selected( $order->get_status(), $key ); ?>>
                        <?php echo esc_html( $label ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <button type="submit" class="mfdash-btn">Update Status</button>
    </form>
</div>

<!-- Items -->
<h2>Items</h2>

<div class="mfdash-table-wrap">
    <table class="mfdash-table">
        <thead>
            <tr>
                <th>Product</th>
                <th>Qty</th>
                <th>Total</th>
            </tr>
        </thead>
        <tbody>
            <?php foreach ( $order->get_items() as $item ) : ?>
                <tr>
                    <td><?php echo esc_html( $item->get_name() ); ?></td>
                    <td><?php echo esc_html( $item->get_quantity() ); ?></td>
                    <td><?php echo wp_kses_post( $order->get_formatted_line_subtotal( $item ) ); ?></td>
                </tr>
            <?php endforeach; ?>
        </tbody>
        <tfoot>
            <?php foreach ( $order->get_order_item_totals() as $total ) : ?>
                <tr>
                    <th colspan="2"><?php echo esc_html( wp_strip_all_tags( $total['label'] ) ); ?></th>
                    <td><?php echo wp_kses_post( $total['value'] ); ?></td>
                </tr>
            <?php endforeach; ?>
        </tfoot>
    </table>
</div>

<!-- Customer details -->
<div class="mfdash-grid">

    <div class="mfdash-box">
        <h3>Billing Details</h3>
        <p><?php echo wp_kses_post( $order->get_formatted_billing_address() ?: 'No billing address.' ); ?></p>
        <?php if ( $order->get_billing_email() ) : ?>
            <p><?php echo esc_html( $order->get_billing_email() ); ?></p>
        <?php endif; ?>
        <?php if ( $order->get_billing_phone() ) : ?>
            <p><?php echo esc_html( $order->get_billing_phone() ); ?></p>
        <?php endif; ?>
    </div>

    <div class="mfdash-box">
        <h3>Shipping Address</h3>
        <p><?php echo wp_kses_post( $order->get_formatted_shipping_address() ?: 'No shipping address.' ); ?></p>
        <h3>Payment</h3>
        <p><?php echo esc_html( $order->get_payment_method_title() ?: '—' ); ?></p>
    </div>

</div>

<?php if ( $order->get_customer_note() ) : ?>
    <div class="mfdash-box">
        <h3>Customer Note</h3>
        <p><?php echo esc_html( $order->get_customer_note() ); ?></p>
    </div>
<?php endif; ?>