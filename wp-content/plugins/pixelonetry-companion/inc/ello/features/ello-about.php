<?php
function pixelonetry_companion_ello_about_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';
	/*=========================================
	ABOUT  Section
	=========================================*/
	$wp_customize->add_section(
		'about_setting', array(
			'title' => esc_html__( 'About Section', 'pixelonetry-companion' ),
			'priority' => 2,
			'panel' => 'elina_frontpage_sections',
		)
	);
	
	// ABOUT Settings Section // 
	
	$wp_customize->add_setting(
		'about_setting_head'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 2,
		)
	);

	$wp_customize->add_control(
	'about_setting_head',
		array(
			'type' => 'hidden',
			'label' => __('Settings','pixelonetry-companion'),
			'section' => 'about_setting',
		)
	);
	// hide/show
	$wp_customize->add_setting( 
		'hs_about' , 
			array(
			'default' => '1',
			'capability'     => 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_checkbox',
			'transport'         => $selective_refresh,
			'priority' => 2,
		) 
	);
	
	$wp_customize->add_control(
	'hs_about', 
		array(
			'label'	      => esc_html__( 'Hide/Show', 'pixelonetry-companion' ),
			'section'     => 'about_setting',
			'type'        => 'checkbox',
		) 
	);	
	
	// ABOUT Content Section // 
	$wp_customize->add_setting(
		'about_contents'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 3,
		)
	);

	$wp_customize->add_control(
	'about_contents',
		array(
			'type' => 'hidden',
			'label' => __('Content','pixelonetry-companion'),
			'section' => 'about_setting',
		)
	);
	
	// ABOUT Title // 
	$wp_customize->add_setting(
    	'about_title',
    	array(
	        'default'			=> __('I’m Stella','pixelonetry-companion'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
		//	'transport'         => $selective_refresh,
			'priority' => 4,
		)
	);	
	
	$wp_customize->add_control( 
		'about_title',
		array(
		    'label'   => __('Title','pixelonetry-companion'),
		    'section' => 'about_setting',
			'type'           => 'text',
		)  
	);

    // Design & Developemt Subtitle // 
	$wp_customize->add_setting(
    	'about_subtitle',
    	array(
	        'default'			=> __('About Me','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 5,
		)
	);	
	
	$wp_customize->add_control( 
		'about_subtitle',
		array(
		    'label'   => __('Subtitle','ello'),
		    'section' => 'about_setting',
			'type'           => 'textarea',
		)  
	);

       // Design & Developemt Subtitle // 
	$wp_customize->add_setting(
    	'about_pretitle',
    	array(
	        'default'			=> __('My mission to make high-quality photography for my clients','ello'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 5,
		)
	);	
	
	$wp_customize->add_control( 
		'about_pretitle',
		array(
		    'label'   => __('Pretitle','ello'),
		    'section' => 'about_setting',
			'type'           => 'textarea',
		)  
	);
	
	// ABOUT Description // 
	$wp_customize->add_setting(
    	'about_description',
    	array(
	        'default'			=> __('Let’s Talk About Business Soluations With Us','pixelonetry-companion'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 6,
		)
	);	
	
	$wp_customize->add_control( 
		'about_description',
		array(
		    'label'   => __('Description','pixelonetry-companion'),
		    'section' => 'about_setting',
			'type'           => 'textarea',
		)  
	);
	
	// Button First //  
	$wp_customize->add_setting(
		'about_btn_first'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'priority' => 7,
		)
	);

	$wp_customize->add_control(
	'about_btn_first',
		array(
			'type' => 'hidden',
			'label' => __('Button First','pixelonetry-companion'),
			'section' => 'about_setting',
		)
	);
	
	$wp_customize->add_setting(
    	'about_btn_lbl1',
    	array(
	        'default'			=> __('Discover Us','pixelonetry-companion'),
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'transport'         => $selective_refresh,
			'priority' => 8,
		)
	);	
	
	$wp_customize->add_control( 
		'about_btn_lbl1',
		array(
		    'label'   => __('Button Label','pixelonetry-companion'),
		    'section' => 'about_setting',
			'type'           => 'text',
		)  
	);
	
	$wp_customize->add_setting(
    	'about_btn_link1',
    	array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_url',
			'priority' => 9,
		)
	);	
	
	$wp_customize->add_control( 
		'about_btn_link1',
		array(
		    'label'   => __('Link','pixelonetry-companion'),
		    'section' => 'about_setting',
			'type'           => 'text',
		)  
	);

    // Image First //  
	$wp_customize->add_setting(
		'about_head_image'
			,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_html',
			'priority' => 7,
		)
	);

	$wp_customize->add_control(
	'about_head_image',
		array(
			'type' => 'hidden',
			'label' => __('Image','pixelonetry-companion'),
			'section' => 'about_setting',
		)
	);

    // Image // 
    $wp_customize->add_setting( 
    	'about_img' , 
    	array(
			'default' 			=> PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ello/images/about/about.jpg',
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_url',	
			'transport'         => $selective_refresh,
			'priority' => 10,
		) 
	);
	
	$wp_customize->add_control( new WP_Customize_Image_Control( $wp_customize , 'about_img' ,
		array(
			'label'          => esc_html__( 'Image', 'ello'),
			'section'        => 'about_setting',
		) 
	));
}

