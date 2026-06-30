<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* ==============================
   SHORTCODE
============================== */
add_shortcode('easysiga_gallery', 'easysiga_gallery_shortcode');

function easysiga_gallery_shortcode($atts){

    $atts = shortcode_atts([
        'id' => ''
    ], $atts);

    if (empty($atts['id'])) return '';

    $gallery_id = intval($atts['id']);

    $ids = get_post_meta($gallery_id, 'easysiga_gallery_ids', true);

    if (!$ids) {
        return '<p>' . esc_html__('No images found in gallery.', 'easysecure-simple-gallery') . '</p>';
    }

    /* Layout */
    $layout = get_post_meta($gallery_id, 'easysiga_gallery_layout', true);
    $allowed_layouts = ['grid', 'masonry', 'list'];
	$layout = in_array($layout, $allowed_layouts, true) ? $layout : 'grid';

    /* Masonry TYPE */
    $masonry_type = get_post_meta($gallery_id,'easysiga_masonry_columns',true);
    $allowed_masonry = ['balanced', 'magazine'];
$masonry_type = in_array($masonry_type, $allowed_masonry, true) ? $masonry_type : 'balanced';

    /* Grid Columns */
    $desktop = intval(get_post_meta($gallery_id,'easysiga_columns_desktop',true)) ?: 4;
    $tablet  = intval(get_post_meta($gallery_id,'easysiga_columns_tablet',true))  ?: 2;
    $mobile  = intval(get_post_meta($gallery_id,'easysiga_columns_mobile',true))  ?: 1;

    /* Image Settings */
    $image_width     = intval(get_post_meta($gallery_id,'easysiga_image_width',true)) ?: 100;
    $image_margin_tb = intval(get_post_meta($gallery_id,'easysiga_image_margin_tb',true));
    $image_margin_lr = intval(get_post_meta($gallery_id,'easysiga_image_margin_lr',true));
    $image_bg_color  = sanitize_hex_color(get_post_meta($gallery_id,'easysiga_image_bg_color',true));

    $images = array_filter(explode(',', $ids));

    $unique = sanitize_html_class('easysiga-gallery-' . $gallery_id);

    /* ================= DYNAMIC CSS ================= */

    $dynamic_css = '';

    if ($layout === 'grid') {
        $dynamic_css .= "
        .$unique {
            display:grid;
            gap:15px;
            grid-template-columns:repeat(" . intval($desktop) . ",1fr);
        }
        @media(max-width:1024px){
            .$unique{grid-template-columns:repeat(" . intval($tablet) . ",1fr);}
        }
        @media(max-width:768px){
            .$unique{grid-template-columns:repeat(" . intval($mobile) . ",1fr);}
        }";
    }

    if ($layout === 'masonry') {
        $dynamic_css .= "
        .$unique.masonry-balanced {
            column-count: 3;
            column-gap: 15px;
        }

        .$unique.masonry-balanced .easysiga-item {
            break-inside: avoid;
            margin-bottom: 15px;
        }

        .$unique.masonry-magazine {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            grid-auto-rows: 200px;
            gap: 10px;
        }

        .$unique.masonry-magazine .easysiga-item {
            overflow: hidden;
        }

        .$unique.masonry-magazine .easysiga-item:nth-child(5n) {
            grid-column: span 2;
            grid-row: span 2;
        }

        .$unique.masonry-magazine .easysiga-item:nth-child(3n) {
            grid-column: span 2;
        }";
    }

    if ($layout === 'list') {
        $dynamic_css .= "
        .$unique { display:block; }
        .$unique .easysiga-item { width:100%; margin-bottom:20px; }";
    }

    $dynamic_css .= "
    .$unique .easysiga-item {
        margin: " . intval($image_margin_tb) . "px " . intval($image_margin_lr) . "px !important;
        background: " . esc_attr($image_bg_color ?: 'transparent') . " !important;
    }

    .$unique .easysiga-item img {
        width: " . intval($image_width) . "% !important;
        display:block;
        margin:auto;
    }";

    global $easysiga_dynamic_css;
    $easysiga_dynamic_css .= $dynamic_css;

    /* ================= HTML ================= */

    $layout_class = '';
    if ($layout === 'masonry') {
        $layout_class = ($masonry_type === 'magazine') ? 'masonry-magazine' : 'masonry-balanced';
    }

    $output = '<div class="easysiga-gallery '
        . esc_attr($unique) . ' easysiga-'
        . esc_attr($layout) . ' '
        . esc_attr($layout_class) . '">';

    $index = 0;

    foreach ($images as $img_id) {

        $img_id = intval($img_id);
        if (!$img_id) continue;

        $thumb = wp_get_attachment_image_url($img_id,'medium');
        $full  = wp_get_attachment_image_url($img_id,'full');

        if(!$thumb || !$full) continue;

        $output .= '<div class="easysiga-item">
            <img src="' . esc_url($thumb) . '"
                 data-full="' . esc_url($full) . '"
                 data-index="' . esc_attr($index) . '"
                 class="' . esc_attr($unique . '-trigger') . '">
        </div>';

        $index++;
    }

    $output .= '</div>';

    /* LIGHTBOX */
    $output .= '<div class="' . esc_attr($unique . '-lightbox') . '">
        <span class="' . esc_attr($unique . '-close') . '">&times;</span>
        <span class="' . esc_attr($unique . '-prev') . '">&#10094;</span>
        <img class="' . esc_attr($unique . '-img') . '" src="">
        <span class="' . esc_attr($unique . '-next') . '">&#10095;</span>
    </div>';

    return $output;
}