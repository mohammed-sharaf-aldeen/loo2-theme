<?php
/**
 * Lost password reset form.
 *
 * Custom reset password page with Stitch design
 *
 * @package loo2
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_reset_password_form' );
?>

<div class="max-w-md mx-auto">
	<div class="bg-driffle-card rounded-xl border border-white/5 p-6 md:p-8">
		<h2 class="text-2xl font-bold text-white mb-6"><?php esc_html_e( 'تعيين كلمة مرور جديدة', 'loo2' ); ?></h2>

		<form method="post" class="woocommerce-ResetPassword lost_reset_password space-y-6">

			<p class="text-sm text-gray-400 mb-6"><?php echo apply_filters( 'woocommerce_reset_password_message', esc_html__( 'أدخل كلمة المرور الجديدة أدناه.', 'loo2' ) ); ?></p>

			<div>
				<label for="password_1" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'كلمة المرور الجديدة', 'loo2' ); ?> <span class="required text-red-500">*</span></label>
				<input type="password" class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" name="password_1" id="password_1" autocomplete="new-password" required />
			</div>

			<div>
				<label for="password_2" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'أعد إدخال كلمة المرور الجديدة', 'loo2' ); ?> <span class="required text-red-500">*</span></label>
				<input type="password" class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" name="password_2" id="password_2" autocomplete="new-password" required />
			</div>

			<input type="hidden" name="reset_key" value="<?php echo esc_attr( $args['key'] ); ?>" />
			<input type="hidden" name="reset_login" value="<?php echo esc_attr( $args['login'] ); ?>" />

			<?php do_action( 'woocommerce_resetpassword_form' ); ?>

			<div>
				<input type="hidden" name="wc_reset_password" value="true" />
				<button type="submit" class="w-full bg-mint-green hover:bg-mint-green-hover text-driffle-black font-bold px-8 py-3 rounded-lg transition-colors mt-2" value="<?php esc_attr_e( 'حفظ', 'loo2' ); ?>">
					<?php esc_html_e( 'حفظ', 'loo2' ); ?>
				</button>
			</div>

			<?php wp_nonce_field( 'reset_password', 'woocommerce-reset-password-nonce' ); ?>

		</form>
	</div>
</div>

<?php
do_action( 'woocommerce_after_reset_password_form' );
