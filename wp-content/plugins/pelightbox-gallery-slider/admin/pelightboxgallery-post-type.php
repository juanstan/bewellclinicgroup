<?php
/*
 * @link              https://pixelonetry.com
 * @since             1.0.0
 * @package           pelightbox gallery slider
 * description        pelightbox gallery slider post type
 *
 * @link http://codex.wordpress.org/Function_Reference/register_post_type
 * @wordpress-plugin
 */

if ( ! function_exists( 'pelightboxgallery_post_type' ) ) :
	function pelightboxgallery_post_type() {
		$labels = array(
			'name'               => __( 'galleries', 'pelightbox-gallery-slider' ),
			'singular_name'      => __( 'gallery', 'pelightbox-gallery-slider' ),
			'menu_name'          => __( 'PeLightbox Gallery', 'pelightbox-gallery-slider' ),
			'name_admin_bar'     => __( 'PeLightbox Gallery', 'pelightbox-gallery-slider' ),
			'add_new'            => __( 'Add New gallery', 'pelightbox-gallery-slider' ),
			'add_new_item'       => __( 'Add New gallery', 'pelightbox-gallery-slider' ),
			'new_item'           => __( 'New gallery', 'pelightbox-gallery-slider' ),
			'edit_item'          => __( 'Edit gallery', 'pelightbox-gallery-slider' ),
			'view_item'          => __( 'View gallery', 'pelightbox-gallery-slider' ),
			'all_items'          => __( 'All gallery', 'pelightbox-gallery-slider' ),
			'parent_item_colon'  => __( 'Parent gallery:', 'pelightbox-gallery-slider' ),
			'not_found'          => __( 'No gallery found.', 'pelightbox-gallery-slider' ),
			'not_found_in_trash' => __( 'No gallery found in Trash.', 'pelightbox-gallery-slider' ),
		);

		$args = array(
			'labels'             => $labels,
			'description'        => __( 'You can create gallery with image, Youtube and Vimeo video, Soundcloud audio and i-frame content by pelightbox gallery slider.', 'pelightbox-gallery-slider' ),
			'public'             => false,
			'show_ui'            => true,
			'show_in_menu'       => true,
			'query_var'          => false,
			'rewrite'            => array( 'slug' => 'pelightbox-gallery-slider' ),
			'capabilities'       => array(
				'edit_post'          => 'edit_gallery',
				'read_post'          => 'read_galleries',
				'delete_post'        => 'delete_gallery',
				'delete_posts'       => 'delete_galleries',
				'edit_posts'         => 'edit_galleries',
				'edit_others_posts'  => 'edit_others_galleries',
				'publish_posts'      => 'publish_galleries',
				'read_private_posts' => 'read_private_galleries',
				'create_posts'       => 'create_galleries',
			),
			'has_archive'        => false,
			'hierarchical'       => false,
			'menu_position'      => 25,
			'menu_icon'          => 'dashicons-images-alt2',
			'supports'           => array( 'title' )
		);

		register_post_type( 'pelightbox_gallery', $args );
	}
	add_action( 'init', 'pelightboxgallery_post_type' );
endif;


/**
 * Gallery item update messages.
 */
