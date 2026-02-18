<?php
/*
Plugin Name: Image Background Remover
Plugin URI: https://sellercave.com/image-editor/
Description: Removes background from images using AI (single, bulk, or via URLs).
Version: 1.0.2
Author: Sohaib S. Khan
Author URI: https://isohaibkhan.github.io/
*/

if ( ! defined( 'ABSPATH' ) ) exit; // No direct access

// Load config file
require_once plugin_dir_path(__FILE__) . 'config.php';

// Enqueue CSS
function bgremover_enqueue_assets() {
    wp_enqueue_style(
        'bgremover-styles',
        plugin_dir_url(__FILE__) . 'assets/styles.css',
        [],
        '1.0'
    );
}
add_action('wp_enqueue_scripts', 'bgremover_enqueue_assets');

// Shortcode to render the form (index.php)
function bgremover_shortcode() {
    ob_start();
    include plugin_dir_path(__FILE__) . 'templates/index.php';
    return ob_get_clean();
}
add_shortcode('bg_remover', 'bgremover_shortcode');
