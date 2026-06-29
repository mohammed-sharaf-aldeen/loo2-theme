<?php
/**
 * My Account Dashboard
 *
 * Welcome page with quick stats
 * Based on Stitch AI design
 *
 * @package loo2
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 4.4.0
 */

defined( 'ABSPATH' ) || exit;

$current_user = wp_get_current_user();
$orders_count = wc_get_customer_order_count( $current_user->ID );
$downloads    = WC()->customer->get_downloadable_products();
$downloads_count = count( $downloads );
?>

<div class="mb-8">
	<h1 class="text-2xl font-black text-white mb-2">
		<?php echo esc_html( sprintf( __( 'مرحباً، %s!', 'loo2' ), $current_user->display_name ) ); ?>
	</h1>
	<p class="text-gray-400"><?php esc_html_e( 'من لوحة التحكم يمكنك إدارة حسابك ومتابعة طلباتك.', 'loo2' ); ?></p>
</div>

<!-- Quick Stats -->
<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 mb-8">
	
	<!-- Orders Count -->
	<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="bg-driffle-card rounded-xl border border-white/5 p-6 hover:bg-driffle-card-hover transition-colors group">
		<div class="flex items-center gap-4">
			<div class="w-12 h-12 bg-subscribe-blue/20 rounded-lg flex items-center justify-center">
				<span class="material-symbols-outlined text-subscribe-blue text-2xl">shopping_bag</span>
			</div>
			<div>
				<p class="text-3xl font-black text-white"><?php echo esc_html( $orders_count ); ?></p>
				<p class="text-sm text-gray-400"><?php esc_html_e( 'طلباتي', 'loo2' ); ?></p>
			</div>
		</div>
	</a>
	
	<!-- Downloads Count -->
	<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'downloads' ) ); ?>" class="bg-driffle-card rounded-xl border border-white/5 p-6 hover:bg-driffle-card-hover transition-colors group">
		<div class="flex items-center gap-4">
			<div class="w-12 h-12 bg-mint-green/20 rounded-lg flex items-center justify-center">
				<span class="material-symbols-outlined text-mint-green text-2xl">sports_esports</span>
			</div>
			<div>
				<p class="text-3xl font-black text-white"><?php echo esc_html( $downloads_count ); ?></p>
				<p class="text-sm text-gray-400"><?php esc_html_e( 'مكتبتي', 'loo2' ); ?></p>
			</div>
		</div>
	</a>
	
	<!-- Profile -->
	<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>" class="bg-driffle-card rounded-xl border border-white/5 p-6 hover:bg-driffle-card-hover transition-colors group">
		<div class="flex items-center gap-4">
			<div class="w-12 h-12 bg-purple-500/20 rounded-lg flex items-center justify-center">
				<span class="material-symbols-outlined text-purple-400 text-2xl">account_circle</span>
			</div>
			<div>
				<p class="text-lg font-bold text-white truncate"><?php echo esc_html( $current_user->user_email ); ?></p>
				<p class="text-sm text-gray-400"><?php esc_html_e( 'تعديل الملف الشخصي', 'loo2' ); ?></p>
			</div>
		</div>
	</a>

</div>

<!-- Quick Actions -->
<div class="bg-driffle-card rounded-xl border border-white/5 p-6">
	<h2 class="text-lg font-bold text-white mb-4"><?php esc_html_e( 'إجراءات سريعة', 'loo2' ); ?></h2>
	<div class="flex flex-wrap gap-3">
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="inline-flex items-center gap-2 bg-mint-green hover:bg-mint-green-hover text-driffle-black font-bold px-5 py-2.5 rounded-lg transition-colors text-sm">
			<span class="material-symbols-outlined text-[18px]">storefront</span>
			<?php esc_html_e( 'تصفح المتجر', 'loo2' ); ?>
		</a>
		<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" class="inline-flex items-center gap-2 bg-white/10 hover:bg-white/20 text-white font-bold px-5 py-2.5 rounded-lg transition-colors text-sm border border-white/10">
			<span class="material-symbols-outlined text-[18px]">shopping_cart</span>
			<?php esc_html_e( 'عربة التسوق', 'loo2' ); ?>
		</a>
	</div>
</div>

<?php
/**
 * My Account dashboard.
 *
 * @since 2.6.0
 */
do_action( 'woocommerce_account_dashboard' );

