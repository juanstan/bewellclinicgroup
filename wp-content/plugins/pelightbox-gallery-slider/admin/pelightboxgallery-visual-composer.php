<?php
/**
 * Visual Composer integration for PeLightbox Gallery Slider
 *
 * @link       http://pixelonetry.com/
 * @since      1.0.0
 * @package    Pelightbox_Gallery_Slider
 *
 * @link       http://codex.wordpress.org/Function_Reference/register_post_type
 * @wordpress-plugin
 */

if ( ! function_exists( 'pelightbox_gallery_visual_term_optionss' ) ) :
	/**
	 * Get galleries for Visual Composer dropdown
	 *
	 * @since 1.0.0
	 * @return array
	 */
	function pelightbox_gallery_visual_term_optionss() {
		$gposts = get_posts(
			array(
				'post_type'      => 'pelightbox_gallery',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
			)
		);

		$tinyMCE_list = array();

		if ( $gposts ) {
			foreach ( $gposts as $gpost ) {
				$post_ID    = $gpost->ID;
				$post_title = ! empty( $gpost->post_title ) ? $gpost->post_title : sprintf(
					/* translators: %d: post ID */
					esc_html__( 'Untitled gallery ID - %d', 'pelightbox-gallery-slider' ),
					$post_ID
				);

				$tinyMCE_list[ esc_html( $post_title ) ] = absint( $post_ID );
			}
		} else {
			$tinyMCE_list[ esc_html__( 'No gallery found', 'pelightbox-gallery-slider' ) ] = '';
		}

		return $tinyMCE_list;
	}
endif;

add_action( 'vc_before_init', 'pelightbox_gallery_integrate_with_vc' );

/**
 * Register PeLightbox Gallery Slider with Visual Composer
 *
 * @since 1.0.0
 * @return void
 */
function pelightbox_gallery_integrate_with_vc() {
	vc_map(
		array(
			'name'        => esc_html__( 'PeLightbox Gallery Slider', 'pelightbox-gallery-slider' ),
			'description' => esc_html__( 'Publish your gallery from PeLightbox Gallery Slider', 'pelightbox-gallery-slider' ),
			'base'        => 'Pelightboxgallery',
			'class'       => '',
			'category'    => esc_html__( 'Content', 'pelightbox-gallery-slider' ),
			'icon'        => plugin_dir_url( dirname( __FILE__ ) ) . 'images/pelightboxgallery-icon.png',
			'params'      => array(
				array(
					'type'        => 'dropdown',
					'class'       => '',
					'heading'     => esc_html__( 'Select your gallery', 'pelightbox-gallery-slider' ),
					'param_name'  => 'id',
					'value'       => pelightbox_gallery_visual_term_optionss(),
					'description' => esc_html__( 'First create a gallery in the PeLightbox Gallery Slider menu and then select it here to publish.', 'pelightbox-gallery-slider' ),
				),
			),
		)
	);
}
