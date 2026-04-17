<?php 
/*
 * @link              https://pixelonetry.com/
 * @since             1.5.6
 * @package           PeLightbox Gallery Slider WordPress plugin    
 * description        Advance image gallery dynamic style 
 *
 * @ PeLightbox Gallery Slider
 */

// Advance image gallery
function pegall_advance_gallery_style( $id ) {
    // gallery meta
    $settings_main = get_post_meta( $id, 'settings_main', true );

    $pegall_layout_type   = ! empty( $settings_main[0]['layout_type'] )        ? $settings_main[0]['layout_type']        : 'masonry';
    $img_custom_height    = ! empty( $settings_main[0]['img_custom_height'] )  ? $settings_main[0]['img_custom_height']  : '220';
    $uniqe_loadmore       = ! empty( $settings_main[0]['uniqe_loadmore'] )     ? $settings_main[0]['uniqe_loadmore']     : 'default';
    $img_right_margin     = ! empty( $settings_main[0]['img_right_margin'] )   ? $settings_main[0]['img_right_margin']   : '0';

    $gbimage = get_option( 'img_style' );

    $img_border           = isset( $gbimage['img_border'] )           ? $gbimage['img_border']           : '0';
    $img_border_color     = isset( $gbimage['img_border_color'] )     ? $gbimage['img_border_color']     : '#ffffff';
    $img_border_type      = isset( $gbimage['img_border_type'] )      ? $gbimage['img_border_type']      : 'solid';

    $default_img_load_button = isset( $gbimage['img_load_button'] )   ? $gbimage['img_load_button']      : 'enable';
    $pegall_img_load_position = isset( $gbimage['img_load_position'] )? $gbimage['img_load_position']    : 'full'; 
    $img_load_color       = isset( $gbimage['img_load_color'] )       ? $gbimage['img_load_color']       : '#000000'; 
    $img_load_bgcolor     = isset( $gbimage['img_load_bgcolor'] )     ? $gbimage['img_load_bgcolor']     : '#cccccc'; 
    $img_load_color_hover = isset( $gbimage['img_load_color_hover'] ) ? $gbimage['img_load_color_hover'] : '#ffffff'; 
    $img_load_bgcolor_hover=isset( $gbimage['img_load_bgcolor_hover'])? $gbimage['img_load_bgcolor_hover']: '#555555';

    // header style
    $img_title_back       = isset( $gbimage['img_title_back'] )       ? $gbimage['img_title_back']       : '#000000';
    $img_title_opacity    = isset( $gbimage['img_title_opacity'] )    ? $gbimage['img_title_opacity']    : '5';
    $img_title_color      = isset( $gbimage['img_title_color'] )      ? $gbimage['img_title_color']      : '#ffffff';
    $img_title_font       = isset( $gbimage['img_title_font'] )       ? $gbimage['img_title_font']       : '17';
    $img_title_transform  = isset( $gbimage['img_title_transform'] )  ? $gbimage['img_title_transform']  : 'uppercase';
    $img_title_padding    = isset( $gbimage['img_title_padding'] )    ? $gbimage['img_title_padding']    : '20';

    // image button
    $img_btn_font         = isset( $gbimage['img_btn_font'] )         ? $gbimage['img_btn_font']         : '14';
    $img_btn_color        = isset( $gbimage['img_btn_color'] )        ? $gbimage['img_btn_color']        : '#ffffff';
    $img_btn_border       = isset( $gbimage['img_btn_border'] )       ? $gbimage['img_btn_border']       : '#ffffff';

    // load more button
    $img_load_button      = ( $uniqe_loadmore !== 'default' ) ? $uniqe_loadmore : $default_img_load_button;

    // -----------------------
    // Build CSS string
    // -----------------------
    $css = "
    .peSlider > div.peCaption > .peCaptionLayer.pe-caption-white {
        /*font-family: newyork;*/
        /*font-family:'Playfair Display', Arial, sans-serif;*/
        /*font-family: 'Niconne', cursive !important;*/
    }
    .peSlider > div.peCaption h3 {
        color:#b8a279;
        font-weight:400;
    }
    .peSlider > div.peCaption {
        background-color:rgba(0,0,0,0.7);
    }
    .peVolo .peVoloNext a,
    .peVolo .peVoloPrev a {
        height:40px;
        width:40px;
        margin-top:-20px;
        top:50%;
        background-color:#000;
        border-radius:2px;
    }
    .peVolo .peVoloNext a i,
    .peVolo .peVoloPrev a i {
        height:40px;
        width:40px;
        line-height:40px;
        margin-top:0;
        top:0;
        color:#fff;
    }
    .peSlider > .peVoloNext,
    .peSlider > .peVoloPrev {
        opacity:0;
        transition: opacity 0.3s ease-out;
    }
    .peSlider:hover > .peVoloNext,
    .peSlider:hover > .peVoloPrev {
        opacity:1;
    }
    ";

    // add custom_css from post meta
    $custom_css = get_post_meta( $id, 'custom_css', true );
    if ( ! empty( $custom_css ) ) {
        $css .= $custom_css;
    }

    // -----------------------
    // Output safely
    // -----------------------
 if ( ! wp_style_is( 'pegall-advance-inline-style', 'registered' ) ) {
    wp_register_style(
        'pegall-advance-inline-style',
        false,
        array(),
        PELIGHTBOXGALLERY_VERSION // or plugin version constant
    );
}

    wp_enqueue_style( 'pegall-advance-inline-style' );

    wp_add_inline_style( 'pegall-advance-inline-style', wp_kses_post( $css ) );
}
add_action( 'wp_enqueue_scripts', 'pegall_advance_gallery_style' );
