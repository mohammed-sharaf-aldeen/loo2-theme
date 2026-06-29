<?php
/**
 * Newsletter Section (Homepage)
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<section class="w-full bg-cloud-white dark:bg-driffle-layer py-16 transition-colors duration-300">
	<div class="container-loo2">
		
		<!-- Newsletter Signup -->
		<div class="bg-gradient-to-br from-subscribe-blue to-blue-600 rounded-3xl p-12 text-center text-white mb-12 shadow-2xl">
			<h2 class="text-3xl md:text-4xl font-black mb-4"><?php esc_html_e( 'اشترك في النشرة الإخبارية', 'loo2' ); ?></h2>
			<p class="text-lg mb-8 opacity-90"><?php esc_html_e( 'احصل على أحدث العروض والأخبار مباشرة في بريدك الإلكتروني', 'loo2' ); ?></p>
			
			<form id="loo2-newsletter-form" class="max-w-xl mx-auto flex gap-3" method="post" action="<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>">
				<input type="hidden" name="action" value="loo2_newsletter_subscribe">
				<?php wp_nonce_field( 'loo2_newsletter', 'loo2_newsletter_nonce' ); ?>
				
				<input 
					type="email" 
					name="email" 
					id="loo2-newsletter-email"
					class="input-newsletter flex-1" 
					placeholder="<?php esc_attr_e( 'أدخل بريدك الإلكتروني', 'loo2' ); ?>"
					required
				/>
				<button type="submit" id="loo2-newsletter-submit" class="bg-driffle-black hover:bg-driffle-card text-white px-8 py-3.5 rounded-lg font-bold transition-all shadow-lg hover:shadow-xl">
					<?php esc_html_e( 'اشترك', 'loo2' ); ?>
				</button>
			</form>
			
			<!-- Newsletter Response Message Container -->
			<div id="loo2-newsletter-response" class="max-w-xl mx-auto mt-4 text-sm font-bold hidden p-3 rounded-lg" style="display: none;"></div>
			
			<script>
			document.addEventListener('DOMContentLoaded', function() {
				const form = document.getElementById('loo2-newsletter-form');
				const responseContainer = document.getElementById('loo2-newsletter-response');
				const submitBtn = document.getElementById('loo2-newsletter-submit');
				const emailInput = document.getElementById('loo2-newsletter-email');

				if(form) {
					form.addEventListener('submit', function(e) {
						e.preventDefault();
						
						// Basic client side validation
						if(!emailInput.value) return;

						// Disable button and show loading state
						const originalBtnText = submitBtn.innerHTML;
						submitBtn.disabled = true;
						submitBtn.innerHTML = '<?php esc_html_e( 'جاري الاشتراك...', 'loo2' ); ?>';
						submitBtn.style.opacity = '0.7';
						
						responseContainer.style.display = 'none';
						responseContainer.className = 'max-w-xl mx-auto mt-4 text-sm font-bold p-3 rounded-lg'; // Reset classes

						const formData = new FormData(form);
						// Important: action must be what we registered in wp_ajax_
						formData.set('action', 'loo2_newsletter_subscribe'); 
						// Required for our custom handler logic in inc/newsletter.php
						formData.set('nonce', document.getElementById('loo2_newsletter_nonce').value);

						fetch('<?php echo esc_url( admin_url( 'admin-ajax.php' ) ); ?>', {
							method: 'POST',
							body: formData
						})
						.then(response => response.json())
						.then(data => {
							responseContainer.style.display = 'block';
							
							if (data.success) {
								responseContainer.classList.add('bg-green-100', 'text-green-800', 'border', 'border-green-300');
								responseContainer.innerHTML = data.data.message;
								emailInput.value = ''; // Clear form on success
							} else {
								responseContainer.classList.add('bg-red-100', 'text-red-800', 'border', 'border-red-300');
								responseContainer.innerHTML = data.data.message || '<?php esc_html_e( 'حدث خطأ، يرجى المحاولة لاحقاً', 'loo2' ); ?>';
							}
						})
						.catch(error => {
							console.error('Error:', error);
							responseContainer.style.display = 'block';
							responseContainer.classList.add('bg-red-100', 'text-red-800', 'border', 'border-red-300');
							responseContainer.innerHTML = '<?php esc_html_e( 'حدث خطأ في الاتصال، يرجى المحاولة لاحقاً', 'loo2' ); ?>';
						})
						.finally(() => {
							// Re-enable button
							submitBtn.disabled = false;
							submitBtn.innerHTML = originalBtnText;
							submitBtn.style.opacity = '1';
						});
					});
				}
			});
			</script>
		</div>
		

		
	</div>
</section>
