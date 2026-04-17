<?php
if ( ! function_exists( 'pegall_admin_inline_js' ) ) :
    function pegall_admin_inline_js( $hook ) {
        global $pagenow, $post;

        // Only run on post editor
        if ( ! in_array( $pagenow, array( 'post-new.php', 'post.php' ), true ) ) {
            return;
        }

        if ( empty( $post ) ) {
            return;
        }

        $post_id = $post->ID;

        // Collect meta values
        $pegall_simple_imgs = get_post_meta( $post_id, 'simple_imgs', true );
        $pegall_img_main    = get_post_meta( $post_id, 'img_main', true );
        $pegall_portfo_main = get_post_meta( $post_id, 'portfo_main', true );
        $pegall_iframe_main = get_post_meta( $post_id, 'iframe_main', true );

        $image_title   = ! empty( $pegall_img_main[0]['image_title'] ) ? 1 : 0;
        $image_small   = ! empty( $pegall_img_main[0]['image_small'] ) ? 1 : 0;
        $portfolio     = ( ! empty( $pegall_portfo_main[0]['portfolio_title'] ) || ! empty( $pegall_portfo_main[0]['port_img'] ) ) ? 1 : 0;
        $iframe_exists = ! empty( $pegall_iframe_main[0]['iframe_url'] ) ? 1 : 0;

      // Register a dummy script handle (fixes PHPCS warnings)
        wp_register_script(
            'pegall-inline',
            '', // no source, just a handle for inline JS
            array( 'jquery' ), // jQuery dependency
            defined( 'PELIGHTBOX_GALLERY_VERSION' ) ? PELIGHTBOX_GALLERY_VERSION : false,
            true // load in footer
        );
        wp_enqueue_script( 'pegall-inline' );

        // Build inline JS based on PHP
        $inline_js = '(function($){$(document).ready(function(){';

        if ( ! empty( $pegall_simple_imgs ) ) {
            $inline_js .= "$('#m_gallery .cmb-tabs ul li.cmb-tab-simg').addClass('cmb-tab-active');";
            $inline_js .= "$('#cmb2-metabox-m_gallery .cmb-tab-panel-pegall_welcome').removeClass('show');";
            $inline_js .= "$('#cmb2-metabox-m_gallery .cmb-tab-panel-simg').addClass('show');";
        }

        if ( $image_title || $image_small ) {
            $inline_js .= "$('#m_gallery .cmb-tabs ul li.cmb-tab-image').addClass('cmb-tab-active');";
            $inline_js .= "$('#cmb2-metabox-m_gallery .cmb-tab-panel-pegall_welcome').removeClass('show');";
            $inline_js .= "$('#cmb2-metabox-m_gallery .cmb-tab-panel-image').addClass('show');";
        }

        if ( $portfolio ) {
            $inline_js .= "$('#m_gallery .cmb-tabs ul li.cmb-tab-portfolio').addClass('cmb-tab-active');";
            $inline_js .= "$('#cmb2-metabox-m_gallery .cmb-tab-panel-pegall_welcome').removeClass('show');";
            $inline_js .= "$('#cmb2-metabox-m_gallery .cmb-tab-panel-portfolio').addClass('show');";
        }

        if ( $iframe_exists ) {
            $inline_js .= "$('#m_gallery .cmb-tabs ul li.cmb-tab-iframe').addClass('cmb-tab-active');";
            $inline_js .= "$('#cmb2-metabox-m_gallery .cmb-tab-panel-pegall_welcome').removeClass('show');";
            $inline_js .= "$('#cmb2-metabox-m_gallery .cmb-tab-panel-iframe').addClass('show');";
        }

        $inline_js .= '});})(jQuery);';

        wp_add_inline_script( 'pegall-inline', $inline_js );
    }
    add_action( 'admin_enqueue_scripts', 'pegall_admin_inline_js' );
endif;
