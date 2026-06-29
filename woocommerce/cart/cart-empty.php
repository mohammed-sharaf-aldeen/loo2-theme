<?php
/**
 * Empty cart page
 *
 * Custom empty cart template matching Driffle design
 *
 * @package loo2
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.0.1
 */

defined( 'ABSPATH' ) || exit;
?>

<div class="loo2-cart-empty bg-driffle-black min-h-[60vh] flex items-center justify-center">
	<div class="container-loo2">
		<div class="text-center max-w-md mx-auto py-16">
			
			<!-- Empty Cart Icon -->
			<div class="w-32 h-32 mx-auto mb-8 rounded-full bg-white/5 flex items-center justify-center">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1" stroke="currentColor" class="w-16 h-16 text-gray-500">
					<path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z" />
				</svg>
			</div>
			
			<!-- Empty Cart Message -->
			<h1 class="text-white text-2xl font-bold mb-3"><?php esc_html_e( 'سلتك فارغة', 'loo2' ); ?></h1>
			<p class="text-gray-400 mb-8"><?php esc_html_e( 'لم تقم بإضافة أي منتجات إلى سلتك بعد. استكشف متجرنا واكتشف أفضل الألعاب!', 'loo2' ); ?></p>
			
			<!-- Browse Shop Button -->
			<?php if ( wc_get_page_id( 'shop' ) > 0 ) : ?>
				<a href="<?php echo esc_url( apply_filters( 'woocommerce_return_to_shop_redirect', wc_get_page_permalink( 'shop' ) ) ); ?>" class="inline-flex items-center gap-2 bg-mint-green hover:bg-mint-green-hover text-driffle-black font-bold py-4 px-8 rounded-lg transition-colors">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
						<path fill-rule="evenodd" d="M7.5 6v.75H5.513c-.96 0-1.764.724-1.865 1.679l-1.263 12A1.875 1.875 0 004.25 22.5h15.5a1.875 1.875 0 001.865-2.071l-1.263-12a1.875 1.875 0 00-1.865-1.679H16.5V6a4.5 4.5 0 10-9 0zM12 3a3 3 0 00-3 3v.75h6V6a3 3 0 00-3-3zm-3 8.25a3 3 0 106 0v-.75a.75.75 0 011.5 0v.75a4.5 4.5 0 11-9 0v-.75a.75.75 0 011.5 0v.75z" clip-rule="evenodd" />
					</svg>
					<?php esc_html_e( 'تصفح المتجر', 'loo2' ); ?>
				</a>
			<?php endif; ?>
			
			<?php do_action( 'woocommerce_cart_is_empty' ); ?>
		</div>
	</div>
</div>
