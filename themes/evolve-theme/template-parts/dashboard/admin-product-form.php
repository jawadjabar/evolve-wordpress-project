<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! mfdash_is_admin_user() ) return;

$product_id = isset( $_GET['product_id'] ) ? absint( $_GET['product_id'] ) : 0;
$product    = $product_id ? wc_get_product( $product_id ) : false;

// Editing a product that does not exist, or is not a simple product
if ( $product_id && ( ! $product || ! $product->is_type( 'simple' ) ) ) {
    echo '<div class="mfdash-notice is-error">That product could not be found, or it is not a simple product.</div>';
    echo '<a class="mfdash-btn mfdash-btn--outline" href="' . esc_url( mfdash_tab_url( 'admindashboard', 'products' ) ) . '">Back to Products</a>';
    return;
}

// Current values (empty when adding)
$v_name    = $product ? $product->get_name() : '';
$v_regular = $product ? $product->get_regular_price( 'edit' ) : '';
$v_sale    = $product ? $product->get_sale_price( 'edit' ) : '';
$v_desc    = $product ? $product->get_description( 'edit' ) : '';
$v_short   = $product ? $product->get_short_description( 'edit' ) : '';
$v_status  = $product ? $product->get_status() : 'publish';
$v_stock   = ( $product && $product->managing_stock() ) ? $product->get_stock_quantity() : '';
$v_sstatus = $product ? $product->get_stock_status() : 'instock';
$v_cats    = $product ? $product->get_category_ids() : [];
$v_cat     = $v_cats ? (int) $v_cats[0] : 0;

$categories = get_terms( [
    'taxonomy'   => 'product_cat',
    'hide_empty' => false,
] );
?>

<div class="mfdash-head">
    <h1><?php echo $product ? 'Edit Product' : 'Add Product'; ?></h1>
    <a class="mfdash-link" href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'products' ) ); ?>">← Back to Products</a>
</div>

<?php mfdash_notice(); ?>

<form class="mfdash-form" method="post" enctype="multipart/form-data"
      action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

    <input type="hidden" name="action" value="mfdash_save_product">
    <input type="hidden" name="product_id" value="<?php echo esc_attr( $product_id ); ?>">
    <input type="hidden" name="mfdash_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mfdash_save_product_' . $product_id ) ); ?>">

    <div class="mfdash-grid">

        <div class="mfdash-field is-full">
            <label for="name">Product Name</label>
            <input type="text" id="name" name="name" value="<?php echo esc_attr( $v_name ); ?>" required>
        </div>

        <div class="mfdash-field">
            <label for="regular_price">Regular Price</label>
            <input type="number" id="regular_price" name="regular_price" step="0.01" min="0"
                   value="<?php echo esc_attr( $v_regular ); ?>" required>
        </div>

        <div class="mfdash-field">
            <label for="sale_price">Sale Price (optional)</label>
            <input type="number" id="sale_price" name="sale_price" step="0.01" min="0"
                   value="<?php echo esc_attr( $v_sale ); ?>">
            <small>Must be lower than the regular price.</small>
        </div>

        <div class="mfdash-field">
            <label for="category">Category</label>
            <select id="category" name="category">
                <option value="0">No category</option>
                <?php if ( ! is_wp_error( $categories ) ) : ?>
                    <?php foreach ( $categories as $cat ) : ?>
                        <option value="<?php echo esc_attr( $cat->term_id ); ?>" <?php selected( $v_cat, $cat->term_id ); ?>>
                            <?php echo esc_html( $cat->name ); ?>
                        </option>
                    <?php endforeach; ?>
                <?php endif; ?>
            </select>
        </div>

        <div class="mfdash-field">
            <label for="status">Status</label>
            <select id="status" name="status">
                <option value="publish" <?php selected( $v_status, 'publish' ); ?>>Published</option>
                <option value="draft"   <?php selected( $v_status, 'draft' ); ?>>Draft (hidden)</option>
            </select>
        </div>

        <div class="mfdash-field">
            <label for="stock_quantity">Stock Quantity</label>
            <input type="number" id="stock_quantity" name="stock_quantity" min="0" step="1"
                   value="<?php echo esc_attr( $v_stock ); ?>">
            <small>Leave empty if you do not want to count stock.</small>
        </div>

        <div class="mfdash-field">
            <label for="stock_status">Stock Status</label>
            <select id="stock_status" name="stock_status">
                <option value="instock"    <?php selected( $v_sstatus, 'instock' ); ?>>In stock</option>
                <option value="outofstock" <?php selected( $v_sstatus, 'outofstock' ); ?>>Out of stock</option>
            </select>
            <small>Only used when the stock quantity is empty.</small>
        </div>

        <div class="mfdash-field is-full">
            <label for="short_description">Short Description</label>
            <textarea id="short_description" name="short_description" rows="3"><?php echo esc_textarea( $v_short ); ?></textarea>
        </div>

        <div class="mfdash-field is-full">
            <label for="description">Full Description</label>
            <textarea id="description" name="description" rows="7"><?php echo esc_textarea( $v_desc ); ?></textarea>
        </div>

        <div class="mfdash-field is-full">
            <label for="image">Product Image</label>
            <?php if ( $product && $product->get_image_id() ) : ?>
                <?php echo wp_get_attachment_image( $product->get_image_id(), 'thumbnail', false, [ 'class' => 'mfdash-img-preview' ] ); ?>
            <?php endif; ?>
            <input type="file" id="image" name="image" accept="image/jpeg,image/png,image/webp">
            <small><?php echo $product ? 'Choose a file only if you want to replace the current image.' : 'JPG, PNG or WebP.'; ?></small>
        </div>

    </div>

    <div class="mfdash-form-actions">
        <button type="submit" class="mfdash-btn"><?php echo $product ? 'Update Product' : 'Create Product'; ?></button>
        <a class="mfdash-btn mfdash-btn--outline" href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', 'products' ) ); ?>">Cancel</a>
    </div>

</form>