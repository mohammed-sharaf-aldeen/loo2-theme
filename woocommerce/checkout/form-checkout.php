<?php
/**
 * Checkout Form
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/checkout/form-checkout.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.4.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="loo2-checkout-wrapper bg-driffle-black min-h-screen py-8">
	<div class="container-loo2">
		
		<!-- Progress Steps -->
		<div class="loo2-checkout-steps flex items-center justify-center gap-2 mb-8 overflow-x-auto hide-scroll py-2">
			<div class="flex items-center gap-2 flex-shrink-0">
				<span class="w-8 h-8 rounded-full bg-white/10 text-gray-400 flex items-center justify-center text-sm font-bold border border-white/20">1</span>
				<span class="text-gray-400 font-bold text-sm"><?php esc_html_e( 'السلة', 'loo2' ); ?></span>
			</div>
			<div class="w-16 md:w-32 h-px bg-white/20 flex-shrink-0"></div>
			<div class="flex items-center gap-2 flex-shrink-0">
				<span class="w-8 h-8 rounded-full bg-mint-green text-driffle-black flex items-center justify-center text-sm font-bold">2</span>
				<span class="text-white font-bold text-sm"><?php esc_html_e( 'الدفع', 'loo2' ); ?></span>
			</div>
			<div class="w-16 md:w-32 h-px bg-white/20 flex-shrink-0"></div>
			<div class="flex items-center gap-2 flex-shrink-0">
				<span class="w-8 h-8 rounded-full bg-white/10 text-gray-400 flex items-center justify-center text-sm font-bold border border-white/20">3</span>
				<span class="text-gray-400 font-bold text-sm"><?php esc_html_e( 'الاستلام', 'loo2' ); ?></span>
			</div>
		</div>

		<?php do_action( 'woocommerce_before_checkout_form', $checkout ); ?>

		<?php
		// If checkout registration is disabled and not logged in, the user cannot checkout.
		if ( ! $checkout->is_registration_enabled() && $checkout->is_registration_required() && ! is_user_logged_in() ) {
			echo '<div class="bg-driffle-card rounded-xl p-6 text-center">';
			echo '<p class="text-white">' . esc_html( apply_filters( 'woocommerce_checkout_must_be_logged_in_message', __( 'You must be logged in to checkout.', 'woocommerce' ) ) ) . '</p>';
			echo '</div>';
			echo '</div></div>';
			return;
		}
		?>

		<form name="checkout" method="post" class="checkout woocommerce-checkout" action="<?php echo esc_url( wc_get_checkout_url() ); ?>" enctype="multipart/form-data" aria-label="<?php echo esc_attr__( 'Checkout', 'woocommerce' ); ?>">

			<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
				
				<!-- Customer Details Column -->
				<div class="lg:col-span-2">
					<?php if ( $checkout->get_checkout_fields() ) : ?>

						<?php do_action( 'woocommerce_checkout_before_customer_details' ); ?>

						<div class="loo2-customer-details space-y-6" id="customer_details">
							<!-- Billing -->
							<div class="loo2-billing-fields bg-driffle-card rounded-xl p-6">
								<?php do_action( 'woocommerce_checkout_billing' ); ?>
							</div>

							<!-- Shipping -->
							<div class="loo2-shipping-fields bg-driffle-card rounded-xl p-6">
								<?php do_action( 'woocommerce_checkout_shipping' ); ?>
							</div>
						</div>

						<?php do_action( 'woocommerce_checkout_after_customer_details' ); ?>

					<?php endif; ?>
				</div>
				
				<!-- Order Review Column -->
				<div class="lg:col-span-1">
					<div class="loo2-order-review bg-driffle-card rounded-xl p-6 sticky top-24">
						
						<?php do_action( 'woocommerce_checkout_before_order_review_heading' ); ?>
						
						<h3 id="order_review_heading" class="text-white text-xl font-bold mb-6"><?php esc_html_e( 'ملخص الطلب', 'loo2' ); ?></h3>
						
						<?php do_action( 'woocommerce_checkout_before_order_review' ); ?>

						<div id="order_review" class="woocommerce-checkout-review-order">
							<?php do_action( 'woocommerce_checkout_order_review' ); ?>
						</div>

						<?php do_action( 'woocommerce_checkout_after_order_review' ); ?>
						
					</div>
				</div>
			</div>

		</form>

		<?php do_action( 'woocommerce_after_checkout_form', $checkout ); ?>

	</div>
</div>

<style>
/* Loo2 Checkout Styles */

