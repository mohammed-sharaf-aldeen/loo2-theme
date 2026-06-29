<?php
/**
 * The template for displaying all pages
 *
 * This is the template that displays all pages by default. Please note that
 * this is the WordPress construct of pages: specifically, posts with a post
 * type of `page`.
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package loo2
 */

get_header();
?>

	<section id="primary" class="site-main py-12 md:py-16 lg:py-20">
		<main id="main">

				<?php
				/* Start the Loop */
				while ( have_posts() ) :
					the_post();

					// Check if page is a WooCommerce page (Cart, Checkout, Account)
					$is_woo_page = class_exists( 'WooCommerce' ) && ( is_cart() || is_checkout() || is_account_page() );

					if ( $is_woo_page ) {
						// Output WooCommerce content directly (it has its own container-loo2)
						the_content();
					} else {
						// Information Pages: Wrap in container-loo2 and use content-page template
						echo '<div class="container-loo2">';
						get_template_part( 'template-parts/content/content', 'page' );
						
						// If comments are open, or we have at least one comment, load the comment template.
						if ( comments_open() || get_comments_number() ) {
							echo '<div class="mt-8">';
							comments_template();
							echo '</div>';
						}
						echo '</div>';
					}

				endwhile; // End of the loop.
				?>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
