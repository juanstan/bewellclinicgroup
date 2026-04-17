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
function pegall_inline_video_gallery_style( $id ) {
    // gallery meta
    $settings_main = get_post_meta( $id, 'settings_main', true );

    // -----------------------
    // Build CSS string
    // -----------------------
    $css = "
   /* Wrapper for the video gallery */
.pe-video-gallery-wrapper {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
    margin: 0 -7.5px; /* Equal side padding */
}

/* Each video item wrapper */
.pe-video-link-wrapper {
    padding: 0 7.5px;
    box-sizing: border-box;
}

/* Image inside video wrapper */
.pe-video-link-wrapper img {
    width: 100%;
    height: auto;
    display: block;
    border-radius: 5px;
    object-fit: cover;
}

/* Desktop column layouts */
.pe-video-gallery-wrapper.columns-1 .pe-video-link-wrapper {
    flex: 0 0 100%;
}
.pe-video-gallery-wrapper.columns-2 .pe-video-link-wrapper {
    flex: 0 0 48%;
}
.pe-video-gallery-wrapper.columns-3 .pe-video-link-wrapper {
    flex: 0 0 31.33%;
}
.pe-video-gallery-wrapper.columns-4 .pe-video-link-wrapper {
    flex: 0 0 23%;
}

/* Tablet view: fallback to 2 columns for 3-4 column settings */
@media (max-width: 1024px) {
    .pe-video-gallery-wrapper.columns-3 .pe-video-link-wrapper,
    .pe-video-gallery-wrapper.columns-4 .pe-video-link-wrapper {
        flex: 0 0 48%;
    }
}

/* Mobile view: 1 column */
@media (max-width: 768px) {
    .pe-video-gallery-wrapper.columns-2 .pe-video-link-wrapper,
    .pe-video-gallery-wrapper.columns-3 .pe-video-link-wrapper,
    .pe-video-gallery-wrapper.columns-4 .pe-video-link-wrapper {
        flex: 0 0 100%;
    }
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
add_action( 'wp_enqueue_scripts', 'pegall_inline_video_gallery_style' );
