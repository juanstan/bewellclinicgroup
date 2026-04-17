<?php
function ello_testimonials_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';

/*=========================================
Testimonials Section
=========================================*/
$wp_customize->add_section(
    'testimonials_setting', array(
        'title' => esc_html__( 'Testimonials Section', 'ello' ),
        'panel' => 'elina_frontpage_sections',
        'priority' => 5,
    )
);

	// slider Contents
	$wp_customize->add_setting(
		'testimonials_content_head'
		,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
		'testimonials_content_head',
		array(
			'type' => 'hidden',
			'label' => __('Contents','ello'),
			'section' => 'testimonials_setting',
		)
	);

/** Note */
$wp_customize->add_setting(
	'testimonials_sec_unlock',
	array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post' 
	)
);

$wp_customize->add_control(
	new Elinalite_Note_Control( 
		$wp_customize,
		'testimonials_sec_unlock',
		array(
			'section'     => 'testimonials_setting',
			'description' => sprintf( __( '%1$sUpgrade to Pro unlock the section.%2$s %3$sUpgrade to Pro%4$s ', 'ello' ),'<div class="pro-version-button"><span>', '</span>', '<a href="https://pixelonetry.com/downloads/ello-creative-photography-wordpress-theme/" target="_blank">', '</a></div>' ),
		)
	)
 );	

 /** Image */
 $wp_customize->add_setting( 
	'testimonials_sec_img', 
	array(
		'default'           => 'one',
		'sanitize_callback' => 'elinalite_sanitize_radio'
	) 
);

$wp_customize->add_control(
	new Elinalite_Radio_Image_Control(
		$wp_customize,
		'testimonials_sec_img',
		array(
			'section'    => 'testimonials_setting',
			'feat_class' => 'upg-to-pro',
			'choices'    => array(
				//'one' => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img01.jpg',
                'one' => get_template_directory_uri() . '/img/sections/client_sec1.png',
				//'two' => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img02.jpg',
                'two' => get_template_directory_uri() . '/img/sections/client_sec2.png',
			),
		)
	)
);

}

add_action( 'customize_register', 'ello_testimonials_setting' );