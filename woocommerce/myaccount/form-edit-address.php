<?php
/**
 * Edit address form
 *
 * Custom edit address page with Stitch design
 *
 * @package loo2
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.3.0
 */

defined( 'ABSPATH' ) || exit;

$page_title = ( 'billing' === $load_address ) ? esc_html__( 'عنوان الفاتورة', 'loo2' ) : esc_html__( 'عنوان الشحن', 'loo2' );

do_action( 'woocommerce_before_edit_account_address_form' ); ?>

<?php if ( ! $load_address ) : ?>
	<?php wc_get_template( 'myaccount/my-address.php' ); ?>
<?php else : ?>

	<div class="mb-8 flex items-center gap-4">
		<a href="<?php echo esc_url( wc_get_endpoint_url( 'edit-address' ) ); ?>" class="w-10 h-10 bg-white/5 rounded-full flex items-center justify-center text-gray-400 hover:text-white hover:bg-white/10 transition-colors shrink-0">
			<span class="material-symbols-outlined text-[20px] rtl:-scale-x-100">arrow_back</span>
		</a>
		<h1 class="text-2xl font-bold text-white m-0">
			<?php echo apply_filters( 'woocommerce_my_account_edit_address_title', $page_title, $load_address ); ?>
		</h1>
	</div>

	<div class="bg-driffle-card rounded-xl border border-white/5 p-6 md:p-8">
		<form method="post" class="space-y-6 form-edit-address">

			<div class="woocommerce-address-fields">
				<?php do_action( "woocommerce_before_edit_address_form_{$load_address}" ); ?>

				<div class="woocommerce-address-fields__field-wrapper grid grid-cols-1 md:grid-cols-2 gap-x-6">
					<?php
					foreach ( $address as $key => $field ) {
						woocommerce_form_field( $key, $field, wc_get_post_data_by_key( $key, $field['value'] ) );
					}
					?>
				</div>

				<?php do_action( "woocommerce_after_edit_address_form_{$load_address}" ); ?>

				<div class="pt-6 mt-6 border-t border-white/5">
					<button type="submit" class="w-full sm:w-auto bg-mint-green hover:bg-mint-green-hover text-driffle-black font-bold px-8 py-3 rounded-lg transition-colors" name="save_address" value="<?php esc_attr_e( 'حفظ العنوان', 'loo2' ); ?>"><?php esc_html_e( 'حفظ العنوان', 'loo2' ); ?></button>
					<?php wp_nonce_field( 'woocommerce-edit_address', 'woocommerce-edit-address-nonce' ); ?>
					<input type="hidden" name="action" value="edit_address" />
				</div>
			</div>

		</form>
	</div>

<?php endif; ?>

<?php do_action( 'woocommerce_after_edit_account_address_form' ); ?>
