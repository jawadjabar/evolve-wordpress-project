<?php
/**
 * AJAX endpoint used by filters, search, sorting and Load More.
 */
if ( ! defined( 'ABSPATH' ) ) { exit; }

add_action( 'wp_ajax_evolve_load_products',        'evolve_ajax_load_products' );
add_action( 'wp_ajax_nopriv_evolve_load_products', 'evolve_ajax_load_products' );

function evolve_ajax_load_products() {
	check_ajax_referer( 'evolve_shop', 'nonce' );

	$query = evolve_shop_query( wp_unslash( $_POST ) );

	wp_send_json_success( array(
		'html'       => evolve_render_products( $query ),
		'has_more'   => (int) $query->get( 'paged' ) < (int) $query->max_num_pages,
		'count_text' => evolve_shop_count_text( $query ),
	) );
}