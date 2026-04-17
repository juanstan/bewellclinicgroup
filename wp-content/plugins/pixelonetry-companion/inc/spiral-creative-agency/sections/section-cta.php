<?php  
if ( ! function_exists( 'pixelonetry_companion_elina_cta' ) ) :
	function pixelonetry_companion_elina_cta() {
	$hs_cta					= get_theme_mod('hs_cta','1');	
	//$cta_contact_icon		= get_theme_mod('cta_contact_icon','fa-phone'); 
	//$cta_contact_ttl		= get_theme_mod('cta_contact_ttl','+1-202-555-0170 '); 
	$cta_title				= get_theme_mod('cta_title','This is call To Action <span>Buttons</span>!'); 
	//$cta_description 		= get_theme_mod('cta_description','There are many variations of passages of Lorem Ipsum available but of the majority have suffered alteration in some form.');
	$cta_btn_lbl1	= get_theme_mod('cta_btn_lbl1','BUTTON TYPE A'); 
	$cta_btn_link1	= get_theme_mod('cta_btn_link1');
	$cta_btn_lbl2	= get_theme_mod('cta_btn_lbl2','BUTTON TYPE B'); 
	$cta_btn_link2	= get_theme_mod('cta_btn_link2');
	if($hs_cta=='1'):	
		?>		

<section id="section-action" class="action home-cta">
                <div class="container">
				<div class="col-lg-12">
				<div class="row">
                    <div class="col-lg-6">
					<?php if(!empty($cta_title)): ?>
						<h2><?php echo wp_kses_post($cta_title); ?></h2>
				<?php endif; ?>	
					</div> <!-- End Column 6 --> 
					<div class="col-lg-6">
						
					<?php if(!empty($cta_btn_lbl1)): ?>
	<a class="btn btn-contour btn-big theme-btn" href="<?php echo esc_url($cta_btn_link1); ?>"><?php echo wp_kses_post($cta_btn_lbl1); ?><i class="icon-right-open-mini"></i></a>
 <?php endif; ?>	
 
 <?php if(!empty($cta_btn_lbl2)): ?>
    <a class="btn theme-btn-countor btn-outline-light btn-big left-margin" href="<?php echo esc_url($cta_btn_link2); ?>"><?php echo wp_kses_post($cta_btn_lbl2); ?> <i class="icon-right-open-mini"></i></a>
 <?php endif; ?>	

					</div>           
					     </div><!-- End Row -->
		       </div><!-- End Column -->
			   </div><!-- End Container -->
            </section>  <!-- End Hero Section -->  

<?php	
endif;	}
endif;
if ( function_exists( 'pixelonetry_companion_elina_cta' ) ) {
$section_priority = apply_filters( 'ella_section_priority', 13, 'pixelonetry_companion_elina_cta' );
add_action( 'elina_sections', 'pixelonetry_companion_elina_cta', absint( $section_priority ) );
}


