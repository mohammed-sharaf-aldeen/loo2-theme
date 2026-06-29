<?php
/**
 * Orders page
 *
 * Shows orders list or empty state
 * Based on Stitch AI design
 *
 * @package loo2
 */

defined( 'ABSPATH' ) || exit;

$customer_orders = wc_get_orders(
	apply_filters(
		'woocommerce_my_account_my_orders_query',
		array(
			'customer' => get_current_user_id(),
			'page'     => 1,
			'paginate' => true,
		)
	)
);

$has_orders = 0 < $customer_orders->total;
?>

<div class="mb-8">
	<h1 class="text-2xl font-black text-white mb-6"><?php esc_html_e( 'طلباتي', 'loo2' ); ?></h1>
</div>

<?php do_action( 'woocommerce_before_account_orders', $has_orders ); ?>

<?php if ( $has_orders ) : ?>

	<!-- Orders Table -->
	<div class="bg-driffle-card rounded-xl border border-white/5 overflow-hidden">
		<table class="w-full text-sm">
			<thead class="bg-white/5 text-gray-400 text-xs uppercase">
				<tr>
					<th class="px-6 py-4 text-right font-bold"><?php esc_html_e( 'رقم الطلب', 'loo2' ); ?></th>
					<th class="px-6 py-4 text-right font-bold"><?php esc_html_e( 'التاريخ', 'loo2' ); ?></th>
					<th class="px-6 py-4 text-right font-bold"><?php esc_html_e( 'الحالة', 'loo2' ); ?></th>
					<th class="px-6 py-4 text-right font-bold"><?php esc_html_e( 'المجموع', 'loo2' ); ?></th>
					<th class="px-6 py-4 text-right font-bold"><?php esc_html_e( 'الإجراءات', 'loo2' ); ?></th>
				</tr>
			</thead>
			<tbody class="divide-y divide-white/5">
				<?php
				foreach ( $customer_orders->orders as $customer_order ) :
					$order      = wc_get_order( $customer_order );
					$item_count = $order->get_item_count() - $order->get_item_count_refunded();
					
					// Status colors
					$status = $order->get_status();
					$status_colors = array(
						'completed'  => 'bg-green-500/20 text-green-400',
						'processing' => 'bg-blue-500/20 text-blue-400',
						'on-hold'    => 'bg-yellow-500/20 text-yellow-400',
						'pending'    => 'bg-orange-500/20 text-orange-400',
						'cancelled'  => 'bg-red-500/20 text-red-400',
						'refunded'   => 'bg-purple-500/20 text-purple-400',
						'failed'     => 'bg-red-500/20 text-red-400',
					);
					$status_class = isset( $status_colors[ $status ] ) ? $status_colors[ $status ] : 'bg-gray-500/20 text-gray-400';
					?>
					<tr class="hover:bg-white/5 transition-colors">
						<td class="px-6 py-4">
							<a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="text-mint-green font-bold hover:underline">
								#<?php echo esc_html( $order->get_order_number() ); ?>
							</a>
						</td>
						<td class="px-6 py-4 text-gray-400">
							<time datetime="<?php echo esc_attr( $order->get_date_created()->date( 'c' ) ); ?>">
								<?php echo esc_html( wc_format_datetime( $order->get_date_created() ) ); ?>
							</time>
						</td>
						<td class="px-6 py-4">
							<span class="inline-flex px-2.5 py-1 rounded text-xs font-bold <?php echo esc_attr( $status_class ); ?>">
								<?php echo esc_html( wc_get_order_status_name( $status ) ); ?>
							</span>
						</td>
						<td class="px-6 py-4 text-white font-bold">
							<?php echo wp_kses_post( $order->get_formatted_order_total() ); ?>
						</td>
						<td class="px-6 py-4">
							<a href="<?php echo esc_url( $order->get_view_order_url() ); ?>" class="text-gray-400 hover:text-white transition-colors">
								<span class="material-symbols-outlined text-[20px]">visibility</span>
							</a>
						</td>
					</tr>
				<?php endforeach; ?>
			</tbody>
		</table>
	</div>

	<?php if ( 1 < $customer_orders->max_num_pages ) : ?>
		<!-- Pagination -->
		<div class="mt-6">
			<?php // Add pagination if needed ?>
		</div>
	<?php endif; ?>

<?php else : ?>

	<!-- Empty State -->
	<div class="flex flex-col items-center justify-center py-16 text-center">
		
		<!-- Illustration -->
		<div class="mb-8 relative w-48 h-48 opacity-90">
			<div class="flex items-end justify-center gap-1 absolute bottom-24 w-full px-8">
				<div class="w-3 h-14 bg-blue-400/80 rounded-sm"></div>
				<div class="w-3 h-14 bg-blue-400/60 rounded-sm"></div>
				<div class="w-3 h-14 bg-blue-400/40 rounded-sm"></div>
				<div class="w-3 h-16 bg-blue-500/90 rounded-sm transform rotate-12 origin-bottom-right ml-1"></div>
				<div class="w-3 h-14 bg-blue-400/70 rounded-sm ml-2"></div>
				<div class="w-3 h-14 bg-blue-400/50 rounded-sm"></div>
				<div class="w-4 h-16 bg-red-500 rounded-sm ml-4"></div>
				<div class="w-3 h-14 bg-blue-200 rounded-sm"></div>
			</div>
			<div class="absolute bottom-24 w-full h-1 bg-gray-600 rounded"></div>
			<div class="flex items-end justify-center gap-1 absolute bottom-4 w-full px-6">
				<div class="w-3 h-12 bg-blue-600/80 rounded-sm"></div>
				<div class="w-4 h-14 bg-red-500 rounded-sm"></div>
				<div class="w-3 h-14 bg-red-400/80 rounded-sm"></div>
				<div class="w-3 h-12 bg-red-600/70 rounded-sm"></div>
				<div class="w-3 h-12 bg-blue-300 rounded-sm ml-2"></div>
				<div class="w-3 h-12 bg-blue-300/80 rounded-sm"></div>
				<div class="w-4 h-16 bg-blue-500 rounded-sm transform -rotate-12 origin-bottom-left ml-2"></div>
				<div class="w-8 h-14 bg-blue-400/90 rounded-sm ml-1"></div>
			</div>
			<div class="absolute bottom-4 w-full h-1 bg-gray-600 rounded"></div>
		</div>

		<h2 class="text-2xl font-black text-white mb-2"><?php esc_html_e( 'لم يتم العثور على طلبات', 'loo2' ); ?></h2>
		<p class="text-gray-400 mb-8 text-sm"><?php esc_html_e( 'استمر وأضف بعض الأشياء الرائعة إليها.', 'loo2' ); ?></p>
		
		<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="inline-flex items-center gap-2 bg-subscribe-blue hover:bg-blue-600 text-white font-bold px-6 py-3 rounded-lg transition-colors shadow-lg shadow-blue-500/20">
			<span class="material-symbols-outlined text-[20px]">storefront</span>
			<?php esc_html_e( 'الذهاب إلى المتجر', 'loo2' ); ?>
		</a>
	</div>

<?php endif; ?>

<?php do_action( 'woocommerce_after_account_orders', $has_orders ); ?>
