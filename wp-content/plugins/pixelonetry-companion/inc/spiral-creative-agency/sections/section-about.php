<?php 
if ( ! function_exists( 'pixelonetry_ella_about' ) ) :
	function pixelonetry_ella_about() {
		$hs_about					=	get_theme_mod('hs_about','1');		
		$about_title				= get_theme_mod('about_title','ABOUT US');
		$about_subtitle			= get_theme_mod('about_subtitle','Spiral is customizable fully responsive');
        $about_pretitle			= get_theme_mod('about_pretitle','We are an award winning boutique design studio based in London');
		$about_description		= get_theme_mod('about_description','

<h2>Aliquam tincidunt mauris eu risus.</h2>
     <hr />
<h2>Fusce pellentesque suscipit nibh.</h2>
     <hr />
<h2>Praesent placerat risus quis eros.</h2>
     <hr />');
		//$about_contents			= get_theme_mod('about_contents',pixelonetry_companion_get_about_default());
		//$about_img			= get_theme_mod('about_img',PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ello/images/about/about.jpg');
		$about_img			= get_theme_mod('about_img', get_template_directory_uri() . '/images/about.jpg',);
		$about_btn_lbl1			= get_theme_mod('about_btn_lbl1','LEARN MORE');
        $about_btn_link1			= get_theme_mod('about_btn_link1','#');
		if($hs_about == '1') { 
			?>

<section id="section-about" class="home-about section" style="background-color:#fff; padding-top:80px; padding-bottom:40px;">
	<div class="container">
		<div class="row">
            <div class="col-lg-12">
            <!-- Title-->
                <div class="text-center sec-head">
				<?php if ( ! empty( $about_title ) ) : ?>		
					<h1 class="title"><?php echo wp_kses_post($about_title); ?></h1>
					<?php endif; ?>

				<div class="icon"><i class="fa fa-heart-o"></i></div>
                 
				<?php if ( ! empty( $about_subtitle ) ) : ?>		
					<h2 class="subtitle" style="color: #666666;"><?php echo wp_kses_post($about_subtitle); ?></h2>							
	<?php endif; ?>
					

				
                 </div> <!-- End Title -->
					
				 <?php if ( ! empty( $about_pretitle ) ) : ?>
					<div class="text-center">
<p class="pretitle" style="text-align: center;"><?php echo wp_kses_post($about_pretitle); ?></p>
</div>
	   <?php endif;?>	
				
<div class="row">
<?php if ( ! empty( $about_img ) ) : ?>
	<div class="col-lg-6">
	<p>
		<img class="ab-img" src="<?php echo esc_url($about_img); ?>"></p>
<p>&nbsp;</p></div>
 <?php endif; ?>
<div class="col-lg-6">
<?php if ( ! empty( $about_description ) ) : ?>		
	<div class="entry-content">
	<?php echo wp_kses_post($about_description); ?>
</div>
	<?php endif; ?>     
				 </div> <!-- End COL 6 -->
                    </div> <!-- End ROW 6 -->

		</div> <!-- End Column 12 -->
	</div> <!-- End Row -->
        </div> <!-- End Container -->
</section> 

				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_ella_about' ) ) {
			$section_priority = apply_filters( 'ella_section_priority', 12, 'pixelonetry_ella_about' );
			add_action( 'elina_sections', 'pixelonetry_ella_about', absint( $section_priority ) );
		}
		
        ?>
