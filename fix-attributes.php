<?php
require('../../../wp-load.php');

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
    
    // Remove old pa_platform and pa_region if they exist
    if ( isset( $attributes['pa_platform'] ) ) {
        unset( $attributes['pa_platform'] );
        wp_set_object_terms( $product_id, array(), 'pa_platform' );
        $needs_save = true;
    }
    if ( isset( $attributes['pa_region'] ) ) {
        unset( $attributes['pa_region'] );
        wp_set_object_terms( $product_id, array(), 'pa_region' );
        $needs_save = true;
    }
    
    // 1. Sync Platform
    $platform = get_post_meta( $product_id, '_g2a_platform', true ) ?: get_post_meta( $product_id, '_loo2_platform', true );
    if ( ! empty( $platform ) ) {
        $attribute = new WC_Product_Attribute();
        $attribute->set_id( 0 ); // Custom attribute
        $attribute->set_name( 'المنصة' );
        $attribute->set_options( array( $platform ) );
        $attribute->set_position( 0 );
        $attribute->set_visible( true );
        $attribute->set_variation( false );
        
        $attributes['المنصة'] = $attribute;
        $needs_save = true;
    }

    // 2. Sync Region
    $region = get_post_meta( $product_id, '_g2a_region', true ) ?: get_post_meta( $product_id, '_loo2_region', true );
    if ( ! empty( $region ) ) {
        $attribute = new WC_Product_Attribute();
        $attribute->set_id( 0 ); // Custom attribute
        $attribute->set_name( 'المنطقة' );
        $attribute->set_options( array( $region ) );
        $attribute->set_position( 1 );
        $attribute->set_visible( true );
        $attribute->set_variation( false );
        
        $attributes['المنطقة'] = $attribute;
        $needs_save = true;
    }

    if ( $needs_save ) {
        $product->set_attributes( $attributes );
        $product->save();
        $count++;
    }
}
echo "Updated $count products.";
