<?php
function lusy_portrait_slider( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Service  Section
	=========================================*/
	$wp_customize->add_section(
		'portrait_slider_setting', array(
			'title' => esc_html__( 'Slider Section', 'ello' ),
			'priority' => 1,
			'panel' => 'elina_frontpage_sections',
		)
	);
	
	// Design Settings Section // 
	
	$wp_customize->add_setting(
		'portrait_slider_setting_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 2,
		)
	);

	$wp_customize->add_control(
	'portrait_slider_setting_head',
		array(
			'type' => 'hidden',
			'label' => __('Settings','ello'),
			'section' => 'portrait_slider_setting',
		)
	);
	// hide/show
	$wp_customize->add_setting( 
		'hs_portrait_slider' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_checkbox',
			'transport'         => $selective_refresh,
			'priority' => 2,
		) 
	);
	
	$wp_customize->add_control(
	'hs_portrait_slider', 
		array(
			'label'	      => esc_html__( 'Hide/Show', 'ello' ),
			'section'     => 'portrait_slider_setting',
			'type'        => 'checkbox',
		) 
	);	
	
	// Design & Developemt Header Section // 
	$wp_customize->add_setting(
		'portrait_headings'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 3,
		)
	);

	$wp_customize->add_control(
	'portrait_headings',
		array(
			'type' => 'hidden',
			'label' => __('Header','ello'),
			'section' => 'portrait_slider_setting',
		)
	);
	
	// Design & Developemt Title // 
	$wp_customize->add_setting(
    	'portrait_title',
    	array(
	        'default'			=> __('Jessica Dan / Photographer','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 4,
		)
	);	
	
	$wp_customize->add_control( 
		'portrait_title',
		array(
		    'label'   => __('Title','ello'),
		    'section' => 'portrait_slider_setting',
			'type'           => 'text',
		)  
	);
	
	// Design & Developemt Subtitle // 
	$wp_customize->add_setting(
    	'portrait_subtitle',
    	array(
	        'default'			=> __('+1 650-444-0000','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 5,
		)
	);	
	
	$wp_customize->add_control( 
		'portrait_subtitle',
		array(
		    'label'   => __('Subtitle','ello'),
		    'section' => 'portrait_slider_setting',
			'type'           => 'textarea',
		)  
	);
	
	// Design & Developemt Description // 
	/*$wp_customize->add_setting(
    	'design_description',
    	array(
	        'default'			=> __('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'design_description',
		array(
		    'label'   => __('Description','ello'),
		    'section' => 'portrait_slider_setting',
			'type'           => 'textarea',
		)  
	);*/

	// Design & Developemt content Section // 
	
	$wp_customize->add_setting(
		'portrait_content_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 7,
		)
	);

	$wp_customize->add_control(
	'portrait_content_head',
		array(
			'type' => 'hidden',
			'label' => __('Content','ello'),
			'section' => 'portrait_slider_setting',
		)
	);
	
	/**
	 * Customizer Repeater for add design
	 */
	
		$wp_customize->add_setting( 'portrait_contents', 
			array(
			 'sanitize_callback' => 'pixelonetry_companion_repeater_sanitize',
			 'transport'         => $selective_refresh,
			 'priority' => 9,
			 'default' => pixelonetry_companion_get_portrait_slider_default()
			)
		);
		
		/*$wp_customize->add_control( 
			new Pixelonetry_Companion_Repeater( $wp_customize, 
				'portrait_contents', 
					array(
						'label'   => esc_html__('Images','ello'),
						'section' => 'portrait_slider_setting',
						'add_field_label'                   => esc_html__( 'Add New Images', 'ello' ),
						'item_name'                         => esc_html__( 'Design', 'ello' ),
						'customizer_repeater_icon_control' => false,
						'customizer_repeater_image_control' => true,
						'customizer_repeater_title_control' => false,
					) 
				) 
			);
			*/

	/*$wp_customize->add_control( 
			new Pixelonetry_Companion_Repeater( $wp_customize, 
				'portrait_contents', 
					array(
						'label'   => esc_html__('Images','ello'),
						'section' => 'portrait_slider_setting',
						'add_field_label'                   => esc_html__( 'Add New Slider', 'ello' ),
						'item_name'                         => esc_html__( 'Slider', 'ello' ),
						'customizer_repeater_icon_control' => false,
						'customizer_repeater_image_control' => true,
						'customizer_repeater_title_control' => false,
					) 
				) 
			);*/

		$wp_customize->add_control( 
			new Pixelonetry_Companion_Repeater( $wp_customize, 
				'portrait_contents', 
					array(
						'label'   => esc_html__('Images','ello'),
						'section' => 'portrait_slider_setting',
				         'add_field_label'                   => esc_html__( 'Add New Slider', 'ello' ),
				        'item_name'                         => esc_html__( 'Slider', 'ello' ),
						'customizer_repeater_icon_control' => false,
						'customizer_repeater_image_control' => true,
						'customizer_repeater_title_control' => false,
					) 
				) 
			);


		//Pro feature
		class Lusy_slider_section_upgrade extends WP_Customize_Control {
			public function render_content() { 
				$theme = wp_get_theme(); // gets the current theme
				if ( 'ITpress' == $theme->name){
			?>
				<a class="customizer_lusy_portrait_slider_upgrade_section up-to-pro"  href="https://burgerthemes.com/itpress-pro/" target="_blank" style="display: none;"><?php _e('More Designs Available in ITpress Pro','ello'); ?></a>
				
			<?php }elseif ( 'Burgertech' == $theme->name){ ?>	
			
				<a class="customizer_lusy_portrait_slider_upgrade_section up-to-pro"  href="https://burgerthemes.com/burgertech-pro/" target="_blank" style="display: none;"><?php _e('More Designs Available in Burgertech Pro','ello'); ?></a>
				
			<?php }elseif ( 'KitePress' == $theme->name){ ?>	
			
				<a class="customizer_lusy_portrait_slider_upgrade_section up-to-pro"  href="https://burgerthemes.com/kitepress-pro/" target="_blank" style="display: none;"><?php _e('More Designs Available in KitePress Pro','ello'); ?></a>

				<?php }elseif ( 'Ello Photographer Services' == $theme->name){ ?>	
			
				<a class="customizer_lusy_portrait_slider_upgrade_section up-to-pro"  href="https://pixelonetry.com/downloads/ello-creative-photography-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Designs Available in Ello Pro','ello'); ?></a>
			
			<?php }else{ ?>		
				
				<a class="customizer_lusy_portrait_slider_upgrade_section up-to-pro"  href="https://pixelonetry.com/downloads/lusy-premium-photography-portfolio-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Slider Available in Lusy Premium','ello'); ?></a>
				
			<?php
				}
			}
		}
		
		$wp_customize->add_setting( 'lusy_portrait_slider_upgrade_to_pro', array(
			'capability'			=> 'edit_theme_options',
			'sanitize_callback'	=> 'wp_filter_nohtml_kses',
		));
		$wp_customize->add_control(
			new Lusy_slider_section_upgrade(
			$wp_customize,
			'lusy_portrait_slider_upgrade_to_pro',
				array(
					'section'				=> 'portrait_slider_setting',
				)
			)
		);
			
	// Image // 
   /* $wp_customize->add_setting( 
    	'design_left_img' , 
    	array(
			'default' 			=> PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ello/images/about/about.jpg',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_url',	
			'priority' => 10,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'design_left_img' ,
		array(
			'label'          => esc_html__( 'Image', 'ello'),
			'section'        => 'portrait_slider_setting',
		) 
	));*/
}

