<?php
if (!defined('ABSPATH')) {
    exit;
}

/*
-----------------------------------------
WooCommerce Integration
-----------------------------------------
Adds Flare attributes to product gallery
-----------------------------------------
*/

add_action('plugins_loaded', function() {

    // Only run if WooCommerce is active
    if (!class_exists('WooCommerce')) return;

    // Remove default WooCommerce lightbox
   /* add_action('after_setup_theme', function() {
        remove_theme_support('wc-product-gallery-lightbox');
        remove_theme_support('wc-product-gallery-zoom');
        remove_theme_support('wc-product-gallery-slider');
    });
    */

     // Remove WooCommerce gallery features added by theme
    add_action('after_setup_theme', function() {
        remove_theme_support('wc-product-gallery-lightbox');
        remove_theme_support('wc-product-gallery-zoom');
        remove_theme_support('wc-product-gallery-slider');
    }, 100); // High priority ensures theme features are removed

    // Add Flare attributes to product gallery
    add_filter('woocommerce_single_product_image_thumbnail_html', 'pegall_wc_flare_gallery', 10, 2);
    add_filter('woocommerce_single_product_image_html', 'pegall_wc_flare_gallery', 10, 2);

    function pegall_wc_flare_gallery($html, $attachment_id) {

        $thumb = wp_get_attachment_image_url($attachment_id, 'thumbnail');

        $attributes = ' data-target="flare"
                        data-flare-gallery="product-gallery"
                        data-flare-thumb="'.$thumb.'"
                        data-flare-plugin="default"
                        data-flare-scale="fit"';

        // Safely add attributes to <a> tag
        $html = preg_replace('/<a /', '<a '.$attributes.' ', $html, 1);

        return $html;
    }

}, 20); // Run after most plugins have loaded