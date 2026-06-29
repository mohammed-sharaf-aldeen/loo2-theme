<?php
/**
 * Template Name: About Us (من نحن)
 *
 * A beautifully designed custom template for the About Us page.
 *
 * @package loo2
 */

get_header();
?>

<section id="primary" class="site-main py-12 md:py-20 overflow-hidden min-h-screen flex flex-col justify-center">
    <main id="main">

        <!-- Hero Section -->
        <div class="container mx-auto px-4 max-w-5xl relative mb-12">
            <!-- Decorative Glow -->
            <div class="absolute top-0 right-1/4 w-64 h-64 bg-mint-green/10 rounded-full blur-[100px] -z-10 pointer-events-none"></div>
            <div class="absolute bottom-0 left-1/4 w-80 h-80 bg-subscribe-blue/10 rounded-full blur-[100px] -z-10 pointer-events-none"></div>

            <div class="text-center max-w-4xl mx-auto z-10">
                <div class="inline-flex items-center justify-center space-x-2 space-x-reverse bg-driffle-card dark:bg-driffle-card/50 border border-light-gray/20 rounded-full px-4 py-2 mb-6 shadow-sm">
                    <span class="text-xl">👋</span>
                    <span class="text-sm md:text-base font-bold text-driffle-black dark:text-white font-onest">من نحن</span>
                </div>
                
                <h1 class="text-4xl md:text-5xl lg:text-6xl font-bold mb-8 font-onest text-driffle-black dark:text-white leading-tight">
                    <span class="text-mint-green">Loo2</span> متجر رقمي سعودي
                </h1>
                
                <p class="text-lg md:text-2xl text-light-gray dark:text-light-gray/90 leading-relaxed font-medium mb-12 bg-driffle-surface dark:bg-driffle-layer p-6 md:p-8 rounded-3xl shadow-card border border-white/5">
                    مسجل رسميًا في المملكة، بإدارة كادر سعودي مهتم بعالم الألعاب والتقنية.
                </p>
            </div>
        </div>

        <!-- Features Grid -->
        <div class="container mx-auto px-4 max-w-5xl mb-16">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 md:gap-8">
                
                <!-- Feature 1 -->
                <div class="bg-driffle-surface dark:bg-driffle-layer p-8 rounded-3xl border border-white/5 hover:-translate-y-2 transition-transform duration-400 group shadow-card flex flex-col items-start text-right">
                    <div class="w-14 h-14 rounded-2xl bg-xbox-green/10 text-xbox-green text-3xl flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform duration-400">
                        ⚡
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-driffle-black dark:text-white mb-4 font-onest">سرعة وتنوع</h3>
                    <p class="text-light-gray text-base md:text-lg leading-relaxed">
                        نوفر ألعاب، بطاقات رقمية، اشتراكات وبرمجيات بأسعار منافسة وتسليم فوري بعد الدفع مباشرة، بدون تعقيد وبدون انتظار.
                    </p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-driffle-surface dark:bg-driffle-layer p-8 rounded-3xl border border-white/5 hover:-translate-y-2 transition-transform duration-400 group shadow-card flex flex-col items-start text-right">
                    <div class="w-14 h-14 rounded-2xl bg-subscribe-blue/10 text-subscribe-blue text-3xl flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform duration-400">
                        🛡️
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-driffle-black dark:text-white mb-4 font-onest">موثوقية وأمان</h3>
                    <p class="text-light-gray text-base md:text-lg leading-relaxed">
                        نعتمد على نظام تقني يضمن تنفيذ الطلبات بدقة وسرعة، مع التزام كامل بأنظمة التجارة الإلكترونية وحماية بيانات العملاء.
                    </p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-driffle-surface dark:bg-driffle-layer p-8 rounded-3xl border border-white/5 hover:-translate-y-2 transition-transform duration-400 group shadow-card flex flex-col items-start text-right">
                    <div class="w-14 h-14 rounded-2xl bg-ps-blue/10 text-ps-blue text-3xl flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform duration-400">
                        💳
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-driffle-black dark:text-white mb-4 font-onest">طرق دفع محلية</h3>
                    <p class="text-light-gray text-base md:text-lg leading-relaxed">
                        نوفر وسائل دفع سعودية موثوقة مثل مدى، Visa، STC Pay، و Apple Pay لتسهيل تجربتك.
                    </p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gradient-to-br from-mint-green/10 to-transparent dark:from-mint-green/5 dark:to-driffle-layer p-8 rounded-3xl border border-mint-green/20 hover:-translate-y-2 transition-transform duration-400 group shadow-card flex flex-col items-start text-right">
                    <div class="w-14 h-14 rounded-2xl bg-mint-green/20 text-mint-green text-3xl flex items-center justify-center mb-6 transform group-hover:scale-110 transition-transform duration-400">
                        🎯
                    </div>
                    <h3 class="text-xl md:text-2xl font-bold text-driffle-black dark:text-white mb-4 font-onest">رؤيتنا</h3>
                    <p class="text-light-gray text-base md:text-lg leading-relaxed">
                        هدفنا أن نكون خيارك الرقمي الموثوق في المملكة العربية السعودية ودول الخليج، من خلال تقديم خدمة استثنائية.
                    </p>
                </div>

            </div>
        </div>

    </main><!-- #main -->
</section><!-- #primary -->

<?php
get_footer();
