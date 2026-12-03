<?php
/**
 * Product Gallery page (loads automatically for the page with slug "gallery").
 * Shows the featured image of every product in a responsive grid.
 * Clicking an image opens it in a lightbox (GLightbox) with next/previous.
 */
get_header();

$products = function_exists( 'wc_get_products' )
	? wc_get_products( array(
		'status'  => 'publish',
		'limit'   => -1,
		'orderby' => 'date',
		'order'   => 'DESC',
	) )
	: array();
?>

  <div class="inner-banner" style="background-image: url('https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1800&amp;q=80');">
    <h1>Treatment Gallery</h1>
  </div>
  <p class="inner-sub">A glimpse of our rituals. Select any image to preview it and browse the collection.</p>

  <div class="container">
    <div class="gallery-grid" id="productGallery">
      <?php
      $shown = 0;
      foreach ( $products as $product ) :
          $image_id = $product->get_image_id();
          if ( ! $image_id ) {
              continue;
          }

          $full = wp_get_attachment_image_url( $image_id, 'full' );
          if ( ! $full ) {
              continue;
          }
          $shown++;

          $price = html_entity_decode( wp_strip_all_tags( $product->get_price_html() ), ENT_QUOTES, 'UTF-8' );
          $desc  = esc_html( $price ) . ' &nbsp;|&nbsp; <a href="' . esc_url( get_permalink( $product->get_id() ) ) . '">View product</a>';
          ?>
          <a href="<?php echo esc_url( $full ); ?>"
             class="gallery-item glightbox"
             data-gallery="products"
             data-title="<?php echo esc_attr( $product->get_name() ); ?>"
             data-description="<?php echo esc_attr( $desc ); ?>">
            <?php
            echo wp_get_attachment_image( $image_id, 'medium_large', false, array(
                'alt'     => $product->get_name(),
                'loading' => 'lazy',
            ) );
            ?>
            <span class="gallery-item__caption"><?php echo esc_html( $product->get_name() ); ?></span>
          </a>
      <?php endforeach; ?>

      <?php if ( ! $shown ) : ?>
        <p class="gallery-empty">No product images yet. Add featured images to your products and they will appear here.</p>
      <?php endif; ?>
    </div>
  </div>

<?php get_footer(); ?>