<?php
/**
 * Shop helpers: one query builder used by both the first page load and AJAX.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

/** How many products load per click. */
function evolve_shop_per_page() {
	return 3;
}

/** Price ranges shown as checkboxes (multiple can be selected). */
function evolve_price_ranges() {
	$s = get_woocommerce_currency_symbol();
	return array(
		'under-100' => array( 'label' => 'Under ' . $s . '100',                'min' => 0,   'max' => 100 ),
		'100-150'   => array( 'label' => $s . '100 – ' . $s . '150',           'min' => 100, 'max' => 150 ),
		'150-200'   => array( 'label' => $s . '150 – ' . $s . '200',           'min' => 150, 'max' => 200 ),
		'200-plus'  => array( 'label' => $s . '200 and over',                  'min' => 200, 'max' => null ),
	);
}

/** Sorting options. */
function evolve_sort_options() {
	return array(
		'date'       => 'Newest first',
		'price-asc'  => 'Price: low to high',
		'price-desc' => 'Price: high to low',
		'name-asc'   => 'Name: A to Z',
		'name-desc'  => 'Name: Z to A',
	);
}

/**
 * Build the WP_Query from the filter values.
 *
 * @param array $params keys: paged, s, cat[], price[], orderby
 */
function evolve_shop_query( $params ) {
	$paged   = isset( $params['paged'] ) ? max( 1, absint( $params['paged'] ) ) : 1;
	$search  = isset( $params['s'] ) ? sanitize_text_field( $params['s'] ) : '';
	$orderby = isset( $params['orderby'] ) ? sanitize_key( $params['orderby'] ) : 'date';

	$args = array(
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => evolve_shop_per_page(),
		'paged'          => $paged,
	);

	if ( '' !== $search ) {
		$args['s'] = $search;
	}

	/* ---- Taxonomy: hide hidden products + selected categories ---- */
	$tax_query = array(
		'relation' => 'AND',
		array(
			'taxonomy' => 'product_visibility',
			'field'    => 'name',
			'terms'    => array( 'exclude-from-catalog' ),
			'operator' => 'NOT IN',
		),
	);

	$cats = isset( $params['cat'] ) ? array_filter( array_map( 'sanitize_title', (array) $params['cat'] ) ) : array();
	if ( $cats ) {
		$tax_query[] = array(
			'taxonomy' => 'product_cat',
			'field'    => 'slug',
			'terms'    => $cats,
			'operator' => 'IN',
		);
	}
	$args['tax_query'] = $tax_query;

	/* ---- Price ranges (any selected range matches) ---- */
	$ranges   = evolve_price_ranges();
	$chosen   = isset( $params['price'] ) ? array_map( 'sanitize_text_field', (array) $params['price'] ) : array();
	$selected = array_intersect( array_keys( $ranges ), $chosen );

	if ( $selected ) {
		$price_query = array( 'relation' => 'OR' );
		foreach ( $selected as $key ) {
			$r      = $ranges[ $key ];
			$clause = array(
				'relation' => 'AND',
				array( 'key' => '_price', 'value' => $r['min'], 'compare' => '>=', 'type' => 'NUMERIC' ),
			);
			if ( null !== $r['max'] ) {
				$clause[] = array( 'key' => '_price', 'value' => $r['max'], 'compare' => '<', 'type' => 'NUMERIC' );
			}
			$price_query[] = $clause;
		}
		$args['meta_query'] = array( $price_query );
	}

	/* ---- Sorting ---- */
	switch ( $orderby ) {
		case 'price-asc':
			$args['meta_key'] = '_price';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'ASC';
			break;
		case 'price-desc':
			$args['meta_key'] = '_price';
			$args['orderby']  = 'meta_value_num';
			$args['order']    = 'DESC';
			break;
		case 'name-asc':
			$args['orderby'] = 'title';
			$args['order']   = 'ASC';
			break;
		case 'name-desc':
			$args['orderby'] = 'title';
			$args['order']   = 'DESC';
			break;
		default:
			$args['orderby'] = 'date';
			$args['order']   = 'DESC';
	}

	return new WP_Query( $args );
}

/** Product cards HTML for a query (uses woocommerce/content-product.php). */
function evolve_render_products( WP_Query $query ) {
	ob_start();

	if ( $query->have_posts() ) {
		while ( $query->have_posts() ) {
			$query->the_post();
			wc_get_template_part( 'content', 'product' );
		}
	} else {
		echo '<li class="shop-empty">No products match your filters. Try clearing them or searching for something else.</li>';
	}

	wp_reset_postdata();
	return ob_get_clean();
}

/** "Showing 6 of 9 products" text. */
function evolve_shop_count_text( WP_Query $query ) {
	if ( ! $query->found_posts ) {
		return 'No products found';
	}
	$shown = min( (int) $query->get( 'paged' ) * (int) $query->get( 'posts_per_page' ), $query->found_posts );
	return sprintf( 'Showing %d of %d products', $shown, $query->found_posts );
}