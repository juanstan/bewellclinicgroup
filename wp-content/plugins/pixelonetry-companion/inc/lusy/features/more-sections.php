<?php
function ella_more_sections_setting( $wp_customize ) {
$selective_refresh = isset( $wp_customize->selective_refresh ) ? 'postMessage' : 'refresh';

/*=========================================
Testimonials Section
=========================================*/
$wp_customize->add_section(
    'more_sections_setting', array(
        'title' => esc_html__( 'More Sections Available Pro', 'ello' ),
        'panel' => 'elina_frontpage_sections',
        'priority' => 20,
    )
);

	// slider Contents
	$wp_customize->add_setting(
		'more_sections_content_head'
		,array(
			'capability'     	=> 'edit_theme_options',
			'sanitize_callback' => 'pixelonetry_companion_sanitize_text',
			'priority' => 4,
		)
	);

	$wp_customize->add_control(
		'more_sections_content_head',
		array(
			'type' => 'hidden',
			'label' => __('Contents','ello'),
			'section' => 'more_sections_setting',
		)
	);

/** Note */
$wp_customize->add_setting(
	'more_sections_unlock',
	array(
		'default'           => '',
		'sanitize_callback' => 'wp_kses_post' 
	)
);

$wp_customize->add_control(
	new Elinalite_Note_Control( 
		$wp_customize,
		'more_sections_unlock',
		array(
			'section'     => 'more_sections_setting',
			'description' => sprintf( __( '%1$sUpgrade to Pro unlock the section.%2$s %3$sUpgrade to Pro%4$s ', 'ello' ),'<div class="pro-version-button"><span>', '</span>', '<a href="https://pixelonetry.com/downloads/lusy-premium-photography-portfolio-wordpress-theme/" target="_blank">', '</a></div>' ),
		)
	)
 );	

 /** Image */
 $wp_customize->add_setting( 
	'more_sections_img', 
	array(
		'default'           => 'one',
		'sanitize_callback' => 'elinalite_sanitize_radio'
	) 
);

$wp_customize->add_control(
	new Elinalite_Radio_Image_Control(
		$wp_customize,
		'more_sections_img',
		array(
			'section'    => 'more_sections_setting',
			'feat_class' => 'upg-to-pro',
			'choices'    => array(
				//'one' => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img01.jpg',
                //'one' => get_template_directory_uri() . '/img/sections/team_sec1.png',
				//'two' => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img02.jpg',
                //'two' => get_template_directory_uri() . '/img/sections/team_sec2.png',
			),
		)
	)
);

}

add_action( 'customize_register', 'ella_more_sections_setting' );