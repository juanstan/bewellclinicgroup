<?php
function ello_slider_setting( $wp_customize ) {
	$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	
	$wp_customize->add_section(
		'slider_setting', array(
			'title' => esc_html__( 'Slider Section', 'ello' ),
			'panel' => 'elina_frontpage_sections',
			'priority' => 1,
		)
	);

	// slider Contents
	$wp_customize->add_setting(
		'slider_content_head'
		,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
		'slider_content_head',
		array(
			'type' => 'hidden',
			'label' => __('Contents','ello'),
			'section' => 'slider_setting',
		)
	);
	
	/**
	 * Customizer Repeater for add slides
	 */
	
	$wp_customize->add_setting( 'slider', 
		array(
			'sanitize_callback' => 'pixelonetry_companion_repeater_sanitize',
			'priority' => 5,
			'default' => pixelonetry_companion_get_slider_default()
		)
	);

	$wp_customize->add_control( 
		new Pixelonetry_Companion_Repeater( $wp_customize, 
			'slider', 
			array(
				'label'   => esc_html__('Slide','ello'),
				'section' => 'slider_setting',
				'add_field_label'                   => esc_html__( 'Add New Slider', 'ello' ),
				'item_name'                         => esc_html__( 'Slider', 'ello' ),


				'customizer_repeater_icon_control' => false,
				'customizer_repeater_title_control' => true,
				'customizer_repeater_subtitle_control' => true,
				'customizer_repeater_text_control' => true,
				'customizer_repeater_text2_control'=> true,
				'customizer_repeater_link_control' => true,
				'customizer_repeater_slide_align' => true,
				'customizer_repeater_checkbox_control' => true,
				'customizer_repeater_image_control' => true,
					
			) 
		) 
	);

	/** Note */
$wp_customize->add_setting(
	'slider_sec_unlock',
	array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post' 
	)
);

$wp_customize->add_control(
	new Elinalite_Note_Control( 
		$wp_customize,
		'slider_sec_unlock',
		array(
			'section'     => 'slider_setting',
			'description' => sprintf( __( '%1$sUpgrade to Pro use unlimited slides.%2$s %3$sUpgrade to Pro%4$s ', 'ello' ),'<div class="pro-version-button"><span>', '</span>', '<a href="https://pixelonetry.com/downloads/ello-creative-photography-wordpress-theme/" target="_blank">', '</a></div>' ),
		)
	)
 );	

 /** Image */
/* $wp_customize->add_setting( 
	'slider_sec_img', 
	array(
		'default'           => 'one',
		'sanitize_callback' => 'elinalite_sanitize_radio'
	) 
);

$wp_customize->add_control(
	new Elinalite_Radio_Image_Control(
		$wp_customize,
		'slider_sec_img',
		array(
			'section'    => 'slider_setting',
			'feat_class' => 'upg-to-pro',
			'choices'    => array(
				'one' => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img01.jpg',
				'two' => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img02.jpg',
			),
		)
	)
);*/

		//Pro feature
	class Ello_slider_section_upgrade extends WP_Customize_Control {
		public function render_content() { 
				$theme = wp_get_theme(); // gets the current theme
				if ( 'ITpress' == $theme->name){
					?>
					<a class="customizer_Ello_slider_upgrade_section up-to-pro" href="https://burgerthemes.com/itpress-pro/" target="_blank" style="display: none;"><?php _e('More Slides Available in ITpress Pro','ello'); ?></a>

				<?php }elseif ( 'Burgertech' == $theme->name){ ?>	

					<a class="customizer_Ello_slider_upgrade_section up-to-pro" href="https://burgerthemes.com/burgertech-pro/" target="_blank" style="display: none;"><?php _e('More Slides Available in Burgertech Pro','ello'); ?></a>

				<?php }elseif ( 'KitePress' == $theme->name){ ?>	

					<a class="customizer_Ello_slider_upgrade_section up-to-pro" href="https://burgerthemes.com/kitepress-pro/" target="_blank" style="display: none;"><?php _e('More Slides Available in KitePress Pro','ello'); ?></a>

				<?php }elseif ( 'SpinSoft' == $theme->name){ ?>	

					<a class="customizer_Ello_slider_upgrade_section up-to-pro" href="https://burgerthemes.com/spinsoft-pro/" target="_blank" style="display: none;"><?php _e('More Slides Available in SpinSoft Pro','ello'); ?></a>

				<?php }elseif ( 'Ello Photographer Services' == $theme->name){ ?>

					<a class="customizer_Ello_slider_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/ello-creative-photography-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Slides Available in Ello Pro','ello'); ?></a>

				<?php }else{ ?>	

					<a class="customizer_Ello_slider_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/ello-creative-photography-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Slides Available in Ello Pro','ello'); ?></a>				

					<?php
				}
			}
		}
		
		$wp_customize->add_setting( 'ello_slider_upgrade_to_pro', array(
			'capability'			=> 'edit_theme_options',
			'sanitize_callback'	=> 'wp_filter_nohtml_kses',
			'priority' => 5,
		));
		$wp_customize->add_control(
			new Ello_slider_section_upgrade(
				$wp_customize,
				'ello_slider_upgrade_to_pro',
				array(
					'section'				=> 'slider_setting',
				)
			)
		);
		
	}

	add_action( 'customize_register', 'ello_slider_setting' );