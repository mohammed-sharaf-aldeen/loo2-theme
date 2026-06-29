<?php
/**
 * View Order
 *
 * Custom order viewing page with Stitch design
 *
 * @package loo2
 */

defined( 'ABSPATH' ) || exit;

$notes = $order->get_customer_order_notes();
?>

<div class="mb-8 flex items-center gap-4">
	<a href="<?php echo esc_url( wc_get_endpoint_url( 'orders' ) ); ?>" class="w-10 h-10 bg-white/5 rounded-full flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-colors shrink-0">
		<span class="material-symbols-outlined text-[20px] rtl:-scale-x-100">arrow_back</span>
	</a>
	<h1 class="text-2xl font-bold text-white m-0">
		<?php printf( esc_html__( 'الطلب #%s', 'loo2' ), $order->get_order_number() ); ?>
	</h1>
</div>

<div class="bg-driffle-card rounded-xl border border-white/5 p-6 mb-8">
	<p class="text-gray-300 leading-relaxed m-0 text-sm">
	<?php
	printf(
		esc_html__( 'تم تقديم الطلب رقم %1$s في %2$s وحالته الحالية هي %3$s.', 'loo2' ),
		'<strong class="text-mint-green">#' . $order->get_order_number() . '</strong>',
		'<strong class="text-white">' . wc_format_datetime( $order->get_date_created() ) . '</strong>',
		'<strong class="text-white">' . wc_get_order_status_name( $order->get_status() ) . '</strong>'
	);
	?>
	</p>
</div>

<?php if ( $notes ) : ?>
	<div class="bg-driffle-card rounded-xl border border-white/5 p-6 mb-8">
		<h2 class="text-lg font-bold text-white mb-6 pb-4 border-b border-white/5 flex items-center gap-2">
			<span class="material-symbols-outlined">history</span>
			<?php esc_html_e( 'تحديثات الطلب', 'loo2' ); ?>
		</h2>
		<ol class="space-y-6 m-0 p-0 list-none">
			<?php foreach ( $notes as $note ) : ?>
			<li class="relative ps-4 border-s-2 border-mint-green/30">
				<div class="text-xs text-gray-500 mb-2 font-medium">
					<?php echo date_i18n( esc_html__( 'l jS \o\f F Y, h:ia', 'loo2' ), strtotime( $note->comment_date ) ); ?>
				</div>
				<div class="text-gray-300 text-sm leading-relaxed bg-[#1a1a1a] p-4 rounded-lg border border-white/5">
					<?php echo wpautop( wptexturize( $note->comment_content ) ); ?>
				</div>
			</li>
			<?php endforeach; ?>
		</ol>
	</div>
<?php endif; ?>

<?php do_action( 'woocommerce_view_order', $order_id ); ?>
