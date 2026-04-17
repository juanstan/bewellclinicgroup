<?php 
if ( ! function_exists( 'pixelonetry_ella_testimonial' ) ) :
	function pixelonetry_ella_testimonial() {
		$hs_testimonial				= get_theme_mod('hs_testimonial','1');		
		$testimonial_title			= get_theme_mod('testimonial_title','TESTIMONIALS');
		$testimonial_subtitle		= get_theme_mod('testimonial_subtitle','What say</span> <strong>our clients</strong>');
		$testimonial_description	= get_theme_mod('testimonial_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$testimonials				= get_theme_mod('testimonial_contents',pixelonetry_companion_get_testimonial_default());
		$testimonial_column			= get_theme_mod('testimonial_column','3');
		$testimonial_bg_img			= get_theme_mod('testimonial_bg_img',PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ella/images/testimonial/testimonial.jpg');
		$testimonial_back_attach			= get_theme_mod('testimonial_back_attach','fixed');
		if($hs_testimonial == '1'){	
			?>

<section id="section-clients" class="section testimonials-section" style="padding-top:80px; padding-bottom:80px; background:url('<?php echo esc_url($testimonial_bg_img); ?>') no-repeat <?php echo esc_attr($testimonial_back_attach); ?> center / cover rgba(0, 0, 0, 0.70);background-blend-mode:multiply;">
	<div class="container">
		<div class="row">
             <div class="col-lg-12">
            <!-- Title-->
             <div class="text-center sec-head">
			
				<h1 class="title"></h1>
		
                 
                 </div> <!-- End Title -->

				<div class="post-body">
				<?php if ( ! empty( $testimonial_subtitle ) ) : ?>	
					<h1 style="text-align: center;"><span style="color: #ffffff;"><?php echo wp_kses_post($testimonial_subtitle); ?></h1>
            <?php endif; ?>
<div class="testimonials">
                <div class="color-light"><div class="seperator medium"><span></span></div></div>
				<div class="flexslider testimonials-slider">

				<ul class="slides single-testimonlas">
				<?php
							if ( ! empty( $testimonials ) ) {
								$testimonials = json_decode( $testimonials );
								foreach ( $testimonials as $test_item ) {
									$ella_test_title = ! empty( $test_item->title ) ? apply_filters( 'ella_translate_single_string', $test_item->title, 'Testimonial section' ) : '';
									$subtitle = ! empty( $test_item->subtitle ) ? apply_filters( 'ella_translate_single_string', $test_item->subtitle, 'Testimonial section' ) : '';
									$text = ! empty( $test_item->text ) ? apply_filters( 'ella_translate_single_string', $test_item->text, 'Testimonial section' ) : '';
									//$image = ! empty( $test_item->image_url ) ? apply_filters( 'ella_translate_single_string', $test_item->image_url, 'Testimonial section' ) : '';
									?>
								

									<li>
									<?php if ( ! empty( $text ) ) : ?>
                                <i class="fa fa-quote-right"></i>
								<h3><p><?php echo esc_html( $text ); ?></p></h3>
								<?php endif; ?>	
								<?php if ( ! empty( $ella_test_title ) ) : ?>
                                <h4> - <span><?php echo esc_html( $ella_test_title ); ?></span>, <?php echo esc_html( $subtitle ); ?></h4>
								<?php endif; ?>
							</li>

										<!--<div class="testimonials-client">
											<?php if ( ! empty( $image ) ) : ?>
												<div class="img-fluid">
													<img src="<?php echo esc_url( $image ); ?>" data-img-url="<?php echo esc_url( $image ); ?>" <?php if ( ! empty( $title ) ) : ?> alt="<?php echo esc_attr( $title ); ?>" title="<?php echo esc_attr( $title ); ?>" <?php endif; ?> />
												</div>
											<?php endif; ?>
										</div> -->
											
										<?php
										$current_theme = wp_get_theme();
										if ($current_theme->get('Name') === 'CoraPress') { ?>
											<div class="lg-shape32"><img src="<?php echo esc_url(PIXELONETRY_COMPANION_PLUGIN_URL); ?>/inc/corapress/images/clipArt/testimonials/shape3.png" alt="image"></div>
											<div class="lg-shape33"><img src="<?php echo esc_url(PIXELONETRY_COMPANION_PLUGIN_URL); ?>/inc/corapress/images/clipArt/testimonials/shape4.png" alt="image"></div>
											<div class="lg-shape34"><img src="<?php echo esc_url(PIXELONETRY_COMPANION_PLUGIN_URL); ?>/inc/corapress/images/clipArt/testimonials/shape5.png" alt="image"></div>
											<div class="lg-shape35"><img src="<?php echo esc_url(PIXELONETRY_COMPANION_PLUGIN_URL); ?>/inc/corapress/images/clipArt/testimonials/shape6.png" alt="image"></div>
										<?php } else { ?>
											<!--<div class="lg-shape32"><img src="<?php echo esc_url(PIXELONETRY_COMPANION_PLUGIN_URL); ?>/inc/cozipress/images/clipArt/testimonials/shape3.png" alt="image"></div>-->
										<?php } ?>
										
								<?php } } ?>
								</ul> <!-- end single testimoinlas -->
				</div> 
                </div>
				</div>
                
                </div> <!-- Column 12 -->
                </div> <!-- End Row -->
            </div> <!-- End Container -->
        </section> <!-- End Section -->

		
				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_ella_testimonial' ) ) {
			$section_priority = apply_filters( 'ella_section_priority', 15, 'pixelonetry_ella_testimonial' );
			add_action( 'elina_sections', 'pixelonetry_ella_testimonial', absint( $section_priority ) );
		}	
