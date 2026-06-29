<?php
/**
 * Login Form
 *
 * Custom login page with Stitch design
 *
 * @package loo2
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 9.9.0
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit; // Exit if accessed directly.
}

do_action( 'woocommerce_before_customer_login_form' ); ?>

<?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>

<div class="grid grid-cols-1 lg:grid-cols-2 gap-8" id="customer_login">

	<div class="login-section">

<?php endif; ?>

		<div class="bg-driffle-card rounded-xl border border-white/5 p-6 md:p-8">
			<h2 class="text-2xl font-bold text-white mb-6"><?php esc_html_e( 'تسجيل الدخول', 'loo2' ); ?></h2>

			<form class="woocommerce-form woocommerce-form-login login space-y-6" method="post">

				<?php do_action( 'woocommerce_login_form_start' ); ?>

				<div>
					<label for="username" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'اسم المستخدم أو البريد الإلكتروني', 'loo2' ); ?> <span class="required text-red-500">*</span></label>
					<input type="text" class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" name="username" id="username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required />
				</div>

				<div>
					<label for="password" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'كلمة المرور', 'loo2' ); ?> <span class="required text-red-500">*</span></label>
					<input class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" type="password" name="password" id="password" autocomplete="current-password" required />
				</div>

				<?php do_action( 'woocommerce_login_form' ); ?>

				<div class="flex items-center justify-between">
					<label class="flex items-center gap-2 cursor-pointer group">
						<input class="w-4 h-4 rounded border-white/10 bg-[#1a1a1a] text-mint-green focus:ring-mint-green" name="rememberme" type="checkbox" id="rememberme" value="forever" />
						<span class="text-sm text-gray-400 group-hover:text-white transition-colors"><?php esc_html_e( 'تذكرني', 'loo2' ); ?></span>
					</label>
					
					<p class="woocommerce-LostPassword lost_password mb-0">
						<a href="<?php echo esc_url( wp_lostpassword_url() ); ?>" class="text-sm text-mint-green hover:underline">
							<?php esc_html_e( 'هل نسيت كلمة المرور؟', 'loo2' ); ?>
						</a>
					</p>
				</div>

				<div>
					<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
					<button type="submit" class="w-full bg-mint-green hover:bg-mint-green-hover text-driffle-black font-bold px-8 py-3 rounded-lg transition-colors" name="login" value="<?php esc_attr_e( 'تسجيل الدخول', 'loo2' ); ?>"><?php esc_html_e( 'تسجيل الدخول', 'loo2' ); ?></button>
				</div>

				<?php do_action( 'woocommerce_login_form_end' ); ?>

			</form>
		</div>

<?php if ( 'yes' === get_option( 'woocommerce_enable_myaccount_registration' ) ) : ?>

	</div>

	<div class="register-section">

		<div class="bg-driffle-card rounded-xl border border-white/5 p-6 md:p-8">
			<h2 class="text-2xl font-bold text-white mb-6"><?php esc_html_e( 'إنشاء حساب', 'loo2' ); ?></h2>

			<form method="post" class="woocommerce-form woocommerce-form-register register space-y-6" <?php do_action( 'woocommerce_register_form_tag' ); ?> >

				<?php do_action( 'woocommerce_register_form_start' ); ?>

				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_username' ) ) : ?>

					<div>
						<label for="reg_username" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'اسم المستخدم', 'loo2' ); ?> <span class="required text-red-500">*</span></label>
						<input type="text" class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" name="username" id="reg_username" autocomplete="username" value="<?php echo ( ! empty( $_POST['username'] ) ) ? esc_attr( wp_unslash( $_POST['username'] ) ) : ''; ?>" required />
					</div>

				<?php endif; ?>

				<div>
					<label for="reg_email" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'البريد الإلكتروني', 'loo2' ); ?> <span class="required text-red-500">*</span></label>
					<input type="email" class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" name="email" id="reg_email" autocomplete="email" value="<?php echo ( ! empty( $_POST['email'] ) ) ? esc_attr( wp_unslash( $_POST['email'] ) ) : ''; ?>" required />
				</div>

				<?php if ( 'no' === get_option( 'woocommerce_registration_generate_password' ) ) : ?>

					<div>
						<label for="reg_password" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'كلمة المرور', 'loo2' ); ?> <span class="required text-red-500">*</span></label>
						<input type="password" class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" name="password" id="reg_password" autocomplete="new-password" required />
					</div>

				<?php else : ?>

					<p class="text-sm text-gray-400"><?php esc_html_e( 'سيتم إرسال رابط لتعيين كلمة مرور جديدة إلى عنوان بريدك الإلكتروني.', 'loo2' ); ?></p>

				<?php endif; ?>

				<?php do_action( 'woocommerce_register_form' ); ?>

				<div>
					<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
					<button type="submit" class="w-full bg-white/10 hover:bg-white text-white hover:text-driffle-black font-bold px-8 py-3 rounded-lg transition-colors border border-white/20" name="register" value="<?php esc_attr_e( 'تسجيل', 'loo2' ); ?>"><?php esc_html_e( 'تسجيل حساب جديد', 'loo2' ); ?></button>
				</div>

				<?php do_action( 'woocommerce_register_form_end' ); ?>

			</form>
		</div>

	</div>

</div>
<?php endif; ?>

<?php do_action( 'woocommerce_after_customer_login_form' ); ?>
