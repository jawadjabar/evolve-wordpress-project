<?php
if ( ! defined( 'ABSPATH' ) ) exit;


function mfdash_is_admin_user( $user = null ) {
    $user = ( $user instanceof WP_User ) ? $user : wp_get_current_user();
    return $user->exists() && user_can( $user, 'manage_options' );
}

// Used by ap_redirect_dashboard() in auth.php
function mfdash_home_url( $user = null ) {
    return home_url( mfdash_is_admin_user( $user ) ? '/admindashboard/' : '/customerdashboard/' );
}

function mfdash_tab_url( $page, $tab, $args = [] ) {
    return add_query_arg( array_merge( [ 'tab' => $tab ], $args ), home_url( '/' . $page . '/' ) );
}

function mfdash_current_tab( $allowed, $default ) {
    $tab = isset( $_GET['tab'] ) ? sanitize_key( wp_unslash( $_GET['tab'] ) ) : $default;
    return in_array( $tab, $allowed, true ) ? $tab : $default;
}

// Used by ap_handle_register() in auth.php
function mfdash_fill_billing_details( $user_id, $phone ) {
    $user = get_userdata( $user_id );
    if ( ! $user ) return;

    update_user_meta( $user_id, 'billing_first_name', $user->first_name );
    update_user_meta( $user_id, 'billing_last_name',  $user->last_name );
    update_user_meta( $user_id, 'billing_email',      $user->user_email );
    update_user_meta( $user_id, 'billing_phone',      $phone );
}

/* ---------- Access guards ---------- */

add_action( 'template_redirect', function () {

    if ( is_page( 'admindashboard' ) ) {
        if ( ! is_user_logged_in() ) {
            ap_redirect( 'login' );
        }
        if ( ! mfdash_is_admin_user() ) {
            wp_safe_redirect( home_url( '/customerdashboard/' ) );
            exit;
        }
    }

    if ( is_page( 'customerdashboard' ) ) {
        if ( ! is_user_logged_in() ) {
            ap_redirect( 'login' );
        }
        if ( mfdash_is_admin_user() ) {
            wp_safe_redirect( home_url( '/admindashboard/' ) );
            exit;
        }
    }
} );

/* ---------- Dashboard CSS ---------- */

add_action( 'wp_enqueue_scripts', function () {

    if ( ! is_page( [ 'admindashboard', 'customerdashboard' ] ) ) return;

    $file = get_template_directory() . '/assets/css/dashboard.css';

    wp_enqueue_style(
        'evolve-dashboard',
        get_template_directory_uri() . '/assets/css/dashboard.css',
        [ 'evolve-main' ],
        file_exists( $file ) ? filemtime( $file ) : null
    );
} );

/* ---------- One "Dashboard" menu link for every role ---------- */

add_filter( 'wp_nav_menu_objects', function ( $items ) {

    foreach ( $items as $item ) {

        if ( '#dashboard' !== $item->url ) {
            continue;
        }

        if ( is_user_logged_in() ) {
            // Admin goes to /admindashboard/, customer to /customerdashboard/
            $item->url   = mfdash_home_url();
            $item->title = 'Dashboard';
        } else {
            // Visitors see Login instead
            $item->url   = home_url( '/login/' );
            $item->title = 'Login';
        }
    }

    return $items;
} );

/* ---------- Dashboard messages (shared by all admin tabs) ---------- */

