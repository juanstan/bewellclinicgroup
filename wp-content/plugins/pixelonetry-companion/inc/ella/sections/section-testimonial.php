<?php 
if ( ! function_exists( 'pixelonetry_ella_testimonial' ) ) :
	function pixelonetry_ella_testimonial() {
		$hs_testimonial				= get_theme_mod('hs_testimonial','1');		
		$testimonial_title			= get_theme_mod('testimonial_title','TESTIMONIALS');
		$testimonial_subtitle		= get_theme_mod('testimonial_subtitle','Best Features');
		$testimonial_description	= get_theme_mod('testimonial_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$testimonials				= get_theme_mod('testimonial_contents',pixelonetry_companion_get_testimonial_default());
		$testimonial_column			= get_theme_mod('testimonial_column','3');
		$testimonial_bg_img			= get_theme_mod('testimonial_bg_img',PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/ella/images/testimonial/testimonial.jpg');
		$testimonial_back_attach			= get_theme_mod('testimonial_back_attach','fixed');
		if($hs_testimonial == '1'){	
			?>


<section class="pe-main-section pe-view-layout-block pe-view-layout-block-7 pe-style-dark pe-bg-center testimonials-section" id="section-clients" style="padding: 80px 0px 80px 0px; background:url('<?php echo esc_url($testimonial_bg_img); ?>') no-repeat <?php echo esc_attr($testimonial_back_attach); ?> center / cover rgba(0, 0, 0, 0.70);background-blend-mode:multiply;">

<div class="sec-head custom-font text-center">
<?php if ( ! empty( $testimonial_subtitle ) ) : ?>	
	<h6 class="title-h6 wow fadeIn" data-wow-delay=".5s"><?php echo wp_kses_post($testimonial_subtitle); ?></h6>	 							
<?php endif; ?>
<?php if ( ! empty( $testimonial_title ) ) : ?>
	<h2 class="wow title-class"><?php echo wp_kses_post($testimonial_title); ?></h2>
	<span class="tbg" style="font-size: 10vw"><?php echo wp_kses_post($testimonial_title); ?></span>
<?php endif; ?>	
</div> <!-- end title -->

<div class="pe-block pe-view-layout-block pe-view-layout-block-8  pe-view-layout-class-testimonials">
<div class="pe-block" ><div class="pe-container pe-block">
<div class="row-fluid carouselBox" data-slidewidth="940">				
			
<?php
							if ( ! empty( $testimonials ) ) {
								$testimonials = json_decode( $testimonials );
								foreach ( $testimonials as $test_item ) {
									$ella_test_title = ! empty( $test_item->title ) ? apply_filters( 'ella_translate_single_string', $test_item->title, 'Testimonial section' ) : '';
									$subtitle = ! empty( $test_item->subtitle ) ? apply_filters( 'ella_translate_single_string', $test_item->subtitle, 'Testimonial section' ) : '';
									$text = ! empty( $test_item->text ) ? apply_filters( 'ella_translate_single_string', $test_item->text, 'Testimonial section' ) : '';
									//$image = ! empty( $test_item->image_url ) ? apply_filters( 'ella_translate_single_string', $test_item->image_url, 'Testimonial section' ) : '';
									?>
									<div 
										data-autopause="enabled"
										data-delay="0"
										>
										<div class="single-testimonlas">
										    <div>

											<?php if ( ! empty( $text ) ) : ?>
											<i class="icon-quote"></i>
											<h2><?php echo esc_html( $text ); ?></h2>
											<?php endif; ?>	

											<?php if ( ! empty( $ella_test_title ) ) : ?>
											<cite>
											&mdash;
											<span class="accent"><?php echo esc_html( $ella_test_title ); ?></span>, <?php echo esc_html( $subtitle ); ?>			
											</cite>
											<?php endif; ?>

										<!--<div class="testimonials-client">
											<?php if ( ! empty( $image ) ) : ?>
												<div class="img-fluid">
													<img src="<?php echo esc_url( $image ); ?>" data-img-url="<?php echo esc_url( $image ); ?>" <?php if ( ! empty( $title ) ) : ?> alt="<?php echo esc_attr( $title ); ?>" title="<?php echo esc_attr( $title ); ?>" <?php endif; ?> />
												</div>
											<?php endif; ?>
										</div> -->
											</div>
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
										</div>  
	                               </div> <!-- end single testimoinlas -->
								<?php } } ?>
			
			
	</div>

<div class="row-fluid">
	<div class="carousel-nav">
		<a href="#" class="prev-btn"><i class="icon-left-open"></i></a>
		<a href="#" class="next-btn"><i class="icon-right-open"></i></a>
	</div>
</div>
</div></div></div></section>

		
				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_ella_testimonial' ) ) {
			$section_priority = apply_filters( 'ella_section_priority', 15, 'pixelonetry_ella_testimonial' );
			add_action( 'elina_sections', 'pixelonetry_ella_testimonial', absint( $section_priority ) );
		}	
