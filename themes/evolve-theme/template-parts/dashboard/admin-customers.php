<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! mfdash_is_admin_user() ) return;

$paged  = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;
$search = isset( $_GET['s'] ) ? sanitize_text_field( wp_unslash( $_GET['s'] ) ) : '';

$args = [
    'role'        => 'customer',
    'number'      => 10,
    'paged'       => $paged,
    'orderby'     => 'registered',
    'order'       => 'DESC',
    'count_total' => true,
];

if ( '' !== $search ) {
    $args['search']         = '*' . $search . '*';
    $args['search_columns'] = [ 'user_login', 'user_email', 'display_name' ];
}

$query     = new WP_User_Query( $args );
$customers = $query->get_results();
$max_pages = (int) ceil( $query->get_total() / 10 );
?>

<div class="mfdash-head">
    <h1>Customers</h1>
</div>

<?php mfdash_notice(); ?>

<form class="mfdash-form mfdash-search" method="get" action="<?php echo esc_url( home_url( '/admindashboard/' ) ); ?>">
    <input type="hidden" name="tab" value="customers">
    <input type="text" name="s" value="<?php echo esc_attr( $search ); ?>" placeholder="Search by name or email">
    <button type="submit" class="mfdash-btn">Search</button>
    <?php if ( '' !== $search ) : ?>
        <a class="mfdash-btn mfdash-btn--outline" href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'customers' ) ); ?>">Clear</a>
    <?php endif; ?>
</form>

<?php if ( $customers ) : ?>

    <div class="mfdash-table-wrap">
        <table class="mfdash-table">
            <thead>
                <tr>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Phone</th>
                    <th>Joined</th>
                    <th>Orders</th>
                    <th>Total Spent</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $customers as $customer ) :
                    $phone = get_user_meta( $customer->ID, 'billing_phone', true );
                    if ( ! $phone ) {
                        $phone = get_user_meta( $customer->ID, 'phone', true );
                    }
                    ?>
                    <tr>
                        <td><?php echo esc_html( $customer->display_name ); ?></td>
                        <td><?php echo esc_html( $customer->user_email ); ?></td>
                        <td><?php echo esc_html( $phone ?: '—' ); ?></td>
                        <td><?php echo esc_html( mysql2date( 'd M Y', $customer->user_registered ) ); ?></td>
                        <td><?php echo esc_html( wc_get_customer_order_count( $customer->ID ) ); ?></td>
                        <td><?php echo wp_kses_post( wc_price( wc_get_customer_total_spent( $customer->ID ) ) ); ?></td>
                        <td>
                            <div class="mfdash-actions">
                                <a href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'customer-view', [ 'customer_id' => $customer->ID ] ) ); ?>">View</a>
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
            $base_args = '' !== $search ? [ 's' => $search ] : [];

            echo wp_kses_post( paginate_links( [
                'base'      => mfdash_tab_url( 'admindashboard', 'customers', $base_args ) . '&paged=%#%',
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
        <?php echo '' !== $search ? 'No customers match your search.' : 'No customers yet.'; ?>
    </div>

<?php endif; ?>