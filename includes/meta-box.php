<?php
if ( ! defined( 'ABSPATH' ) ) exit;

/* ==============================
   REGISTER META BOX
============================== */
add_action('add_meta_boxes', 'easysiga_add_meta_box');

function easysiga_add_meta_box(){
    add_meta_box(
        'easysiga_gallery_meta',
        esc_html__('Gallery Settings', 'easysecure-simple-gallery'),
        'easysiga_gallery_meta_callback',
        'easysiga_gallery',
        'normal',
        'high'
    );
}

/* ==============================
   META BOX CALLBACK
============================== */
function easysiga_gallery_meta_callback($post){

    wp_nonce_field('easysiga_save_meta', 'easysiga_meta_nonce');

    /* -----------------------------
       Get Saved Values
    ------------------------------*/

    $ids = get_post_meta($post->ID,'easysiga_gallery_ids',true);

    $desktop = get_post_meta($post->ID,'easysiga_columns_desktop',true);
    $tablet  = get_post_meta($post->ID,'easysiga_columns_tablet',true);
    $mobile  = get_post_meta($post->ID,'easysiga_columns_mobile',true);

    $desktop = ($desktop !== '') ? $desktop : 4;
    $tablet  = ($tablet  !== '') ? $tablet  : 2;
    $mobile  = ($mobile  !== '') ? $mobile  : 1;

    $image_margin_tb = get_post_meta($post->ID,'easysiga_image_margin_tb',true);
    $image_margin_lr = get_post_meta($post->ID,'easysiga_image_margin_lr',true);
    $image_bg_color  = get_post_meta($post->ID,'easysiga_image_bg_color',true);
    $image_width     = get_post_meta($post->ID,'easysiga_image_width',true);

    $image_margin_tb = ($image_margin_tb !== '') ? $image_margin_tb : 10;
    $image_margin_lr = ($image_margin_lr !== '') ? $image_margin_lr : 10;
    $image_bg_color  = ($image_bg_color  !== '') ? $image_bg_color  : '#f5f5f5';
    $image_width     = ($image_width     !== '') ? $image_width     : 100;

    $layout = get_post_meta($post->ID,'easysiga_gallery_layout',true);
    if(empty($layout)) $layout = 'grid';

    $masonry_columns = get_post_meta($post->ID,'easysiga_masonry_columns',true);
    if(empty($masonry_columns)) $masonry_columns = 'balanced';
?>

<h3><?php echo esc_html__('Select Layout', 'easysecure-simple-gallery'); ?></h3>

<div class="easysiga-layout-wrapper">

    <label class="easysiga-layout-option <?php echo esc_attr(($layout=='grid') ? 'active' : ''); ?>">
        <input type="radio" name="easysiga_gallery_layout" value="grid" <?php checked($layout,'grid'); ?>>
        <?php echo esc_html__('Grid', 'easysecure-simple-gallery'); ?>
    </label>

    <label class="easysiga-layout-option <?php echo esc_attr(($layout=='masonry') ? 'active' : ''); ?>">
        <input type="radio" name="easysiga_gallery_layout" value="masonry" <?php checked($layout,'masonry'); ?>>
        <?php echo esc_html__('Masonry', 'easysecure-simple-gallery'); ?>
    </label>

    <label class="easysiga-layout-option <?php echo esc_attr(($layout=='list') ? 'active' : ''); ?>">
        <input type="radio" name="easysiga_gallery_layout" value="list" <?php checked($layout,'list'); ?>>
        <?php echo esc_html__('List', 'easysecure-simple-gallery'); ?>
    </label>

</div>

<hr>

<h3><?php echo esc_html__('Media', 'easysecure-simple-gallery'); ?></h3>

<button type="button" class="button easysiga-add-images">
    <?php echo esc_html__('Add Images', 'easysecure-simple-gallery'); ?>
</button>

<input type="hidden"
       id="easysiga_gallery_ids"
       name="easysiga_gallery_ids"
       value="<?php echo esc_attr($ids); ?>">

<div class="easysiga-preview">
<?php
if($ids){
    $images = explode(',', $ids);
    foreach($images as $id){

        $img = wp_get_attachment_image(
            intval($id),
            'thumbnail'
        );

        echo '<div class="easysiga-thumb" data-id="' . esc_attr($id) . '">
                ' . wp_kses_post($img) . '
                <span class="easysiga-remove">×</span>
              </div>';
    }
}
?>
</div>

<hr>

<!-- GRID Columns -->
<div id="easysiga-column-settings">
<h3><?php echo esc_html__('Grid Columns', 'easysecure-simple-gallery'); ?></h3>

<p>
<label><strong><?php echo esc_html__('Desktop:', 'easysecure-simple-gallery'); ?></strong></label><br>
<input type="number" name="easysiga_columns_desktop" min="1" max="12" value="<?php echo esc_attr($desktop); ?>">
</p>

<p>
<label><strong><?php echo esc_html__('Tablet:', 'easysecure-simple-gallery'); ?></strong></label><br>
<input type="number" name="easysiga_columns_tablet" min="1" max="8" value="<?php echo esc_attr($tablet); ?>">
</p>

<p>
<label><strong><?php echo esc_html__('Mobile:', 'easysecure-simple-gallery'); ?></strong></label><br>
<input type="number" name="easysiga_columns_mobile" min="1" max="6" value="<?php echo esc_attr($mobile); ?>">
</p>
</div>

<!-- MASONRY Columns -->
<div id="easysiga-masonry-settings">
<h3><?php echo esc_html__('Masonry Density', 'easysecure-simple-gallery'); ?></h3>

<p>
<label><strong><?php echo esc_html__('Columns:', 'easysecure-simple-gallery'); ?></strong></label><br>
<select name="easysiga_masonry_columns">
   <option value="balanced" <?php selected($masonry_columns,'balanced'); ?>>
       <?php echo esc_html__('Balanced', 'easysecure-simple-gallery'); ?>
   </option>
   <option value="magazine" <?php selected($masonry_columns,'magazine'); ?>>
       <?php echo esc_html__('Magazine', 'easysecure-simple-gallery'); ?>
   </option>
</select>
</p>
</div>

<hr>

<h3><?php echo esc_html__('Image Box Settings', 'easysecure-simple-gallery'); ?></h3>

<p>
<label><strong><?php echo esc_html__('Image Margin', 'easysecure-simple-gallery'); ?></strong></label><br>
<?php echo esc_html__('Top/Bottom:', 'easysecure-simple-gallery'); ?>
<input type="number" name="easysiga_image_margin_tb" value="<?php echo esc_attr($image_margin_tb); ?>">
&nbsp;&nbsp;
<?php echo esc_html__('Left/Right:', 'easysecure-simple-gallery'); ?>
<input type="number" name="easysiga_image_margin_lr" value="<?php echo esc_attr($image_margin_lr); ?>">
</p>

<p>
<label><strong><?php echo esc_html__('Image Background', 'easysecure-simple-gallery'); ?></strong></label><br>
<input type="text" name="easysiga_image_bg_color" class="easysiga-color-field" value="<?php echo esc_attr($image_bg_color); ?>">
</p>

<p>
<label><strong><?php echo esc_html__('Image Width (%)', 'easysecure-simple-gallery'); ?></strong></label><br>
<input type="number" name="easysiga_image_width" min="10" max="100" value="<?php echo esc_attr($image_width); ?>"> %
</p>

<?php
}