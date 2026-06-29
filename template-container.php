<?php
/**
 * Template Name: قالب حاوية ضيقة (Narrow Container)
 *
 * This template is used for informational pages like Privacy Policy, About Us, etc.
 * It wraps the content in a container and applies prose styling for better readability.
 *
 * @package loo2
 */

get_header();
?>

	<section id="primary" class="site-main py-12 md:py-16 lg:py-20">
		<main id="main">

			<div class="container mx-auto px-4 max-w-[95%] sm:max-w-5xl">
				<?php
				/* Start the Loop */
				while ( have_posts() ) :
					the_post();
					?>

					<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-driffle-surface dark:bg-driffle-layer rounded-2xl p-6 md:p-10 shadow-card border border-white/5' ); ?>>
						
						<header class="entry-header mb-8 pb-6 border-b border-light-gray/20">
							<?php the_title( '<h1 class="text-3xl md:text-4xl lg:text-5xl font-bold mb-4 font-onest text-driffle-black dark:text-white">', '</h1>' ); ?>
						</header><!-- .entry-header -->
                        
                        <?php if ( has_post_thumbnail() ) : ?>
                            <div class="mb-8 rounded-xl overflow-hidden shadow-md">
                                <?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
                            </div>
                        <?php endif; ?>

						<div class="entry-content prose prose-lg max-w-none prose-neutral dark:prose-invert prose-headings:font-onest prose-a:text-subscribe-blue hover:prose-a:text-blue-700 dark:prose-a:text-mint-green dark:hover:prose-a:text-mint-green-hover">
							<?php
							the_content();

							wp_link_pages(
								array(
									'before' => '<div class="page-links">' . esc_html__( 'Pages:', 'loo2' ),
									'after'  => '</div>',
								)
							);
							?>
						</div><!-- .entry-content -->

						<?php if ( get_edit_post_link() ) : ?>
							<footer class="entry-footer mt-10 pt-6 border-t border-light-gray/20">
								<?php
								edit_post_link(
									sprintf(
										wp_kses(
											/* translators: %s: Name of current post. Only visible to screen readers. */
											__( 'Edit <span class="sr-only">%s</span>', 'loo2' ),
											array(
												'span' => array(
													'class' => array(),
												),
											)
										),
										get_the_title()
									),
									'<span class="edit-link text-sm text-light-gray hover:text-driffle-black dark:hover:text-white transition-colors duration-400">',
									'</span>'
								);
								?>
							</footer><!-- .entry-footer -->
						<?php endif; ?>

					</article><!-- #post-<?php the_ID(); ?> -->

					<?php
					// If comments are open, or we have at least one comment, load the comment template.
					if ( comments_open() || get_comments_number() ) {
						echo '<div class="mt-8">';
						comments_template();
						echo '</div>';
					}

				endwhile; // End of the loop.
				?>
			</div>

		</main><!-- #main -->
	</section><!-- #primary -->

<?php
get_footer();
