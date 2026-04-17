

<?php 
if ( ! function_exists( 'pixelonetry_ella_team' ) ) :
	function pixelonetry_ella_team() {
		$team_hs_service					=	get_theme_mod('team_hs_service','1');		
		$team_title				= get_theme_mod('team_title','MEET THE TEAM');
		$team_subtitle			= get_theme_mod('team_subtitle','Best Features');
		$team_description		= get_theme_mod('team_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$team_contents			= get_theme_mod('team_contents',pixelonetry_companion_get_team_default());
		if($team_hs_service == '1') { 
			?>

<section class="pe-main-section pe-view-layout-block pe-view-layout-block-392 pe-style-light team-home" id="section-team" style="padding: 60px 0px 60px 0px; ">

<?php if(!empty($team_title) || !empty($team_subtitle)): ?>
	<div class="sec-head custom-font text-center">
	<?php if ( ! empty( $team_subtitle ) ) : ?>		
		<h6 class="title-h6 wow fadeIn"><?php echo wp_kses_post($team_subtitle); ?></h6>   							
	<?php endif; ?>

	<?php if ( ! empty( $team_title ) ) : ?>
			<h2 class="title-class"><?php echo wp_kses_post($team_title); ?></h2>
			<span class="tbg" style="font-size: 10vw"><?php echo wp_kses_post($team_title); ?></span>
	<?php endif; ?>
	</div>
<?php endif; ?> 

<div class="single-team pe-block pe-view-layout-block pe-view-layout-block-6  pe-view-layout-class-staff">

<div class="pe-block pe-container">

			
	<div class="row">

	<?php
				if ( ! empty( $team_contents ) ) {
				$team_contents = json_decode( $team_contents );
				foreach ( $team_contents as $team_item ) {
					$title = ! empty( $team_item->title ) ? apply_filters( 'ella_translate_single_string', $team_item->title, 'Team section' ) : '';
					$subtitle = ! empty( $team_item->subtitle ) ? apply_filters( 'ella_translate_single_string', $team_item->subtitle, 'Team section' ) : '';
					$image = ! empty( $team_item->image_url ) ? apply_filters( 'ella_translate_single_string', $team_item->image_url, 'Team section' ) : '';
					 // stop auto replace and upload img original size 
                    $image = preg_replace('/-\d+x\d+(?=\.(jpg|jpeg|png|gif)$)/i', '', $image);
					$text = ! empty( $team_item->text ) ? apply_filters( 'ella_translate_single_string', $team_item->text, 'Team section' ) : '';
			?>

			<div class="col-lg-4 pe-animation-maybe" data-animation="fadeInUp" >
			<div class="pe-team-member">
			     <?php if ( ! empty( $image ) ) : ?>	
					<div class="overlay">
					<img width="auto" height="1000" src="<?php echo esc_url($image); ?>"/>         <div class="overlaycolor"><span></span></div>
						</div> <!-- #end overlay -->
						<?php endif; ?>	
					<div class="pe-team-content">
					<?php if ( ! empty( $subtitle ) ) : ?>	
						<span class="position"><?php echo esc_html($subtitle); ?></span>
							<?php endif; ?>	
						<?php if ( ! empty( $title ) ) : ?>	
							<h4 class="pe-team-title-sm"><?php echo esc_html($title); ?></h4>
							<?php endif; ?>	
							
							<div class="pe-team-social">
							  <div>
								<?php if ( ! empty( $team_item->social_repeater ) ) :
									$icons         = html_entity_decode( $team_item->social_repeater );
									$icons_decoded = json_decode( $icons, true );
									if ( ! empty( $icons_decoded ) ) : ?>
									<?php
										foreach ( $icons_decoded as $value ) {
											$social_icon = ! empty( $value['icon'] ) ? apply_filters( 'ella_translate_single_string', $value['icon'], 'Team section' ) : '';
											$social_link = ! empty( $value['link'] ) ? apply_filters( 'ella_translate_single_string', $value['link'], 'Team section' ) : '';
											if ( ! empty( $social_icon ) ) {
									?>	
										<a href="<?php echo esc_url( $social_link ); ?>" data-rel="tooltip" data-position="top"><i class="fa <?php echo esc_attr( $social_icon ); ?>"></i></a>
									<?php
											}
										}
									endif;
								endif;
								?>	
							</div>
						</div> <!-- end social -->
							<!--
							<div class="pe-team-social">
								<div><a href="#" data-rel="tooltip" data-position="top" data-original-title="Pinterest"><i class="icon-pinterest"></i></a><a href="#" data-rel="tooltip" data-position="top" data-original-title="Dribbble"><i class="icon-dribbble"></i></a><a href="#" data-rel="tooltip" data-position="top" data-original-title="Twitter"><i class="icon-twitter"></i></a></div>
							</div>-->						
							
							<?php if ( ! empty( $text ) ) : ?>	
								<div class="info-wrap">
							<p><?php echo esc_html($text); ?></p>
						</div>
							<?php endif; ?>	
					
					</div>
				</div>
			</div>
			<?php } } ?>
			
	</div> <!-- End Row -->
	</div>

</div></section>

				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_ella_team' ) ) {
			$section_priority = apply_filters( 'ella_section_priority', 16, 'pixelonetry_ella_team' );
			add_action( 'elina_sections', 'pixelonetry_ella_team', absint( $section_priority ) );
		}