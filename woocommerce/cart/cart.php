<?php
/**
 * Cart Page
 *
 * This template can be overridden by copying it to yourtheme/woocommerce/cart/cart.php.
 *
 * HOWEVER, on occasion WooCommerce will need to update template files and you
 * (the theme developer) will need to copy the new files to your theme to
 * maintain compatibility. We try to do this as little as possible, but it does
 * happen. When this occurs the version of the template file will be bumped and
 * the readme will list any important changes.
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.8.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_cart' ); ?>

<div class="loo2-cart-wrapper bg-driffle-black min-h-screen py-8">
	<div class="container-loo2">
		
		<!-- Progress Steps -->
		<div class="loo2-cart-steps flex items-center justify-center gap-2 mb-8 overflow-x-auto hide-scroll py-2">
			<div class="flex items-center gap-2 flex-shrink-0">
				<span class="w-8 h-8 rounded-full bg-mint-green text-driffle-black flex items-center justify-center text-sm font-bold">1</span>
				<span class="text-white font-bold text-sm"><?php esc_html_e( 'السلة', 'loo2' ); ?></span>
			</div>
			<div class="w-16 md:w-32 h-px bg-white/20 flex-shrink-0"></div>
			<div class="flex items-center gap-2 flex-shrink-0">
				<span class="w-8 h-8 rounded-full bg-white/10 text-gray-400 flex items-center justify-center text-sm font-bold border border-white/20">2</span>
				<span class="text-gray-400 font-bold text-sm"><?php esc_html_e( 'الدفع', 'loo2' ); ?></span>
			</div>
			<div class="w-16 md:w-32 h-px bg-white/20 flex-shrink-0"></div>
			<div class="flex items-center gap-2 flex-shrink-0">
				<span class="w-8 h-8 rounded-full bg-white/10 text-gray-400 flex items-center justify-center text-sm font-bold border border-white/20">3</span>
				<span class="text-gray-400 font-bold text-sm"><?php esc_html_e( 'الاستلام', 'loo2' ); ?></span>
			</div>
		</div>

		<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
			<!-- Cart Items Column -->
			<div class="lg:col-span-2">
				<h1 class="text-white text-2xl font-bold mb-6"><?php esc_html_e( 'سلتي', 'loo2' ); ?></h1>

				<form class="woocommerce-cart-form" action="<?php echo esc_url( wc_get_cart_url() ); ?>" method="post">
					<?php do_action( 'woocommerce_before_cart_table' ); ?>

					<div class="loo2-cart-items bg-driffle-card rounded-xl overflow-hidden">
						<table class="shop_table shop_table_responsive cart woocommerce-cart-form__contents w-full" cellspacing="0">
							<thead class="sr-only">
								<tr>
									<th class="product-remove"><span class="screen-reader-text"><?php esc_html_e( 'Remove item', 'woocommerce' ); ?></span></th>
									<th class="product-thumbnail"><span class="screen-reader-text"><?php esc_html_e( 'Thumbnail image', 'woocommerce' ); ?></span></th>
									<th scope="col" class="product-name"><?php esc_html_e( 'Product', 'woocommerce' ); ?></th>
									<th scope="col" class="product-price"><?php esc_html_e( 'Price', 'woocommerce' ); ?></th>
									<th scope="col" class="product-quantity"><?php esc_html_e( 'Quantity', 'woocommerce' ); ?></th>
									<th scope="col" class="product-subtotal"><?php esc_html_e( 'Subtotal', 'woocommerce' ); ?></th>
								</tr>
							</thead>
							<tbody>
								<?php do_action( 'woocommerce_before_cart_contents' ); ?>

								<?php
								foreach ( WC()->cart->get_cart() as $cart_item_key => $cart_item ) {
									$_product   = apply_filters( 'woocommerce_cart_item_product', $cart_item['data'], $cart_item, $cart_item_key );
									$product_id = apply_filters( 'woocommerce_cart_item_product_id', $cart_item['product_id'], $cart_item, $cart_item_key );
									$product_name = apply_filters( 'woocommerce_cart_item_name', $_product->get_name(), $cart_item, $cart_item_key );

									if ( $_product && $_product->exists() && $cart_item['quantity'] > 0 && apply_filters( 'woocommerce_cart_item_visible', true, $cart_item, $cart_item_key ) ) {
										$product_permalink = apply_filters( 'woocommerce_cart_item_permalink', $_product->is_visible() ? $_product->get_permalink( $cart_item ) : '', $cart_item, $cart_item_key );
										$region = get_post_meta( $product_id, '_loo2_region', true );
										$region = $region ? $region : 'GLOBAL';
										?>
										<tr class="woocommerce-cart-form__cart-item <?php echo esc_attr( apply_filters( 'woocommerce_cart_item_class', 'cart_item', $cart_item, $cart_item_key ) ); ?> border-b border-white/5 last:border-b-0">

						<td class="product-thumbnail p-4 w-20 align-top">
						<?php
						$thumbnail = apply_filters( 'woocommerce_cart_item_thumbnail', $_product->get_image( 'thumbnail', array( 'class' => 'loo2-cart-thumb rounded-lg object-cover' ) ), $cart_item, $cart_item_key );
						if ( ! $product_permalink ) {
							echo $thumbnail; // PHPCS: XSS ok.
						} else {
							printf( '<a href="%s" class="block">%s</a>', esc_url( $product_permalink ), $thumbnail ); // PHPCS: XSS ok.
						}
						?>
						</td>

						<td scope="row" role="rowheader" class="product-name p-4 align-top" data-title="<?php esc_attr_e( 'Product', 'woocommerce' ); ?>">
							<div class="loo2-product-info">
								<?php
								if ( ! $product_permalink ) {
									echo '<div class="text-white font-bold text-sm leading-snug">' . wp_kses_post( $product_name ) . '</div>';
								} else {
									echo '<div class="text-white font-bold text-sm leading-snug">' . wp_kses_post( apply_filters( 'woocommerce_cart_item_name', sprintf( '<a href="%s" class="hover:text-mint-green transition-colors">%s</a>', esc_url( $product_permalink ), $_product->get_name() ), $cart_item, $cart_item_key ) ) . '</div>';
								}

								echo '<div class="mt-1"><span class="text-mint-green text-xs font-bold">' . esc_html( $region ) . '</span></div>';

								do_action( 'woocommerce_after_cart_item_name', $cart_item, $cart_item_key );
								echo '<div class="text-gray-400 text-xs mt-1">' . wc_get_formatted_cart_item_data( $cart_item ) . '</div>';

								if ( $_product->backorders_require_notification() && $_product->is_on_backorder( $cart_item['quantity'] ) ) {
									echo wp_kses_post( apply_filters( 'woocommerce_cart_item_backorder_notification', '<p class="backorder_notification text-yellow-400 text-xs mt-1">' . esc_html__( 'Available on backorder', 'woocommerce' ) . '</p>', $product_id ) );
								}
								?>

								<!-- Quantity + Subtotal always visible below name -->
								<div class="loo2-inline-controls flex items-center gap-3 mt-3 flex-wrap">
									<div class="loo2-qty-wrap">
										<?php
										if ( $_product->is_sold_individually() ) {
											$min_quantity = 1; $max_quantity = 1;
										} else {
											$min_quantity = 0; $max_quantity = $_product->get_max_purchase_quantity();
										}
										echo apply_filters(
											'woocommerce_cart_item_quantity',
											woocommerce_quantity_input(
												array(
													'input_name'   => "cart[{$cart_item_key}][qty]",
													'input_value'  => $cart_item['quantity'],
													'max_value'    => $max_quantity,
													'min_value'    => $min_quantity,
													'product_name' => $product_name,
												),
												$_product,
												false
											),
											$cart_item_key, $cart_item
										);
										?>
									</div>
									<div class="text-white font-bold text-sm">
										<?php echo apply_filters( 'woocommerce_cart_item_subtotal', WC()->cart->get_product_subtotal( $_product, $cart_item['quantity'] ), $cart_item, $cart_item_key ); // PHPCS: XSS ok. ?>
									</div>
								</div>
							</div>
						</td>

						<td class="product-remove p-4 w-10 align-top text-right">
							<?php
								echo apply_filters( // phpcs:ignore WordPress.Security.EscapeOutput.OutputNotEscaped
									'woocommerce_cart_item_remove_link',
									sprintf(
										'<a role="button" href="%s" class="remove text-gray-400 hover:text-red-400 transition-colors inline-flex" aria-label="%s" data-product_id="%s" data-product_sku="%s">
											<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="w-5 h-5">
												<path fill-rule="evenodd" d="M16.5 4.478v.227a48.816 48.816 0 013.878.512.75.75 0 11-.256 1.478l-.209-.035-1.005 13.07a3 3 0 01-2.991 2.77H8.084a3 3 0 01-2.991-2.77L4.087 6.66l-.209.035a.75.75 0 01-.256-1.478A48.567 48.567 0 017.5 4.705v-.227c0-1.564 1.213-2.9 2.816-2.951a52.662 52.662 0 013.369 0c1.603.051 2.815 1.387 2.815 2.951zm-6.136-1.452a51.196 51.196 0 013.273 0C14.39 3.05 15 3.684 15 4.478v.113a49.488 49.488 0 00-6 0v-.113c0-.794.609-1.428 1.364-1.452zm-.355 5.945a.75.75 0 10-1.5.058l.347 9a.75.75 0 101.499-.058l-.346-9zm5.48.058a.75.75 0 10-1.498-.058l-.347 9a.75.75 0 001.5.058l.345-9z" clip-rule="evenodd" />
											</svg>
										</a>',
										esc_url( wc_get_cart_remove_url( $cart_item_key ) ),
										esc_attr( sprintf( __( 'Remove %s from cart', 'woocommerce' ), wp_strip_all_tags( $product_name ) ) ),
										esc_attr( $product_id ),
										esc_attr( $_product->get_sku() )
									),
									$cart_item_key
								);
							?>
						</td>
					</tr>
										<?php
									}
								}
								?>

								<?php do_action( 'woocommerce_cart_contents' ); ?>

								<tr>
									<td colspan="6" class="actions p-4">
										<div class="flex flex-col sm:flex-row gap-4 items-center justify-between">
											<?php if ( wc_coupons_enabled() ) { ?>
												<div class="coupon flex gap-2 w-full sm:w-auto">
													<label for="coupon_code" class="screen-reader-text"><?php esc_html_e( 'Coupon:', 'woocommerce' ); ?></label>
													<input type="text" name="coupon_code" class="input-text bg-white/5 border border-white/10 rounded-lg px-4 py-2 text-white placeholder-gray-400 focus:outline-none focus:border-mint-green/50 transition-colors flex-1" id="coupon_code" value="" placeholder="<?php esc_attr_e( 'كود الخصم', 'loo2' ); ?>" />
													<button type="submit" class="button<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?> bg-white/10 hover:bg-white/20 text-white font-bold px-4 py-2 rounded-lg transition-colors whitespace-nowrap" name="apply_coupon" value="<?php esc_attr_e( 'Apply coupon', 'woocommerce' ); ?>"><?php esc_html_e( 'تطبيق', 'loo2' ); ?></button>
													<?php do_action( 'woocommerce_cart_coupon' ); ?>
												</div>
											<?php } ?>

											<button type="submit" class="button<?php echo esc_attr( wc_wp_theme_get_element_class_name( 'button' ) ? ' ' . wc_wp_theme_get_element_class_name( 'button' ) : '' ); ?> bg-white/10 hover:bg-white/20 text-white font-bold px-6 py-2 rounded-lg transition-colors" name="update_cart" value="<?php esc_attr_e( 'Update cart', 'woocommerce' ); ?>"><?php esc_html_e( 'تحديث السلة', 'loo2' ); ?></button>

											<?php do_action( 'woocommerce_cart_actions' ); ?>

											<?php wp_nonce_field( 'woocommerce-cart', 'woocommerce-cart-nonce' ); ?>
										</div>
									</td>
								</tr>

								<?php do_action( 'woocommerce_after_cart_contents' ); ?>
							</tbody>
						</table>
					</div>
					<?php do_action( 'woocommerce_after_cart_table' ); ?>
				</form>
			</div>

			<!-- Order Summary Column -->
			<div class="lg:col-span-1">
				<div class="loo2-cart-totals bg-driffle-card rounded-xl p-6 sticky top-24">
					<h2 class="text-white text-xl font-bold mb-6"><?php esc_html_e( 'ملخص الطلب', 'loo2' ); ?></h2>
					
					<?php do_action( 'woocommerce_before_cart_collaterals' ); ?>
					
					<div class="cart-collaterals">
						<?php
						/**
						 * Cart collaterals hook.
						 *
						 * @hooked woocommerce_cross_sell_display
						 * @hooked woocommerce_cart_totals - 10
						 */
						do_action( 'woocommerce_cart_collaterals' );
						?>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>

