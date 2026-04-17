<?php 
/*
 * @link              https://pixelonetry.com/
 * @since             1.5.6
 * @package           PeLightbox Gallery Slider WordPress plugin    
 * description        Simple image gallery dynamic style 
 *
 * @ PeLightbox Gallery Slider
 */

function pegall_simple_gallery_style( $id ) {
    // simple gallery meta
    $simg_main = get_post_meta( get_the_ID(), 'simg_main', 1 );
    $pegall_simg_layout_type   = ! empty( $simg_main[0]['simg_layout_type'] )   ? $simg_main[0]['simg_layout_type']   : 'masonry_layout';
    $pegall_simg_custom_height = ! empty( $simg_main[0]['simg_custom_height'] ) ? $simg_main[0]['simg_custom_height'] : '220';
    $simg_img_margin           = ! empty( $simg_main[0]['simg_img_margin'] )    ? $simg_main[0]['simg_img_margin']    : '0';

    $gbimage = get_option( 'img_style' );

    $img_border            = isset( $gbimage['img_border'] )             ? $gbimage['img_border']            : '0';
    $img_border_color      = isset( $gbimage['img_border_color'] )       ? $gbimage['img_border_color']      : '#ffffff';
    $img_border_type       = isset( $gbimage['img_border_type'] )        ? $gbimage['img_border_type']       : 'solid';
    $pegall_img_load_position = isset( $gbimage['img_load_position'] )   ? $gbimage['img_load_position']     : 'full'; 
    $img_load_color        = isset( $gbimage['img_load_color'] )         ? $gbimage['img_load_color']        : '#000000'; 
    $img_load_bgcolor      = isset( $gbimage['img_load_bgcolor'] )       ? $gbimage['img_load_bgcolor']      : '#cccccc'; 
    $img_load_color_hover  = isset( $gbimage['img_load_color_hover'] )   ? $gbimage['img_load_color_hover']  : '#ffffff'; 
    $img_load_bgcolor_hover= isset( $gbimage['img_load_bgcolor_hover'] ) ? $gbimage['img_load_bgcolor_hover']: '#555555'; 

    // --- Build CSS string ---
    $css = "
    .flare-img-awesome {
        color: #fff;
    }
    ";

    // Add custom CSS from post meta
    $custom_css = get_post_meta( $id, 'custom_css', true );
    if ( ! empty( $custom_css ) ) {
        $css .= $custom_css;
    }

  // Register a dummy style handle if not already
if ( ! wp_style_is( 'pegall-inline-style', 'registered' ) ) {
    wp_register_style(
        'pegall-inline-style',
        false,
        array(),
        PELIGHTBOXGALLERY_VERSION // or '1.0.0'
    );
}
    wp_enqueue_style( 'pegall-inline-style' );

    // Attach inline CSS
    wp_add_inline_style( 'pegall-inline-style', wp_kses_post( $css ) );
}
add_action( 'wp_enqueue_scripts', 'pegall_simple_gallery_style' );
