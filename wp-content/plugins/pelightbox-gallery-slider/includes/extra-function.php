<?php 
/*
 * @link              https://pixelonetry.com/
 * @since             1.0.0
 * @package           PeLightbox Gallery Slider WordPress plugin    
 * @description       Extra functions for PeLightbox Gallery Slider
 *
 * @ PeLightbox Gallery Slider
 */

// Function for YouTube video ID
if ( ! function_exists( 'get_pegall_youtube_id' ) ) :
function get_pegall_youtube_id( $url ) {
    $video_id = false;

    $url = wp_parse_url( $url ); // ✅ safer than parse_url()

    if ( ! isset( $url['host'] ) ) {
        return false;
    }

    if ( strcasecmp( $url['host'], 'youtu.be' ) === 0 ) {
        // (dontcare)://youtu.be/<video id>
        $video_id = isset( $url['path'] ) ? ltrim( $url['path'], '/' ) : false;

    } elseif ( strcasecmp( $url['host'], 'www.youtube.com' ) === 0 ) {
        if ( isset( $url['query'] ) ) {
            parse_str( $url['query'], $query_args );
            if ( ! empty( $query_args['v'] ) ) {
                // (dontcare)://www.youtube.com/(dontcare)?v=<video id>
                $video_id = $query_args['v'];
            }
        }

        if ( ! $video_id && isset( $url['path'] ) ) {
            $path_parts = explode( '/', ltrim( $url['path'], '/' ) );
            if ( in_array( $path_parts[0], array( 'e', 'embed', 'v' ), true ) && isset( $path_parts[1] ) ) {
                // (dontcare)://www.youtube.com/(whitelist)/<video id>
                $video_id = $path_parts[1];
            }
        }
    }

    return $video_id;
}
endif;

// Vimeo ID filter
if ( ! function_exists( 'pegall_vimeo_url_id' ) ) :
function pegall_vimeo_url_id( $url = '' ) {
    $regs = array();
    $id   = '';
    if ( preg_match( '%^https?:\/\/(?:www\.|player\.)?vimeo.com\/(?:channels\/(?:\w+\/)?|groups\/([^\/]*)\/videos\/|album\/(\d+)\/video\/|video\/|)(\d+)(?:$|\/|\?)(?:[?]?.*)$%im', $url, $regs ) ) {
        $id = $regs[3];
    }
    return $id;
}
endif;

/**
 * Check Vimeo connection
 *
 * @return bool
 */
function isVimeoConnected() {
    $response = wp_remote_get( 'https://vimeo.com/', array( 'timeout' => 5 ) ); // ✅ replaces fsockopen()
    if ( is_wp_error( $response ) ) {
        return false;
    }

    $status_code = wp_remote_retrieve_response_code( $response );
    return ( 200 === $status_code );
}

/**
 * Get Post List
 *
 * @param string $post_type Post type.
 * @return array
 */
function pegall_gallery_list( $post_type = 'pelightbox_gallery' ) {
    $options        = array();
    $pegall_untitle = esc_html__( 'Untitled gallery id', 'pelightbox-gallery-slider' );
    $options['0']   = __( 'Select', 'pelightbox-gallery-slider' );

    $all_post   = array(
        'posts_per_page' => -1,
        'post_type'      => $post_type,
    );
    $post_terms = get_posts( $all_post );

    if ( ! empty( $post_terms ) && ! is_wp_error( $post_terms ) ) {
        foreach ( $post_terms as $term ) {
            if ( empty( $term->post_title ) ) {
                $options[ $term->ID ] = $pegall_untitle . '-' . $term->ID;
            } else {
                $options[ $term->ID ] = $term->post_title;
            }
        }
    }

    return $options;
}
