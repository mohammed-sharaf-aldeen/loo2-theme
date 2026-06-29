<?php
/**
 * WooCommerce Customizations
 *
 * All WooCommerce hooks, filters, and custom functions
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

// Check if WooCommerce is active
if ( ! class_exists( 'WooCommerce' ) ) {
    return;
}

/**
 * ==========================================================================
 * WOOCOMMERCE SUPPORT
 * ==========================================================================
 */

/**
 * Enable AJAX add to cart on archives
 */
add_filter( 'woocommerce_loop_add_to_cart_link', 'loo2_quantity_inputs_for_woocommerce_loop_add_to_cart_link', 10, 2 );
function loo2_quantity_inputs_for_woocommerce_loop_add_to_cart_link( $html, $product ) {
    if ( $product && $product->is_type( 'simple' ) && $product->is_purchasable() && $product->is_in_stock() && ! $product->is_sold_individually() ) {
        $html = str_replace( 'add_to_cart_button', 'add_to_cart_button ajax_add_to_cart', $html );
    }
    return $html;
}

/**
 * ==========================================================================
 * REMOVE DEFAULT WOOCOMMERCE STYLES
 * ==========================================================================
 */
add_filter( 'woocommerce_enqueue_styles', '__return_empty_array' );

// Remove WooCommerce breadcrumb
remove_action( 'woocommerce_before_main_content', 'woocommerce_breadcrumb', 20 );

// Remove related products from single product page
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_related_products', 20 );

// Remove upsells from single product page (optional, but usually desired if removing related)
remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_upsell_display', 15 );

// Remove sidebar from single product page
add_action( 'template_redirect', function() {
    if ( is_product() ) {
        remove_action( 'woocommerce_sidebar', 'woocommerce_get_sidebar', 10 );
    }
});


/**
 * ==========================================================================
 * SHOP LOOP CUSTOMIZATIONS
 * ==========================================================================
 */

/**
 * Change products per row
 */
function loo2_loop_columns() {
    return 6;
}
add_filter( 'loop_shop_columns', 'loo2_loop_columns' );

/**
 * Change products per page
 */
function loo2_products_per_page() {
    return 35;
}
add_filter( 'loop_shop_per_page', 'loo2_products_per_page' );

/**
 * Remove default product hooks and add custom ones
 */
function loo2_wc_shop_loop_customizations() {
    // Remove default elements
    remove_action( 'woocommerce_before_shop_loop_item', 'woocommerce_template_loop_product_link_open', 10 );
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_product_link_close', 5 );
    remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_show_product_loop_sale_flash', 10 );
    remove_action( 'woocommerce_before_shop_loop_item_title', 'woocommerce_template_loop_product_thumbnail', 10 );
    remove_action( 'woocommerce_shop_loop_item_title', 'woocommerce_template_loop_product_title', 10 );
    remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_rating', 5 );
    remove_action( 'woocommerce_after_shop_loop_item_title', 'woocommerce_template_loop_price', 10 );
    remove_action( 'woocommerce_after_shop_loop_item', 'woocommerce_template_loop_add_to_cart', 10 );

    // Add custom product card
    add_action( 'woocommerce_before_shop_loop_item', 'loo2_product_card_start', 10 );
    add_action( 'woocommerce_before_shop_loop_item_title', 'loo2_product_thumbnail', 10 );
    add_action( 'woocommerce_shop_loop_item_title', 'loo2_product_title', 10 );
    add_action( 'woocommerce_after_shop_loop_item_title', 'loo2_product_meta', 10 );
    add_action( 'woocommerce_after_shop_loop_item', 'loo2_product_card_end', 20 );
}
add_action( 'woocommerce_init', 'loo2_wc_shop_loop_customizations' );

/**
 * Product card start wrapper
 */
function loo2_product_card_start() {
    global $product;
    $link = get_permalink( $product->get_id() );
    ?>
    <a href="<?php echo esc_url( $link ); ?>" class="product-card group mint-glow">
    <?php
}

/**
 * Custom product thumbnail with badges
 */
