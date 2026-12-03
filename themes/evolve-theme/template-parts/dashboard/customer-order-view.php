<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! is_user_logged_in() || mfdash_is_admin_user() ) return;

$order_id = isset( $_GET['order_id'] ) ? absint( $_GET['order_id'] ) : 0;
$order    = $order_id ? wc_get_order( $order_id ) : false;

// Security: the order must exist AND belong to the logged-in customer.
// Both cases show the same message, so nobody can find out which order IDs exist.
if ( ! $order instanceof WC_Order || (int) $order->get_customer_id() !== get_current_user_id() ) {
    echo '<div class="mfdash-notice is-error">That order could not be found.</div>';
    echo '<a class="mfdash-btn mfdash-btn--outline" href="' . esc_url( mfdash_tab_url( 'customerdashboard', 'orders' ) ) . '">Back to My Orders</a>';
    return;
}
?>

<div class="mfdash-head">
    <h1>Order #<?php echo esc_html( $order->get_order_number() ); ?></h1>
    <a class="mfdash-link" href="<?php echo esc_url( mfdash_tab_url( 'customerdashboard', 'orders' ) ); ?>">← Back to My Orders</a>
</div>

<?php mfdash_notice(); ?>

<p>
    Placed on <?php echo esc_html( $order->get_date_created() ? $order->get_date_created()->date_i18n( 'd M Y, H:i' ) : '' ); ?>
    &middot;
    <span class="mfdash-badge mfdash-badge--<?php echo esc_attr( $order->get_status() ); ?>">
        <?php echo esc_html( wc_get_order_status_name( $order->get_status() ) ); ?>
    </span>
</p>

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

<!-- Addresses -->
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
        <h3>Your Note</h3>
        <p><?php echo esc_html( $order->get_customer_note() ); ?></p>
    </div>
<?php endif; ?>