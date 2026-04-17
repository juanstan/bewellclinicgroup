
 
 <!--===// Start: Slider
 	=================================--> 
 	<?php  
 	if ( ! function_exists( 'pixelonetry_ello_slider' ) ) :
 		function pixelonetry_ello_slider() {
 			$slider = get_theme_mod('slider',pixelonetry_companion_get_slider_default());
 			?>	

	<!--===// Start: Slider
		=================================-->        
		<header class="header slider-fade">
			<div class="owl-carousel owl-theme">
				<?php
				if ( ! empty( $slider ) ) {
					$allowed_html = array(
						'br'     => array(),
						'em'     => array(),
						'strong' => array(),
						'span'   => array(),
						'b'      => array(),
						'i'      => array(),
					);
					$slider = json_decode( $slider );
					foreach ( $slider as $slide_item ) {
						$ello_slide_title = ! empty( $slide_item->title ) ? apply_filters( 'ello_translate_single_string', $slide_item->title, 'slider section' ) : '';
						$subtitle = ! empty( $slide_item->subtitle ) ? apply_filters( 'ello_translate_single_string', $slide_item->subtitle, 'slider section' ) : '';
						$text = ! empty( $slide_item->text ) ? apply_filters( 'ello_translate_single_string', $slide_item->text, 'slider section' ) : '';
						$button = ! empty( $slide_item->text2) ? apply_filters( 'ello_translate_single_string', $slide_item->text2,'slider section' ) : '';
						$ello_slide_link = ! empty( $slide_item->link ) ? apply_filters( 'ello_translate_single_string', $slide_item->link, 'slider section' ) : '';
						$image = ! empty( $slide_item->image_url ) ? apply_filters( 'ello_translate_single_string', $slide_item->image_url, 'slider section' ) : '';
						 // stop auto replace and upload img original size 
                        $image = preg_replace('/-\d+x\d+(?=\.(jpg|jpeg|png|gif)$)/i', '', $image);
						$open_new_tab = ! empty( $slide_item->open_new_tab ) ? apply_filters( 'ello_translate_single_string', $slide_item->open_new_tab, 'slider section' ) : '';
					//$align = $slide_item->slide_align;
						$align = ! empty( $slide_item->slide_align ) ? apply_filters( 'ello_translate_single_string', $slide_item->slide_align, 'slider section' ) : '';
						?>
						<div class="text-right item bg-img" data-overlay-dark="3" >
							<?php if ( ! empty( $image ) ) : ?>
								<img src="<?php echo esc_url( $image ); ?>" data-img-url="<?php echo esc_url( $image ); ?>" <?php if ( ! empty( $ello_slide_title ) ) : ?> alt="<?php echo esc_attr( $ello_slide_title ); ?>" title="<?php echo esc_attr( $ello_slide_title ); ?>" <?php endif; ?> />
							<?php endif; ?>
							<div class="v-middle caption mt-30">
								<div class="container">
									<div class="row">
										<div class="col-md-6 offset-md-6">                                
											<div class="o-hidden text-<?php echo esc_attr($align); ?>">
												<?php if ( ! empty( $ello_slide_title ) ) : ?>
													<h4 data-animation="fadeInUp" data-delay="150ms"><?php echo wp_kses(html_entity_decode($ello_slide_title), $allowed_html)?></h4>
												<?php endif; ?>
												
												<?php if ( ! empty( $subtitle ) ) : ?>
													<h1 data-animation="fadeInUp" data-delay="200ms"><?php echo wp_kses(html_entity_decode($subtitle), $allowed_html)?></h1>
												<?php endif; ?>
												
												<?php if ( ! empty( $text ) ) : ?>
													<p data-animation="fadeInUp" data-delay="500ms"><?php echo wp_kses(html_entity_decode($text), $allowed_html)?></p>
												<?php endif; ?>	
												
												<?php if ( ! empty( $button ) ) : ?>
													<a data-animation="fadeInUp" data-delay="800ms" href="<?php echo esc_url( $ello_slide_link ); ?>" <?php if($open_new_tab== 'yes' || $open_new_tab== '1') { echo "target='_blank'"; } ?> class="butn btn btn-outline-light btn-large"><span><?php echo esc_html( $button ); ?></span></a>
												<?php endif; ?>	
												
												
											</div>
										</div>
									</div>
								</div>
							</div>
						</div>
					<?php } } ?>
				</div>
				 <!-- Inner Elements --> 
			<div class="inner-elements">
      <div class="container">
                        <div class="social-media">
          <h6>Follow Us</h6>
		  <?php do_action( 'ellolite_header_social' ); ?>
              </div>
        <!-- end social-media --> 
      </div>
      <!-- end container --> 
    </div>
    <!-- end inner-elements --> 
			</header>
			
			<?php	
		}
	endif;
	if ( function_exists( 'pixelonetry_ello_slider' ) ) {
		$section_priority = apply_filters( 'ello_section_priority', 11, 'pixelonetry_ello_slider' );
		add_action( 'elina_sections', 'pixelonetry_ello_slider', absint( $section_priority ) );
	}
	?>
    <!-- End: Slider
    =================================-->