function loo2_product_thumbnail() {
    global $product;
    
    $image_id = $product->get_image_id();
    $image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'loo2-product-card' ) : wc_placeholder_img_src( 'loo2-product-card' );
    
    // Check for sale
    $on_sale = $product->is_on_sale();
    $sale_percentage = 0;
    
    if ( $on_sale && $product->get_regular_price() ) {
        $regular_price = (float) $product->get_regular_price();
        $sale_price = (float) $product->get_sale_price();
        if ( $regular_price > 0 ) {
            $sale_percentage = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
        }
    }
    
    // Check stock status
    $in_stock = $product->is_in_stock();
    
    // Get product region (custom field)
    $region = get_post_meta( $product->get_id(), '_loo2_region', true );
    $region = $region ? $region : 'GLOBAL';
    ?>
    <div class="relative rounded-lg overflow-hidden aspect-[3/4] mb-3">
        <img 
            alt="<?php echo esc_attr( $product->get_name() ); ?>" 
            class="w-full h-full object-cover group-hover:scale-110 transition-transform duration-500 <?php echo ! $in_stock ? 'grayscale opacity-60' : ''; ?>" 
            src="<?php echo esc_url( $image_url ); ?>"
            loading="lazy"
        />
        
        <?php if ( $region ) : ?>
            <div class="absolute top-2 right-2 badge-region"><?php echo esc_html( strtoupper( $region ) ); ?></div>
        <?php endif; ?>
        
        <?php if ( $on_sale && $sale_percentage > 0 ) : ?>
            <div class="absolute bottom-2 left-2 badge-discount">-<?php echo esc_html( $sale_percentage ); ?>%</div>
        <?php endif; ?>
        
        <?php if ( ! $in_stock ) : ?>
            <div class="absolute inset-0 bg-driffle-black/60 flex items-center justify-center p-4">
                <span class="bg-white/10 backdrop-blur-md text-cloud-white text-2xs font-black px-3 py-2 rounded-full border border-white/20">
                    <?php esc_html_e( 'بلغني عند التوفر', 'loo2' ); ?>
                </span>
            </div>
        <?php endif; ?>
    </div>
    <?php
}

/**
 * Custom product title
 */
function loo2_product_title() {
    global $product;
    ?>
    <h3 class="font-bold text-xs text-driffle-black dark:text-pure-white line-clamp-2 min-h-[32px] mb-2 leading-relaxed">
        <?php echo esc_html( $product->get_name() ); ?>
    </h3>
    <?php
}

/**
 * Product meta (type, price, add to cart icon)
 */
function loo2_product_meta() {
    global $product;
    
    // Get product type label (custom field)
    $type_label = get_post_meta( $product->get_id(), '_loo2_type_label', true );
    $type_label = $type_label ? $type_label : 'DIGITAL KEY';
    
    $in_stock = $product->is_in_stock();
    ?>
    <div class="mt-auto">
        <div class="text-2xs text-mint-green font-black uppercase mb-1">
            <?php echo esc_html( $type_label ); ?>
        </div>
        <div class="flex items-center justify-between">
            <?php if ( $in_stock ) : ?>
                <div class="font-black text-sm text-driffle-black dark:text-pure-white">
                    <?php echo wp_kses_post( $product->get_price_html() ); ?>
                </div>
                <span class="material-symbols-outlined text-mint-green text-lg opacity-0 group-hover:opacity-100 transition-opacity">
                    add_shopping_cart
                </span>
            <?php else : ?>
                <div class="font-black text-sm text-accent-red">
                    <?php esc_html_e( 'نفدت الكمية', 'loo2' ); ?>
                </div>
            <?php endif; ?>
        </div>
    </div>
    <?php
}

/**
 * Product card end wrapper
 */
function loo2_product_card_end() {
    echo '</a>';
}

/**
 * ==========================================================================
 * MINI CART (AJAX)
 * ==========================================================================
 */

/**
 * Mini cart AJAX fragments
 */
function loo2_cart_fragments( $fragments ) {
    ob_start();
    $cart_count = WC()->cart->get_cart_contents_count();
    $hidden_class = $cart_count > 0 ? '' : 'hidden';
    ?>
    <span class="loo2-cart-count bg-accent-red text-white font-bold rounded-full <?php echo esc_attr( $hidden_class ); ?>" style="position: absolute !important; top: -6px !important; right: -8px !important; width: 22px !important; height: 22px !important; min-width: 22px !important; padding: 0 !important; display: flex !important; align-items: center !important; justify-content: center !important; font-size: 13px !important; border-radius: 50% !important;">
        <?php echo esc_html( $cart_count ); ?>
    </span>
    <?php
    $fragments['.loo2-cart-count'] = ob_get_clean();

    ob_start();
    ?>
    <span class="loo2-cart-total"><?php echo wp_kses_post( WC()->cart->get_cart_subtotal() ); ?></span>
    <?php
    $fragments['.loo2-cart-total'] = ob_get_clean();

    return $fragments;
}
add_filter( 'woocommerce_add_to_cart_fragments', 'loo2_cart_fragments' );

