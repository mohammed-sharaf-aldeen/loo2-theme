<?php
/**
 * Product Card Component
 *
 * Reusable product card matching the design
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Expect $product to be passed as arg or use global
if ( isset( $args['product'] ) ) {
	$product = $args['product'];
} else {
	global $product;
}

if ( ! $product || ! is_a( $product, 'WC_Product' ) ) {
	return;
}

$product_id   = $product->get_id();
$product_link = get_permalink( $product_id );
$image_id     = $product->get_image_id();
$image_url    = $image_id ? wp_get_attachment_image_url( $image_id, 'loo2-product-card' ) : wc_placeholder_img_src( 'loo2-product-card' );

// Check for sale
$on_sale         = $product->is_on_sale();
$sale_percentage = 0;

if ( $on_sale && $product->get_regular_price() ) {
	$regular_price = (float) $product->get_regular_price();
	$sale_price    = (float) $product->get_sale_price();
	if ( $regular_price > 0 ) {
		$sale_percentage = round( ( ( $regular_price - $sale_price ) / $regular_price ) * 100 );
	}
}

// Stock status
$in_stock = $product->is_in_stock();

// Custom fields
$region     = get_post_meta( $product_id, '_loo2_region', true );
$region     = $region ? $region : 'GLOBAL';
$type_label = get_post_meta( $product_id, '_loo2_type_label', true );
$type_label = $type_label ? $type_label : 'DIGITAL KEY';

// Check if out of stock style needed
$out_of_stock_class = '';
?>

<div class="product-card group relative flex flex-col h-full rounded-lg border border-[#353535] bg-transparent hover:bg-[#161616] transition-all duration-300 overflow-hidden <?php echo esc_attr( $out_of_stock_class ); ?>">
	
	<!-- Product Image -->
	<a href="<?php echo esc_url( $product_link ); ?>" class="block relative overflow-hidden aspect-[5/7]">
		<img 
			alt="<?php echo esc_attr( $product->get_name() ); ?>" 
			class="w-full h-full object-cover transition-transform duration-500" 
			src="<?php echo esc_url( $image_url ); ?>"
			loading="lazy"
		/>
	</a>
	
	<!-- Product Info -->
	<div class="flex flex-col flex-grow p-[12px] bg-transparent">
		
		<!-- Price & Discount (Moved to Top) -->
		<div class="mb-2">
			<div class="flex items-end justify-between">
				<div class="flex flex-col">
					<span class="text-[12px] text-[#8F8F8F] mb-[6px] leading-none"><?php esc_html_e( 'يبدأ من', 'loo2' ); ?></span>
					<div class="font-onest font-semibold text-[20px] text-black dark:text-white group-hover:text-white leading-none [&_svg]:fill-current [&_svg]:inline-block [&_svg]:h-[1em] [&_svg]:w-auto [&_del]:hidden [&_ins]:no-underline">
						<?php echo wc_price( $product->get_price() ); ?>
					</div>
				</div>

				<?php if ( $on_sale && $sale_percentage > 0 ) : ?>
					<div class="bg-[#2C2C2E] text-[#00FFA3] text-xs font-bold px-1.5 py-0.5 rounded border border-[#3A3A3C]">
						-<?php echo esc_html( $sale_percentage ); ?>%
					</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- Title -->
		<h3 dir="ltr" class="font-onest font-medium text-[14px] text-[#8F8F8F] line-clamp-2 min-h-[42px] mb-[4px] leading-snug">
			<a href="<?php echo esc_url( $product_link ); ?>" class="hover:text-mint-green transition-colors">
				<?php echo esc_html( $product->get_name() ); ?>
			</a>
		</h3>

		<!-- Region Label (Moved to Bottom) -->
		<div class="flex items-center gap-1.5" dir="ltr">
			<span class="font-onest text-[14px] text-mint-green font-bold"><?php echo esc_html( $region ); ?></span>
		</div>
	</div>
</div>
