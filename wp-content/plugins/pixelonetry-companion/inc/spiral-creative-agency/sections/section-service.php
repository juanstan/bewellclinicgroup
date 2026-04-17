

<?php 
if ( ! function_exists( 'pixelonetry_ella_service' ) ) :
	function pixelonetry_ella_service() {
		$hs_service					=	get_theme_mod('hs_service','1');		
		$service_title				= get_theme_mod('service_title','Services');
		$service_subtitle			= get_theme_mod('service_subtitle','Services featured powerfull option with bootstrap');
		$service_description		= get_theme_mod('service_description','Pellentesque sapien purus, sagittis eu accumsan convallis, vehicula ut lectus. Fusce accumsan <strong>purus pretium ligula</strong> vehicula, ut interdum nisl vulputate. Vivamus ultrices luctus quam eu feugiat');
		$service_contents			= get_theme_mod('service_contents',pixelonetry_companion_get_service_default());
		if($hs_service == '1') { 
			?>

<section id="section-services" class="section service-home">
                <div class="container">
					<div class="row">
						<div class="col-lg-12">
                    
<!-- Services -->

          <!-- Title-->
  <div class="text-center sec-head">
				
    <?php if ( ! empty( $service_title ) ) : ?>
				<h1 class="title"><?php echo wp_kses_post($service_title); ?></h1>
	<?php endif; ?>

				<div class="icon"><i class="fa fa-wrench"></i></div>
                 
				<?php if ( ! empty( $service_subtitle ) ) : ?>	
                    <h2 class="subtitle" style="color: #666666;"><?php echo wp_kses_post($service_subtitle); ?></h2>
					<?php endif; ?>
              
</div> <!-- End Title -->
            <div class="row"> <!-- Row -->
            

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
				$ella_service_title = ! empty( $service_item->title ) ? apply_filters( 'ella_translate_single_string', $service_item->title, 'service section' ) : '';
				$text = ! empty( $service_item->text ) ? apply_filters( 'ella_translate_single_string', $service_item->text, 'service section' ) : '';
				$icon = ! empty( $service_item->icon_value) ? apply_filters( 'ella_translate_single_string', $service_item->icon_value,'service section' ) : '';
				$image = ! empty( $service_item->image_url ) ? apply_filters( 'ella_translate_single_string', $service_item->image_url, 'service section' ) : '';
				 // stop auto replace and upload img original size 
                $image = preg_replace('/-\d+x\d+(?=\.(jpg|jpeg|png|gif)$)/i', '', $image);
				$button = ! empty( $service_item->text2) ? apply_filters( 'ella_translate_single_string', $service_item->text2,'service section' ) : '';
				$ella_serv_link = ! empty( $service_item->link ) ? apply_filters( 'ella_translate_single_string', $service_item->link, 'service section' ) : '';
				?>
 
 <div class="service-block col-lg-4 animated fadeInUp visible single-services" data-animation="fadeInUp" data-animation-delay="200">
 
						<?php if ( ! empty( $icon ) ) {?>
							<div class="ibox float-left">
							<i class="fa <?php echo esc_html( $icon ); ?>"></i>
							</div> <!-- End Icon Box -->
		
								<?php } ?>	

						<div class="tbox">
							<?php if ( ! empty( $ella_service_title ) ) : ?>
								<h3><?php echo wp_kses(html_entity_decode($ella_service_title), $allowed_html)?></h3>
								<div class="seperator mini"><span></span></div>
						<?php endif; ?>

						<?php if ( ! empty( $text ) ) : ?>
							<p><?php echo wp_kses(html_entity_decode($text), $allowed_html)?></p>
							<?php endif; ?>
							</div> <!-- End Text Box -->

					</div> <!-- end Services Item -->
			<?php }} ?>

                                </div> <!-- End Row -->

					</div> <!-- Column 12 -->
				</div> <!-- End Row -->
		        </div> <!-- End Container -->
            </section>  <!-- End Section -->       
						
				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_ella_service' ) ) {
			$section_priority = apply_filters( 'ella_section_priority', 14, 'pixelonetry_ella_service' );
			add_action( 'elina_sections', 'pixelonetry_ella_service', absint( $section_priority ) );
		}