<?php
/**
 * The front page template
 *
 * This template is used for the homepage/front page.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

get_header();
?>

<main id="main" class="w-full">

	<?php
	// Hero Slider Section
	get_template_part( 'template-parts/homepage/hero', 'slider' );



	// Recently Viewed Products
	get_template_part( 'template-parts/homepage/recently', 'viewed' );

	// Recommended For You
	get_template_part( 'template-parts/homepage/recommended' );

	// Explore by Platforms
	get_template_part( 'template-parts/homepage/platform', 'explorer' );

	// Best Sellers
	get_template_part( 'template-parts/homepage/best', 'sellers' );

	// Explore by Category
	get_template_part( 'template-parts/homepage/category', 'explorer' );

	// Newsletter Section
	get_template_part( 'template-parts/homepage/newsletter', 'section' );
	?>

</main><!-- #main -->

<?php
get_footer();
