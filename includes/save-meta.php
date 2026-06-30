<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* ==============================
   SAVE META
============================== */
add_action('save_post_easysiga_gallery', 'easysiga_save_gallery_meta');

function easysiga_save_gallery_meta($post_id) {

    /* -----------------------------
       Security Checks
    ------------------------------*/

    if (defined('DOING_AUTOSAVE') && DOING_AUTOSAVE) return;

    if (get_post_type($post_id) !== 'easysiga_gallery') return;

    if (!current_user_can('edit_post', $post_id)) return;

    if (
        !isset($_POST['easysiga_meta_nonce']) ||
        !wp_verify_nonce(
            sanitize_text_field( wp_unslash($_POST['easysiga_meta_nonce']) ),
            'easysiga_save_meta'
        )
    ) return;


    /* -----------------------------
       Gallery Images
    ------------------------------*/
    if (isset($_POST['easysiga_gallery_ids'])) {
        update_post_meta(
            $post_id,
            'easysiga_gallery_ids',
            sanitize_text_field( wp_unslash($_POST['easysiga_gallery_ids']) )
        );
    }


    /* -----------------------------
       Layout (MAIN CONTROL)
    ------------------------------*/
    $layout = 'grid';

    if (isset($_POST['easysiga_gallery_layout'])) {

        $layout = sanitize_text_field(
            wp_unslash($_POST['easysiga_gallery_layout'])
        );

        update_post_meta($post_id, 'easysiga_gallery_layout', $layout);
    }


    /* -----------------------------
       GRID Columns
    ------------------------------*/
    if ($layout === 'grid') {

        $grid_fields = [
            'easysiga_columns_desktop',
            'easysiga_columns_tablet',
            'easysiga_columns_mobile'
        ];

        foreach ($grid_fields as $field) {
            if (isset($_POST[$field])) {
                update_post_meta(
                    $post_id,
                    $field,
                    intval( wp_unslash($_POST[$field]) )
                );
            }
        }

        // Remove masonry data
        delete_post_meta($post_id, 'easysiga_masonry_columns');
    }


    /* -----------------------------
       MASONRY TYPE
    ------------------------------*/
    if ($layout === 'masonry') {

        if (isset($_POST['easysiga_masonry_columns'])) {
            update_post_meta(
                $post_id,
                'easysiga_masonry_columns',
                sanitize_text_field(
                    wp_unslash($_POST['easysiga_masonry_columns'])
                )
            );
        }

        // Remove grid data
        delete_post_meta($post_id, 'easysiga_columns_desktop');
        delete_post_meta($post_id, 'easysiga_columns_tablet');
        delete_post_meta($post_id, 'easysiga_columns_mobile');
    }


    /* -----------------------------
       Image Settings
    ------------------------------*/
    $image_fields = [
        'easysiga_image_margin_tb',
        'easysiga_image_margin_lr',
        'easysiga_image_width'
    ];

    foreach ($image_fields as $field) {
        if (isset($_POST[$field])) {
            update_post_meta(
                $post_id,
                $field,
                intval( wp_unslash($_POST[$field]) )
            );
        }
    }


    /* -----------------------------
       Image Background Color
    ------------------------------*/
    if (isset($_POST['easysiga_image_bg_color'])) {
        update_post_meta(
            $post_id,
            'easysiga_image_bg_color',
            sanitize_hex_color(
                wp_unslash($_POST['easysiga_image_bg_color'])
            )
        );
    }

}