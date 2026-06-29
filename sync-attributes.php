<?php
require_once('../../../wp-load.php');

$args = array(
    'post_type' => 'product',
    'posts_per_page' => -1,
    'post_status' => 'any'
);

$posts = get_posts($args);
$count = 0;

foreach ($posts as $post) {
    $product_id = $post->ID;
    $product = wc_get_product($product_id);
    if (!$product) continue;
    
    $attributes = $product->get_attributes();
    $needs_save = false;

    // Map platforms
    $platform = get_post_meta($product_id, '_g2a_platform', true);
    if (!$platform) $platform = get_post_meta($product_id, '_loo2_platform', true);
    
    if ($platform) {
        if (!taxonomy_exists('pa_platform')) {
            register_taxonomy('pa_platform', array('product'));
        }
        
        $term = get_term_by('name', $platform, 'pa_platform');
        if (!$term) {
            $term_info = wp_insert_term($platform, 'pa_platform');
            if (is_array($term_info) && !is_wp_error($term_info)) {
                $term_id = $term_info['term_id'];
            } else {
                $term_id = false;
            }
        } else {
            $term_id = $term->term_id;
        }
        
        if ($term_id) {
            wp_set_object_terms($product_id, (int)$term_id, 'pa_platform', false);
            
            $attribute = new WC_Product_Attribute();
            $attribute->set_id(wc_attribute_taxonomy_id_by_name('pa_platform'));
            $attribute->set_name('pa_platform');
            $attribute->set_options(array($term_id));
            $attribute->set_position(0);
            $attribute->set_visible(true);
            $attribute->set_variation(false);
            $attributes['pa_platform'] = $attribute;
            $needs_save = true;
        }
    }

    // Map Region
    $region = get_post_meta($product_id, '_g2a_region', true);
    if (!$region) $region = get_post_meta($product_id, '_loo2_region', true);
    
    if ($region) {
        if (!taxonomy_exists('pa_region')) {
            register_taxonomy('pa_region', array('product'));
        }
        
        $term = get_term_by('name', $region, 'pa_region');
        if (!$term) {
            $term_info = wp_insert_term($region, 'pa_region');
            if (is_array($term_info) && !is_wp_error($term_info)) {
                $term_id = $term_info['term_id'];
            } else {
                $term_id = false;
            }
        } else {
            $term_id = $term->term_id;
        }
        
        if ($term_id) {
            wp_set_object_terms($product_id, (int)$term_id, 'pa_region', false);
            
            $attribute = new WC_Product_Attribute();
            $attribute->set_id(wc_attribute_taxonomy_id_by_name('pa_region'));
            $attribute->set_name('pa_region');
            $attribute->set_options(array($term_id));
            $attribute->set_position(1);
            $attribute->set_visible(true);
            $attribute->set_variation(false);
            $attributes['pa_region'] = $attribute;
            $needs_save = true;
        }
    }


    if ($needs_save) {
        $product->set_attributes($attributes);
        $product->save();
        $count++;
    }
}
echo "Synced attributes for " . $count . " products.";
