<?php
/**
 * Sync G2A Custom Meta to WooCommerce Attributes automatically.
 */
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

function loo2_sync_g2a_meta_to_attributes( $post_id, $post, $update ) {
    // Only run for products
    if ( $post->post_type !== 'product' ) {
        return;
    }
    
    // Prevent infinite loops if product->save() is called
    remove_action( 'save_post', 'loo2_sync_g2a_meta_to_attributes', 99, 3 );
    
    $product = wc_get_product( $post_id );
    if ( ! $product ) {
        add_action( 'save_post', 'loo2_sync_g2a_meta_to_attributes', 99, 3 );
        return;
    }

    $attributes = $product->get_attributes();
    $needs_save = false;

    // Clean up localized string attributes
    if ( isset($attributes['المنطقة']) ) {
        unset($attributes['المنطقة']);
        $needs_save = true;
    }
    if ( isset($attributes['المنصة']) ) {
        unset($attributes['المنصة']);
        $needs_save = true;
    }

    // 1. Sync Platform
    $platform = get_post_meta( $post_id, '_g2a_platform', true ) ?: get_post_meta( $post_id, '_loo2_platform', true );
    if ( ! empty( $platform ) ) {
        if ( ! taxonomy_exists( 'pa_platform' ) ) {
            register_taxonomy( 'pa_platform', array( 'product' ) );
        }
        
        $term = get_term_by( 'name', $platform, 'pa_platform' );
        if ( ! $term ) {
            $term_info = wp_insert_term( $platform, 'pa_platform' );
            if ( ! is_wp_error( $term_info ) ) {
                $term_id = $term_info['term_id'];
            } else {
                $term_id = false;
            }
        } else {
            $term_id = $term->term_id;
        }

        if ( $term_id ) {
            wp_set_object_terms( $post_id, (int) $term_id, 'pa_platform', false );
            $attr_id = wc_attribute_taxonomy_id_by_name( 'pa_platform' );
            if($attr_id) {
                $attribute = new WC_Product_Attribute();
                $attribute->set_id( $attr_id );
                $attribute->set_name( 'pa_platform' );
                $attribute->set_options( array( (int)$term_id ) );
                $attribute->set_position( 0 );
                $attribute->set_visible( true );
                $attribute->set_variation( false );
                $attributes['pa_platform'] = $attribute;
                $needs_save = true;
            }
        }
    }

    // 2. Sync Region
    $region = get_post_meta( $post_id, '_g2a_region', true ) ?: get_post_meta( $post_id, '_loo2_region', true );
    if ( ! empty( $region ) ) {
        if ( ! taxonomy_exists( 'pa_region' ) ) {
            register_taxonomy( 'pa_region', array( 'product' ) );
        }
        
        $term = get_term_by( 'name', $region, 'pa_region' );
        if ( ! $term ) {
            $term_info = wp_insert_term( $region, 'pa_region' );
            if ( ! is_wp_error( $term_info ) ) {
                $term_id = $term_info['term_id'];
            } else {
                $term_id = false;
            }
        } else {
            $term_id = $term->term_id;
        }

        if ( $term_id ) {
            wp_set_object_terms( $post_id, (int) $term_id, 'pa_region', false );
            $attr_id = wc_attribute_taxonomy_id_by_name( 'pa_region' );
            if($attr_id) {
                $attribute = new WC_Product_Attribute();
                $attribute->set_id( $attr_id );
                $attribute->set_name( 'pa_region' );
                $attribute->set_options( array( (int)$term_id ) );
                $attribute->set_position( 1 );
                $attribute->set_visible( true );
                $attribute->set_variation( false );
                $attributes['pa_region'] = $attribute;
                $needs_save = true;
            }
        }
    }

    if ( $needs_save ) {
        $product->set_attributes( $attributes );
        $product->save();
    }
    
    add_action( 'save_post', 'loo2_sync_g2a_meta_to_attributes', 99, 3 );
}
add_action( 'save_post', 'loo2_sync_g2a_meta_to_attributes', 99, 3 );
