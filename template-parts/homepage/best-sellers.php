<?php
/**
 * Best Sellers Section (Homepage)
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Only show if WooCommerce is active
if ( ! function_exists( 'loo2_get_best_sellers' ) ) {
	return;
}

// Get best selling products
$products = loo2_get_best_sellers( 12 );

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
				'title'         => __( 'الأكثر مبيعاً', 'loo2' ),
				'show_arrows'   => true,
				'view_all_link' => wc_get_page_permalink( 'shop' ),
			)
		);
		?>
		
		<div class="product-slider splide" id="best-sellers-slider">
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
