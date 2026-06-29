<?php
/**
 * loo2 functions and definitions
 *
 * This file serves as the main entry point and loads all required files.
 * Individual functionality is organized in separate files in the /inc directory.
 *
 * @link https://developer.wordpress.org/themes/basics/theme-functions/
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * ==========================================================================
 * THEME CONSTANTS
 * ==========================================================================
 */
define( 'LOO2_VERSION', '1.0.0' );
define( 'LOO2_DIR', get_template_directory() );
define( 'LOO2_URI', get_template_directory_uri() );

/**
 * Typography classes for Tailwind Typography plugin
 */
define(
	'LOO2_TYPOGRAPHY_CLASSES',
	'prose prose-lg max-w-none dark:prose-invert'
);

/**
 * ==========================================================================
 * LOAD REQUIRED FILES
 * ==========================================================================
 */

/**
 * Theme Setup - Registers theme support, menus, sidebars, and assets
 */
require LOO2_DIR . '/inc/theme-setup.php';

/**
 * Template Tags - Custom template tags for this theme
 */
require LOO2_DIR . '/inc/template-tags.php';

/**
 * Template Functions - Functions which enhance the theme by hooking into WordPress
 */
require LOO2_DIR . '/inc/template-functions.php';

/**
 * WooCommerce - WooCommerce customizations (only if WooCommerce is active)
 */
if ( class_exists( 'WooCommerce' ) ) {
	require LOO2_DIR . '/inc/woocommerce.php';
}

/**
 * ACF Fields - Register ACF fields programmatically (only if ACF is active)
 */
if ( class_exists( 'ACF' ) ) {
	require LOO2_DIR . '/inc/acf-fields.php';
}

/**
 * Custom Nav Walker
 */
require LOO2_DIR . '/inc/class-nav-walker.php';

/**
 * Slider Settings Page (Alternative to ACF)
 */
require LOO2_DIR . '/inc/slider-settings.php';

/**
 * AJAX Search Handler
 */
require LOO2_DIR . '/inc/ajax-search.php';


/**
 * Side Banners Settings Page
 */
require LOO2_DIR . '/inc/side-banners-settings.php';

/**
 * ==========================================================================
 * HELPER FUNCTIONS
 * ==========================================================================
 */

/**
 * Get theme asset URL with version
 *
 * @param string $path Asset path relative to theme directory.
 * @return string Full URL to asset.
 */
function loo2_asset( $path ) {
	return LOO2_URI . '/' . ltrim( $path, '/' ) . '?v=' . LOO2_VERSION;
}

/**
 * Check if we're on a WooCommerce page
 *
 * @return bool
 */
function loo2_is_woocommerce_page() {
	if ( ! function_exists( 'is_woocommerce' ) ) {
		return false;
	}

	return is_woocommerce() || is_cart() || is_checkout() || is_account_page();
}

/**
 * Get SVG icon
 *
 * @param string $name Icon name.
 * @param string $class Additional CSS classes.
 * @return string SVG markup.
 */
function loo2_get_icon( $name, $class = '' ) {
	$icons = array(
		'search'        => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">search</span>',
		'cart'          => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">shopping_cart</span>',
		'heart'         => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">favorite</span>',
		'user'          => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">person</span>',
		'sun'           => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">light_mode</span>',
		'moon'          => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">dark_mode</span>',
		'menu'          => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">menu</span>',
		'close'         => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">close</span>',
		'chevron-left'  => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">chevron_left</span>',
		'chevron-right' => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">chevron_right</span>',
		'chevron-down'  => '<span class="material-symbols-outlined ' . esc_attr( $class ) . '">expand_more</span>',
	);

	return isset( $icons[ $name ] ) ? $icons[ $name ] : '';
}

/**
 * Echo SVG icon
 *
 * @param string $name Icon name.
 * @param string $class Additional CSS classes.
 */
function loo2_icon( $name, $class = '' ) {
	echo loo2_get_icon( $name, $class ); // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
}

/**
 * Get template part with data
 *
 * @param string $slug Template slug.
 * @param string $name Template name (optional).
 * @param array  $args Data to pass to template.
 */
function loo2_get_template_part( $slug, $name = null, $args = array() ) {
	if ( ! empty( $args ) && is_array( $args ) ) {
		extract( $args ); // phpcs:ignore WordPress.PHP.DontExtract.extract_extract
	}

	$templates = array();
	if ( $name ) {
		$templates[] = "{$slug}-{$name}.php";
	}
	$templates[] = "{$slug}.php";

	foreach ( $templates as $template ) {
		$file = locate_template( $template );
		if ( $file ) {
			include $file;
			return;
		}
	}
}

/**
 * Handle Buy Now redirect
 */
function loo2_handle_buy_now_redirect( $url ) {
	if ( isset( $_REQUEST['loo2_buy_now'] ) && '1' === $_REQUEST['loo2_buy_now'] ) {
		return wc_get_cart_url(); // Redirect to cart
	}
	return $url;
}
add_filter( 'woocommerce_add_to_cart_redirect', 'loo2_handle_buy_now_redirect' );
require LOO2_DIR . '/inc/cw-currency-symbol.php';
require LOO2_DIR . '/inc/g2a-region-mapping.php';
require LOO2_DIR . '/inc/g2a-meta-sync.php';

