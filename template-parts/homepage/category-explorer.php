<?php
/**
 * Category Explorer Section (Homepage)
 *
 * RPG, Racing, Simulation, etc.
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define game categories
$categories = array(
	array(
		'name' => 'أكشن',
		'slug' => 'action',
		'icon' => 'sports_martial_arts',
	),
	array(
		'name' => 'تصويب',
		'slug' => 'action-shooting',
		'icon' => 'my_location',
	),
	array(
		'name' => 'مغامرات',
		'slug' => 'adventure',
		'icon' => 'explore',
	),
	array(
		'name' => 'كاجوال',
		'slug' => 'casual',
		'icon' => 'extension',
	),
	array(
		'name' => 'مستقلة',
		'slug' => 'indie',
		'icon' => 'auto_awesome',
	),
	array(
		'name' => 'سباق',
		'slug' => 'racing',
		'icon' => 'directions_car',
	),
	array(
		'name' => 'تقمص أدوار',
		'slug' => 'rpg',
		'icon' => 'shield',
	),
	array(
		'name' => 'محاكاة',
		'slug' => 'simulator',
		'icon' => 'flight',
	),
	array(
		'name' => 'رياضة',
		'slug' => 'sports',
		'icon' => 'sports_soccer',
	),
	array(
		'name' => 'استراتيجية',
		'slug' => 'strategy',
		'icon' => 'psychology',
	),
	array(
		'name' => 'تخفي',
		'slug' => 'stealth',
		'icon' => 'visibility_off',
	),
	array(
		'name' => 'عشوائي',
		'slug' => 'random',
		'icon' => 'shuffle',
	),
	array(
		'name' => 'لعب جماعي',
		'slug' => 'mmo',
		'icon' => 'groups',
	),
	array(
		'name' => 'رعب',
		'slug' => 'horror',
		'icon' => 'bloodtype',
	),
);
?>

<section class="w-full bg-cloud-white dark:bg-driffle-layer py-16 border-b border-gray-200 dark:border-white/5 transition-colors duration-300">
	<div class="container-loo2">
		
		<?php
		get_template_part(
			'template-parts/components/section',
			'header',
			array(
				'title'       => __( 'اكتشف الألعاب حسب الفئة', 'loo2' ),
				'show_arrows' => true,
			)
		);
		?>
		
		<div class="category-slider splide">
			<div class="splide__track">
				<ul class="splide__list">
					<?php foreach ( $categories as $category ) : ?>
						<li class="splide__slide">
							<a href="<?php echo esc_url( home_url( '/product-category/' . $category['slug'] . '/' ) ); ?>" 
							   class="category-card group">
								<span class="material-symbols-outlined text-4xl text-driffle-black dark:text-cloud-white group-hover:text-mint-green transition-colors">
									<?php echo esc_html( $category['icon'] ); ?>
								</span>
								<span class="text-xs font-bold text-driffle-black dark:text-pure-white group-hover:text-mint-green transition-colors">
									<?php echo esc_html( $category['name'] ); ?>
								</span>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		
	</div>
</section>
