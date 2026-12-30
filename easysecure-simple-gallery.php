<?php
/*
Plugin Name: EasySecure Simple Gallery
Description: Custom Gallery Plugin with Responsive Grid, Masonry & List Layouts
Version: 1.0.1
Author: imminentsoftware
Text Domain: easysecure-simple-gallery
Requires at least: 6.0
Requires PHP: 8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

if (!defined('ABSPATH')) exit;

define('EASYSIGA_VERSION', '1.0.1');
define('EASYSIGA_PLUGIN_PATH', plugin_dir_path(__FILE__));
define('EASYSIGA_PLUGIN_URL', plugin_dir_url(__FILE__));

require_once EASYSIGA_PLUGIN_PATH . 'includes/post-type.php';
require_once EASYSIGA_PLUGIN_PATH . 'includes/meta-box.php';
require_once EASYSIGA_PLUGIN_PATH . 'includes/save-meta.php';
require_once EASYSIGA_PLUGIN_PATH . 'includes/shortcode.php';

/* Load Text Domain */
add_action('plugins_loaded', function(){
    load_plugin_textdomain(
        'easysecure-simple-gallery',
        false,
        dirname(plugin_basename(__FILE__)) . '/languages'
    );
});

/* Global CSS */
global $easysiga_dynamic_css;
$easysiga_dynamic_css = '';

/* Admin Assets */
add_action('admin_enqueue_scripts', function($hook){

    if ($hook !== 'post.php' && $hook !== 'post-new.php') return;

    if (function_exists('get_current_screen')) {
        $screen = get_current_screen();

        if ($screen && $screen->post_type === 'easysiga_gallery') {

            wp_enqueue_media();

            wp_enqueue_style('easysiga-admin', EASYSIGA_PLUGIN_URL.'assets/admin.css', [], EASYSIGA_VERSION);

            wp_enqueue_script('easysiga-admin-js', EASYSIGA_PLUGIN_URL.'assets/admin.js', ['jquery'], EASYSIGA_VERSION, true);

            wp_localize_script('easysiga-admin-js', 'easysiga_i18n', [
                'title' => __('Select Images', 'easysecure-simple-gallery'),
                'button' => __('Use Images', 'easysecure-simple-gallery'),
            ]);
        }
    }
});

/* Frontend Assets */
add_action('wp_enqueue_scripts', function(){

    wp_enqueue_style('easysiga-frontend-css', EASYSIGA_PLUGIN_URL.'assets/frontend.css', [], EASYSIGA_VERSION);

    wp_enqueue_script('easysiga-frontend-js', EASYSIGA_PLUGIN_URL.'assets/frontend.js', [], EASYSIGA_VERSION, true);
});

/* Dynamic CSS */
add_action('wp_enqueue_scripts', function(){

    global $easysiga_dynamic_css;

    if (!empty($easysiga_dynamic_css)) {
        wp_add_inline_style(
            'easysiga-frontend-css',
            wp_strip_all_tags($easysiga_dynamic_css)
        );
    }

}, 20);