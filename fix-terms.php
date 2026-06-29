<?php
require('../../../wp-load.php');

// We need to re-sync all products, making sure they use the correct taxonomy terms
$args = array(
    'post_type'      => 'product',
    'posts_per_page' => -1,
);
$products = get_posts( $args );
$count = 0;

foreach ( $products as $post ) {
    $product_id = $post->ID;
    $product = wc_get_product( $product_id );
    if ( ! $product ) continue;
    
    $attributes = $product->get_attributes();
    $needs_save = false;
    
    // 1. Sync Platform
    $platform = get_post_meta($product_id, '_g2a_platform', true);
    if (!empty($platform)) {
        if (!taxonomy_exists('pa_platform')) {
            register_taxonomy('pa_platform', ['product'], ['hierarchical' => true]);
        }
        $term = get_term_by('name', $platform, 'pa_platform');
        if (!$term) {
            $term_info = wp_insert_term($platform, 'pa_platform');
            $term_id = !is_wp_error($term_info) ? $term_info['term_id'] : false;
        } else {
            $term_id = $term->term_id;
        }

        if ($term_id) {
            // WordPress needs the term slug or ID array for wp_set_object_terms
            wp_set_object_terms($product_id, [(int)$term_id], 'pa_platform', false);
            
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
        if (!taxonomy_exists('pa_region')) {
            register_taxonomy('pa_region', ['product'], ['hierarchical' => true]);
        }
        $term = get_term_by('name', $region, 'pa_region');
        if (!$term) {
            $term_info = wp_insert_term($region, 'pa_region');
            $term_id = !is_wp_error($term_info) ? $term_info['term_id'] : false;
        } else {
            $term_id = $term->term_id;
        }

        if ($term_id) {
            // WordPress needs the term slug or ID array for wp_set_object_terms
            wp_set_object_terms($product_id, [(int)$term_id], 'pa_region', false);
            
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
        $count++;
    }
}
echo "Synced term combinations for $count products.\n";