/**
 * Social Login - Nextend Social Login integration
 */
require LOO2_DIR . '/inc/social-login.php';

/**
 * Newsletter Functionality
 */
require LOO2_DIR . '/inc/newsletter.php';

/**
 * Add Floating WhatsApp Button for Mobile Support
 */
add_action( 'wp_footer', 'loo2_add_floating_whatsapp_button' );
function loo2_add_floating_whatsapp_button() {
	?>
	<div id="loo2-whatsapp-float" class="loo2-whatsapp-button">
		<a href="https://wa.me/966500000000?text=<?php echo rawurlencode( 'مرحباً، لدي استفسار بخصوص متجر LOO2' ); ?>" target="_blank" rel="noopener noreferrer">
			<div class="whatsapp-icon-wrap">
				<svg viewBox="0 0 32 32" class="whatsapp-svg">
					<path d="M16 0c-8.837 0-16 7.163-16 16 0 2.825.737 5.607 2.137 8.048l-2.137 7.952 8.127-2.132c2.395 1.305 5.097 1.992 7.873 1.992 8.837 0 16-7.163 16-16s-7.163-16-16-16zm9.082 22.862c-.375 1.058-2.175 1.947-3.045 2.052-.77.092-1.77.165-2.855-.175-4.475-1.405-7.405-5.918-7.625-6.223-.225-.302-1.802-2.398-1.802-4.57 0-2.175 1.135-3.237 1.543-3.667.315-.333.825-.495 1.325-.495.162 0 .313.007.452.015.412.023.618.055.888.697.275.658.948 2.317 1.033 2.483.085.168.143.365.03.585-.11.22-.168.358-.335.553-.168.195-.353.435-.503.585-.168.168-.345.352-.148.69.195.333.873 1.438 1.87 2.327 1.288 1.147 2.37 1.503 2.707 1.67.337.168.535.14.733-.09.198-.228.855-.995 1.085-1.337.228-.337.458-.282.775-.163.315.118 2.003.987 2.348 1.158.345.172.573.255.658.4.085.148.085.855-.29 1.913z" fill="#FFF"/>
				</svg>
			</div>
		</a>
	</div>
	<style>
		.loo2-whatsapp-button {
			position: fixed;
			bottom: 75px; /* Stay above the mobile nav (55px + safe area) */
			right: 20px;
			z-index: 9999;
			display: none;
		}
		.whatsapp-icon-wrap {
			width: 54px;
			height: 54px;
			background-color: #25D366;
			border-radius: 50%;
			display: flex;
			align-items: center;
			justify-content: center;
			box-shadow: 0 4px 10px rgba(0, 0, 0, 0.3);
			cursor: pointer;
			position: relative;
			transition: transform 0.3s ease;
		}
		.whatsapp-icon-wrap::after {
			content: '';
			position: absolute;
			width: 100%;
			height: 100%;
			border-radius: 50%;
			background-color: #25D366;
			opacity: 0.4;
			animation: loo2-wa-pulse 2s infinite;
			z-index: -1;
		}
		.whatsapp-svg {
			width: 30px;
			height: 30px;
		}
		.whatsapp-icon-wrap:hover {
			transform: scale(1.1);
		}
		@keyframes loo2-wa-pulse {
			0% {
				transform: scale(1);
				opacity: 0.4;
			}
			100% {
				transform: scale(1.6);
				opacity: 0;
			}
		}
		@media (max-width: 1024px) {
			.loo2-whatsapp-button {
				display: block;
			}
		}
	</style>
	<?php
}

/**
 * Mobile Quick Share Buttons on Single Product Page
 */
add_action( 'woocommerce_single_product_summary', 'loo2_mobile_share_buttons', 6 );
function loo2_mobile_share_buttons() {
	global $product;
	$permalink = get_permalink( $product->get_id() );
	$name = $product->get_name();
	?>
	<div class="loo2-share-box md:hidden flex items-center gap-3 my-4">
		<span class="text-gray-400 text-xs font-bold"><?php esc_html_e( 'مشاركة:', 'loo2' ); ?></span>
		<a href="https://api.whatsapp.com/send?text=<?php echo rawurlencode( $name . ' ' . $permalink ); ?>" target="_blank" class="w-8 h-8 rounded-full bg-[#25D366]/20 text-[#25D366] flex items-center justify-center hover:bg-[#25D366] hover:text-white transition-colors" title="واتساب">
			<i class="fa-brands fa-whatsapp text-sm"></i>
		</a>
		<button type="button" onclick="navigator.clipboard.writeText('<?php echo esc_js($permalink); ?>'); alert('تم نسخ رابط المنتج!');" class="w-8 h-8 rounded-full bg-white/10 text-gray-300 flex items-center justify-center hover:bg-white/20 hover:text-white transition-colors" title="نسخ الرابط">
			<span class="material-symbols-outlined text-[16px]">content_copy</span>
		</button>
	</div>
	<?php
}

