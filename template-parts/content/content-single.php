<?php
/**
 * Template part for displaying single posts
 *
 * @link https://developer.wordpress.org/themes/basics/template-hierarchy/
 *
 * @package loo2
 */

?>

<article id="post-<?php the_ID(); ?>" <?php post_class( 'bg-driffle-surface dark:bg-driffle-layer rounded-2xl p-6 md:p-10 shadow-card border border-white/5 mb-10' ); ?>>

	<header class="entry-header mb-8 pb-6 border-b border-light-gray/20">
		<?php the_title( '<h1 class="entry-title text-3xl md:text-4xl lg:text-5xl font-bold mb-4 font-onest text-driffle-black dark:text-white">', '</h1>' ); ?>

		<?php if ( ! is_page() ) : ?>
			<div class="entry-meta text-sm text-light-gray flex items-center gap-4">
				<?php loo2_entry_meta(); ?>
			</div><!-- .entry-meta -->
		<?php endif; ?>
	</header><!-- .entry-header -->

	<?php if ( has_post_thumbnail() ) : ?>
		<div class="mb-8 rounded-xl overflow-hidden shadow-md">
			<?php the_post_thumbnail( 'full', array( 'class' => 'w-full h-auto object-cover' ) ); ?>
		</div>
	<?php endif; ?>

	<div <?php loo2_content_class( 'entry-content prose prose-lg max-w-none prose-neutral dark:prose-invert prose-headings:font-onest prose-a:text-subscribe-blue hover:prose-a:text-blue-700 dark:prose-a:text-mint-green dark:hover:prose-a:text-mint-green-hover' ); ?>>
		<?php
		the_content(
			sprintf(
				wp_kses(
					/* translators: %s: Name of current post. Only visible to screen readers. */
					__( 'Continue reading<span class="sr-only"> "%s"</span>', 'loo2' ),
					array(
						'span' => array(
							'class' => array(),
						),
					)
				),
				get_the_title()
			)
		);

		wp_link_pages(
			array(
				'before' => '<div class="page-links">' . __( 'Pages:', 'loo2' ),
				'after'  => '</div>',
			)
		);
		?>
	</div><!-- .entry-content -->

	<footer class="entry-footer mt-10 pt-6 border-t border-light-gray/20">
		<?php loo2_entry_footer(); ?>
	</footer><!-- .entry-footer -->

</article><!-- #post-<?php the_ID(); ?> -->
