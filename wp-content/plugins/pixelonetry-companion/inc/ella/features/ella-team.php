<?php
function ella_team_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	Service  Section
	=========================================*/
	$wp_customize->add_section(
		'team_setting', array(
			'title' => esc_html__( 'Team Section', 'ello' ),
			'priority' => 6,
			'panel' => 'elina_frontpage_sections',
		)
	);
	
	// Service Settings Section // 
	
	$wp_customize->add_setting(
		'team_setting_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 2,
		)
	);

	$wp_customize->add_control(
	'team_setting_head',
		array(
			'type' => 'hidden',
			'label' => __('Settings','ello'),
			'section' => 'team_setting',
		)
	);
	// hide/show
	$wp_customize->add_setting( 
		'team_hs_service' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_checkbox',
			'transport'         => $selective_refresh,
			'priority' => 2,
		) 
	);
	
	$wp_customize->add_control(
	'team_hs_service', 
		array(
			'label'	      => esc_html__( 'Hide/Show', 'ello' ),
			'section'     => 'team_setting',
			'type'        => 'checkbox',
		) 
	);	
	

	// Service Header Section // 
	$wp_customize->add_setting(
		'service_headings'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 3,
		)
	);

	$wp_customize->add_control(
	'service_headings',
		array(
			'type' => 'hidden',
			'label' => __('Header','ello'),
			'section' => 'team_setting',
		)
	);
	
	// Service Title // 
	$wp_customize->add_setting(
    	'team_title',
    	array(
	        'default'			=> __('MEET THE TEAM','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 4,
		)
	);	
	
	$wp_customize->add_control( 
		'team_title',
		array(
		    'label'   => __('Title','ello'),
		    'section' => 'team_setting',
			'type'           => 'text',
		)  
	);
	
	// Service Subtitle // 
	$wp_customize->add_setting(
    	'team_subtitle',
    	array(
	        'default'			=> __('Best Features','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 5,
		)
	);	
	
	$wp_customize->add_control( 
		'team_subtitle',
		array(
		    'label'   => __('Subtitle','ello'),
		    'section' => 'team_setting',
			'type'           => 'textarea',
		)  
	);
	
	// Service Description // 
	/*$wp_customize->add_setting(
    	'team_description',
    	array(
	        'default'			=> __('Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'team_description',
		array(
		    'label'   => __('Description','ello'),
		    'section' => 'team_setting',
			'type'           => 'textarea',
		)  
	);*/
	
	// Service content Section // 
	
	$wp_customize->add_setting(
		'service_content_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 7,
		)
	);

	$wp_customize->add_control(
	'service_content_head',
		array(
			'type' => 'hidden',
			'label' => __('Content','ello'),
			'section' => 'team_setting',
		)
	);
	
	/**
	 * Customizer Repeater for add service
	 */
	
		$wp_customize->add_setting( 'team_contents', 
			array(
			 'sanitize_callback' => 'pixelonetry_companion_repeater_sanitize',
			 'transport'         => $selective_refresh,
			 'priority' => 8,
			 'default' => pixelonetry_companion_get_team_default()
			)
		);
		
		$wp_customize->add_control( 
			new Pixelonetry_Companion_Repeater( $wp_customize, 
				'team_contents', 
				array(
					'label'                               => esc_html__('Team','ello'),
					'section'                             => 'team_setting',
					'add_field_label'                     => esc_html__( 'Add New Team', 'ello' ),
					'item_name'                           => esc_html__( 'Teams', 'ello' ),
					'customizer_repeater_image_control'   => true,
					'customizer_repeater_title_control'   => true,
					'customizer_repeater_subtitle_control'=> true,
					'customizer_repeater_text_control' => true,
					'customizer_repeater_text2_control'=> false,
					'customizer_repeater_repeater_control' => true,
				) 
			) 
		);
		
			
			//Pro feature
		class Ella_team_section_upgrade extends WP_Customize_Control {
			public function render_content() { 
				$theme = wp_get_theme(); // gets the current theme
				if ( 'Spiral Creative Agency' == $theme->name){
			?>
				<a class="customizer_EllaPress_team_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/spiral-one-page-parallax-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Team Available in Spiral Pro','ello'); ?></a>
				
			<?php }elseif ( 'Ella Corporate' == $theme->name){ ?>	
			
				<a class="customizer_EllaPress_team_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/ella-premium-one-page-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Team Available in Ella Pro','ello'); ?></a>
			
			<?php }elseif ( 'Ella Portfolio One Page' == $theme->name){ ?>	
			
				<a class="customizer_EllaPress_team_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/ella-premium-one-page-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Team Available in Ella Pro','ello'); ?></a>
				
			<?php }elseif ( 'SpinSoft' == $theme->name){ ?>	
			
				<a class="customizer_EllaPress_team_upgrade_section up-to-pro" href="https://burgerthemes.com/spinsoft-pro/" target="_blank" style="display: none;"><?php _e('More Services Available in SpinSoft Pro','ello'); ?></a>

				<?php }elseif ( 'Maxtech' == $theme->name){ ?>	
			
				<a class="customizer_EllaPress_team_upgrade_section up-to-pro" href="https://burgerthemes.com/maxtech-pro/" target="_blank" style="display: none;"><?php _e('More Services Available in Maxtech Pro','ello'); ?></a>
				
			<?php }else{ ?>		
			
				<a class="customizer_EllaPress_team_upgrade_section up-to-pro" href="https://pixelonetry.com/downloads/ella-premium-one-page-wordpress-theme/" target="_blank" style="display: none;"><?php _e('More Team Available in Ella Pro','ello'); ?></a>
				
			<?php
				}
			}
		}
		
		$wp_customize->add_setting( 'ella_team_upgrade_to_pro', array(
			'capability'			=> 'edit_theme_options',
			'sanitize_callback'	=> 'wp_filter_nohtml_kses',
		));
		$wp_customize->add_control(
			new Ella_team_section_upgrade(
			$wp_customize,
			'ella_team_upgrade_to_pro',
				array(
					'section'				=> 'team_setting',
				)
			)
		);
}

