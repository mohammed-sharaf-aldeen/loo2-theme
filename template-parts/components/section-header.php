<?php
/**
 * Section Header Component
 *
 * Reusable section header with title and navigation arrows
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

// Expected args: $title, $show_arrows (default true), $view_all_link (optional)
$title          = isset( $args['title'] ) ? $args['title'] : '';
$show_arrows    = isset( $args['show_arrows'] ) ? $args['show_arrows'] : true;
$view_all_link  = isset( $args['view_all_link'] ) ? $args['view_all_link'] : '';
$slider_id      = isset( $args['slider_id'] ) ? $args['slider_id'] : '';
?>

<div class="section-header">
	<h2 class="section-title"><?php echo esc_html( $title ); ?></h2>
	
	<div class="flex items-center gap-3">
		<?php if ( $view_all_link ) : ?>
			<a class="text-xs text-mint-green font-bold hover:underline" href="<?php echo esc_url( $view_all_link ); ?>">
				<?php esc_html_e( 'عرض الكل', 'loo2' ); ?>
			</a>
		<?php endif; ?>
		
		<?php if ( $show_arrows ) : ?>
			<button class="nav-arrow splide-prev" <?php echo $slider_id ? 'data-slider="' . esc_attr( $slider_id ) . '"' : ''; ?>>
				<span class="material-symbols-outlined text-xl">chevron_right</span>
			</button>
			<button class="nav-arrow splide-next" <?php echo $slider_id ? 'data-slider="' . esc_attr( $slider_id ) . '"' : ''; ?>>
				<span class="material-symbols-outlined text-xl">chevron_left</span>
			</button>
		<?php endif; ?>
	</div>
</div>
