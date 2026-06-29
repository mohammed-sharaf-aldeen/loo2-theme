<?php
/**
 * Custom Nav Walker for Primary Menu
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

/**
 * Custom walker for navigation menus
 */
class Loo2_Nav_Walker extends Walker_Nav_Menu {
	
	/**
	 * Starts the list before the elements are added.
	 */
	public function start_lvl( &$output, $depth = 0, $args = null ) {
		if ( isset( $args->item_spacing ) && 'discard' === $args->item_spacing ) {
			$t = '';
			$n = '';
		} else {
			$t = "\t";
			$n = "\n";
		}
		$indent = str_repeat( $t, $depth );
		
		// Dropdown styling with Tailwind
		$classes = array( 'absolute', 'top-full', 'right-0', 'mt-4', 'w-48', 'bg-[#1f1f1f]', 'border', 'border-white/10', 'rounded-xl', 'shadow-xl', 'opacity-0', 'invisible', 'group-hover:opacity-100', 'group-hover:visible', 'transition-all', 'duration-300', 'z-[9999]', 'flex', 'flex-col', 'py-2' );
		
		$class_names = join( ' ', apply_filters( 'nav_menu_submenu_css_class', $classes, $args, $depth ) );
		$class_names = $class_names ? ' class="' . esc_attr( $class_names ) . '"' : '';
		
		$output .= "{$n}{$indent}<ul$class_names>{$n}";
	}

	/**
	 * Start the element output.
	 */
	public function start_el( &$output, $item, $depth = 0, $args = null, $id = 0 ) {
		$classes = empty( $item->classes ) ? array() : (array) $item->classes;
		
		// Check if menu item has children
		$has_children = in_array( 'menu-item-has-children', $classes, true );
		
		// Add relative class to wrapper li if it has a submenu
		$li_classes = empty( $item->classes ) ? array() : (array) $item->classes;
		$li_class_string = '';
		
		if ( $depth === 0 ) {
			$li_classes[] = 'relative group flex items-center h-full'; 
		} else {
			$li_classes[] = 'block w-full text-right';
		}
		
		$li_class_string = join( ' ', apply_filters( 'nav_menu_css_class', array_filter( $li_classes ), $item, $args, $depth ) );
		$output .= '<li class="' . esc_attr( $li_class_string ) . '">';

		// Build link classes
		$link_class = 'transition-colors ' . ( $depth === 0 ? 'flex items-center gap-1 hover:text-mint-green' : 'block px-4 py-2 hover:bg-white/5 hover:text-mint-green text-sm w-full font-normal' );
		
		// Build the link
		$atts = array();
		$atts['href'] = ! empty( $item->url ) ? $item->url : '#';
		$atts['class'] = $link_class;
		
		$attributes = '';
		foreach ( $atts as $attr => $value ) {
			if ( ! empty( $value ) ) {
				$attributes .= ' ' . $attr . '="' . esc_attr( $value ) . '"';
			}
		}
		
		$item_output = '<a' . $attributes . '>';
		$item_output .= apply_filters( 'the_title', $item->title, $item->ID );
		
		if ( $depth === 0 && $has_children ) {
			$item_output .= '<span class="material-symbols-outlined text-[18px]">expand_more</span>';
		}
		
		$item_output .= '</a>';
		
		$output .= $item_output;
	}

	/**
	 * Ends the element output, if needed.
	 */
	public function end_el( &$output, $item, $depth = 0, $args = null ) {
		$output .= "</li>\n";
	}
}
