<?php
/**
 * My Addresses
 *
 * Custom addresses page with Stitch design
 *
 * @package loo2
 */

defined( 'ABSPATH' ) || exit;

$customer_id = get_current_user_id();

if ( ! wc_ship_to_billing_address_only() && wc_shipping_enabled() ) {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing'  => __( 'عنوان الفاتورة', 'loo2' ),
			'shipping' => __( 'عنوان الشحن', 'loo2' ),
		),
		$customer_id
	);
} else {
	$get_addresses = apply_filters(
		'woocommerce_my_account_get_addresses',
		array(
			'billing' => __( 'عنوان الفاتورة', 'loo2' ),
		),
		$customer_id
	);
}
?>

<div class="mb-8">
	<h1 class="text-2xl font-bold text-white mb-2"><?php esc_html_e( 'عناويني', 'loo2' ); ?></h1>
	<p class="text-gray-400">
		<?php echo apply_filters( 'woocommerce_my_account_my_address_description', esc_html__( 'سيتم استخدام العناوين التالية في صفحة الدفع بشكل افتراضي.', 'loo2' ) ); ?>
	</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-6 woocommerce-Addresses addresses">
	<?php foreach ( $get_addresses as $name => $address_title ) : ?>
		<?php $address = wc_get_account_formatted_address( $name ); ?>

		<div class="bg-driffle-card rounded-xl border border-white/5 p-6 hover:bg-driffle-card-hover transition-colors woocommerce-Address relative">
			<header class="flex items-center justify-between mb-4 border-b border-white/5 pb-4 woocommerce-Address-title title">
				<h2 class="text-lg font-bold text-white"><?php echo esc_html( $address_title ); ?></h2>
				<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address', $name ) ); ?>" class="text-mint-green hover:text-white transition-colors text-sm font-bold flex items-center gap-1 edit bg-white/5 px-3 py-1.5 rounded-lg">
					<span class="material-symbols-outlined text-[16px]">edit</span>
					<?php echo $address ? esc_html__( 'تعديل', 'loo2' ) : esc_html__( 'إضافة', 'loo2' ); ?>
				</a>
			</header>
			
			<address class="text-gray-400 not-italic leading-relaxed text-sm">
				<?php
					echo $address ? wp_kses_post( $address ) : esc_html_e( 'لم تقم بإعداد هذا النوع من العناوين بعد.', 'loo2' );

					do_action( 'woocommerce_my_account_after_my_address', $name );
				?>
			</address>
		</div>
	<?php endforeach; ?>
</div>
