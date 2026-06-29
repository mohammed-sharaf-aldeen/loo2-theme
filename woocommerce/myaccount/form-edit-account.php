<?php
/**
 * Edit account form
 *
 * Custom profile page with Stitch design
 *
 * @package loo2
 *
 * @see     https://woocommerce.com/document/template-structure/
 * @package WooCommerce\Templates
 * @version 10.5.0
 */

defined( 'ABSPATH' ) || exit;

$user = wp_get_current_user();
?>

<div class="mb-8">
	<h1 class="text-2xl font-bold text-white mb-6"><?php esc_html_e( 'ملفي الشخصي', 'loo2' ); ?></h1>
</div>

<div class="bg-driffle-card rounded-xl border border-white/5 p-6 md:p-8">
	
	<form class="woocommerce-EditAccountForm edit-account" action="" method="post" <?php do_action( 'woocommerce_edit_account_form_tag' ); ?>>

		<?php do_action( 'woocommerce_edit_account_form_start' ); ?>

		<!-- Avatar Section -->
		<div class="flex flex-col sm:flex-row items-center sm:items-center justify-between gap-6 pb-8 border-b border-white/5">
			<div class="w-24 h-24 bg-teal-600 rounded-2xl flex items-center justify-center text-white text-5xl font-normal">
				<?php echo esc_html( strtoupper( substr( $user->display_name, 0, 1 ) ) ); ?>
			</div>
			<button type="button" class="bg-[#2A2A2A] hover:bg-[#333] text-white px-6 py-2 rounded-full font-bold text-sm transition-colors border border-white/5">
				<?php esc_html_e( 'تحديث الصورة', 'loo2' ); ?>
			</button>
		</div>

		<!-- Display Name -->
		<div class="py-6 border-b border-white/5">
			<label for="account_display_name" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'اسم العرض', 'loo2' ); ?></label>
			<div class="flex flex-col sm:flex-row gap-4">
				<input 
					type="text" 
					class="flex-1 bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white font-bold focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" 
					name="account_display_name" 
					id="account_display_name" 
					value="<?php echo esc_attr( $user->display_name ); ?>" 
				/>
				<button type="submit" class="bg-[#2A2A2A] hover:bg-[#333] text-white px-8 py-3 rounded-full font-bold text-sm transition-colors border border-white/5 whitespace-nowrap h-[46px]">
					<?php esc_html_e( 'تحديث', 'loo2' ); ?>
				</button>
			</div>
		</div>

		<!-- Hidden fields for first/last name -->
		<input type="hidden" name="account_first_name" value="<?php echo esc_attr( $user->first_name ); ?>" />
		<input type="hidden" name="account_last_name" value="<?php echo esc_attr( $user->last_name ); ?>" />

		<!-- Email -->
		<div class="py-6 border-b border-white/5">
			<label for="account_email" class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'البريد الإلكتروني', 'loo2' ); ?></label>
			<div class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 flex items-center justify-between">
				<input 
					type="email" 
					class="flex-1 bg-transparent text-white font-bold focus:outline-none" 
					name="account_email" 
					id="account_email" 
					autocomplete="email" 
					value="<?php echo esc_attr( $user->user_email ); ?>" 
				/>
				<span class="text-[10px] font-bold text-green-400 bg-green-900/30 px-2 py-1 rounded border border-green-400/20 uppercase tracking-wide">
					<?php esc_html_e( 'تم التحقق', 'loo2' ); ?>
				</span>
			</div>
		</div>

		<!-- Password Section -->
		<div class="pt-6">
			<label class="block text-gray-400 text-sm font-medium mb-3"><?php esc_html_e( 'كلمة المرور', 'loo2' ); ?></label>
			
			<!-- Current Password -->
			<div class="mb-4">
				<input 
					type="password" 
					class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" 
					name="password_current" 
					id="password_current" 
					autocomplete="off" 
					placeholder="<?php esc_attr_e( 'كلمة المرور الحالية (اتركها فارغة إذا لا تريد التغيير)', 'loo2' ); ?>"
				/>
			</div>

			<!-- New Password -->
			<div class="flex flex-col sm:flex-row gap-4">
				<div class="flex-1 space-y-4">
					<input 
						type="password" 
						class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" 
						name="password_1" 
						id="password_1" 
						autocomplete="off" 
						placeholder="<?php esc_attr_e( 'كلمة المرور الجديدة', 'loo2' ); ?>"
					/>
					<input 
						type="password" 
						class="w-full bg-[#1a1a1a] border border-[#333333] rounded-lg px-4 py-3 text-white focus:outline-none focus:ring-1 focus:ring-mint-green focus:border-mint-green transition-all" 
						name="password_2" 
						id="password_2" 
						autocomplete="off" 
						placeholder="<?php esc_attr_e( 'تأكيد كلمة المرور الجديدة', 'loo2' ); ?>"
					/>
				</div>
				<button type="submit" class="bg-[#2A2A2A] hover:bg-[#333] text-white px-8 py-3 rounded-full font-bold text-sm transition-colors border border-white/5 whitespace-nowrap h-[46px] self-end">
					<?php esc_html_e( 'إعادة تعيين كلمة المرور', 'loo2' ); ?>
				</button>
			</div>
		</div>

		<?php do_action( 'woocommerce_edit_account_form' ); ?>

		<div class="mt-8 pt-6 border-t border-white/5">
			<?php wp_nonce_field( 'save_account_details', 'save-account-details-nonce' ); ?>
			<button type="submit" class="w-full sm:w-auto bg-mint-green hover:bg-mint-green-hover text-driffle-black font-bold px-8 py-3 rounded-lg transition-colors" name="save_account_details" value="<?php esc_attr_e( 'حفظ التغييرات', 'loo2' ); ?>">
				<?php esc_html_e( 'حفظ التغييرات', 'loo2' ); ?>
			</button>
		</div>

		<?php do_action( 'woocommerce_edit_account_form_end' ); ?>

	</form>

</div>