add_action( 'customize_register', 'lusy_portrait_slider' );

// design selective refresh
function lusy_home_design_section_partials( $wp_customize ){

	// hs_portrait_slider
	$wp_customize->selective_refresh->add_partial(
		'hs_portrait_slider', array(
			'selector' => '#slider-section',
			'container_inclusive' => true,
			'render_callback' => 'portrait_slider_setting',
			'fallback_refresh' => true,
		)
	);
	
	// portrait title
	$wp_customize->selective_refresh->add_partial( 'portrait_title', array(
		'selector'            => '.slider-home .section-title',
		'settings'            => 'portrait_title',
		'render_callback'  => 'lusy_portrait_title_render_callback',
	
	) );
	
	// design subtitle
	$wp_customize->selective_refresh->add_partial( 'portrait_subtitle', array(
		'selector'            => '.slider-home .section-subtitle',
		'settings'            => 'portrait_subtitle',
		'render_callback'  => 'lusy_portrait_subtitle_render_callback',
	
	) );
	
	// design description
	$wp_customize->selective_refresh->add_partial( 'design_description', array(
		'selector'            => '.slider-home .heading-default p',
		'settings'            => 'design_description',
		'render_callback'  => 'lusy_design_desc_render_callback',
	
	) );
	// design content
	$wp_customize->selective_refresh->add_partial( 'portrait_contents', array(
		'selector'            => '.slider-home .slider-wrp'
	
	) );
	}

add_action( 'customize_register', 'lusy_home_design_section_partials' );

// design title
function lusy_portrait_title_render_callback() {
	return get_theme_mod( 'portrait_title' );
}

// design subtitle
function lusy_portrait_subtitle_render_callback() {
	return get_theme_mod( 'portrait_subtitle' );
}

// design description
function lusy_design_desc_render_callback() {
	return get_theme_mod( 'design_description' );
}