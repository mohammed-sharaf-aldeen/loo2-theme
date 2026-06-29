<?php
/**
 * The Template for displaying product archives, including the main shop page.
 *
 * @package loo2
 * @version 8.6.0
 */

defined( 'ABSPATH' ) || exit;

get_header( 'shop' );

// Get current ordering
$current_orderby = isset( $_GET['orderby'] ) ? wc_clean( wp_unslash( $_GET['orderby'] ) ) : '';

// Sort options
$sort_options = array(
	'popularity' => __( 'الأكثر شعبية', 'loo2' ),
	'date'       => __( 'الأحدث', 'loo2' ),
	'price'      => __( 'السعر: منخفض إلى عالي', 'loo2' ),
	'price-desc' => __( 'السعر: عالي إلى منخفض', 'loo2' ),
	'rating'     => __( 'التقييم', 'loo2' ),
);

// Get total products count
$total_products = wc_get_loop_prop( 'total' );
?>

<main id="primary" class="site-main bg-driffle-black min-h-screen pb-24 lg:pb-8">
	<div class="container-loo2 py-6">
		
		<!-- Breadcrumb -->
		<nav class="mb-4 text-sm">
			<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="text-gray-400 hover:text-mint-green transition-colors">
				<?php esc_html_e( 'الرئيسية', 'loo2' ); ?>
			</a>
			<span class="text-gray-600 mx-2">›</span>
			<span class="text-pure-white"><?php esc_html_e( 'المتجر', 'loo2' ); ?></span>
		</nav>

		<!-- Page Header -->
		<header class="mb-6">
			<h1 class="text-2xl md:text-3xl font-black text-pure-white mb-1">
				<?php woocommerce_page_title(); ?>
			</h1>
			<p class="text-sm text-gray-400">
				<?php
				printf(
					/* translators: %s: total products count */
					esc_html__( '(عرض %s منتج)', 'loo2' ),
					number_format_i18n( $total_products )
				);
				?>
			</p>
		</header>

		<!-- Filter Tabs - Desktop Only -->
		<div class="hidden lg:flex items-center gap-2 mb-6 border-b border-white/10 pb-4">
			<span class="text-gray-400 text-sm font-medium ml-4"><?php esc_html_e( 'ترتيب حسب', 'loo2' ); ?></span>
			<?php foreach ( $sort_options as $orderby => $label ) : ?>
				<?php
				$is_active = ( $current_orderby === $orderby ) || ( '' === $current_orderby && 'popularity' === $orderby );
				$url       = add_query_arg( 'orderby', $orderby );
				?>
				<a 
					href="<?php echo esc_url( $url ); ?>" 
					class="px-3 py-1.5 text-xs font-medium rounded-full transition-all <?php echo $is_active ? 'bg-mint-green text-driffle-black' : 'text-gray-300 hover:text-pure-white hover:bg-white/10'; ?>"
				>
					<?php echo esc_html( $label ); ?>
				</a>
			<?php endforeach; ?>
		</div>

		<!-- Main Content Grid -->
		<div class="lg:grid lg:grid-cols-12 lg:gap-5 shop-layout-grid">
			
			<!-- Sidebar - Desktop Only -->
			<aside class="hidden lg:block lg:col-span-2">
				<div class="sticky top-24 bg-driffle-card rounded-xl border border-white/5 p-5 custom-filter-container">
					<div class="flex items-center justify-between mb-4 pb-4 border-b border-white/10">
						<h3 class="text-lg font-bold text-pure-white">
							الفلاتر
						</h3>
					</div>
					
					<!-- Filter Everything Shortcode -->
					<div class="filter-everything-wrapper">
						<?php 
						// Display Filter Everything widget via shortcode if plugin is active
						if ( shortcode_exists( 'fe_widget' ) ) {
							echo do_shortcode( '[fe_widget]' );
						} else {
							echo '<p class="text-xs text-gray-400">يرجى تفعيل إضافة Filter Everything.</p>';
						}
						?>
					</div>
				</div>
			</aside>

			<!-- Products Grid -->
			<div class="lg:col-span-10">
				<?php
				if ( woocommerce_product_loop() ) {
					?>
					<div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 xl:grid-cols-5 gap-3">
						<?php
						while ( have_posts() ) {
							the_post();
							global $product;
							get_template_part( 'template-parts/components/product-card', null, array( 'product' => $product ) );
						}
						?>
					</div>
					
					<!-- Pagination -->
					<div class="mt-8">
						<?php
						$args = array(
							'total'   => wc_get_loop_prop( 'total_pages' ),
							'current' => wc_get_loop_prop( 'current_page' ),
							'base'    => esc_url_raw( add_query_arg( 'product-page', '%#%', false ) ),
							'format'  => '?product-page=%#%',
						);
						?>
						<nav class="woocommerce-pagination flex items-center justify-center gap-2">
							<?php
							$total_pages   = wc_get_loop_prop( 'total_pages' );
							$current_page  = max( 1, wc_get_loop_prop( 'current_page' ) );
							
							if ( $total_pages > 1 ) :
								// Previous
								if ( $current_page > 1 ) :
									$prev_url = add_query_arg( 'paged', $current_page - 1 );
									?>
									<a href="<?php echo esc_url( $prev_url ); ?>" class="w-10 h-10 flex items-center justify-center rounded-lg bg-white/5 text-gray-400 hover:bg-mint-green hover:text-driffle-black transition-all">
										<span class="material-symbols-outlined">chevron_right</span>
									</a>
									<?php
								endif;

								// Page numbers
								for ( $i = 1; $i <= $total_pages; $i++ ) :
									$page_url = add_query_arg( 'paged', $i );
									$is_current = ( $i === $current_page );
									?>
									<a 
										href="<?php echo esc_url( $page_url ); ?>" 
										class="w-10 h-10 flex items-center justify-center rounded-lg text-sm font-bold transition-all <?php echo $is_current ? 'bg-mint-green text-driffle-black' : 'bg-white/5 text-gray-400 hover:bg-white/10'; ?>"
									>
										<?php echo esc_html( $i ); ?>
									</a>
									<?php
								endfor;

								// Next
								if ( $current_page < $total_pages ) :
									$next_url = add_query_arg( 'paged', $current_page + 1 );
									?>
									<a href="<?php echo esc_url( $next_url ); ?>" class="w-10 h-10 flex items-center justify-center rounded-lg bg-white/5 text-gray-400 hover:bg-mint-green hover:text-driffle-black transition-all">
										<span class="material-symbols-outlined">chevron_left</span>
									</a>
									<?php
								endif;
							endif;
							?>
						</nav>
					</div>
					<?php
				} else {
					?>
					<div class="text-center py-16">
						<div class="w-24 h-24 mx-auto mb-6 rounded-full bg-white/5 flex items-center justify-center">
							<span class="material-symbols-outlined text-5xl text-gray-600">inventory_2</span>
						</div>
						<h3 class="text-xl font-bold text-pure-white mb-2">
							<?php esc_html_e( 'لا توجد منتجات', 'loo2' ); ?>
						</h3>
						<p class="text-gray-400">
							<?php esc_html_e( 'لم نتمكن من العثور على منتجات مطابقة.', 'loo2' ); ?>
						</p>
					</div>
					<?php
				}
				?>
			</div>
		</div>
	</div>