add_action( 'customize_register', 'pixelonetry_companion_ello_about_setting' );

// ABOUT selective refresh
function elina_about_section_partials( $wp_customize ){
	
	// hs_about
	$wp_customize->selective_refresh->add_partial(
		'hs_about', array(
			'selector' => '#section-about',
			'container_inclusive' => true,
			'render_callback' => 'about_setting',
			'fallback_refresh' => true,
		)
	);
	
	// about_title
	$wp_customize->selective_refresh->add_partial( 'about_title', array(
		'selector'            => '.home-about .section-title',
		'settings'            => 'about_title',
		'render_callback'  => 'pixelonetry_companion_elina_about_title_render_callback',
	
	) );

	// about_subtitle
	$wp_customize->selective_refresh->add_partial( 'about_subtitle', array(
		'selector'            => '.home-about .section-subtitle',
		'settings'            => 'about_subtitle',
		'render_callback'  => 'pixelonetry_companion_elina_about_subtitle_render_callback',
	
	) );

	// about_img
	$wp_customize->selective_refresh->add_partial( 'about_img', array(
		'selector'            => '.home-about .ab-img .empty-class img',
		'settings'            => 'about_img',
		'render_callback'  => 'pixelonetry_companion_elina_about_img_render_callback',
	
	) );
	
	// about_description
	$wp_customize->selective_refresh->add_partial( 'about_description', array(
		'selector'            => '.home-about .entry-content',
		'settings'            => 'about_description',
		'render_callback'  => 'pixelonetry_companion_elina_about_description_render_callback',
	) );
	
	// about_pretitle
	$wp_customize->selective_refresh->add_partial( 'about_pretitle', array(
		'selector'            => '.home-about h5.pr-title',
		'settings'            => 'about_pretitle',
		'render_callback'  => 'pixelonetry_companion_elina_about_pretitle_render_callback',
	) );

	// about_btn_lbl1
	$wp_customize->selective_refresh->add_partial( 'about_btn_lbl1', array(
		'selector'            => '.home-about  a.btn-outline',
		'settings'            => 'about_btn_lbl1',
		'render_callback'  => 'pixelonetry_companion_elina_about_btn_lbl1_render_callback',
	) );
	}

add_action( 'customize_register', 'elina_about_section_partials' );

// about_title
function pixelonetry_companion_elina_about_title_render_callback() {
	return get_theme_mod( 'about_title' );
}

// about_subtitle
function pixelonetry_companion_elina_about_subtitle_render_callback() {
	return get_theme_mod( 'about_subtitle' );
}

// about_img
function pixelonetry_companion_elina_about_img_render_callback() {
	return get_theme_mod( 'about_img' );
}

// about_description
function pixelonetry_companion_elina_about_description_render_callback() {
	return get_theme_mod( 'about_description' );
}

// about_pretitle
function pixelonetry_companion_elina_about_pretitle_render_callback() {
	return get_theme_mod( 'about_pretitle' );
}

// about_btn_lbl1
function pixelonetry_companion_elina_about_btn_lbl1_render_callback() {
	return get_theme_mod( 'about_btn_lbl1' );
}