<?php do_action( 'woocommerce_after_cart' ); ?>

<style>
/* Loo2 Cart Styles - Override WooCommerce defaults */
.loo2-cart-wrapper .woocommerce-cart-form__contents {
	border: none !important;
	background: transparent !important;
}

.loo2-cart-wrapper .woocommerce-cart-form__contents tr {
	background: transparent !important;
}

.loo2-cart-wrapper .woocommerce-cart-form__contents td {
	border: none !important;
	vertical-align: middle !important;
}

/* Quantity input */
.loo2-cart-wrapper .quantity {
	display: flex !important;
	align-items: center !important;
	background: rgba(255, 255, 255, 0.05) !important;
	border-radius: 0.5rem !important;
	overflow: hidden !important;
}

.loo2-cart-wrapper .quantity input.qty {
	width: 3rem !important;
	height: 2.5rem !important;
	padding: 0 !important;
	text-align: center !important;
	background: transparent !important;
	border: none !important;
	color: white !important;
	font-weight: 700 !important;
	font-size: 0.875rem !important;
	-moz-appearance: textfield !important;
}

.loo2-cart-wrapper .quantity input.qty::-webkit-outer-spin-button,
.loo2-cart-wrapper .quantity input.qty::-webkit-inner-spin-button {
	-webkit-appearance: none !important;
	margin: 0 !important;
}

