<?php
if (!defined('ABSPATH')) exit;

/* ---------- Helpers ---------- */

function ap_url($slug) {
    return home_url('/' . $slug . '/');
}

function ap_redirect($slug, $msg = '') {
    $url = ap_url($slug);
    if ($msg) {
        $url = add_query_arg('msg', $msg, $url);
    }
    wp_safe_redirect($url);
    exit;
}

// After a successful login or registration the user goes to the DASHBOARD page
// (page-dashboard.php shows the user's details).
// To send users to the home page instead, change ap_url('dashboard') to home_url('/').
function ap_redirect_dashboard($user = null) {

    // Role-based: administrator -> /admindashboard/, customer -> /customerdashboard/.
    if (function_exists('mfdash_home_url')) {
        wp_safe_redirect(mfdash_home_url($user));
    } else {
        // Safety net: if the dashboard files are missing, keep the old behavior.
        wp_safe_redirect(ap_url('dashboard'));
    }

    exit;
}

function ap_notice() {
    $messages = [
        'empty_fields'      => 'Please fill in all fields.',
        'invalid_email'     => 'Please enter a valid email address.',
        'email_exists'      => 'This email is already registered.',
        'weak_password'     => 'Password must be at least 8 characters.',
        'password_mismatch' => 'Passwords do not match.',
        'invalid_phone'     => 'Please enter a valid phone number.',
        'register_failed'   => 'Could not create the account. Please try again.',
        'login_failed'      => 'Incorrect username/email or password.',
        'security'          => 'Security check failed. Please try again.',
        'registered'        => 'Account created! Please log in.',
        'loggedout'         => 'You have been logged out.',
    ];
    $success = ['registered', 'loggedout'];

    $key = isset($_GET['msg']) ? sanitize_key(wp_unslash($_GET['msg'])) : '';
    if ($key && isset($messages[$key])) {
        $type = in_array($key, $success, true) ? 'success' : 'error';
        echo '<div class="ap-notice ap-' . esc_attr($type) . '">' . esc_html($messages[$key]) . '</div>';
    }
}

/* ---------- Registration handler ---------- */

// nopriv = visitors. The second hook covers logged-in users (they are sent home).
add_action('admin_post_nopriv_ap_register', 'ap_handle_register');
add_action('admin_post_ap_register', 'ap_handle_register');

function ap_handle_register() {
    if (is_user_logged_in()) {
        ap_redirect_dashboard();
    }

    if (
        !isset($_POST['ap_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ap_nonce'])), 'ap_register')
    ) {
        ap_redirect('register', 'security');
    }

    $first    = sanitize_text_field(wp_unslash($_POST['first_name'] ?? ''));
    $last     = sanitize_text_field(wp_unslash($_POST['last_name'] ?? ''));
    $email    = sanitize_email(wp_unslash($_POST['email'] ?? ''));
    $phone    = sanitize_text_field(wp_unslash($_POST['phone'] ?? ''));
    $password = wp_unslash($_POST['password'] ?? '');          // never sanitize passwords
    $confirm  = wp_unslash($_POST['confirm_password'] ?? '');

    if (!$first || !$last || !$email || !$phone || !$password || !$confirm) {
        ap_redirect('register', 'empty_fields');
    }
    if (!is_email($email) || strlen($email) > 60) {
        ap_redirect('register', 'invalid_email');
    }
    if (email_exists($email) || username_exists($email)) {
        ap_redirect('register', 'email_exists');
    }
    if (!preg_match('/^[0-9+\-\s()]{7,20}$/', $phone)) {
        ap_redirect('register', 'invalid_phone');
    }
    if (strlen($password) < 8) {
        ap_redirect('register', 'weak_password');
    }
    if ($password !== $confirm) {
        ap_redirect('register', 'password_mismatch');
    }

    // The role is fixed here. A visitor can never choose it.
    $role = class_exists('WooCommerce') ? 'customer' : 'subscriber';

    $user_id = wp_insert_user([
        'user_login'   => $email,
        'user_email'   => $email,
        'user_pass'    => $password,
        'first_name'   => $first,
        'last_name'    => $last,
        'display_name' => $first . ' ' . $last,
        'role'         => $role,
    ]);

    if (is_wp_error($user_id)) {
        ap_redirect('register', 'register_failed');
    }

    update_user_meta($user_id, 'phone', $phone);

        // Also fill WooCommerce's billing fields so checkout and the customer dashboard have the details.
    if (function_exists('mfdash_fill_billing_details')) {
        mfdash_fill_billing_details($user_id, $phone);
    }

    // Log the new user in straight away and send them to the home page.
    wp_set_current_user($user_id);
    wp_set_auth_cookie($user_id);

    ap_redirect_dashboard();
}

/* ---------- Login handler ---------- */

add_action('admin_post_nopriv_ap_login', 'ap_handle_login');
add_action('admin_post_ap_login', 'ap_handle_login');

function ap_handle_login() {
    if (is_user_logged_in()) {
        ap_redirect_dashboard();
    }

    if (
        !isset($_POST['ap_nonce']) ||
        !wp_verify_nonce(sanitize_text_field(wp_unslash($_POST['ap_nonce'])), 'ap_login')
    ) {
        ap_redirect('login', 'security');
    }

    $login    = sanitize_text_field(wp_unslash($_POST['log'] ?? ''));
    $password = wp_unslash($_POST['pwd'] ?? '');
    $remember = !empty($_POST['remember']);

    if (!$login || !$password) {
        ap_redirect('login', 'empty_fields');
    }

    $user = wp_signon([
        'user_login'    => $login,
        'user_password' => $password,
        'remember'      => $remember,
    ], is_ssl());

    if (is_wp_error($user)) {
        ap_redirect('login', 'login_failed');
    }

    ap_redirect_dashboard($user);
}

/* ---------- Page protection ---------- */

// Logged-in users do not need the Login / Register pages,
// and the Dashboard is only for logged-in users.
add_action('template_redirect', function () {
    if (is_page(['login', 'register']) && is_user_logged_in()) {
        ap_redirect_dashboard();
    }
    if (is_page('dashboard') && !is_user_logged_in()) {
        ap_redirect('login');
    }
});

/* ---------- Logout: go to the Login page with a message ---------- */

add_filter('logout_redirect', function () {
    return add_query_arg('msg', 'loggedout', ap_url('login'));
});

/* ---------- Keep normal users out of wp-admin ---------- */

add_action('admin_init', function () {
    global $pagenow;

    // admin-post.php (all form handlers) and AJAX must keep working for everyone.
    if (wp_doing_ajax() || 'admin-post.php' === $pagenow) {
        return;
    }

    if (is_user_logged_in() && !current_user_can('edit_posts')) {
        ap_redirect_dashboard();
    }
});

// Hide the black admin bar for normal users.
add_filter('show_admin_bar', function ($show) {
    return current_user_can('edit_posts') ? $show : false;
});

/* ---------- Styles for Login / Register ---------- */
add_action('wp_enqueue_scripts', function () {
    if (!is_page(['login', 'register'])) {
        return;
    }

    $file = get_stylesheet_directory() . '/assets/css/auth.css';

    wp_enqueue_style(
        'ap-auth',
        get_stylesheet_directory_uri() . '/assets/css/auth.css',
        [],
        file_exists($file) ? filemtime($file) : null
    );
});