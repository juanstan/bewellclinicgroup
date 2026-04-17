

<?php 
if ( ! function_exists( 'pixelonetry_ella_service' ) ) :
	function pixelonetry_ella_service() {
		$hs_service					=	get_theme_mod('hs_service','1');		
		$service_title				= get_theme_mod('service_title','Services');
		$service_subtitle			= get_theme_mod('service_subtitle','Best Features');
		$service_description		= get_theme_mod('service_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$service_contents			= get_theme_mod('service_contents',pixelonetry_companion_get_service_default());
		if($hs_service == '1') { 
			?>

<section class="pe-main-section pe-view-layout-block pe-view-layout-block-1 pe-style-light service-home" id="section-services" style="padding: 60px 0px 60px 0px; background-color: #f0f2f7;">

<div class="sec-head custom-font text-center">
<?php if ( ! empty( $service_subtitle ) ) : ?>		
		<h6 class="title-h6 wow fadeIn"><?php echo wp_kses_post($service_subtitle); ?></h6>   							
	<?php endif; ?>

	<?php if ( ! empty( $service_title ) ) : ?>
			<h2 class="title-class"><?php echo wp_kses_post($service_title); ?></h2>
			<span class="tbg" style="font-size: 10vw"><?php echo wp_kses_post($service_title); ?></span>
	<?php endif; ?>
</div>

<div class="single-services pe-block pe-view-layout-block pe-view-layout-block-2  pe-view-layout-class-services">
<div class="pe-block" ><div class="pe-container pe-block">
<div class="row-fluid carouselBox" data-slidewidth="240">				
	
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
 
					<div 
					data-autopause="enabled"
					data-delay="0"
					>
					<div>
						<div data-animation="fadeInDown" class="service-item pe-animation-maybe">
							<div>
							<?php if ( ! empty( $icon ) ) {?>
									<i class="fa <?php echo esc_html( $icon ); ?>"></i>
								<?php } ?>
								<span class="arrow"></span>
							</div>
							<?php if ( ! empty( $ella_service_title ) ) : ?>
					<h4><?php echo wp_kses(html_entity_decode($ella_service_title), $allowed_html)?></h4>
						<?php endif; ?>

						<?php if ( ! empty( $text ) ) : ?>
							<p><?php echo wp_kses(html_entity_decode($text), $allowed_html)?><a href="<?php echo esc_url( $ella_serv_link ); ?>" class="read-more"><span aria-label="Continue reading We Manage">(more&hellip;)</span></a></p>
							<?php endif; ?>
				
						</div>

								</div>  
					</div> <!-- end Services Item -->
			<?php }} ?>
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
		if ( function_exists( 'pixelonetry_ella_service' ) ) {
			$section_priority = apply_filters( 'ella_section_priority', 14, 'pixelonetry_ella_service' );
			add_action( 'elina_sections', 'pixelonetry_ella_service', absint( $section_priority ) );
		}