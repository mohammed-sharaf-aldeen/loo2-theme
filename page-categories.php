<?php
/**
 * Template Name: Mobile Categories
 *
 * @package loo2
 */

get_header(); ?>

<!-- Desktop hidden, Mobile only page basically (but let's allow desktop too just in case) -->
<div class="container-loo2 py-8 min-h-[60vh]">
    <h1 class="text-2xl font-black text-pure-white mb-6 pr-4 border-r-4 border-mint-green"><?php esc_html_e('التصنيفات', 'loo2'); ?></h1>
    
    <div class="space-y-4" x-data="{ expanded: 'games' }">
        
        <!-- الألعاب -->
        <div class="bg-[#1a1a1a] rounded-xl border border-white/10 overflow-hidden">
            <button @click="expanded = expanded === 'games' ? null : 'games'" class="w-full flex items-center justify-between p-4 text-white hover:bg-white/5 transition-colors">
                <span class="font-bold text-[16px]"><?php esc_html_e( 'الألعاب', 'loo2' ); ?></span>
                <span class="material-symbols-outlined transition-transform duration-300" :class="expanded === 'games' ? 'rotate-180 text-mint-green' : ''">expand_more</span>
            </button>
            <div x-show="expanded === 'games'" class="px-4 pb-5 border-t border-white/5" style="display: none;">
                <div class="space-y-6 pt-5">
                    
                    <div>
                        <h3 class="text-mint-green text-[13px] font-black uppercase mb-3 tracking-wider"><?php esc_html_e('منصات الألعاب', 'loo2'); ?></h3>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url( home_url( '/shop/_plat-steam/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 flex items-center gap-2 active:scale-95 transition-transform"><i class="fa-brands fa-steam"></i> Steam</a>
                            <a href="<?php echo esc_url( home_url( '/shop/_plat-xbox-live/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 flex items-center gap-2 active:scale-95 transition-transform"><i class="fa-brands fa-xbox"></i> Xbox</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/nintendo/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 flex items-center gap-2 active:scale-95 transition-transform">Nintendo</a>
                            <a href="<?php echo esc_url( home_url( '/shop/_plat-psn/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 flex items-center gap-2 active:scale-95 transition-transform"><i class="fa-brands fa-playstation"></i> PSN Games</a>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-mint-green text-[13px] font-black uppercase mb-3 tracking-wider"><?php esc_html_e('التصنيفات الشائعة', 'loo2'); ?></h3>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url( home_url( '/product-category/action/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">أكشن (Action)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/action-shooting/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">تصويب (Shooting)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/adventure/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">مغامرات (Adventure)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/sports/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">رياضة (Sports)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/rpg/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">تقمص أدوار (RPG)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/strategy/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">استراتيجية (Strategy)</a>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-mint-green text-[13px] font-black uppercase mb-3 tracking-wider"><?php esc_html_e('نقاط الألعاب', 'loo2'); ?></h3>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url( home_url( '/product-category/fc-25-points/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">FC 25 POINTS</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/pubg-mobile-uc/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">PUBG Mobile UC</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/gareena-free-fire-diamonds/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">Garena Free Fire</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/fortnite-v-bucks/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">Fortnite V-Bucks</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        
        <!-- بطاقات الهدايا -->
        <div class="bg-[#1a1a1a] rounded-xl border border-white/10 overflow-hidden">
            <button @click="expanded = expanded === 'giftcards' ? null : 'giftcards'" class="w-full flex items-center justify-between p-4 text-white hover:bg-white/5 transition-colors">
                <span class="font-bold text-[16px]"><?php esc_html_e( 'بطاقات الهدايا', 'loo2' ); ?></span>
                <span class="material-symbols-outlined transition-transform duration-300" :class="expanded === 'giftcards' ? 'rotate-180 text-mint-green' : ''">expand_more</span>
            </button>
            <div x-show="expanded === 'giftcards'" class="px-4 pb-5 border-t border-white/5" style="display: none;">
                <div class="space-y-6 pt-5">
                    
                    <div>
                        <h3 class="text-mint-green text-[13px] font-black uppercase mb-3 tracking-wider"><?php esc_html_e('بطاقات الألعاب و الكونسول', 'loo2'); ?></h3>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url( home_url( '/product-category/steam/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">بطاقات ستيم</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/roblox/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">روبلوكس (Roblox)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/psn-gift-cards/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">بلايستيشن (PSN)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/xbox-gift-cards/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">إكس بوكس (Xbox)</a>
                        </div>
                    </div>
                    
                    <div>
                        <h3 class="text-mint-green text-[13px] font-black uppercase mb-3 tracking-wider"><?php esc_html_e('الترفيه و التسوق', 'loo2'); ?></h3>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url( home_url( '/product-category/netflix/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">نتفليكس (Netflix)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/apple/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">أبل (Apple)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/amazon/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">أمازون (Amazon)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/google-play/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">جوجل بلاي</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>
        
        <!-- الاشتراكات -->
        <div class="bg-[#1a1a1a] rounded-xl border border-white/10 overflow-hidden">
            <button @click="expanded = expanded === 'subs' ? null : 'subs'" class="w-full flex items-center justify-between p-4 text-white hover:bg-white/5 transition-colors">
                <span class="font-bold text-[16px]"><?php esc_html_e( 'الاشتراكات', 'loo2' ); ?></span>
                <span class="material-symbols-outlined transition-transform duration-300" :class="expanded === 'subs' ? 'rotate-180 text-mint-green' : ''">expand_more</span>
            </button>
            <div x-show="expanded === 'subs'" class="px-4 pb-5 border-t border-white/5" style="display: none;">
                <div class="space-y-6 pt-5">
                    
                    <div>
                        <h3 class="text-mint-green text-[13px] font-black uppercase mb-3 tracking-wider"><?php esc_html_e('اشتراكات الألعاب', 'loo2'); ?></h3>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url( home_url( '/product-category/xbox-game-pass/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">إكس بوكس جيم باس</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/psn-plus/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">بلس (PSN Plus)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/ea-play/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">إي أيه بلاي</a>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-mint-green text-[13px] font-black uppercase mb-3 tracking-wider"><?php esc_html_e('الترفيه', 'loo2'); ?></h3>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url( home_url( '/product-category/crunchyroll/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">كرانشي رول</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/youtube-premium/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">يوتيوب بريميوم</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/discord-nitro/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">ديسكورد نايترو</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

        <!-- البرامج -->
        <div class="bg-[#1a1a1a] rounded-xl border border-white/10 overflow-hidden">
            <button @click="expanded = expanded === 'software' ? null : 'software'" class="w-full flex items-center justify-between p-4 text-white hover:bg-white/5 transition-colors">
                <span class="font-bold text-[16px]"><?php esc_html_e( 'البرامج', 'loo2' ); ?></span>
                <span class="material-symbols-outlined transition-transform duration-300" :class="expanded === 'software' ? 'rotate-180 text-mint-green' : ''">expand_more</span>
            </button>
            <div x-show="expanded === 'software'" class="px-4 pb-5 border-t border-white/5" style="display: none;">
                <div class="space-y-6 pt-5">
                    
                    <div>
                        <h3 class="text-mint-green text-[13px] font-black uppercase mb-3 tracking-wider"><?php esc_html_e('حماية وفيروسات', 'loo2'); ?></h3>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url( home_url( '/product-category/avast-ultimate/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">أفاست (Avast)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/norton/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">نورتون (Norton)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/mcafee-livesafe/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">مكافي (McAfee)</a>
                        </div>
                    </div>

                    <div>
                        <h3 class="text-mint-green text-[13px] font-black uppercase mb-3 tracking-wider"><?php esc_html_e('شبكات VPN', 'loo2'); ?></h3>
                        <div class="grid grid-cols-2 gap-2">
                            <a href="<?php echo esc_url( home_url( '/product-category/exitlag/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">إكزت لاج (ExitLag)</a>
                            <a href="<?php echo esc_url( home_url( '/product-category/surfshark-vpn/' ) ); ?>" class="text-[14px] text-gray-300 hover:text-white p-2.5 rounded-lg bg-white/5 active:scale-95 transition-transform">سيرف شارك</a>
                        </div>
                    </div>

                </div>
            </div>
        </div>

    </div>
</div>

<?php get_footer(); ?>
