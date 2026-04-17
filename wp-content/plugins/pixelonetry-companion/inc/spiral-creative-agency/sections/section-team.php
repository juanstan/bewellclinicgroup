

<?php 
if ( ! function_exists( 'pixelonetry_ella_team' ) ) :
	function pixelonetry_ella_team() {
		$team_hs_service					=	get_theme_mod('team_hs_service','1');		
		$team_title				= get_theme_mod('team_title','MEET THE <span>TEAM</span>');
		$team_subtitle			= get_theme_mod('team_subtitle','Our creative minds will make your ideas possible');
		$team_description		= get_theme_mod('team_description','Lorem ipsum dolor sit amet, consectetur adipiscing elit, sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.');
		$team_contents			= get_theme_mod('team_contents',pixelonetry_companion_get_team_default());
		if($team_hs_service == '1') { 
			?>

<section id="section-team" class="section team-home" style="background-color:#fff; padding-top:80px; padding-bottom:80px;">
	<div class="container">
		<div class="row">
            <div class="col-lg-12">
            <!-- Title-->
			<?php if(!empty($team_title) || !empty($team_subtitle)): ?>
	<div class="text-center sec-head">

	<?php if ( ! empty( $team_title ) ) : ?>
		<h1 class="title"><?php echo wp_kses_post($team_title); ?></h1>
	<?php endif; ?>
	
	<div class="icon"><i class="fa fa-group"></i></div>

	<?php if ( ! empty( $team_subtitle ) ) : ?>	
		<h2 class="subtitle" style="color: #666666;"><?php echo wp_kses_post($team_subtitle); ?></h2>	
	<?php endif; ?>

	</div> <!-- End Title -->
<?php endif; ?> 

                <div class="col-lg-12">
<div class="row single-team">
	
<!-- Team Member -->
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

<div class="col-lg-4">
					<article class="team-member animated" data-animation="bounceIn">
                        <div class="overlay">
						<?php if ( ! empty( $image ) ) : ?>	
							<img class="img-fluid" src="<?php echo esc_url($image); ?>" alt="<?php echo esc_html($title); ?>">
							<div class="overlaycolor"><span style="background-color:#000000; opacity: 0.4;"></span></div>
						<?php endif; ?>	
                            <div class="mask">
													<?php if ( ! empty( $team_item->social_repeater ) ) : ?>
													<ul>
														<?php
									$icons         = html_entity_decode( $team_item->social_repeater );
									$icons_decoded = json_decode( $icons, true );
									if ( ! empty( $icons_decoded ) ) : ?>
									<?php
										foreach ( $icons_decoded as $value ) {
											$social_icon = ! empty( $value['icon'] ) ? apply_filters( 'ella_translate_single_string', $value['icon'], 'Team section' ) : '';
											$social_link = ! empty( $value['link'] ) ? apply_filters( 'ella_translate_single_string', $value['link'], 'Team section' ) : '';
											if ( ! empty( $social_icon ) ) {
									?>	
										<li><a href="<?php echo esc_url( $social_link ); ?>" data-rel="tooltip" data-position="top"><i class="fa <?php echo esc_attr( $social_icon ); ?>"></i></a></li>
									<?php
											}
										}
										 endif; ?>
										</ul>
									<?php endif; ?>
						 
                 </div> <!-- End Mask -->
                        </div> <!-- End Overlay -->
                        <div class="text-left team-info">
						<?php if ( ! empty( $title ) ) : ?>	
							<h3><?php echo esc_html($title); ?></h3>
							<?php endif; ?>	
						<?php if ( ! empty( $subtitle ) ) : ?>	
							<h5><?php echo esc_html($subtitle); ?></h5>
							<?php endif; ?>	
                            <div class="seperator small"><span></span></div>

							<?php if ( ! empty( $text ) ) : ?>	
							<p><?php echo esc_html($text); ?></p>
							<?php endif; ?>
                            </div>
					</article>  <!-- End Team Member -->
				</div>  <!-- End Column -->
			
			<?php } } ?>
			
				</div>  <!-- End row -->
				 
                    </div>

		</div> <!-- End Column 12 -->
	</div> <!-- End Row -->
        </div> <!-- End Container -->
</section>

				<?php	
			}}
		endif;
		if ( function_exists( 'pixelonetry_ella_team' ) ) {
			$section_priority = apply_filters( 'ella_section_priority', 16, 'pixelonetry_ella_team' );
			add_action( 'elina_sections', 'pixelonetry_ella_team', absint( $section_priority ) );
		}