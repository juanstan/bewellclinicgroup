<?php
function ello_design_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Service  Section
	=========================================*/
	$wp_customize->add_section(
		'design_setting', array(
			'title' => esc_html__( 'Gallery Section', 'ello' ),
			'priority' => 3,
			'panel' => 'elina_frontpage_sections',
		)
	);
	
	// Design Settings Section // 
	
	$wp_customize->add_setting(
		'design_setting_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 2,
		)
	);

	$wp_customize->add_control(
	'design_setting_head',
		array(
			'type' => 'hidden',
			'label' => __('Settings','ello'),
			'section' => 'design_setting',
		)
	);
	// hide/show
	$wp_customize->add_setting( 
		'hs_design' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_checkbox',
			'transport'         => $selective_refresh,
			'priority' => 2,
		) 
	);
	
	$wp_customize->add_control(
	'hs_design', 
		array(
			'label'	      => esc_html__( 'Hide/Show', 'ello' ),
			'section'     => 'design_setting',
			'type'        => 'checkbox',
		) 
	);	
	
	// Design & Developemt Header Section // 
	$wp_customize->add_setting(
		'design_headings'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 3,
		)
	);

	$wp_customize->add_control(
	'design_headings',
		array(
			'type' => 'hidden',
			'label' => __('Header','ello'),
			'section' => 'design_setting',
		)
	);
	
	// Design & Developemt Title // 
	$wp_customize->add_setting(
    	'design_title',
    	array(
	        'default'			=> __('Portfolio','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 4,
		)
	);	
	
	$wp_customize->add_control( 
		'design_title',
		array(
		    'label'   => __('Title','ello'),
		    'section' => 'design_setting',
			'type'           => 'text',
		)  
	);
	
	// Design & Developemt Subtitle // 
	$wp_customize->add_setting(
    	'design_subtitle',
    	array(
	        'default'			=> __('Gallery','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 5,
		)
	);	
	
	$wp_customize->add_control( 
		'design_subtitle',
		array(
		    'label'   => __('Subtitle','ello'),
		    'section' => 'design_setting',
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
		    'section' => 'design_setting',
			'type'           => 'textarea',
		)  
	);*/

	// Design & Developemt content Section // 
	
	$wp_customize->add_setting(
		'design_content_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 7,
		)
	);

	$wp_customize->add_control(
	'design_content_head',
		array(
			'type' => 'hidden',
			'label' => __('Content','ello'),
			'section' => 'design_setting',
		)
	);
	
	/**
	 * Customizer Repeater for add design
	 */
	
		$wp_customize->add_setting( 'design_contents', 
			array(
			 'sanitize_callback' => 'pixelonetry_companion_repeater_sanitize',
			 'transport'         => $selective_refresh,
			 'priority' => 9,
			 'default' => pixelonetry_companion_get_design_default()
			)
		);
		
		/*$wp_customize->add_control( 
			new Pixelonetry_Companion_Repeater( $wp_customize, 
				'design_contents', 
					array(
						'label'   => esc_html__('Images','ello'),
						'section' => 'design_setting',
						'add_field_label'                   => esc_html__( 'Add New Images', 'ello' ),
						'item_name'                         => esc_html__( 'Design', 'ello' ),
						'customizer_repeater_icon_control' => false,
						'customizer_repeater_image_control' => true,
						'customizer_repeater_title_control' => false,
					) 
				) 
			);
			*/

	$wp_customize->add_control( 
			new Pixelonetry_Companion_Repeater( $wp_customize, 
				'design_contents', 
					array(
						'label'   => esc_html__('Images','ello'),
						'section' => 'design_setting',
						'add_field_label'                   => esc_html__( 'Add New Design', 'ello' ),
						'item_name'                         => esc_html__( 'Design', 'ello' ),
						'customizer_repeater_icon_control' => false,
						'customizer_repeater_image_control' => true,
						'customizer_repeater_title_control' => false,
					) 
				) 
			);

		//Pro feature
		class Ello_design_section_upgrade extends WP_Customize_Control {
			public function render_content() { 
				$theme = wp_get_theme(); // gets the current theme
				if ( 'ITpress' == $theme->name){
			?>
				<a class="customizer_ello_design_upgrade_section up-to-pro"  href="https://burgerthemes.com/itpress-pro/" target="_blank" style="display: none;"><?php _e('More Designs Available in ITpress Pro','ello'); ?></a>
				
			<?php }elseif ( 'Burgertech' == $theme->name){ ?>	
			
				<a class="customizer_ello_design_upgrade_section up-to-pro"  href="https://burgerthemes.com/burgertech-pro/" target="_blank" style="display: none;"><?php _e('More Designs Available in Burgertech Pro','ello'); ?></a>
				
			<?php }elseif ( 'Lusy Photography Portfolio' == $theme->name){ ?>	
			
				<a class="customizer_ello_design_upgrade_section up-to-pro"  href="https://pixelonetry.com/downloads/lusy-premium-photography-portfolio-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Designs Available in Lusy Pro','ello'); ?></a>

				<?php }elseif ( 'Ello Photographer Services' == $theme->name){ ?>	
			
				<a class="customizer_ello_design_upgrade_section up-to-pro"  href="https://pixelonetry.com/downloads/ello-creative-photography-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Designs Available in Ello Pro','ello'); ?></a>
			
			<?php }else{ ?>		
				
				<a class="customizer_ello_design_upgrade_section up-to-pro"  href="https://pixelonetry.com/downloads/ello-creative-photography-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Designs Available in Ello Pro','ello'); ?></a>
				
			<?php
				}
			}
		}
		
		$wp_customize->add_setting( 'ello_design_upgrade_to_pro', array(
			'capability'			=> 'edit_theme_options',
			'sanitize_callback'	=> 'wp_filter_nohtml_kses',
		));
		$wp_customize->add_control(
			new Ello_design_section_upgrade(
			$wp_customize,
			'ello_design_upgrade_to_pro',
				array(
					'section'				=> 'design_setting',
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
			'section'        => 'design_setting',
		) 
	));*/
}

