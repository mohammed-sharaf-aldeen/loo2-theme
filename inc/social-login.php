<?php
/**
 * Social Login Integration - Nextend Social Login
 *
 * Integrates the Nextend Social Login plugin with the theme's
 * login popup and WooCommerce checkout page.
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Check if Nextend Social Login is active and has enabled providers.
 *
 * @return bool
 */
function loo2_is_nsl_active() {
	return class_exists( 'NextendSocialLogin' ) && ! empty( NextendSocialLogin::$enabledProviders );
}

/**
 * Render Nextend Social Login buttons.
 * Uses the plugin's shortcode to generate the social login buttons.
 *
 * @return string HTML output of social login buttons.
 */
function loo2_render_social_login_buttons() {
	if ( ! loo2_is_nsl_active() || is_user_logged_in() ) {
		return '';
	}
	return do_shortcode( '[nextend_social_login]' );
}

/**
 * Add social login buttons to WooCommerce checkout for non-logged-in users.
 * Hooked into: woocommerce_before_checkout_form
 */
function loo2_checkout_social_login( $checkout ) {
	if ( is_user_logged_in() || ! loo2_is_nsl_active() ) {
		return;
	}
	?>
	<div class="loo2-checkout-social-login bg-driffle-card rounded-xl p-6 mb-6" style="direction: rtl;">
		<h3 style="color: #fff; font-size: 1.1rem; font-weight: 700; margin-bottom: 1rem; text-align: center;">
			تسجيل الدخول السريع
		</h3>
		<p style="color: #9ca3af; font-size: 0.875rem; text-align: center; margin-bottom: 1.25rem;">
			سجّل دخولك بسرعة باستخدام حسابك الاجتماعي لإتمام عملية الشراء
		</p>
		<div class="loo2-nsl-checkout-buttons">
			<?php echo do_shortcode( '[nextend_social_login]' ); ?>
		</div>
		<div style="display: flex; align-items: center; gap: 12px; margin-top: 1.25rem;">
			<div style="flex: 1; height: 1px; background-color: rgba(255,255,255,0.1);"></div>
			<span style="color: #6b7280; font-size: 12px;">أو أكمل كزائر</span>
			<div style="flex: 1; height: 1px; background-color: rgba(255,255,255,0.1);"></div>
		</div>
	</div>
	<?php
}
add_action( 'woocommerce_before_checkout_form', 'loo2_checkout_social_login', 5 );

/**
 * Style overrides for Nextend Social Login buttons to match the dark theme.
 */
function loo2_nsl_custom_styles() {
	if ( ! loo2_is_nsl_active() ) {
		return;
	}
	?>
	<style>
		/* NSL buttons in login modal */
		.loo2-nsl-modal-buttons .nsl-container {
			margin: 0 !important;
			padding: 0 !important;
		}
		.loo2-nsl-modal-buttons .nsl-container-buttons {
			display: flex !important;
			gap: 12px !important;
			flex-wrap: wrap !important;
		}
		.loo2-nsl-modal-buttons .nsl-container-buttons a {
			flex: 1 !important;
			min-width: 0 !important;
			border-radius: 8px !important;
		}

		/* NSL buttons in checkout */
		.loo2-nsl-checkout-buttons .nsl-container {
			margin: 0 !important;
			padding: 0 !important;
		}
		.loo2-nsl-checkout-buttons .nsl-container-buttons {
			display: flex !important;
			gap: 12px !important;
			flex-wrap: wrap !important;
			justify-content: center !important;
		}
		.loo2-nsl-checkout-buttons .nsl-container-buttons a {
			flex: 1 !important;
			min-width: 120px !important;
			border-radius: 8px !important;
		}

		/* Ensure NSL separator text matches dark theme */
		.loo2-nsl-modal-buttons .nsl-separator span,
		.loo2-nsl-checkout-buttons .nsl-separator span {
			color: #6b7280 !important;
			background: #1e1e1e !important;
		}
		.loo2-nsl-modal-buttons .nsl-separator hr,
		.loo2-nsl-checkout-buttons .nsl-separator hr {
			border-color: rgba(255,255,255,0.1) !important;
		}

		/* Hide NSL's built-in separator in modal (we have our own) */
		.loo2-nsl-modal-buttons .nsl-separator {
			display: none !important;
		}

		/* Checkout social login card separator in dark bg */
		.loo2-checkout-social-login .nsl-separator span {
			background: #1a1a2e !important;
		}
	</style>
	<?php
}
add_action( 'wp_head', 'loo2_nsl_custom_styles', 200 );
