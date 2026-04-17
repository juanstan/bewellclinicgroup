<?php 
if ( ! function_exists( 'pixelonetry_ello_about' ) ) :
	function pixelonetry_ello_about() {
		$hs_about					=	get_theme_mod('hs_about','1');		
		$about_title				= get_theme_mod('about_title','I’m Stella');
		$about_subtitle			= get_theme_mod('about_subtitle','About Me');
        $about_pretitle			= get_theme_mod('about_pretitle','My mission to make high-quality photography for my clients');
		$about_description		= get_theme_mod('about_description','Lorem ipsum dolor sit amet consectetur adipisicing elit. Cum laudantium quia necessitatibus alias qui minus. Quasi, quas laborum inventore est ipsum repellendus, officia illo tenetur asperiores deleniti commodi, ducimus cupiditate?</div><div> </div></div><div><div>Lorem ipsum, dolor sit amet consectetur adipisicing elit. Consequuntur, amet eum? Eligendi possimus illum molestiae. Quam aspernatur perferendis at beatae commodi quisquam veniam rerum! Quisquam dicta molestiae dolores doloremque repellat.');
		//$about_contents			= get_theme_mod('about_contents',pixelonetry_companion_get_about_default());
		$about_img			= get_theme_mod('about_img',PIXELONETRY_COMPANION_PLUGIN_URL .'inc/ello/images/about/about.jpg');
        $about_btn_lbl1			= get_theme_mod('about_btn_lbl1','DISCOVER US');
        $about_btn_link1			= get_theme_mod('about_btn_link1','#');
		if($hs_about == '1') { 
			?>

            <!-- About Us -->
<section class="proto-services section-padding home-about">
	        <div class="container">
	            <div class="row">
	                <div class="col-md-12 mb-30">

                    <?php if ( ! empty( $about_subtitle ) ) : ?>		
                        <span class="section-subtitle"><?php echo wp_kses_post($about_subtitle); ?></span>   							
								<?php endif; ?>

                    <?php if ( ! empty( $about_title ) ) : ?>
                        <h2 class="section-title"><?php echo wp_kses_post($about_title); ?></h2>
								<?php endif; ?>
	                    	                </div>
	            </div>
	            <div class="row">
	                <div class="col-md-6">
	                    <div class="row">
	                        <div class="col-md-3 animate-box" data-animate-effect="fadeInUp">
	                            <span class="line-one mb-20"></span>
	                        </div>
	                        <div class="col-md-10 animate-box mb-60" data-animate-effect="fadeInUp">
                            <?php if ( ! empty( $about_pretitle ) ) : ?>
                        <h6><?php echo wp_kses_post($about_pretitle); ?></h6>
								<?php endif; ?>
                                <?php if ( ! empty( $about_description ) ) : ?>		
									<div><div><?php echo wp_kses_post($about_description); ?></div> </div>     
								<?php endif; ?>     
                                <div class="spacer spacer2"></div>

                                <?php if ( ! empty( $about_btn_lbl1 ) ) : ?>
								<a href="<?php echo esc_url($about_btn_link1); ?>" class="btn btn-outline btn-medium"><?php echo esc_html($about_btn_lbl1); ?></a>
							<?php endif;?>	

	                        </div>
	                    </div>
	                </div>
	                <div class="col-md-6 animate-box" data-animate-effect="fadeInUp">
	                    <div class="elloto-about-img">
						<?php if ( ! empty( $about_img ) ) : ?>
							<div class="img about-img"><img decoding="async" src="<?php echo esc_url($about_img); ?>" alt="Ello"> </div>
						   <?php endif; ?>
	                    </div>
	                </div>
	            </div>
	        </div> <!-- End Container -->
	    </section> <!-- End About Section -->

				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_ello_about' ) ) {
			$section_priority = apply_filters( 'ello_section_priority', 12, 'pixelonetry_ello_about' );
			add_action( 'elina_sections', 'pixelonetry_ello_about', absint( $section_priority ) );
		}
		
        ?>