/* Form fields */
.loo2-checkout-wrapper .woocommerce-billing-fields h3,
.loo2-checkout-wrapper .woocommerce-shipping-fields h3,
.loo2-checkout-wrapper .woocommerce-additional-fields h3 {
	color: white !important;
	font-size: 1.25rem !important;
	font-weight: 700 !important;
	margin-bottom: 1.5rem !important;
}

.loo2-checkout-wrapper .form-row label {
	color: #9ca3af !important;
	font-size: 0.875rem !important;
	font-weight: 500 !important;
	margin-bottom: 0.5rem !important;
	display: block !important;
}

.loo2-checkout-wrapper .form-row label .required {
	color: #00FFA3 !important;
}

.loo2-checkout-wrapper .form-row input.input-text,
.loo2-checkout-wrapper .form-row textarea,
.loo2-checkout-wrapper .form-row select,
.loo2-checkout-wrapper .select2-container--default .select2-selection--single {
	background: rgba(255, 255, 255, 0.05) !important;
	border: 1px solid rgba(255, 255, 255, 0.1) !important;
	border-radius: 0.5rem !important;
	padding: 0.75rem 1rem !important;
	color: white !important;
	font-size: 0.875rem !important;
	width: 100% !important;
	transition: all 0.15s !important;
}

.loo2-checkout-wrapper .form-row input.input-text:focus,
.loo2-checkout-wrapper .form-row textarea:focus,
.loo2-checkout-wrapper .form-row select:focus {
	border-color: rgba(0, 255, 163, 0.5) !important;
	outline: none !important;
	background: rgba(255, 255, 255, 0.1) !important;
}

.loo2-checkout-wrapper .form-row input.input-text::placeholder {
	color: #6b7280 !important;
}

/* Select2 dropdown */
.loo2-checkout-wrapper .select2-container--default .select2-selection--single {
	height: auto !important;
	min-height: 46px !important;
}

.loo2-checkout-wrapper .select2-container--default .select2-selection--single .select2-selection__rendered {
	color: white !important;
	line-height: 1.5 !important;
	padding: 0 !important;
}

.loo2-checkout-wrapper .select2-container--default .select2-selection--single .select2-selection__arrow {
	height: 100% !important;
}

.select2-dropdown {
	background: #1a1a1a !important;
	border-color: rgba(255, 255, 255, 0.1) !important;
}

.select2-results__option {
	color: white !important;
	padding: 0.75rem 1rem !important;
}

.select2-container--default .select2-results__option--highlighted[aria-selected] {
	background: rgba(0, 255, 163, 0.2) !important;
	color: white !important;
}

.select2-container--default .select2-results__option[aria-selected=true] {
	background: rgba(0, 255, 163, 0.1) !important;
}

/* Checkbox styling */
.loo2-checkout-wrapper .woocommerce-form__input-checkbox {
	width: 1.25rem !important;
	height: 1.25rem !important;
	accent-color: #00FFA3 !important;
}