/**
 * ==========================================================================
 * HELPER FUNCTIONS
 * ==========================================================================
 */

/**
 * Get best selling products
 *
 * @param int $limit Number of products to return.
 * @return array
 */
function loo2_get_best_sellers( $limit = 6 ) {
    $cache_key = 'loo2_best_sellers_' . $limit;
    $products  = get_transient( $cache_key );

    if ( false === $products ) {
        $products = wc_get_products(
            array(
                'limit'   => $limit,
                'orderby' => 'popularity',
                'order'   => 'DESC',
                'status'  => 'publish',
            )
        );
        set_transient( $cache_key, $products, HOUR_IN_SECONDS );
    }

    return $products;
}

/**
 * Get on sale products
 *
 * @param int $limit Number of products to return.
 * @return array
 */
function loo2_get_sale_products( $limit = 6 ) {
    $cache_key = 'loo2_sale_products_' . $limit;
    $products  = get_transient( $cache_key );

    if ( false === $products ) {
        $products = wc_get_products(
            array(
                'limit'   => $limit,
                'on_sale' => true,
                'status'  => 'publish',
            )
        );
        set_transient( $cache_key, $products, HOUR_IN_SECONDS );
    }

    return $products;
}

/**
 * Get recently viewed products from cookies
 *
 * @param int $limit Number of products to return.
 * @return array
 */
function loo2_get_recently_viewed( $limit = 6 ) {
    $viewed_products = array();

    if ( isset( $_COOKIE['loo2_recently_viewed'] ) ) {
        $viewed_products = array_filter( array_map( 'absint', explode( '|', sanitize_text_field( wp_unslash( $_COOKIE['loo2_recently_viewed'] ) ) ) ) );
    }

    if ( empty( $viewed_products ) ) {
        return array();
    }

    return wc_get_products(
        array(
            'include' => array_slice( $viewed_products, 0, $limit ),
            'orderby' => 'post__in',
            'status'  => 'publish',
        )
    );
}

/**
 * Track recently viewed products
 */
function loo2_track_product_view() {
    if ( ! is_singular( 'product' ) ) {
        return;
    }

    global $post;
    $product_id = $post->ID;

    $viewed_products = array();
    if ( isset( $_COOKIE['loo2_recently_viewed'] ) ) {
        $viewed_products = array_filter( array_map( 'absint', explode( '|', sanitize_text_field( wp_unslash( $_COOKIE['loo2_recently_viewed'] ) ) ) ) );
    }

    // Remove current product if already exists
    $viewed_products = array_diff( $viewed_products, array( $product_id ) );

    // Add current product to beginning
    array_unshift( $viewed_products, $product_id );

    // Keep only last 12 products
    $viewed_products = array_slice( $viewed_products, 0, 12 );

    // Set cookie for 30 days
    wc_setcookie( 'loo2_recently_viewed', implode( '|', $viewed_products ), time() + ( 30 * DAY_IN_SECONDS ) );
}
add_action( 'template_redirect', 'loo2_track_product_view' );

/**
 * Clear product caches when product is updated
 */
function loo2_clear_product_caches( $product_id ) {
    delete_transient( 'loo2_best_sellers_6' );
    delete_transient( 'loo2_sale_products_6' );
}
add_action( 'woocommerce_update_product', 'loo2_clear_product_caches' );
add_action( 'woocommerce_new_product', 'loo2_clear_product_caches' );

/**
 * ==========================================================================
 * MY ACCOUNT CUSTOMIZATIONS
 * ==========================================================================
 */

/**
 * Remove default WooCommerce My Account navigation wrapper
 * We use our own custom sidebar navigation
 */
remove_action( 'woocommerce_account_navigation', 'woocommerce_account_navigation' );

/**
 * Add custom wrapper class for My Account content
 */
add_action( 'woocommerce_before_account_navigation', function() {
    // We handle navigation in our custom my-account.php template
}, 1 );

/**
 * ==========================================================================
 * CART FRAGMENTS SUPPORT
 * ==========================================================================
 */

/**
 * Ensure WooCommerce AJAX cart functionality is enabled
 */
add_filter( 'woocommerce_add_to_cart_fragments', 'loo2_cart_fragments' );

/**
 * Support AJAX add to cart on archives
 */
