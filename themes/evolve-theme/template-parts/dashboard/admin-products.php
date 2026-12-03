<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! mfdash_is_admin_user() ) return;

$paged = isset( $_GET['paged'] ) ? max( 1, absint( $_GET['paged'] ) ) : 1;

$result = wc_get_products( [
    'status'   => [ 'publish', 'draft', 'private' ],
    'limit'    => 10,
    'page'     => $paged,
    'paginate' => true,
    'orderby'  => 'date',
    'order'    => 'DESC',
] );

$products  = $result->products;
$max_pages = (int) $result->max_num_pages;
?>

<div class="mfdash-head">
    <h1>Products</h1>
    <a class="mfdash-btn" href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'product-form' ) ); ?>">Add Product</a>
</div>

<?php mfdash_notice(); ?>

<?php if ( $products ) : ?>

    <div class="mfdash-table-wrap">
        <table class="mfdash-table">
            <thead>
                <tr>
                    <th>Image</th>
                    <th>Name</th>
                    <th>Price</th>
                    <th>Stock</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ( $products as $product ) :
                    $id     = $product->get_id();
                    $status = $product->get_status();
                    ?>
                    <tr>
                        <td><?php echo wp_kses_post( $product->get_image( 'thumbnail' ) ); ?></td>

                        <td><?php echo esc_html( $product->get_name() ); ?></td>

                        <td><?php echo wp_kses_post( $product->get_price_html() ?: '—' ); ?></td>

                        <td>
                            <?php
                            if ( $product->managing_stock() ) {
                                echo esc_html( (int) $product->get_stock_quantity() . ' in stock' );
                            } else {
                                echo esc_html( $product->is_in_stock() ? 'In stock' : 'Out of stock' );
                            }
                            ?>
                        </td>

                        <td>
                            <span class="mfdash-badge mfdash-badge--<?php echo esc_attr( $status ); ?>">
                                <?php echo esc_html( 'publish' === $status ? 'Published' : ucfirst( $status ) ); ?>
                            </span>
                        </td>

                        <td>
                            <div class="mfdash-actions">

                                <a href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'product-form', [ 'product_id' => $id ] ) ); ?>">Edit</a>

                                <form method="post"
                                      action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>"
                                      onsubmit="return confirm('Move this product to the trash?');">
                                    <input type="hidden" name="action" value="mfdash_delete_product">
                                    <input type="hidden" name="product_id" value="<?php echo esc_attr( $id ); ?>">
                                    <input type="hidden" name="mfdash_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mfdash_delete_product_' . $id ) ); ?>">
                                    <button type="submit" class="is-danger">Delete</button>
                                </form>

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
                'base'      => mfdash_tab_url( 'admindashboard', 'products' ) . '&paged=%#%',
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

    <div class="mfdash-empty">No products yet. Click <strong>Add Product</strong> to create your first one.</div>

<?php endif; ?>