function mfdash_notice() {

    $messages = [
        'deleted'   => [ 'Product moved to the trash.', 'success' ],
        'saved'     => [ 'Saved successfully.',          'success' ],
        'not_found' => [ 'That item could not be found.', 'error' ],
        'security'  => [ 'Security check failed. Please try again.', 'error' ],
        'denied'    => [ 'You are not allowed to do that.', 'error' ],
        'product_invalid' => [ 'Please enter a product name and a valid price.', 'error' ],
        'image_failed'    => [ 'The image could not be uploaded. Use a JPG, PNG or WebP file.', 'error' ],
         'status_updated' => [ 'Order status updated.', 'success' ],
        'status_invalid' => [ 'That order status is not valid.', 'error' ],
        'settings_invalid' => [
    'Please check your settings: enter a valid store name and email, a valid phone number, a purchase limit between 1 and 1000, and a reset time between 1 and 8760 hours.',
    'error'
],
         'details_invalid'  => [ 'Please check the form: name, a valid email and a valid phone number are required.', 'error' ],
        'email_taken'      => [ 'That email address is already used by another account.', 'error' ],
        'password_wrong'   => [ 'Your current password is incorrect.', 'error' ],
        'password_short'   => [ 'The new password must be at least 8 characters.', 'error' ],
        'password_mismatch' => [ 'The new passwords do not match.', 'error' ],
        'password_changed' => [ 'Your details and password were updated.', 'success' ],
    ];

    $key = isset( $_GET['msg'] ) ? sanitize_key( wp_unslash( $_GET['msg'] ) ) : '';

    if ( $key && isset( $messages[ $key ] ) ) {
        $class = 'error' === $messages[ $key ][1] ? ' is-error' : '';
        echo '<div class="mfdash-notice' . esc_attr( $class ) . '">' . esc_html( $messages[ $key ][0] ) . '</div>';
    }
}

function mfdash_admin_redirect( $tab, $msg = '', $args = [] ) {

    $url = mfdash_tab_url( 'admindashboard', $tab, $args );

    if ( $msg ) {
        $url = add_query_arg( 'msg', $msg, $url );
    }

    wp_safe_redirect( $url );
    exit;
}


add_action( 'admin_post_mfdash_delete_product', 'mfdash_handle_delete_product' );

