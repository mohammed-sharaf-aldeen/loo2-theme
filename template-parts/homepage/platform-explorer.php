<?php
/**
 * Platform Explorer Section (Homepage)
 *
 * Steam, Xbox, PlayStation, Nintendo, etc.
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Define platforms with their colors and icons (SVGs)
$platforms = array(
	array(
		'name'       => 'PlayStation',
		'slug'       => 'playstation',
		'color'      => '#0070d1', // PS Blue
		'image'      => get_template_directory_uri() . '/assets/img/platforms/playstation.svg',
		'icon_class' => 'brightness-0 invert', // White
		'url'        => home_url( '/shop/_plat-psn/' ),
	),
	array(
		'name'       => 'Steam',
		'slug'       => 'steam',
		'color'      => 'linear-gradient(102.71deg, rgb(11, 139, 184) 0%, rgb(17, 49, 102) 100%)',
		'image'      => get_template_directory_uri() . '/assets/img/platforms/steam.svg',
		'icon_class' => 'brightness-0 invert', // White
		'url'        => home_url( '/shop/_plat-steam/' ),
	),
	array(
		'name'       => 'Xbox',
		'slug'       => 'xbox',
		'color'      => '#107C10',
		'image'      => get_template_directory_uri() . '/assets/img/platforms/xbox.svg',
		'icon_class' => 'brightness-0 invert', // White (Standard)
		'url'        => home_url( '/shop/_plat-xbox-live/' ),
	),
	array(
		'name'       => 'Nintendo',
		'slug'       => 'nintendo',
		'color'      => '#df0000',
		'image'      => get_template_directory_uri() . '/assets/img/platforms/nintendo.svg',
		'icon_class' => '', // Original colors
		'url'        => home_url( '/product-category/nintendo/' ), // Kept the original structure as it wasn't requested
	),
	array(
		'name'       => 'Epic Games',
		'slug'       => 'epic',
		'color'      => '#181467',
		'image'      => get_template_directory_uri() . '/assets/img/platforms/epic-games.svg',
		'icon_class' => '', // Original colors
		'url'        => home_url( '/shop/_plat-epic-games/' ),
	),
	array(
		'name'       => 'Rockstar Games',
		'slug'       => 'rockstar',
		'color'      => 'linear-gradient(77.76deg, rgb(0, 0, 0) -5.75%, rgb(16, 13, 70) 17.78%, rgb(66, 83, 162) 37.39%, rgb(154, 117, 185) 55.12%, rgb(128, 39, 95) 71.3%, rgb(0, 0, 0) 96.98%)',
		'image'      => get_template_directory_uri() . '/assets/img/platforms/rockstar-games.svg',
		'icon_class' => '', // Original colors
		'url'        => home_url( '/shop/_plat-rockstar/' ),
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
				'title'       => __( 'استكشف حسب المنصات', 'loo2' ),
				'show_arrows' => false, // Hidden for auto-scroll
			)
		);
		?>
		
		<div class="platform-slider splide mt-8">
			<div class="splide__track">
				<ul class="splide__list">
					<?php foreach ( $platforms as $platform ) : ?>
						<li class="splide__slide">
							<a href="<?php echo esc_url( isset($platform['url']) ? $platform['url'] : add_query_arg( 'platform', $platform['slug'], wc_get_page_permalink( 'shop' ) ) ); ?>" 
							   class="platform-card block relative h-24 rounded-xl overflow-hidden transition-transform duration-300 hover:scale-105"
							   style="<?php echo strpos($platform['color'], 'gradient') !== false ? 'background: ' . $platform['color'] : 'background-color: ' . esc_attr( $platform['color'] ); ?>;">
								
								<div class="flex items-center justify-center h-full w-full px-6">
									<img 
										alt="<?php echo esc_attr( $platform['name'] ); ?>" 
										class="h-12 w-auto object-contain <?php echo esc_attr( $platform['icon_class'] ); ?>" 
										src="<?php echo esc_url( $platform['image'] ); ?>"
										loading="lazy"
									/>
								</div>
								
								<!-- Hover overlay -->
								<div class="absolute inset-0 bg-white/10 opacity-0 group-hover:opacity-100 transition-opacity pointer-events-none"></div>
							</a>
						</li>
					<?php endforeach; ?>
				</ul>
			</div>
		</div>
		
	</div>
</section>