add_filter( 'woocommerce_loop_add_to_cart_args', function( $args, $product ) {
    $args['class'] = isset( $args['class'] ) ? $args['class'] . ' ajax_add_to_cart' : 'ajax_add_to_cart';
    return $args;
}, 10, 2 );

/**
 * Enable AJAX add to cart for single products
 */
add_action( 'wp_footer', function() {
    if ( is_product() ) {
        ?>
        <script type="text/javascript">
            jQuery(function($) {
                // Ensure WooCommerce cart fragments are enabled
                if (typeof wc_add_to_cart_params !== 'undefined') {
                    console.log('WooCommerce cart params loaded:', wc_add_to_cart_params);
                }
                if (typeof wc_cart_fragments_params !== 'undefined') {
                    console.log('WooCommerce fragment params loaded:', wc_cart_fragments_params);
                }
            });
        </script>
        <?php
    }
} );

/**
 * Custom AJAX handler for adding to cart
 */
add_action( 'wp_ajax_loo2_add_to_cart', 'loo2_ajax_add_to_cart' );
add_action( 'wp_ajax_nopriv_loo2_add_to_cart', 'loo2_ajax_add_to_cart' );

function loo2_ajax_add_to_cart() {
    $product_id = apply_filters( 'woocommerce_add_to_cart_product_id', absint( $_POST['product_id'] ) );
    $quantity = empty( $_POST['quantity'] ) ? 1 : wc_stock_amount( $_POST['quantity'] );
    $variation_id = isset( $_POST['variation_id'] ) ? absint( $_POST['variation_id'] ) : 0;
    $passed_validation = apply_filters( 'woocommerce_add_to_cart_validation', true, $product_id, $quantity );
    $product_status = get_post_status( $product_id );
    
    // Debug logging
    error_log( 'LOO2 AJAX Add to Cart START' );
    error_log( 'product_id=' . $product_id . ', variation_id=' . $variation_id . ', quantity=' . $quantity );
    error_log( 'product_status=' . $product_status . ', passed_validation=' . ($passed_validation ? 'true' : 'false') );
    
    // Get variation attributes if this is a variation
    $variation = array();
    if ( $variation_id ) {
        $variation_obj = wc_get_product( $variation_id );
        error_log( 'variation_obj type: ' . ( $variation_obj ? $variation_obj->get_type() : 'null' ) );
        
        if ( $variation_obj && $variation_obj->is_type( 'variation' ) ) {
            $variation = $variation_obj->get_variation_attributes();
            error_log( 'variation attributes: ' . print_r( $variation, true ) );
        }
    }

    // Check if product is variable but no variation selected
    $product = wc_get_product( $product_id );
    error_log( 'main product type: ' . ( $product ? $product->get_type() : 'null' ) );
    
    if ( $product && $product->is_type( 'variable' ) && empty( $variation_id ) ) {
        error_log( 'ERROR: Variable product but no variation selected' );
        wp_send_json( array(
            'error' => true,
            'message' => __( 'Please select a variation.', 'loo2' )
        ) );
        wp_die();
    }

    if ( $passed_validation && 'publish' === $product_status ) {
        error_log( 'Attempting to add to cart...' );
        
        // Clear any existing notices before adding
        wc_clear_notices();
        
        $cart_item_key = WC()->cart->add_to_cart( $product_id, $quantity, $variation_id, $variation );
        
        error_log( 'cart_item_key result: ' . ( $cart_item_key ? $cart_item_key : 'false/empty' ) );
        
        if ( $cart_item_key ) {
            error_log( 'SUCCESS: Added to cart' );
            do_action( 'woocommerce_ajax_added_to_cart', $product_id );

            // Get refreshed fragments
            ob_start();
            wc_get_template( 'cart/mini-cart.php' );
            $mini_cart = ob_get_clean();
            
            $data = array(
                'fragments' => apply_filters( 'woocommerce_add_to_cart_fragments', array(
                    'div.widget_shopping_cart_content' => '<div class="widget_shopping_cart_content">' . $mini_cart . '</div>',
                ) ),
                'cart_hash' => WC()->cart->get_cart_hash(),
                'cart_quantity' => WC()->cart->get_cart_contents_count(),
            );
            
            wp_send_json( $data );
        } else {
            // Failed to add to cart - get error notices
            $notices = wc_get_notices( 'error' );
            error_log( 'FAILED to add to cart. Notices: ' . print_r( $notices, true ) );
            wc_clear_notices();
            
            $error_message = __( 'Error adding to cart.', 'loo2' );
            if ( ! empty( $notices ) && isset( $notices[0]['notice'] ) ) {
                $error_message = wp_strip_all_tags( $notices[0]['notice'] );
            }
            
            error_log( 'Returning error: ' . $error_message );
            
            wp_send_json( array(
                'error' => true,
                'message' => $error_message,
                'debug' => array(
                    'product_id' => $product_id,
                    'variation_id' => $variation_id,
                    'variation_attrs' => $variation
                )
            ) );
        }
    } else {
        error_log( 'BLOCKED: validation=' . ($passed_validation ? 'true' : 'false') . ', status=' . $product_status );
        wp_send_json( array(
            'error' => true,
            'message' => __( 'This product cannot be added to the cart.', 'loo2' ),
            'debug' => array(
                'passed_validation' => $passed_validation,
                'product_status' => $product_status
            )
        ) );
    }
    
    wp_die();
}



