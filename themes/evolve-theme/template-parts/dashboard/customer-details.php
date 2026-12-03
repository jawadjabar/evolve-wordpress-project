<?php
if ( ! defined( 'ABSPATH' ) ) exit;
if ( ! is_user_logged_in() || mfdash_is_admin_user() ) return;

$user_id  = get_current_user_id();
$customer = new WC_Customer( $user_id );

$v_first     = $customer->get_first_name();
$v_last      = $customer->get_last_name();
$v_email     = $customer->get_email();
$v_phone     = $customer->get_billing_phone() ?: get_user_meta( $user_id, 'phone', true );

$v_address_1 = $customer->get_billing_address_1();
$v_address_2 = $customer->get_billing_address_2();
$v_city      = $customer->get_billing_city();
$v_state     = $customer->get_billing_state();
$v_postcode  = $customer->get_billing_postcode();
$v_country   = $customer->get_billing_country();

$countries = WC()->countries->get_countries();
?>

<div class="mfdash-head">
    <h1>My Details</h1>
</div>

<?php mfdash_notice(); ?>

<form class="mfdash-form" method="post" action="<?php echo esc_url( admin_url( 'admin-post.php' ) ); ?>">

    <input type="hidden" name="action" value="mfdash_save_details">
    <input type="hidden" name="mfdash_nonce" value="<?php echo esc_attr( wp_create_nonce( 'mfdash_save_details' ) ); ?>">

    <h2>Personal Information</h2>

    <div class="mfdash-grid">

        <div class="mfdash-field">
            <label for="first_name">First Name</label>
            <input type="text" id="first_name" name="first_name" value="<?php echo esc_attr( $v_first ); ?>" required>
        </div>

        <div class="mfdash-field">
            <label for="last_name">Last Name</label>
            <input type="text" id="last_name" name="last_name" value="<?php echo esc_attr( $v_last ); ?>" required>
        </div>

        <div class="mfdash-field">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="<?php echo esc_attr( $v_email ); ?>" required>
        </div>

        <div class="mfdash-field">
            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" value="<?php echo esc_attr( $v_phone ); ?>" required>
        </div>

    </div>

    <h2>Billing Address</h2>

    <div class="mfdash-grid">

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
            <label for="state">State / Province</label>
            <input type="text" id="state" name="state" value="<?php echo esc_attr( $v_state ); ?>">
        </div>

        <div class="mfdash-field">
            <label for="postcode">Postcode</label>
            <input type="text" id="postcode" name="postcode" value="<?php echo esc_attr( $v_postcode ); ?>">
        </div>

        <div class="mfdash-field">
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

    </div>

    <h2>Change Password</h2>
    <p>Leave these three fields empty if you do not want to change your password.</p>

    <div class="mfdash-grid">

        <div class="mfdash-field is-full">
            <label for="current_password">Current Password</label>
            <input type="password" id="current_password" name="current_password" autocomplete="current-password">
        </div>

        <div class="mfdash-field">
            <label for="new_password">New Password</label>
            <input type="password" id="new_password" name="new_password" minlength="8" autocomplete="new-password">
        </div>

        <div class="mfdash-field">
            <label for="confirm_password">Confirm New Password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" autocomplete="new-password">
        </div>

    </div>

    <div class="mfdash-form-actions">
        <button type="submit" class="mfdash-btn">Save Changes</button>
    </div>

</form>