<?php
/*
 * PeLightbox Gallery Slider options
 * @link              https://pixelonetry.com
 * @since             1.0.0
 * @package           PeLightbox Gallery Slider wordpress plugin
 * @author Noor alam
 */
if (!class_exists('nPelightboxgallery_main_options')) :
    class nPelightboxgallery_main_options
    {

        private $settings_api;

        function __construct()
        {
            $this->settings_api = new npelightbox_gallery_settings;

            add_action('admin_init', array($this, 'admin_init'));
            add_action('admin_menu', array($this, 'admin_menu'));
        }

        function admin_init()
        {

            //set the settings
            $this->settings_api->set_sections($this->get_settings_sections());
            $this->settings_api->set_fields($this->get_settings_fields());

            //initialize settings
            $this->settings_api->admin_init();
        }

        function admin_menu()
        {
            add_submenu_page(
                'edit.php?post_type=pelightbox_gallery',
                __('PeLightbox Gallery Slider settings', 'pelightbox-gallery-slider'),
                __('PeLightbox Gallery Slider settings', 'pelightbox-gallery-slider'),
                'manage_options',
                'pelightbox-gallery-slider-options.php',
                array($this, 'plugin_page')
            );
        }

        function get_settings_sections()
        {
            $sections = array(
                array(
                    'id' => 'Lightbox_settings',
                    'title' => __('Lightbox settings', 'pelightbox-gallery-slider')
                ),
                array(
                    'id' => 'img_style',
                    'title' => __('All image gallery style', 'pelightbox-gallery-slider')
                ),
                array(
                    'id' => 'youtube_style',
                    'title' => __('Youtube & Vimeo gallery style', 'pelightbox-gallery-slider')
                ),
                array(
                    'id' => 'vimeo_style',
                    'title' => __('Custom video style', 'pelightbox-gallery-slider')
                ),
                array(
                    'id' => 'iframe_style',
                    'title' => __('Cover gallery style', 'pelightbox-gallery-slider')
                ),

            );
            return $sections;
        }

        /**
         * Returns all the settings fields
         *
         * @return array settings fields
         */
        function get_settings_fields()
        {
            $settings_fields = array(
                'Lightbox_settings' => array(
                    array(
                        'name'    => 'use_typography',
                        'label'   => __('PeLightbox Gallery Slider font', 'pelightbox-gallery-slider'),
                        'desc'    => __('You can use pelightbox gallery slider default font or use your theme font and typography.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'no',
                        'options' => array(
                            'yes' => __('Active', 'pelightbox-gallery-slider'),
                            'no'  => __('Deactive', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'loader_style',
                        'label'   => __('Image preloader style', 'pelightbox-gallery-slider'),
                        'desc'    => __('Select lightbox image preloader style.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'double-bounce',
                        'options' => array(
                            'rotating-plane'   => 'Rotating plane',
                            'double-bounce'   => 'Double bounce',
                            'wave'   => 'wave',
                            'wandering-cubes'   => 'Wandering cubes',
                            'spinner-pulse'   => 'Spinner pulse',
                            'three-bounce'   => 'Three bounce',
                            'cube-grid'   => 'Cube grid',

                        )
                    ),
                    array(
                        'name'    => 'loader_color',
                        'label'   => __('Set lightbox icon color.', 'pelightbox-gallery-slider'),
                        'desc'    => __('The color show in arrow icon and close icon.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#b6b6b6',

                    ),
                    array(
                        'name'    => 'light_border',
                        'label'   => __('Lightbox Image border', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your image border by px. default value 0', 'pelightbox-gallery-slider'),
                        'type'              => 'number',
                        'default' => 0,

                    ),
                    array(
                        'name'    => 'light_bcolor',
                        'label'   => __('Set lightbox background color.', 'pelightbox-gallery-slider'),
                        'desc'    => __('The color show in preloader, border and text background.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#d2d2d2',

                    ),

                    array(
                        'name'    => 'use_caption',
                        'label'   => __('lightbox caption', 'pelightbox-gallery-slider'),
                        'desc'    => __('You can show hide lightbox caption.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'yes',
                        'options' => array(
                            'yes' => __('Active', 'pelightbox-gallery-slider'),
                            'No'  => __('Hide', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'cap_position',
                        'label'   => __('Lightbox caption position', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set gallery lightbox caption position.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'yes',
                        'options' => array(
                            'top' => __('top', 'pelightbox-gallery-slider'),
                            'bottom'  => __('bottom', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'show_arrow',
                        'label'   => __('Image Gallery navigation', 'pelightbox-gallery-slider'),
                        'desc'    => __('Gallery navigation only work in image gallery.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'yes',
                        'options' => array(
                            'yes' => __('Show', 'pelightbox-gallery-slider'),
                            'no'  => __('Hide', 'pelightbox-gallery-slider'),
                        )
                    ),

                ),
                //Image style
                'img_style' => array(
                    array(
                        'name'    => 'img_column',
                        'label'   => __('Image gallery column ', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your image gallery Column. Some of the animation may not work properly in 4 column.', 'pelightbox-gallery-slider'),
                        'type'              => 'select',
                        'default' => 3,
                        'options' => array(
                            1  => __('one column', 'pelightbox-gallery-slider'),
                            2  => __('Two column', 'pelightbox-gallery-slider'),
                            3  => __('Three column', 'pelightbox-gallery-slider'),
                            4  => __('Four column', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'img_border',
                        'label'   => __('Image border', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your image border by px. default value 0', 'pelightbox-gallery-slider'),
                        'type'              => 'number',
                        'default' => 0,

                    ),
                    array(
                        'name'    => 'img_border_color',
                        'label'   => __('Image border color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your image border color.', 'pelightbox-gallery-slider'),
                        'type'              => 'color',
                        'default' => '#ffffff',
                    ),
                    array(
                        'name'    => 'img_border_type',
                        'label'   => __('Image border type', 'pelightbox-gallery-slider'),
                        'desc'    => __('Dotted may not be seen,
					When the background color and border color same.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'solid',
                        'options' => array(
                            'solid'  => __('Solid', 'pelightbox-gallery-slider'),
                            'dotted'  => __('Dotted', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'img_animation',
                        'label'   => __('Select hover animation', 'pelightbox-gallery-slider'),
                        'desc'    => __('This plugin pro version support 16 hover animation. select one for image gallery.', 'pelightbox-gallery-slider'),
                        'type'     => 'select',
                        'default' => 'ehover12',
                        'options'          => array(
                            'ehover1' => __('Animation One', 'pelightbox-gallery-slider'),
                            'ehover2'   => __('Animation Two', 'pelightbox-gallery-slider'),
                            'ehover3'     => __('Animation Three', 'pelightbox-gallery-slider'),
                            'ehover4'     => __('Animation Four', 'pelightbox-gallery-slider'),
                            'ehover5'     => __('Animation Five', 'pelightbox-gallery-slider'),

                        )
                    ),
                    array(
                        'name'    => 'img_title_back',
                        'label'   => __('Title background color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your image gallery item title background color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#000000',

                    ),
                    array(
                        'name'    => 'img_title_opacity',
                        'label'   => __('Title background opacity', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your image gallery item title background opacity.Opacity value 1 to 99', 'pelightbox-gallery-slider'),
                        'type'              => 'number',
                        'default' => 50,

                    ),
                    array(
                        'name'    => 'img_title_color',
                        'label'   => __('Set title color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your image gallery item text color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'img_title_font',
                        'label'   => __('Set title font size', 'pelightbox-gallery-slider'),
                        'desc'    => __('Default font size is 17px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 17,

                    ),
                    array(
                        'name'    => 'img_title_transform',
                        'label'   => __('Select title text transform', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set title text uppercase or lowercase.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'uppercase',
                        'options' => array(
                            'uppercase'  => __('Uppercase', 'pelightbox-gallery-slider'),
                            'lowercase'  => __('Lowercase', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'img_title_padding',
                        'label'   => __('Set title padding', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your title padding default padding is 10px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 20,

                    ),
                    array(
                        'name'    => 'img_btn_font',
                        'label'   => __('Set Button font size', 'pelightbox-gallery-slider'),
                        'desc'    => __('Default font size 14px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 14,

                    ),
                    array(
                        'name'    => 'img_btn_color',
                        'label'   => __('Button text color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set Image gallery item button text color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'img_btn_border',
                        'label'   => __('Button border color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set Image gallery item button border color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'img_load_button',
                        'label'   => __('Load more button', 'pelightbox-gallery-slider'),
                        'desc'    => __('Load more button is pro feature.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'disable',
                        'options' => array(
                            'pro'  => __('Only available in pro', 'pelightbox-gallery-slider'),
                            'disable'  => __('Disable', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'img_item_number',
                        'label'   => __('Images item number', 'pelightbox-gallery-slider'),
                        'desc'    => __('Select how many item show in first page. pro feature', 'pelightbox-gallery-slider'),
                        'type'   => 'number',
                        'default' => 10,

                    ),
                    array(
                        'name'    => 'img_load_position',
                        'label'   => __('Load more button position', 'pelightbox-gallery-slider'),
                        'desc'    => __('Select load more button position left, right, center, full width. pro feature', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'full',
                        'options' => array(
                            'left'  => __('Left', 'pelightbox-gallery-slider'),
                            'right'  => __('Right', 'pelightbox-gallery-slider'),
                            'center'  => __('Center', 'pelightbox-gallery-slider'),
                            'full'  => __('Full width', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'img_load_color',
                        'label'   => __('Load more button color', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button color by this color option. pro feature', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#000000',
                    ),
                    array(
                        'name'    => 'img_load_bgcolor',
                        'label'   => __('Load more button background color.', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button background color by this color option. pro feature', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#cccccc',
                    ),
                    array(
                        'name'    => 'img_load_color_hover',
                        'label'   => __('Load more button hover color', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button color by this color option.pro feature', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',
                    ),
                    array(
                        'name'    => 'img_load_bgcolor_hover',
                        'label'   => __('Load more button hover background color. ', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button background color by this color option. pro feature', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#555555',
                    ),

                ),
                //Youtube style settings
                'youtube_style' => array(
                    array(
                        'name'    => 'youtube_column',
                        'label'   => __('Youtube gallery column.', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Youtube gallery Column. Some of the animation may not work properly in 4 column.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 3,
                        'options' => array(
                            2  => __('Two column', 'pelightbox-gallery-slider'),
                            3  => __('Three column', 'pelightbox-gallery-slider'),
                            4  => __('Four column', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'youtube_auto',
                        'label'   => __('Youtube video auto play.', 'pelightbox-gallery-slider'),
                        'desc'    => __('You can set Youtube video auto paly when open in lightbox.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'yes',
                        'options' => array(
                            'yes'  => __('Active', 'pelightbox-gallery-slider'),
                            'no' => __('Hide', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'youtube_border',
                        'label'   => __('youtube column border', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your youtube border by px. default value 0', 'pelightbox-gallery-slider'),
                        'type'   => 'number',
                        'default' => 0,

                    ),
                    array(
                        'name'    => 'youtube_border_color',
                        'label'   => __('youtube column border color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your youtube border color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',
                    ),
                    array(
                        'name'    => 'youtube_border_type',
                        'label'   => __('youtube column border type', 'pelightbox-gallery-slider'),
                        'desc'    => __('Dotted may not be seen,
					When the background color and border color same.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'solid',
                        'options' => array(
                            'solid'  => __('Solid', 'pelightbox-gallery-slider'),
                            'dotted'  => __('Dotted', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'you_animation',
                        'label'   => __('Select hover animation', 'pelightbox-gallery-slider'),
                        'desc'    => __('This plugin pro version support 16 hover animation. select one for Youtube video gallery.', 'pelightbox-gallery-slider'),
                        'type'     => 'select',
                        'default' => 'ehover5',
                        'options'          => array(
                            'ehover1' => __('Animation One', 'pelightbox-gallery-slider'),
                            'ehover2'   => __('Animation Two', 'pelightbox-gallery-slider'),
                            'ehover3'     => __('Animation Three', 'pelightbox-gallery-slider'),
                            'ehover4'     => __('Animation Four', 'pelightbox-gallery-slider'),
                            'ehover5'     => __('Animation Five', 'pelightbox-gallery-slider'),

                        )
                    ),
                    array(
                        'name'    => 'you_title_back',
                        'label'   => __('Title background color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Youtube gallery item title background color.', 'pelightbox-gallery-slider'),
                        'type'     => 'color',
                        'default' => '#000000',

                    ),
                    array(
                        'name'    => 'you_title_opacity',
                        'label'   => __('Title background opacity', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Youtube gallery item title background opacity.Opacity value 1 to 99', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 75,

                    ),
                    array(
                        'name'    => 'you_title_color',
                        'label'   => __('Set title color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Youtube gallery item text color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'you_title_font',
                        'label'   => __('Set title font size', 'pelightbox-gallery-slider'),
                        'desc'    => __('Default font size is 17px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 17,

                    ),
                    array(
                        'name'    => 'you_title_transform',
                        'label'   => __('Select title text transform', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set title text uppercase or lowercase.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'uppercase',
                        'options' => array(
                            'uppercase'  => __('uppercase', 'pelightbox-gallery-slider'),
                            'lowercase'  => __('Lowercase', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'you_title_padding',
                        'label'   => __('Set title padding', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your title padding default padding is 10px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 20,

                    ),
                    array(
                        'name'    => 'you_btn_font',
                        'label'   => __('Set button font size', 'pelightbox-gallery-slider'),
                        'desc'    => __('Default font size 14px .', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 14,

                    ),
                    array(
                        'name'    => 'you_btn_color',
                        'label'   => __('Button text color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set Youtube gallery item button text color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'you_btn_border',
                        'label'   => __('Button border color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set Youtube gallery item button border color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'you_load_button',
                        'label'   => __('Load more button', 'pelightbox-gallery-slider'),
                        'desc'    => __('Load more button is pro feature.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'disable',
                        'options' => array(
                            'pro'  => __('Only available in pro', 'pelightbox-gallery-slider'),
                            'disable'  => __('Disable', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'you_item_number',
                        'label'   => __('Youtube video item ', 'pelightbox-gallery-slider'),
                        'desc'    => __('Select how many item show in every page. pro feature.', 'pelightbox-gallery-slider'),
                        'type'   => 'number',
                        'default' => 10,

                    ),
                    array(
                        'name'    => 'you_load_position',
                        'label'   => __('Load more button position', 'pelightbox-gallery-slider'),
                        'desc'    => __('Select load more button position left, right, center, full width. pro feature.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'full',
                        'options' => array(
                            'left'  => __('Left', 'pelightbox-gallery-slider'),
                            'right'  => __('Right', 'pelightbox-gallery-slider'),
                            'center'  => __('Center', 'pelightbox-gallery-slider'),
                            'full'  => __('Full width', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'you_load_color',
                        'label'   => __('Load more button color', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button color by this color option. pro feature.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#000000',
                    ),
                    array(
                        'name'    => 'you_load_bgcolor',
                        'label'   => __('Load more button background color. pro feature.', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button background color by this color option.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#cccccc',
                    ),
                    array(
                        'name'    => 'you_load_color_hover',
                        'label'   => __('Load more button hover color', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button color by this color option.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',
                    ),
                    array(
                        'name'    => 'you_load_bgcolor_hover',
                        'label'   => __('Load more button hover background color', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button background color by this color option.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#555555',
                    ),

                ),
                //vimeo style settings
                'vimeo_style' => array(
                    array(
                        'name'    => 'vimeo_column',
                        'label'   => __('Vimeo gallery column.', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Vimeo gallery Column. Some of the animation may not work properly in 4 column.', 'pelightbox-gallery-slider'),
                        'type'   => 'select',
                        'default' => 3,
                        'options' => array(
                            2  => __('Two column', 'pelightbox-gallery-slider'),
                            3  => __('Three column', 'pelightbox-gallery-slider'),
                            4  => __('Four column', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'vimeo_autoplay',
                        'label'   => __('Vimeo video auto play.', 'pelightbox-gallery-slider'),
                        'desc'    => __('You can set Vimeo video auto paly when open in lightbox.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'yes',
                        'options' => array(
                            'yes'  => __('Active', 'pelightbox-gallery-slider'),
                            'no' => __('Hide', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'vimeo_border',
                        'label'   => __('vimeo column border', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your vimeo border by px. default value 0', 'pelightbox-gallery-slider'),
                        'type'     => 'number',
                        'default' => 0,

                    ),
                    array(
                        'name'    => 'vimeo_border_color',
                        'label'   => __('vimeo column border color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your vimeo border color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',
                    ),
                    array(
                        'name'    => 'vimeo_border_type',
                        'label'   => __('vimeo column border type', 'pelightbox-gallery-slider'),
                        'desc'    => __('Dotted may not be seen,
					When the background color and border color same.', 'pelightbox-gallery-slider'),
                        'type'              => 'radio',
                        'default' => 'solid',
                        'options' => array(
                            'solid'  => __('Solid', 'pelightbox-gallery-slider'),
                            'dotted'  => __('Dotted', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'vimeo_animation',
                        'label'   => __('Select hover animation', 'pelightbox-gallery-slider'),
                        'desc'    => __('This plugin pro version support 16 hover animation. select one for vimeo video gallery.', 'pelightbox-gallery-slider'),
                        'type'              => 'select',
                        'default' => 'ehover3',
                        'options'          => array(
                            'ehover1' => __('Animation One', 'pelightbox-gallery-slider'),
                            'ehover2'   => __('Animation Two', 'pelightbox-gallery-slider'),
                            'ehover3'     => __('Animation Three', 'pelightbox-gallery-slider'),
                            'ehover4'     => __('Animation Four', 'pelightbox-gallery-slider'),
                            'ehover5'     => __('Animation Five', 'pelightbox-gallery-slider'),

                        )
                    ),
                    array(
                        'name'    => 'vimeo_title_back',
                        'label'   => __('Title background color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Vimeo gallery item title background color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#000000',

                    ),
                    array(
                        'name'    => 'vimeo_title_opacity',
                        'label'   => __('Title background opacity', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Vimeo gallery item title background opacity.Opacity value 1 to 99', 'pelightbox-gallery-slider'),
                        'type'   => 'number',
                        'default' => 50,

                    ),
                    array(
                        'name'    => 'vimeo_title_color',
                        'label'   => __('Set title color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Vimeo gallery item text color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'vimeo_title_font',
                        'label'   => __('Set title font size', 'pelightbox-gallery-slider'),
                        'desc'    => __('Default font size is 17px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 17,

                    ),
                    array(
                        'name'    => 'vimeo_title_transform',
                        'label'   => __('Select title text transform', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set title text uppercase or lowercase.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'uppercase',
                        'options' => array(
                            'uppercase'  => __('Uppercase', 'pelightbox-gallery-slider'),
                            'lowercase'  => __('Lowercase', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'vimeo_title_padding',
                        'label'   => __('Set title padding', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your title padding default padding is 10px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 20,

                    ),
                    array(
                        'name'    => 'vimeo_btn_font',
                        'label'   => __('Set Button font size', 'pelightbox-gallery-slider'),
                        'desc'    => __('Default font size 14px ', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 14,

                    ),
                    array(
                        'name'    => 'vimeo_btn_color',
                        'label'   => __('Button text color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set vimeo gallery item button text color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'vimeo_btn_border',
                        'label'   => __('Button border color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set vimeo gallery item button border color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'vimeo_load_button',
                        'label'   => __('Load more button', 'pelightbox-gallery-slider'),
                        'desc'    => __('You can use load more button for pagination. pro feature', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'disable',
                        'options' => array(
                            'enable'  => __('Only available in pro', 'pelightbox-gallery-slider'),
                            'disable'  => __('Disable', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'vimeo_item_number',
                        'label'   => __('Vimeo item number', 'pelightbox-gallery-slider'),
                        'desc'    => __('Select how many item show in every page. pro feature', 'pelightbox-gallery-slider'),
                        'type'   => 'number',
                        'default' => 10,

                    ),
                    array(
                        'name'    => 'vimeo_load_position',
                        'label'   => __('Load more button position. pro feature.', 'pelightbox-gallery-slider'),
                        'desc'    => __('Select load more button position left, right, center, full width.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'full',
                        'options' => array(
                            'left'  => __('Left', 'pelightbox-gallery-slider'),
                            'right'  => __('Right', 'pelightbox-gallery-slider'),
                            'center'  => __('Center', 'pelightbox-gallery-slider'),
                            'full'  => __('Full width', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'vimeo_load_color',
                        'label'   => __('Load more button color', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button color by this color option. pro feature.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#000000',
                    ),
                    array(
                        'name'    => 'vimeo_load_bgcolor',
                        'label'   => __('Load more button background color. pro feature', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button background color by this color option.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#cccccc',
                    ),
                    array(
                        'name'    => 'vimeo_load_color_hover',
                        'label'   => __('Load more button hover color', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button color by this color option. pro feature.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',
                    ),
                    array(
                        'name'    => 'vimeo_load_bgcolor_hover',
                        'label'   => __('Load more button hover background color. pro feature.', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button background color by this color option.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#555555',
                    ),

                ),

                //iframe style settings
                'iframe_style' => array(
                    array(
                        'name'    => 'iframe_column',
                        'label'   => __('iframe gallery column.', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your iframe gallery Column. Some of the animation may not work properly in 4 column.', 'pelightbox-gallery-slider'),
                        'type'  => 'select',
                        'default' => 3,
                        'options' => array(
                            2  => __('Two column', 'pelightbox-gallery-slider'),
                            3  => __('Three column', 'pelightbox-gallery-slider'),
                            4  => __('Four column', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'iframe_border',
                        'label'   => __('iframe column border', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your iframe border by px. default value 0', 'pelightbox-gallery-slider'),
                        'type'              => 'number',
                        'default' => 0,

                    ),
                    array(
                        'name'    => 'iframe_border_color',
                        'label'   => __('iframe column border color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your iframe border color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',
                    ),
                    array(
                        'name'    => 'iframe_border_type',
                        'label'   => __('iframe column border type', 'pelightbox-gallery-slider'),
                        'desc'    => __('Dotted may not be seen,
					When the background color and border color same.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'solid',
                        'options' => array(
                            'solid'  => __('Solid', 'pelightbox-gallery-slider'),
                            'dotted'  => __('Dotted', 'pelightbox-gallery-slider'),
                        )
                    ),
                    array(
                        'name'    => 'iframe_animation',
                        'label'   => __('Select hover animation', 'pelightbox-gallery-slider'),
                        'desc'    => __('This plugin pro version support 16 hover animation. select one for iframe gallery.', 'pelightbox-gallery-slider'),
                        'type'              => 'select',
                        'default' => 'ehover12',
                        'options'          => array(
                            'ehover1' => __('Animation One', 'pelightbox-gallery-slider'),
                            'ehover2'   => __('Animation Two', 'pelightbox-gallery-slider'),
                            'ehover3'     => __('Animation Three', 'pelightbox-gallery-slider'),
                            'ehover4'     => __('Animation Four', 'pelightbox-gallery-slider'),
                            'ehover5'     => __('Animation Five', 'pelightbox-gallery-slider'),

                        )
                    ),
                    array(
                        'name'    => 'iframe_title_back',
                        'label'   => __('Title background color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Soundcloud gallery item title background color.', 'pelightbox-gallery-slider'),
                        'type'   => 'color',
                        'default' => '#000000',

                    ),
                    array(
                        'name'    => 'iframe_title_opacity',
                        'label'   => __('Title background opacity', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Soundcloud gallery item title background opacity.Opacity value 1 to 99', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 75,

                    ),
                    array(
                        'name'    => 'iframe_title_color',
                        'label'   => __('Set title color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your Soundcloud gallery item text color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'iframe_title_font',
                        'label'   => __('Set title font size', 'pelightbox-gallery-slider'),
                        'desc'    => __('Default font size is 17px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 17,

                    ),
                    array(
                        'name'    => 'iframe_title_transform',
                        'label'   => __('Select title text transform', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set title text uppercase or lowercase.', 'pelightbox-gallery-slider'),
                        'type'    => 'radio',
                        'default' => 'uppercase',
                        'options' => array(
                            'uppercase'  => __('Uppercase', 'pelightbox-gallery-slider'),
                            'lowercase'  => __('Lowercase', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'iframe_title_padding',
                        'label'   => __('Set title padding', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set your title padding default padding is 10px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 20,

                    ),
                    array(
                        'name'    => 'iframe_btn_font',
                        'label'   => __('Set Button font size', 'pelightbox-gallery-slider'),
                        'desc'    => __('Default font size 14px.', 'pelightbox-gallery-slider'),
                        'type'    => 'number',
                        'default' => 14,

                    ),
                    array(
                        'name'    => 'iframe_btn_color',
                        'label'   => __('Button text color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set iframe gallery item button text color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'iframe_btn_border',
                        'label'   => __('Button border color', 'pelightbox-gallery-slider'),
                        'desc'    => __('Set iframe gallery item button border color.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',

                    ),
                    array(
                        'name'    => 'iframe_load_button',
                        'label'   => __('Load more button', 'pelightbox-gallery-slider'),
                        'desc'    => __('You can use load more button for pagination. pro feature.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'disable',
                        'options' => array(
                            'enable'  => __('Only available in pro', 'pelightbox-gallery-slider'),
                            'disable'  => __('Disable', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'iframe_item_number',
                        'label'   => __('Iframe item number', 'pelightbox-gallery-slider'),
                        'desc'    => __('Select how many item show in every page. pro feature.', 'pelightbox-gallery-slider'),
                        'type'   => 'number',
                        'default' => 10,

                    ),
                    array(
                        'name'    => 'iframe_load_position',
                        'label'   => __('Load more button position', 'pelightbox-gallery-slider'),
                        'desc'    => __('Select load more button position left, right, center, full width. pro feature.', 'pelightbox-gallery-slider'),
                        'type'    => 'select',
                        'default' => 'full',
                        'options' => array(
                            'left'  => __('Left', 'pelightbox-gallery-slider'),
                            'right'  => __('Right', 'pelightbox-gallery-slider'),
                            'center'  => __('Center', 'pelightbox-gallery-slider'),
                            'full'  => __('Full width', 'pelightbox-gallery-slider'),
                        )

                    ),
                    array(
                        'name'    => 'iframe_load_color',
                        'label'   => __('Load more button color', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button color by this color option. pro feature', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#000000',
                    ),
                    array(
                        'name'    => 'iframe_load_bgcolor',
                        'label'   => __('Load more button background color. pro feature', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button background color by this color option.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#cccccc',
                    ),
                    array(
                        'name'    => 'iframe_load_color_hover',
                        'label'   => __('Load more button hover color', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button color by this color option. pro feature.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#ffffff',
                    ),
                    array(
                        'name'    => 'iframe_load_bgcolor_hover',
                        'label'   => __('Load more button hover background color. pro feature', 'pelightbox-gallery-slider'),
                        'desc'    => __('select more button background color by this color option.', 'pelightbox-gallery-slider'),
                        'type'    => 'color',
                        'default' => '#555555',
                    ),



                ),

            );
            return $settings_fields;
        }
        public function plugin_page() {
            echo '<div class="wrap easy-solution">';

            $theme_url = esc_url( 'https://pixelonetry.com/downloads/ella-premium-one-page-wordpress-theme/' );
            $img_url   = esc_url( plugins_url( '../images/pro-theme.jpg', __FILE__ ) );

            echo '<a href="' . esc_url( $theme_url ) . '" target="_blank" rel="noopener noreferrer">';
            echo '<img src="' . esc_url( $img_url ) . '" alt="' . esc_attr__( 'Ella Premium', 'pelightbox-gallery-slider' ) . '" />';
            echo '</a>';

            echo '<h1>' . esc_html__( 'PeLightbox Gallery Slider settings', 'pelightbox-gallery-slider' ) . '</h1>';

            echo '<div class="welcome-panel">';
            $this->settings_api->show_navigation();
            $this->settings_api->show_forms();
            echo '</div>';

            echo '</div>';
        }


        /**
         * Get all the pages
         *
         * @return array page names with key value pairs
         */
        function get_pages()
        {
            $pages = get_pages();

            $pages_options = array();
            if ($pages) {
                foreach ($pages as $page) {
                    $pages_options[$page->ID] = $page->post_title;
                }
            }

            return $pages_options;
        }
    }
endif;
require plugin_dir_path(__FILE__) . '/src/class.settings-api.php';
new nPelightboxgallery_main_options();
