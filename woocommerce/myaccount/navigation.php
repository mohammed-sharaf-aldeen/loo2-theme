<?php
/**
 * My Account Navigation
 * 
 * Desktop: Sidebar navigation
 * Mobile: Horizontal tabs at top
 * Based on Stitch AI design
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$current_endpoint = WC()->query->get_current_endpoint();
if ( empty( $current_endpoint ) ) {
	$current_endpoint = 'dashboard';
}

// Navigation items
$nav_items = array(
	'dashboard' => array(
		'label' => __( 'الرئيسية', 'loo2' ),
		'icon'  => 'dashboard',
		'url'   => wc_get_account_endpoint_url( 'dashboard' ),
	),
	'edit-account' => array(
		'label' => __( 'الملف', 'loo2' ),
		'icon'  => 'account_circle',
		'url'   => wc_get_account_endpoint_url( 'edit-account' ),
	),
	'downloads' => array(
		'label' => __( 'مكتبتي', 'loo2' ),
		'icon'  => 'sports_esports',
		'url'   => wc_get_account_endpoint_url( 'downloads' ),
	),
	'orders' => array(
		'label' => __( 'طلباتي', 'loo2' ),
		'icon'  => 'shopping_bag',
		'url'   => wc_get_account_endpoint_url( 'orders' ),
	),
);
?>

<!-- Mobile Navigation (Tabs) -->
<div class="lg:hidden w-full bg-[#0C0C0C] border-b border-white/5 overflow-x-auto hide-scroll">
	<div class="flex min-w-max px-4 py-2 gap-2">
		<?php foreach ( $nav_items as $endpoint => $item ) : 
			$is_active = ( $current_endpoint === $endpoint );
		?>
			<a 
				href="<?php echo esc_url( $item['url'] ); ?>" 
				class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-bold whitespace-nowrap transition-colors no-underline <?php echo $is_active ? 'bg-mint-green text-driffle-black' : 'bg-white/5 text-gray-400 hover:text-white hover:bg-white/10'; ?>"
			>
				<span class="material-symbols-outlined text-[18px]"><?php echo esc_html( $item['icon'] ); ?></span>
				<?php echo esc_html( $item['label'] ); ?>
			</a>
		<?php endforeach; ?>
		
		<!-- Logout (Mobile) -->
		<a 
			href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" 
			class="flex items-center gap-2 px-4 py-2.5 rounded-lg text-sm font-bold whitespace-nowrap bg-red-500/10 text-red-400 hover:bg-red-500/20 transition-colors no-underline"
		>
			<span class="material-symbols-outlined text-[18px]">logout</span>
			<?php esc_html_e( 'خروج', 'loo2' ); ?>
		</a>
	</div>
</div>

<!-- Desktop Sidebar -->
<aside class="w-64 hidden lg:flex flex-col bg-[#0C0C0C] border-l border-white/5 h-[calc(100vh-64px)] sticky top-16 overflow-y-auto flex-shrink-0">
	<div class="p-4 space-y-1">
		
		<!-- Section Header -->
		<div class="mb-6 px-2">
			<div class="text-xs text-gray-500 font-bold mb-3 uppercase tracking-wider"><?php esc_html_e( 'حسابي', 'loo2' ); ?></div>
		</div>

		<!-- Navigation Links -->
		<?php foreach ( $nav_items as $endpoint => $item ) : 
			$is_active = ( $current_endpoint === $endpoint );
		?>
			<a 
				href="<?php echo esc_url( $item['url'] ); ?>" 
				class="flex items-center gap-3 px-4 py-3 rounded-lg transition-colors relative no-underline <?php echo $is_active ? 'bg-white/10 text-mint-green' : 'text-gray-400 hover:text-white hover:bg-white/5'; ?>"
			>
				<?php if ( $is_active ) : ?>
					<div class="absolute right-0 top-1/2 -translate-y-1/2 w-1 h-6 bg-mint-green rounded-l-full"></div>
				<?php endif; ?>
				<span class="material-symbols-outlined text-[20px]"><?php echo esc_html( $item['icon'] ); ?></span>
				<span class="text-sm font-bold"><?php echo esc_html( $item['label'] ); ?></span>
			</a>
		<?php endforeach; ?>

		<!-- Divider -->
		<div class="border-t border-white/5 my-4"></div>

		<!-- Logout -->
		<a 
			href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" 
			class="flex items-center gap-3 px-4 py-3 text-gray-400 hover:text-accent-red hover:bg-red-500/10 rounded-lg transition-colors no-underline"
		>
			<span class="material-symbols-outlined text-[20px]">logout</span>
			<span class="text-sm font-bold"><?php esc_html_e( 'تسجيل الخروج', 'loo2' ); ?></span>
		</a>

	</div>
</aside>

