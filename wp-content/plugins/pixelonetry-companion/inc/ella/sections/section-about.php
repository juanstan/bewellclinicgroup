<?php 
if ( ! function_exists( 'pixelonetry_ella_about' ) ) :
	function pixelonetry_ella_about() {
		$hs_about					=	get_theme_mod('hs_about','1');		
		$about_title				= get_theme_mod('about_title','ABOUT US');
		$about_subtitle			= get_theme_mod('about_subtitle','Best Features');
        $about_pretitle			= get_theme_mod('about_pretitle','We are an award winning boutique design studio based in London');
		$about_description		= get_theme_mod('about_description','<p>Lorem ipsum dolor sit amet, consectetuer adipiscing elit. Donec odio. Quisque volutpat mattis eros. Nullam malesuada erat ut turpis. Suspendisse urna nibh, viverra non, semper suscipit, posuere a, pede.</p>
<ul>
<li>Aliquam tincidunt mauris eu risus.</li>
<li>Fusce pellentesque suscipit nibh.</li>
<li>Praesent placerat risus quis eros.</li>
</ul>');
		//$about_contents			= get_theme_mod('about_contents',pixelonetry_companion_get_about_default());
		$about_img			= get_theme_mod('about_img',PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ello/images/about/about.jpg');
        $about_btn_lbl1			= get_theme_mod('about_btn_lbl1','LEARN MORE');
        $about_btn_link1			= get_theme_mod('about_btn_link1','#');
		if($hs_about == '1') { 
			?>

<section class="pe-main-section pe-view-layout-block pe-view-layout-block-3 pe-style-light home-about" id="section-about" style="padding: 60px 0px 60px 0px; ">
<div class="sec-head custom-font text-center">
<?php if ( ! empty( $about_subtitle ) ) : ?>		
		<h6 class="title-h6 wow fadeIn section-subtitle"><?php echo wp_kses_post($about_subtitle); ?></h6>   							
	<?php endif; ?>

	<?php if ( ! empty( $about_title ) ) : ?>
			<h2 class="title-class section-title"><?php echo wp_kses_post($about_title); ?></h2>
			<span class="tbg section-title" style="font-size: 10vw"><?php echo wp_kses_post($about_title); ?></span>
	<?php endif; ?>
</div>


<div class="pe-block pe-view-layout-block pe-view-layout-block-391 nomargin pe-view-layout-class-feature">


<div class="row pe-container pe-layout-right">
		<div class="col-lg-6 pe-col-content">
		<?php if ( ! empty( $about_pretitle ) ) : ?>
			<h5 class="pr-title"><?php echo wp_kses_post($about_pretitle); ?></h5>
	   <?php endif;?>	
<?php if ( ! empty( $about_description ) ) : ?>		
		<div class="entry-content"><div><?php echo wp_kses_post($about_description); ?></div> </div>     
	<?php endif; ?>     


<?php if ( ! empty( $about_btn_lbl1 ) ) : ?>
	<div class="pe-button about-btn">
		<a href="<?php echo esc_url($about_btn_link1); ?>" class="btn btn-outline btn-medium"><?php echo esc_html($about_btn_lbl1); ?></a>
		</div>
		<?php endif;?>	
</div>

<?php if ( ! empty( $about_img ) ) : ?>
	<div data-animation="fadeInRightBig" class="col-lg-6 pe-animation-maybe pe-col-media about-img"><div class="img"><img class="ab-img" decoding="async" src="<?php echo esc_url($about_img); ?>" alt="Ello"> </div> </div>
 <?php endif; ?>

</div>
</div>
</section>

				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_ella_about' ) ) {
			$section_priority = apply_filters( 'ella_section_priority', 13, 'pixelonetry_ella_about' );
			add_action( 'elina_sections', 'pixelonetry_ella_about', absint( $section_priority ) );
		}
		
        ?>
