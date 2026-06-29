<?php
/**
 * The template for displaying the footer
 *
 * Contains the closing of the `#content` element and all content thereafter.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package loo2
 */

?>

	</div><!-- #content -->

	<?php get_template_part( 'template-parts/layout/footer', 'content' ); ?>

</div><!-- #page -->

<?php
if ( ! is_product() ) {
	get_template_part( 'template-parts/layout/mobile-nav' );
} else {
	get_template_part( 'template-parts/layout/mobile-product-bar' );
}
?>

<?php wp_footer(); ?>

</body>
</html>
