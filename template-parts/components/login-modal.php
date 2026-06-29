<?php
/**
 * Login/Registration Modal Component
 * Forced Centering + Email Registration
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get WooCommerce URLs
$login_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_login_url();
$register_url = function_exists( 'wc_get_page_permalink' ) ? wc_get_page_permalink( 'myaccount' ) : wp_registration_url();
$lost_password_url = function_exists( 'wc_lostpassword_url' ) ? wc_lostpassword_url() : wp_lostpassword_url();

// Check if Nextend Social Login is available
$has_nsl = function_exists( 'loo2_is_nsl_active' ) && loo2_is_nsl_active();
?>

<!-- Login Modal Overlay & Container -->
<!-- Using separate container for overlay to separate z-index context -->
<div 
	x-show="loginModalOpen" 
	style="display: none; position: fixed; top: 0; left: 0; width: 100vw; height: 100vh; z-index: 999999;"
>
	<!-- Backdrop -->
	<div 
		@click="loginModalOpen = false"
		x-transition:enter="transition ease-out duration-200"
		x-transition:enter-start="opacity-0"
		x-transition:enter-end="opacity-100"
		x-transition:leave="transition ease-in duration-150"
		x-transition:leave-start="opacity-100"
		x-transition:leave-end="opacity-0"
		style="position: absolute; top: 0; left: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.8); backdrop-filter: blur(2px);"
	></div>

	<!-- Modal Box - Absolute Centering -->
	<div 
		@click.stop
		x-transition:enter="transition ease-out duration-200"
		x-transition:enter-start="opacity-0 scale-95"
		x-transition:enter-end="opacity-100 scale-100"
		x-transition:leave="transition ease-in duration-150"
		x-transition:leave-start="opacity-100 scale-100"
		x-transition:leave-end="opacity-0 scale-95"
		style="position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); width: 90%; max-width: 400px; background-color: #1e1e1e; border-radius: 12px; box-shadow: 0 25px 50px -12px rgba(0,0,0,0.5); overflow: hidden; z-index: 1000000; direction: rtl;"
	>
		
		<!-- ==================== LOGIN VIEW ==================== -->
		<div x-show="loginView === 'login'">
			
			<!-- Header -->
			<div style="display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); background-color: #212121;">
				<span style="color: #fff; font-size: 16px; font-weight: 700;">تسجيل الدخول</span>
				<button @click="loginModalOpen = false" style="background: none; border: none; color: #9ca3af; cursor: pointer; padding: 4px; display: flex; align-items: center; justify-content: center;">
					<svg xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
						<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
					</svg>
				</button>
			</div>

			<!-- Content -->
			<div style="padding: 24px;">
				
				<!-- Social Login Buttons (Nextend Social Login) -->
				<?php if ( $has_nsl ) : ?>
					<div class="loo2-nsl-modal-buttons" style="margin-bottom: 20px;">
						<?php echo do_shortcode( '[nextend_social_login]' ); ?>
					</div>
				<?php endif; ?>

				<!-- OR Divider -->
				<div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
					<div style="flex: 1; height: 1px; background-color: rgba(255,255,255,0.1);"></div>
					<span style="color: #6b7280; font-size: 12px;">أو</span>
					<div style="flex: 1; height: 1px; background-color: rgba(255,255,255,0.1);"></div>
				</div>

				<!-- Login Form -->
				<form action="<?php echo esc_url( $login_url ); ?>" method="post">
					<!-- Email -->
					<input 
						type="email" 
						name="username" 
						placeholder="أدخل البريد الإلكتروني"
						autocomplete="email"
						required
						style="width: 100%; height: 46px; padding: 0 16px; margin-bottom: 12px; background-color: #2a2a2a; border: 1px solid transparent; border-radius: 8px; color: #fff; font-size: 14px; outline: none; box-sizing: border-box;"
						onfocus="this.style.borderColor='rgba(0,255,163,0.5)'"
						onblur="this.style.borderColor='transparent'"
					/>

					<!-- Password -->
					<input 
						type="password" 
						name="password" 
						placeholder="أدخل كلمة المرور"
						autocomplete="current-password"
						required
						style="width: 100%; height: 46px; padding: 0 16px; margin-bottom: 20px; background-color: #2a2a2a; border: 1px solid transparent; border-radius: 8px; color: #fff; font-size: 14px; outline: none; box-sizing: border-box;"
						onfocus="this.style.borderColor='rgba(0,255,163,0.5)'"
						onblur="this.style.borderColor='transparent'"
					/>

					<?php wp_nonce_field( 'woocommerce-login', 'woocommerce-login-nonce' ); ?>
					<input type="hidden" name="login" value="1" />

					<!-- Login Button -->
					<button 
						type="submit" 
						style="width: 100%; height: 46px; background-color: #00ffa3; border: none; border-radius: 8px; color: #000; font-size: 15px; font-weight: 700; cursor: pointer; transition: background 0.2s;"
						onmouseover="this.style.backgroundColor='#00e692'"
						onmouseout="this.style.backgroundColor='#00ffa3'"
					>
						تسجيل الدخول
					</button>
				</form>

				<!-- Forgot Password -->
				<button 
					@click="switchLoginView('forgot')" 
					type="button"
					style="display: block; width: 100%; text-align: center; background: none; border: none; color: #00ffa3; font-size: 13px; margin-top: 20px; cursor: pointer;"
				>
					نسيت كلمة المرور؟
				</button>

				<!-- Create Account Button -->
				<button 
					@click="switchLoginView('register')" 
					style="width: 100%; height: 46px; margin-top: 20px; background-color: #2a2a2a; border: 1px solid rgba(255,255,255,0.1); border-radius: 8px; color: #fff; font-size: 14px; font-weight: 600; cursor: pointer; transition: background 0.2s;"
					onmouseover="this.style.backgroundColor='#333'"
					onmouseout="this.style.backgroundColor='#2a2a2a'"
				>
					إنشاء حساب جديد
				</button>
			</div>
		</div>

		<!-- ==================== REGISTER VIEW ==================== -->
		<div x-show="loginView === 'register'" style="display: none;">
			
			<!-- Header -->
			<div style="display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); background-color: #212121;">
				<span style="color: #fff; font-size: 16px; font-weight: 600;">إنشاء حساب جديد</span>
				<button @click="loginModalOpen = false" style="background: none; border: none; color: #9ca3af; cursor: pointer; padding: 4px; display: flex; align-items: center; justify-content: center;">
					<svg xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
						<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
					</svg>
				</button>
			</div>

			<!-- Content -->
			<div style="padding: 24px;">
				
				<!-- Registration Form -->
				<form action="<?php echo esc_url( $register_url ); ?>" method="post">
					
					<!-- Email -->
					<input 
						type="email" 
						name="email" 
						placeholder="البريد الإلكتروني"
						autocomplete="email"
						required
						style="width: 100%; height: 46px; padding: 0 16px; margin-bottom: 12px; background-color: #2a2a2a; border: 1px solid transparent; border-radius: 8px; color: #fff; font-size: 14px; outline: none; box-sizing: border-box;"
						onfocus="this.style.borderColor='rgba(0,255,163,0.5)'"
						onblur="this.style.borderColor='transparent'"
					/>

					<!-- Password -->
					<input 
						type="password" 
						name="password" 
						placeholder="كلمة المرور"
						autocomplete="new-password"
						required
						style="width: 100%; height: 46px; padding: 0 16px; margin-bottom: 12px; background-color: #2a2a2a; border: 1px solid transparent; border-radius: 8px; color: #fff; font-size: 14px; outline: none; box-sizing: border-box;"
						onfocus="this.style.borderColor='rgba(0,255,163,0.5)'"
						onblur="this.style.borderColor='transparent'"
					/>

					<?php wp_nonce_field( 'woocommerce-register', 'woocommerce-register-nonce' ); ?>
					<input type="hidden" name="register" value="1" />

					<!-- Register Button -->
					<button 
						type="submit" 
						style="width: 100%; height: 46px; background-color: #00ffa3; border: none; border-radius: 8px; color: #000; font-size: 15px; font-weight: 700; cursor: pointer; transition: background 0.2s;"
						onmouseover="this.style.backgroundColor='#00e692'"
						onmouseout="this.style.backgroundColor='#00ffa3'"
					>
						إنشاء الحساب
					</button>
				</form>

				<!-- Terms -->
				<p style="color: #9ca3af; font-size: 12px; text-align: center; margin-top: 16px; line-height: 1.6;">
					بإنشاء حساب، فإنك توافق على 
					<a href="<?php echo esc_url( home_url( '/terms/' ) ); ?>" style="color: #00ffa3; text-decoration: none;">الشروط والأحكام</a>
					و
					<a href="<?php echo esc_url( home_url( '/privacy/' ) ); ?>" style="color: #00ffa3; text-decoration: none;">سياسة الخصوصية</a>
				</p>

				<!-- Separator -->
				<div style="height: 1px; background-color: rgba(255,255,255,0.1); margin: 20px 0;"></div>

				<!-- Already have account -->
				<p style="text-align: center; color: #9ca3af; font-size: 14px; margin: 0;">
					لديك حساب؟ 
					<button @click="switchLoginView('login')" type="button" style="background: none; border: none; color: #00ffa3; font-weight: 600; cursor: pointer; font-size: 14px;">
						تسجيل الدخول
					</button>
				</p>
			</div>
		</div>

		<!-- ==================== FORGOT PASSWORD VIEW ==================== -->
		<div x-show="loginView === 'forgot'" style="display: none;">
			
			<!-- Header -->
			<div style="display: flex; align-items: center; justify-content: space-between; padding: 16px 20px; border-bottom: 1px solid rgba(255,255,255,0.1); background-color: #212121;">
				<span style="color: #fff; font-size: 16px; font-weight: 700;">استعادة كلمة المرور</span>
				<button @click="loginModalOpen = false" style="background: none; border: none; color: #9ca3af; cursor: pointer; padding: 4px; display: flex; align-items: center; justify-content: center;">
					<svg xmlns="http://www.w3.org/2000/svg" style="width: 20px; height: 20px;" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
						<path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
					</svg>
				</button>
			</div>

			<!-- Content -->
			<div style="padding: 24px;">
				
				<!-- Description -->
				<p style="color: #9ca3af; font-size: 14px; text-align: center; margin-bottom: 24px; line-height: 1.6;">
					أدخل بريدك الإلكتروني وسنرسل لك رابطاً لإعادة تعيين كلمة المرور
				</p>
				
				<!-- Forgot Password Form -->
				<form action="<?php echo esc_url( $lost_password_url ); ?>" method="post">
					
					<!-- Email -->
					<input 
						type="email" 
						name="user_login" 
						placeholder="أدخل البريد الإلكتروني"
						autocomplete="email"
						required
						style="width: 100%; height: 46px; padding: 0 16px; margin-bottom: 16px; background-color: #2a2a2a; border: 1px solid transparent; border-radius: 8px; color: #fff; font-size: 14px; outline: none; box-sizing: border-box;"
						onfocus="this.style.borderColor='rgba(0,255,163,0.5)'"
						onblur="this.style.borderColor='transparent'"
					/>

					<?php wp_nonce_field( 'lost_password', 'woocommerce-lost-password-nonce' ); ?>

					<!-- Submit Button -->
					<button 
						type="submit" 
						name="wc_reset_password"
						value="true"
						style="width: 100%; height: 46px; background-color: #00ffa3; border: none; border-radius: 8px; color: #000; font-size: 15px; font-weight: 700; cursor: pointer; transition: background 0.2s;"
						onmouseover="this.style.backgroundColor='#00e692'"
						onmouseout="this.style.backgroundColor='#00ffa3'"
					>
						إرسال رابط الاستعادة
					</button>
				</form>

				<!-- Separator -->
				<div style="height: 1px; background-color: rgba(255,255,255,0.1); margin: 24px 0;"></div>

				<!-- Back to Login -->
				<p style="text-align: center; color: #9ca3af; font-size: 14px; margin: 0;">
					تذكرت كلمة المرور؟ 
					<button @click="switchLoginView('login')" type="button" style="background: none; border: none; color: #00ffa3; font-weight: 600; cursor: pointer; font-size: 14px;">
						تسجيل الدخول
					</button>
				</p>
			</div>
		</div>

	</div>
</div>
