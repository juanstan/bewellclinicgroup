<?php 
/*
 * @link              https://pixelonetry.com/
 * @since             1.5.6
 * @package           PeLightbox Gallery Slider WordPress plugin    
 * description        Simple image gallery dynamic script 
 *
 * @ PeLightbox Gallery Slider
 */

function pegall_simple_img_gallery_script( $id ) {
    // Register jQuery dependency if not loaded
    wp_enqueue_script( 'jquery' );

   // Register a dummy handle for inline JS
if ( ! wp_script_is( 'pegall-inline-js', 'registered' ) ) {
    wp_register_script(
        'pegall-inline-js',
        false,
        array( 'jquery' ),
        PELIGHTBOXGALLERY_VERSION, // or '1.0.0'
        true
    );
}

    wp_enqueue_script( 'pegall-inline-js' );

    // Add your inline JS
    $inline_js = '
    jQuery(document).ready(function($) {
        console.log("ready!");
    });
    ';

    wp_add_inline_script( 'pegall-inline-js', $inline_js );
}
add_action( 'wp_enqueue_scripts', 'pegall_simple_img_gallery_script' );
