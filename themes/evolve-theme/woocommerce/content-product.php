<?php
/**
 * Product card used in the shop loop.
 */
defined( 'ABSPATH' ) || exit;

global $product;

if ( ! is_a( $product, 'WC_Product' ) || ! $product->is_visible() ) {
	return;
}
?>
<?php
// Border colour 1-5, repeating. The counter is set in evolve_render_products().
if ( ! isset( $GLOBALS['evolve_card_index'] ) ) {
	$GLOBALS['evolve_card_index'] = 0;
}
$evolve_border = ( $GLOBALS['evolve_card_index'] % 5 ) + 1;
$GLOBALS['evolve_card_index']++;
?>
<?php
$evolve_classes = array( 'product-card', 'card-border-' . $evolve_border );
if ( ! empty( $GLOBALS['evolve_in_slider'] ) ) {
	$evolve_classes[] = 'swiper-slide';   // used by the homepage slider
}
?>
<li <?php wc_product_class( $evolve_classes, $product ); ?>>

  <a href="<?php the_permalink(); ?>" class="product-card__media">
    <?php echo $product->get_image( 'large' ); ?>
  </a>

  <div class="product-card__body">
    <span class="eyebrow product-card__cat">
      <?php echo wp_kses_post( wc_get_product_category_list( $product->get_id(), ', ' ) ); ?>
    </span>

    <h3 class="product-card__title">
      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </h3>

    <p class="product-card__excerpt">
      <?php echo esc_html( wp_trim_words( get_the_excerpt(), 22 ) ); ?>
    </p>

    <div class="product-card__price"><?php echo wp_kses_post( $product->get_price_html() ); ?></div>

    <?php woocommerce_template_loop_add_to_cart(); ?>
  </div>

</li>