/* Remove link */
.loo2-cart-wrapper .remove {
	font-size: 0 !important;
	display: flex !important;
	align-items: center !important;
	justify-content: center !important;
}

/* Product thumbnail */
.loo2-cart-wrapper .product-thumbnail img {
	width: 80px !important;
	height: auto !important;
	border-radius: 0.5rem !important;
}

/* Price colors */
.loo2-cart-wrapper .woocommerce-Price-amount {
	color: white !important;
}

/* Cart totals in sidebar */
.loo2-cart-totals .cart_totals {
	width: 100% !important;
	float: none !important;
}

.loo2-cart-totals .cart_totals h2 {
	display: none !important;
}

.loo2-cart-totals .cart_totals table {
	border: none !important;
	background: transparent !important;
}

.loo2-cart-totals .cart_totals tr {
	background: transparent !important;
}

.loo2-cart-totals .cart_totals th,
.loo2-cart-totals .cart_totals td {
	border: none !important;
	padding: 0.75rem 0 !important;
	color: white !important;
}

.loo2-cart-totals .cart_totals th {
	color: #9ca3af !important;
	font-weight: 500 !important;
}

.loo2-cart-totals .cart_totals .order-total th,
.loo2-cart-totals .cart_totals .order-total td {
	font-weight: 700 !important;
	font-size: 1.25rem !important;
	border-top: 1px solid rgba(255, 255, 255, 0.1) !important;
	padding-top: 1rem !important;
}

