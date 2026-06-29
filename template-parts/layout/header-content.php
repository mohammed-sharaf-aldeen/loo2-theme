<?php
/**
 * Template part for displaying the header content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<header id="masthead" class="sticky top-0 z-[9999] backdrop-blur-md border-b border-white/5 text-white transition-colors duration-300" style="background-color: #212121; max-width: 100%; isolation: isolate;" x-data="{ mobileSearchOpen: false }">
	
	<!-- Top Bar -->
	<div class="container-loo2 h-16 flex items-center justify-between gap-6">
		
		<!-- Logo -->
		<a class="flex items-center gap-2 flex-shrink-0" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo_full.webp' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-8 md:h-10 w-auto">
		</a>

		<!-- Search Form (Desktop) -->
		<div class="flex-1 max-w-2xl mx-4 hidden md:block">
			<?php get_template_part( 'template-parts/components/search', 'form' ); ?>
		</div>

		<!-- Header Actions -->
		<div class="flex items-center gap-5 text-sm font-medium">
			
			<!-- Mobile Search Toggle -->
			<!-- Mobile Search Toggle -->
			<button @click="mobileSearchOpen = true" class="md:hidden p-2 hover:bg-white/10 rounded-full transition-colors text-pure-white" aria-label="<?php esc_attr_e( 'البحث', 'loo2' ); ?>">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
					<path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z" />
				</svg>
			</button>

			<!-- Dark Mode Toggle -->
			<button class="theme-toggle p-2 hover:bg-white/10 rounded-full transition-colors group text-pure-white" title="<?php esc_attr_e( 'تبديل الوضع', 'loo2' ); ?>">
				<!-- Sun (Show in Dark Mode to switch to Light) -->
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 theme-toggle-sun hidden">
					<path stroke-linecap="round" stroke-linejoin="round" d="M12 3v2.25m6.364.386l-1.591 1.591M21 12h-2.25m-.386 6.364l-1.591-1.591M12 18.75V21m-4.773-4.227l-1.591 1.591M5.25 12H3m4.227-4.773L5.636 5.636M15.75 12a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0z" />
				</svg>
				<!-- Moon (Show in Light Mode to switch to Dark) -->
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 theme-toggle-moon">
					<path stroke-linecap="round" stroke-linejoin="round" d="M21.752 15.002A9.718 9.718 0 0118 15.75c-5.385 0-9.75-4.365-9.75-9.75 0-1.33.266-2.597.748-3.752A9.753 9.753 0 003 11.25C3 16.635 7.365 21 12.75 21a9.753 9.753 0 009.002-5.998z" />
				</svg>
			</button>

			<!-- Cart -->
			<?php if ( function_exists( 'WC' ) ) : ?>
				<a href="<?php echo esc_url( wc_get_cart_url() ); ?>" 
				   class="hidden md:block p-2 hover:bg-white/10 rounded-full transition-colors group text-pure-white" 
				   aria-label="<?php esc_attr_e( 'السلة', 'loo2' ); ?>"
				   style="position: relative;">
					<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-6 h-6 group-hover:text-mint-green transition-colors">
						<path d="M2.25 2.25a.75.75 0 000 1.5h1.386c.17 0 .318.114.362.278l2.558 9.592a3.752 3.752 0 00-2.806 3.63c0 .414.336.75.75.75h15.75a.75.75 0 000-1.5H5.378A2.25 2.25 0 017.5 15h11.218a.75.75 0 00.674-.421 60.358 60.358 0 002.96-7.228.75.75 0 00-.525-.965A60.864 60.864 0 005.68 4.509l-.232-.867A1.875 1.875 0 003.636 2.25H2.25zM3.75 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0zM16.5 20.25a1.5 1.5 0 113 0 1.5 1.5 0 01-3 0z" />
					</svg>
					<span class="loo2-cart-count bg-accent-red text-white font-bold rounded-full <?php echo WC()->cart->get_cart_contents_count() > 0 ? '' : 'hidden'; ?>" style="position: absolute !important; top: -6px !important; right: -8px !important; width: 22px !important; height: 22px !important; min-width: 22px !important; padding: 0 !important; display: flex !important; align-items: center !important; justify-content: center !important; font-size: 13px !important; border-radius: 50% !important;">
						<?php echo esc_html( WC()->cart->get_cart_contents_count() ); ?>
					</span>
				</a>
			<?php endif; ?>

			<!-- Wishlist -->
			<!-- Wishlist (Hidden)
			<a href="<?php echo esc_url( home_url( '/wishlist/' ) ); ?>" class="hidden md:block p-2 hover:bg-white/10 rounded-full transition-colors group text-pure-white" aria-label="<?php esc_attr_e( 'المفضلة', 'loo2' ); ?>">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 group-hover:text-mint-green transition-colors">
					<path stroke-linecap="round" stroke-linejoin="round" d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733-.715-1.607-2.377-2.733-4.313-2.733C5.1 3.75 3 5.765 3 8.25c0 7.22 9 12 9 12s9-4.78 9-12z" />
				</svg>
			</a>
			-->

			<!-- Login / Account -->
			<?php if ( is_user_logged_in() ) : ?>
				<!-- Desktop Button -->
				<!-- User Dropdown -->
				<div class="hidden md:block relative" x-data="{ open: false }" @click.away="open = false">
					<button @mouseover="open = true" class="p-2 hover:bg-white/10 rounded-full transition-colors group text-pure-white" aria-label="<?php esc_attr_e( 'حسابي', 'loo2' ); ?>">
						<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 group-hover:text-mint-green transition-colors">
							<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
						</svg>
					</button>

					<!-- Dropdown Menu -->
					<div 
						x-show="open"
						@mouseenter="open = true"
						@mouseleave="open = false"
						x-transition:enter="transition ease-out duration-200"
						x-transition:enter-start="opacity-0 translate-y-1"
						x-transition:enter-end="opacity-100 translate-y-0"
						x-transition:leave="transition ease-in duration-150"
						x-transition:leave-start="opacity-100 translate-y-0"
						x-transition:leave-end="opacity-0 translate-y-1"
						class="absolute top-full left-0 mt-2 w-72 bg-[#1f1f1f] rounded-xl overflow-hidden z-[9999]"
						style="display: none; box-shadow: 0 10px 40px rgba(0, 0, 0, 0.6);"
					>
						<!-- Profile -->
						<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'edit-account' ) ); ?>" class="flex items-center gap-3 px-4 py-3.5 text-[15px] font-semibold text-white hover:bg-white/5 transition-colors">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
								<path fill-rule="evenodd" d="M7.5 6a4.5 4.5 0 119 0 4.5 4.5 0 01-9 0zM3.751 20.105a8.25 8.25 0 0116.498 0 .75.75 0 01-.437.695A18.683 18.683 0 0112 22.5c-2.786 0-5.433-.608-7.812-1.7a.75.75 0 01-.437-.695z" clip-rule="evenodd" />
							</svg>
							<?php esc_html_e( 'ملفي الشخصي', 'loo2' ); ?>
						</a>

						<!-- My Library -->
						<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'downloads' ) ); ?>" class="flex items-center gap-3 px-4 py-3.5 text-[15px] font-semibold text-white hover:bg-white/5 transition-colors">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
								<path d="M11.584 2.376a.75.75 0 01.832 0l9 6a.75.75 0 11-.832 1.248L12 3.901 3.416 9.624a.75.75 0 01-.832-1.248l9-6z" />
								<path fill-rule="evenodd" d="M20.25 10.332v9.918H21a.75.75 0 010 1.5H3a.75.75 0 010-1.5h.75v-9.918a.75.75 0 01.634-.74A49.109 49.109 0 0112 9c2.59 0 5.134.202 7.616.592a.75.75 0 01.634.74zm-7.5 2.418a.75.75 0 00-1.5 0v6.75a.75.75 0 001.5 0v-6.75zm3-.75a.75.75 0 01.75.75v6.75a.75.75 0 01-1.5 0v-6.75a.75.75 0 01.75-.75zM9 12.75a.75.75 0 00-1.5 0v6.75a.75.75 0 001.5 0v-6.75z" clip-rule="evenodd" />
								<path d="M12 7.875a1.125 1.125 0 100-2.25 1.125 1.125 0 000 2.25z" />
							</svg>
							<?php esc_html_e( 'مكتبتي', 'loo2' ); ?>
						</a>

						<!-- Wallet (Coming Soon) -->
						<div class="flex items-center justify-between px-4 py-3.5 text-[15px] font-semibold text-gray-500 cursor-not-allowed">
							<div class="flex items-center gap-3">
								<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
									<path d="M2.273 5.625A4.483 4.483 0 015.25 4.5h13.5c1.141 0 2.183.425 2.977 1.125A3 3 0 0018.75 3H5.25a3 3 0 00-2.977 2.625zM2.273 8.625A4.483 4.483 0 015.25 7.5h13.5c1.141 0 2.183.425 2.977 1.125A3 3 0 0018.75 6H5.25a3 3 0 00-2.977 2.625zM5.25 9a3 3 0 00-3 3v6a3 3 0 003 3h13.5a3 3 0 003-3v-6a3 3 0 00-3-3H15a.75.75 0 00-.75.75 2.25 2.25 0 01-4.5 0A.75.75 0 009 9H5.25z" />
								</svg>
								<?php esc_html_e( 'المحفظة', 'loo2' ); ?>
							</div>
							<span class="text-xs text-gray-500 bg-gray-700/50 px-2 py-0.5 rounded"><?php esc_html_e( 'قريباً', 'loo2' ); ?></span>
						</div>

						<!-- My Orders -->
						<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'orders' ) ); ?>" class="flex items-center gap-3 px-4 py-3.5 text-[15px] font-semibold text-white hover:bg-white/5 transition-colors">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
								<path fill-rule="evenodd" d="M7.5 6v.75H5.513c-.96 0-1.764.724-1.865 1.679l-1.263 12A1.875 1.875 0 004.25 22.5h15.5a1.875 1.875 0 001.865-2.071l-1.263-12a1.875 1.875 0 00-1.865-1.679H16.5V6a4.5 4.5 0 10-9 0zM12 3a3 3 0 00-3 3v.75h6V6a3 3 0 00-3-3zm-3 8.25a3 3 0 106 0v-.75a.75.75 0 011.5 0v.75a4.5 4.5 0 11-9 0v-.75a.75.75 0 011.5 0v.75z" clip-rule="evenodd" />
							</svg>
							<?php esc_html_e( 'طلباتي', 'loo2' ); ?>
						</a>

						<!-- Divider -->
						<div class="h-px bg-white/10 my-1"></div>

						<!-- Logout -->
						<a href="<?php echo esc_url( wp_logout_url( home_url() ) ); ?>" class="flex items-center gap-3 px-4 py-3.5 text-[15px] font-semibold text-white hover:bg-white/5 transition-colors">
							<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-4 h-4">
								<path fill-rule="evenodd" d="M7.5 3.75A1.5 1.5 0 006 5.25v13.5a1.5 1.5 0 001.5 1.5h6a1.5 1.5 0 001.5-1.5V15a.75.75 0 011.5 0v3.75a3 3 0 01-3 3h-6a3 3 0 01-3-3V5.25a3 3 0 013-3h6a3 3 0 013 3V9A.75.75 0 0113.5 9V5.25a1.5 1.5 0 00-1.5-1.5h-6zm10.72 4.72a.75.75 0 011.06 0l3 3a.75.75 0 010 1.06l-3 3a.75.75 0 11-1.06-1.06l1.72-1.72H9a.75.75 0 010-1.5h10.94l-1.72-1.72a.75.75 0 010-1.06z" clip-rule="evenodd" />
							</svg>
							<?php esc_html_e( 'تسجيل الخروج', 'loo2' ); ?>
						</a>
					</div>
				</div>
				<!-- Mobile Icon -->
				<a href="<?php echo esc_url( wc_get_account_endpoint_url( 'dashboard' ) ); ?>" class="md:hidden p-2 hover:bg-white/10 rounded-full transition-colors text-pure-white">
					<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
						<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
					</svg>
				</a>
			<?php else : ?>
				<!-- Desktop Button -->
				<button @click="$dispatch('open-login-modal')" class="hidden md:block text-white px-6 py-2 font-bold text-sm transition-all cursor-pointer" style="background-color: #333333; border-radius: 10px;">
					<?php esc_html_e( 'تسجيل الدخول', 'loo2' ); ?>
				</button>
				<!-- Mobile Icon -->
				<button @click="$dispatch('open-login-modal')" class="md:hidden p-2 hover:bg-white/10 rounded-full transition-colors text-pure-white cursor-pointer">
					<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
						<path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" />
					</svg>
				</button>
			<?php endif; ?>

			<!-- Mobile Menu Toggle Removed -->
		</div>
	</div>



	<!-- Mobile Search Overlay -->
	<div 
		x-show="mobileSearchOpen" 
		x-transition:enter="transition ease-out duration-200"
		x-transition:enter-start="opacity-0"
		x-transition:enter-end="opacity-100"
		x-transition:leave="transition ease-in duration-150"
		x-transition:leave-start="opacity-100"
		x-transition:leave-end="opacity-0"
		class="md:hidden fixed inset-0 bg-driffle-black z-50"
		style="display: none;"
		x-data="mobileSearchComponent()"
	>
		<!-- Search Header -->
		<div class="flex items-center gap-3 p-4 border-b border-white/10">
			<button @click="mobileSearchOpen = false" class="p-2 hover:bg-white/10 rounded-full transition-colors text-pure-white">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
					<path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3" />
				</svg>
			</button>
			
			<div class="flex-1 relative">
				<input 
					type="search" 
					class="w-full bg-white/5 border border-white/10 rounded-lg px-4 py-2.5 text-pure-white placeholder-gray-400 focus:outline-none focus:border-mint-green/50 focus:bg-white/10 transition-all"
					placeholder="<?php esc_attr_e( 'البحث عن الألعاب...', 'loo2' ); ?>"
					x-model="query"
					@input.debounce.300ms="search()"
					x-ref="mobileSearchInput"
					autocomplete="off"
				/>
			</div>

			<button @click="mobileSearchOpen = false; query = ''; results = [];" class="p-2 hover:bg-white/10 rounded-full transition-colors text-pure-white">
				<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
					<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
				</svg>
			</button>
		</div>

		<!-- Search Results -->
		<div class="overflow-y-auto h-[calc(100vh-73px)] p-4 search-results-scroll">
			<!-- Loading State -->
			<div x-show="loading" class="flex items-center justify-center gap-2 text-gray-400 py-8">
				<span class="material-symbols-outlined animate-spin">progress_activity</span>
				<span class="text-sm"><?php esc_html_e( 'جاري البحث...', 'loo2' ); ?></span>
			</div>

			<!-- Results -->
			<div x-show="!loading && results.length > 0">
				<h3 class="text-xs font-bold text-gray-400 uppercase mb-3"><?php esc_html_e( 'نتائج البحث', 'loo2' ); ?></h3>
				<div class="space-y-2">
					<template x-for="product in results" :key="product.id">
						<a :href="product.url" class="flex gap-3 p-2.5 rounded-lg bg-[#212121] hover:bg-white/10 transition-colors active:scale-[0.98]">
							<!-- Product Image -->
							<div class="relative w-12 h-16 flex-shrink-0 rounded overflow-hidden">
								<img 
									:src="product.image" 
									:alt="product.title"
									class="w-full h-full object-cover"
									loading="lazy"
								/>
								<div x-show="product.region" class="absolute top-0.5 right-0.5 text-[9px] font-black px-1 py-0.5 rounded bg-mint-green/90 text-driffle-black" x-text="product.region"></div>
							</div>
							
							<!-- Product Info -->
							<div class="flex-1 min-w-0">
								<h4 class="text-sm font-bold text-pure-white line-clamp-2 mb-2 leading-tight" x-text="product.title"></h4>
									<div class="flex items-center gap-2">
									<span class="text-sm font-black text-pure-white" x-html="product.price"></span>
									<span x-show="product.on_sale && product.sale_percentage > 0" class="text-[9px] font-black px-1.5 py-0.5 rounded-full bg-accent-red text-white" x-text="'-' + product.sale_percentage + '%'"></span>
								</div>
							</div>
						</a>
					</template>
				</div>
			</div>

			<!-- No Results -->
			<div x-show="!loading && results.length === 0 && query.length >= 2" class="text-center text-gray-400 py-12">
				<span class="material-symbols-outlined text-5xl mb-3 block">search_off</span>
				<p class="text-sm"><?php esc_html_e( 'لا توجد نتائج', 'loo2' ); ?></p>
			</div>

			<!-- Initial State -->
			<div x-show="!loading && results.length === 0 && query.length < 2" class="text-center text-gray-400 py-12">
				<span class="material-symbols-outlined text-5xl mb-3 block">search</span>
				<p class="text-sm"><?php esc_html_e( 'ابدأ بالكتابة للبحث', 'loo2' ); ?></p>
			</div>
		</div>
	</div>

</header><!-- #masthead -->

<!-- Navigation Bar (Sticky only on desktop) -->
<div class="border-t border-white/5 md:sticky md:top-16 md:z-[9998] transition-all duration-300" style="background-color: #212121;">
	<div class="container-loo2 relative">
		<nav id="site-navigation" class="flex items-center gap-8 h-12 text-[14px] font-bold whitespace-nowrap text-pure-white" aria-label="<?php esc_attr_e( 'القائمة الرئيسية', 'loo2' ); ?>">
			<!-- Mega Menu Item: الألعاب -->
			<div class="relative group" x-data="{ openMegaMenu: false }" @mouseenter="openMegaMenu = true" @mouseleave="openMegaMenu = false">
				<a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="py-4 hover:text-mint-green flex items-center gap-1 transition-colors cursor-pointer" aria-haspopup="true" :aria-expanded="openMegaMenu">
					<?php esc_html_e( 'الألعاب', 'loo2' ); ?>
					<span class="material-symbols-outlined text-[18px] transition-transform duration-300 transform group-hover:-rotate-180 hidden md:inline-block">expand_more</span>
				</a>

				<div 
					x-show="openMegaMenu"
					x-transition:enter="transition ease-out duration-200"
					x-transition:enter-start="opacity-0 translate-y-2"
					x-transition:enter-end="opacity-100 translate-y-0"
					x-transition:leave="transition ease-in duration-150"
					x-transition:leave-start="opacity-100 translate-y-0"
					x-transition:leave-end="opacity-0 translate-y-2"
					class="mega-menu-dropdown absolute top-full right-0 w-[900px] bg-[#1a1a1a] shadow-2xl rounded-xl border border-white/10 p-8 z-[9999]"
					style="display: none;"
				>
					<!-- Mega Menu Grid layout -->
					<div class="grid grid-cols-5 gap-6">

						<!-- Column 1: GAMING PLATFORMS -->
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('منصات الألعاب', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/shop/_plat-steam/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Steam</a></li>
								<li><a href="<?php echo esc_url( home_url( '/shop/_plat-ea-app/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">EA Play</a></li>
								<li><a href="<?php echo esc_url( home_url( '/shop/_plat-xbox-live/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Xbox</a></li>
								<li><a href="<?php echo esc_url( home_url( '/shop/_plat-epic-games/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Epic Games</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/nintendo/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Nintendo</a></li>
								<li><a href="<?php echo esc_url( home_url( '/shop/_plat-psn/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">PSN Games</a></li>
								<li><a href="<?php echo esc_url( home_url( '/shop/_plat-gog-com/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">GOG.com</a></li>
								<li><a href="<?php echo esc_url( home_url( '/shop/_plat-ubisoft-connect/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Ubisoft Connect</a></li>
								<li><a href="<?php echo esc_url( home_url( '/shop/_plat-rockstar/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Rockstar</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/platforms/' ) ); ?>" class="text-[14px] text-white font-bold hover:text-mint-green mt-2 block transition-colors"><?php esc_html_e('عرض الكل', 'loo2'); ?></a></li>
							</ul>
						</div>

						<!-- Column 2: POPULAR GENRES -->
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('التصنيفات الشائعة', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/action/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أكشن (Action)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/action-shooting/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">تصويب (Shooting)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/adventure/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">مغامرات (Adventure)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/casual/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">كاجوال (Casual)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/indie/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">مستقلة (Indie)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/racing/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">سباق (Racing)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/rpg/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">تقمص أدوار (RPG)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/simulator/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">محاكاة (Simulator)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/sports/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">رياضة (Sports)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/strategy/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">استراتيجية (Strategy)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/stealth/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">تخفي (Stealth)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/random/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">عشوائي (Random)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/mmo/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">لعب جماعي (MMO)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/horror/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">رعب (Horror)</a></li>
							</ul>
						</div>

						<!-- Column 3: GAME POINTS -->
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('نقاط الألعاب', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/fc-25-points/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">FC 25 POINTS</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/pubg-mobile-uc/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">PUBG Mobile UC</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/gareena-free-fire-diamonds/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Garena Free Fire</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/fortnite-v-bucks/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Fortnite V-Bucks</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/minecraft-minecoins/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Minecraft Minecoins</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/gta-cards/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">GTA Cards</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/valorant-points/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Valorant Points</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/mobile-legends/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Mobile Legends</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/overwatch-coins/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Overwatch Coins</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/game-points/' ) ); ?>" class="text-[14px] text-white font-bold hover:text-mint-green mt-2 block transition-colors"><?php esc_html_e('عرض الكل', 'loo2'); ?></a></li>
							</ul>
						</div>

						<!-- Column 4: SUBSCRIPTIONS -->
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('الاشتراكات', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/xbox-live/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Xbox Live</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/nintendo-subscription/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Nintendo</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/psn-subscription/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">PSN Plus</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/ubisoft-plus/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Ubisoft Connect Plus</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/ea-play-subscription/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">EA Play</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/subscriptions/' ) ); ?>" class="text-[14px] text-white font-bold hover:text-mint-green mt-2 block transition-colors"><?php esc_html_e('عرض الكل', 'loo2'); ?></a></li>
							</ul>
						</div>

						<!-- Column 5: DLCS -->
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('الإضافات (DLCs)', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/call-of-duty-dlc/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Call of Duty</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/fortnite-dlc/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Fortnite Pack</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/the-sims-dlc/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">The Sims</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/destiny-2-dlc/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Destiny 2</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/monster-hunter-dlc/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">Monster Hunter</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/house-flipper-dlc/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">House Flipper</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/dlcs/' ) ); ?>" class="text-[14px] text-white font-bold hover:text-mint-green mt-2 block transition-colors"><?php esc_html_e('عرض الكل', 'loo2'); ?></a></li>
							</ul>
						</div>

					</div>
				</div>
			</div>

			<!-- Mega Menu Item: بطاقات الهدايا -->
			<div class="relative group" x-data="{ openMegaMenu: false }" @mouseenter="openMegaMenu = true" @mouseleave="openMegaMenu = false">
				<a href="<?php echo esc_url( home_url( '/product-category/gaming-gift-cards/' ) ); ?>" class="py-4 hover:text-mint-green flex items-center gap-1 transition-colors cursor-pointer" aria-haspopup="true" :aria-expanded="openMegaMenu">
					<?php esc_html_e( 'بطاقات الهدايا', 'loo2' ); ?>
					<span class="material-symbols-outlined text-[18px] transition-transform duration-300 transform group-hover:-rotate-180 hidden md:inline-block">expand_more</span>
				</a>
				<div x-show="openMegaMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="mega-menu-dropdown absolute top-full right-0 w-[1100px] bg-[#1a1a1a] shadow-2xl rounded-xl border border-white/10 p-8 z-[9999]" style="display: none;">
					<div class="grid grid-cols-5 gap-y-10 gap-x-6">
						<!-- Gaming Gift Cards -->
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('بطاقات الكمبيوتر', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/steam/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بطاقات ستيم</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/roblox/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">روبلوكس (Roblox)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/valorant/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">فالورانت (Valorant)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/meta-quest/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ميتا كويست (Meta Quest)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/world-of-warcraft/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">وورلد أوف ووركرافت</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/blizzard/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بليزارد (Blizzard)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/league-of-legends/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ليج أوف ليجندز</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/gamestop/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">جيم ستوب (GameStop)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/riot-access/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">رايوت أكسس (Riot Access)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('بطاقات الكونسول', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/psn-gift-cards/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بطاقات بلايستيشن (PSN)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/xbox-gift-cards/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بطاقات إكس بوكس (Xbox)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/nintendo-gift-cards/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بطاقات نينتندو (Nintendo)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('نقاط الألعاب', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/fc-24-points/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">نقاط FC 24</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/pubg-mobile-uc/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">شدات ببجي (PUBG UC)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/free-fire-diamonds/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">جواهر فري فاير</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/fortnite-v-bucks/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">في بوكس فورتنايت</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/minecraft-minecoins/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ماين كوينز (Minecoins)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/pubg-new-state-nc/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ببجي نيو ستيت NC</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/gta-cards/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بطاقات قراند (GTA)</a></li>
							</ul>
						</div>
						<!-- Non-Gaming Gift Cards Row 1 -->
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('الترفيه', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/netflix/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">نتفليكس (Netflix)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/apple/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أبل (Apple)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/hulu/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">هولو (Hulu)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/bigo-live/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بيقو لايف (Bigo Live)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/google-play/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">جوجل بلاي (Google Play)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('تجزئة وتسوق', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/amazon/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أمازون (Amazon)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/zalando/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">زالاندو (Zalando)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/walmart/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">وول مارت (Walmart)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/rewe/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ريوي (REWE)</a></li>
							</ul>
						</div>
						<!-- Non-Gaming Gift Cards Row 2 -->
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('طعام ومشروبات', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/starbucks/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ستاربكس (Starbucks)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/doordash/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">دور داش (DoorDash)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/uber-eats/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أوبر إيتس (Uber Eats)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/deliveroo/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ديليفرو (Deliveroo)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('سفر وتجارب', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/airbnb/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">إير بي إن بي (Airbnb)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/hotels-com/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">هوتيلز.كوم</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/uber/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أوبر (Uber)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('صحة وجمال', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/sephora/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">سيفورا (Sephora)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/douglas/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">دوغلاس (Douglas)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/rituals/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ريتشوالز (Rituals)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('محافظ رقمية', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/neosurf/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">نيوسيرف (Neosurf)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/cashlib/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">كاش ليب (CASHlib)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/paysafecard/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">باي سيف كارد</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/cashtocode/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">كاش تو كود (CashtoCode)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('عملات رقمية', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/binance/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بينانس (Binance)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/crypto-voucher/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">قسيمة كريبتو</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/gift-me-crypto/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">جيفت مي كريبتو</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<!-- Mega Menu Item: الاشتراكات -->
			<div class="relative group" x-data="{ openMegaMenu: false }" @mouseenter="openMegaMenu = true" @mouseleave="openMegaMenu = false">
				<a href="<?php echo esc_url( home_url( '/product-category/subscriptions/' ) ); ?>" class="py-4 hover:text-mint-green flex items-center gap-1 transition-colors cursor-pointer" aria-haspopup="true" :aria-expanded="openMegaMenu">
					<?php esc_html_e( 'الاشتراكات', 'loo2' ); ?>
					<span class="material-symbols-outlined text-[18px] transition-transform duration-300 transform group-hover:-rotate-180 hidden md:inline-block">expand_more</span>
				</a>
				<div x-show="openMegaMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="mega-menu-dropdown absolute top-full right-0 w-[700px] bg-[#1a1a1a] shadow-2xl rounded-xl border border-white/10 p-8 z-[9999]" style="display: none;">
					<div class="grid grid-cols-3 gap-6">
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('اشتراكات الألعاب', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/xbox-game-pass/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">إكس بوكس جيم باس</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/nintendo-online/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">نينتندو أونلاين</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/psn-plus/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بلس (PSN Plus)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/ubisoft-plus/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">يوبي سوفت بلس</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/ea-play/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">إي أيه بلاي (EA Play)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('الترفيه', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/crunchyroll/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">كرانشي رول (Crunchyroll)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/amazon-prime/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أمازون (Amazon)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/youtube-premium/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">يوتيوب (Youtube)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/discord-nitro/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ديسكورد (Discord)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/disney-plus/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ديزني بلس (Disney+)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('اشتراكات أخرى', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/tinder/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">تندر (Tinder)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/nordvpn/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">نورد في بي إن (NordVPN)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/apple-one/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أبل (Apple)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/doordash-pass/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">دور داش (DoorDash)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/tibia/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">تيبيا (Tibia)</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>

			<!-- Mega Menu Item: البرامج -->
			<div class="relative group" x-data="{ openMegaMenu: false }" @mouseenter="openMegaMenu = true" @mouseleave="openMegaMenu = false">
				<a href="<?php echo esc_url( home_url( '/product-category/software/' ) ); ?>" class="py-4 hover:text-mint-green flex items-center gap-1 transition-colors border-l border-white/20 pl-6 ml-2 cursor-pointer" aria-haspopup="true" :aria-expanded="openMegaMenu">
					<?php esc_html_e( 'البرامج', 'loo2' ); ?>
					<span class="material-symbols-outlined text-[18px] transition-transform duration-300 transform group-hover:-rotate-180 hidden md:inline-block">expand_more</span>
				</a>
				<div x-show="openMegaMenu" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="opacity-0 translate-y-2" x-transition:enter-end="opacity-100 translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="opacity-100 translate-y-0" x-transition:leave-end="opacity-0 translate-y-2" class="mega-menu-dropdown absolute top-full right-0 w-[1000px] bg-[#1a1a1a] shadow-2xl rounded-xl border border-white/10 p-8 z-[9999]" style="display: none;">
					<div class="grid grid-cols-5 gap-6">
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('حماية وفيروسات', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/avast-ultimate/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أفاست التيميت (Avast)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/norton/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">نورتون (Norton)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/mcafee-livesafe/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">مكافي لايف سيف</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/bitdefender/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">بت ديفيندر (Bitdefender)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/panda-dome/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">باندا دوم (Panda Dome)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('شبكات VPN', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/exitlag/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">إكزت لاج (ExitLag)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/avg-secure-vpn/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">إيه في جي (AVG VPN)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/surfshark-vpn/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">سيرف شارك (Surfshark)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/avast-secureline-vpn/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أفاست سكيور لاين</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('تحسين النظام', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/avast-driver-updater/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أفاست درايفر أبديتر</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/ccleaner-professional/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">سي كلينر بروفيشينال</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/driver-booster/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">درايفر بوستر 10</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('نسخ احتياطي واستعادة', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/aomei-backupper/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أوماي باكابر (AOMEI)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/easeus-partition-master/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">إيز أس بارتشن (EaseUS)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/easeus-data-recovery/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">إيز أس داتا ريكفري</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/fone-tool/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">فون تول (Fone Tool)</a></li>
							</ul>
						</div>
						<div>
							<h3 class="text-white text-[13px] font-black uppercase mb-4 tracking-wider"><?php esc_html_e('برامج أخرى', 'loo2'); ?></h3>
							<ul class="space-y-3">
								<li><a href="<?php echo esc_url( home_url( '/product-category/windows-11/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">ويندوز 11 (Windows 11)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/ashampoo-pdf-pro/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">أسامبو بي دي إف برو</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/dolby-atmos/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">دولبي أتموس (Dolby Atmos)</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/movavi-video-suite/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">موفافي فيديو سويت</a></li>
								<li><a href="<?php echo esc_url( home_url( '/product-category/adguard-premium/' ) ); ?>" class="text-[14px] text-gray-300 font-normal hover:text-white transition-colors">آد جارد (AdGuard)</a></li>
							</ul>
						</div>
					</div>
				</div>
			</div>
			<a class="py-4 hover:text-mint-green transition-colors font-bold text-mint-green" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>">
				<i class="fa-solid fa-store ml-1"></i>
				<?php esc_html_e( 'المتجر', 'loo2' ); ?>
			</a>
		</nav>
	</div>
</div>

<!-- Login Modal -->
<div x-data="{ loginModalOpen: false, loginView: 'login', switchLoginView(view) { this.loginView = view; } }" @open-login-modal.window="loginModalOpen = true">
	<?php get_template_part( 'template-parts/components/login', 'modal' ); ?>
</div>

<!-- Mobile Menu Overlay -->
<div class="mobile-menu-overlay fixed inset-0 bg-black/50 z-40 opacity-0 pointer-events-none transition-opacity" aria-hidden="true"></div>

<!-- Mobile Menu -->
<div class="mobile-menu fixed top-0 right-0 h-full w-80 max-w-full bg-driffle-black z-50 transform translate-x-full transition-transform duration-300" aria-hidden="true">
	<div class="p-4 border-b border-white/10 flex justify-between items-center">
		<a class="flex items-center gap-2" href="<?php echo esc_url( home_url( '/' ) ); ?>">
			<div class="w-8 h-8 bg-mint-green rounded flex items-center justify-center text-driffle-black font-black text-xl">D</div>
			<span class="text-xl font-extrabold tracking-tighter text-pure-white"><?php bloginfo( 'name' ); ?></span>
		</a>
		<button class="mobile-menu-close p-2 hover:bg-white/10 rounded-full transition-colors text-pure-white">
			<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
				<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
			</svg>
		</button>
	</div>
	<div class="p-4">
		<?php
		if ( has_nav_menu( 'primary' ) ) {
			wp_nav_menu(
				array(
					'theme_location' => 'primary',
					'menu_id'        => 'mobile-menu',
					'container'      => 'nav',
					'menu_class'     => 'space-y-4',
					'fallback_cb'    => false,
				)
			);
		}
		?>
	</div>
</div>

<script>
function mobileSearchComponent() {
	return {
		query: '',
		results: [],
		loading: false,

		init() {
			// Auto-focus input when overlay opens
			this.$nextTick(() => {
				this.$refs.mobileSearchInput?.focus();
			});
		},

		search() {
			if (this.query.length < 2) {
				this.results = [];
				return;
			}

			this.loading = true;

			fetch(`${loo2Ajax.ajaxUrl}?action=loo2_product_search&q=${encodeURIComponent(this.query)}&nonce=${loo2Ajax.nonce}`)
				.then(response => response.json())
				.then(data => {
					this.loading = false;
					if (data.success && data.data.products) {
						this.results = data.data.products;
					} else {
						this.results = [];
					}
				})
				.catch(error => {
					console.error('Search error:', error);
					this.loading = false;
					this.results = [];
				});
		}
	}
}
</script>

<style>
	.mobile-menu.is-open {
		transform: translateX(0);
	}
	.mobile-menu-overlay.is-visible {
		opacity: 1;
		pointer-events: auto;
	}

	/* Custom Scrollbar for Search Results */
	.search-results-scroll::-webkit-scrollbar {
		width: 6px;
	}
	.search-results-scroll::-webkit-scrollbar-track {
		background: transparent;
	}
	.search-results-scroll::-webkit-scrollbar-thumb {
		background: rgba(255, 255, 255, 0.2);
		border-radius: 3px;
	}
	.search-results-scroll::-webkit-scrollbar-thumb:hover {
		background: rgba(255, 255, 255, 0.3);
	}
	/* Firefox */
	.search-results-scroll {
		scrollbar-width: thin;
		scrollbar-color: rgba(255, 255, 255, 0.2) transparent;
	}

	@media (max-width: 767px) {
		.mega-menu-dropdown {
			display: none !important;
		}
		#site-navigation .material-symbols-outlined {
			display: none !important;
		}
	}
</style>


