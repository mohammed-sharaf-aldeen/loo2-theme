<?php
/**
 * Template part for displaying pages
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package loo2
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-driffle-surface dark:bg-driffle-layer rounded-2xl p-6 md:p-10 shadow-card border border-white/5' ); ?>>

	<header class="entry-header mb-8 pb-6 border-b border-light-gray/20">
		<?php
		if ( ! is_front_page() ) {
			the_title( '<h1 class="entry-title text-3xl md:text-4xl lg:text-5xl font-bold mb-4 font-onest text-driffle-black dark:text-white">', '</h1>' );
		} else {
			the_title( '<h2 class="entry-title text-3xl md:text-4xl lg:text-5xl font-bold mb-4 font-onest text-driffle-black dark:text-white">', '</h2>' );
		}
		?>
	</header><!-- .entry-header -->

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="mb-8 rounded-xl overflow-hidden shadow-md">
			<?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
		</div>
	<?php endif; ?>

	<div <?php loo2_content_class( 'entry-content prose prose-lg max-w-none prose-neutral dark:prose-invert prose-headings:font-onest prose-a:text-subscribe-blue hover:prose-a:text-blue-700 dark:prose-a:text-mint-green dark:hover:prose-a:text-mint-green-hover' ); ?>>
		<?php
		the_content();

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . __( 'Pages:', 'loo2' ),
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
