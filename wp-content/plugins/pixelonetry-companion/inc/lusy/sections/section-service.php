

<?php 
if ( ! function_exists( 'pixelonetry_lusy_service' ) ) :
	function pixelonetry_lusy_service() {
		$hs_service					=	get_theme_mod('hs_service','1');		
		$service_title				= get_theme_mod('service_title','Explore');
		$service_subtitle			= get_theme_mod('service_subtitle','Our <span class="text-primary">Services</span>');
		$service_description		= get_theme_mod('service_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$service_contents			= get_theme_mod('service_contents',pixelonetry_companion_get_service_default());
		if($hs_service == '1') { 
			?>
			<section id="services" class="section-padding services service-home">
				<div class="container">
					<!-- TITLE -->

					<div class="row">
					<div class="col-md-12 text-center"> 

		<div class="sec-head custom-font text-center">
				<h6 class="title-h6 section-subtitle wow fadeIn" data-wow-delay=".5s"><?php echo wp_kses_post($service_subtitle); ?></h6>
					<h2 class="wow title-class section-title"><?php echo wp_kses_post($service_title); ?></h2>
	<span class="tbg" style="font-size: 9vw"><?php echo wp_kses_post($service_title); ?></span>
	</div>
					</div>

				</div>
 
					<div class="row hm-serv-content">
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
    $i = 1; // Initialize $i for loop iteration tracking

    foreach ( $service_contents as $service_item ) {
        $ello_service_title = ! empty( $service_item->title ) ? apply_filters( 'ello_translate_single_string', $service_item->title, 'service section' ) : '';
        $text = ! empty( $service_item->text ) ? apply_filters( 'ello_translate_single_string', $service_item->text, 'service section' ) : '';
        $icon = ! empty( $service_item->icon_value) ? apply_filters( 'ello_translate_single_string', $service_item->icon_value, 'service section' ) : '';
        $image = ! empty( $service_item->image_url ) ? apply_filters( 'ello_translate_single_string', $service_item->image_url, 'service section' ) : '';
         // stop auto replace and upload img original size 
        $image = preg_replace('/-\d+x\d+(?=\.(jpg|jpeg|png|gif)$)/i', '', $image);
        $button = ! empty( $service_item->text2) ? apply_filters( 'ello_translate_single_string', $service_item->text2, 'service section' ) : '';
        $ello_serv_link = ! empty( $service_item->link ) ? apply_filters( 'ello_translate_single_string', $service_item->link, 'service section' ) : '';

        // Apply 'mtop-60' for 1st and 3rd items (i.e., $i == 1 || $i == 3)
        $additional_class = ($i == 1 || $i == 3) ? 'mtop-60' : '';
        ?>

        <div class="col-md-3 <?php echo $additional_class; ?> animate-box" data-animate-effect="fadeInUp">
            <div class="item">
                <div class="position-re o-hidden"> 
                    <?php if ( ! empty( $image ) ) : ?>
                        <img decoding="async" src="<?php echo esc_url( $image ); ?>" alt="<?php echo esc_attr( $service_title ); ?>">
                    <?php endif; ?>
                </div>
                <div class="con">
                    <i class="ti-more"></i>

                    <?php if ( ! empty( $ello_service_title ) ) : ?>
                        <h5><a href="<?php echo esc_url( $ello_serv_link ); ?>"><?php echo wp_kses(html_entity_decode($ello_service_title), $allowed_html); ?></a></h5>
                        <div class="line"></div>
                        <a href="<?php echo esc_url( $ello_serv_link ); ?>"><i class="ti-arrow-right"></i></a> 
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <?php 
        $i++; // Increment the index for the next service
    }
}
?>
						</div> <!-- END ROW  -->
					</div>  <!-- END CONTAINER SECTION -->
				</section> <!-- END SERVICES SECTION -->
				
				
				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_lusy_service' ) ) {
			$section_priority = apply_filters( 'lusy_section_priority', 12, 'pixelonetry_lusy_service' );
			add_action( 'elina_sections', 'pixelonetry_lusy_service', absint( $section_priority ) );
		}