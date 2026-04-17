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

<section class="pe-main-section pe-view-layout-block pe-view-layout-block-13 pe-style-dark home-cta" id="section-action" style="padding: 50px 0px 60px 0px; background-color:#34495e;background-color:rgba(52,73,94,0.8);">

<div class="pe-block pe-view-layout-block pe-view-layout-block-14 nomargin pe-view-layout-class-calltoaction">
<div class="action">
	<div class="pe-container">
		<!--action bar-->
		<section class="row">
			<div class="col-lg-12">
			<?php if(!empty($cta_title)): ?>
						<h2 style="float:left;"><?php echo wp_kses_post($cta_title); ?></h2>
				<?php endif; ?>	
<p>
<?php if(!empty($cta_btn_lbl1)): ?>
	<a class="btn theme-btn btn-large pull-right" href="<?php echo esc_url($cta_btn_link1); ?>"><?php echo wp_kses_post($cta_btn_lbl1); ?><i class="icon-right-open-mini"></i></a>
 <?php endif; ?>	
 
 <?php if(!empty($cta_btn_lbl2)): ?>
    <a class="btn theme-btn-countor btn-large pull-right left-margin" href="<?php echo esc_url($cta_btn_link2); ?>"><?php echo wp_kses_post($cta_btn_lbl2); ?> <i class="icon-right-open-mini"></i></a>
 <?php endif; ?>	
</p>
			</div>
		</section>
		<!--end action bar-->
	</div><!--end container-->
</div><!--end wide wrapper-->

</div></section>

<?php	
endif;	}
endif;
if ( function_exists( 'pixelonetry_companion_elina_cta' ) ) {
$section_priority = apply_filters( 'ella_section_priority', 12, 'pixelonetry_companion_elina_cta' );
add_action( 'elina_sections', 'pixelonetry_companion_elina_cta', absint( $section_priority ) );
}


