<?php
/*
 * Add custom button in TinyMCE editor for PeLightbox Gallery Slider shortcode.
 *
 * @link    http://pixelonetry.com/
 * @since   1.0.0
 * @package PeLightbox_Gallery_Slider
 */

// Hooks your functions into the correct filters.
if ( ! function_exists( 'pegall_add_mce_button' ) ) :
	/**
	 * Add MCE button for PeLightbox Gallery Slider.
	 *
	 * @return void
	 */
	function pegall_add_mce_button() {
		// Check user permissions.
		if ( ! current_user_can( 'edit_posts' ) && ! current_user_can( 'edit_pages' ) ) {
			return;
		}

		// Check if WYSIWYG is enabled.
		if ( 'true' === get_user_option( 'rich_editing' ) ) {
			add_filter( 'mce_external_plugins', 'pegall_tinymce_scripts' );
			add_filter( 'mce_buttons', 'pegall_tinymce_register' );
		}
	}
	add_action( 'admin_head', 'pegall_add_mce_button' );
endif;

// Declare script for new button.
if ( ! function_exists( 'pegall_tinymce_scripts' ) ) :
	/**
	 * Load TinyMCE plugin scripts.
	 *
	 * @param array $plugin_array Existing TinyMCE plugins.
	 * @return array
	 */
	function pegall_tinymce_scripts( $plugin_array ) {
		if ( current_user_can( 'administrator' ) ) {
			$plugin_array['pegall_button'] = plugins_url( '/../assets/js/admin-mce-button.js', __FILE__ );
		} else {
			$plugin_array['pegall_button'] = plugins_url( '/../assets/js/mce-button.js', __FILE__ );
		}
		return $plugin_array;
	}
endif;

// Register new button in the editor.
if ( ! function_exists( 'pegall_tinymce_register' ) ) :
	/**
	 * Register the TinyMCE button.
	 *
	 * @param array $buttons TinyMCE buttons.
	 * @return array
	 */
	function pegall_tinymce_register( $buttons ) {
		array_push( $buttons, 'pegall_button' );
		return $buttons;
	}
endif;

// Add gallery post id dynamically in TinyMCE editor custom button.
if ( ! function_exists( 'pegall_tinymce_shortcode_list_id' ) ) :
	/**
	 * Add gallery post IDs dynamically for TinyMCE.
	 *
	 * @return void
	 */
	function pegall_tinymce_shortcode_list_id() {
		$gposts = get_posts(
			array(
				'post_type'      => 'pelightbox_gallery',
				'post_status'    => 'publish',
				'posts_per_page' => -1,
			)
		);

		$tinyMCE_list_pegall = array();

		if ( $gposts ) {
			foreach ( $gposts as $gpost ) {
				$post_ID    = $gpost->ID;
				$post_title = ! empty( $gpost->post_title )
					? $gpost->post_title
					: sprintf(
						/* translators: %d: gallery post ID */
						esc_html__( 'Untitled gallery id - %d', 'pelightbox-gallery-slider' ),
						$post_ID
					);

				$tinyMCE_list_pegall[] = array(
					'text'  => esc_html( $post_title ),
					'value' => '[pelightboxgallery id="' . absint( $post_ID ) . '"]',
				);
			}
		} else {
			$tinyMCE_list_pegall[] = array(
				'text'  => esc_html__( 'No gallery found', 'pelightbox-gallery-slider' ),
				'value' => '',
			);
		}

		if ( is_admin() ) {
			?>
			<script type="text/javascript">
				var pegall_post_id = <?php echo wp_json_encode( $tinyMCE_list_pegall ); ?>;
			</script>
			<?php
		}
	}

	foreach ( array( 'post.php', 'post-new.php' ) as $hook ) {
		add_action( "admin_head-$hook", 'pegall_tinymce_shortcode_list_id' );
	}
endif;