.loo2-cart-totals .cart_totals .order-total .woocommerce-Price-amount {
	color: #00FFA3 !important;
}

/* Checkout button */
.loo2-cart-totals .wc-proceed-to-checkout {
	padding: 0 !important;
	margin-top: 1.5rem !important;
}

.loo2-cart-totals .wc-proceed-to-checkout a.checkout-button {
	display: flex !important;
	align-items: center !important;
	justify-content: center !important;
	gap: 0.5rem !important;
	width: 100% !important;
	background: #00FFA3 !important;
	color: #0C0C0C !important;
	font-weight: 700 !important;
	padding: 1rem 1.5rem !important;
	border-radius: 0.5rem !important;
	transition: all 0.15s !important;
	text-decoration: none !important;
}

.loo2-cart-totals .wc-proceed-to-checkout a.checkout-button:hover {
	background: #00e692 !important;
}

/* Cross-sells hidden in sidebar */
.loo2-cart-totals .cross-sells {
	display: none !important;
}

/* Responsive */
/* =================== MOBILE CART LAYOUT =================== */
@media (max-width: 768px) {
	/* Make the table behave as block elements on mobile */
	.loo2-cart-wrapper .shop_table thead { display: none !important; }

	.loo2-cart-wrapper .shop_table,
	.loo2-cart-wrapper .shop_table tbody,
	.loo2-cart-wrapper .shop_table tr {
		display: block !important;
		width: 100% !important;
	}

	/* Each product row becomes a flex row: [image] [info] [delete] */
	.loo2-cart-wrapper .shop_table tr.cart_item {
		display: flex !important;
		flex-direction: row !important;
		align-items: flex-start !important;
		padding: 12px 0 !important;
		border-bottom: 1px solid rgba(255,255,255,0.06) !important;
	}

	/* Thumbnail cell */
	.loo2-cart-wrapper .product-thumbnail {
		flex: 0 0 80px !important;
		width: 80px !important;
		padding: 0 10px 0 0 !important;
	}

	.loo2-cart-thumb {
		width: 80px !important;
		height: 80px !important;
		object-fit: cover !important;
		border-radius: 8px !important;
		display: block !important;
	}

	/* Product name + info cell */
	.loo2-cart-wrapper .product-name {
		flex: 1 1 auto !important;
		padding: 0 8px !important;
		min-width: 0 !important;
	}

	.loo2-product-info .text-white {
		word-break: break-word !important;
	}

	/* Delete button cell */
	.loo2-cart-wrapper .product-remove {
		flex: 0 0 36px !important;
		width: 36px !important;
		padding: 0 !important;
		text-align: center !important;
	}

	/* Actions row (coupon + update) */
	.loo2-cart-wrapper tr:not(.cart_item) {
		display: block !important;
	}
	.loo2-cart-wrapper tr:not(.cart_item) td {
		display: block !important;
		padding: 12px !important;
	}
}
</style>