/**
 * Get lowest price for a specific attribute term from variations
 */
function loo2_get_term_price_from_variations( $product, $attribute_name, $term_slug ) {
    if ( ! $product->is_type( 'variable' ) ) {
        return '';
    }

    $min_price = null;
    $available_variations = $product->get_available_variations();

    foreach ( $available_variations as $variation ) {
        $attributes = $variation['attributes'];
        // Attribute keys are usually 'attribute_pa_color' or 'attribute_size'
        // We need to match loose key
        $match = false;
        foreach ( $attributes as $key => $value ) {
            // Check if key ends with attribute name (handle pa_ prefix)
            // Attributes in variation array are like 'attribute_pa_edition' => 'deluxe'
            // The passed $attribute_name might be 'pa_edition'
            if ( $key === 'attribute_' . $attribute_name && $value === $term_slug ) {
                $match = true;
                break;
            }
        }

        if ( $match ) {
             // Use display_price for tax compatibility
            $price = $variation['display_price'];
            if ( is_null( $min_price ) || $price < $min_price ) {
                $min_price = $price;
            }
        }
    }

    if ( ! is_null( $min_price ) ) {
        return wc_price( $min_price );
    }

    return '';
}

/**
 * ==========================================================================
 * CHECKOUT CUSTOMIZATIONS
 * ==========================================================================
 */
add_filter( 'woocommerce_checkout_fields', 'loo2_simplify_checkout_fields', 9999 );
function loo2_simplify_checkout_fields( $fields ) {
    // Remove all shipping fields
    unset( $fields['shipping'] );

    // Remove unwanted billing fields
    $fields_to_remove = array(
        'billing_company',
        'billing_last_name',
        'billing_country',
        'billing_address_1',
        'billing_address_2',
        'billing_city',
        'billing_state',
        'billing_postcode'
    );
    
    foreach ( $fields_to_remove as $field ) {
        unset( $fields['billing'][$field] );
    }

    // Remove order notes
    unset( $fields['order']['order_comments'] );

    // Customize remaining fields
    if ( isset( $fields['billing']['billing_first_name'] ) ) {
        $fields['billing']['billing_first_name']['label'] = __( 'الاسم', 'loo2' );
        $fields['billing']['billing_first_name']['class'] = array( 'form-row-wide' );
        // Also update placeholder if needed
        $fields['billing']['billing_first_name']['placeholder'] = __( 'الاسم الكامل', 'loo2' );
    }

    if ( isset( $fields['billing']['billing_phone'] ) ) {
        $fields['billing']['billing_phone']['required'] = false; // Make phone optional
        $fields['billing']['billing_phone']['class'] = array( 'form-row-wide' );
    }

    if ( isset( $fields['billing']['billing_email'] ) ) {
        $fields['billing']['billing_email']['class'] = array( 'form-row-wide' );
    }

    return $fields;
}

// Disable shipping requirements
add_filter( 'woocommerce_cart_needs_shipping_address', '__return_false' );
add_filter( 'woocommerce_cart_needs_shipping', '__return_false' );

// Completely hide the "Additional Information" section and order notes
add_filter( 'woocommerce_enable_order_notes_field', '__return_false', 9999 );

/**
 * Change "Billing details" title to "معلوماتك"
 */
add_filter( 'gettext', 'loo2_change_checkout_billing_title', 20, 3 );
function loo2_change_checkout_billing_title( $translated_text, $text, $domain ) {
    if ( 'woocommerce' === $domain && 'Billing details' === $text ) {
        $translated_text = __( 'معلوماتك', 'loo2' );
    }
    return $translated_text;
}

