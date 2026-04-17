<?php
/*
 * All metabox create here.
 *
 * @link              https://pixelonetry.net
 * @since             1.0.0
 * @package           PeLightbox Gallery Slider wordpress plugin
 */

//add group fields 

/**
 * Hook in and add a metabox to demonstrate grouped fields
 */
if (!function_exists('pegall_meta_group')) :
	function pegall_meta_group()
	{
		/**
		 *  PeLightbox Gallery Slider meta field groups
		 */
		$pelightbox_gallery_meta = new_cmb2_box(array(
			'id'           => 'm_gallery',
			'title'        => __('Choose gallery type and click to add item', 'pelightbox-gallery-slider'),
			'object_types' => array('pelightbox_gallery',),
			'context'    => 'advanced',
			'priority'   => 'high',
			'closed'     => false,
			'tabs'      => array(

				'pegall_welcome' => array(
					'label' => __('Welcome tab', 'pelightbox-gallery-slider'),
					// 'show_on_cb' => 'cmb2_tabs_show_if_front_page',
					'icon'  => 'dashicons-format-image', // Dashicon
				),
				'simg' => array(
					'label' => __('Quick imaegs Gallery', 'pelightbox-gallery-slider'),
					// 'show_on_cb' => 'cmb2_tabs_show_if_front_page',
					'icon'  => 'dashicons-format-image', // Dashicon
				),
				'image' => array(
					'label' => __('Slider', 'pelightbox-gallery-slider'),
					// 'show_on_cb' => 'cmb2_tabs_show_if_front_page',
					'icon'  => 'dashicons-images-alt2', // Dashicon
				),
				'customvideo'  => array(
					'label' => __('YouTube & Vimeo Gallery', 'pelightbox-gallery-slider'),
					'icon'  => 'dashicons-video-alt', // Dashicon
				),
				'youtubee'  => array(
					'label' => __('YouTube & Vimeo Lightbox Gallery', 'pelightbox-gallery-slider'),
					'icon'  => 'dashicons-video-alt2', // Dashicon
				),
				'cvideo'    => array(
					'label' => __('Custom Video Gallery', 'pelightbox-gallery-slider'),
					'icon'  => 'dashicons-video-alt', // Custom icon, using image
				),
				/*'portgal' => array(
					'label' => __('Portfolio Gallery', 'pelightbox-gallery-slider'),
					// 'show_on_cb' => 'cmb2_tabs_show_if_front_page',
					'icon'  => 'dashicons-portfolio', // Dashicon
				),*/
				'covgal'    => array(
					'label' => __('Cover Gallery', 'pelightbox-gallery-slider'),
					'icon'  => 'dashicons-welcome-view-site', // Custom icon, using image
				),
				/*'css'    => array(
					'label' => __('Custom css', 'pelightbox-gallery-slider'),
					'icon'  => 'dashicons-admin-generic', // Custom icon, using image
				),*/
				'donation'    => array(
					'label' => __('Upgrade pro', 'pelightbox-gallery-slider'),
					'icon'  => 'dashicons-visibility', // Custom icon, using image
				),
			),
		));

		/*
	* welcome tab
	*
	*/

	
		$welcome_title = __('Welcome PeLightbox Gallery Slider', 'pelightbox-gallery-slider');
		$upgrade_text = __('Upgrade To Pro', 'pelightbox-gallery-slider');
		$tab_select_text = __('Select your gallery tab', 'pelightbox-gallery-slider');
		$tab_note_text = __('Only add gallery items in your selected gallery and ignore all other tabs.', 'pelightbox-gallery-slider');

		$image_url = plugin_dir_url(dirname(__FILE__)) . 'images/image-small.png';

		$desc_html = '
		<div class="pegallwelcome-text"> 
			<div class="pegallwel-img" style="margin-top: 20px"> 
				<img src="' . esc_url($image_url) . '" alt="" />
			</div>
			<div class="pegallwel-text">
				<h1>' . esc_html($welcome_title) . '</h1>
				<a target="_blank" class="pegall-pro-link" href="https://pixelonetry.com/downloads/pelightbox-gallery-slider-slideshow-carousel-image-and-video-gallery-wordpress-plugin/">' . esc_html($upgrade_text) . '</a>
				<h3>' . esc_html($tab_select_text) . '</h3>
				<p>' . esc_html($tab_note_text) . '</p> 
			</div>
		</div>';

		$pelightbox_gallery_meta->add_field(array(
			'name'       => '',
			'desc'       => $desc_html,
			'id'         => 'pegall_wel',
			'type'       => 'text',
			'tab'        => 'pegall_welcome',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_row_cb'),
		));


	/*
	* Simple image gallery
	*
	*/
		$pelightbox_gallery_meta->add_field(array(
			//'name' => esc_html__('Gallery Type', 'pelightbox-gallery-slider'),
			'name' => '',
			'id'   => 'simg_type',
			'type' => 'radio_image',
			'tab'  => 'simg',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_row_cb'),
			'options' => array(
				'img_add' => __('Add gallery images', 'pelightbox-gallery-slider'),
				'img_set'   => __('Quick gallery settings', 'pelightbox-gallery-slider'),
			),
			'default' => 'img_add',

		));

		$pelightbox_gallery_meta->add_field(array(
			'name' => __('Add Gallery Images', 'pelightbox-gallery-slider'),
			'desc' => __('You can add all gallery images by this options. It\'s quick and easy.', 'pelightbox-gallery-slider'),
			'id'   => 'simple_imgs',
			'type' => 'file_list',
			'tab'  => 'simg',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_row_cb'),
			'attributes' => array(
				'data-conditional-id' => 'simg_type',
				'data-conditional-value' => 'img_add',

			),

		));

		$simage_group_id = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'simg_main',
			'type'        => 'group',
			'tab'  => 'simg',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Quick Image gallery settings', 'pelightbox-gallery-slider'),
				'closed'     => false,
			),

		));


		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Image gallery layout', 'pelightbox-gallery-slider'),
			'desc'             => __('Select image gallery layout grid or leave default.', 'pelightbox-gallery-slider'),
			'id'               => 'simg_layout_type',
			'type'             => 'pw_select',
			'default'          => 'grid_layout',
			'options'          => array(
				'normal_layout'   => __('Default Gallery', 'pelightbox-gallery-slider'),
				'grid_layout'   => __('Grid Layout', 'pelightbox-gallery-slider'),
				'pro1'   => __('Carousel slider (Available in pro)', 'pelightbox-gallery-slider'),
				'pro2'   => __('Cover Gallery (Available in pro)', 'pelightbox-gallery-slider'),

			),

		));

		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Shutter Mode', 'pelightbox-gallery-slider'),
			'desc'             => __('If shutter is make gallery lightbox fullscreen (This Feature Available only Pro Version)', 'pelightbox-gallery-slider'),
			'id'               => 'simg_shutter',
			'type'	           => 'switch',
			'default'          => 'no',
			'attributes' => array(
				'data-conditional-id' => 'simg_layout_type',
				'data-conditional-value' => wp_json_encode(array('normal_layout', 'grid_layout')),

			),

		));

		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Zoom Black And White Effect', 'pelightbox-gallery-slider'),
			'desc'             => __('For active this function is required activate shutter mode (This Feature Available only Pro Version)', 'pelightbox-gallery-slider'),
			'id'               => 'simg_flare_zoom',
			'type'	           => 'switch',
			'default'          => 'no',
			'attributes' => array(
				'data-conditional-id' => 'simg_layout_type',
				'data-conditional-value' => wp_json_encode(array('normal_layout', 'grid_layout')),

			),

		));

		
		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Thumbnail Width', 'pelightbox-gallery-slider'),
			'desc'             => __('Image Thumbnail Widht', 'pelightbox-gallery-slider'),
			'id'               => 'simg_thumbnaul_weight',
			'type'	           => 'text',
			'default'          => '320',
			'attributes' => array(
				'data-conditional-id' => 'simg_layout_type',
				'data-conditional-value' => wp_json_encode(array('grid_layout')),

			),

		));

		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Thumbnail Height', 'pelightbox-gallery-slider'),
			'desc'             => __('Image Thumbnail Height', 'pelightbox-gallery-slider'),
			'id'               => 'simg_thumbnaul_height',
			'type'	           => 'text',
			'default'          => 'auto',
			'attributes' => array(
				'data-conditional-id' => 'simg_layout_type',
				'data-conditional-value' => wp_json_encode(array('grid_layout')),

			),

		));

		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Images height', 'pelightbox-gallery-slider'),
			'desc'             => __('Set image height. Image height only work fixed height layout and fixed height carosuel.', 'pelightbox-gallery-slider'),
			'id'               => 'simg_custom_height',
			'type'        => 'own_slider',
			'min'         => '0',
			'max'         => '1000',
			'default'     => '220', // start value
			'value_label' => __('px:', 'pelightbox-gallery-slider'),
			'attributes' => array(
				'data-conditional-id' => 'simg_layout_type',
				'data-conditional-value' => wp_json_encode(array('normal_layout', 'carousel_fixed')),

			),

		));


		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Image size', 'pelightbox-gallery-slider'),
			'desc'             => __('Set image size. image size randomly set in the masonary image layout . ', 'pelightbox-gallery-slider'),
			'id'               => 'simg_img_size',
			'type'             => 'pw_select',
			'default'          => 'full',
			'options'          => array(
				'thumbnail' => __('Thumbnail ( 150px x 150px hard cropped )  ', 'pelightbox-gallery-slider'),
				'medium'   => __(' Medium ( 300px x 300px hard cropped )  ', 'pelightbox-gallery-slider'),
				'pegall-medium'   => __(' Extra medium ( 450px x 450px )  ', 'pelightbox-gallery-slider'),
				'pegall-large'   => __(' Large medium ( 600px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-horizontal'   => __(' horizontal( 1000px x 500px )  ', 'pelightbox-gallery-slider'),
				'pegall-hlarge'   => __(' Large horizontal ( 1400px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-vertical'   => __(' Vertical ( 600px x 900px )  ', 'pelightbox-gallery-slider'),
				'large' => __('Large ( 1024px x 1024px max height 1024px )', 'pelightbox-gallery-slider'),
				'full'     => __('Full (original size uploaded)', 'pelightbox-gallery-slider'),

			),
			'attributes' => array(
				'data-conditional-id' => 'simg_layout_type',
				'data-conditional-value' => wp_json_encode(array('carousel_slider', 'grid_layout',)),

			),

		));

		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Image gallery lightbox', 'pelightbox-gallery-slider'),
			'desc'             => __('You may set lightbox only overlay or lihghtbox and link overlay or set image only gallery.', 'pelightbox-gallery-slider'),
			'id'               => 'simg_lightbox',
			'type'             => 'pw_select',
			'default'          => 'light_show',
			'options'          => array(
				'light_show'   => __('Lightbox active', 'pelightbox-gallery-slider'),
				'light_hide'   => __('Lightbox hide', 'pelightbox-gallery-slider'),

			),

		));

		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Images horizonal margin', 'pelightbox-gallery-slider'),
			'desc'             => __('Set image horizonal margin.  Between images thumbnaIl', 'pelightbox-gallery-slider'),
			'id'               => 'simg_img_margin',
			'type'        => 'own_slider',
			'min'         => '0',
			'max'         => '100',
			'default'     => '1', // start value
			'value_label' => __('px:', 'pelightbox-gallery-slider'),
			'attributes' => array(
				'data-conditional-id' => 'simg_layout_type',
				'data-conditional-value' => wp_json_encode(array('masonry_layout', 'masonry_layout_two', 'masonry_layout_three', 'grid_layout')),

			),
		));

		$pelightbox_gallery_meta->add_group_field($simage_group_id, array(
			'name'             => __('Images Vertical margin', 'pelightbox-gallery-slider'),
			'desc'             => __('Set image Vertical margin.  Between images thumbnaIl', 'pelightbox-gallery-slider'),
			'id'               => 'simg_img_vertiacal_margin',
			'type'        => 'own_slider',
			'min'         => '0',
			'max'         => '100',
			'default'     => '1', // start value
			'value_label' => __('px:', 'pelightbox-gallery-slider'),
			'attributes' => array(
				'data-conditional-id' => 'simg_layout_type',
				'data-conditional-value' => wp_json_encode(array('masonry_layout', 'masonry_layout_two', 'masonry_layout_three', 'grid_layout')),

			),
		));

		/*
	 * Advance Image all meta options set here.
	 */
		$pelightbox_gallery_meta->add_field(array(
			'name' => '',
			'id'   => 'adimg_type',
			'type' => 'radio_image',
			'tab'  => 'image',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_row_cb'),
			'options' => array(
				'img_add' => __('Add Images', 'pelightbox-gallery-slider'),
				'img_set'   => __('Slider Settings', 'pelightbox-gallery-slider'),
			),
			'default' => 'img_add',

		));
		$image_group_id = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'img_main',
			'type'        => 'group',
			'tab'  => 'image',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
			'before_group'       => '<div id="pegall_adimg">',
			'after_group'        => '</div>',
			'options'     => array(
				'group_title'   => __('Slider item {#}', 'pelightbox-gallery-slider'),
				'sortable'          => true,
				'add_button'    => __('Add more', 'pelightbox-gallery-slider'),
				'remove_button' => __('Remove Entry', 'pelightbox-gallery-slider'),
			),
		));

		$pelightbox_gallery_meta->add_group_field($image_group_id, array(
			'name' => __('Enter gallery item title', 'pelightbox-gallery-slider'),
			'desc' => __('Set Your gallery item title here.', 'pelightbox-gallery-slider'),
			'id'   => 'image_title',
			'type' => 'text',
		));
		$pelightbox_gallery_meta->add_group_field($image_group_id, array(
			'name' => __('Set gallery Image', 'pelightbox-gallery-slider'),
			'desc' => __('This image show in front.Big size image good for masonry image layout.', 'pelightbox-gallery-slider'),
			'id'   => 'image_small',
			'type' => 'file',
		));
		$pelightbox_gallery_meta->add_group_field($image_group_id, array(
			'name' => '',
			'id'   => 'advance_options',
			'type' => 'radio_image',
			'options' => array(
				'show_adv' => __('Show advance options', 'pelightbox-gallery-slider'),
				'hide_adv'   => __('Hide advance options', 'pelightbox-gallery-slider'),
			),
			'default' => 'hide_adv',

		));

		$pelightbox_gallery_meta->add_group_field($image_group_id, array(
			'name' => __('Enter link url', 'pelightbox-gallery-slider'),
			'desc' => __('Please type or past your link url here. The link only show link only gallery.', 'pelightbox-gallery-slider'),
			'id'   => 'link_url',
			'type' => 'text_url',
			'attributes' => array(
				'data-conditional-id' => 'advance_options',
				'data-conditional-value' => 'show_adv',

			),

		));

		$pelightbox_gallery_meta->add_group_field($image_group_id, array(
			'name' => __('Set lightbox Image', 'pelightbox-gallery-slider'),
			'desc' => __('This image show when lightbox open.If you don\'t set this image, primery gallery image will be open lightbox.', 'pelightbox-gallery-slider'),
			'id'   => 'image_light',
			'type' => 'file',
			'attributes' => array(
				'data-conditional-id' => 'advance_options',
				'data-conditional-value' => 'show_adv',

			),

		));

		$pelightbox_gallery_meta->add_group_field($image_group_id, array(
			'name'       => __('Enter image lightbox caption', 'pelightbox-gallery-slider'),
			'desc' 		=> __('Set your lightbox caption.You can hide or show caption by lightbox settings.Default caption is item title', 'pelightbox-gallery-slider'),
			'id'         => 'img_caption',
			'type'       => 'text',
			'attributes' => array(
				'data-conditional-id' => 'advance_options',
				'data-conditional-value' => 'show_adv',

			),

		));

		$pelightbox_gallery_meta->add_group_field($image_group_id, array(
			'name'       => __('Enter button text', 'pelightbox-gallery-slider'),
			'desc' 		=> __('Button text must be small. <strong>Note:</strong> Button text only show lightbox only mode. Default button text is( view large ).', 'pelightbox-gallery-slider'),
			'id'         => 'img_btn_text',
			'type'       => 'text',
			'attributes' => array(
				'data-conditional-id' => 'advance_options',
				'data-conditional-value' => 'show_adv',

			),
		));

		// advance gallery settings
		$settings_group = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'settings_main',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Slider Settings', 'pelightbox-gallery-slider'), // since
				'closed'     => false,
			),
			'before_group'       => '<div id="settings_maintab">',
			'after_group'        => '</div>',
			'tab'  => 'image',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));


		$pelightbox_gallery_meta->add_group_field($settings_group, array(
			'name'             => __('Slider Type', 'pelightbox-gallery-slider'),
			'desc'             => __('Select slider type volo swipe, kenburn vista or vario.', 'pelightbox-gallery-slider'),
			'id'               => 'layout_type',
			'type'             => 'pw_select',
			'default'          => 'volo-swipe',
			'options'          => array(
				'volo-swipe'   => __('Slider - Volo (swipe)', 'pelightbox-gallery-slider'),
				//'masonry'   => __('masonry layout style one', 'pelightbox-gallery-slider'),
				'pro1'   => __('Ken Burn Slider - Vista (Pan/Zoom effect) (pro feature)', 'pelightbox-gallery-slider'),
				'pro2'   => __('Slider - Vario (CSS animations / video) (pro feature)', 'pelightbox-gallery-slider'),

			),
		));

		$pelightbox_gallery_meta->add_group_field($settings_group, array(
			'name'             => __('Full widht', 'pelightbox-gallery-slider'),
			'desc'             => __('Full Widht only available in pro verison.', 'pelightbox-gallery-slider'),
			'id'               => 'uniqe_fullwidht',
			'type'             => 'pw_select',
			'default'          => 'pro1',
			'options'          => array(
				'pro1'   => __('Only available in pro', 'pelightbox-gallery-slider'),
				'disable'  => __('Disable', 'pelightbox-gallery-slider'),

			),
		));

		
		$pelightbox_gallery_meta->add_group_field($settings_group, array(
			'name'             => __('Auto pause', 'pelightbox-gallery-slider'),
			'desc'             => __('Auto pause only available in pro verison.', 'pelightbox-gallery-slider'),
			'id'               => 'uniqe_autopause',
			'type'             => 'pw_select',
			'default'          => 'pro1',
			'options'          => array(
				'pro1'   => __('Only available in pro', 'pelightbox-gallery-slider'),
				'disable'  => __('Disable', 'pelightbox-gallery-slider'),

			),
		));

		$pelightbox_gallery_meta->add_group_field($settings_group, array(
			'name'             => __('Image size', 'pelightbox-gallery-slider'),
			'desc'             => __('Set image size. image size randomly set in the masonary image layout . ', 'pelightbox-gallery-slider'),
			'id'               => 'adimg_img_size',
			'type'             => 'pw_select',
			'default'          => 'full',
			'options'          => array(
				'default' => __('Thumbnail ( 150px x 150px hard cropped )  ', 'pelightbox-gallery-slider'),
				'thumbnail' => __('Thumbnail ( 150px x 150px hard cropped )  ', 'pelightbox-gallery-slider'),
				'medium'   => __(' Medium ( 300px x 300px hard cropped )  ', 'pelightbox-gallery-slider'),
				'pegall-medium'   => __(' Extra medium ( 450px x 450px )  ', 'pelightbox-gallery-slider'),
				'pegall-large'   => __(' Large medium ( 600px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-horizontal'   => __(' horizontal( 1000px x 500px )  ', 'pelightbox-gallery-slider'),
				'pegall-hlarge'   => __(' Large horizontal ( 1400px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-vertical'   => __(' Vertical ( 600px x 900px )  ', 'pelightbox-gallery-slider'),
				'large' => __('Large ( 1024px x 1024px max height 1024px )', 'pelightbox-gallery-slider'),
				'full'     => __('Full (original size uploaded)', 'pelightbox-gallery-slider'),

			),
			'attributes' => array(
				'data-conditional-id' => 'layout_type',
				'data-conditional-value' => wp_json_encode(array('volo-swipe', 'n_gallery')),

			)

		));

	/*
	 * portfolio gallery meta.
	 */
		$pelightbox_gallery_meta->add_field(array(
			'name' => '',
			'id'   => 'portfolio_type',
			'type' => 'radio_image',
			'tab'  => 'portfolio',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_row_cb'),
			'options' => array(
				'img_add' => __('Add portfolios', 'pelightbox-gallery-slider'),
				'img_set'   => __('Portfolio gallery Settings', 'pelightbox-gallery-slider'),
			),
			'default' => 'img_add',

		));
		$portfolio_group_id = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'portfo_main',
			'type'        => 'group',
			'tab'  => 'portfolio',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
			'before_group'       => '<div id="pegall_portfolio">',
			'after_group'        => '</div>',
			'options'     => array(
				'group_title'   => __('Portfolio gallery item {#}', 'pelightbox-gallery-slider'),
				'add_button'    => __('Add more', 'pelightbox-gallery-slider'),
				'remove_button' => __('Remove Entry', 'pelightbox-gallery-slider'),
				'sortable'          => true,
			),
		));

		$pelightbox_gallery_meta->add_group_field($portfolio_group_id, array(
			'name' => __('Enter portfolio title', 'pelightbox-gallery-slider'),
			'desc' => __('Portfolio item title write here.', 'pelightbox-gallery-slider'),
			'id'   => 'portfolio_title',
			'type' => 'text',
		));
		$pelightbox_gallery_meta->add_group_field($portfolio_group_id, array(
			'name' => __('Set Portfolio Image', 'pelightbox-gallery-slider'),
			'desc' => __('Set your portfolio image here.', 'pelightbox-gallery-slider'),
			'id'   => 'port_img',
			'type' => 'file',
		));
		$pelightbox_gallery_meta->add_group_field($portfolio_group_id, array(
			'name' => __('Enter portfolio link', 'pelightbox-gallery-slider'),
			'desc' => __('Enter your portfolio link here.', 'pelightbox-gallery-slider'),
			'id'   => 'port_link',
			'type' => 'text_url',

		));
		$pelightbox_gallery_meta->add_group_field($portfolio_group_id, array(
			'name' => '',
			'id'   => 'advance_options',
			'type' => 'radio_image',
			'options' => array(
				'show_adv' => __('Show advance options', 'pelightbox-gallery-slider'),
				'hide_adv'   => __('Hide advance options', 'pelightbox-gallery-slider'),
			),
			'default' => 'hide_adv',

		));



		$pelightbox_gallery_meta->add_group_field($portfolio_group_id, array(
			'name' => __('Set lightbox Image', 'pelightbox-gallery-slider'),
			'desc' => __('This image show when lightbox open.If you don\'t set this image, gallery image will be open lightbox.', 'pelightbox-gallery-slider'),
			'id'   => 'image_light',
			'type' => 'file',
			'attributes' => array(
				'data-conditional-id' => 'advance_options',
				'data-conditional-value' => 'show_adv',

			),

		));

		$pelightbox_gallery_meta->add_group_field($portfolio_group_id, array(
			'name'       => __('Enter image lightbox caption', 'pelightbox-gallery-slider'),
			'desc' 		=> __('Set your lightbox caption.You can hide or show caption by lightbox settings.Default caption is item title', 'pelightbox-gallery-slider'),
			'id'         => 'port_caption',
			'type'       => 'text',
			'attributes' => array(
				'data-conditional-id' => 'advance_options',
				'data-conditional-value' => 'show_adv',

			),

		));


		// advance gallery settings
		$port_settings_group = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'port_settings',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Portfolio gallery settings', 'pelightbox-gallery-slider'), // since
				'closed'     => false,
			),
			'before_group'       => '<div id="port_settings">',
			'after_group'        => '</div>',
			'tab'  => 'portfolio',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));


		$pelightbox_gallery_meta->add_group_field($port_settings_group, array(
			'name'             => __('Portfolio gallery type', 'pelightbox-gallery-slider'),
			'desc'             => __('Select image gallery layout masonry or fixed height.', 'pelightbox-gallery-slider'),
			'id'               => 'layout_type',
			'type'             => 'pw_select',
			'default'          => 'masonry',
			'options'          => array(
				'fixed'   => __('Fixed height gallery layout ', 'pelightbox-gallery-slider'),
				'masonry'   => __('masonry layout style one', 'pelightbox-gallery-slider'),
				'pro1'   => __('masonry layout style two (pro feature)', 'pelightbox-gallery-slider'),
				'pro2'   => __('masonry layout style three (pro feature)', 'pelightbox-gallery-slider'),

			),
		));
		$pelightbox_gallery_meta->add_group_field($port_settings_group, array(
			'name'             => __('Set images height', 'pelightbox-gallery-slider'),
			'desc'             => __('Set your image height. The height only work when you set fixed image.', 'pelightbox-gallery-slider'),
			'id'               => 'img_custom_height',
			'type'        => 'own_slider',
			'min'         => '0',
			'max'         => '1000',
			'default'     => '220', // start value
			'value_label' => __('px:', 'pelightbox-gallery-slider'),
			'attributes' => array(
				'data-conditional-id' => 'layout_type',
				'data-conditional-value' => 'fixed',

			)

		));
		$pelightbox_gallery_meta->add_group_field($port_settings_group, array(
			'name'             => __('Portfolio Image size', 'pelightbox-gallery-slider'),
			'desc'             => __('Set Portfolio image size. image size randomly set in the masonary image layout. ', 'pelightbox-gallery-slider'),
			'id'               => 'port_img_size',
			'type'             => 'pw_select',
			'default'          => 'pegall-medium',
			'options'          => array(
				'default' => __('Thumbnail ( 150px x 150px hard cropped )  ', 'pelightbox-gallery-slider'),
				'thumbnail' => __('Thumbnail ( 150px x 150px hard cropped )  ', 'pelightbox-gallery-slider'),
				'medium'   => __(' Medium ( 300px x 300px hard cropped )  ', 'pelightbox-gallery-slider'),
				'pegall-medium'   => __(' Extra medium ( 450px x 450px )  ', 'pelightbox-gallery-slider'),
				'pegall-large'   => __(' Large medium ( 600px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-horizontal'   => __(' horizontal( 1000px x 500px )  ', 'pelightbox-gallery-slider'),
				'pegall-hlarge'   => __(' Large horizontal ( 1400px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-vertical'   => __(' Vertical ( 600px x 900px )  ', 'pelightbox-gallery-slider'),
				'large' => __('Large ( 1024px x 1024px max height 1024px )', 'pelightbox-gallery-slider'),
				'full'     => __('Full (original size uploaded)', 'pelightbox-gallery-slider'),

			),
			'attributes' => array(
				'data-conditional-id' => 'layout_type',
				'data-conditional-value' => wp_json_encode(array('masonry_layout', 'fixed')),

			)

		));
		$pelightbox_gallery_meta->add_group_field($port_settings_group, array(
			'name'             => __('Portfolio image gallery column', 'pelightbox-gallery-slider'),
			'desc'             => __('Set image gallery column for this image gallery.', 'pelightbox-gallery-slider'),
			'id'               => 'uni_img_column',
			'type'             => 'pw_select',
			'default'          => 'default',
			'options'          => array(
				'default'  => __('Default', 'pelightbox-gallery-slider'),
				1  => __('one column', 'pelightbox-gallery-slider'),
				2  => __('Two column', 'pelightbox-gallery-slider'),
				3  => __('Three column', 'pelightbox-gallery-slider'),
				4  => __('Four column', 'pelightbox-gallery-slider'),

			),

		));

		$pelightbox_gallery_meta->add_group_field($port_settings_group, array(
			'name'             => __('Select hover animation', 'pelightbox-gallery-slider'),
			'desc'             => __('This hover animation only for this image gallery. <span style="color:red">Support 16 animation in pro version.</span> ', 'pelightbox-gallery-slider'),
			'id'               => 'uni_img_hover',
			'type'             => 'pw_select',
			'default'          => 'default',
			'options'          => array(
				'default' => __('Default', 'pelightbox-gallery-slider'),
				'ehover1' => __('Animation One', 'pelightbox-gallery-slider'),
				'ehover2'   => __('Animation Two', 'pelightbox-gallery-slider'),
				'ehover3'     => __('Animation Three', 'pelightbox-gallery-slider'),
				'ehover4'     => __('Animation Four', 'pelightbox-gallery-slider'),
				'ehover5'     => __('Animation Five', 'pelightbox-gallery-slider'),

			),

		));

		$pelightbox_gallery_meta->add_group_field($port_settings_group, array(
			'name'             => __('Gallery items order', 'pelightbox-gallery-slider'),
			'desc'             => __('You can set order ascending or descending.', 'pelightbox-gallery-slider'),
			'id'               => 'pegall_portfolio_order',
			'type'             => 'pw_select',
			'default'          => 'asc',
			'options'          => array(
				'asc'   => __('Ascending order', 'pelightbox-gallery-slider'),
				'desc'   => __('Descending order', 'pelightbox-gallery-slider'),

			),
		));

		$pelightbox_gallery_meta->add_group_field($port_settings_group, array(
			'name'             => __('Portfolio link open', 'pelightbox-gallery-slider'),
			'desc'             => __('You can portfolio link self tab or new tab.', 'pelightbox-gallery-slider'),
			'id'               => 'pegall_portfolio_link_tergat',
			'type'             => 'pw_select',
			'default'          => '_blank',
			'options'          => array(
				'_self'   => __('Self Tab', 'pelightbox-gallery-slider'),
				'_blank'   => __('New Tab', 'pelightbox-gallery-slider'),

			),
		));

		$pelightbox_gallery_meta->add_group_field($port_settings_group, array(
			'name'             => __('Item margin', 'pelightbox-gallery-slider'),
			'desc'             => __('The margin work right and bottom. The margin set by px.', 'pelightbox-gallery-slider'),
			'id'               => 'img_right_margin',
			'type'        => 'own_slider',
			'min'         => '0',
			'max'         => '50',
			'default'     => '0', // start value
			'value_label' => __('px:', 'pelightbox-gallery-slider'),

		));

		$pelightbox_gallery_meta->add_group_field($port_settings_group, array(
			'name'             => __('Load more button', 'pelightbox-gallery-slider'),
			'desc'             => __('Load more button only available in pro verison.', 'pelightbox-gallery-slider'),
			'id'               => 'uniqe_loadmore',
			'type'             => 'pw_select',
			'default'          => 'pro1',
			'options'          => array(
				'pro1'   => __('Only available in pro', 'pelightbox-gallery-slider'),
				'disable'  => __('Disable', 'pelightbox-gallery-slider'),

			),
		));



		/*
	 *Youtube all options meta set here.
	 */
		$pelightbox_gallery_meta->add_field(array(
			'name' => '',
			'id'   => 'youtube_type',
			'type' => 'radio_image',
			'tab'  => 'youtube',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_row_cb'),
			'options' => array(
				'you_add' => __('Add Youtube gallery video', 'pelightbox-gallery-slider'),
				'you_set'   => __('Youtube gallery settings', 'pelightbox-gallery-slider'),
			),
			'default' => 'you_add',

		));
		$Youtube_group_id = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'youtube_main',
			'type'        => 'group',
			'options'     => array(
				'group_title'   => __('Video gallery item  {#}', 'pelightbox-gallery-slider'),
				'add_button'    => __('Add more', 'pelightbox-gallery-slider'),
				'remove_button' =>  __('Remove', 'pelightbox-gallery-slider'),
				'closed'     => false,
				'sortable'      => true,
			),
			'before_group'       => '<div id="youtube_maintab">',
			'after_group'        => '</div>',
			'tab'  => 'youtube',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));

		$pelightbox_gallery_meta->add_group_field($Youtube_group_id, array(
			'name' => __('Enter Gallery item title', 'pelightbox-gallery-slider'),
			'desc' => __('Youtube Gallery item title enter here. ', 'pelightbox-gallery-slider'),
			'id'   => 'you_title',
			'type' => 'text',
			'allow' => array('url', 'attachment')

		));

		$pelightbox_gallery_meta->add_group_field($Youtube_group_id, array(
			'name'       => __('Youtube video link', 'pelightbox-gallery-slider'),
			'desc' 		=> __('Past or type Youtube video link. Go your Youtube url and copy link and past in this box.', 'pelightbox-gallery-slider'),
			'id'         => 'you_url',
			'type'       => 'oembed',
		));

		$pelightbox_gallery_meta->add_group_field($Youtube_group_id, array(
			'name' => '',
			'id'   => 'you_advance',
			'type' => 'radio_image',
			'options' => array(
				'show_adv' => __('Show advance options', 'pelightbox-gallery-slider'),
				'hide_adv'   => __('Hide advance options', 'pelightbox-gallery-slider'),
			),
			'default' => 'hide_adv',

		));

		$pelightbox_gallery_meta->add_group_field($Youtube_group_id, array(
			'name' => __('Set Youtube gallery image', 'pelightbox-gallery-slider'),
			'desc' => __('(optional) This image show in front. Default image is ( Youtube default image)', 'pelightbox-gallery-slider'),
			'id'   => 'you_image',
			'type' => 'file',
			'allow' => array('url', 'attachment'),
			'attributes' => array(
				'data-conditional-id' => 'you_advance',
				'data-conditional-value' => 'show_adv',

			),

		));

		$pelightbox_gallery_meta->add_group_field($Youtube_group_id, array(
			'name'       => __('Enter video lightbox caption', 'pelightbox-gallery-slider'),
			'desc' 		=> __('Set your lightbox caption.You can hide or show caption by lightbox settings.Default caption is item title', 'pelightbox-gallery-slider'),
			'id'         => 'You_caption',
			'type'       => 'text',
			'attributes' => array(
				'data-conditional-id' => 'you_advance',
				'data-conditional-value' => 'show_adv',

			),
		));

		$pelightbox_gallery_meta->add_group_field($Youtube_group_id, array(
			'name'       => __('Enter button text', 'pelightbox-gallery-slider'),
			'desc' 		=> __('Button text must be small.Default button text is( Show video )', 'pelightbox-gallery-slider'),
			'id'         => 'youtube_button',
			'type'       => 'text',
			'attributes' => array(
				'data-conditional-id' => 'you_advance',
				'data-conditional-value' => 'show_adv',

			),
		));

		//Youtube gallery settings
		$you_settings = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'you_settings',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Youtube gallery settings', 'pelightbox-gallery-slider'), // since
				'closed'     => false,
			),
			'before_group'       => '<div id="you_settings">',
			'after_group'        => '</div>',
			'tab'  => 'youtube',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));


		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Youtube gallery layout', 'pelightbox-gallery-slider'),
			'desc'             => __('Select image gallery layout masonry or fixed height.', 'pelightbox-gallery-slider'),
			'id'               => 'you_layout',
			'type'             => 'pw_select',
			'default'          => 'masonry',
			'options'          => array(
				'fixed'   => __('Fixed height gallery layout ', 'pelightbox-gallery-slider'),
				'masonry'   => __('Masonry layout style', 'pelightbox-gallery-slider'),

			),
		));
		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Set Youtube thumbnail height', 'pelightbox-gallery-slider'),
			'desc'             => __('Set Youtube video thumbnail height.', 'pelightbox-gallery-slider'),
			'id'               => 'thumb_height',
			'type'        => 'own_slider',
			'min'         => '0',
			'max'         => '1000',
			'default'     => '220', // start value
			'value_label' => __('px:', 'pelightbox-gallery-slider'),
			'attributes' => array(
				'data-conditional-id' => 'you_layout',
				'data-conditional-value' => 'fixed',

			)

		));
		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Video thumbnail size', 'pelightbox-gallery-slider'),
			'desc'             => __('Set image size. The image size only work in custom video thumbnail. ', 'pelightbox-gallery-slider'),
			'id'               => 'you_thumb_size',
			'type'             => 'pw_select',
			'default'          => 'pegall-medium',
			'options'          => array(
				'medium'   => __(' Medium ( 300px x 300px hard cropped )  ', 'pelightbox-gallery-slider'),
				'pegall-medium'   => __(' Extra medium ( 450px x 450px )  ', 'pelightbox-gallery-slider'),
				'pegall-large'   => __(' Large medium ( 600px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-horizontal'   => __(' horizontal( 1000px x 500px )  ', 'pelightbox-gallery-slider'),
				'pegall-hlarge'   => __(' Large horizontal ( 1400px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-vertical'   => __(' Vertical ( 600px x 900px )  ', 'pelightbox-gallery-slider'),

			),


		));

		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Video autoplay', 'pelightbox-gallery-slider'),
			'desc'             => __('You can show or hide active or hide autoplay.', 'pelightbox-gallery-slider'),
			'id'               => 'youtube_auto',
			'type'             => 'pw_select',
			'default'          => 'default',
			'options'          => array(
				'default'  => __('Default', 'pelightbox-gallery-slider'),
				'yes' => __('Active', 'pelightbox-gallery-slider'),
				'no'  => __('Hide', 'pelightbox-gallery-slider'),

			),

		));
		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Show video icon', 'pelightbox-gallery-slider'),
			'desc'             => __('You can show or hide video play icon.', 'pelightbox-gallery-slider'),
			'id'               => 'video_icon',
			'type'             => 'pw_select',
			'default'          => 'show',
			'options'          => array(
				'show' => __('Show', 'pelightbox-gallery-slider'),
				'hide'  => __('Hide', 'pelightbox-gallery-slider'),

			),

		));
		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Youtube gallery column', 'pelightbox-gallery-slider'),
			'desc'             => __('Set Youtbe gallery column for this Youtbe gallery.', 'pelightbox-gallery-slider'),
			'id'               => 'you_column',
			'type'             => 'pw_select',
			'default'          => 'default',
			'options'          => array(
				'default'  => __('Default', 'pelightbox-gallery-slider'),
				1  => __('one column', 'pelightbox-gallery-slider'),
				2  => __('Two column', 'pelightbox-gallery-slider'),
				3  => __('Three column', 'pelightbox-gallery-slider'),
				4  => __('Four column', 'pelightbox-gallery-slider'),

			),

		));
		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Select hover animation', 'pelightbox-gallery-slider'),
			'desc'             => __('This hover animation only for this Youtube gallery. <span style="color:red">Support 16 animation in pro version.</span>', 'pelightbox-gallery-slider'),
			'id'               => 'you_hover',
			'type'             => 'pw_select',
			'default'          => 'default',
			'options'          => array(
				'default' => __('Default', 'pelightbox-gallery-slider'),
				'ehover1' => __('Animation One', 'pelightbox-gallery-slider'),
				'ehover2'   => __('Animation Two', 'pelightbox-gallery-slider'),
				'ehover3'     => __('Animation Three', 'pelightbox-gallery-slider'),
				'ehover4'     => __('Animation Four', 'pelightbox-gallery-slider'),
				'ehover5'     => __('Animation Five', 'pelightbox-gallery-slider'),

			),

		));
		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Gallery items order', 'pelightbox-gallery-slider'),
			'desc'             => __('You can set order ascending or descending.', 'pelightbox-gallery-slider'),
			'id'               => 'pegall_you_order',
			'type'             => 'pw_select',
			'default'          => 'asc',
			'options'          => array(
				'asc'   => __('Ascending order', 'pelightbox-gallery-slider'),
				'desc'   => __('Descending order', 'pelightbox-gallery-slider'),

			),
		));
		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Item margin', 'pelightbox-gallery-slider'),
			'desc'             => __('The margin work right and bottom. The margin set by px.', 'pelightbox-gallery-slider'),
			'id'               => 'you_margin',
			'type'        => 'own_slider',
			'min'         => '0',
			'max'         => '50',
			'default'     => '0', // start value
			'value_label' => __('px:', 'pelightbox-gallery-slider'),

		));

		$pelightbox_gallery_meta->add_group_field($you_settings, array(
			'name'             => __('Load more button for this gallery', 'pelightbox-gallery-slider'),
			'desc'             => __('Load more button only available in pro verison.', 'pelightbox-gallery-slider'),
			'id'               => 'you_loadmore',
			'type'             => 'pw_select',
			'default'          => 'pro1',
			'options'          => array(
				'pro1'   => __('Only available in pro', 'pelightbox-gallery-slider'),
				'disable'  => __('Disable', 'pelightbox-gallery-slider'),

			),
		));

	  /*
	 *Custom Video inline video all options meta set here.
	 */
		$pelightbox_gallery_meta->add_field(array(
			'name' => '',
			'id'   => 'customvideo_type',
			'type' => 'radio_image',
			'tab'  => 'customvideo',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_row_cb'),
			'options' => array(
				'you_add' => __('Add Custom Video gallery video', 'pelightbox-gallery-slider'),
				'you_set'   => __('Custom Video gallery settings', 'pelightbox-gallery-slider'),
			),
			'default' => 'you_add',

		));
		$Customvideo_group_id = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'customvideo_main',
			'type'        => 'group',
			'options'     => array(
				'group_title'   => __('Video gallery item  {#}', 'pelightbox-gallery-slider'),
				'add_button'    => __('Add more', 'pelightbox-gallery-slider'),
				'remove_button' =>  __('Remove', 'pelightbox-gallery-slider'),
				'closed'     => false,
				'sortable'      => true,
			),
			'before_group'       => '<div id="customvideo_maintab">',
			'after_group'        => '</div>',
			'tab'  => 'customvideo',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));

		$pelightbox_gallery_meta->add_group_field($Customvideo_group_id, array(
			'name' => __('Enter Gallery item title', 'pelightbox-gallery-slider'),
			'desc' => __('Custom Video Gallery item title enter here. ', 'pelightbox-gallery-slider'),
			'id'   => 'you_title',
			'type' => 'text',
			'allow' => array('url', 'attachment')

		));

		$pelightbox_gallery_meta->add_group_field($Customvideo_group_id, array(
			'name'       => __('Custom Video video link', 'pelightbox-gallery-slider'),
			'desc' 		=> __('Past or type Custom Video video link. Go your Custom Video url and copy link and past in this box.', 'pelightbox-gallery-slider'),
			'id'         => 'cvideo_url',
			'type'       => 'oembed',
		));

		$pelightbox_gallery_meta->add_group_field($Customvideo_group_id, array(
			'name' => '',
			'id'   => 'you_advance',
			'type' => 'radio_image',
			'options' => array(
				'show_adv' => __('Show advance options', 'pelightbox-gallery-slider'),
				'hide_adv'   => __('Hide advance options', 'pelightbox-gallery-slider'),
			),
			'default' => 'hide_adv',

		));

		$pelightbox_gallery_meta->add_group_field($Customvideo_group_id, array(
			'name' => __('(Pro Features) Set Custom Video gallery image', 'pelightbox-gallery-slider'),
			'desc' => __('Available in Pro version (optional). This image is displayed at the front. The default image is the Custom Video Default Image.', 'pelightbox-gallery-slider'),
			'id'   => 'cvideo_image',
			'type' => 'file',
			'allow' => array('url', 'attachment'),
			'attributes' => array(
				'data-conditional-id' => 'you_advance',
				'data-conditional-value' => 'show_adv',

			),

		));

		//Custom Video gallery settings
		$cvideo_settings = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'cvideo_settings',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Custom Video gallery settings', 'pelightbox-gallery-slider'), // since
				'closed'     => false,
			),
			'before_group'       => '<div id="cvideo_settings">',
			'after_group'        => '</div>',
			'tab'  => 'customvideo',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));

		$pelightbox_gallery_meta->add_group_field($cvideo_settings, array(
			'name'             => __('Video gallery column', 'pelightbox-gallery-slider'),
			'desc'             => __('Set Inline Video gallery column for this video gallery.', 'pelightbox-gallery-slider'),
			'id'               => 'cvideo_column',
			'type'             => 'pw_select',
			'default'          => 'default',
			'options'          => array(
				//'default'  => __('Default', 'pelightbox-gallery-slider'),
				1  => __('One column', 'pelightbox-gallery-slider'),
				2  => __('Two column', 'pelightbox-gallery-slider'),
				'pro3'   => __('Three column (pro feature)', 'pelightbox-gallery-slider'),
				'pro4'  => __('Four column (pro feature)', 'pelightbox-gallery-slider'),
			),

		));


	 /*
	 * Iframe gallery  meta options.
	 */
		$pelightbox_gallery_meta->add_field(array(
			'name' => '',
			'id'   => 'iframe_type',
			'type' => 'radio_image',
			'tab'  => 'iframe',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_row_cb'),
			'options' => array(
				'iframe_add' => __('Add iframe gallery url', 'pelightbox-gallery-slider'),
				'iframe_set'   => __('iframe gallery settings', 'pelightbox-gallery-slider'),
			),
			'default' => 'iframe_add',

		));
		$iframe_group_id = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'iframe_main',
			'type'        => 'group',
			'options'     => array(
				'group_title'   => __('iframe gallery item  {#}', 'pelightbox-gallery-slider'), // since
				'add_button'    => __('Add more', 'pelightbox-gallery-slider'),
				'remove_button' =>  __('Remove', 'pelightbox-gallery-slider'),
				'closed'     => false,
				'sortable'      => true,
			),
			'before_group'       => '<div id="iframe_maintab">',
			'after_group'        => '</div>',
			'tab'  => 'iframe',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));
		$pelightbox_gallery_meta->add_group_field($iframe_group_id, array(
			'name' => __('Enter gallery item title', 'pelightbox-gallery-slider'),
			'desc' => __('Iframe gallery item title enter here.', 'pelightbox-gallery-slider'),
			'id'   => 'iframe_title',
			'type' => 'text',
		));
		$pelightbox_gallery_meta->add_group_field($iframe_group_id, array(
			'name' => __('Set Iframe gallery image', 'pelightbox-gallery-slider'),
			'desc' => __('This image show in front.Image size (300*300) for 4 column,(450*450) for 3 column, (600*600) for 2 column.All images use same size for better view.', 'pelightbox-gallery-slider'),
			'id'   => 'Iframe_image',
			'type' => 'file',
		));
		$pelightbox_gallery_meta->add_group_field($iframe_group_id, array(
			'name'       => __('Enter page url', 'pelightbox-gallery-slider'),
			'desc'        =>  __('Copy your webpage url and past this box.', 'pelightbox-gallery-slider'),
			'id'         => 'iframe_url',
			'type'       => 'text_url',
		));
		$pelightbox_gallery_meta->add_group_field($iframe_group_id, array(
			'name' => '',
			'id'   => 'iframe_advance',
			'type' => 'radio_image',
			'options' => array(
				'show_adv' => __('Show advance options', 'pelightbox-gallery-slider'),
				'hide_adv'   => __('Hide advance options', 'pelightbox-gallery-slider'),
			),
			'default' => 'hide_adv',

		));
		$pelightbox_gallery_meta->add_group_field($iframe_group_id, array(
			'name'       => __('Enter lightbox iframe caption', 'pelightbox-gallery-slider'),
			'desc' => __('Set your lightbox caption.You can hide or show caption by lightbox settings.Default caption is item title', 'pelightbox-gallery-slider'),
			'id'         => 'iframe_caption',
			'type'       => 'text',
			'attributes' => array(
				'data-conditional-id' => 'iframe_advance',
				'data-conditional-value' => 'show_adv',

			),
		));

		$pelightbox_gallery_meta->add_group_field($iframe_group_id, array(
			'name'       => __('Enter button text', 'pelightbox-gallery-slider'),
			'desc' => __('Button text must be small.Default button text is( SHOW IFRAME )', 'pelightbox-gallery-slider'),
			'id'         => 'iframe_button',
			'type'       => 'text',
			'attributes' => array(
				'data-conditional-id' => 'iframe_advance',
				'data-conditional-value' => 'show_adv',

			),
		));

		//iframe gallery settings
		$iframe_settings = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'iframe_settings',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('iframe gallery settings', 'pelightbox-gallery-slider'),
				'closed'     => false,
			),
			'before_group'       => '<div id="iframe_settings">',
			'after_group'        => '</div>',
			'tab'  => 'iframe',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));


		$pelightbox_gallery_meta->add_group_field($iframe_settings, array(
			'name'             => __('iframe gallery layout', 'pelightbox-gallery-slider'),
			'desc'             => __('Select iframe gallery layout masonry or fixed height.', 'pelightbox-gallery-slider'),
			'id'               => 'iframe_layout',
			'type'             => 'pw_select',
			'default'          => 'masonry',
			'options'          => array(
				'fixed'   => __('Fixed height gallery layout ', 'pelightbox-gallery-slider'),
				'masonry'   => __('Masonry layout', 'pelightbox-gallery-slider'),

			),
		));
		$pelightbox_gallery_meta->add_group_field($iframe_settings, array(
			'name'             => __('Set iframe thumbnail height', 'pelightbox-gallery-slider'),
			'desc'             => __('Set iframe video thumbnail height.', 'pelightbox-gallery-slider'),
			'id'               => 'iframe_height',
			'type'        => 'own_slider',
			'min'         => '0',
			'max'         => '1000',
			'default'     => '220', // start value
			'value_label' => __('px:', 'pelightbox-gallery-slider'),
			'attributes' => array(
				'data-conditional-id' => 'iframe_layout',
				'data-conditional-value' => 'fixed',

			)

		));
		$pelightbox_gallery_meta->add_group_field($iframe_settings, array(
			'name'             => __('iframe thumbnail size', 'pelightbox-gallery-slider'),
			'desc'             => __('Set image size. image size set for iframe gallery. ', 'pelightbox-gallery-slider'),
			'id'               => 'iframe_thumb_size',
			'type'             => 'pw_select',
			'default'          => 'pegall-medium',
			'options'          => array(
				'medium'   => __(' Medium ( 300px x 300px hard cropped )  ', 'pelightbox-gallery-slider'),
				'pegall-medium'   => __(' Extra medium ( 450px x 450px )  ', 'pelightbox-gallery-slider'),
				'pegall-large'   => __(' Large medium ( 600px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-horizontal'   => __(' horizontal( 1000px x 500px )  ', 'pelightbox-gallery-slider'),
				'pegall-hlarge'   => __(' Large horizontal ( 1400px x 600px )  ', 'pelightbox-gallery-slider'),
				'pegall-vertical'   => __(' Vertical ( 600px x 900px )  ', 'pelightbox-gallery-slider'),

			),


		));

		$pelightbox_gallery_meta->add_group_field($iframe_settings, array(
			'name'             => __('Vimeo gallery column', 'pelightbox-gallery-slider'),
			'desc'             => __('Set iframe gallery column for this iframe gallery.', 'pelightbox-gallery-slider'),
			'id'               => 'iframe_column',
			'type'             => 'pw_select',
			'default'          => 'default',
			'options'          => array(
				'default'  => __('Default', 'pelightbox-gallery-slider'),
				1  => __('one column', 'pelightbox-gallery-slider'),
				2  => __('Two column', 'pelightbox-gallery-slider'),
				3  => __('Three column', 'pelightbox-gallery-slider'),
				4  => __('Four column', 'pelightbox-gallery-slider'),

			),

		));


		$pelightbox_gallery_meta->add_group_field($iframe_settings, array(
			'name'             => __('Select hover animation', 'pelightbox-gallery-slider'),
			'desc'             => __('This hover animation only for this iframe gallery. <span style="color:red">Support 16 animation in pro version.</span>', 'pelightbox-gallery-slider'),
			'id'               => 'iframe_hover',
			'type'             => 'pw_select',
			'default'          => 'default',
			'options'          => array(
				'default' => __('Default', 'pelightbox-gallery-slider'),
				'ehover1' => __('Animation One', 'pelightbox-gallery-slider'),
				'ehover2'   => __('Animation Two', 'pelightbox-gallery-slider'),
				'ehover3'     => __('Animation Three', 'pelightbox-gallery-slider'),
				'ehover4'     => __('Animation Four', 'pelightbox-gallery-slider'),
				'ehover5'     => __('Animation Five', 'pelightbox-gallery-slider'),

			),

		));
		$pelightbox_gallery_meta->add_group_field($iframe_settings, array(
			'name'             => __('Gallery items order', 'pelightbox-gallery-slider'),
			'desc'             => __('You can set order ascending or descending.', 'pelightbox-gallery-slider'),
			'id'               => 'pegall_iframe_order',
			'type'             => 'pw_select',
			'default'          => 'asc',
			'options'          => array(
				'asc'   => __('Ascending order', 'pelightbox-gallery-slider'),
				'desc'   => __('Descending order', 'pelightbox-gallery-slider'),

			),
		));

		$pelightbox_gallery_meta->add_group_field($iframe_settings, array(
			'name'             => __('Item margin', 'pelightbox-gallery-slider'),
			'desc'             => __('The margin work right and bottom. The margin set by px.', 'pelightbox-gallery-slider'),
			'id'               => 'iframe_margin',
			'type'        => 'own_slider',
			'min'         => '0',
			'max'         => '50',
			'default'     => '0', // start value
			'value_label' => __('px:', 'pelightbox-gallery-slider'),

		));

		$pelightbox_gallery_meta->add_group_field($iframe_settings, array(
			'name'             => __('Load more button for this gallery', 'pelightbox-gallery-slider'),
			'desc'             => __('Load more button only available in pro verison.', 'pelightbox-gallery-slider'),
			'id'               => 'iframe_loadmore',
			'type'             => 'pw_select',
			'default'          => 'pro1',
			'options'          => array(
				'pro1'   => __('Only available in pro', 'pelightbox-gallery-slider'),
				'disable'  => __('Disable', 'pelightbox-gallery-slider'),

			),
		));

		/*
	 * Custom css field.
	 */

		$pelightbox_gallery_meta->add_field(array(
			'name'             => __('Custom css', 'pelightbox-gallery-slider'),
			'desc'             => __('Enter your custom css code here.This css code only for this gallery.', 'pelightbox-gallery-slider'),
			'id'               => 'custom_css',
			'type'             => 'textarea_code',
			'default'          => '',
			'tab'  => 'css',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_row_cb'),


		));

		$portf_gallery = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'portf_gallery',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Portfolio Gallery', 'pelightbox-gallery-slider'), // since
				'closed'     => false,
			),
			'before_group'       => '<div id="tab_gallery">',
			'after_group'        => '</div>',
			'tab'  => 'portgal',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));
		$image_url = plugin_dir_url(dirname(__FILE__)) . 'images/portfolio-gallery.png';
		$demo_link = esc_url('#');
		$demo_text = __('Show portfolio gallery demo', 'pelightbox-gallery-slider');

		$desc_html = '
		<div class="pegallhelp-text"> 
			<a href="https://pixelonetry.com/downloads/pelightbox-gallery-slider-slideshow-carousel-image-and-video-gallery-wordpress-plugin/" target="_blank">
				<img src="' . esc_url($image_url) . '" alt="pro image" />
			</a><br>
			<a href="' . $demo_link . '" target="_blank" class="pegall-demo-link sr-button sr-button1 small-button">' . esc_html($demo_text) . '</a>
		</div>';

		$pelightbox_gallery_meta->add_group_field($portf_gallery, array(
			'name' => '',
			'desc' => $desc_html,
			'id'   => 'tab_gal',
			'type' => 'text',
		));

		$yout_vimeo_gallery = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'youtu_vim_video_gallery',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Youtube & Vimeo Gallery', 'pelightbox-gallery-slider'), // since
				'closed'     => false,
			),
			'before_group'       => '<div id="tab_gallery">',
			'after_group'        => '</div>',
			'tab'  => 'youtubee',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));
		$image_url = plugin_dir_url(dirname(__FILE__)) . 'images/gallery-youtube-vimeo.png';
		$demo_link = esc_url('https://pixelonetry.com/pelightbox/youtube-vimeo-inline-gallery/');
		$demo_text = __('Show YouTube & Vimeo gallery pro demo', 'pelightbox-gallery-slider');

		$demo_link2 = esc_url('https://pixelonetry.com/pelightbox/youtube-and-vimeo-lightbox-video-gallery/');
		$demo_text2 = __('Show YouTube & Vimeo Lightbox gallery demo', 'pelightbox-gallery-slider');

		$desc_html = '
		<div class="pegallhelp-text"> 
			<a href="https://pixelonetry.com/downloads/pelightbox-gallery-slider-slideshow-carousel-image-and-video-gallery-wordpress-plugin/" target="_blank">
				<img src="' . esc_url($image_url) . '" alt="pro image" />
			</a>
			<a href="' . $demo_link . '" target="_blank" class="pegall-demo-link sr-button sr-button3 small-button">'
				. esc_html($demo_text) . 
			'</a>

			<a href="' . $demo_link2 . '" target="_blank" class="pegall-demo-link sr-button sr-button3 small-button">'
				. esc_html($demo_text2) . 
			'</a>

		</div>';

		$pelightbox_gallery_meta->add_group_field($yout_vimeo_gallery, array(
			'name' => '',
			'desc' => $desc_html,
			'id'   => 'tab_gal',
			'type' => 'text',
		));

		$castom_video = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'castom_video',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Custom Video Gallery', 'pelightbox-gallery-slider'), // since
				'closed'     => false,
			),
			'before_group'       => '<div id="tab_gallery">',
			'after_group'        => '</div>',
			'tab'  => 'cvideo',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));
		$image_url = plugin_dir_url(dirname(__FILE__)) . 'images/gallery-custom-video.png';
		$demo_link = esc_url('https://pixelonetry.com/pelightbox/custom-video-gallery/');
		$demo_text = __('Show custom video gallery demo', 'pelightbox-gallery-slider');
		$alt_text  = __('Pro image', 'pelightbox-gallery-slider'); // optional

		$desc_html = '
		<div class="pegallhelp-text"> 
			<a href="https://pixelonetry.com/downloads/pelightbox-gallery-slider-slideshow-carousel-image-and-video-gallery-wordpress-plugin/" target="_blank">
				<img src="' . esc_url($image_url) . '" alt="' . esc_attr($alt_text) . '" />
			</a><br>
			<a href="' . $demo_link . '" target="_blank" class="pegall-demo-link sr-button sr-button3 small-button">'
				. esc_html($demo_text) .
			'</a>
		</div>';

		$pelightbox_gallery_meta->add_group_field($castom_video, array(
			'name' => '',
			'desc' => $desc_html,
			'id'   => 'tab_gal',
			'type' => 'text',
		));


		$cov_gallery = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'cov_gallery',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Cover Gallery', 'pelightbox-gallery-slider'), // since
				'closed'     => false,
			),
			'before_group'       => '<div id="tab_gallery">',
			'after_group'        => '</div>',
			'tab'  => 'covgal',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));
		$image_url = plugin_dir_url(dirname(__FILE__)) . 'images/cover-gallery.png';
		$demo_link = esc_url('https://pixelonetry.com/pelightbox/cover-gallery-premium/');
		$demo_text = __('Show cover gallery demo', 'pelightbox-gallery-slider');
		$alt_text  = __('Pro image', 'pelightbox-gallery-slider'); // Optional, for accessibility

		$desc_html = '
		<div class="pegallhelp-text"> 
			<a href="https://pixelonetry.com/downloads/pelightbox-gallery-slider-slideshow-carousel-image-and-video-gallery-wordpress-plugin/" target="_blank">
				<img src="' . esc_url($image_url) . '" alt="' . esc_attr($alt_text) . '" />
			</a><br>
			<a href="' . $demo_link . '" target="_blank" class="pegall-demo-link sr-button sr-button3 small-button">'
				. esc_html($demo_text) .
			'</a>
		</div>';

		$pelightbox_gallery_meta->add_group_field($cov_gallery, array(
			'name' => '',
			'desc' => $desc_html,
			'id'   => 'tab_gal',
			'type' => 'text',
		));

		$help_groupe = $pelightbox_gallery_meta->add_field(array(
			'id'          => 'pegall_help',
			'type'        => 'group',
			'repeatable'  => false,
			'options'     => array(
				'group_title'   => __('Upgrade', 'pelightbox-gallery-slider'), // since
				'closed'     => false,
			),
			'before_group'       => '<div id="pegall_helptab">',
			'after_group'        => '</div>',
			'tab'  => 'donation',
			'render_row_cb' => array('CMB2_Tabs', 'tabs_render_group_row_cb'),
		));
		$image_url = plugin_dir_url(dirname(__FILE__)) . 'images/pelightbox-gallery-pro.png';
		$alt_text  = __('Pro image', 'pelightbox-gallery-slider'); // Optional for i18n and accessibility

		$desc_html = '
		<div class="pegallhelp-text"> 
			<a href="https://pixelonetry.com/downloads/pelightbox-gallery-slider-slideshow-carousel-image-and-video-gallery-wordpress-plugin/" target="_blank">
				<img src="' . esc_url($image_url) . '" alt="' . esc_attr($alt_text) . '" />
			</a>
		</div>';

		$pelightbox_gallery_meta->add_group_field($help_groupe, array(
			'name' => '',
			'desc' => $desc_html,
			'id'   => 'donar_helper',
			'type' => 'text',
		));

		$pelightbox_gallery_info = new_cmb2_box(array(
			'id'            => 'pegall_doc_inf',
			'title'         => __('Video tutorial and demo', 'pelightbox-gallery-slider'),
			'object_types'  => array('pelightbox_gallery',), // Post type
			'context'       => 'side',
			'priority'      => 'high',
			'show_names'    => true,
		));

		// Regular text field
		$pelightbox_gallery_info->add_field(array(
			'name'       => '<a class="button button-primary button-large" target="_blank" href="https://www.youtube.com/@pixelonetry/videos">' . __('View demo and video tutorial', 'pelightbox-gallery-slider') . '</a>',
			'desc'       => '<a class="five-star" target="_blank"  href="https://wordpress.org/support/plugin/pelightbox-gallery-slider/reviews/">'.__('If you love the gallery then Please give five stars rating .  Your five stars will encourage me a lot.','pelightbox-gallery-slider').'</a>',
			'id'         => 'pegall_info',
			'type'       => 'text',
		));
	}
	add_action('cmb2_admin_init', 'pegall_meta_group');
endif;