if ( ! function_exists( 'pegall_updated_messages' ) ) :
	function pegall_updated_messages( $messages ) {
		global $post;

		if ( ! $post ) {
			return $messages;
		}

		$post_ID           = (int) $post->ID;
		$gallery_shortcode = '[pelightboxgallery id="' . $post_ID . '"]';

		// Sanitize revision ID
		$revision_id = isset( $_GET['revision'] ) ? absint( $_GET['revision'] ) : 0;

		// Default revision message
$revision_message = false;

if ( $revision_id && isset( $_GET['_wpnonce'] ) ) {
    // Verify nonce for restoring revisions
    if ( wp_verify_nonce( sanitize_text_field( wp_unslash( $_GET['_wpnonce'] ) ), 'restore-post_' . $post_ID ) ) {
        // translators: %s is the revision date or title.
        $revision_message = sprintf(
			/* translators: %1$s: Scheduled date for the gallery item. */
            __( 'Gallery restored to revision from %s', 'pelightbox-gallery-slider' ),
            wp_post_revision_title( $revision_id, false )
        );
    } else {
        $revision_message = __( 'Invalid request. Nonce check failed.', 'pelightbox-gallery-slider' );
    }
}

// ... (other parts of the array unchanged) ...

		$messages['pelightbox_gallery'] = array(
			0  => '', // Unused.
			// translators: %s is the gallery shortcode.
			1  => sprintf( __( 'Gallery updated. Shortcode is : <strong>%s</strong>', 'pelightbox-gallery-slider' ), $gallery_shortcode ),
			// translators: %s is the gallery shortcode.
			2  => sprintf( __( 'Gallery updated. Shortcode is : <strong>%s</strong>', 'pelightbox-gallery-slider' ), $gallery_shortcode ),
			3  => __( 'Gallery field deleted.', 'pelightbox-gallery-slider' ),
			4  => __( 'Gallery item updated.', 'pelightbox-gallery-slider' ),
			5  => $revision_message,
			// translators: %s is the gallery shortcode.
			6  => sprintf( __( 'Gallery published. Shortcode is : <strong>%s</strong>', 'pelightbox-gallery-slider' ), $gallery_shortcode ),
			// translators: %s is the gallery shortcode.
			7  => sprintf( __( 'Gallery saved. Shortcode is : <strong>%s</strong>', 'pelightbox-gallery-slider' ), $gallery_shortcode ),
			// translators: %s is the gallery shortcode.
			8  => sprintf( __( 'Gallery submitted. Shortcode is : <strong>%s</strong>', 'pelightbox-gallery-slider' ), $gallery_shortcode ),
			// translators: %1$s is the scheduled date and time.
			9  => sprintf(
				/* translators: %1$s: Scheduled date for the gallery item. */
				__( 'Gallery item scheduled for: <strong>%1$s</strong>.', 'pelightbox-gallery-slider' ),
				date_i18n( 
					// translators: The date format for the scheduled gallery item.
					__( 'M j, Y @ G:i', 'pelightbox-gallery-slider' ), 
					strtotime( $post->post_date ) 
				)
			),
			10 => __( 'Gallery draft updated.', 'pelightbox-gallery-slider' ),
		);

		return $messages;
	}
	add_filter( 'post_updated_messages', 'pegall_updated_messages' );
endif;


