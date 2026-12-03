<?php
if ( ! defined( 'ABSPATH' ) ) exit;

$tabs = [
    'overview' => 'Overview',
    'details'  => 'My Details',
    'orders'   => 'My Orders',
];

// Tabs that exist but are not shown in the sidebar
$hidden_tabs = [ 'order-view' ];

// Which sidebar item stays highlighted on a hidden tab
$parent_tab = [
    'order-view' => 'orders',
];

$tab    = mfdash_current_tab( array_merge( array_keys( $tabs ), $hidden_tabs ), 'overview' );
$active = $parent_tab[ $tab ] ?? $tab;

get_header(); ?>

<main class="mfdash">

    <aside class="mfdash-side">
        <h2>My Account</h2>

        <nav>
            <?php foreach ( $tabs as $key => $label ) : ?>
                <a href="<?php echo esc_url( mfdash_tab_url( 'customerdashboard', $key ) ); ?>"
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
        <?php get_template_part( 'template-parts/dashboard/customer', $tab ); ?>
    </section>

</main>

<?php get_footer(); ?>