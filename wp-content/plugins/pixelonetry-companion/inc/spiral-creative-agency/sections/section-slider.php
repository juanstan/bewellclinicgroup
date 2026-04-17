<?php  
if ( ! function_exists( 'pixelonetry_ella_slider' ) ) :
    function pixelonetry_ella_slider() {
        $slider_btn_lbl1				= get_theme_mod('slider_btm_lebel','START HERE');
        $slider_btn_link1				= get_theme_mod('slider_btn_link1','#action');
        $slider_logo = get_theme_mod('slider_logo', get_template_directory_uri() . '/img/splash_logo.png');
        $slider = get_theme_mod('slider', pixelonetry_companion_get_slider_default());
        // Decode JSON once
        $slider_data = is_string($slider) ? json_decode($slider) : $slider;
        if (json_last_error() !== JSON_ERROR_NONE || !is_array($slider_data)) {
            return; // Exit if JSON decoding fails or result isn't an array
        }
        ?>   
        
        <!--  Parallax Slide  --> 
      
<div class="hiddenslide" data-src="https://spiral.pixelonetry.com/wp-content/uploads/2024/09/joshua-rawson-harris.jpg"></div>  
<div class="hiddenslide" data-src="https://spiral.pixelonetry.com/wp-content/uploads/2024/03/slide2.jpg"></div>
<div class="hiddenslide" data-src="https://spiral.pixelonetry.com/wp-content/uploads/2021/09/slider3.jpg"></div>
<div class="hiddenslide" data-src="https://spiral.pixelonetry.com/wp-content/uploads/2024/03/parallax-bg.jpg"></div>

<!-- Hero Section -->
<section id="home" class="hero">
  <div class="container">
    <div class="row">
       <div class="col-lg-7 offset-lg-5">
          <div class="block animated" data-animation="fadeInDown" data-animation-delay="200">
           <h1>We're Web Design Studio Based in Los Angeles and San Francisco</h1>
          <h3>We specialized in creative projects of all <br> web design. Start internet <br> <strong>marketing strategy</strong> and <strong>branding</strong> with us! and <br> business development</h3>                   <p><a class="btn btn-contour btn-large" role="button" href="#about">Learn More</a> <a class="btn btn-outline btn-large" role="button" href="#about">Buy Theme Now ></a></p>
          </div>
        </div> <!-- End Column 7 -->
        </div> <!-- End Row -->
   </div> <!-- End Container -->
</section> <!-- End Hero Section -->


        <section class="pe-main-section pe-splash-section pe-full-page pe-no-resize" id="section-splash"
            data-maxheight="0"
            data-minheight="300">
            <div class="peCaption pe-caption-persistent" data-orig-width="940" data-orig-height="300">
                <div class="peCaptionLayer"
                    data-origin="center"
                    data-transition="fadeIn"
                    data-duration="1"
                    data-delay="0"
                    data-x="0" 
                    data-y="-100">
                    <div class="wrapper">
                        <a href="<?php echo esc_url($slider_btn_link1); ?>">
                        <?php if ( ! empty( $slider_logo ) ) : ?>
							<img src="<?php echo esc_url($slider_logo); ?>" alt="Ella">
						   <?php endif; ?>
                            <span><?php echo esc_html($slider_btn_lbl1); ?><i class="icon-down-open-mini"></i></span>
                        </a>
                    </div>

                    <!-- Dynamic pe-headlines with subtitles -->
                    <div class="pe-headlines">
                        <?php
                        $allowed_html = array(
                            'br'     => array(),
                            'em'     => array(),
                            'strong' => array(),
                            'span'   => array(),
                            'b'      => array(),
                            'i'      => array(),
                        );
                        $first = true;
                        foreach ( $slider_data as $slide_item ) {
                            $title = ! empty( $slide_item->title ) ? 
                                apply_filters( 'ella_translate_single_string', $slide_item->title, 'slider section' ) : '';
                            if ( ! empty( $title ) ) {
                                ?>
                                <div class="<?php echo $first ? 'pe-active' : ''; ?>">
                                    <?php echo wp_kses(html_entity_decode($title), $allowed_html); ?>
                                </div>
                                <?php
                                $first = false;
                            }
                        }
                        ?>
                    </div>
                </div>
            </div>

            <div class="pe-block">
                <div class="peSlider peVolo peNeedResize pe-block"
                    data-autopause="disabled"
                    data-speed="25"
                    data-fade="2"
                    data-transition="pz"
                    data-plugin="peVista"
                    data-controls-arrows="edges-full"
                    data-controls-bullets="disabled"
                    data-icon-font="enabled"
                    data-height="0,2.35,0">
                    <div class="peWrap">
                        <?php
                        if ( ! empty( $slider_data ) ) {
                            foreach ( $slider_data as $slide_item ) {
                                $ella_slide_title = ! empty( $slide_item->title ) ? 
                                    apply_filters( 'ella_translate_single_string', $slide_item->title, 'slider section' ) : '';
                                $subtitle = ! empty( $slide_item->subtitle ) ? 
                                    apply_filters( 'ella_translate_single_string', $slide_item->subtitle, 'slider section' ) : '';
                                $text = ! empty( $slide_item->text ) ? 
                                    apply_filters( 'ella_translate_single_string', $slide_item->text, 'slider section' ) : '';
                                $button = ! empty( $slide_item->text2 ) ? 
                                    apply_filters( 'ella_translate_single_string', $slide_item->text2, 'slider section' ) : '';
                                $ella_slide_link = ! empty( $slide_item->link ) ? 
                                    apply_filters( 'ella_translate_single_string', $slide_item->link, 'slider section' ) : '';
                                $image = ! empty( $slide_item->image_url ) ? 
                                    apply_filters( 'ella_translate_single_string', $slide_item->image_url, 'slider section' ) : '';
                                  // stop auto replace and upload img original size 
                                $image = preg_replace('/-\d+x\d+(?=\.(jpg|jpeg|png|gif)$)/i', '', $image);
                                $open_new_tab = ! empty( $slide_item->open_new_tab ) ? 
                                    apply_filters( 'ella_translate_single_string', $slide_item->open_new_tab, 'slider section' ) : '';
                                $align = ! empty( $slide_item->slide_align ) ? 
                                    apply_filters( 'ella_translate_single_string', $slide_item->slide_align, 'slider section' ) : '';
                                ?>
                                <?php if ( ! empty( $image ) ) : ?>
                                    <div data-delay="7" class="visible scale">
                                        <img alt="<?php echo esc_attr( $ella_slide_title ); ?>" 
                                            width="auto" height="auto" 
                                            src="<?php echo esc_url( $image ); ?>"/>            
                                    </div>
                                <?php endif; ?>
                            
                            <?php } } ?>
                    </div>
                </div>
            </div>
        </section>
    <?php    
    }
endif;

if ( function_exists( 'pixelonetry_ella_slider' ) ) {
    $section_priority = apply_filters( 'ella_section_priority', 11, 'pixelonetry_ella_slider' );
    add_action( 'elina_sections', 'pixelonetry_ella_slider', absint( $section_priority ) );
}
?>