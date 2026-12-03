<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! mfdash_is_admin_user() ) return;

// Current values
$v_name      = get_option( 'blogname', '' );
$v_address_1 = get_option( 'woocommerce_store_address', '' );
$v_address_2 = get_option( 'woocommerce_store_address_2', '' );
$v_city      = get_option( 'woocommerce_store_city', '' );
$v_postcode  = get_option( 'woocommerce_store_postcode', '' );
$v_phone     = get_option( 'mfdash_store_phone', '' );
$v_email     = get_option( 'woocommerce_email_from_address', get_option( 'admin_email' ) );
$v_purchase_limit = absint( get_option( 'mfdash_purchase_limit', 5 ) );
$v_reset_hours = absint( get_option( 'mfdash_restriction_reset_hours', 24 ) );

$country_parts = explode( ':', (string) get_option( 'woocommerce_default_country', '' ) );
$v_country     = $country_parts[0];

$countries = WC()->countries->get_countries();
?>

<div class="mfdash-head">
    <h1>Settings</h1>
</div>

<?php mfdash_notice(); ?>

<form class="mfdash-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

    <input type="hidden" name="action" value="mfdash_save_settings">
    <input type="hidden" name="mfdash_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mfdash_save_settings' ) ); ?>">

    <div class="mfdash-grid">

        <div class="mfdash-field is-full">
            <label for="store_name">Store Name</label>
            <input type="text" id="store_name" name="store_name" value="<?php echo esc_attr( $v_name ); ?>" required>
        </div>

        <div class="mfdash-field">
            <label for="email">Store Email</label>
            <input type="email" id="email" name="email" value="<?php echo esc_attr( $v_email ); ?>" required>
            <small>Shown as the sender of order emails.</small>
        </div>

        <div class="mfdash-field">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="<?php echo esc_attr( $v_phone ); ?>">
        </div>

        <div class="mfdash-field is-full">
            <label for="address_1">Address Line 1</label>
            <input type="text" id="address_1" name="address_1" value="<?php echo esc_attr( $v_address_1 ); ?>">
        </div>

        <div class="mfdash-field is-full">
            <label for="address_2">Address Line 2</label>
            <input type="text" id="address_2" name="address_2" value="<?php echo esc_attr( $v_address_2 ); ?>">
        </div>

        <div class="mfdash-field">
            <label for="city">City</label>
            <input type="text" id="city" name="city" value="<?php echo esc_attr( $v_city ); ?>">
        </div>

        <div class="mfdash-field">
            <label for="postcode">Postcode</label>
            <input type="text" id="postcode" name="postcode" value="<?php echo esc_attr( $v_postcode ); ?>">
        </div>

        <div class="mfdash-field is-full">
            <label for="country">Country</label>
            <select id="country" name="country">
                <option value="">Select a country</option>
                <?php foreach ( $countries as $code => $country_name ) : ?>
                    <option value="<?php echo esc_attr( $code ); ?>" <?php selected( $v_country, $code ); ?>>
                        <?php echo esc_html( $country_name ); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>
<!-- Purchase Restriction Settings -->

<div class="mfdash-field">
    <label for="purchase_limit">Purchase Restriction Limit</label>

    <input
        type="number"
        id="purchase_limit"
        name="purchase_limit"
        value="<?php echo esc_attr( $v_purchase_limit ); ?>"
        min="1"
        max="1000"
        required
    >

    <small>Maximum number of qualifying products a customer can purchase.</small>
</div>

<div class="mfdash-field">
    <label for="reset_hours">Restriction Reset Time (Hours)</label>

    <input
        type="number"
        id="reset_hours"
        name="reset_hours"
        value="<?php echo esc_attr( $v_reset_hours ); ?>"
        min="1"
        max="8760"
        required
    >

    <small>How many hours a customer's purchase history counts toward the restriction.</small>
</div>
    </div>

    <div class="mfdash-form-actions">
        <button type="submit" class="mfdash-btn">Save Settings</button>
    </div>

</form>