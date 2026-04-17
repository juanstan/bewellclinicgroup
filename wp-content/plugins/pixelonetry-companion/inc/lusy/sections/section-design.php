<?php 
if ( ! function_exists( 'pixelonetry_lusy_design' ) ) :
	function pixelonetry_lusy_design() {
		$hs_design					=	get_theme_mod('hs_design','1');		
		$design_title				= get_theme_mod('design_title','Portfolio');
		$design_subtitle			= get_theme_mod('design_subtitle','Photo Gallery');
		$design_description		= get_theme_mod('design_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$design_contents			= get_theme_mod('design_contents',pixelonetry_companion_get_design_default());
		$design_left_img			= get_theme_mod('design_left_img',PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ello/images/about/about.jpg');
		if($hs_design == '1') { 
			?>

		<section id="portfolio" class="section-padding design-home">
	        <div class="container">

			<div class="row">
	               	<div class="col-md-12 text-center"> 
	<div class="sec-head custom-font text-center">
		<?php if ( ! empty( $design_title ) ) : ?>
	<h6 class="section-title title-h6 wow fadeIn" data-wow-delay=".5s"><?php echo wp_kses_post($design_title); ?></h6>	
	     <?php endif; ?>  	
		 <?php if ( ! empty( $design_subtitle ) ) : ?>	
	<h2 class="section-subtitle wow title-class"><?php echo wp_kses_post($design_subtitle); ?></h2>
	<span class="tbg" style="font-size: 8vw"><?php echo wp_kses_post($design_subtitle); ?></span>				
     <?php endif; ?>	
</div>

					</div> <!-- END title -->
	            </div> <!-- END row -->

	            <div class="row lusy-photos design-wrp" id="elloto-section-photos">
				<?php
								if ( ! empty( $design_contents ) ) {
									$allowed_html = array(
										'br'     => array(),
										'em'     => array(),
										'strong' => array(),
										'span'   => array(),
										'b'      => array(),
										'i'      => array(),
									);
									$design_contents = json_decode( $design_contents );
									foreach ( $design_contents as $design_item ) {
										$icon = ! empty( $design_item->icon_value) ? apply_filters( 'ello_translate_single_string', $design_item->icon_value,'design section' ) : '';
										$image = ! empty( $design_item->image_url ) ? apply_filters( 'ello_translate_single_string', $design_item->image_url, 'service section' ) : '';
										 // stop auto replace and upload img original size 
                          		        $image = preg_replace('/-\d+x\d+(?=\.(jpg|jpeg|png|gif)$)/i', '', $image);
										$service_title = ! empty( $design_item->service_title ) ? esc_attr( $design_item->service_title ) : 'Gallery'; // Default fallback for alt text
										?>
											
													<?php if ( ! empty( $image ) ) {?>
										<div class="col-md-4 animate-box" data-animate-effect="fadeInUp">
									<a
                                            data-target="flare"
                                            data-flare-gallery="pe-gallery-grid331_104"
                                            id="pe-gallery-grid331_104_2669"
                                            data-flare-thumb="<?php echo esc_url( $image ); ?>"
                                            data-flare-plugin="default"
                                            data-flare-scale="fit"
									 href="<?php echo esc_url( $image ); ?>" class="d-block lusy-photo-item" data-caption="<?php echo esc_attr( $service_title ); ?>" data-fancybox="gallery"> <img decoding="async" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $service_title ); ?>" class="img-fluid">
	                        <div class="photo-text-more"> <span class="fa fa-external-link"></span> </div>
	                    </a>
							</div>
													<?php } ?>
									<?php } } ?>

	             
	                	              
	                	            </div>
	        </div>
	    </section>
				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_lusy_design' ) ) {
			$section_priority = apply_filters( 'ello_section_priority', 14, 'pixelonetry_lusy_design' );
			add_action( 'elina_sections', 'pixelonetry_lusy_design', absint( $section_priority ) );
		}
		