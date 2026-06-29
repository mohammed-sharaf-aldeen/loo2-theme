<?php
/**
 * My Account page
 *
 * Custom layout with sidebar navigation
 * Based on Stitch AI design
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}
?>

<div class="flex flex-col lg:flex-row flex-1 w-full">
	
	<?php 
	/**
	 * Sidebar Navigation
	 */
	wc_get_template( 'myaccount/navigation.php' ); 
	?>

	<!-- Main Content Area -->
	<main class="flex-1 bg-[#161616] p-6 lg:p-10 min-h-[calc(100vh-64px)]">
		<div class="max-w-5xl mx-auto">
			<?php
			/**
			 * My Account content.
			 */
			do_action( 'woocommerce_account_content' );
			?>
		</div>
	</main>

</div>
