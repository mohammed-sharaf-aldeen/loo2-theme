<?php
/**
 * Mobile Product Bar (Sticky Bottom)
 *
 * @package loo2
 */

global $product;

if ( ! $product ) {
    return;
}

?>

<div class="fixed bottom-0 left-0 w-full bg-[#161616] border-t border-white/10 z-50 p-4 md:hidden pb-safe shadow-2xl">
    <div class="flex flex-col gap-3">
        
        <!-- Price Box -->
        <div class="bg-driffle-card border border-white/5 rounded-xl p-3 flex items-center justify-between">
            <span class="text-gray-400 text-sm font-medium"><?php esc_html_e( 'السعر الإجمالي:', 'loo2' ); ?></span>
            <div class="font-bold text-lg text-white">
                <?php echo $product->get_price_html(); ?>
            </div>
        </div>

        <!-- Buy Button -->
        <button 
            type="button" 
            id="mobile-sticky-add-to-cart"
            style="background: radial-gradient(100% 100% at 0% 0%, #00e177 0%, #107c6b 68.08%);" 
            class="buy-now-btn w-full hover:opacity-90 text-white font-bold py-3.5 px-4 rounded-xl flex items-center justify-center gap-2 transition-all transform active:scale-[0.98] shadow-lg shadow-green-500/20"
        >
            <span class="material-symbols-outlined text-lg">shopping_bag</span>
            <span class="text-sm font-bold"><?php esc_html_e( 'إضافة للسلة', 'loo2' ); ?></span>
        </button>

    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const mobileBtn = document.getElementById('mobile-sticky-add-to-cart');
    const mainForm = document.querySelector('form.cart');
    const mainBtn = document.querySelector('.single_add_to_cart_button');

    if (mobileBtn && mainBtn) {
        mobileBtn.addEventListener('click', function(e) {
            e.preventDefault();
            // Trigger click on the main button
            mainBtn.click();
            
            // Optional: Scroll to form if it's invalid or variable product options missing
            if (mainBtn.disabled || mainForm.checkValidity() === false) {
                 mainForm.scrollIntoView({ behavior: 'smooth' });
            }
        });
    }
});
</script>
