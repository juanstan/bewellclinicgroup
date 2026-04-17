

<?php 
if ( ! function_exists( 'pixelonetry_ello_service' ) ) :
	function pixelonetry_ello_service() {
		$hs_service					=	get_theme_mod('hs_service','1');		
		$service_title				= get_theme_mod('service_title','Explore');
		$service_subtitle			= get_theme_mod('service_subtitle','Our <span class="text-primary">Services</span>');
		$service_description		= get_theme_mod('service_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$service_contents			= get_theme_mod('service_contents',pixelonetry_companion_get_service_default());
		if($hs_service == '1') { 
			?>
			<section id="services" class="proto-services section-padding mb-60 service-home">
				<div class="container">
					<!-- TITLE -->
					<div class="row">
						<div class="col-md-12 mb-30">
								<?php if ( ! empty( $service_subtitle ) ) : ?>		
									<span class="section-subtitle"><?php echo wp_kses_post($service_subtitle); ?></span>   							
								<?php endif; ?>	
								<?php if ( ! empty( $service_title ) ) : ?>
									<h2 class="section-title"><?php echo wp_kses_post($service_title); ?></h2>
								<?php endif; ?>
						</div>
					</div>
					<div class="row">
						<div class="col-md-12">
							<div class="owl-carousel owl-theme hm-serv-content">
								<?php
								if ( ! empty( $service_contents ) ) {
									$allowed_html = array(
										'br'     => array(),
										'em'     => array(),
										'strong' => array(),
										'span'   => array(),
										'b'      => array(),
										'i'      => array(),
									);
									$service_contents = json_decode( $service_contents );
									foreach ( $service_contents as $service_item ) {
										$ello_service_title = ! empty( $service_item->title ) ? apply_filters( 'ello_translate_single_string', $service_item->title, 'service section' ) : '';
										$text = ! empty( $service_item->text ) ? apply_filters( 'ello_translate_single_string', $service_item->text, 'service section' ) : '';
										$icon = ! empty( $service_item->icon_value) ? apply_filters( 'ello_translate_single_string', $service_item->icon_value,'service section' ) : '';
										$image = ! empty( $service_item->image_url ) ? apply_filters( 'ello_translate_single_string', $service_item->image_url, 'service section' ) : '';
										 // stop auto replace and upload img original size 
                                        $image = preg_replace('/-\d+x\d+(?=\.(jpg|jpeg|png|gif)$)/i', '', $image);
										$button = ! empty( $service_item->text2) ? apply_filters( 'ello_translate_single_string', $service_item->text2,'service section' ) : '';
										$ello_serv_link = ! empty( $service_item->link ) ? apply_filters( 'ello_translate_single_string', $service_item->link, 'service section' ) : '';
										?>
										<div class="service-item">
												<div class="img object-fit">
													<div class="object-fit-cover">
													<?php if ( ! empty( $icon ) ) {?>
															<i class="fa <?php echo esc_html( $icon ); ?>"></i>
														<?php } ?>
														<?php if ( ! empty( $image ) ) {?>
														<img decoding="async" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $service_title ); ?>">
													<?php } ?>
													</div>
												</div>
												<div class="img-bg-color"></div>
												<?php if ( ! empty( $ello_service_title ) ) : ?>
								              <a href="<?php echo esc_url( $ello_serv_link ); ?>"><h5 class="service-item-title"><?php echo wp_kses(html_entity_decode($ello_service_title), $allowed_html)?></h5></a>
											  <?php endif; ?>
										</div>
									<?php }} ?>
								</div> <!-- END OWL CAROUSEL  -->
							</div> <!-- END COL MD 12  -->
						</div> <!-- END ROW  -->
					</div>  <!-- END CONTAINER SECTION -->
				</section> <!-- END SERVICES SECTION -->
				
				
				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_ello_service' ) ) {
			$section_priority = apply_filters( 'ello_section_priority', 14, 'pixelonetry_ello_service' );
			add_action( 'elina_sections', 'pixelonetry_ello_service', absint( $section_priority ) );
		}