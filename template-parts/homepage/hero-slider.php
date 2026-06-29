<?php
/**
 * Hero Slider Section (Homepage)
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Get slides using helper function (works with both ACF and custom settings)
$slides = loo2_get_hero_slides();

// Get side banners using helper function
// Get all banners using helper function
$all_banners = loo2_get_side_banners();

// Split banners into side (top 2) and bottom (remaining)
$side_banners = array_slice( $all_banners, 0, 2 );
$bottom_banners = array_slice( $all_banners, 2 );
?>

<section class="w-full bg-white dark:bg-driffle-black py-8 border-b border-gray-200 dark:border-white/5 transition-colors duration-300">
	<div class="container-loo2">
		<div class="grid grid-cols-1 lg:grid-cols-3 gap-2 lg:gap-3">
			
			<!-- Main Hero Slider -->
			<div class="lg:col-span-2 relative rounded-2xl overflow-hidden group shadow-2xl border border-gray-200 dark:border-white/5 aspect-[961/421] bg-gray-100 dark:bg-driffle-card">
				
				<style>
					/* Fix for Splide Fade in RTL/Tailwind context */
					.hero-slider .splide__list {
						display: block !important;
					}
					.hero-slider .splide__slide {
						position: absolute !important;
						top: 0 !important;
						left: 0 !important;
						right: 0 !important;
						width: 100% !important;
						height: 100% !important;
						opacity: 0;
						transition: opacity 800ms ease-in-out;
						z-index: 0;
						transform: none !important; /* Prevent Splide from moving slides */
					}
					.hero-slider .splide__slide.is-active {
						opacity: 1;
						z-index: 1;
						position: absolute !important;
					}
				</style>
				


				<?php if ( ! empty( $slides ) ) : ?>
					<div class="hero-slider splide h-full">
						<div class="splide__track h-full">
							<ul class="splide__list h-full">
								<?php foreach ( $slides as $slide ) : ?>
									<li class="splide__slide">
										<div class="absolute inset-0">
											<?php if ( ! empty( $slide['button_url'] ) ) : ?>
												<a href="<?php echo esc_url( $slide['button_url'] ); ?>" class="block w-full h-full">
											<?php endif; ?>
											
											<?php if ( ! empty( $slide['image'] ) ) : ?>
												<img 
													alt="<?php echo esc_attr( $slide['title'] ); ?>" 
													class="w-full h-full object-cover" 
													src="<?php echo esc_url( is_array( $slide['image'] ) ? $slide['image']['url'] : $slide['image'] ); ?>"
													loading="lazy"
												/>
											<?php endif; ?>
											
											<?php if ( ! empty( $slide['button_url'] ) ) : ?>
												</a>
											<?php endif; ?>
										</div>
									</li>
								<?php endforeach; ?>
							</ul>
						</div>
					</div>
				<?php else : ?>
					<!-- Default/Fallback Hero -->
					<div class="absolute inset-0">
						<div class="absolute inset-0 bg-gradient-to-t from-driffle-black via-driffle-black/40 to-transparent"></div>
					</div>
				<?php endif; ?>
			</div>

			<!-- Side Banners (Desktop Only) -->
			<div class="hidden lg:flex flex-col gap-2 lg:gap-3">
				
				<?php if ( ! empty( $side_banners ) ) : ?>
					<?php foreach ( $side_banners as $index => $banner ) : ?>
						<?php 
						// First banner gets aspect-[474/276], second gets aspect-[474/132]
						$aspect_class = ( 0 === $index ) ? 'aspect-[474/276]' : 'aspect-[474/132]';
						?>
						<div class="relative w-full <?php echo esc_attr( $aspect_class ); ?> rounded-2xl overflow-hidden group border border-gray-200 dark:border-white/5 bg-gray-100 dark:bg-driffle-card">
							<?php
							// Responsive images: desktop and mobile
							$desktop_image = ! empty( $banner['image_desktop'] ) ? $banner['image_desktop'] : ( ! empty( $banner['image']['url'] ) ? $banner['image']['url'] : '' );
							$mobile_image  = ! empty( $banner['image_mobile'] ) ? $banner['image_mobile'] : $desktop_image;
							?>
							
							<?php if ( ! empty( $banner['button_url'] ) ) : ?>
								<a href="<?php echo esc_url( $banner['button_url'] ); ?>" class="block w-full h-full relative group">
							<?php endif; ?>
							
							<?php if ( $desktop_image ) : ?>
								<!-- Desktop Image -->
								<img 
									alt="<?php echo esc_attr( $banner['title'] ); ?>" 
									class="hidden md:block w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" 
									src="<?php echo esc_url( $desktop_image ); ?>"
									loading="lazy"
								/>
								<!-- Mobile Image -->
								<img 
									alt="<?php echo esc_attr( $banner['title'] ); ?>" 
									class="block md:hidden w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" 
									src="<?php echo esc_url( $mobile_image ); ?>"
									loading="lazy"
								/>
							<?php endif; ?>
							
							<?php if ( ! empty( $banner['button_url'] ) ) : ?>
								</a>
							<?php endif; ?>
						</div>
					<?php endforeach; ?>
				<?php else : ?>
					<!-- Default Side Banners -->
					<div class="relative flex-1 rounded-2xl overflow-hidden group border border-gray-200 dark:border-white/5 bg-gray-100 dark:bg-driffle-card">
						<!-- Content removed -->
					</div>
					<div class="relative flex-1 rounded-2xl overflow-hidden group border border-gray-200 dark:border-white/5 bg-gray-900 dark:bg-driffle-card">
						<!-- Content removed -->
					</div>
				<?php endif; ?>
			</div>
		</div>

		<!-- Bottom Banners (Desktop: 3 columns, Mobile: Hidden) -->
		<?php if ( ! empty( $bottom_banners ) ) : ?>
			<div class="hidden lg:grid grid-cols-1 md:grid-cols-3 gap-2 lg:gap-3 mt-2 lg:mt-3">
				<?php foreach ( $bottom_banners as $banner ) : ?>
					<div class="relative aspect-[474/132] rounded-2xl overflow-hidden group border border-gray-200 dark:border-white/5 bg-gray-100 dark:bg-driffle-card">
						<?php
						$desktop_image = ! empty( $banner['image_desktop'] ) ? $banner['image_desktop'] : ( ! empty( $banner['image']['url'] ) ? $banner['image']['url'] : '' );
						$mobile_image  = ! empty( $banner['image_mobile'] ) ? $banner['image_mobile'] : $desktop_image;
						?>
						
						<?php if ( ! empty( $banner['button_url'] ) ) : ?>
							<a href="<?php echo esc_url( $banner['button_url'] ); ?>" class="block w-full h-full relative group">
						<?php endif; ?>
						
						<?php if ( $desktop_image ) : ?>
							<img 
								alt="<?php echo esc_attr( $banner['title'] ); ?>" 
								class="hidden md:block w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" 
								src="<?php echo esc_url( $desktop_image ); ?>"
								loading="lazy"
							/>
							<img 
								alt="<?php echo esc_attr( $banner['title'] ); ?>" 
								class="block md:hidden w-full h-full object-cover transform group-hover:scale-110 transition-transform duration-700" 
								src="<?php echo esc_url( $mobile_image ); ?>"
								loading="lazy"
							/>
						<?php endif; ?>
						
						<?php if ( ! empty( $banner['button_url'] ) ) : ?>
							</a>
						<?php endif; ?>
					</div>
				<?php endforeach; ?>
			</div>
		<?php endif; ?>

		<!-- Mobile Only Grid (4 Columns: Banner 2 + Bottom Banners) -->
		<div class="grid lg:hidden grid-cols-4 gap-2 mt-2">
			<?php 
			// Grab Banner 2 (index 1 from side banners)
			$mobile_banners = array();
			if ( isset( $side_banners[1] ) ) {
				$mobile_banners[] = $side_banners[1];
			}
			// Merge with bottom banners
			$mobile_banners = array_merge( $mobile_banners, $bottom_banners );
			?>
			
			<?php foreach ( $mobile_banners as $banner ) : ?>
				<div class="relative aspect-square rounded-2xl overflow-hidden group border border-gray-200 dark:border-white/5 bg-gray-100 dark:bg-driffle-card">
					<?php
					$desktop_image = ! empty( $banner['image_desktop'] ) ? $banner['image_desktop'] : ( ! empty( $banner['image']['url'] ) ? $banner['image']['url'] : '' );
					$mobile_image  = ! empty( $banner['image_mobile'] ) ? $banner['image_mobile'] : $desktop_image;
					?>
					
					<?php if ( ! empty( $banner['button_url'] ) ) : ?>
						<a href="<?php echo esc_url( $banner['button_url'] ); ?>" class="block w-full h-full relative group">
					<?php endif; ?>
					
					<?php if ( $desktop_image ) : ?>
						<img 
							alt="<?php echo esc_attr( $banner['title'] ); ?>" 
							class="w-full h-full object-cover" 
							src="<?php echo esc_url( $mobile_image ); ?>"
							loading="lazy"
						/>
					<?php endif; ?>
					
					<?php if ( ! empty( $banner['button_url'] ) ) : ?>
						</a>
					<?php endif; ?>
				</div>
			<?php endforeach; ?>
		</div>
	</div>
</section>
