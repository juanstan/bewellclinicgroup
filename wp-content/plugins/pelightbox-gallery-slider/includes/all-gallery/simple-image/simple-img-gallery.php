<?php 
/*
 * @link              https://pixelonetry.com/
 * @since             1.5.6
 * @package           PeLightbox Gallery Slider wordpress plugin    
 * description        Simple gallery images output
 *
 * @ PeLightbox Gallery Slider
 */

// Add image gallery script and script
require_once( PELIGHTBOX_GALLERY_PATH. '/includes/all-gallery/simple-image/simple-gallery-script.php');
require_once( PELIGHTBOX_GALLERY_PATH. '/includes/all-gallery/simple-image/simple-gallery-style.php');


function pelightbox_gallery_simple_image_gallery($id){
	//metabox value

$pegall_simple_imgs = get_post_meta($id, 'simple_imgs', true);

$simg_main = get_post_meta( get_the_ID(), 'simg_main', 1 );
$pegall_simg_layout_type =  !empty( $simg_main[0]['simg_layout_type'])  ? $simg_main[0]['simg_layout_type'] : 'masonry_layout';
$simg_img_size =  !empty( $simg_main[0]['simg_img_size'])  ? $simg_main[0]['simg_img_size'] : 'pegall-medium';
$pegall_simg_lightbox =  !empty( $simg_main[0]['simg_lightbox'])  ? $simg_main[0]['simg_lightbox'] : 'light_show';
$simg_shutter =  !empty( $simg_main[0]['simg_shutter'])  ? $simg_main[0]['simg_shutter'] : '';
$simg_flare_zoom =  !empty( $simg_main[0]['simg_flare_zoom'])  ? $simg_main[0]['simg_flare_zoom'] : '';
$simg_img_margin =  !empty( $simg_main[0]['simg_img_margin'])  ? $simg_main[0]['simg_img_margin'] : '1';
$simg_img_vertiacal_margin =  !empty( $simg_main[0]['simg_img_vertiacal_margin'])  ? $simg_main[0]['simg_img_vertiacal_margin'] : '1';
$simg_thumbnaul_weight =  !empty( $simg_main[0]['simg_thumbnaul_weight'])  ? $simg_main[0]['simg_thumbnaul_weight'] : '320';
$simg_thumbnaul_height =  !empty( $simg_main[0]['simg_thumbnaul_height'])  ? $simg_main[0]['simg_thumbnaul_height'] : '';




		//setting options
if($gimage = get_option('img_style')){
	$gimage = get_option('img_style');
}
    
//Lightbox options
if(get_option('Lightbox_settings')){
	$pegall_lightbox = get_option('Lightbox_settings');
}
$pegall_show_arrow = isset( $pegall_lightbox['show_arrow'] ) ? $pegall_lightbox['show_arrow'] : 'yes'; 

?>



<?php	
 do_action( 'pegall_simple_img_style', $id );
 do_action( 'pegall_simple_img_script', $id );

//image size set masonry layout
if( $pegall_simple_imgs ):
 $pegall_count = 0;

if( $pegall_simg_layout_type == 'grid_layout' ):
 ?>

            <div class="peIsotope portfolio pe-gallery-grid">
                <div 
                    class="peIsotopeContainer peIsotopeGrid"
                    data-cell-width="<?php echo !empty($simg_thumbnaul_weight) ? esc_attr($simg_thumbnaul_weight) : '320'; ?>"
                    data-cell-height="<?php echo !empty($simg_thumbnaul_height) ? esc_attr($simg_thumbnaul_height) : 'auto'; ?>"
                    data-cell-gx="<?php echo esc_attr($simg_img_margin); ?>"
                    data-cell-gy="<?php echo esc_attr($simg_img_vertiacal_margin); ?>"
                    data-sort="order"
                >
                    <div>
                        <div class="col-lg-12"> 
                          
  <?php endif;// check carousel slider end

foreach ( (array) $pegall_simple_imgs as $attachment_id => $attachment_url ):

	$pegall_thumb = wp_get_attachment_image_src( $attachment_id, 'large' );
    $pegall_full  = wp_get_attachment_image_src( $attachment_id, 'full' ); // full-size original
    $pegall_simg_size = $simg_img_size;
	
if( $pegall_simg_layout_type == 'grid_layout' ): ?>
		
         <div class="peIsotopeItem filter-gallery-104">
				<div class="scalable">
						<a 
																												class="peOver"
							data-target="flare"
							data-flare-gallery="pe-gallery-grid<?php echo esc_attr($id); ?>"
							id="pe-gallery-grid<?php echo esc_attr($id); ?>"
							data-flare-thumb="<?php echo esc_url($pegall_full[0]); ?>"
							data-flare-plugin="default"
							data-flare-scale="fit"
                             <?php if($pegall_simg_lightbox == 'light_show'): ?>
							href="<?php echo esc_url($pegall_full[0]); ?>"
                            <?php endif; ?>
							>
							<?php echo wp_get_attachment_image( $attachment_id, $pegall_simg_size ); ?>					
                        </a>
					</div>
				</div>
	
<?php else: ?>

    
	 <div class="row pe-gallery-images">
                    <div class="col-lg-12">
                        <a 
                            title=""
                            class="peOver"
                            data-target="flare"
                            data-flare-gallery="pe-gallery-images<?php echo esc_attr($id); ?>"
                            id="pe-gallery-images<?php echo esc_attr($id); ?>"
                            data-flare-thumb="<?php echo esc_url($pegall_full[0]); ?>"
                            data-flare-plugin="default"
                            data-flare-scale="fit"
                             <?php if($pegall_simg_lightbox == 'light_show'): ?>
                            href="<?php echo esc_url($pegall_full[0]); ?>"
                             <?php endif; ?>
                        >
                                 <img loading="lazy" loading="lazy" decoding="async" 
                                    alt="" 
                                    width="1114" 
                                    height="669" 
                                    src="<?php echo esc_url($pegall_full[0]); ?>" 
                                    loading="lazy"                                />
                                                    </a>
                    </div>
                </div>

<?php endif // slider and masonry layout end ?>     
		<?php
		endforeach; 

if( $pegall_simg_layout_type == 'grid_layout' || $pegall_simg_layout_type == 'grid_layout' ):
		 ?>
		 
 </div> <!--end col 12-->
                    </div> <!--end col row -->
                </div> <!--end isotope container  -->
            </div> <!--end portfolio grid  -->

<?php
endif;// check grid gallery end

endif;// check pegall_simple_imgs end

 ?>
 

<?php }
add_action( 'pelightbox_gallery_simple_image', 'pelightbox_gallery_simple_image_gallery' );
