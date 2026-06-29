<?php
/**
 * Template part for displaying the footer content
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<footer id="colophon" class="bg-footer-bg text-white border-t border-white/5 font-sans transition-colors duration-300 relative overflow-hidden">
	
	<!-- Top Accent Line -->
	<div class="absolute top-0 left-0 w-full h-[2px] bg-gradient-to-r from-transparent via-mint-green/50 to-transparent"></div>

	<!-- Trust Badges Bar (Minimal & Clean) -->
	<div class="border-b border-white/5 bg-white/[0.02]">
		<div class="container-loo2 py-6">
			<div class="grid grid-cols-2 lg:grid-cols-4 gap-4 text-center">
				<div class="flex flex-col items-center justify-center p-3 rounded-2xl hover:bg-white/5 transition-colors group">
					<div class="w-12 h-12 rounded-full bg-mint-green/10 text-mint-green flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
						<i class="fa-solid fa-bolt text-lg"></i>
					</div>
					<h4 class="font-bold text-sm text-white mb-1">تسليم فوري</h4>
					<p class="text-xs text-gray-400">استلام طلبك في لحظات</p>
				</div>
				<div class="flex flex-col items-center justify-center p-3 rounded-2xl hover:bg-white/5 transition-colors group">
					<div class="w-12 h-12 rounded-full bg-subscribe-blue/10 text-subscribe-blue flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
						<i class="fa-solid fa-star text-lg"></i>
					</div>
					<h4 class="font-bold text-sm text-white mb-1">متجر سعودي</h4>
					<p class="text-xs text-gray-400">مسجل وموثق رسمياً</p>
				</div>
				<div class="flex flex-col items-center justify-center p-3 rounded-2xl hover:bg-white/5 transition-colors group">
					<div class="w-12 h-12 rounded-full bg-ps-blue/10 text-ps-blue flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
						<i class="fa-solid fa-shield-halved text-lg"></i>
					</div>
					<h4 class="font-bold text-sm text-white mb-1">دفع آمن</h4>
					<p class="text-xs text-gray-400">بوابات دفع موثوقة 100%</p>
				</div>
				<div class="flex flex-col items-center justify-center p-3 rounded-2xl hover:bg-white/5 transition-colors group">
					<div class="w-12 h-12 rounded-full bg-accent-red/10 text-accent-red flex items-center justify-center mb-3 group-hover:scale-110 transition-transform">
						<i class="fa-solid fa-arrow-rotate-left text-lg"></i>
					</div>
					<h4 class="font-bold text-sm text-white mb-1">ضمان استرجاع</h4>
					<p class="text-xs text-gray-400">حقوقك محفوظة دائماً</p>
				</div>
			</div>
		</div>
	</div>

	<!-- Main Footer Content (3 Balanced Columns) -->
	<div class="container-loo2 py-16">
		<div class="grid grid-cols-1 md:grid-cols-3 gap-12 lg:gap-20">
			
			<!-- Column 1: About & Support -->
			<div class="space-y-6">
				<div class="flex items-center gap-3 mb-6">
					<?php if ( has_custom_logo() ) : ?>
						<?php the_custom_logo(); ?>
					<?php else : ?>
						<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block transition-opacity hover:opacity-90">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo_full.webp' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-10 w-auto">
						</a>
					<?php endif; ?>
				</div>
				<p class="text-sm text-gray-400 leading-relaxed">
					وجهتك الرقمية الأولى في السعودية. نوفر لك أحدث الألعاب، البطاقات الرقمية، والبرمجيات بأفضل الأسعار وبخدمة عملاء على مدار الساعة.
				</p>
				<div class="space-y-3 pt-4 border-t border-white/5">
					<a href="https://wa.me/966553479994" target="_blank" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors group">
						<div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-mint-green/20 group-hover:text-mint-green transition-colors">
							<i class="fa-brands fa-whatsapp text-sm"></i>
						</div>
						<span class="text-sm font-medium" dir="ltr">055 347 9994</span>
					</a>
					<a href="mailto:info@loo2.com" class="flex items-center gap-3 text-gray-400 hover:text-white transition-colors group">
						<div class="w-8 h-8 rounded-full bg-white/5 flex items-center justify-center group-hover:bg-subscribe-blue/20 group-hover:text-subscribe-blue transition-colors">
							<i class="fa-solid fa-envelope text-sm"></i>
						</div>
						<span class="text-sm font-medium">info@loo2.com</span>
					</a>
				</div>
			</div>

			<!-- Column 2: Quick Links -->
			<div class="space-y-6">
				<h3 class="font-bold text-white text-lg relative inline-block">
					روابط هامة
					<span class="absolute -bottom-2 right-0 w-1/2 h-0.5 bg-mint-green rounded-full"></span>
				</h3>
				<ul class="space-y-3 text-sm font-medium">
					<li><a class="text-gray-400 hover:text-mint-green transition-colors flex items-center gap-2 group" href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>"><i class="fa-solid fa-angle-left text-xs opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all text-mint-green"></i> <?php esc_html_e( 'تصفح المتجر', 'loo2' ); ?></a></li>
					<li><a class="text-gray-400 hover:text-mint-green transition-colors flex items-center gap-2 group" href="/aboutloo2/"><i class="fa-solid fa-angle-left text-xs opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all text-mint-green"></i> <?php esc_html_e( 'من نحن', 'loo2' ); ?></a></li>
					<li><a class="text-gray-400 hover:text-mint-green transition-colors flex items-center gap-2 group" href="https://loo2.com/%d8%b3%d9%8a%d8%a7%d8%b3%d8%a9-%d8%a7%d9%84%d8%ae%d8%b5%d9%88%d8%b5%d9%8a%d8%a9/"><i class="fa-solid fa-angle-left text-xs opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all text-mint-green"></i> <?php esc_html_e( 'سياسة الخصوصية', 'loo2' ); ?></a></li>
					<li><a class="text-gray-400 hover:text-mint-green transition-colors flex items-center gap-2 group" href="https://loo2.com/%d8%a7%d9%84%d8%b4%d8%b1%d9%88%d8%b7-%d9%88%d8%a7%d9%84%d8%a3%d8%ad%d9%83%d8%a7%d9%85/"><i class="fa-solid fa-angle-left text-xs opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all text-mint-green"></i> <?php esc_html_e( 'الشروط والأحكام', 'loo2' ); ?></a></li>
					<li><a class="text-gray-400 hover:text-mint-green transition-colors flex items-center gap-2 group" href="https://loo2.com/%d8%b3%d9%8a%d8%a7%d8%b3%d8%a9-%d8%a7%d9%84%d8%a7%d8%b3%d8%aa%d8%b1%d8%ac%d8%a7%d8%b9-%d9%88%d8%a7%d9%84%d8%a7%d8%b3%d8%aa%d8%a8%d8%af%d8%a7%d9%84/"><i class="fa-solid fa-angle-left text-xs opacity-0 -translate-x-2 group-hover:opacity-100 group-hover:translate-x-0 transition-all text-mint-green"></i> <?php esc_html_e( 'الاسترجاع والاستبدال', 'loo2' ); ?></a></li>
				</ul>
			</div>

			<!-- Column 3: Payment & Social -->
			<div class="space-y-8">
				
				<!-- Payment Horizontal -->
				<div class="space-y-4">
					<h3 class="font-bold text-white text-lg"><?php esc_html_e( 'طرق الدفع', 'loo2' ); ?></h3>
					<div class="flex flex-wrap gap-2">
						<div class="bg-white w-14 h-9 rounded-lg border border-white/10 hover:shadow-lg hover:shadow-white/10 transition-all flex items-center justify-center p-1.5 shadow-sm">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/pay/visa_mobile_19bcc4551a.svg' ); ?>" alt="Visa" class="h-full w-auto">
						</div>
						<div class="bg-white w-14 h-9 rounded-lg border border-white/10 hover:shadow-lg hover:shadow-white/10 transition-all flex items-center justify-center p-1.5 shadow-sm">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/pay/mastercard_mobile_dd551d3fd7.svg' ); ?>" alt="Mastercard" class="h-full w-auto">
						</div>
						<div class="bg-white w-14 h-9 rounded-lg border border-white/10 hover:shadow-lg hover:shadow-white/10 transition-all flex items-center justify-center p-1.5 shadow-sm">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/pay/amex_mobile_77b42d3637.svg' ); ?>" alt="Amex" class="h-full w-auto">
						</div>
						<div class="bg-white w-14 h-9 rounded-lg border border-white/10 hover:shadow-lg hover:shadow-white/10 transition-all flex items-center justify-center p-1.5 shadow-sm">
							<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/pay/pay_mobile_7fbf78bb94.svg' ); ?>" alt="Apple Pay" class="h-full w-auto">
						</div>
					</div>
				</div>

				<!-- Social Horizontal -->
				<div class="space-y-4">
					<h3 class="font-bold text-white text-lg"><?php esc_html_e( 'تابعنا', 'loo2' ); ?></h3>
					<div class="flex flex-wrap gap-3">
						<a href="https://www.instagram.com/loo2ksa/" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:bg-[#E1306C] hover:text-white transition-all transform hover:-translate-y-1 hover:shadow-lg hover:shadow-[#E1306C]/30" title="إنستقرام">
							<i class="fa-brands fa-instagram text-lg"></i>
						</a>
						<a href="https://www.tiktok.com/@loo2.com?_r=1" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:bg-black hover:text-white transition-all transform hover:-translate-y-1 hover:shadow-lg hover:shadow-black/30" title="تيك توك">
							<i class="fa-brands fa-tiktok text-lg"></i>
						</a>
						<a href="https://twitter.com/loo2com" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:bg-black hover:text-white transition-all transform hover:-translate-y-1 hover:shadow-lg hover:shadow-black/30" title="إكس (تويتر)">
							<i class="fa-brands fa-x-twitter text-lg"></i>
						</a>
						<a href="https://snapchat.com/add/Loo2.com" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:bg-[#FFFC00] hover:text-black transition-all transform hover:-translate-y-1 hover:shadow-lg hover:shadow-[#FFFC00]/30" title="سناب شات">
							<i class="fa-brands fa-snapchat text-lg"></i>
						</a>
						<a href="https://discord.gg/loo2.com" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:bg-[#5865F2] hover:text-white transition-all transform hover:-translate-y-1 hover:shadow-lg hover:shadow-[#5865F2]/30" title="ديسكورد">
							<i class="fa-brands fa-discord text-lg"></i>
						</a>
						<a href="https://www.facebook.com/profile.php?id=61585270666751" target="_blank" class="w-10 h-10 rounded-full bg-white/5 flex items-center justify-center text-gray-400 hover:bg-[#1877F2] hover:text-white transition-all transform hover:-translate-y-1 hover:shadow-lg hover:shadow-[#1877F2]/30" title="فيسبوك">
							<i class="fa-brands fa-facebook-f text-lg"></i>
						</a>
					</div>
				</div>

			</div>
		</div>
	</div>

	<!-- Bottom Bar (Clean & Refined) -->
	<div class="border-t border-white/5 py-6 mt-4">
		<div class="container-loo2 flex flex-col md:flex-row items-center justify-between gap-4">
			
			<div class="text-sm text-gray-500 flex flex-col items-center md:items-start gap-1">
				<a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="inline-block transition-opacity hover:opacity-90 mb-2">
					<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/logo_full.webp' ); ?>" alt="<?php bloginfo( 'name' ); ?>" class="h-6 w-auto opacity-70 hover:opacity-100 transition-opacity">
				</a>
				<span>
					<?php
					printf(
						/* translators: %1$s: Current year, %2$s: Site name */
						esc_html__( '© %1$s %2$s. جميع الحقوق محفوظة.', 'loo2' ),
						esc_html( gmdate( 'Y' ) ),
						esc_html( get_bloginfo( 'name' ) )
					);
					?>
				</span>
			</div>

			<div class="flex items-center justify-center my-4 md:my-0 order-2 md:order-none">
				<img src="<?php echo esc_url( get_template_directory_uri() . '/assets/img/SBCSVG.svg' ); ?>" alt="Saudi Business Center" class="h-24 w-auto opacity-90 hover:opacity-100 transition-opacity">
			</div>

			<div class="flex items-center gap-2 text-sm text-gray-400 bg-white/5 px-4 py-2 rounded-full font-medium shadow-inner border border-white/5 order-3 md:order-none">
				<span>صُنع في المملكة العربية السعودية</span>
				<span class="text-xl leading-none">🇸🇦</span>
			</div>

		</div>
	</div>

</footer><!-- #colophon -->

<style>
/* Prevent mobile bottom nav from covering footer */
@media (max-width: 768px) {
	#colophon {
		padding-bottom: 80px !important;
	}
}
</style>