</main>

<!-- Mobile Filter Drawer Overlay -->
<div id="mobile-filter-overlay" class="lg:hidden fixed inset-0 bg-black/60 backdrop-blur-sm hidden" style="z-index: 9997;" onclick="closeMobileFilter()"></div>

<!-- Mobile Filter Drawer -->
<div id="mobile-filter-drawer" class="lg:hidden fixed bottom-0 left-0 right-0 bg-driffle-card border-t border-white/10 rounded-t-2xl shadow-2xl overflow-hidden" style="z-index: 9998; max-height: 80vh; transform: translateY(110%); transition: transform 0.35s cubic-bezier(0.32,0.72,0,1);">
	<div class="p-4">
		<!-- Drawer Handle -->
		<div class="w-12 h-1 bg-white/20 rounded-full mx-auto mb-4"></div>
		
		<!-- Drawer Header -->
		<div class="flex items-center justify-between mb-4 pb-3 border-b border-white/10">
			<h3 class="text-base font-bold text-pure-white"><?php esc_html_e( 'الفلاتر', 'loo2' ); ?></h3>
			<button type="button" onclick="closeMobileFilter()" class="w-8 h-8 flex items-center justify-center rounded-full bg-white/10 text-gray-400 hover:text-pure-white transition-colors">
				<span class="material-symbols-outlined text-base">close</span>
			</button>
		</div>
		
		<!-- Filter Content -->
		<div class="filter-everything-wrapper mobile-filter-content overflow-y-auto" style="max-height: 65vh;" id="mobile-filter-container">
			<?php 
			// We no longer render the shortcode here.
			// It will be moved via JavaScript from the desktop container.
			// This prevents duplicate rendering issues with the Filter Everything plugin.
			?>
		</div>
	</div>
</div>

