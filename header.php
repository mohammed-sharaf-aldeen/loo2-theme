<?php
/**
 * The header for our theme
 *
 * This is the template that displays the `head` element and everything up
 * until the `#content` element.
 *
 * @link https://developer.wordpress.org/themes/basics/template-files/#template-partials
 *
 * @package loo2
 */

?><!doctype html>
<html <?php language_attributes(); ?> class="dark" dir="rtl">
<head>
	<meta charset="<?php bloginfo( 'charset' ); ?>">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<link rel="profile" href="https://gmpg.org/xfn/11">
	<?php wp_head(); ?>
</head>

<body <?php body_class( 'min-h-screen' ); ?> style="overflow-x: hidden;">

<?php wp_body_open(); ?>

<div id="page">
	<a href="#content" class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:right-4 focus:z-50 focus:bg-mint-green focus:text-driffle-black focus:px-4 focus:py-2 focus:rounded">
		<?php esc_html_e( 'تخطي إلى المحتوى', 'loo2' ); ?>
	</a>

	<?php get_template_part( 'template-parts/layout/header', 'content' ); ?>

	<div id="content">