// ========================
// Gallery column functions
// ========================
if ( ! function_exists( 'pegall_column_add_gallery_type' ) ) :
	function pegall_column_add_gallery_type( $post_ID ) {

		$pegall_simple_imgs  = get_post_meta( get_the_ID(), 'simple_imgs', true );
		$pegall_img_main     = get_post_meta( get_the_ID(), 'img_main', true );
		$image_title         = ! empty( $pegall_img_main[0]['image_title'] ) ? $pegall_img_main[0]['image_title'] : '';
		$image_small         = ! empty( $pegall_img_main[0]['image_small'] ) ? $pegall_img_main[0]['image_small'] : '';

		$pegall_youtube_main = get_post_meta( get_the_ID(), 'youtube_main', true );
		$you_url             = ! empty( $pegall_youtube_main[0]['you_url'] ) ? $pegall_youtube_main[0]['you_url'] : '';

		$pegall_vimeo_main   = get_post_meta( get_the_ID(), 'vimeo_main', true );
		$vimeo_url           = ! empty( $pegall_vimeo_main[0]['vimeo_url'] ) ? $pegall_vimeo_main[0]['vimeo_url'] : '';

		$pegall_portfo_main  = get_post_meta( get_the_ID(), 'portfo_main', true );
		$portfolio_title     = ! empty( $pegall_portfo_main[0]['portfolio_title'] ) ? $pegall_portfo_main[0]['portfolio_title'] : '';
		$port_img            = ! empty( $pegall_portfo_main[0]['port_img'] ) ? $pegall_portfo_main[0]['port_img'] : '';

		$pegall_iframe_main  = get_post_meta( get_the_ID(), 'iframe_main', true );
		$iframe_url          = ! empty( $pegall_iframe_main[0]['iframe_url'] ) ? $pegall_iframe_main[0]['iframe_url'] : '';

		$img_main       = ( ! empty( $image_title ) || ! empty( $image_small ) || ! empty( $pegall_simple_imgs ) ) ? __( 'Image gallery', 'pelightbox-gallery-slider' ) : '';
		$youtube_main   = ( ! empty( $you_url ) ) ? __( 'Youtube gallery', 'pelightbox-gallery-slider' ) : '';
		$vimeo_main     = ( ! empty( $vimeo_url ) ) ? __( 'Vimeo gallery', 'pelightbox-gallery-slider' ) : '';
		$portfolio_main = ( ! empty( $portfolio_title ) || ! empty( $port_img ) ) ? __( 'Portfolio gallery', 'pelightbox-gallery-slider' ) : '';
		$iframe_main    = ( ! empty( $iframe_url ) ) ? __( 'iframe gallery', 'pelightbox-gallery-slider' ) : '';

		return array( $img_main, $youtube_main, $vimeo_main, $portfolio_main, $iframe_main );
	}

	add_filter( 'manage_pelightbox_gallery_posts_columns', 'pegall_wp_shortcode_column_head', 10 );
	function pegall_wp_shortcode_column_head( $defaults ) {
		$defaults['shortcode_generate']   = __( 'Gallery Shortcode', 'pelightbox-gallery-slider' );
		$defaults['gallery_images_count'] = __( 'Gallery type', 'pelightbox-gallery-slider' );
		return $defaults;
	}

	add_action( 'manage_pelightbox_gallery_posts_custom_column', 'pegall_wp_shortcode_column_content', 10, 2 );
	function pegall_wp_shortcode_column_content( $column_name, $post_ID ) {
		if ( $column_name == 'shortcode_generate' ) {
			$shortcode_render = '[pelightboxgallery id="' . (int) $post_ID . '"]';
			echo '<input style="min-width:165px" type="text" onClick="this.setSelectionRange(0, this.value.length)" value="' . esc_attr( $shortcode_render ) . '" />';
		}
		if ( $column_name == 'gallery_images_count' ) {
			$pegall_type       = pegall_column_add_gallery_type( $post_ID );
			$type_name         = array_filter( $pegall_type );
			$pegall_total_type = implode( ', ', $type_name );
			echo esc_html( $pegall_total_type );
		}
	}
endif;


/**
 * Add pelightbox gallery slider administrator role
 */
if ( ! function_exists( 'pelightboxgallery_admin_role' ) ) :
	function pelightboxgallery_admin_role() {
		$admins = get_role( 'administrator' );
		if ( $admins ) {
			$admins->add_cap( 'edit_gallery' );
			$admins->add_cap( 'read_galleries' );
			$admins->add_cap( 'delete_gallery' );
			$admins->add_cap( 'delete_galleries' );
			$admins->add_cap( 'edit_galleries' );
			$admins->add_cap( 'edit_others_galleries' );
			$admins->add_cap( 'publish_galleries' );
			$admins->add_cap( 'read_private_galleries' );
			$admins->add_cap( 'create_galleries' );
		}
	}
	add_action( 'admin_init', 'pelightboxgallery_admin_role' );
endif;


/**
 * Remove pelightbox gallery slider administrator role
 */
if ( ! function_exists( 'pelightboxgallery_admin_role_remove' ) ) :
	function pelightboxgallery_admin_role_remove() {
		$admins = get_role( 'administrator' );
		if ( $admins ) {
			$admins->remove_cap( 'edit_gallery' );
			$admins->remove_cap( 'read_galleries' );
			$admins->remove_cap( 'delete_gallery' );
			$admins->remove_cap( 'delete_galleries' );
			$admins->remove_cap( 'edit_galleries' );
			$admins->remove_cap( 'edit_others_galleries' );
			$admins->remove_cap( 'publish_galleries' );
			$admins->remove_cap( 'read_private_galleries' );
			$admins->remove_cap( 'create_galleries' );
		}
	}
endif;


/**
 * Change PeLightbox Gallery Slider title placeholder
 */
if ( ! function_exists( 'pegall_change_title_text' ) ) :
	function pegall_change_title_text( $title ) {
		$screen = get_current_screen();

		if ( 'pelightbox_gallery' === $screen->post_type ) {
			$title = __( 'Enter gallery name', 'pelightbox-gallery-slider' );
		}
		return $title;
	}
	add_filter( 'enter_title_here', 'pegall_change_title_text' );
endif;
