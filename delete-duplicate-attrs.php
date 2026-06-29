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

    // Remove local string attributes if they exist
    if ( isset( $attributes['المنصة'] ) ) {
        unset( $attributes['المنصة'] );
        $needs_save = true;
    }
    if ( isset( $attributes['المنطقة'] ) ) {
        unset( $attributes['المنطقة'] );
        $needs_save = true;
    }

    if ( $needs_save ) {
        $product->set_attributes( $attributes );
        $product->save();
        $count++;
    }
}
echo "Removed isolated string attributes from $count products.\n";
