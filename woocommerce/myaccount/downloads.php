<?php
/**
 * Downloads (My Library)
 *
 * Shows downloadable products or empty state
 * Based on Stitch AI design
 *
 * @package loo2
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 7.8.0
 */

defined( 'ABSPATH' ) || exit;

$downloads     = WC()->customer->get_downloadable_products();
$has_downloads = (bool) $downloads;
?>

<div class="mb-8">
	<h1 class="text-2xl font-black text-white mb-6"><?php esc_html_e( 'مكتبتي', 'loo2' ); ?></h1>
</div>

<?php do_action( 'woocommerce_before_account_downloads', $has_downloads ); ?>

<?php if ( $has_downloads ) : ?>

	<!-- Downloads Grid -->
	<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
		<?php foreach ( $downloads as $download ) : ?>
			<div class="bg-driffle-card rounded-xl border border-white/5 p-4 hover:bg-driffle-card-hover transition-colors group">
				
				<!-- Product Image -->
				<div class="aspect-video bg-black/30 rounded-lg mb-4 overflow-hidden">
					<?php 
					$product = wc_get_product( $download['product_id'] );
					if ( $product && $product->get_image_id() ) :
						echo $product->get_image( 'medium', array( 'class' => 'w-full h-full object-cover group-hover:scale-105 transition-transform duration-300' ) );
					else :
					?>
						<div class="w-full h-full flex items-center justify-center">
							<span class="material-symbols-outlined text-4xl text-gray-600">sports_esports</span>
						</div>
					<?php endif; ?>
				</div>

				<!-- Product Info -->
				<h3 class="text-white font-bold mb-2 line-clamp-2"><?php echo esc_html( $download['product_name'] ); ?></h3>
				
				<?php if ( $download['downloads_remaining'] !== '' ) : ?>
					<p class="text-xs text-gray-500 mb-3">
						<?php echo esc_html( sprintf( __( 'التنزيلات المتبقية: %s', 'loo2' ), $download['downloads_remaining'] ) ); ?>
					</p>
				<?php endif; ?>

				<!-- Download Button -->
				<a 
					href="<?php echo esc_url( $download['download_url'] ); ?>" 
					class="inline-flex items-center gap-2 w-full justify-center bg-mint-green hover:bg-mint-green-hover text-driffle-black font-bold px-4 py-2.5 rounded-lg transition-colors text-sm"
				>
					<span class="material-symbols-outlined text-[18px]">download</span>
					<?php esc_html_e( 'تحميل', 'loo2' ); ?>
				</a>
			</div>
		<?php endforeach; ?>
	</div>

<?php else : ?>

	<!-- Empty State -->
	<div class="flex flex-col items-center justify-center py-16 text-center loo2-empty-library-state">
		
		<!-- Bookshelf Illustration -->
		<div class="mb-8 scale-125">
			<div class="flex items-end justify-center gap-1 w-40 border-b-4 border-gray-500 pb-0 mb-5">
				<div class="w-3 h-16 bg-blue-400/80 rounded-sm"></div>
				<div class="w-3 h-16 bg-blue-300/80 rounded-sm mx-1"></div>
				<div class="w-3 h-16 bg-blue-500/80 rounded-sm transform rotate-6 ml-1"></div>
				<div class="w-12"></div>
				<div class="w-3 h-16 bg-blue-400/80 rounded-sm"></div>
				<div class="w-3 h-16 bg-blue-300/80 rounded-sm ml-1"></div>
				<div class="w-4 h-20 bg-red-600 rounded-sm ml-1"></div>
				<div class="w-3 h-16 bg-blue-500/80 rounded-sm ml-1"></div>
			</div>
			<div class="flex items-end justify-center gap-1 w-40 border-b-4 border-gray-500 pb-0">
				<div class="w-3 h-12 bg-blue-600/80 rounded-sm"></div>
				<div class="w-4 h-14 bg-red-700 rounded-sm ml-1"></div>
				<div class="w-4 h-14 bg-red-500 rounded-sm ml-1 transform -rotate-3"></div>
				<div class="w-3 h-12 bg-red-600/80 rounded-sm ml-1"></div>
				<div class="w-8"></div>
				<div class="w-3 h-12 bg-blue-300/80 rounded-sm"></div>
				<div class="w-3 h-12 bg-blue-400/80 rounded-sm ml-1"></div>
				<div class="w-4 h-16 bg-blue-500/80 rounded-sm ml-2 transform rotate-12 origin-bottom-left"></div>
				<div class="w-8 h-14 bg-blue-300/80 rounded-sm ml-1"></div>
			</div>
		</div>

		<h2 class="text-2xl font-bold text-white mb-2"><?php esc_html_e( 'المكتبة فارغة!', 'loo2' ); ?></h2>
		<p class="text-gray-400 mb-8 max-w-sm mx-auto"><?php esc_html_e( 'تفضل وأضف بعض الأشياء الرائعة إليها.', 'loo2' ); ?></p>
		
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="flex items-center gap-2 bg-subscribe-blue hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-bold transition-all shadow-lg shadow-blue-500/20">
			<span class="material-symbols-outlined text-[20px]">storefront</span>
			<?php esc_html_e( 'اذهب للمتجر', 'loo2' ); ?>
		</a>
	</div>

<?php endif; ?>

<?php do_action( 'woocommerce_after_account_downloads', $has_downloads ); ?>
