<?php
/**
 * Shop layout: search + sort on top, filters on the left, products on the right.
 */
defined( 'ABSPATH' ) || exit;

$categories = get_terms( array(
	'taxonomy'   => 'product_cat',
	'hide_empty' => true,
	'exclude'    => array( (int) get_option( 'default_product_cat' ) ),
) );

$query = evolve_shop_query( array() );
?>

<!-- Search + sort -->
<div class="shop-top">
  <input type="search" id="shopSearch" class="shop-search" placeholder="Search treatments..." aria-label="Search products" />
  <select id="shopSort" class="shop-sort" aria-label="Sort products">
    <?php foreach ( evolve_sort_options() as $value => $label ) : ?>
      <option value="<?php echo esc_attr( $value ); ?>"><?php echo esc_html( $label ); ?></option>
    <?php endforeach; ?>
  </select>
</div>

<div class="shop-layout">

  <!-- Filters -->
  <aside class="shop-sidebar">
    <form id="shopFilters">
      <div class="filter-group">
        <h4>Categories</h4>
        <?php if ( ! is_wp_error( $categories ) ) : foreach ( $categories as $cat ) : ?>
          <label class="check">
            <input type="checkbox" name="cat[]" value="<?php echo esc_attr( $cat->slug ); ?>" />
            <span><?php echo esc_html( $cat->name ); ?> (<?php echo (int) $cat->count; ?>)</span>
          </label>
        <?php endforeach; endif; ?>
      </div>

      <div class="filter-group">
        <h4>Price</h4>
        <?php foreach ( evolve_price_ranges() as $key => $range ) : ?>
          <label class="check">
            <input type="checkbox" name="price[]" value="<?php echo esc_attr( $key ); ?>" />
            <span><?php echo esc_html( html_entity_decode( $range['label'] ) ); ?></span>
          </label>
        <?php endforeach; ?>
      </div>

      <button type="button" id="clearFilters" class="btn btn--dark">Clear Filters</button>
    </form>
  </aside>

  <!-- Products -->
  <div class="shop-main">
    <p class="shop-count" id="shopCount"><?php echo esc_html( evolve_shop_count_text( $query ) ); ?></p>

    <ul class="products" id="productGrid">
      <?php echo evolve_render_products( $query ); ?>
    </ul>

    <div class="load-more-wrap" id="loadMoreWrap" <?php echo ( $query->max_num_pages > 1 ) ? '' : 'style="display:none;"'; ?>>
      <button type="button" class="btn btn--brand" id="loadMore">Load More</button>
    </div>
  </div>

</div>