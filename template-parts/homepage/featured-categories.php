<?php
/**
 * Featured Categories Section (Homepage)
 *
 * ROBLOX, Spotify, Gaming Pass cards
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get ACF fields if available
$categories = array();
if ( function_exists( 'get_field' ) ) {
	$categories = get_field( 'featured_categories' );
}

// Default categories if ACF not set
if ( empty( $categories ) ) {
	$categories = array(
		array(
			'title' => 'ROBLOX',
			'badge' => 'Gift Cards',
			'icon'  => '',
			'url'   => '#',
		),
		array(
			'title' => 'Spotify',
			'badge' => 'Subscriptions',
			'icon'  => 'graphic_eq',
			'url'   => '#',
		),
		array(
			'title' => 'GAMING PASS',
			'badge' => 'Subscriptions',
			'icon'  => 'sports_esports',
			'url'   => '#',
		),
	);
}
?>

<section class="w-full bg-cloud-white dark:bg-driffle-layer py-12 border-b border-gray-200 dark:border-white/5 transition-colors duration-300">
	<div class="container-loo2">
		<div class="grid grid-cols-1 md:grid-cols-3 gap-6">
			
			<?php foreach ( $categories as $category ) : ?>
				<a href="<?php echo esc_url( $category['url'] ?: '#' ); ?>" class="relative h-28 rounded-2xl overflow-hidden flex items-center bg-white dark:bg-driffle-card hover:bg-gray-50 dark:hover:bg-driffle-card-hover group cursor-pointer border border-gray-200 dark:border-white/5 mint-glow transition-all">
					
					<?php if ( ! empty( $category['image'] ) ) : ?>
						<img 
							alt="<?php echo esc_attr( $category['title'] ); ?>" 
							class="absolute left-0 h-full w-2/3 object-cover opacity-10 dark:opacity-10 invert dark:invert-0" 
							src="<?php echo esc_url( $category['image']['url'] ); ?>"
							loading="lazy"
						/>
					<?php endif; ?>
					
					<div class="relative z-10 pr-8 flex items-center gap-4 mr-auto w-full justify-end">
						<div class="text-right">
							<h3 class="text-driffle-black dark:text-pure-white font-black text-xl <?php echo strtoupper( $category['title'] ) === $category['title'] ? 'italic uppercase tracking-tighter text-2xl' : ''; ?>">
								<?php echo esc_html( $category['title'] ); ?>
							</h3>
							<div class="mt-2 bg-mint-green text-driffle-black text-2xs font-black px-4 py-1 rounded-full uppercase">
								<?php echo esc_html( $category['badge'] ); ?>
							</div>
						</div>
						
						<?php if ( ! empty( $category['icon'] ) ) : ?>
							<div class="bg-gray-200 dark:bg-white/10 rounded-full p-2 border border-transparent dark:border-white/10">
								<span class="material-symbols-outlined text-driffle-black dark:text-pure-white text-3xl"><?php echo esc_html( $category['icon'] ); ?></span>
							</div>
						<?php endif; ?>
					</div>
				</a>
			<?php endforeach; ?>
			
		</div>
	</div>
</section>
