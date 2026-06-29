<?php
/**
 * Lost password form
 *
 * Custom lost password page with Stitch design
 *
 * @package loo2
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.2.0
 */

defined( 'ABSPATH' ) || exit;

do_action( 'woocommerce_before_lost_password_form' );
?>

<div class="max-w-md mx-auto">
	<div class="bg-driffle-card rounded-xl border border-white/5 p-6 md:p-8">
		<h2 class="text-2xl font-bold text-white mb-6"><?php esc_html_e( 'نسيت كلمة المرور؟', 'loo2' ); ?></h2>
		
		<form method="post" class="woocommerce-ResetPassword lost_reset_password space-y-6">

			<p class="text-sm text-gray-400 leading-relaxed mb-6">
				<?php echo apply_filters( 'woocommerce_lost_password_message', esc_html__( 'هل نسيت كلمة المرور؟ الرجاء إدخال اسم المستخدم أو عنوان البريد الإلكتروني. ستتلقى رابطاً لإنشاء كلمة مرور جديدة عبر البريد الإلكتروني.', 'loo2' ) ); ?>
			</p>

			<div>
				<label for="user_login" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'اسم المستخدم أو البريد الإلكتروني', 'loo2' ); ?> <span class="required text-red-500">*</span></label>
				<input class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" type="text" name="user_login" id="user_login" autocomplete="username" required />
			</div>

			<?php do_action( 'woocommerce_lostpassword_form' ); ?>

			<div>
				<input type="hidden" name="wc_reset_password" value="true" />
				<button type="submit" class="w-full bg-mint-green hover:bg-mint-green-hover text-driffle-black font-bold px-8 py-3 rounded-lg transition-colors mt-2" value="<?php esc_attr_e( 'إعادة تعيين كلمة المرور', 'loo2' ); ?>">
					<?php esc_html_e( 'إعادة تعيين كلمة المرور', 'loo2' ); ?>
				</button>
			</div>

			<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>

		</form>
	</div>
	
	<div class="text-center mt-6">
		<a href="<?php echo esc_url( wc_get_page_permalink( 'myaccount' ) ); ?>" class="text-sm text-gray-400 hover:text-white transition-colors">
			&rarr; <?php esc_html_e( 'العودة لتسجيل الدخول', 'loo2' ); ?>
		</a>
	</div>
</div>

<?php
do_action( 'woocommerce_after_lost_password_form' );
