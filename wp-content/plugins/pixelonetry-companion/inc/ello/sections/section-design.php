<?php 
if ( ! function_exists( 'pixelonetry_ello_design' ) ) :
	function pixelonetry_ello_design() {
		$hs_design					=	get_theme_mod('hs_design','1');		
		$design_title				= get_theme_mod('design_title','Portfolio');
		$design_subtitle			= get_theme_mod('design_subtitle','Gallery');
		$design_description		= get_theme_mod('design_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$design_contents			= get_theme_mod('design_contents',pixelonetry_companion_get_design_default());
		$design_left_img			= get_theme_mod('design_left_img',PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ello/images/about/about.jpg');
		if($hs_design == '1') { 
			?>

		<section id="design-section" class="elloto-gallery section-padding design-home">
	        <div class="container">
	            <div class="row">
	                <div class="col-md-12 mb-30">
					<?php if ( ! empty( $design_title ) ) : ?>
									<span class="section-subtitle"><?php echo wp_kses_post($design_title); ?></span>
								<?php endif; ?>

								<?php if ( ! empty( $design_subtitle ) ) : ?>		
									<h2 class="section-title"><?php echo wp_kses_post($design_subtitle); ?></h2>   							
								<?php endif; ?>	
	                    	                </div>

	            </div>
	            <div class="row elloto-photos design-wrp" id="elloto-section-photos">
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
									<a data-target="flare"
                                            data-flare-gallery="pe-gallery-grid331_104"
                                            id="pe-gallery-grid331_104_2669"
                                            data-flare-thumb="<?php echo esc_url( $image ); ?>"
                                            data-flare-plugin="default"
                                            data-flare-scale="fit"
											 href="<?php echo esc_url( $image ); ?>" 
											 class="d-block elloto-photo-item" data-caption="<?php echo esc_attr( $service_title ); ?>" 
											 data-fancybox="gallery"> 
											 <img decoding="async" src="<?php echo esc_url( $image ); ?>" 
											 alt="<?php echo esc_attr( $service_title ); ?>" class="img-fluid">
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
		if ( function_exists( 'pixelonetry_ello_design' ) ) {
			$section_priority = apply_filters( 'ello_section_priority', 13, 'pixelonetry_ello_design' );
			add_action( 'elina_sections', 'pixelonetry_ello_design', absint( $section_priority ) );
		}
		