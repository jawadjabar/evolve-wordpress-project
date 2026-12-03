<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ---------- Theme setup (Step 1) ---------- */
add_action( 'after_setup_theme', function () {

    add_theme_support( 'title-tag' );
    add_theme_support( 'post-thumbnails' );
    add_theme_support( 'woocommerce' );
    add_theme_support( 'wc-product-gallery-zoom' );
    add_theme_support( 'wc-product-gallery-lightbox' );
    add_theme_support( 'wc-product-gallery-slider' );

    register_nav_menus( [
        'primary' => 'Primary Menu',
    ] );

} );


/* ---------- Fonts, CSS and JS (Step 2 + 3) ---------- */
add_action( 'wp_enqueue_scripts', function () {

    wp_enqueue_style(
        'evolve-fonts',
        'https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,300;0,400;0,500;1,300;1,400&family=Jost:wght@300;400;500&display=swap',
        [],
        null
    );

    wp_enqueue_style(
        'evolve-main',
        get_template_directory_uri() . '/assets/css/main.css',
        [ 'evolve-fonts' ],
        filemtime( get_template_directory() . '/assets/css/main.css' )
    );

    wp_enqueue_script(
        'evolve-main',
        get_template_directory_uri() . '/assets/js/main.js',
        [],
        filemtime( get_template_directory() . '/assets/js/main.js' ),
        true
    );

    /* ---------- Custom Login and Registration CSS ---------- */
    if ( is_page( [ 'login', 'register' ] ) ) {

        wp_enqueue_style(
            'evolve-auth',
            get_template_directory_uri() . '/assets/css/auth.css',
            [ 'evolve-main' ],
            filemtime( get_template_directory() . '/assets/css/auth.css' )
        );

    }

} );


/* ---------- Menu links get the template's classes (Step 3) ---------- */
add_filter( 'nav_menu_link_attributes', function ( $atts, $item, $args ) {

    if ( ! empty( $args->link_class ) ) {
        $atts['class'] = $args->link_class;
    }

    return $atts;

}, 10, 3 );


/* ---------- WooCommerce basics (Step 2) ---------- */

// We style everything ourselves, so turn off WooCommerce's default CSS.
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// The banner already shows the page title, so hide WooCommerce's own title.
add_filter( 'woocommerce_show_page_title', '__return_false' );

// 3 products per row.
add_filter( 'loop_shop_columns', function () {
    return 3;
} );

// Give the loop "Add to cart" button the theme's button style.
add_filter( 'woocommerce_loop_add_to_cart_args', function ( $args, $product ) {

    $classes = str_replace( 'ajax_add_to_cart', '', $args['class'] );

    if (
        $product->is_type( 'simple' ) &&
        $product->is_purchasable() &&
        $product->is_in_stock()
    ) {
        $classes .= ' evolve-ajax-add';
    }

    $args['class'] = 'btn btn--brand ' . trim( $classes );

    return $args;

}, 10, 2 );


/* ---------- NEW: Cart, Checkout, Thank You, My Account (Task 12) ---------- */

// Use woocommerce.php (banner + container) for these pages.
add_filter( 'template_include', function ( $template ) {

    if ( function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() ) ) {
        $wrapper = get_template_directory() . '/woocommerce.php';
        if ( file_exists( $wrapper ) ) {
            return $wrapper;
        }
    }

    return $template;

}, 99 );

// Load the styling only on those pages.
add_action( 'wp_enqueue_scripts', function () {

    if ( ! function_exists( 'is_cart' ) ) {
        return;
    }

    if ( ! ( is_cart() || is_checkout() || is_account_page() ) ) {
        return;
    }

    wp_enqueue_style(
        'evolve-wc-pages',
        get_template_directory_uri() . '/assets/css/woocommerce-pages.css',
        [ 'evolve-main' ],
        filemtime( get_template_directory() . '/assets/css/woocommerce-pages.css' )
    );

} );
/* ---------- END NEW ---------- */


/* ---------- Shop page (Step 3) ---------- */
require_once get_template_directory() . '/inc/shop-query.php';
require_once get_template_directory() . '/inc/shop-ajax.php';


add_action( 'wp_enqueue_scripts', function () {

    if ( ! function_exists( 'is_shop' ) || ! is_shop() ) {
        return;
    }

    wp_enqueue_script(
        'evolve-shop',
        get_template_directory_uri() . '/assets/js/shop.js',
        [],
        filemtime( get_template_directory() . '/assets/js/shop.js' ),
        true
    );

    wp_localize_script( 'evolve-shop', 'evolveShop', [
        'ajaxUrl' => admin_url( 'admin-ajax.php' ),
        'nonce'   => wp_create_nonce( 'evolve_shop' ),
    ] );

} );


/* ---------- Product slider shortcode (Step 7) ---------- */
require_once get_template_directory() . '/inc/product-slider.php';


/* ---------- Product gallery page (Step 8) ---------- */
add_action( 'wp_enqueue_scripts', function () {

    if ( ! is_page( 'gallery' ) ) {
        return;
    }

    wp_enqueue_style(
        'glightbox',
        'https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/css/glightbox.min.css',
        [],
        '3.3.0'
    );

    wp_enqueue_script(
        'glightbox',
        'https://cdn.jsdelivr.net/npm/glightbox@3.3.0/dist/js/glightbox.min.js',
        [],
        '3.3.0',
        true
    );

    wp_enqueue_script(
        'evolve-gallery',
        get_template_directory_uri() . '/assets/js/gallery.js',
        [ 'glightbox' ],
        filemtime( get_template_directory() . '/assets/js/gallery.js' ),
        true
    );

    wp_enqueue_style(
        'evolve-auth',
        get_template_directory_uri() . '/assets/css/auth.css',
        [],
        '1.0.0'
    );

} );


/* ---------- Notices and messages (Step 9) ---------- */
require_once get_template_directory() . '/inc/notices.php';
require_once get_template_directory() . '/inc/dashboard.php';
require_once get_template_directory() . '/inc/auth.php';