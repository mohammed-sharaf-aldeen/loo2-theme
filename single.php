<?php
/**
 * The template for displaying all single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/#single-post
 *
 * @package loo2
 */

get_header();
?>

	<section id="primary" class="site-main py-12 md:py-16 lg:py-20">
		<main id="main">
			<div class="container mx-auto px-4 max-w-5xl">

				<?php
				/* Start the Loop */
				while ( have_posts() ) :
					the_post();
					
					get_template_part( 'template-parts/content/content', 'single' );

					if ( is_singular( 'post' ) ) {
						// Previous/next post navigation.
						the_post_navigation(
							array(
								'next_text' => '<span aria-hidden="true" class="text-mint-green text-sm uppercase font-bold tracking-wider">' . __( 'التالي', 'loo2' ) . '</span> ' .
									'<span class="sr-only">' . __( 'المقالة التالية:', 'loo2' ) . '</span> <br/>' .
									'<span class="text-driffle-black dark:text-white font-bold text-lg hover:text-mint-green transition-colors mt-1 block">%title</span>',
								'prev_text' => '<span aria-hidden="true" class="text-mint-green text-sm uppercase font-bold tracking-wider">' . __( 'السابق', 'loo2' ) . '</span> ' .
									'<span class="sr-only">' . __( 'المقالة السابقة:', 'loo2' ) . '</span> <br/>' .
									'<span class="text-driffle-black dark:text-white font-bold text-lg hover:text-mint-green transition-colors mt-1 block">%title</span>',
							)
						);
					}

					// If comments are open, or we have at least one comment, load
					// the comment template.
					if ( comments_open() || get_comments_number() ) {
						echo '<div class="mt-8">';
						comments_template();
						echo '</div>';
					}

					// End the loop.
				endwhile;
				?>

			</div>
		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
