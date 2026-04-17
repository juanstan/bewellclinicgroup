<?php
function ella_testimonial_setting( $wp_customize ) {
	$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	 Testimonial Section
	 =========================================*/
	 $wp_customize->add_section(
	 	'testimonial_setting', array(
	 		'title' => esc_html__( 'Testimonial Section', 'ella' ),
	 		'priority' => 5,
	 		'panel' => 'elina_frontpage_sections',
	 	)
	 );
	// Testimonial Settings Section // 
	 $wp_customize->add_setting(
	 	'testimonial_setting_head'
	 	,array(
	 		'capability'     	=> 'edit_theme_options',
	 		'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
	 		'priority'          => 1,
	 	)
	 );
	 $wp_customize->add_control(
	 	'testimonial_setting_head',
	 	array(
	 		'type'    => 'hidden',
	 		'label'   => __('Settings','ella'),
	 		'section' => 'testimonial_setting',
	 	)
	 );
	// hide/show
	 $wp_customize->add_setting( 
	 	'hs_testimonial' , 
	 	array(
	 		'default'           => '1',
	 		'capability'        => 'edit_theme_options',
	 		'sanitize_callback' => 'pixelonetry_companion_sanitize_checkbox',
	 		'priority' => 2,
	 	) 
	 );
	 $wp_customize->add_control(
	 	'hs_testimonial', 
	 	array(
	 		'label'	      => esc_html__( 'Hide/Show', 'ella' ),
	 		'section'     => 'testimonial_setting',
	 		'type'        => 'checkbox',
	 	) 
	 );
	 // Testimonial Header Section // 
	 $wp_customize->add_setting(
	 	'testimonial_headings'
	 	,array(
	 		'capability'     	=> 'edit_theme_options',
	 		'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
	 		'priority'          => 2,
	 	)
	 );
	 $wp_customize->add_control(
	 	'testimonial_headings',
	 	array(
	 		'type'    => 'hidden',
	 		'label'   => __('Header','ella'),
	 		'section' => 'testimonial_setting',
	 	)
	 );
	// Testimonial Title // 
	 $wp_customize->add_setting(
	 	'testimonial_title',
	 	array(
	 		'default'			=> __('Testimonials','ella'),
	 		'capability'     	=> 'edit_theme_options',
	 		'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
	 		'priority'          => 1,
	 	)
	 );	
	 $wp_customize->add_control( 
	 	'testimonial_title',
	 	array(
	 		'label'   => __('Title','ella'),
	 		'section' => 'testimonial_setting',
	 		'type'    => 'text',
	 	)  
	 );
	// Testimonial Subtitle // 
	 $wp_customize->add_setting(
	 	'testimonial_subtitle',
	 	array(
	 		'default'			=> __('What Customers <span class="text-primary">Says About Us</span>','ella'),
	 		'capability'     	=> 'edit_theme_options',
	 		'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
	 		'priority'          => 2,
	 	)
	 );	
	 $wp_customize->add_control( 
	 	'testimonial_subtitle',
	 	array(
	 		'label'   => __('Subtitle','ella'),
	 		'section' => 'testimonial_setting',
	 		'type'    => 'textarea',
	 	)  
	 );
	// Testimonial Description // 
	 $wp_customize->add_setting(
	 	'testimonial_description',
	 	array(
	 		'default'			=> __("This is Photoshop's version of Lorem Ipsum. Proin gravida nibh vel velit auctor aliquet. Aenean sollicitudin.",'ella'),
	 		'capability'     	=> 'edit_theme_options',
	 		'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
	 		'priority'          => 3,
	 	)
	 );	

	 $wp_customize->add_control( 
	 	'testimonial_description',
	 	array(
	 		'label'   => __('Description','ella'),
	 		'section' => 'testimonial_setting',
	 		'type'    => 'textarea',
	 	)  
	 );
	// Testimonial content Section // 
	 $wp_customize->add_setting(
	 	'testimonial_content_head'
	 	,array(
	 		'capability'     	=> 'edit_theme_options',
	 		'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
	 		'priority'          => 3,
	 	)
	 );
	 $wp_customize->add_control(
	 	'testimonial_content_head',
	 	array(
	 		'type'   => 'hidden',
	 		'label'  => __('Content','ella'),
	 		'section'=> 'testimonial_setting',
	 	)
	 );
	/**
	 * Customizer Repeater for add Testimonial
	 */
	$wp_customize->add_setting( 'testimonial_contents', 
		array(
			'sanitize_callback' => 'pixelonetry_companion_repeater_sanitize',
			'priority'          => 1,
			'default'           => pixelonetry_companion_get_testimonial_default()
		)
	);
	$wp_customize->add_control( 
		new Pixelonetry_Companion_Repeater( $wp_customize, 
			'testimonial_contents', 
			array(
				'label'   => esc_html__('Testimonial','ella'),
				'section' => 'testimonial_setting',
				'add_field_label'                   => esc_html__( 'Add New Testimonial', 'ella' ),
				'item_name'                         => esc_html__( 'Testimonial', 'ella' ),
				'customizer_repeater_image_control'    => false,
				'customizer_repeater_title_control'    => true,
				'customizer_repeater_subtitle_control' => true,
				'customizer_repeater_text_control'     => true
			) 
		) 
	);

	// Pro feature
    class Ella_testimonial_upgrade_section extends WP_Customize_Control {
		public function render_content() { 
			$theme = wp_get_theme(); // gets the current theme
			if ( 'Spiral Creative Agency' == $theme->name){
		?>
			<a class="customizer_EllaPress_testimonial_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/spiral-one-page-parallax-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Testimonials Available in Spiral Pro','ella'); ?></a>
			
		<?php }elseif ( 'Ella Corporate' == $theme->name){ ?>	
		
			<a class="customizer_EllaPress_testimonial_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/ella-premium-one-page-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Testimonials Available in Ella Pro','ella'); ?></a>
		
		<?php }elseif ( 'Ella Portfolio One Page' == $theme->name){ ?>	
		
			<a class="customizer_EllaPress_testimonial_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/ella-premium-one-page-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Testimonials Available in Ella Pro','ella'); ?></a>
			
		<?php }elseif ( 'SpinSoft' == $theme->name){ ?>	
		
			<a class="customizer_EllaPress_testimonial_upgrade_section up-to-pro" href="https://burgerthemes.com/spinsoft-pro/" target="_blank" style="display: none;"><?php _e('More Services Available in SpinSoft Pro','ella'); ?></a>

			<?php }elseif ( 'Maxtech' == $theme->name){ ?>	
		
			<a class="customizer_EllaPress_testimonial_upgrade_section up-to-pro" href="https://burgerthemes.com/maxtech-pro/" target="_blank" style="display: none;"><?php _e('More Services Available in Maxtech Pro','ella'); ?></a>
			
		<?php }else{ ?>		
		
			<a class="customizer_EllaPress_testimonial_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/ella-premium-one-page-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Team Available in Ella Pro','ella'); ?></a>
			
		<?php
			}
		}
	}

 // Pro feature single
   /* class Ella_testimonial_upgrade_section extends WP_Customize_Control {
		public function render_content() { 
			?>	

			<a class="customizer_EllaPress_testimonial_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/ella-premium-one-page-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Testimonials Available in Ella Pro','ella'); ?></a>

			<?php
		}
	}*/
	$wp_customize->add_setting( 'Ella_testimonial_upgrade_to_pro', array(
		'capability'			=> 'edit_theme_options',
		'sanitize_callback'	    => 'wp_filter_nohtml_kses',
	));
	$wp_customize->add_control(
		new Ella_testimonial_upgrade_section(
			$wp_customize,
			'Ella_testimonial_upgrade_to_pro',
			array(
				'section'				=> 'testimonial_setting'
			)
		)
	);

	// Background // 
	$wp_customize->add_setting(
		'testimonial_bg_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 12,
		)
	);

	$wp_customize->add_control(
	'testimonial_bg_head',
		array(
			'type' => 'hidden',
			'label' => __('Background','ella'),
			'section' => 'testimonial_setting',
		)
	);
	
	// Background Image // 
    $wp_customize->add_setting( 
    	'testimonial_bg_img' , 
    	array(
			'default' 			=> PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ella/images/testimonial/testimonial.jpg',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_url',	
			'priority' => 13,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'testimonial_bg_img' ,
		array(
			'label'          => esc_html__( 'Background Image', 'ella'),
			'section'        => 'testimonial_setting',
		) 
	));
	
	// Background Attachment // 
	$wp_customize->add_setting( 
		'testimonial_back_attach' , 
			array(
			'default' => 'fixed',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_select',
			'priority'  => 14,
		) 
	);
	
	$wp_customize->add_control(
	'testimonial_back_attach' , 
		array(
			'label'          => __( 'Background Attachment', 'ella' ),
			'section'        => 'testimonial_setting',
			'type'           => 'select',
			'choices'        => 
			array(
				'inherit' => __( 'Inherit', 'ella' ),
				'scroll' => __( 'Scroll', 'ella' ),
				'fixed'   => __( 'Fixed', 'ella' )
			) 
		) 
	);

}
add_action( 'customize_register', 'ella_testimonial_setting' );

// Testimonial selective refresh
function ella_testimonial_section_partials( $wp_customize ){

	 // Testimonial tile
		$wp_customize->selective_refresh->add_partial( 'testimonial_title', array(
			'selector'            => '.testimonials-section .sec-head h2',
			'settings'            => 'testimonial_title',
			'render_callback'     => 'ella_testimonial_title_render_callback',
		) );

	// Testimonial subtitle
	$wp_customize->selective_refresh->add_partial( 'testimonial_subtitle', array(
		'selector'            => '.testimonials-section .sec-head h6',
		'settings'            => 'testimonial_subtitle',
		'render_callback'     => 'ella_testimonial_subtitle_render_callback',
	) );

	// Testimonial content
	$wp_customize->selective_refresh->add_partial( 'testimonial_contents', array(
			'selector'            => '.testimonials-section .single-testimonlas'
		
	) );
}
add_action( 'customize_register', 'ella_testimonial_section_partials' );

// Testimonial title
function ella_testimonial_title_render_callback() {
	return get_theme_mod( 'testimonial_title' );
}

// Testimonial subtitle
function ella_testimonial_subtitle_render_callback() {
	return get_theme_mod( 'testimonial_subtitle' );
}