add_action( 'customize_register', 'ella_team_setting' );

// service selective refresh
function ella_home_team_section_partials( $wp_customize ){
	
	// team_hs_service
	$wp_customize->selective_refresh->add_partial(
		'team_hs_service', array(
			'selector' => '#section-team',
			'container_inclusive' => true,
			'render_callback' => 'team_setting',
			'fallback_refresh' => true,
		)
	);
	
	// service title
	$wp_customize->selective_refresh->add_partial( 'team_title', array(
		'selector'            => '.team-home .sec-head h2',
		'settings'            => 'team_title',
		'render_callback'  => 'ella_team_title_render_callback',
	
	) );
	
	// service subtitle
	$wp_customize->selective_refresh->add_partial( 'team_subtitle', array(
		'selector'            => '.team-home .sec-head h6',
		'settings'            => 'team_subtitle',
		'render_callback'  => 'ella_team_subtitle_render_callback',
	
	) );
	
	// service description
	$wp_customize->selective_refresh->add_partial( 'team_description', array(
		'selector'            => '.team-home .heading-default p',
		'settings'            => 'team_description',
		'render_callback'  => 'ella_team_desc_render_callback',
	
	) );
	// service content
	$wp_customize->selective_refresh->add_partial( 'team_contents', array(
		'selector'            => '.team-home .single-team'
	
	) );
	
	}

add_action( 'customize_register', 'ella_home_team_section_partials' );

// service title
function ella_team_title_render_callback() {
	return get_theme_mod( 'team_title' );
}

// service subtitle
function ella_team_subtitle_render_callback() {
	return get_theme_mod( 'team_subtitle' );
}

// service description
function ella_team_desc_render_callback() {
	return get_theme_mod( 'team_description' );
}