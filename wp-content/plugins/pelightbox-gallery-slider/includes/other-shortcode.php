<?php
/*
*
* Other shortcode for PeLightbox Gallery Slider
*
*/

// Single YouTube video shortcode
if ( ! function_exists( 'n_single_youtube_pegall' ) ) :
function n_single_youtube_pegall( $atts, $content = null ) {
    $g_youtube = shortcode_atts( array(
        'id'      => 'CXkl1FgeM7M',
        'height'  => 300,
        'width'   => 800,
        'caption' => __( 'Simple YouTube video', 'pelightbox-gallery-slider' )
    ), $atts );

    $youtube_url = 'https://www.youtube.com/watch?v=' . $g_youtube['id'];

    // Use WordPress’s oEmbed (safe & allowed)
    $embed = wp_oembed_get(
        $youtube_url,
        array(
            'width'  => (int) $g_youtube['width'],
            'height' => (int) $g_youtube['height'],
        )
    );

    if ( ! $embed ) {
        // fallback link if oEmbed fails
        $embed = sprintf(
            '<a href="%1$s" target="_blank" rel="noopener">%2$s</a>',
            esc_url( $youtube_url ),
            esc_html( $g_youtube['caption'] )
        );
    }

    return '<div class="pelightbox-gallery-slider">' . $embed . '</div>';
}
add_shortcode( 'pegall_youtube', 'n_single_youtube_pegall' );
endif;

// Single Vimeo video shortcode
if ( ! function_exists( 'n_single_vimeo_pegall' ) ) :
function n_single_vimeo_pegall( $atts, $content = null ) {
    $g_vimeo = shortcode_atts( array(
        'id'      => '121840700',
        'height'  => 400,
        'width'   => 800,
        'caption' => __( 'Simple Vimeo video', 'pelightbox-gallery-slider' )
    ), $atts );

    $vimeo_url = 'https://vimeo.com/' . $g_vimeo['id'];

    // Use WordPress’s oEmbed (safe & allowed)
    $embed = wp_oembed_get(
        $vimeo_url,
        array(
            'width'  => (int) $g_vimeo['width'],
            'height' => (int) $g_vimeo['height'],
        )
    );

    if ( ! $embed ) {
        // fallback link if oEmbed fails
        $embed = sprintf(
            '<a href="%1$s" target="_blank" rel="noopener">%2$s</a>',
            esc_url( $vimeo_url ),
            esc_html( $g_vimeo['caption'] )
        );
    }

    return '<div class="pelightbox-gallery-slider">' . $embed . '</div>';
}
add_shortcode( 'pegall_vimeo', 'n_single_vimeo_pegall' );
endif;
