<?php
/**
 * The template for displaying 404 pages (not found)
 *
 * @link https://codex.wordpress.org/Creating_an_Error_404_Page
 *
 * @package loo2
 */

get_header();
?>

<div class="relative min-h-[80vh] flex items-center justify-center overflow-hidden bg-[#0c0c0c] px-4 py-24 sm:px-6 lg:px-8">
    <!-- Background Decor -->
    <div class="absolute inset-0 pointer-events-none overflow-hidden">
        <div class="absolute -top-[10%] -left-[10%] w-[40%] h-[40%] bg-mint-green/10 blur-[120px] rounded-full"></div>
        <div class="absolute -bottom-[10%] -right-[10%] w-[40%] h-[40%] bg-blue-500/10 blur-[120px] rounded-full"></div>
    </div>

    <div class="relative z-10 max-w-xl w-full text-center">
        <!-- Error Code -->
        <div class="relative inline-block mb-8">
            <h1 class="text-[120px] md:text-[180px] font-black leading-none tracking-tighter text-transparent bg-clip-text bg-gradient-to-b from-mint-green to-blue-500 opacity-20 select-none animate-pulse">
                404
            </h1>
            <div class="absolute inset-0 flex items-center justify-center">
                <span class="text-4xl md:text-6xl font-black text-white drop-shadow-2xl">
                    <?php esc_html_e( 'أوبس!', 'loo2' ); ?>
                </span>
            </div>
        </div>

        <!-- Message -->
        <div class="space-y-4 mb-12">
            <h2 class="text-2xl md:text-3xl font-bold text-white tracking-tight">
                <?php esc_html_e( 'الصفحة التي تبحث عنها مفقودة', 'loo2' ); ?>
            </h2>
            <p class="text-gray-400 text-lg max-w-md mx-auto leading-relaxed">
                <?php esc_html_e( 'يبدو أنك سلكت طريقاً خاطئاً في عالم الألعاب. لا تقلق، يمكننا العودة دائماً إلى نقطة البداية.', 'loo2' ); ?>
            </p>
        </div>

        <!-- Search Bar -->
        <div class="max-w-md mx-auto mb-12">
            <form role="search" method="get" class="relative group" action="<?php echo esc_url( home_url( '/' ) ); ?>">
                <input type="search" 
                       class="w-full bg-[#1a1a1a] border border-white/5 text-white rounded-full py-4 px-6 ps-14 focus:ring-2 focus:ring-mint-green focus:border-transparent outline-none transition-all duration-300 placeholder-gray-500" 
                       placeholder="<?php echo esc_attr_x( 'ابحث عن لعبتك المفضلة...', 'placeholder', 'loo2' ); ?>" 
                       value="<?php echo get_search_query(); ?>" 
                       name="s" />
                <input type="hidden" name="post_type" value="product" />
                <button type="submit" class="absolute inset-inline-start-2 top-1/2 -translate-y-1/2 bg-mint-green text-driffle-black p-2.5 rounded-full hover:bg-white transition-colors duration-300">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                    </svg>
                </button>
            </form>
        </div>

        <!-- Actions -->
        <div class="flex flex-col sm:flex-row items-center justify-center gap-4">
            <a href="<?php echo esc_url( home_url( '/' ) ); ?>" 
               class="w-full sm:w-auto px-8 py-4 bg-mint-green text-driffle-black font-black rounded-xl hover:bg-white hover:scale-105 active:scale-95 transition-all duration-300 shadow-lg shadow-mint-green/20">
                <?php esc_html_e( 'العودة للرئيسية', 'loo2' ); ?>
            </a>
            <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" 
               class="w-full sm:w-auto px-8 py-4 bg-white/5 text-white font-bold rounded-xl border border-white/10 hover:bg-white/10 hover:scale-105 active:scale-95 transition-all duration-300">
                <?php esc_html_e( 'تصفح المتجر', 'loo2' ); ?>
            </a>
        </div>
    </div>
</div>

<?php
// Recommended Products Section
if ( function_exists( 'wc_get_products' ) ) :
    $products = wc_get_products(
        array(
            'limit'   => 4,
            'orderby' => 'rand',
            'status'  => 'publish',
        )
    );

    if ( ! empty( $products ) ) :
    ?>
    <section class="py-24 bg-[#0c0c0c] border-t border-white/5">
        <div class="container-loo2">
            <div class="flex items-center justify-between mb-12">
                <h2 class="text-2xl md:text-3xl font-black text-white">
                    <?php esc_html_e( 'قد يعجبك أيضاً', 'loo2' ); ?>
                </h2>
                <a href="<?php echo esc_url( get_permalink( wc_get_page_id( 'shop' ) ) ); ?>" class="text-mint-green hover:text-white transition-colors duration-300 font-bold flex items-center gap-2">
                    <?php esc_html_e( 'عرض الكل', 'loo2' ); ?>
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2.5" stroke="currentColor" class="w-4 h-4 rtl:rotate-180">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5 21 12m0 0-7.5 7.5M21 12H3" />
                    </svg>
                </a>
            </div>
            
            <div class="grid grid-cols-2 lg:grid-cols-4 gap-6">
                <?php foreach ( $products as $product ) : ?>
                    <div class="product-card-wrapper">
                        <?php
                        get_template_part(
                            'template-parts/components/product',
                            'card',
                            array( 'product' => $product )
                        );
                        ?>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>
    <?php
    endif;
endif;
?>

<?php
get_footer();