add_action( 'customize_register', 'ello_design_setting' );

// design selective refresh
function ello_home_design_section_partials( $wp_customize ){

	// hs_design
	$wp_customize->selective_refresh->add_partial(
		'hs_design', array(
			'selector' => '#design-section',
			'container_inclusive' => true,
			'render_callback' => 'design_setting',
			'fallback_refresh' => true,
		)
	);
	
	// design title
	$wp_customize->selective_refresh->add_partial( 'design_title', array(
		'selector'            => '.design-home .section-title',
		'settings'            => 'design_title',
		'render_callback'  => 'ello_design_title_render_callback',
	
	) );
	
	// design subtitle
	$wp_customize->selective_refresh->add_partial( 'design_subtitle', array(
		'selector'            => '.design-home .section-subtitle',
		'settings'            => 'design_subtitle',
		'render_callback'  => 'ello_design_subtitle_render_callback',
	
	) );
	
	// design description
	$wp_customize->selective_refresh->add_partial( 'design_description', array(
		'selector'            => '.design-home .heading-default p',
		'settings'            => 'design_description',
		'render_callback'  => 'ello_design_desc_render_callback',
	
	) );
	// design content
	$wp_customize->selective_refresh->add_partial( 'design_contents', array(
		'selector'            => '.design-home .design-wrp'
	
	) );
	}

add_action( 'customize_register', 'ello_home_design_section_partials' );

// design title
function ello_design_title_render_callback() {
	return get_theme_mod( 'design_title' );
}

// design subtitle
function ello_design_subtitle_render_callback() {
	return get_theme_mod( 'design_subtitle' );
}

// design description
function ello_design_desc_render_callback() {
	return get_theme_mod( 'design_description' );
}