<!-- Mobile Bottom Bar -->
<div class="lg:hidden fixed bottom-[55px] left-0 right-0 bg-driffle-black/95 backdrop-blur-md border-t border-white/10 p-4 z-40">
	<div class="flex gap-3">
		<!-- Filter Button -->
		<button 
			type="button" 
			id="mobile-filter-btn"
			class="flex-1 flex items-center justify-center gap-2 bg-white/10 hover:bg-white/20 text-pure-white py-3 px-4 rounded-xl font-bold text-sm transition-all"
			onclick="openMobileFilter()"
		>
			<span class="material-symbols-outlined text-lg">tune</span>
			<?php esc_html_e( 'تطبيق الفلتر', 'loo2' ); ?>
		</button>
		
		<!-- Sort By Dropdown -->
		<div class="flex-1 relative" x-data="{ open: false }">
			<button 
				type="button" 
				class="w-full flex items-center justify-center gap-2 bg-mint-green hover:bg-mint-green-hover text-driffle-black py-3 px-4 rounded-xl font-bold text-sm transition-all"
				@click="open = !open"
			>
				<span class="material-symbols-outlined text-lg">sort</span>
				<?php esc_html_e( 'ترتيب حسب', 'loo2' ); ?>
				<span class="material-symbols-outlined text-lg" x-show="!open">expand_more</span>
				<span class="material-symbols-outlined text-lg" x-show="open">expand_less</span>
			</button>
			
			<!-- Dropdown Menu -->
			<div 
				x-show="open" 
				@click.away="open = false"
				x-transition:enter="transition ease-out duration-200"
				x-transition:enter-start="opacity-0 translate-y-2"
				x-transition:enter-end="opacity-100 translate-y-0"
				x-transition:leave="transition ease-in duration-150"
				x-transition:leave-start="opacity-100 translate-y-0"
				x-transition:leave-end="opacity-0 translate-y-2"
				class="absolute bottom-full left-0 right-0 mb-2 bg-driffle-card border border-white/10 rounded-xl shadow-2xl overflow-hidden"
			>
				<?php foreach ( $sort_options as $orderby => $label ) : ?>
					<?php
					$is_active = ( $current_orderby === $orderby ) || ( '' === $current_orderby && 'popularity' === $orderby );
					$url       = add_query_arg( 'orderby', $orderby );
					?>
					<a 
						href="<?php echo esc_url( $url ); ?>" 
						class="block px-4 py-3 text-sm font-medium transition-colors <?php echo $is_active ? 'bg-mint-green/10 text-mint-green' : 'text-gray-300 hover:bg-white/5 hover:text-pure-white'; ?>"
					>
						<?php if ( $is_active ) : ?>
							<span class="material-symbols-outlined text-sm ml-2 align-middle">check</span>
						<?php endif; ?>
						<?php echo esc_html( $label ); ?>
					</a>
				<?php endforeach; ?>
			</div>
		</div>
	</div>
</div>

<script>
function openMobileFilter() {
	var overlay = document.getElementById('mobile-filter-overlay');
	var drawer  = document.getElementById('mobile-filter-drawer');
	overlay.classList.remove('hidden');
	drawer.style.transform = 'translateY(0)';
	document.body.style.overflow = 'hidden';
}
function closeMobileFilter() {
	var overlay = document.getElementById('mobile-filter-overlay');
	var drawer  = document.getElementById('mobile-filter-drawer');
	overlay.classList.add('hidden');
	drawer.style.transform = 'translateY(110%)';
	document.body.style.overflow = '';
}

// Move filter widget dynamically based on screen size
document.addEventListener('DOMContentLoaded', function() {
	const desktopContainer = document.querySelector('.custom-filter-container .filter-everything-wrapper');
	const mobileContainer = document.getElementById('mobile-filter-container');
	
	if (!desktopContainer || !mobileContainer) return;

	// The filter content itself (e.g. the wpc-filters-section or similar)
	// We'll move all direct children of the active container.

	function handleFilterPlacement() {
		const isMobile = window.innerWidth < 1024; // Tailwind lg breakpoint

		if (isMobile) {
			// Move from desktop to mobile
			while (desktopContainer.firstChild) {
				mobileContainer.appendChild(desktopContainer.firstChild);
			}
		} else {
			// Move from mobile to desktop
			while (mobileContainer.firstChild) {
				desktopContainer.appendChild(mobileContainer.firstChild);
			}
			// ensure drawer is closed if resized to desktop
			closeMobileFilter();
		}
	}

	// Run on initial load
	handleFilterPlacement();

	// Run on resize
	window.addEventListener('resize', handleFilterPlacement);
});
</script>

<?php
get_footer( 'shop' );
