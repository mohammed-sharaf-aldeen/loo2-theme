<?php
require('../../../wp-load.php');

function create_woo_global_attribute($label, $slug) {
    global $wpdb;

    // Check if attribute exists
    $attribute_id = wc_attribute_taxonomy_id_by_name($slug);
    if ($attribute_id) {
        echo "Attribute '$label' ($slug) already exists with ID $attribute_id.\n";
        return;
    }

    $args = array(
        'name'         => $label,
        'slug'         => $slug,
        'type'         => 'select',
        'order_by'     => 'menu_order',
        'has_archives' => false,
    );

    $insert_id = wc_create_attribute($args);
    if (is_wp_error($insert_id)) {
        echo "Failed to create attribute '$label': " . $insert_id->get_error_message() . "\n";
    } else {
        echo "Successfully created attribute '$label' with ID $insert_id.\n";
        // Register taxonomy immediately so terms can be added
        $taxonomy_name = wc_attribute_taxonomy_name($slug);
        register_taxonomy($taxonomy_name, apply_filters('woocommerce_taxonomy_objects_' . $taxonomy_name, array('product')), apply_filters('woocommerce_taxonomy_args_' . $taxonomy_name, array(
            'labels'       => array(
                'name' => $label,
            ),
            'hierarchical' => true,
            'show_ui'      => false,
            'query_var'    => true,
            'rewrite'      => false,
        )));
    }
}

create_woo_global_attribute('المنصة', 'platform');
create_woo_global_attribute('المنطقة', 'region');

// Now loop products to sync them with global attributes instead of local string attributes
$args = array(
    'post_type'      => 'product',
    'posts_per_page' => -1,
);
$products = get_posts( $args );

foreach ( $products as $post ) {
    $product_id = $post->ID;
    $product = wc_get_product( $product_id );
    if ( ! $product ) continue;
    
    $attributes = $product->get_attributes();
    $needs_save = false;

    // Remove local string attributes if they exist
    if ( isset( $attributes['المنصة'] ) ) {
        unset( $attributes['المنصة'] );
        $needs_save = true;
    }
    if ( isset( $attributes['المنطقة'] ) ) {
        unset( $attributes['المنطقة'] );
        $needs_save = true;
    }
    
    // 1. Sync Platform
    $platform = get_post_meta($product_id, '_g2a_platform', true);
    if (!empty($platform)) {
        $term = get_term_by('name', $platform, 'pa_platform');
        if (!$term) {
            $term_info = wp_insert_term($platform, 'pa_platform');
            $term_id = !is_wp_error($term_info) ? $term_info['term_id'] : false;
        } else {
            $term_id = $term->term_id;
        }
        if ($term_id) {
            wp_set_object_terms($product_id, (int) $term_id, 'pa_platform', false);
            $platform_attr = new WC_Product_Attribute();
            $platform_attr->set_id(wc_attribute_taxonomy_id_by_name('pa_platform'));
            $platform_attr->set_name('pa_platform');
            $platform_attr->set_options([(int) $term_id]);
            $platform_attr->set_visible(true);
            $platform_attr->set_variation(false);
            $attributes['pa_platform'] = $platform_attr;
            $needs_save = true;
        }
    }

    // 2. Sync Region
    $region = get_post_meta($product_id, '_g2a_region', true);
    if (!empty($region)) {
        $term = get_term_by('name', $region, 'pa_region');
        if (!$term) {
            $term_info = wp_insert_term($region, 'pa_region');
            $term_id = !is_wp_error($term_info) ? $term_info['term_id'] : false;
        } else {
            $term_id = $term->term_id;
        }
        if ($term_id) {
            wp_set_object_terms($product_id, (int) $term_id, 'pa_region', false);
            $region_attr = new WC_Product_Attribute();
            $region_attr->set_id(wc_attribute_taxonomy_id_by_name('pa_region'));
            $region_attr->set_name('pa_region');
            $region_attr->set_options([(int) $term_id]);
            $region_attr->set_visible(true);
            $region_attr->set_variation(false);
            $attributes['pa_region'] = $region_attr;
            $needs_save = true;
        }
    }

    if ( $needs_save ) {
        $product->set_attributes( $attributes );
        $product->save();
    }
}
echo "Finished setting up correct WC product taxonomy terms.";
