<?php
/**
 * ACF Field Groups Registration
 *
 * Register ACF fields programmatically for version control
 *
 * @package loo2
 */

if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/**
 * Enable ACF JSON save/load
 */
function loo2_acf_json_save_point( $path ) {
    return LOO2_DIR . '/acf-json';
}
add_filter( 'acf/settings/save_json', 'loo2_acf_json_save_point' );

function loo2_acf_json_load_point( $paths ) {
    unset( $paths[0] );
    $paths[] = LOO2_DIR . '/acf-json';
    return $paths;
}
add_filter( 'acf/settings/load_json', 'loo2_acf_json_load_point' );

/**
 * Register ACF Field Groups
 */
function loo2_register_acf_fields() {
    if ( ! function_exists( 'acf_add_local_field_group' ) ) {
        return;
    }

    /**
     * Hero Slider Field Group
     */
    acf_add_local_field_group(
        array(
            'key'      => 'group_loo2_hero_slider',
            'title'    => 'سلايدر الصفحة الرئيسية',
            'fields'   => array(
                array(
                    'key'          => 'field_hero_slides',
                    'label'        => 'الشرائح',
                    'name'         => 'hero_slides',
                    'type'         => 'repeater',
                    'min'          => 1,
                    'max'          => 5,
                    'layout'       => 'block',
                    'button_label' => 'إضافة شريحة',
                    'sub_fields'   => array(
                        array(
                            'key'           => 'field_slide_image',
                            'label'         => 'صورة الخلفية',
                            'name'          => 'image',
                            'type'          => 'image',
                            'return_format' => 'array',
                            'preview_size'  => 'medium',
                            'required'      => 1,
                        ),
                        array(
                            'key'      => 'field_slide_title',
                            'label'    => 'العنوان',
                            'name'     => 'title',
                            'type'     => 'text',
                            'required' => 1,
                        ),
                        array(
                            'key'   => 'field_slide_subtitle',
                            'label' => 'العنوان الفرعي',
                            'name'  => 'subtitle',
                            'type'  => 'text',
                        ),
                        array(
                            'key'           => 'field_slide_badge',
                            'label'         => 'الشارة',
                            'name'          => 'badge',
                            'type'          => 'text',
                            'default_value' => 'متوفر الآن',
                        ),
                        array(
                            'key'           => 'field_slide_button_text',
                            'label'         => 'نص الزر',
                            'name'          => 'button_text',
                            'type'          => 'text',
                            'default_value' => 'اشتري الآن',
                        ),
                        array(
                            'key'   => 'field_slide_button_url',
                            'label' => 'رابط الزر',
                            'name'  => 'button_url',
                            'type'  => 'url',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param'    => 'page_type',
                        'operator' => '==',
                        'value'    => 'front_page',
                    ),
                ),
            ),
        )
    );

    /**
     * Featured Categories Field Group
     */
    acf_add_local_field_group(
        array(
            'key'      => 'group_loo2_featured_categories',
            'title'    => 'الفئات المميزة',
            'fields'   => array(
                array(
                    'key'          => 'field_featured_cats',
                    'label'        => 'الفئات',
                    'name'         => 'featured_categories',
                    'type'         => 'repeater',
                    'min'          => 1,
                    'max'          => 3,
                    'layout'       => 'block',
                    'button_label' => 'إضافة فئة',
                    'sub_fields'   => array(
                        array(
                            'key'      => 'field_cat_title',
                            'label'    => 'العنوان',
                            'name'     => 'title',
                            'type'     => 'text',
                            'required' => 1,
                        ),
                        array(
                            'key'           => 'field_cat_badge',
                            'label'         => 'الشارة',
                            'name'          => 'badge',
                            'type'          => 'text',
                            'default_value' => 'Gift Cards',
                        ),
                        array(
                            'key'           => 'field_cat_image',
                            'label'         => 'صورة الخلفية',
                            'name'          => 'image',
                            'type'          => 'image',
                            'return_format' => 'array',
                            'preview_size'  => 'medium',
                        ),
                        array(
                            'key'   => 'field_cat_icon',
                            'label' => 'أيقونة (Material Symbol)',
                            'name'  => 'icon',
                            'type'  => 'text',
                            'instructions' => 'مثال: sports_esports, music_note, videogame_asset',
                        ),
                        array(
                            'key'   => 'field_cat_url',
                            'label' => 'الرابط',
                            'name'  => 'url',
                            'type'  => 'url',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param'    => 'page_type',
                        'operator' => '==',
                        'value'    => 'front_page',
                    ),
                ),
            ),
        )
    );

    /**
     * Side Banners Field Group
     */
    acf_add_local_field_group(
        array(
            'key'      => 'group_loo2_side_banners',
            'title'    => 'البانرات الجانبية',
            'fields'   => array(
                array(
                    'key'          => 'field_side_banners',
                    'label'        => 'البانرات',
                    'name'         => 'side_banners',
                    'type'         => 'repeater',
                    'min'          => 1,
                    'max'          => 2,
                    'layout'       => 'block',
                    'button_label' => 'إضافة بانر',
                    'sub_fields'   => array(
                        array(
                            'key'      => 'field_banner_title',
                            'label'    => 'العنوان',
                            'name'     => 'title',
                            'type'     => 'text',
                            'required' => 1,
                        ),
                        array(
                            'key'   => 'field_banner_button_text',
                            'label' => 'نص الزر',
                            'name'  => 'button_text',
                            'type'  => 'text',
                        ),
                        array(
                            'key'   => 'field_banner_button_url',
                            'label' => 'رابط الزر',
                            'name'  => 'button_url',
                            'type'  => 'url',
                        ),
                        array(
                            'key'           => 'field_banner_image',
                            'label'         => 'صورة الخلفية',
                            'name'          => 'image',
                            'type'          => 'image',
                            'return_format' => 'array',
                            'preview_size'  => 'medium',
                        ),
                    ),
                ),
            ),
            'location' => array(
                array(
                    array(
                        'param'    => 'page_type',
                        'operator' => '==',
                        'value'    => 'front_page',
                    ),
                ),
            ),
        )
    );
}
add_action( 'acf/init', 'loo2_register_acf_fields' );

/**
 * Create ACF JSON directory if it doesn't exist
 */
function loo2_create_acf_json_dir() {
    $dir = LOO2_DIR . '/acf-json';
    if ( ! is_dir( $dir ) ) {
        wp_mkdir_p( $dir );
    }
}
add_action( 'after_setup_theme', 'loo2_create_acf_json_dir' );
