<?php
/**
 * AJAX Search Handler
 *
 * Lightweight search for WooCommerce products with caching
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * AJAX Search Handler for Products
 */
function loo2_ajax_product_search() {
	// Verify nonce
	check_ajax_referer( 'loo2_ajax_nonce', 'nonce' );

	// Get and sanitize search query
	$query = isset( $_GET['q'] ) ? sanitize_text_field( wp_unslash( $_GET['q'] ) ) : '';

	// Minimum 2 characters
	if ( strlen( $query ) < 2 ) {
		wp_send_json_success( array( 'products' => array() ) );
		return;
	}

	// Check transient cache first
	$cache_key = 'loo2_search_' . md5( $query );
	$cached    = get_transient( $cache_key );

	if ( false !== $cached ) {
		wp_send_json_success( array( 'products' => $cached ) );
		return;
	}

	// Search products
	$args = array(
		's'              => $query,
		'post_type'      => 'product',
		'post_status'    => 'publish',
		'posts_per_page' => 10,
		'orderby'        => 'relevance',
		'order'          => 'DESC',
		'fields'         => 'ids', // Only get IDs for better performance
	);

	$search_query = new WP_Query( $args );
	$results      = array();

	if ( $search_query->have_posts() ) {
		foreach ( $search_query->posts as $product_id ) {
			$product = wc_get_product( $product_id );

			if ( ! $product ) {
				continue;
			}

			// Get product data
			$image_id  = $product->get_image_id();
			$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'thumbnail' ) : wc_placeholder_img_src( 'thumbnail' );

			// Calculate sale percentage
			$sale_percentage = 0;
			if ( $product->is_on_sale() && $product->get_regular_price() ) {
				$regular_price = (float) $product->get_regular_price();
				$sale_price    = (float) $product->get_sale_price();
				if ( $regular_price > 0 ) {
					$sale_percentage = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
				}
			}

			// Get region
			$region = get_post_meta( $product_id, '_loo2_region', true );
			$region = $region ? strtoupper( $region ) : 'GLOBAL';

			// Get type label
			$type_label = get_post_meta( $product_id, '_loo2_type_label', true );
			$type_label = $type_label ? $type_label : 'DIGITAL KEY';

			$results[] = array(
				'id'              => $product_id,
				'title'           => $product->get_name(),
				'url'             => get_permalink( $product_id ),
				'image'           => $image_url,
				'price'           => $product->get_price_html(),
				'regular_price'   => $product->get_regular_price(),
				'sale_price'      => $product->get_sale_price(),
				'on_sale'         => $product->is_on_sale(),
				'sale_percentage' => $sale_percentage,
				'in_stock'        => $product->is_in_stock(),
				'region'          => $region,
				'type_label'      => $type_label,
			);
		}
	}

	wp_reset_postdata();

	// Cache results for 5 minutes
	set_transient( $cache_key, $results, 5 * MINUTE_IN_SECONDS );

	wp_send_json_success( array( 'products' => $results ) );
}

// Register AJAX handlers (for logged in and non-logged in users)
add_action( 'wp_ajax_loo2_product_search', 'loo2_ajax_product_search' );
add_action( 'wp_ajax_nopriv_loo2_product_search', 'loo2_ajax_product_search' );

/**
 * Clear search cache when products are updated
 */
function loo2_clear_search_cache( $product_id ) {
	global $wpdb;
	// Delete all search transients
	$wpdb->query( "DELETE FROM {$wpdb->options} WHERE option_name LIKE '_transient_loo2_search_%' OR option_name LIKE '_transient_timeout_loo2_search_%'" );
}
add_action( 'woocommerce_update_product', 'loo2_clear_search_cache' );
add_action( 'woocommerce_new_product', 'loo2_clear_search_cache' );
