<?php
/**
 * The template for displaying product content in the single-product.php template
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/content-single-product.php.
 *
 * @see     https://docs.woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 3.6.0
 */

defined( 'ABSPATH' ) || exit;

global $product;

/**
 * Hook: woocommerce_before_single_product.
 *
 * @hooked wc_print_notices - 10
 */
do_action( 'woocommerce_before_single_product' );

if ( post_password_required() ) {
	echo get_the_password_form(); // WPCS: XSS ok.
	return;
}

// Get Image
$image_id  = $product->get_image_id();
$image_url = $image_id ? wp_get_attachment_image_url( $image_id, 'full' ) : wc_placeholder_img_src( 'full' );

// Helper to get attribute value by multiple keys/labels
$get_attr_by_keys = function($keys) use ($product) {
    if ( ! is_object( $product ) ) return false;
    $atts = $product->get_attributes();
    if ( empty($atts) ) return false;
    
    foreach ( $atts as $attr_key => $attr ) {
        $attr_name = $attr->get_name();
        $attr_label = wc_attribute_label( $attr_name, $product );
        
        foreach ($keys as $allowed_key) {
            if ( strcasecmp($attr_key, $allowed_key) === 0 || 
                 strcasecmp($attr_name, $allowed_key) === 0 ||
                 mb_strtolower($attr_label) === mb_strtolower($allowed_key) ) {
                 
                if ( $attr->is_taxonomy() ) {
                    $terms = wc_get_product_terms( $product->get_id(), $attr_name, array( 'fields' => 'names' ) );
                    return !empty($terms) && !is_wp_error($terms) ? implode( ', ', $terms ) : false;
                } else {
                    return implode( ', ', $attr->get_options() );
                }
            }
        }
    }
    return false;
};

// Get Meta Data - Prioritize Product Attributes over Loo2 custom fields
$attr_region = $get_attr_by_keys(array('pa_region', 'region', 'المنطقة'));
if ( ! empty( $attr_region ) ) {
    $region = $attr_region;
} else {
    $g2a_region = get_post_meta( $product->get_id(), '_g2a_region', true );
    $loo2_region = get_post_meta( $product->get_id(), '_loo2_region', true );
    $region = !empty($g2a_region) ? $g2a_region : (!empty($loo2_region) ? $loo2_region : 'Global');
}

$attr_platform = $get_attr_by_keys(array('pa_platform', 'platform', 'المنصة'));
if ( ! empty( $attr_platform ) ) {
    $platform = $attr_platform;
} else {
    $g2a_platform = get_post_meta( $product->get_id(), '_g2a_platform', true );
    $loo2_platform = get_post_meta( $product->get_id(), '_loo2_platform', true );
    $platform = !empty($g2a_platform) ? $g2a_platform : (!empty($loo2_platform) ? $loo2_platform : 'Steam');
}

$type_label = get_post_meta( $product->get_id(), '_loo2_type_label', true ) ?: 'Key';

// Determine OS based on platform, fallback to _loo2_os or Windows
$os = get_post_meta( $product->get_id(), '_loo2_os', true ) ?: 'Windows';
$platform_lower = strtolower($platform);
if (stripos($platform_lower, 'nintendo') !== false || stripos($platform_lower, 'switch') !== false) {
    $os = 'Nintendo';
} elseif (stripos($platform_lower, 'playstation') !== false || stripos($platform_lower, 'psn') !== false || stripos($platform_lower, 'ps4') !== false || stripos($platform_lower, 'ps5') !== false) {
    $os = 'PlayStation';
} elseif (stripos($platform_lower, 'xbox') !== false) {
    $os = 'Xbox';
} elseif (stripos($platform_lower, 'mac') !== false) {
    $os = 'Mac OS';
} else {
    $os = 'Windows'; // Default for PC
}

// Check if variable
$is_variable = $product->is_type('variable');
?>

<style>
/* Hide scrollbar for screenshots carousel */
.scrollbar-hide::-webkit-scrollbar { display: none; }
.scrollbar-hide { -ms-overflow-style: none; scrollbar-width: none; }
</style>

