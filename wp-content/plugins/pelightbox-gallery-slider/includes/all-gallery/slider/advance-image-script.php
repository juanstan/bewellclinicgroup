<?php 
/*
 * @link              https://pixelonetry.com/
 * @since             1.5.6
 * @package           PeLightbox Gallery Slider WordPress plugin    
 * description        Advance image gallery dynamic script 
 *
 * @ PeLightbox Gallery Slider
 */

function pegall_advance_img_gallery_script( $id ) {
    // Ensure jQuery is available
    wp_enqueue_script( 'jquery' );

    // Register a dummy handle for inline JS (if not already)
   if ( ! wp_script_is( 'pegall-advance-inline-js', 'registered' ) ) {
    wp_register_script(
        'pegall-advance-inline-js',
        false,
        array( 'jquery' ),
        PELIGHTBOXGALLERY_VERSION, // or '1.0.0'
        true
    );
}
    wp_enqueue_script( 'pegall-advance-inline-js' );

    // Inline JS
    $inline_js = '
    jQuery(document).ready(function($) {
        console.log("ready!");
    });
    ';

    wp_add_inline_script( 'pegall-advance-inline-js', $inline_js );
}
add_action( 'wp_enqueue_scripts', 'pegall_advance_img_gallery_script' );
