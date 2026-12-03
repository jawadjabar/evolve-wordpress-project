<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$tabs = [
    'overview'  => 'Overview',
    'products'  => 'Products',
    'orders'    => 'Orders',
    'customers' => 'Customers',
    'settings'  => 'Settings',
];

// Tabs that exist but are not shown in the sidebar
$hidden_tabs = [ 'product-form', 'order-view', 'customer-view' ];

// Which sidebar item stays highlighted on a hidden tab
$parent_tab = [
    'product-form'  => 'products',
    'order-view'    => 'orders',
    'customer-view' => 'customers',
];

$tab    = mfdash_current_tab( array_merge( array_keys( $tabs ), $hidden_tabs ), 'overview' );
$active = $parent_tab[ $tab ] ?? $tab;

get_header(); ?>

<main class="mfdash">

    <aside class="mfdash-side">
        <h2>Admin</h2>

        <nav>
            <?php foreach ( $tabs as $key => $label ) : ?>
                <a href="<?php echo esc_url( mfdash_tab_url( 'admindashboard', $key ) ); ?>"
                   class="<?php echo $key === $active ? 'is-active' : ''; ?>">
                    <?php echo esc_html( $label ); ?>
                </a>
            <?php endforeach; ?>
        </nav>

        <div class="mfdash-bottom">
            <a href="<?php echo esc_url( function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'shop' ) : home_url( '/' ) ); ?>">
                ← Back to Store
            </a>
            <a href="<?php echo esc_url( wp_logout_url() ); ?>" class="is-logout">
                Logout
            </a>
        </div>
    </aside>

    <section class="mfdash-main">
        <?php get_template_part( 'template-parts/dashboard/admin', $tab ); ?>
    </section>

</main>

<?php get_footer(); ?>