<?php
/**
 * Product slider shortcode: [evolve_product_slider]
 *
 * Attributes:
 *   limit    number of products (1-20, default 8)
 *   category category slug, or several slugs separated by commas
 *   orderby  date | title | price | rand   (default date)
 *   order    ASC | DESC                    (default DESC)
 *   title    optional heading above the slider
 *
 * Example: [evolve_product_slider limit="6" category="facials" orderby="price" order="ASC"]
 */
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/* Register the Swiper library and our init script (loaded only when the shortcode is used). */
add_action( 'wp_enqueue_scripts', function () {
	wp_register_style( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.css', [], '11.1.14' );
	wp_register_script( 'swiper', 'https://cdn.jsdelivr.net/npm/swiper@11.1.14/swiper-bundle.min.js', [], '11.1.14', true );
	wp_register_script(
		'evolve-product-slider',
		get_template_directory_uri() . '/assets/js/product-slider.js',
		[ 'swiper' ],
		filemtime( get_template_directory() . '/assets/js/product-slider.js' ),
		true
	);
} );

add_shortcode( 'evolve_product_slider', 'evolve_product_slider_shortcode' );

function evolve_product_slider_shortcode( $atts ) {
	if ( ! class_exists( 'WooCommerce' ) ) {
		return '';
	}

	$atts = shortcode_atts( array(
		'limit'    => 8,
		'category' => '',
		'orderby'  => 'date',
		'order'    => 'DESC',
		'title'    => '',
	), $atts, 'evolve_product_slider' );

	$limit   = min( 20, max( 1, absint( $atts['limit'] ) ) );
	$order   = ( 'ASC' === strtoupper( $atts['order'] ) ) ? 'ASC' : 'DESC';
	$orderby = in_array( $atts['orderby'], array( 'date', 'title', 'price', 'rand' ), true ) ? $atts['orderby'] : 'date';

	$args = array(
		'post_type'           => 'product',
		'post_status'         => 'publish',
		'posts_per_page'      => $limit,
		'order'               => $order,
		'ignore_sticky_posts' => true,
		'tax_query'           => array(
			'relation' => 'AND',
			array(
				'taxonomy' => 'product_visibility',
				'field'    => 'name',
				'terms'    => array( 'exclude-from-catalog' ),
				'operator' => 'NOT IN',
			),
		),
	);

	if ( 'price' === $orderby ) {
		$args['meta_key'] = '_price';
		$args['orderby']  = 'meta_value_num';
	} else {
		$args['orderby'] = $orderby;
	}

	$slugs = array_filter( array_map( 'sanitize_title', explode( ',', $atts['category'] ) ) );
	if ( $slugs ) {
		$args['tax_query'][] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $slugs,
		);
	}

	$query = new WP_Query( $args );
	if ( ! $query->have_posts() ) {
		return '';
	}

	wp_enqueue_style( 'swiper' );
	wp_enqueue_script( 'evolve-product-slider' );

	// Cards use the same template as the shop; the flag adds the "swiper-slide" class.
	$GLOBALS['evolve_in_slider']  = true;
	$GLOBALS['evolve_card_index'] = 0;

	ob_start();
	?>
	<div class="product-slider" data-evolve-slider>
		<?php if ( '' !== $atts['title'] ) : ?>
			<h2 class="product-slider__title"><?php echo esc_html( $atts['title'] ); ?></h2>
		<?php endif; ?>

		<div class="swiper">
			<ul class="swiper-wrapper">
				<?php
				while ( $query->have_posts() ) {
					$query->the_post();
					wc_get_template_part( 'content', 'product' );
				}
				?>
			</ul>
			<div class="swiper-pagination"></div>
		</div>

		<button type="button" class="slider-btn slider-prev" aria-label="Previous products">&#8249;</button>
		<button type="button" class="slider-btn slider-next" aria-label="Next products">&#8250;</button>
	</div>
	<?php
	wp_reset_postdata();
	$GLOBALS['evolve_in_slider'] = false;

	return ob_get_clean();
}