/* Order review table */
.loo2-order-review .woocommerce-checkout-review-order-table {
	width: 100% !important;
	border: none !important;
	background: transparent !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table thead {
	display: none !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table tr {
	background: transparent !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table td,
.loo2-order-review .woocommerce-checkout-review-order-table th {
	border: none !important;
	padding: 0.75rem 0 !important;
	color: white !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table tbody td {
	border-bottom: 1px solid rgba(255, 255, 255, 0.05) !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table .product-name {
	color: white !important;
	font-weight: 500 !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table .product-quantity {
	color: #9ca3af !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table .product-total {
	text-align: left !important;
	font-weight: 600 !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table tfoot th {
	color: #9ca3af !important;
	font-weight: 500 !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table tfoot td {
	text-align: left !important;
	font-weight: 600 !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table .order-total th,
.loo2-order-review .woocommerce-checkout-review-order-table .order-total td {
	font-size: 1.125rem !important;
	font-weight: 700 !important;
	border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
	padding-top: 1rem !important;
}

.loo2-order-review .woocommerce-checkout-review-order-table .order-total .woocommerce-Price-amount {
	color: #00FFA3 !important;
}

/* Payment methods */
.loo2-order-review .woocommerce-checkout-payment {
	background: transparent !important;
	padding: 0 !important;
	margin-top: 1.5rem !important;
}

.loo2-order-review .wc_payment_methods {
	padding: 0 !important;
	border: none !important;
	background: transparent !important;
}

.loo2-order-review .wc_payment_method {
	background: rgba(255, 255, 255, 0.05) !important;
	border: 1px solid rgba(255, 255, 255, 0.1) !important;
	border-radius: 0.5rem !important;
	margin-bottom: 0.5rem !important;
	padding: 1rem !important;
}

.loo2-order-review .wc_payment_method label {
	color: white !important;
	font-weight: 600 !important;
	cursor: pointer !important;
}

.loo2-order-review .wc_payment_method .payment_box {
	background: transparent !important;
	color: #9ca3af !important;
	padding: 0.75rem 0 0 !important;
	font-size: 0.875rem !important;
}

.loo2-order-review .wc_payment_method .payment_box::before {
	display: none !important;
}

/* Place order button */
.loo2-order-review #place_order {
	width: 100% !important;
	background: #00FFA3 !important;
	color: #0C0C0C !important;
	font-weight: 700 !important;
	padding: 1rem 1.5rem !important;
	border-radius: 0.5rem !important;
	border: none !important;
	font-size: 1rem !important;
	cursor: pointer !important;
	transition: all 0.15s !important;
	margin-top: 1rem !important;
}

.loo2-order-review #place_order:hover {
	background: #00e692 !important;
}

/* Terms and conditions */
.loo2-order-review .woocommerce-terms-and-conditions-wrapper {
	margin-top: 1rem !important;
}

.loo2-order-review .woocommerce-privacy-policy-text {
	color: #6b7280 !important;
	font-size: 0.75rem !important;
}

.loo2-order-review .woocommerce-privacy-policy-text a {
	color: #00FFA3 !important;
}

/* Coupon form */
.loo2-checkout-wrapper .checkout_coupon {
	background: rgba(255, 255, 255, 0.05) !important;
	border: 1px solid rgba(255, 255, 255, 0.1) !important;
	border-radius: 0.75rem !important;
	padding: 1rem !important;
	margin-bottom: 1.5rem !important;
}

.loo2-checkout-wrapper .checkout_coupon p {
	margin: 0 !important;
}

.loo2-checkout-wrapper .checkout_coupon .form-row-first {
	width: 70% !important;
	float: right !important;
	padding-left: 0.5rem !important;
}

.loo2-checkout-wrapper .checkout_coupon .form-row-last {
	width: 30% !important;
	float: left !important;
}

.loo2-checkout-wrapper .checkout_coupon button {
	background: rgba(255, 255, 255, 0.1) !important;
	color: white !important;
	border: none !important;
	padding: 0.75rem 1rem !important;
	border-radius: 0.5rem !important;
	font-weight: 600 !important;
	width: 100% !important;
	cursor: pointer !important;
	transition: all 0.15s !important;
}

.loo2-checkout-wrapper .checkout_coupon button:hover {
	background: rgba(255, 255, 255, 0.2) !important;
}

/* Login form */
.loo2-checkout-wrapper .woocommerce-form-login-toggle .woocommerce-info {
	background: rgba(255, 255, 255, 0.05) !important;
	border-color: rgba(255, 255, 255, 0.1) !important;
	color: white !important;
	border-radius: 0.75rem !important;
	margin-bottom: 1.5rem !important;
}

.loo2-checkout-wrapper .woocommerce-form-login-toggle .woocommerce-info a {
	color: #00FFA3 !important;
}

/* Woocommerce notices */
.loo2-checkout-wrapper .woocommerce-NoticeGroup {
	margin-bottom: 1.5rem !important;
}

.loo2-checkout-wrapper .woocommerce-error,
.loo2-checkout-wrapper .woocommerce-message,
.loo2-checkout-wrapper .woocommerce-info {
	background: rgba(255, 255, 255, 0.05) !important;
	border-radius: 0.75rem !important;
	padding: 1rem 1.5rem !important;
	color: white !important;
}

.loo2-checkout-wrapper .woocommerce-error {
	border-color: #ef4444 !important;
}

.loo2-checkout-wrapper .woocommerce-message {
	border-color: #00FFA3 !important;
}

/* Responsive adjustments */
@media (max-width: 768px) {
	.loo2-billing-fields,
	.loo2-shipping-fields,
	.loo2-order-review {
		padding: 1rem !important;
	}
}
</style>
