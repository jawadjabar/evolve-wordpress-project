<?php
/**
 * Dashboard page. WordPress uses this file automatically for the page
 * whose slug is "dashboard" (Pages > Add New > title "Dashboard").
 * Only logged-in users can see it (also checked in inc/auth.php).
 */

// Not logged in? Go to the Login page, before any HTML is printed.
 if (!is_user_logged_in()) {
    ap_redirect('login');
}

get_header();

// Details of the logged-in user.
$current_user = wp_get_current_user();
$role_key     = !empty($current_user->roles) ? $current_user->roles[0] : '';
$role_names   = wp_roles()->role_names;
$role_label   = isset($role_names[$role_key]) ? translate_user_role($role_names[$role_key]) : '';
$phone        = get_user_meta($current_user->ID, 'phone', true);


?>

<main id="primary" class="site-main ap-dashboard">

    <div class="user-card">

        <div class="user-card-avatar">
            <?php echo get_avatar($current_user->ID, 96); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped ?>
        </div>

        <div class="user-card-body">

            <h2>Welcome, <?php echo esc_html($current_user->display_name); ?>!</h2>

            <ul class="user-details">
                <li><span>First Name</span><?php echo esc_html($current_user->first_name); ?></li>
                <li><span>Last Name</span><?php echo esc_html($current_user->last_name); ?></li>
                <li><span>Email</span><?php echo esc_html($current_user->user_email); ?></li>
                <?php if ($phone) : ?>
                    <li><span>Phone</span><?php echo esc_html($phone); ?></li>
                <?php endif; ?>
                <li><span>Username</span><?php echo esc_html($current_user->user_login); ?></li>
                <li><span>Account Type</span><?php echo esc_html($role_label); ?></li>
                <li><span>Member Since</span><?php echo esc_html(mysql2date(get_option('date_format'), $current_user->user_registered)); ?></li>
            </ul>

            <div class="user-card-actions">
                <a href="<?php echo esc_url(home_url('/')); ?>">Home</a>
                <?php if (function_exists('wc_get_page_permalink')) : ?>
                    <a href="<?php echo esc_url(wc_get_page_permalink('shop')); ?>">Shop</a>
                    <a href="<?php echo esc_url(wc_get_page_permalink('myaccount')); ?>">My Account</a>
                <?php endif; ?>
                <a href="<?php echo esc_url(wp_logout_url(home_url('/'))); ?>">Log Out</a>
            </div>

        </div>

    </div>

</main>

<?php
get_footer(); 