<div id="product-<?php the_ID(); ?>" <?php post_class( 'pb-12' ); ?>>
    
    <!-- Breadcrumb -->
    <div class="container mx-auto px-4 py-3 text-xs text-gray-500 font-medium dark:text-gray-400">
        <?php woocommerce_breadcrumb( array( 'delimiter' => ' <span class="mx-2 text-gray-400 dark:text-gray-600">›</span> ' ) ); ?>
    </div>

    <div class="container mx-auto px-4">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-4 lg:gap-5 items-start">
            
            <!-- Left Content Area (Image + Info + Description) -->
            <div class="lg:col-span-9">
                
                <!-- Inner Grid for Image + Info -->
                <div class="grid grid-cols-10 md:grid-cols-9 gap-4 lg:gap-5 items-start">
            
            <!-- Left Column: Image (RTL: Right) -->
            <div class="col-span-3 md:col-span-2">
                <div class="relative rounded-xl overflow-hidden shadow-lg group border border-gray-200 dark:border-white/5 bg-white dark:bg-[#161616]">
                    <img src="<?php echo esc_url( $image_url ); ?>" alt="<?php echo esc_attr( $product->get_name() ); ?>" class="w-full h-auto object-cover aspect-[3/4] cursor-pointer open-gallery-modal">
                    <div class="absolute bottom-3 left-3">
                         <button class="bg-white/90 dark:bg-black/60 backdrop-blur-md text-gray-900 dark:text-white px-2.5 py-1 rounded-md flex items-center gap-1.5 hover:bg-white dark:hover:bg-black/80 transition-colors text-[10px] font-bold border border-gray-200 dark:border-white/10 shadow-sm open-gallery-modal">
                            <span class="material-symbols-outlined text-[14px]">image</span>
                            <?php esc_html_e( 'View', 'loo2' ); ?>
                         </button>
                    </div>
                </div>
            </div>

            <!-- Center Column: Info (RTL: Center) -->
            <div class="col-span-7 md:col-span-7">
                <!-- Title & Rating -->
                <div class="mb-6">
                    <h1 class="text-[20px] leading-7 font-black text-gray-900 dark:text-white mb-2 tracking-tight"><?php the_title(); ?></h1>
                    
                    <div class="flex items-center gap-2">
                        <span class="bg-mint-green text-driffle-black text-[12px] leading-[16px] font-black px-1.5 py-0.5 rounded uppercase tracking-wider shadow-sm">
                            <?php echo esc_html( $type_label ); ?>
                        </span>
                        
                         <div class="flex items-center gap-1">
                            <div class="flex items-center text-[#eab308] text-[10px] gap-[1px]">
                                <span class="material-symbols-outlined text-[13px] filled">star</span>
                                <span class="material-symbols-outlined text-[13px] filled">star</span>
                                <span class="material-symbols-outlined text-[13px] filled">star</span>
                                <span class="material-symbols-outlined text-[13px] filled">star</span>
                                <span class="material-symbols-outlined text-[13px]">star</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Divider after Title -->
                <div class="border-t border-gray-200 dark:border-white/10 mb-6"></div>

                <!-- Info Grid -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-x-5 gap-y-4 mb-6">
                    
                    <!-- Activation -->
                    <?php
                    $visitor_country = loo2_get_visitor_country();
                    $country_name_ar = loo2_get_country_name_ar( $visitor_country );
                    $is_supported = loo2_is_country_in_region( $region, $visitor_country );
                    ?>
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-lg bg-gray-50 dark:bg-[#111] flex items-center justify-center shrink-0 border border-gray-100 dark:border-white/5">
                            <?php if ( $is_supported ) : ?>
                                <span class="material-symbols-outlined text-green-500 !text-[32px]">check_circle</span>
                            <?php else : ?>
                                <span class="material-symbols-outlined text-red-500 !text-[32px]">cancel</span>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <?php if ( $is_supported ) : ?>
                                <div class="text-gray-900 dark:text-gray-200 font-semibold text-sm leading-5 truncate"><?php printf( esc_html__( 'يمكن التفعيل في %s', 'loo2' ), esc_html( $country_name_ar ) ); ?></div>
                            <?php else : ?>
                                <div class="text-red-500 font-semibold text-sm leading-5 truncate"><?php printf( esc_html__( 'قد لا يعمل في %s', 'loo2' ), esc_html( $country_name_ar ) ); ?></div>
                                <div class="text-gray-500 dark:text-gray-400 text-xs mt-0.5"><?php printf( esc_html__( 'هذا المنتج متاح لمنطقة: %s', 'loo2' ), esc_html( $region ) ); ?></div>
                            <?php endif; ?>
                        </div>
                    </div>

                    <!-- Region -->
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-lg bg-gray-50 dark:bg-[#111] flex items-center justify-center shrink-0 border border-gray-100 dark:border-white/5">
                             <!-- Globe Icon SVG -->
                            <svg class="w-8 h-8 text-mint-green" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm leading-5 truncate"><span class="text-gray-500 dark:text-gray-400 font-medium"><?php esc_html_e( 'المنطقة:', 'loo2' ); ?></span> <span class="text-gray-900 dark:text-white font-semibold"><?php echo esc_html( $region ); ?></span></div>
                        </div>
                    </div>

                    <!-- Platform -->
                    <div class="flex items-center gap-4">
                        <div class="w-14 h-14 rounded-lg bg-gray-50 dark:bg-[#111] flex items-center justify-center shrink-0 border border-gray-100 dark:border-white/5">
                            <?php if ( stripos($platform, 'steam') !== false ) : ?>
                                <!-- Steam SVG -->
                                <!-- Steam Icon -->
                                <img src="<?php echo get_template_directory_uri(); ?>/assets/img/Steam_icon_logo.svg.png" alt="Steam" class="w-8 h-8 object-contain">
                            <?php else: ?>
                                <span class="material-symbols-outlined text-gray-700 dark:text-white !text-[32px]">gamepad</span>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm leading-5 truncate"><span class="text-gray-500 dark:text-gray-400 font-medium"><?php esc_html_e( 'المنصة:', 'loo2' ); ?></span> <span class="text-gray-900 dark:text-white font-semibold"><?php echo esc_html( $platform ); ?></span></div>
                        </div>
                    </div>

                     <!-- OS -->
                     <div class="flex items-center gap-4">
                        <?php
                        $os_lower = strtolower($os);
                        $os_icon = 'desktop_windows'; // default
                        if (strpos($os_lower, 'windows') !== false) {
                            $os_icon = 'windows'; 
                        } elseif (strpos($os_lower, 'mac') !== false) {
                            $os_icon = 'apple';
                        } elseif (strpos($os_lower, 'linux') !== false) {
                            $os_icon = 'linux';
                        }
                        ?>
                        <div class="w-14 h-14 rounded-lg bg-gray-50 dark:bg-[#111] flex items-center justify-center shrink-0 border border-gray-100 dark:border-white/5">
                            <?php if ($os_icon == 'windows'): ?>
                                <!-- Windows SVG -->
                                 <svg class="w-8 h-8 text-mint-green" fill="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path d="M0 3.449L9.75 2.1v9.451H0V3.449zm10.949-1.676L24 0v11.323H10.949V1.773zm-10.949 11.24h9.75v9.214L0 20.551v-7.538zm10.949 0H24V24l-13.051-1.912v-9.075z"/></svg>
                            <?php else: ?>
                                <span class="material-symbols-outlined text-blue-500 !text-[32px]"><?php echo $os_icon; ?></span>
                            <?php endif; ?>
                        </div>
                        <div class="flex-1 min-w-0">
                            <div class="text-sm leading-5"><span class="text-gray-500 dark:text-gray-400 font-medium"><?php esc_html_e( 'يعمل على:', 'loo2' ); ?></span> <span class="text-gray-900 dark:text-white font-semibold"><?php echo esc_html( $os ); ?></span></div>
                            <a href="#system-requirements" class="text-mint-green text-sm font-medium hover:underline transition-colors">
                                <?php esc_html_e( 'متطلبات النظام', 'loo2' ); ?>
                            </a>
                        </div>
                    </div>

                </div>

                <!-- Divider -->
                <div class="border-t border-gray-200 dark:border-white/5 my-4"></div>

                <!-- Editions (Placeholder for Variations) -->
                <!-- Dynamic Variations (Driffle Style) -->
                <!-- Attribute Swatches (Driffle Style) -->
                <?php if ( $is_variable ) : 
                    $attributes = $product->get_variation_attributes();
                ?>
                <div id="loo2-attribute-swatches" class="mb-6 relative z-20">
                    <?php foreach ( $attributes as $attribute_name => $options ) : 
                        // Get taxonomy label
                         $attribute_label = wc_attribute_label( $attribute_name );
                    ?>
                    <div class="mb-4">
                        <h3 class="text-sm font-bold text-gray-400 mb-2 uppercase tracking-wide"><?php echo esc_html( $attribute_label ); ?></h3>
                        
                        <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 lg:grid-cols-5 gap-2.5">
                            <?php foreach ( $options as $option ) : 
                                // Calculate "From" price for this term
                                 $price_html = loo2_get_term_price_from_variations( $product, $attribute_name, $option );
                                 
                                 // Term Name
                                 $term_name = $option;
                                 // Attempt to get pretty name if it's a taxonomy
                                 if ( taxonomy_exists( $attribute_name ) ) {
                                     $term = get_term_by( 'slug', $option, $attribute_name );
                                     if ( $term && ! is_wp_error( $term ) ) {
                                         $term_name = $term->name;
                                     }
                                 }
                            ?>
                            <div class="loo2-swatch-card border bg-[#0d0d0d] rounded-xl p-4 relative cursor-pointer transition-all group border-[#333] hover:border-gray-500 flex flex-col justify-between h-full min-h-[80px]"
                                 data-attribute="<?php echo esc_attr( $attribute_name ); ?>"
                                 data-value="<?php echo esc_attr( $option ); ?>">
                                
                                <div class="flex justify-between items-start w-full mb-1">
                                    <!-- Radio Indicator (Left) -->
                                    <div class="swatch-radio w-5 h-5 rounded-full border-2 border-[#444] group-hover:border-gray-400 flex items-center justify-center transition-colors shrink-0">
                                        <div class="swatch-radio-inner w-2.5 h-2.5 rounded-full bg-[#22c55e] opacity-0 transform scale-0 transition-all duration-200"></div>
                                    </div>
                                    
                                    <!-- Title (Right) -->
                                    <span class="font-bold text-white text-sm text-right"><?php echo esc_html( $term_name ); ?></span>
                                </div>

                                <!-- Price (Bottom-Left) -->
                                <div class="flex justify-start w-full mt-auto">
                                   <div class="text-left">
                                       <span class="text-xs text-gray-500 font-medium"><?php esc_html_e( 'from', 'loo2' ); ?></span> 
                                       <span class="text-sm font-bold text-white"><?php echo wp_kses_post( $price_html ); ?></span>
                                   </div>
                                </div>
                            </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                    <?php endforeach; ?>
                </div>
                
                <!-- Hidden WooCommerce Variation Form (Required for JS to work) -->
                <div class="hidden wc-hidden-form">
                    <?php woocommerce_template_single_add_to_cart(); ?>
                </div>

                <!-- Hidden WooCommerce Form Sync Script (Updated for Swatches) -->
                <script>
                (function() {
                    console.log('Swatch script loaded');
                    
                    var selectedColor = '#22c55e'; // Mint green
                    var unselectedBorder = '#333';
                    var unselectedBg = '#0d0d0d';
                    var selectedBg = 'rgba(34, 197, 94, 0.1)'; // green with 10% opacity
                    
                    function initSwatches() {
                        console.log('Initializing swatches...');
                        
                        var cards = document.querySelectorAll('.loo2-swatch-card');
                        console.log('Found ' + cards.length + ' swatch cards');
                        
                        if (cards.length === 0) {
                            console.log('No cards found, retrying in 500ms...');
                            setTimeout(initSwatches, 500);
                            return;
                        }
                        
                        cards.forEach(function(card) {
                            card.addEventListener('click', function(e) {
                                e.preventDefault();
                                e.stopPropagation();
                                console.log('Card clicked:', this.dataset.attribute, this.dataset.value);
                                
                                var attributeName = this.dataset.attribute;
                                var value = this.dataset.value;
                                
                                // Find hidden select for this attribute
                                var selectName = 'attribute_' + attributeName;
                                var select = document.querySelector('select[name="' + selectName + '"]');
                                
                                if (select) {
                                    console.log('Found select, setting value to:', value);
                                    select.value = value;
                                    select.dispatchEvent(new Event('change', { bubbles: true }));
                                } else {
                                    console.log('Select not found for:', selectName);
                                }
                                
                                // Update Visuals for this specific attribute group
                                var grid = this.closest('.grid');
                                var groupCards = grid.querySelectorAll('.loo2-swatch-card');
                                
                                groupCards.forEach(function(gc) {
                                    gc.classList.remove('selected');
                                    gc.style.borderColor = unselectedBorder;
                                    gc.style.backgroundColor = unselectedBg;
                                    
                                    var radio = gc.querySelector('.swatch-radio');
                                    if (radio) {
                                        radio.style.borderColor = '#444';
                                    }
                                    
                                    var inner = gc.querySelector('.swatch-radio-inner');
                                    if (inner) {
                                        inner.style.opacity = '0';
                                        inner.style.transform = 'scale(0)';
                                    }
                                });
                                
                                // Highlight clicked card
                                this.classList.add('selected');
                                this.style.borderColor = selectedColor;
                                this.style.backgroundColor = selectedBg;
                                
                                var radio = this.querySelector('.swatch-radio');
                                if (radio) {
                                    radio.style.borderColor = selectedColor;
                                }
                                
                                var inner = this.querySelector('.swatch-radio-inner');
                                if (inner) {
                                    inner.style.opacity = '1';
                                    inner.style.transform = 'scale(1)';
                                }
                            });
                        });
                        
                        // Auto-select first card in each group
                        var grids = document.querySelectorAll('#loo2-attribute-swatches .grid');
                        grids.forEach(function(grid) {
                            var firstCard = grid.querySelector('.loo2-swatch-card');
                            if (firstCard) {
                                console.log('Auto-clicking first card');
                                firstCard.click();
                            }
                        });
                    }
                    
                    // Run on DOMContentLoaded
                    if (document.readyState === 'loading') {
                        document.addEventListener('DOMContentLoaded', initSwatches);
                    } else {
                        initSwatches();
                    }
                })();
                </script>
                <?php endif; ?>

            </div>

                </div> <!-- Close Inner Grid for Image + Info -->

                <!-- Custom Description Section (Inside Left Content Area) -->
                <div class="mt-8">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4"><?php esc_html_e( 'وصف المنتج', 'loo2' ); ?></h2>
                    
                    <div class="bg-white dark:bg-[#161616] border border-gray-200 dark:border-white/5 rounded-xl p-6 relative">
                        
                        <h3 class="text-lg font-bold text-gray-900 dark:text-white mb-4"><?php printf( esc_html__( 'عن %s', 'loo2' ), get_the_title() ); ?></h3>
                        
                        <!-- Tags/Genres -->
                        <div class="flex flex-wrap gap-2 mb-6">
                            <?php 
                            $terms = get_the_terms( $product->get_id(), 'product_tag' );
                            if ( ! $terms || is_wp_error( $terms ) ) {
                                $terms = get_the_terms( $product->get_id(), 'product_cat' );
                            }
                            
                            if ( $terms && ! is_wp_error( $terms ) ) : 
                                foreach ( $terms as $term ) : ?>
                                    <span class="bg-gray-100 dark:bg-white/5 text-gray-700 dark:text-gray-300 text-xs font-bold px-3 py-1.5 rounded-full hover:bg-gray-200 dark:hover:bg-white/10 transition-colors cursor-default">
                                        <?php echo esc_html( $term->name ); ?>
                                    </span>
                                <?php endforeach; 
                            endif; 
                            ?>
                        </div>

                        <!-- Content -->
                        <div class="prose dark:prose-invert max-w-none text-sm text-gray-600 dark:text-gray-300 leading-relaxed overflow-hidden transition-all duration-300 relative" id="product-description-content" style="max-height: 150px;">
                            <?php the_content(); ?>
                            
                            <!-- Fade Overlay -->
                             <div class="absolute bottom-0 left-0 w-full h-24 bg-gradient-to-t from-white dark:from-[#161616] to-transparent pointer-events-none transition-opacity duration-300" id="description-fade"></div>
                        </div>
                        
                        <!-- Read More Button -->
                        <button id="toggle-description" class="text-gray-900 dark:text-white font-bold text-sm mt-4 hover:underline focus:outline-none flex items-center gap-1">
                            <span><?php esc_html_e( 'اقرأ المزيد', 'loo2' ); ?></span>
                            <span class="material-symbols-outlined text-lg">expand_more</span>
                        </button>
                    </div>
                </div>

                <!-- System Requirements Section -->
                <?php 
                $system_requirements = get_post_meta( $product->get_id(), '_g2a_system_requirements', true );
                if ( ! empty( $system_requirements ) ) : 
                ?>
                <div id="system-requirements" class="mt-8">
                     <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4"><?php esc_html_e( 'متطلبات النظام', 'loo2' ); ?></h2>
                     
                     <div class="bg-white dark:bg-[#161616] border border-gray-200 dark:border-white/5 rounded-xl p-6">
                        
                        <div class="flex items-center gap-4 mb-6">
                            <span class="text-gray-500 dark:text-gray-400 text-sm font-medium"><?php esc_html_e( 'النظام:', 'loo2' ); ?></span>
                            <span class="bg-mint-green/10 text-mint-green text-xs font-bold px-3 py-1 rounded-full"><?php echo esc_html( $os ); ?></span>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                            <?php 
                            if ( is_array( $system_requirements ) ) {
                                $parsed_groups = array();
                                
                                // Check for G2A 'minimal' / 'recommended' format
                                if (isset($system_requirements['minimal']) || isset($system_requirements['recommended'])) {
                                    if (!empty(array_filter((array)$system_requirements['minimal']))) {
                                        $parsed_groups[] = array('title' => __('الحد الأدنى للمتطلبات', 'loo2'), 'items' => $system_requirements['minimal']);
                                    }
                                    if (!empty(array_filter((array)$system_requirements['recommended']))) {
                                        $parsed_groups[] = array('title' => __('المتطلبات الموصى بها', 'loo2'), 'items' => $system_requirements['recommended']);
                                    }
                                } else {
                                    // Fallback if data is array but different keys
                                    $parsed_groups[] = array('title' => __('متطلبات النظام', 'loo2'), 'items' => $system_requirements);
                                }
                                
                                foreach ( $parsed_groups as $group ) {
                                    echo '<div>';
                                    echo '<h3 class="text-sm font-bold text-gray-900 dark:text-white mb-4">' . esc_html( $group['title'] ) . '</h3>';
                                    echo '<div class="space-y-4">';
                                    
                                    $key_map = array(
                                        'reqsystem'    => array('label' => 'OS', 'icon' => 'desktop_windows'),
                                        'reqprocessor' => array('label' => 'Processor', 'icon' => 'memory'),
                                        'reqmemory'    => array('label' => 'Memory', 'icon' => 'sd_card'),
                                        'reqgraphics'  => array('label' => 'Graphics', 'icon' => 'videogame_asset'),
                                        'reqdiskspace' => array('label' => 'Storage', 'icon' => 'hard_drive'),
                                        'reqother'     => array('label' => 'Other', 'icon' => 'settings'),
                                    );
                                    
                                    foreach ( $group['items'] as $key => $val ) {
                                        if (empty($val) || is_array($val)) continue;
                                        
                                        $label = isset($key_map[$key]) ? $key_map[$key]['label'] : ucfirst(str_replace('req', '', $key));
                                        $icon = isset($key_map[$key]) ? $key_map[$key]['icon'] : 'settings';
                                        
                                        echo '<div class="flex gap-3">';
                                        echo '<span class="material-symbols-outlined text-mint-green text-xl shrink-0 mt-0.5">' . esc_attr($icon) . '</span>';
                                        echo '<div>';
                                        echo '<div class="text-xs text-gray-500 dark:text-gray-400 mb-0.5">' . esc_html( $label ) . ':</div>';
                                        echo '<div class="text-sm font-semibold text-gray-900 dark:text-white">' . wp_kses_post( $val ) . '</div>';
                                        echo '</div></div>';
                                    }
                                    
                                    echo '</div></div>';
                                }
                            } else {
                                echo '<div class="col-span-1 md:col-span-2 text-sm text-gray-900 dark:text-white requirement-string">' . wp_kses_post( wpautop($system_requirements) ) . '</div>';
                            }
                            ?>
                        </div>
                     </div>
                </div>
                <?php endif; ?>

                <!-- Other Details Section -->
                <?php 
                $attributes = $product->get_attributes();
                if ( ! empty( $attributes ) ) : 
                    // Define attributes to display with labels
                    $display_attributes = array(
                        'release_date'    => array( 'label' => __( 'تاريخ الإصدار', 'loo2' ), 'icon' => 'calendar_month', 'keys' => array('pa_release-date', 'release-date', 'release_date', 'pa_release_date', 'تاريخ الإصدار', 'تاريخ-الإصدار') ),
                        'publisher'       => array( 'label' => __( 'الناشر', 'loo2' ), 'icon' => 'business', 'keys' => array('pa_publisher', 'publisher', 'الناشر') ),
                        'developer'       => array( 'label' => __( 'المطور', 'loo2' ), 'icon' => 'code', 'keys' => array('pa_developer', 'developer', 'المطور') ),
                        'languages'       => array( 'label' => __( 'اللغات', 'loo2' ), 'icon' => 'translate', 'keys' => array('pa_languages', 'languages', 'اللغات') ),
                        'platform'        => array( 'label' => __( 'المنصة', 'loo2' ), 'icon' => 'sports_esports', 'keys' => array('pa_platform', 'platform', 'المنصة') ),
                        'region'          => array( 'label' => __( 'المنطقة', 'loo2' ), 'icon' => 'public', 'keys' => array('pa_region', 'region', 'المنطقة') ),
                    );
                    
                    // Add logic to extract attribute cleanly
                    $get_attr_value = function($keys, $atts, $prod) use ($get_attr_by_keys) {
                        return $get_attr_by_keys($keys);
                    };
                    
                    // Check if we have any valid feature to display
                    $has_details = false;
                    foreach ( $display_attributes as $cat => $data ) {
                        if ( $get_attr_value($data['keys'], $attributes, $product) ) {
                            $has_details = true;
                            break;
                        }
                    }
                    
                    if ( $has_details ) :
                ?>
                <div id="other-details" class="mt-8">
                    <h2 class="text-xl font-bold text-gray-900 dark:text-white mb-4"><?php esc_html_e( 'تفاصيل أخرى', 'loo2' ); ?></h2>
                    
                    <div class="bg-white dark:bg-[#161616] border border-gray-200 dark:border-white/5 rounded-xl p-6">
                        
                        <!-- First Row: Release Date, Publishers, Developers -->
                        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6 mb-6">
                            <?php 
                            $first_row = array('release_date', 'publisher', 'developer');
                            foreach ( $first_row as $cat ) :
                                $val = $get_attr_value($display_attributes[$cat]['keys'], $attributes, $product);
                                if ( $val ) :
                            ?>
                            <div>
                                <div class="text-base font-bold mb-1" style="color: #8f8f8f;"><?php echo esc_html( $display_attributes[$cat]['label'] ); ?></div>
                                <div class="text-sm font-medium text-gray-900 dark:text-white"><?php echo esc_html( $val ); ?></div>
                            </div>
                            <?php 
                                endif;
                            endforeach; 
                            ?>
                        </div>
                        
                        <!-- Second Row: Languages -->
                        <?php 
                        $lang_val = $get_attr_value($display_attributes['languages']['keys'], $attributes, $product);
                        if ( $lang_val ) :
                        ?>
                        <div class="pt-4 border-t border-gray-200 dark:border-white/5">
                            <div class="text-base font-bold mb-1" style="color: #8f8f8f;"><?php echo esc_html( $display_attributes['languages']['label'] ); ?></div>
                            <div class="text-sm font-medium text-mint-green"><?php echo esc_html( $lang_val ); ?></div>
                        </div>
                        <?php endif; ?>
                        
                        <!-- Platform & Region Row -->
                        <?php 
                        $platform_val = $get_attr_value($display_attributes['platform']['keys'], $attributes, $product);
                        $region_val = $get_attr_value($display_attributes['region']['keys'], $attributes, $product);
                        
                        if ( $platform_val || $region_val ) :
                        ?>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6 pt-4 border-t border-gray-200 dark:border-white/5 mt-4">
                            <?php if ( $platform_val ) : ?>
                            <div>
                                <div class="text-base font-bold mb-1" style="color: #8f8f8f;"><?php echo esc_html( $display_attributes['platform']['label'] ); ?></div>
                                <div class="text-sm font-medium text-gray-900 dark:text-white"><?php echo esc_html( $platform_val ); ?></div>
                            </div>
                            <?php endif; ?>
                            <?php if ( $region_val ) : ?>
                            <div>
                                <div class="text-base font-bold mb-1" style="color: #8f8f8f;"><?php echo esc_html( $display_attributes['region']['label'] ); ?></div>
                                <div class="text-sm font-medium text-gray-900 dark:text-white"><?php echo esc_html( $region_val ); ?></div>
                            </div>
                            <?php endif; ?>
                        </div>
                        <?php endif; ?>
                        
                    </div>
                </div>
                <?php 
                    endif;
                endif; 
                ?>

                <!-- Screenshots Section -->
                <?php
                $gallery_ids = $product->get_gallery_image_ids();
                if ( ! empty( $gallery_ids ) ) :
                ?>
                <div class="mt-8">
                    <h2 class="text-xl font-bold text-white mb-6"><?php esc_html_e( 'لقطات الشاشة', 'loo2' ); ?></h2>
                    
                    <div class="screenshots-carousel overflow-x-auto pb-4 -mx-4 px-4 scrollbar-hide">
                        <div class="flex gap-4" style="min-width: max-content;">
                            <?php 
                            $i = 1;
                            foreach ( $gallery_ids as $gallery_id ) : 
                                $screenshot_url = wp_get_attachment_image_url( $gallery_id, 'large' );
                                $screenshot_full = wp_get_attachment_image_url( $gallery_id, 'full' );
                            ?>
                            <a href="<?php echo esc_url( $screenshot_full ); ?>" 
                               class="block flex-shrink-0 rounded-lg overflow-hidden hover:opacity-90 transition-opacity cursor-pointer screenshot-item open-gallery-modal"
                               data-slide-index="<?php echo intval( $i ); ?>">
                                <img src="<?php echo esc_url( $screenshot_url ); ?>" 
                                     alt="<?php echo esc_attr( $product->get_name() ); ?> screenshot" 
                                     class="h-24 sm:h-28 md:h-32 w-auto object-cover rounded-lg"
                                     loading="lazy">
                            </a>
                            <?php 
                                $i++;
                            endforeach; ?>
                        </div>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Trending Products Section -->
                <?php
                // Store original product to restore later
                $original_product = $product;
                
                $trending_args = array(
                    'post_type'      => 'product',
                    'posts_per_page' => 12,
                    'post_status'    => 'publish',
                    'post__not_in'   => array( $original_product->get_id() ),
                    'meta_key'       => 'total_sales',
                    'orderby'        => 'meta_value_num',
                    'order'          => 'DESC',
                );

                $trending_query = new WP_Query( $trending_args );

                if ( $trending_query->have_posts() ) :
                ?>
                <div class="mt-8">
                    <div class="flex items-center justify-between mb-6">
                        <h2 class="text-xl font-bold text-white"><?php esc_html_e( 'منتجات رائجة', 'loo2' ); ?></h2>
                        
                        <!-- Slider Arrows -->
                        <div class="flex gap-2">
                            <button class="trending-prev w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white/60 hover:text-white hover:border-white/40 transition-colors">
                                <span class="material-symbols-outlined text-xl">chevron_right</span>
                            </button>
                            <button class="trending-next w-10 h-10 rounded-full border border-white/20 flex items-center justify-center text-white/60 hover:text-white hover:border-white/40 transition-colors">
                                <span class="material-symbols-outlined text-xl">chevron_left</span>
                            </button>
                        </div>
                    </div>
                    
                    <div class="splide trending-products-slider" id="trending-products-slider">
                        <div class="splide__track">
                            <ul class="splide__list">
                                <?php 
                                while ( $trending_query->have_posts() ) : 
                                    $trending_query->the_post();
                                    $trending_product = wc_get_product( get_the_ID() );
                                ?>
                                <li class="splide__slide">
                                    <?php get_template_part( 'template-parts/components/product-card', null, array( 'product' => $trending_product ) ); ?>
                                </li>
                                <?php endwhile; ?>
                            </ul>
                        </div>
                    </div>
                </div>
                <?php 
                wp_reset_postdata();
                endif; 
                
                // Restore original product
                $product = $original_product;
                ?>

                <script>
                document.addEventListener('DOMContentLoaded', function() {
                    // Trending Products Slider
                    var trendingSlider = document.getElementById('trending-products-slider');
                    if (trendingSlider && typeof Splide !== 'undefined') {
                        var splide = new Splide('#trending-products-slider', {
                            type: 'slide',
                            perPage: 5,
                            perMove: 1,
                            gap: '1rem',
                            pagination: false,
                            arrows: false,
                            direction: 'rtl',
                            breakpoints: {
                                1280: { perPage: 4 },
                                1024: { perPage: 3 },
                                768: { perPage: 2 },
                                480: { perPage: 2, gap: '0.75rem' },
                            }
                        }).mount();
                        
                        // Custom arrows
                        document.querySelector('.trending-prev').addEventListener('click', function() {
                            splide.go('>');
                        });
                        document.querySelector('.trending-next').addEventListener('click', function() {
                            splide.go('<');
                        });
                    }
                });
                </script>

            </div> <!-- Close Left Content Area -->

            <!-- Right Column: Sidebar (Buy Box) (RTL: Left) -->
            <div class="lg:col-span-3">
                <div class="bg-white dark:bg-[#161616] border border-gray-200 dark:border-white/5 rounded-xl p-4 sticky top-24 shadow-lg dark:shadow-xl">
                    
                    <!-- DEBUG: Product info -->
                    <?php 
                    // Temporary debug - remove after fixing
                    $debug_info = 'Product ID=' . $product->get_id() . ', Name=' . $product->get_name() . ', is_in_stock=' . ($product->is_in_stock() ? 'YES' : 'NO') . ', stock_status=' . $product->get_stock_status();
                    error_log('BUY BOX DEBUG: ' . $debug_info);
                    ?>
                    <script>console.log('BUY BOX DEBUG:', '<?php echo esc_js($debug_info); ?>');</script>
                    <!-- DEBUG END -->
                    
                    <div class="mb-3 text-center">
                        <span class="text-xl font-black text-gray-900 dark:text-white tracking-tight"><?php echo $product->get_price_html(); ?></span>
                    </div>

                    <!-- Buy Buttons -->
                    <div class="flex gap-2 mb-4 group relative z-10">
                         <?php 
                            if ( $product->is_in_stock() ) {
                                ?>
                                <!-- Add to Cart (Icon) -->
                                <button class="w-14 bg-[#353535] hover:bg-[#454545] text-white rounded-xl flex items-center justify-center transition-all ajax-add-to-cart" data-product-id="<?php echo $product->get_id(); ?>">
                                     <span class="material-symbols-outlined text-xl">add_shopping_cart</span>
                                </button>
                                
                                <!-- Buy Now -->
                                <button style="background: radial-gradient(100% 100% at 0% 0%, #00e177 0%, #107c6b 68.08%);" class="buy-now-btn flex-1 hover:opacity-90 text-white font-bold py-3.5 px-4 rounded-xl flex items-center justify-center gap-2 transition-all transform active:scale-[0.98] shadow-lg shadow-green-500/20">
                                    <span class="material-symbols-outlined text-lg">shopping_bag</span>
                                    <span class="text-sm font-bold"><?php esc_html_e( 'اشتري الان', 'loo2' ); ?></span>
                                </button>

                                <div class="hidden">
                                    <?php woocommerce_template_single_add_to_cart(); ?>
                                </div>
                                <?php
                            } else {
                                echo '<div class="w-full text-red-500 font-bold text-center mb-4 text-sm bg-red-50 dark:bg-red-900/10 p-3 rounded-xl border border-red-100 dark:border-red-900/20">Out of Stock</div>';
                            }
                         ?>
                    </div>

                    <!-- Trust Items Box -->
                    <div class="bg-gray-50 dark:bg-[#111] rounded-lg p-2.5 border border-gray-100 dark:border-white/5">
                        <div class="grid grid-cols-3 gap-2 text-center divide-x divide-gray-200 dark:divide-white/5 rtl:divide-x-reverse">
                            <!-- Instant Delivery -->
                            <div class="flex flex-col items-center gap-1.5 group cursor-default px-1">
                                <span class="material-symbols-outlined text-yellow-500 dark:text-[#eab308] text-lg">bolt</span>
                                <span class="text-[12px] text-gray-500 dark:text-gray-400 font-bold leading-tight"><?php esc_html_e( 'توصيل فوري', 'loo2' ); ?></span>
                            </div>
                            <!-- 24/7 Support -->
                             <div class="flex flex-col items-center gap-1.5 group cursor-default px-1">
                                <span class="material-symbols-outlined text-green-500 dark:text-[#22c55e] text-lg">headset_mic</span>
                                <span class="text-[12px] text-gray-500 dark:text-gray-400 font-bold leading-tight"><?php esc_html_e( 'دعم 24/7', 'loo2' ); ?></span>
                            </div>
                            <!-- Secure Payment -->
                            <div class="flex flex-col items-center gap-1.5 group cursor-default px-1">
                                <span class="material-symbols-outlined text-blue-500 dark:text-[#3b82f6] text-lg">verified_user</span>
                                <span class="text-[12px] text-gray-500 dark:text-gray-400 font-bold leading-tight"><?php esc_html_e( 'دفع آمن', 'loo2' ); ?></span>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>

        </div>
    </div>
    
    <div class="container mx-auto px-4 mt-8">
        
        <script>
        jQuery(document).ready(function($) {
            // Description toggle
            $('#toggle-description').on('click', function() {
                var content = $('#product-description-content');
                var fade = $('#description-fade');
                var btnText = $(this).find('span').first();
                var btnIcon = $(this).find('.material-symbols-outlined');
                
                if (content.css('max-height') !== 'none') {
                    content.css('max-height', 'none');
                    fade.addClass('opacity-0');
                    btnText.text('<?php esc_html_e( 'اقرأ أقل', 'loo2' ); ?>');
                    btnIcon.text('expand_less');
                } else {
                    content.css('max-height', '150px');
                    fade.removeClass('opacity-0');
                    btnText.text('<?php esc_html_e( 'اقرأ المزيد', 'loo2' ); ?>');
                    btnIcon.text('expand_more');
                    $('html, body').animate({
                        scrollTop: content.offset().top - 100
                    }, 500);
                }
            });

            // Add to Cart & Buy Now Logic
            function handleAddToCart(e, isBuyNow) {
                e.preventDefault();
                var $btn = $(e.currentTarget);
                var $form = $('form.cart');
                
                console.log('handleAddToCart called, form found:', $form.length);
                
                if ($form.length === 0) {
                    console.log('No form.cart found!');
                    return;
                }

                // Debug: Log all variation-related inputs
                console.log('Variation inputs:', {
                    variation_id_input: $form.find('input[name="variation_id"]').val(),
                    variation_id_hidden: $form.find('input.variation_id').val(),
                    variations_exists: $form.find('.variations').length > 0
                });

                // Basic Validation for variable products
                if ( $form.find('.variations').length > 0 ) {
                     var varId = $form.find('input[name="variation_id"]').val() || $form.find('input.variation_id').val();
                     console.log('Variable product, variation_id:', varId);
                     if (!varId || varId == 0 || varId === '') {
                         alert('<?php echo esc_js( __('Please select product options.', 'loo2') ); ?>');
                         return;
                     }
                }
                
                // Buy Now: Submit form normally with hidden input
                if (isBuyNow) {
                    $form.append('<input type="hidden" name="loo2_buy_now" value="1" />');
                    $form.append('<input type="hidden" name="add-to-cart" value="<?php echo esc_attr( $product->get_id() ); ?>" />');
                    $form.submit();
                    return;
                }

                // Add to Cart (AJAX)
                $btn.addClass('opacity-50 pointer-events-none');
                
                // Get product ID and variation ID if applicable
                var productId = <?php echo $product->get_id(); ?>;
                var variationId = 0;
                var quantity = 1;
                
                // Try multiple ways to get variation_id
                var $varInput = $form.find('input[name="variation_id"]');
                if ($varInput.length > 0 && $varInput.val()) {
                    variationId = parseInt($varInput.val()) || 0;
                }
                
                // Fallback: Try input.variation_id class
                if (variationId === 0) {
                    var $varInputAlt = $form.find('input.variation_id');
                    if ($varInputAlt.length > 0 && $varInputAlt.val()) {
                        variationId = parseInt($varInputAlt.val()) || 0;
                    }
                }
                
                if ($form.find('input[name="quantity"]').length > 0) {
                    quantity = $form.find('input[name="quantity"]').val() || 1;
                }
                
                console.log('Adding to cart:', {productId: productId, variationId: variationId, quantity: quantity});
                
                $.ajax({
                    type: 'POST',
                    url: '<?php echo admin_url('admin-ajax.php'); ?>',
                    data: {
                        action: 'loo2_add_to_cart',
                        product_id: productId,
                        product_sku: '',
                        quantity: quantity,
                        variation_id: variationId
                    },
                    dataType: 'json',
                    success: function(response) {
                        console.log('Add to Cart Response:', response);
                        $btn.removeClass('opacity-50 pointer-events-none');
                        
                        if (response && response.error) {
                            alert(response.message || 'Error adding to cart');
                        } else {
                            // Update Button State
                            var $icon = $btn.find('.material-symbols-outlined');
                            var originalIcon = 'add_shopping_cart';
                            $icon.text('check');
                            setTimeout(function() {
                                $icon.text(originalIcon);
                            }, 2000);
                            
                            // Update cart count from response
                            var $cartCount = $('.loo2-cart-count');
                            if (response.cart_quantity) {
                                console.log('Updating cart count to:', response.cart_quantity);
                                $cartCount.text(response.cart_quantity);
                                if (response.cart_quantity > 0) {
                                    $cartCount.removeClass('hidden');
                                }
                            } else {
                                // Fallback manual update
                                var currentCount = parseInt($cartCount.text()) || 0;
                                var newCount = currentCount + parseInt(quantity);
                                $cartCount.text(newCount);
                                if (newCount > 0) {
                                    $cartCount.removeClass('hidden');
                                }
                            }
                            
                            // Update fragments if provided
                            if (response && response.fragments) {
                                console.log('Updating fragments:', response.fragments);
                                $.each(response.fragments, function(key, value) {
                                    $(key).replaceWith(value);
                                });
                            }
                            
                            // Trigger WooCommerce events
                            $(document.body).trigger('added_to_cart', [response.fragments, response.cart_hash, $btn]);
                        }
                    },
                    error: function(xhr, status, error) {
                        console.error('Add to cart AJAX error:', error);
                        console.log('Response:', xhr.responseText);
                        $btn.removeClass('opacity-50 pointer-events-none');
                        
                        // Still update count manually even if AJAX fails
                        var $cartCount = $('.loo2-cart-count');
                        var currentCount = parseInt($cartCount.text()) || 0;
                        var newCount = currentCount + parseInt(quantity);
                        $cartCount.text(newCount);
                        if (newCount > 0) {
                            $cartCount.removeClass('hidden');
                        }
                        
                        // Show success anyway since manual update worked
                        var $icon = $btn.find('.material-symbols-outlined');
                        $icon.text('check');
                        setTimeout(function() {
                            $icon.text('add_shopping_cart');
                        }, 2000);
                    }
                });
            }

            $('.ajax-add-to-cart').on('click', function(e) { handleAddToCart(e, false); });
            $('.buy-now-btn').on('click', function(e) { handleAddToCart(e, true); });

        });
        </script>

        <?php
            /**
             * Hook: woocommerce_after_single_product_summary.
             *
             * @hooked woocommerce_output_product_data_tabs - 10
             * @hooked woocommerce_upsell_display - 15
             * @hooked woocommerce_output_related_products - 20
             */
            remove_action( 'woocommerce_after_single_product_summary', 'woocommerce_output_product_data_tabs', 10 );
            do_action( 'woocommerce_after_single_product_summary' );
        ?>
    </div>
</div>

    <!-- Gallery Modal -->
    <div class="gallery-modal fixed inset-0 hidden opacity-0 transition-opacity duration-300" style="z-index: 10000;">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-black/90 backdrop-blur-sm gallery-modal-close cursor-pointer"></div>
        
        <!-- Modal Content -->
        <!-- Added gallery-modal-close to this wrapper so clicking empty space closes it -->
        <div class="relative z-10 w-full h-full flex items-center justify-center p-4 gallery-modal-close cursor-pointer">
            
            <!-- Close Button -->
            <button class="absolute top-6 right-6 text-white/50 hover:text-white transition-colors gallery-modal-close z-20">
                <span class="material-symbols-outlined text-4xl">close</span>
            </button>

            <!-- Slider Container -->
            <!-- Stop propagation to prevent closing when clicking the slider itself -->
            <div class="w-full max-w-5xl cursor-default" onclick="event.stopPropagation();">
                <div class="splide gallery-splide">
                    <style>
                        .gallery-splide .splide__list {
                            display: block !important;
                            height: 100%;
                        }
                        .gallery-splide .splide__slide {
                            position: absolute !important;
                            top: 0 !important;
                            left: 0 !important;
                            right: 0 !important;
                            width: 100% !important;
                            height: 100% !important;
                            opacity: 0;
                            transition: opacity 600ms ease;
                            z-index: 0;
                            transform: none !important; /* Prevent Splide from moving slides */
                        }
                        .gallery-splide .splide__slide.is-active {
                            opacity: 1;
                            z-index: 1;
                        }
                    </style>
                    <div class="splide__track rounded-xl overflow-hidden shadow-2xl h-[80vh]">
                        <ul class="splide__list h-full">
                             <!-- Main Image -->
                             <li class="splide__slide flex items-center justify-center h-full bg-transparent">
                                <img src="<?php echo esc_url( $image_url ); ?>" class="max-h-full max-w-full object-contain rounded-lg">
                             </li>
                             <?php
                             $attachment_ids = $product->get_gallery_image_ids();
                             if ( $attachment_ids && $product->get_image_id() ) {
                                 foreach ( $attachment_ids as $attachment_id ) {
                                     $gallery_image_url = wp_get_attachment_image_url( $attachment_id, 'full' );
                                     ?>
                                     <li class="splide__slide flex items-center justify-center h-full bg-transparent">
                                        <img src="<?php echo esc_url( $gallery_image_url ); ?>" class="max-h-full max-w-full object-contain rounded-lg">
                                     </li>
                                     <?php
                                 }
                             }
                             ?>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </div>

</div>

<?php do_action( 'woocommerce_after_single_product' ); ?>
