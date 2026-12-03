<?php
/**
 * Wrapper for WooCommerce pages: Shop, categories, single product,
 * Cart, Checkout, Thank You and My Account.
 */
get_header();

$is_wc_page = function_exists( 'is_cart' ) && ( is_cart() || is_checkout() || is_account_page() );

if ( is_shop() || is_product_taxonomy() ) {
    $title = woocommerce_page_title( false );
} elseif ( $is_wc_page && function_exists( 'is_wc_endpoint_url' ) && is_wc_endpoint_url( 'order-received' ) ) {
    $title = 'Thank You';
} else {
    $title = get_the_title();
}
?>

<div class="inner-banner" style="background-image: url('https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=1800&amp;q=80');">
  <h1><?php echo esc_html( $title ); ?></h1>
</div>

<div class="container evolve-wc">
  <?php
  if ( is_shop() ) {
      get_template_part( 'template-parts/shop-archive' );
  } elseif ( $is_wc_page ) {
      // Cart / Checkout / Thank You / My Account are Pages containing a shortcode.
      while ( have_posts() ) {
          the_post();
          the_content();
      }
  } else {
      woocommerce_content();
  }
  ?>
</div>

<?php get_footer(); ?>