function mfdash_handle_delete_product() {

    if ( ! mfdash_is_admin_user() ) {
        mfdash_admin_redirect( 'products', 'denied' );
    }

    $product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
    $nonce      = isset( $_POST['mfdash_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['mfdash_nonce'] ) ) : '';

    if ( ! $product_id || ! wp_verify_nonce( $nonce, 'mfdash_delete_product_' . $product_id ) ) {
        mfdash_admin_redirect( 'products', 'security' );
    }

    $product = wc_get_product( $product_id );

    if ( ! $product ) {
        mfdash_admin_redirect( 'products', 'not_found' );
    }

    $product->delete( false ); // false = move to trash (recoverable)

    mfdash_admin_redirect( 'products', 'deleted' );
}


add_action( 'admin_post_mfdash_save_product', 'mfdash_handle_save_product' );

function mfdash_handle_save_product() {

    if ( ! mfdash_is_admin_user() ) {
        mfdash_admin_redirect( 'products', 'denied' );
    }

    $product_id = isset( $_POST['product_id'] ) ? absint( $_POST['product_id'] ) : 0;
    $nonce      = isset( $_POST['mfdash_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['mfdash_nonce'] ) ) : '';

    if ( ! wp_verify_nonce( $nonce, 'mfdash_save_product_' . $product_id ) ) {
        mfdash_admin_redirect( 'products', 'security' );
    }

    // Where to go back to if something is wrong
    $back_args = $product_id ? [ 'product_id' => $product_id ] : [];

    // Load the product (edit) or start a new one (add)
    $product = $product_id ? wc_get_product( $product_id ) : new WC_Product_Simple();

    if ( ! $product || ! $product->is_type( 'simple' ) ) {
        mfdash_admin_redirect( 'products', 'not_found' );
    }

    /* ----- Read and clean the fields ----- */

    $name = sanitize_text_field( wp_unslash( $_POST['name'] ?? '' ) );

    $regular = wc_format_decimal( sanitize_text_field( wp_unslash( $_POST['regular_price'] ?? '' ) ) );
    $sale    = wc_format_decimal( sanitize_text_field( wp_unslash( $_POST['sale_price'] ?? '' ) ) );

    if ( '' === $name || '' === $regular || ! is_numeric( $regular ) || $regular < 0 ) {
        $back_args['msg'] = 'product_invalid';
        wp_safe_redirect( mfdash_tab_url( 'admindashboard', 'product-form', $back_args ) );
        exit;
    }

    // A sale price must be a number below the regular price, otherwise ignore it.
    if ( '' === $sale || ! is_numeric( $sale ) || (float) $sale >= (float) $regular ) {
        $sale = '';
    }

    $description       = wp_kses_post( wp_unslash( $_POST['description'] ?? '' ) );
    $short_description = wp_kses_post( wp_unslash( $_POST['short_description'] ?? '' ) );

    $status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : 'draft';
    $status = in_array( $status, [ 'publish', 'draft' ], true ) ? $status : 'draft';

    $category_id = isset( $_POST['category'] ) ? absint( $_POST['category'] ) : 0;

    $stock_raw    = trim( sanitize_text_field( wp_unslash( $_POST['stock_quantity'] ?? '' ) ) );
    $stock_status = isset( $_POST['stock_status'] ) ? sanitize_key( wp_unslash( $_POST['stock_status'] ) ) : 'instock';
    $stock_status = in_array( $stock_status, [ 'instock', 'outofstock' ], true ) ? $stock_status : 'instock';

    /* ----- Save on the product ----- */

    $product->set_name( $name );
    $product->set_status( $status );
    $product->set_description( $description );
    $product->set_short_description( $short_description );
    $product->set_regular_price( $regular );
    $product->set_sale_price( $sale );

    if ( '' !== $stock_raw && is_numeric( $stock_raw ) ) {
        $product->set_manage_stock( true );
        $product->set_stock_quantity( absint( $stock_raw ) );
    } else {
        $product->set_manage_stock( false );
        $product->set_stock_status( $stock_status );
    }

    if ( $category_id && term_exists( $category_id, 'product_cat' ) ) {
        $product->set_category_ids( [ $category_id ] );
    } else {
        $product->set_category_ids( [] );
    }

    /* ----- Image upload (optional) ----- */

    if ( ! empty( $_FILES['image']['name'] ) ) {

        require_once ABSPATH . 'wp-admin/includes/file.php';
        require_once ABSPATH . 'wp-admin/includes/image.php';
        require_once ABSPATH . 'wp-admin/includes/media.php';

        $attachment_id = media_handle_upload( 'image', 0 );

        if ( is_wp_error( $attachment_id ) || ! wp_attachment_is_image( $attachment_id ) ) {

            if ( ! is_wp_error( $attachment_id ) ) {
                wp_delete_attachment( $attachment_id, true ); // not a real image
            }

            $back_args['msg'] = 'image_failed';
            wp_safe_redirect( mfdash_tab_url( 'admindashboard', 'product-form', $back_args ) );
            exit;
        }

        $product->set_image_id( $attachment_id );
    }

    $product->save();

    mfdash_admin_redirect( 'products', 'saved' );
}

/* ---------- Change order status ---------- */

add_action( 'admin_post_mfdash_update_order_status', 'mfdash_handle_update_order_status' );

function mfdash_handle_update_order_status() {

    if ( ! mfdash_is_admin_user() ) {
        mfdash_admin_redirect( 'orders', 'denied' );
    }

    $order_id = isset( $_POST['order_id'] ) ? absint( $_POST['order_id'] ) : 0;
    $nonce    = isset( $_POST['mfdash_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['mfdash_nonce'] ) ) : '';

    if ( ! $order_id || ! wp_verify_nonce( $nonce, 'mfdash_order_status_' . $order_id ) ) {
        mfdash_admin_redirect( 'orders', 'security' );
    }

    $order = wc_get_order( $order_id );

    // wc_get_order() can also return a refund object, which we do not want here.
    if ( ! $order instanceof WC_Order ) {
        mfdash_admin_redirect( 'orders', 'not_found' );
    }

    $new_status = isset( $_POST['status'] ) ? sanitize_key( wp_unslash( $_POST['status'] ) ) : '';

    // WooCommerce lists statuses as "wc-processing"; we use "processing".
    $valid = array_map( function ( $key ) {
        return str_replace( 'wc-', '', $key );
    }, array_keys( wc_get_order_statuses() ) );

    if ( ! in_array( $new_status, $valid, true ) ) {
        mfdash_admin_redirect( 'order-view', 'status_invalid', [ 'order_id' => $order_id ] );
    }

    if ( $order->get_status() !== $new_status ) {
        $order->update_status( $new_status, 'Status changed from the custom dashboard.' );
    }

    mfdash_admin_redirect( 'order-view', 'status_updated', [ 'order_id' => $order_id ] );
}

/* ---------- Store settings ---------- */

add_action( 'admin_post_mfdash_save_settings', 'mfdash_handle_save_settings' );

function mfdash_handle_save_settings() {

    if ( ! mfdash_is_admin_user() ) {
        mfdash_admin_redirect( 'settings', 'denied' );
    }

    $nonce = isset( $_POST['mfdash_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['mfdash_nonce'] ) ) : '';

    if ( ! wp_verify_nonce( $nonce, 'mfdash_save_settings' ) ) {
        mfdash_admin_redirect( 'settings', 'security' );
    }

    /* ----- Read and clean ----- */

    $name      = sanitize_text_field( wp_unslash( $_POST['store_name'] ?? '' ) );
    $address_1 = sanitize_text_field( wp_unslash( $_POST['address_1'] ?? '' ) );
    $address_2 = sanitize_text_field( wp_unslash( $_POST['address_2'] ?? '' ) );
    $city      = sanitize_text_field( wp_unslash( $_POST['city'] ?? '' ) );
    $postcode  = sanitize_text_field( wp_unslash( $_POST['postcode'] ?? '' ) );
    $country   = strtoupper( sanitize_text_field( wp_unslash( $_POST['country'] ?? '' ) ) );
    $phone     = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );
    $email     = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );

$purchase_limit = isset( $_POST['purchase_limit'] )
    ? absint( wp_unslash( $_POST['purchase_limit'] ) )
    : 0;

$reset_hours = isset( $_POST['reset_hours'] )
    ? absint( wp_unslash( $_POST['reset_hours'] ) )
    : 0;


    /* ----- Validate ----- */

    $countries = WC()->countries->get_countries();

    $invalid =
    '' === $name ||
    ! is_email( $email ) ||
    ( '' !== $phone && ! preg_match( '/^[0-9+\-\s()]{7,20}$/', $phone ) ) ||
    ( '' !== $country && ! isset( $countries[ $country ] ) ) ||
    $purchase_limit < 1 ||
    $purchase_limit > 1000 ||
    $reset_hours < 1 ||
    $reset_hours > 8760;



    if ( $invalid ) {
        mfdash_admin_redirect( 'settings', 'settings_invalid' );
    }

    /* ----- Save ----- */

    update_option( 'blogname', $name );

    update_option( 'woocommerce_store_address',   $address_1 );
    update_option( 'woocommerce_store_address_2', $address_2 );
    update_option( 'woocommerce_store_city',      $city );
    update_option( 'woocommerce_store_postcode',  $postcode );

    // WooCommerce stores "CC" or "CC:STATE". Keep the existing state if the country did not change.
    $old_parts = explode( ':', (string) get_option( 'woocommerce_default_country', '' ) );
    $new_value = $country;

    if ( $country && isset( $old_parts[1] ) && $old_parts[0] === $country ) {
        $new_value = $country . ':' . $old_parts[1];
    }

    update_option( 'woocommerce_default_country', $new_value );

    update_option( 'mfdash_store_phone', $phone );
    update_option( 'woocommerce_email_from_address', $email );
    // Save purchase restriction settings
    update_option( 'mfdash_purchase_limit', $purchase_limit );
    update_option( 'mfdash_restriction_reset_hours', $reset_hours );

    mfdash_admin_redirect( 'settings', 'saved' );

}

/* ---------- Customer: redirect helper ---------- */

function mfdash_customer_redirect( $tab, $msg = '', $args = [] ) {

    $url = mfdash_tab_url( 'customerdashboard', $tab, $args );

    if ( $msg ) {
        $url = add_query_arg( 'msg', $msg, $url );
    }

    wp_safe_redirect( $url );
    exit;
}

/* ---------- Customer: save details ---------- */

add_action( 'admin_post_mfdash_save_details', 'mfdash_handle_save_details' );

function mfdash_handle_save_details() {

    if ( ! is_user_logged_in() || mfdash_is_admin_user() ) {
        mfdash_customer_redirect( 'details', 'denied' );
    }

    $nonce = isset( $_POST['mfdash_nonce'] ) ? sanitize_text_field( wp_unslash( $_POST['mfdash_nonce'] ) ) : '';

    if ( ! wp_verify_nonce( $nonce, 'mfdash_save_details' ) ) {
        mfdash_customer_redirect( 'details', 'security' );
    }

    // Always the logged-in user. Never read the ID from the form.
    $user_id = get_current_user_id();



    $first     = sanitize_text_field( wp_unslash( $_POST['first_name'] ?? '' ) );
    $last      = sanitize_text_field( wp_unslash( $_POST['last_name'] ?? '' ) );
    $email     = sanitize_email( wp_unslash( $_POST['email'] ?? '' ) );
    $purchase_limit = isset( $_POST['purchase_limit'] )
    ? absint( $_POST['purchase_limit'] )
    : 0;
    $reset_hours = isset( $_POST['reset_hours'] )
    ? absint( $_POST['reset_hours'] )
    : 0;
    $phone     = sanitize_text_field( wp_unslash( $_POST['phone'] ?? '' ) );

    $address_1 = sanitize_text_field( wp_unslash( $_POST['address_1'] ?? '' ) );
    $address_2 = sanitize_text_field( wp_unslash( $_POST['address_2'] ?? '' ) );
    $city      = sanitize_text_field( wp_unslash( $_POST['city'] ?? '' ) );
    $state     = sanitize_text_field( wp_unslash( $_POST['state'] ?? '' ) );
    $postcode  = sanitize_text_field( wp_unslash( $_POST['postcode'] ?? '' ) );
    $country   = strtoupper( sanitize_text_field( wp_unslash( $_POST['country'] ?? '' ) ) );

    // Passwords: never sanitize them
    $current_pw = wp_unslash( $_POST['current_password'] ?? '' );
    $new_pw     = wp_unslash( $_POST['new_password'] ?? '' );
    $confirm_pw = wp_unslash( $_POST['confirm_password'] ?? '' );

    /* ----- Validate everything before saving anything ----- */

    $countries = WC()->countries->get_countries();

    if (
        '' === $first || '' === $last || ! is_email( $email ) ||
        ! preg_match( '/^[0-9+\-\s()]{7,20}$/', $phone ) ||
        ( '' !== $country && ! isset( $countries[ $country ] ) )
    ) {
        mfdash_customer_redirect( 'details', 'details_invalid' );
    }

    $email_owner = email_exists( $email );
    if ( $email_owner && (int) $email_owner !== $user_id ) {
        mfdash_customer_redirect( 'details', 'email_taken' );
    }

    $change_password = ( '' !== $new_pw || '' !== $confirm_pw || '' !== $current_pw );

    if ( $change_password ) {

        $user = get_userdata( $user_id );

        if ( ! wp_check_password( $current_pw, $user->user_pass, $user_id ) ) {
            mfdash_customer_redirect( 'details', 'password_wrong' );
        }
        if ( strlen( $new_pw ) < 8 ) {
            mfdash_customer_redirect( 'details', 'password_short' );
        }
        if ( $new_pw !== $confirm_pw ) {
            mfdash_customer_redirect( 'details', 'password_mismatch' );
        }
    }

    /* ----- Save ----- */

    try {
        $customer = new WC_Customer( $user_id );

        $customer->set_first_name( $first );
        $customer->set_last_name( $last );
        $customer->set_display_name( $first . ' ' . $last );
        $customer->set_email( $email );

        $customer->set_billing_first_name( $first );
        $customer->set_billing_last_name( $last );
        $customer->set_billing_email( $email );
        $customer->set_billing_phone( $phone );
        $customer->set_billing_address_1( $address_1 );
        $customer->set_billing_address_2( $address_2 );
        $customer->set_billing_city( $city );
        $customer->set_billing_state( $state );
        $customer->set_billing_postcode( $postcode );
        $customer->set_billing_country( $country );

        $customer->save();

    } catch ( Exception $e ) {
        mfdash_customer_redirect( 'details', 'details_invalid' );
    }

    // Keep the phone saved at registration in sync
    update_user_meta( $user_id, 'phone', $phone );

    if ( $change_password ) {
        wp_update_user( [ 'ID' => $user_id, 'user_pass' => $new_pw ] );

        // Changing the password signs the user out, so sign them back in.
        wp_set_current_user( $user_id );
        wp_set_auth_cookie( $user_id );

        mfdash_customer_redirect( 'details', 'password_changed' );
    }

    mfdash_customer_redirect( 'details', 'saved' );
}