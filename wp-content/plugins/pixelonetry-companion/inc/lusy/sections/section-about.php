<?php 
if ( ! function_exists( 'pixelonetry_lusy_about' ) ) :
	function pixelonetry_lusy_about() {
		$hs_about					=	get_theme_mod('hs_about','1');		
		$about_title				= get_theme_mod('about_title','Jessica Lee');
		$about_subtitle			= get_theme_mod('about_subtitle','Photographer');
        $about_pretitle			= get_theme_mod('about_pretitle','I am a photographer and visual artist who specializes in conceptua imagery and also photo manipulations. Vestibue in viverra bibendum magna mattis avida sapien.');
		$about_description		= get_theme_mod('about_description','Lorem ipsum dolor sit amet consectetur adipisicing elit. Cum laudantium quia necessitatibus alias qui minus. Quasi, quas laborum inventore est ipsum repellendus, officia illo tenetur asperiores deleniti commodi, ducimus cupiditate?</div><div> </div></div><div><div>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consequuntur, amet eum? Eligendi possimus illum molestiae. Quam aspernatur perferendis at beatae commodi quisquam veniam rerum! Quisquam dicta molestiae dolores doloremque repellat.');
		//$about_contents			= get_theme_mod('about_contents',pixelonetry_companion_get_about_default());
		$about_img			= get_theme_mod('about_img',get_template_directory_uri() . '/img/about.jpg');
        $about_btn_lbl1			= get_theme_mod('about_btn_lbl1','DISCOVER US');
        $about_btn_link1			= get_theme_mod('about_btn_link1','#');
		if($hs_about == '1') { 
			?>



            <!-- About Us -->
<section id="section-about" class="about-banner-section about home-about">
	        <div class="container">
	 
	            <div class="row">
					 <div class="col-md-6">
	                    <div class="about-img-effets">
						<?php if ( ! empty( $about_img ) ) : ?>
							<div class="img about-img"><img decoding="async" class="portrait-image" src="<?php echo esc_url($about_img); ?>" alt="Ello"> </div>
						   <?php endif; ?>
	                    </div>
	                </div>
					<div class="bottom-fade"></div>
						<div class="col-lg-6">
			<div class="wrap-text"> 
				     <?php if ( ! empty( $about_subtitle ) ) : ?>
					<span class="heading-meta section-subtitle"><?php echo wp_kses_post($about_subtitle); ?></span>
						<?php endif; ?>
						    <?php if ( ! empty( $about_title ) ) : ?>
					<h2 class="heading-h2 section-title"><?php echo wp_kses_post($about_title); ?></h2>
					        <?php endif; ?>
						   <?php if ( ! empty( $about_pretitle ) ) : ?>	
					 <p class="entry-content"><?php echo wp_kses_post($about_pretitle); ?> </p>
					      <?php endif; ?>   
					<img decoding="async" class="signature" src="<?php echo get_template_directory_uri(); ?>/assets/images/sign-gray.png" alt="aign"> 
								</div> 
			</div> <!-- end column -->

	            </div>
	        </div> <!-- End Container -->
	    </section> <!-- End About Section -->
		<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_lusy_about' ) ) {
			$section_priority = apply_filters( 'ello_section_priority', 13, 'pixelonetry_lusy_about' );
			add_action( 'elina_sections', 'pixelonetry_lusy_about', absint( $section_priority ) );
		}
		
        ?>
