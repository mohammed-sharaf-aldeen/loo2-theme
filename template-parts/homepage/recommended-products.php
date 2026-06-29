<?php
/**
 * Recommended Products Section (Homepage)
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Only show if WooCommerce is active
if ( ! function_exists( 'wc_get_products' ) ) {
	return;
}

// Get featured or random products
$products = wc_get_products(
	array(
		'limit'    => 12,
		'featured' => true,
		'status'   => 'publish',
	)
);

// If no featured products, get random
if ( empty( $products ) ) {
	$products = wc_get_products(
		array(
			'limit'   => 12,
			'orderby' => 'rand',
			'status'  => 'publish',
		)
	);
}

if ( empty( $products ) ) {
	return;
}
?>

<section class="w-full bg-white dark:bg-driffle-black py-16 border-b border-gray-200 dark:border-white/5 transition-colors duration-300">
	<div class="container-loo2">
		
		<?php
		get_template_part(
			'template-parts/components/section',
			'header',
			array(
				'title'         => __( 'مقترح لك', 'loo2' ),
				'show_arrows'   => true,
				'view_all_link' => wc_get_page_permalink( 'shop' ),
			)
		);
		?>
		
		<div class="product-slider splide" id="recommended-slider">
			<div class="splide__track">
				<ul class="splide__list">
					<?php foreach ( $products as $product ) : ?>
						<li class="splide__slide">
							<?php
							get_template_part(
								'template-parts/components/product',
								'card',
								array( 'product' => $product )
							);
							?>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		
	</div>
</section>
