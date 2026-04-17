<?php 
if ( ! function_exists( 'pixelonetry_lusy_slider' ) ) :
	function pixelonetry_lusy_slider() {
		$hs_portrait_slider					=	get_theme_mod('hs_portrait_slider','1');		
		$portrait_title				= get_theme_mod('portrait_title','Jessica Dan / Photographer');
		$portrait_subtitle			= get_theme_mod('portrait_subtitle','+1 650-444-0000');
		$design_description		= get_theme_mod('design_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$portrait_contents			= get_theme_mod('portrait_contents',pixelonetry_companion_get_portrait_slider_default());
		$design_left_img			= get_theme_mod('design_left_img',PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ello/images/about/about.jpg');
		if($hs_portrait_slider == '1') { 
			?>

 <div id="slider-section" class="wrapper dark-wrapper slider-home">
    <div class="container-fluid p-10">
      <div class="swiper-container-wrapper swiper-auto swiper-portrait" data-aos="fade">
        <div class="swiper-container text-center">
          <div class="swiper-wrapper slider-wrp">
		
			<?php
				if ( ! empty( $portrait_contents ) ) {
					$allowed_html = array(
						'br'     => array(),
						'em'     => array(),
						'strong' => array(),
						'span'   => array(),
						'b'      => array(),
						'i'      => array(),
					);
					$portrait_contents = json_decode( $portrait_contents );
					foreach ( $portrait_contents as $design_item ) {
						$icon = ! empty( $design_item->icon_value) ? apply_filters( 'lusy_translate_single_string', $design_item->icon_value,'design section' ) : '';
						$image = ! empty( $design_item->image_url ) ? apply_filters( 'lusy_translate_single_string', $design_item->image_url, 'service section' ) : '';
						 // stop auto replace and upload img original size 
                        $image = preg_replace('/-\d+x\d+(?=\.(jpg|jpeg|png|gif)$)/i', '', $image);
						$service_title = ! empty( $design_item->service_title ) ? esc_attr( $design_item->service_title ) : 'Gallery'; // Default fallback for alt text
						?>
							
									<?php if ( ! empty( $image ) ) {?>
						
					 <div class="swiper-slide"><img decoding="async" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $service_title ); ?>"> </div>
			         
									<?php } ?>
									<?php } } ?>
          
          </div>  <!-- .swiper-wrapper --> 
         
       </div>  <!-- .swiper-container -->
       
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
      </div> 
      <!-- .swiper-container-wrapper --> 
     </div>  <!-- /.container-fluid --> 
   
   </div> <!-- /.wrapper --> 

      <div class="lusy-hero slider-home">
         <!--    <div class="bottom-fade"></div> --> 
            <div class="container">
                <div class="row">
                    <div class="col-md-12">
                         <div class="number">
							<?php if ( ! empty( $portrait_subtitle ) ) : ?>	
                                <a href="tel:<?php echo wp_kses_post($portrait_subtitle); ?>" target="_blank">
                                    <span class="section-subtitle"><?php echo wp_kses_post($portrait_subtitle); ?></span>
                                </a>
							<?php endif; ?>
                            </div>
                        
                                 <div class="arrow bounce text-center">
                                <a href="#services" class="">
                                    <i class="ti-angle-double-down"></i>
                                </a>
                            </div>
                        
                           <div class="right-bottom-text">
							<?php if ( ! empty( $portrait_title ) ) : ?>
                                <span class="section-title"><?php echo wp_kses_post($portrait_title); ?></span>
								<?php endif; ?>
                            </div>
                                            </div>
                </div>
            </div>
        </div>

				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_lusy_slider' ) ) {
			$section_priority = apply_filters( 'lusy_section_priority', 11, 'pixelonetry_lusy_slider' );
			add_action( 'elina_sections', 'pixelonetry_lusy_slider', absint( $section_priority ) );
		}
		