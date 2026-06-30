<?php
if ( ! defined( 'ABSPATH' ) ) {
    exit;
}

/* ==============================
   REGISTER POST TYPE
============================== */
add_action('init', 'easysiga_register_post_type');

function easysiga_register_post_type(){

    register_post_type('easysiga_gallery', [
        'labels' => [
            'name' => 'Galleries',
            'singular_name' => 'Gallery',
            'add_new_item' => 'Add New Gallery'
        ],
        'public' => true,
        'menu_icon' => 'dashicons-format-gallery',
        'supports' => ['title'],
        'show_in_menu' => true
    ]);

}

/* ==============================
   ADD SHORTCODE COLUMN
============================== */
add_filter('manage_easysiga_gallery_posts_columns', 'easysiga_add_shortcode_column');

function easysiga_add_shortcode_column($columns){
    $columns['easysiga_shortcode'] = 'Shortcode';
    return $columns;
}

/* ==============================
   DISPLAY SHORTCODE
============================== */
add_action('manage_easysiga_gallery_posts_custom_column', 'easysiga_render_shortcode_column', 10, 2);

function easysiga_render_shortcode_column($column, $post_id){

    if ($column === 'easysiga_shortcode') {

        $post_id = intval($post_id);

        // UPDATED shortcode name
        $shortcode = "[easysiga_gallery id='{$post_id}']";

        echo '<input type="text" 
                value="' . esc_attr($shortcode) . '" 
                readonly 
                style="width:100%;"
                onclick="this.select();">';
    }

}