<?php
/*
 *
 * Social Icon
 */
function pixelonetry_companion_get_social_icon_default() {
	return apply_filters(
		'pixelonetry_companion_get_social_icon_default', json_encode(
				 array(
				array(
					'icon_value'	  =>  esc_html__( 'fa-facebook', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_header_social_001',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fa-twitter', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_header_social_003',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fa-instagram', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_header_social_004',
				),
			)
		)
	);
}



/*
 *
 * Footer Social Icon
 */
function pixelonetry_companion_get_footer_social_icon_default() {
	return apply_filters(
		'pixelonetry_companion_get_footer_social_icon_default', json_encode(
				 array(
				array(
					'icon_value'	  =>  esc_html__( 'fa-facebook', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_footer_social_001',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fa-twitter', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_footer_social_002',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fa-google-plus', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_footer_social_003',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fa-pinterest', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_footer_social_004',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fa-instagram', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_footer_social_005',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fa-dribbble', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_footer_social_006',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fa-linkedin', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_footer_social_007',
				),
				array(
					'icon_value'	  =>  esc_html__( 'fa-skype', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_footer_social_008',
				),
			)
		)
	);
}



/*
 *
 * Footer Contact Info
 */
 function pixelonetry_companion_get_foot_info_default() {
	return apply_filters(
		'pixelonetry_companion_get_foot_info_default', json_encode(
				 array(
				array(
					'title'           => esc_html__( 'Online 24/7', 'pixelonetry-companion' ),
					'text'            => esc_html__( '70 975 975 70', 'pixelonetry-companion' ),
					'icon_value'       => 'fa-comments',
					'id'              => 'customizer_repeater_foot_info_001',
					
				),
				array(
					'title'           => esc_html__( 'Send Us Email', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Info@example.com', 'pixelonetry-companion' ),
					'icon_value'       => 'fa-envelope',
					'id'              => 'customizer_repeater_foot_info_002',			
				),
			)
		)
	);
}


/*
 *
 * Slider Default
 */
 function pixelonetry_companion_get_slider_default() {
	return apply_filters(
		'pixelonetry_companion_get_slider_default', json_encode(
				 array(
				array(
					//'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img01.jpg',
					'image_url'       => get_stylesheet_directory_uri() . '/img/slide/1.jpg',
					'title'           => esc_html__( 'Welcome to Ella studio', 'pixelonetry-companion' ),
					'subtitle'         => esc_html__( 'Emma & Ella', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'We are head of photography agency team', 'pixelonetry-companion' ),
					'text2'	  =>  esc_html__( 'Buy Now', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'button_second'	  =>  esc_html__( 'Learn More', 'pixelonetry-companion' ),
					'link2'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					"slide_align" => "left", 
					'id'              => 'customizer_repeater_slider_001',
				),
				array(
				//	'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img02.jpg',
				    'image_url'       => get_stylesheet_directory_uri() . '/img/slide/2.jpg',
				    'title'           => esc_html__( 'Our clients are people like you', 'pixelonetry-companion' ),
					'subtitle'         => esc_html__( 'Julia Karls', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Professional young photograpers', 'pixelonetry-companion' ),
					'text2'	  =>  esc_html__( 'Buy Now', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'button_second'	  =>  esc_html__( 'Learn More', 'pixelonetry-companion' ),
					'link2'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					"slide_align" => "center", 
					'id'              => 'customizer_repeater_slider_002',
				),
				array(
					//'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img03.jpg',
					'image_url'       => get_stylesheet_directory_uri() . '/img/slide/3.jpg',
					'title'           => esc_html__( 'Come on in to see for yourself', 'pixelonetry-companion' ),
					'subtitle'         => esc_html__( 'Jose & Stella', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Happiness for a lifetime', 'pixelonetry-companion' ),
					'text2'	  =>  esc_html__( 'Buy Now', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					'button_second'	  =>  esc_html__( 'Learn More', 'pixelonetry-companion' ),
					'link2'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					"slide_align" => "right", 
					'id'              => 'customizer_repeater_slider_003',
			
				),
			)
		)
	);
}


/*
 *
 * Info Default
 */
 function pixelonetry_companion_get_info_default() {
	return apply_filters(
		'pixelonetry_companion_get_info_default', json_encode(
				 array(
				array(
					'title'           => esc_html__( 'Expert Work', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Lorem ipsum dolor sit amet, consectetur.', 'pixelonetry-companion' ),
					'icon_value'       => 'fa-user',
					//'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'images/services/1.png',
					//'image_url'       => get_template_directory_uri() . '/img/services/1.jpg',
					'id'              => 'customizer_repeater_info_001',
					
				),
				array(
					'title'           => esc_html__( '24/7 Support', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Lorem ipsum dolor sit amet, consectetur.', 'pixelonetry-companion' ),
					'icon_value'       => 'fa-headphones',
					//'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/services/service-img.png',
					'image_url'       => get_template_directory_uri() . 'img/services/2.jpg',
					'id'              => 'customizer_repeater_info_002',				
				),
				array(
					'title'           => esc_html__( 'Creative Design', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Lorem ipsum dolor sit amet, consectetur.', 'pixelonetry-companion' ),
					'icon_value'       => 'fa-edit',
					//'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/services/service-img.png',
					'image_url'       => get_template_directory_uri() . 'img/services/3.jpg',
					'id'              => 'customizer_repeater_info_003',
				),
				array(
					'title'           => esc_html__( 'Well Experienced', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Lorem ipsum dolor sit amet, consectetur.', 'pixelonetry-companion' ),
					'icon_value'       => 'fa-trophy',
					//'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/services/service-img.png',
					'image_url'       => get_template_directory_uri() . '/img/services/1.jpg',
					'id'              => 'customizer_repeater_info_004',
				),
			)
		)
	);
}



/*
 *
 * Service Default
 */
 function pixelonetry_companion_get_service_default() {
	return apply_filters(
		'pixelonetry_companion_get_service_default', json_encode(
				 array(
				array(
					'icon_value'       => 'fa-ambulance',
					'title'           => esc_html__( 'We Market', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'The web is a big place, so we shout loudly.. ', 'pixelonetry-companion' ),
					'text2'	  =>  esc_html__( 'Read More', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					//'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/services/services-img.png',
					//'image_url'       => get_template_directory_uri() . '/img/services/1.jpg',
					'id'              => 'customizer_repeater_service_001',
					
				),
				array(
					'icon_value'       => 'fa-birthday-cake',
					'title'           => esc_html__( 'We Nurture', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Our client’s companies grow and mature with us.. ', 'pixelonetry-companion' ),
					'text2'	  =>  esc_html__( 'Read More', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
				//	'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ello/images/slider/img01.jpg',
					//'image_url'       => get_template_directory_uri() . '/img/services/2.jpg',
					'id'              => 'customizer_repeater_service_002',				
				),
				array(
					'icon_value'       => 'fa-briefcase',
					'title'           => esc_html__( 'We Care', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Small teams with one on one client liasions.. ', 'pixelonetry-companion' ),
					'text2'	  =>  esc_html__( 'Read More', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					//'image_url'       => get_template_directory_uri() . '/img/services/3.jpg',
					'id'              => 'customizer_repeater_service_003',
				),
				array(
					'icon_value'       => 'fa-female',
					'title'           => esc_html__( 'We Build', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Mobile, web, server, we develop for all of them.. ', 'pixelonetry-companion' ),
					'text2'	  =>  esc_html__( 'Read More', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
				//	'image_url'       => get_template_directory_uri() . '/img/services/4.jpg',
					'id'              => 'customizer_repeater_service_004',
				),
				array(
					'icon_value'       => 'fa-asterisk',
					'title'           => esc_html__( 'We Design', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'A team of creative professionals ready to roll.. ', 'pixelonetry-companion' ),
					'text2'	  =>  esc_html__( 'Read More', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					//'image_url'       => get_template_directory_uri() . '/img/services/5.jpg',
					'id'              => 'customizer_repeater_service_005',
				),
				array(
					'icon_value'       => 'fa-heart',
					'title'           => esc_html__( 'We Creative', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'A elegant professionals creative members to roll.. ', 'pixelonetry-companion' ),
					'text2'	  =>  esc_html__( 'Read More', 'pixelonetry-companion' ),
					'link'	  =>  esc_html__( '#', 'pixelonetry-companion' ),
					//'image_url'       => get_template_directory_uri() . '/img/services/5.jpg',
					'id'              => 'customizer_repeater_service_006',
				),
			)
		)
	);
}

/*
 *
 * Team Default
 */
function pixelonetry_companion_get_team_default() {
	return apply_filters(
		'pixelonetry_companion_get_team_default', json_encode(
				 array(
				array(
					//'icon_value'       => 'fa-ambulance',
					'title'           => esc_html__( 'Isabella Moro', 'pixelonetry-companion' ),
					'subtitle'           => esc_html__( 'Designer', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Lorem ipsum dolor sit amet, conse tu ert adipiscing elit. Donec odio quis qi que volutpat mattis eros. Sed adipisin cing.', 'pixelonetry-companion' ),
					//'text2'	  =>  esc_html__( 'Read More', 'pixelonetry-companion' ),
					'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ella/images/team/1.jpg',
					//'image_url'       => get_template_directory_uri() . '/img/services/1.jpg',
					'id'              => 'customizer_repeater_team_001',
				   'social_repeater' => json_encode(
					array(
						array(
							'id'   => 'customizer-repeater-social-repeater-team_001',
							'link' => 'facebook.com',
							'icon' => 'fa-facebook',
						),
						array(
							'id'   => 'customizer-repeater-social-repeater-team_003',
							'link' => 'twitter.com',
							'icon' => 'fa-twitter',
						),
						array(
							'id'   => 'customizer-repeater-social-repeater-team_004',
							'link' => 'pinterest.com',
							'icon' => 'fa-instagram',
					),
				 )
			),
					
				),
				array(
					//'icon_value'       => 'fa-birthday-cake',
					'title'           => esc_html__( 'Jessica Bean', 'pixelonetry-companion' ),
					'subtitle'           => esc_html__( 'Developer', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Lorem ipsum dolor sit amet, conse tu ert adipiscing elit. Donec odio quis qi que volutpat mattis eros. Sed adipisin cing.', 'pixelonetry-companion' ),
				//'text2'	  =>  esc_html__( 'Read More', 'pixelonetry-companion' ),
				'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ella/images/team/2.jpg',
					//'image_url'       => get_template_directory_uri() . '/img/services/2.jpg',
					'id'              => 'customizer_repeater_team_002',	
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'customizer-repeater-social-repeater-team_0011',
								'link' => 'facebook.com',
								'icon' => 'fa-facebook',
							),
							array(
								'id'   => 'customizer-repeater-social-repeater-team_0012',
								'link' => 'twitter.com',
								'icon' => 'fa-twitter',
							),
							array(
								'id'   => 'customizer-repeater-social-repeater-team_0013',
								'link' => 'pinterest.com',
								'icon' => 'fa-instagram',
							),
				 	),			
				  ),			
				),
				array(
					//'icon_value'       => 'fa-briefcase',
					'title'           => esc_html__( 'Stella Ive', 'pixelonetry-companion' ),
					'subtitle'           => esc_html__( 'Founder', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Lorem ipsum dolor sit amet, conse tu ert adipiscing elit. Donec odio quis qi que volutpat mattis eros. Sed adipisin cing.', 'pixelonetry-companion' ),
					//'text2'	  =>  esc_html__( 'Read More', 'pixelonetry-companion' ),
					'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ella/images/team/3.jpg',
					//'image_url'       => get_template_directory_uri() . '/img/services/3.jpg',
					'id'              => 'customizer_repeater_team_003',
					'social_repeater' => json_encode(
						array(
							array(
								'id'   => 'customizer-repeater-social-repeater-team_0021',
								'link' => 'facebook.com',
								'icon' => 'fa-facebook',
							),
							array(
								'id'   => 'customizer-repeater-social-repeater-team_0022',
								'link' => 'twitter.com',
								'icon' => 'fa-twitter',
							),
							array(
								'id'   => 'customizer-repeater-social-repeater-team_0023',
								'link' => 'pinterest.com',
								'icon' => 'fa-instagram',
							),
						)
					),
				),
			)
		)
	);
}

/*
 *
 * Design & Develpement Default
 */
 function pixelonetry_companion_get_design_default() {
	return apply_filters(
		'pixelonetry_companion_get_design_default', json_encode(
				 array(
				array(
					'image_url'       => get_template_directory_uri() . '/img/gallery/1.jpg',
					//'icon_value'       => 'fa-bar-chart',
					//'title'           => esc_html__( 'Flexible Office ', 'pixelonetry-companion' ),
					'id'              => 'customizer_repeater_design_001',
					
				),
				array(
					//'icon_value'       => 'fa-search',
					//'title'           => esc_html__( 'Macbook Pro', 'pixelonetry-companion' ),
					'image_url'       => get_template_directory_uri() . '/img/gallery/2.jpg',
					'id'              => 'customizer_repeater_design_002',				
				),
				array(
					//'icon_value'       => 'fa-life-ring',
					//'title'           => esc_html__( 'Training & Support', 'pixelonetry-companion' ),
					'image_url'       => get_template_directory_uri() . '/img/gallery/3.jpg',
					'id'              => 'customizer_repeater_design_003',
				),
				array(
					//'icon_value'       => 'fa-umbrella',
					//'title'           => esc_html__( 'Generous Holidays', 'pixelonetry-companion' ),
					'image_url'       => get_template_directory_uri() . '/img/gallery/4.jpg',
					'id'              => 'customizer_repeater_design_004',
				),
				array(
					//'icon_value'       => 'fa-coffee',
					//'title'           => esc_html__( 'Friday Teatime', 'pixelonetry-companion' ),
					'image_url'       => get_template_directory_uri() . '/img/gallery/5.jpg',
					'id'              => 'customizer_repeater_design_005',
				),
				array(
					//'icon_value'       => 'fa-th',
					//'title'           => esc_html__( 'Well Stocked Fridge', 'pixelonetry-companion' ),
					'image_url'       => get_template_directory_uri() . '/img/gallery/6.jpg',
					'id'              => 'customizer_repeater_design_006',

				),
				array(
					//'icon_value'       => 'fa-paint-brush',
					//'title'           => esc_html__( 'Design & Branding', 'pixelonetry-companion' ),
					'image_url'       => get_template_directory_uri() . '/img/gallery/7.jpg',
					'id'              => 'customizer_repeater_design_007',
				),
				array(
					//'icon_value'       => 'fa-truck',
					//'title'           => esc_html__( 'More Stuff', 'pixelonetry-companion' ),
					'image_url'       => get_template_directory_uri() . '/img/gallery/8.jpg',
					'id'              => 'customizer_repeater_design_008',
				),
				array(
					//'icon_value'       => 'fa-truck',
					//'title'           => esc_html__( 'More Stuff', 'pixelonetry-companion' ),
					'image_url'       => get_template_directory_uri() . '/img/gallery/9.jpg',
					'id'              => 'customizer_repeater_design_009',
				)
			)
		)
	);
}


/*
 *
 * Funfact Default
 */
 function pixelonetry_companion_get_funfact_default() {
	return apply_filters(
		'pixelonetry_companion_get_funfact_default', json_encode(
				 array(
				array(
					'title'           => esc_html__( '254', 'pixelonetry-companion' ),
					'subtitle'           => esc_html__( '+', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Expert Consultants', 'pixelonetry-companion' ),
					'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/spinsoft/images/funfact/img01.png',
					'id'              => 'customizer_repeater_funfact_001',
					
				),
				array(
					'title'           => esc_html__( '807', 'pixelonetry-companion' ),
					'subtitle'           => esc_html__( '+', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Development Hours', 'pixelonetry-companion' ),
					'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/spinsoft/images/funfact/img02.png',
					'id'              => 'customizer_repeater_funfact_002',			
				),
				array(
					'title'           => esc_html__( '926', 'pixelonetry-companion' ),
					'subtitle'           => esc_html__( '+', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Trusted Clients', 'pixelonetry-companion' ),
					'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/spinsoft/images/funfact/img03.png',
					'id'              => 'customizer_repeater_funfact_003',
				),
				array(
					'title'           => esc_html__( '543', 'pixelonetry-companion' ),
					'subtitle'           => esc_html__( '+', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Projects Delivered', 'pixelonetry-companion' ),
					'image_url'       => PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/spinsoft/images/funfact/img04.png',
					'id'              => 'customizer_repeater_funfact_004',
				)
			)
		)
	);
}



/*
 *
 * Testimonial Default
 */
 
 function pixelonetry_companion_get_testimonial_default() {
	return apply_filters(
		'pixelonetry_companion_get_testimonial_default', json_encode(
			array(
				array(
					'title'           => esc_html__( 'Frank Chimero', 'pixelonetry-companion' ),
					'subtitle'        => esc_html__( 'Designer', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Good design is all about making other designers feel like idiots because that idea wasn’t theirs.', 'pixelonetry-companion' ),
					//'image_url'		  =>  PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/spinsoft/images/testimonials/img01.png',
					'id'              => 'customizer_repeater_testimonial_001',
				),
				array(
					'title'           => esc_html__( 'Massimo Vignelli', 'pixelonetry-companion' ),
					'subtitle'        => esc_html__( 'Architect', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'The life of a designer is a life of fight: fight against the ugliness.', 'pixelonetry-companion' ),
					//'image_url'		  =>  PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/spinsoft/images/testimonials/img02.png',
					'id'              => 'customizer_repeater_testimonial_002',
				),
				array(
					'title'           => esc_html__( 'Daniel Mall', 'pixelonetry-companion' ),
					'subtitle'        => esc_html__( 'Technologist', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Technology over technique produces emotionless design.', 'pixelonetry-companion' ),
					//'image_url'		  =>  PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/spinsoft/images/testimonials/img03.png',
					'id'              => 'customizer_repeater_testimonial_003',
				),
				array(
					'title'           => esc_html__( 'Sir Alec Issigonis', 'pixelonetry-companion' ),
					'subtitle'        => esc_html__( 'Designer', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'A camel is a horse designed by a committee.', 'pixelonetry-companion' ),
					//'image_url'		  =>  PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/spinsoft/images/testimonials/img03.png',
					'id'              => 'customizer_repeater_testimonial_004',
				),
				array(
					'title'           => esc_html__( 'Noreen Morioka', 'pixelonetry-companion' ),
					'subtitle'        => esc_html__( 'Client', 'pixelonetry-companion' ),
					'text'            => esc_html__( 'Being a famous designer is like being a famous dentist.', 'pixelonetry-companion' ),
					//'image_url'		  =>  PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/spinsoft/images/testimonials/img03.png',
					'id'              => 'customizer_repeater_testimonial_005',
				)
		    )
		)
	);
}


