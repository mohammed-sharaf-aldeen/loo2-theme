<?php
/**
 * Search form component with AJAX search
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

$unique_id = wp_unique_id( 'search-form-' );
?>

<div class="relative group" x-data="searchComponent()" @click.away="closeResults()">
	<form role="search" method="get" action="<?php echo esc_url( home_url( '/' ) ); ?>" @submit.prevent="handleSubmit()">
		<div class="absolute inset-y-0 right-0 pr-4 flex items-center pointer-events-none">
			<span class="material-symbols-outlined text-gray-400 group-focus-within:text-driffle-black transition-colors">search</span>
		</div>
		<label for="<?php echo esc_attr( $unique_id ); ?>" class="sr-only"><?php esc_html_e( 'البحث', 'loo2' ); ?></label>
		<input 
			type="search" 
			id="<?php echo esc_attr( $unique_id ); ?>"
			name="s" 
			class="input-search"
			placeholder="<?php esc_attr_e( 'البحث عن الألعاب، بطاقات الهدايا والمزيد...', 'loo2' ); ?>"
			value="<?php echo esc_attr( get_search_query() ); ?>"
			x-model="query"
			@input.debounce.300ms="search()"
			@focus="handleFocus()"
			autocomplete="off"
		/>
		<?php if ( function_exists( 'WC' ) ) : ?>
			<input type="hidden" name="post_type" value="product" />
		<?php endif; ?>
	</form>

	<!-- Desktop: Dropdown Results -->
	<div 
		x-show="showResults && results.length > 0" 
		x-transition:enter="transition ease-out duration-200"
		x-transition:enter-start="opacity-0 translate-y-1"
		x-transition:enter-end="opacity-100 translate-y-0"
		x-transition:leave="transition ease-in duration-150"
		x-transition:leave-start="opacity-100 translate-y-0"
		x-transition:leave-end="opacity-0 translate-y-1"
		class="hidden md:block absolute top-full left-0 right-0 mt-2 bg-driffle-black/95 backdrop-blur-md border border-white/10 rounded-lg shadow-2xl max-h-[450px] overflow-y-auto z-50 search-results-scroll"
		style="display: none;"
	>
		<div class="p-3">
			<h3 class="text-xs font-bold text-gray-400 uppercase mb-2 px-2"><?php esc_html_e( 'نتائج البحث', 'loo2' ); ?></h3>
			<div class="space-y-1">
				<template x-for="product in results" :key="product.id">
					<a :href="product.url" class="flex gap-4 p-3 rounded-lg hover:bg-white/5 transition-colors group">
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
							<h4 class="text-sm font-bold text-pure-white line-clamp-2 mb-2 leading-tight group-hover:text-mint-green transition-colors" x-text="product.title"></h4>
								<div class="flex items-center gap-1.5">
								<span class="text-sm font-black text-pure-white" x-html="product.price"></span>
								<span x-show="product.on_sale && product.sale_percentage > 0" class="text-[9px] font-black px-1.5 py-0.5 rounded-full bg-accent-red text-white" x-text="'-' + product.sale_percentage + '%'"></span>
							</div>
						</div>
					</a>
				</template>
			</div>
		</div>
	</div>

	<!-- Loading State -->
	<div 
		x-show="loading" 
		class="hidden md:block absolute top-full left-0 right-0 mt-2 bg-driffle-black/95 backdrop-blur-md border border-white/10 rounded-lg shadow-2xl p-4 z-50"
		style="display: none;"
	>
		<div class="flex items-center justify-center gap-2 text-gray-400">
			<span class="material-symbols-outlined animate-spin">progress_activity</span>
			<span class="text-sm"><?php esc_html_e( 'جاري البحث...', 'loo2' ); ?></span>
		</div>
	</div>

	<!-- No Results -->
	<div 
		x-show="showResults && !loading && results.length === 0 && query.length >= 2" 
		class="hidden md:block absolute top-full left-0 right-0 mt-2 bg-driffle-black/95 backdrop-blur-md border border-white/10 rounded-lg shadow-2xl p-4 z-50"
		style="display: none;"
	>
		<div class="text-center text-gray-400">
			<span class="material-symbols-outlined text-4xl mb-2">search_off</span>
			<p class="text-sm"><?php esc_html_e( 'لا توجد نتائج', 'loo2' ); ?></p>
		</div>
	</div>
</div>

<style>
	/* Custom Scrollbar for Search Results */
	.search-results-scroll::-webkit-scrollbar {
		width: 6px;
	}
	.search-results-scroll::-webkit-scrollbar-track {
		background: #212121;
		border-radius: 3px;
	}
	.search-results-scroll::-webkit-scrollbar-thumb {
		background: #444444;
		border-radius: 3px;
	}
	.search-results-scroll::-webkit-scrollbar-thumb:hover {
		background: #555555;
	}
	/* Firefox */
	.search-results-scroll {
		scrollbar-width: thin;
		scrollbar-color: #444444 #212121;
	}
</style>

<script>
function searchComponent() {
	return {
		query: '',
		results: [],
		showResults: false,
		loading: false,

		search() {
			if (this.query.length < 2) {
				this.results = [];
				this.showResults = false;
				return;
			}

			this.loading = true;
			this.showResults = true;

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
		},

		handleFocus() {
			if (this.query.length >= 2 && this.results.length > 0) {
				this.showResults = true;
			}
		},

		closeResults() {
			this.showResults = false;
		},

		handleSubmit() {
			if (this.query.length >= 2) {
				window.location.href = `<?php echo esc_url( home_url( '/' ) ); ?>?s=${encodeURIComponent(this.query)}&post_type=product`;
			}
		}
	}
}
</script>
