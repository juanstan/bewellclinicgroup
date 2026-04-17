<?php 
/*
 * @link              http://themeforest.digitalkroy.com/pelightbox-gallery-slider/
 * @since             1.0.0
 * @package           PeLightbox Gallery Slider wordpress plugin    
 * description        All gallery output by this shortcode
 *
 * @ PeLightbox Gallery Slider
 */

 
 //All front display here
if ( ! function_exists( 'pelightboxgallery_shortcode' ) ) : 
function pelightboxgallery_shortcode($atts, $content = null){
ob_start();
global $post;
    $pelightbox_gallery = shortcode_atts( array(
        'id'=> '',
    ), $atts );

	//Query args
	$args = array(
		'post_type'  		=>	'pelightbox_gallery',
		'post_status'  		=>	'publish',
		'posts_per_page' 	=> 1,
		 'p'                => $pelightbox_gallery['id']
		
	);
	//start WP_Query
	$loop= new WP_Query($args);
	 $number=1;

?>
	
	<?php if ($loop -> have_posts() ) :  ?>
	<?php while ( $loop->have_posts()) :  $loop->the_post();
   $post_ID = $post->ID;
//for typography option
   if(get_option('Lightbox_settings')){
$pegall_lightbox = get_option('Lightbox_settings');
}
$pegall_use_typography = isset( $pegall_lightbox['use_typography'] ) ? $pegall_lightbox['use_typography'] : 'yes'; 
	?>
<div id="peGallery" class="pe-block<?php echo esc_attr($post_ID); ?> Gallery-container pelightbox-gallery-slider <?php if($pegall_use_typography == 'yes'): ?>pegall-font<?php endif; ?>">
			<!-- Regular images -->
		<?php
//simple image gallery meta
$pegall_simple_imgs = get_post_meta(get_the_ID(), 'simple_imgs', true);
//advance image gallery meta
$pegall_img_main = get_post_meta(get_the_ID(), 'img_main', true);
$image_title =  !empty( $pegall_img_main[0]['image_title'])  ? $pegall_img_main[0]['image_title'] : '';
$image_small =  !empty( $pegall_img_main[0]['image_small'])  ? $pegall_img_main[0]['image_small'] : '';
//Portfolio  gallery meta
$pegall_portfo_main = get_post_meta(get_the_ID(), 'portfo_main', true);
$portfolio_title =  !empty( $pegall_portfo_main[0]['portfolio_title'])  ? $pegall_portfo_main[0]['portfolio_title'] : '';
$port_img =  !empty( $pegall_portfo_main[0]['port_img'])  ? $pegall_portfo_main[0]['port_img'] : '';

//Youtube gallery meta
$pegall_youtube_main = get_post_meta(get_the_ID(),'youtube_main', true);
$you_url =  !empty( $pegall_youtube_main[0]['you_url'])  ? $pegall_youtube_main[0]['you_url'] : '';

//Youtube gallery meta for inline gallery related free version
$pegall_customvideo_main = get_post_meta(get_the_ID(),'customvideo_main', true);
$cvideo_url =  !empty( $pegall_customvideo_main[0]['cvideo_url'])  ? $pegall_customvideo_main[0]['cvideo_url'] : '';

//Vimeo gallery meta
$pegall_vimeo_main = get_post_meta(get_the_ID(), 'vimeo_main', true);
$vimeo_url =  !empty( $pegall_vimeo_main[0]['vimeo_url'])  ? $pegall_vimeo_main[0]['vimeo_url'] : '';

//Soundcloud gallery meta
$pegall_Soundcloud_main = get_post_meta(get_the_ID(), 'Soundcloud_main', true);
$sound_id =  !empty( $pegall_Soundcloud_main[0]['sound_id'])  ? $pegall_Soundcloud_main[0]['sound_id'] : '';

//Iframe gallery meta
$pegall_iframe_main = get_post_meta(get_the_ID(), 'iframe_main', true);
$iframe_url =  !empty( $pegall_iframe_main[0]['iframe_url'])  ? $pegall_iframe_main[0]['iframe_url'] : '';

        
		if(!empty($pegall_simple_imgs)){
			// Simple image gallery 
       		 do_action( 'pelightbox_gallery_simple_image', get_the_ID() );
		}
        
		if( !empty($image_title) || !empty($image_small) ){
			// Advance image gallery 
            do_action( 'pelightbox_gallery_image', get_the_ID() );

        }
		if( !empty($portfolio_title) || !empty($port_img) ){
			// portfolio gallery 
            do_action( 'pelightbox_gallery_portfolio', get_the_ID() );

        }

        if(!empty($you_url)){
        //youtube gallery
		do_action( 'pelightbox_gallery_youtube', get_the_ID() );
		}
       //youtube gallery FOR new related free version
		if(!empty($cvideo_url)){
        //youtube gallery
		do_action( 'pelightbox_gallery_inline_gallery', get_the_ID() );
		}
        
		if(!empty($vimeo_url)){
			//vimeo gallery
		  do_action( 'pelightbox_gallery_vimeo', get_the_ID() );
		}
        
		if(!empty($sound_id)){
			//Soundcloud gallery
		esc_html_e( 'Soundcloud Gallery No longer Available!!','pelightbox-gallery-slider' );
		} 
        
		if(!empty($iframe_url)){
			//iframe gallery
		  do_action( 'pelightbox_gallery_iframe', get_the_ID() );
		}
		?>
		
    </div>
<?php endwhile; ?> 

<?php wp_reset_postdata(); ?>
 <?php else: ?>
 <div class="pegall-error">
 <?php esc_html_e('No gallery item found!','pelightbox-gallery-slider'); ?>
 </div>
 <?php endif; ?>

 <?php 
 $pelightboxgallery = ob_get_clean(); 
return $pelightboxgallery;
}
add_shortcode('Pelightboxgallery','pelightboxgallery_shortcode');
add_shortcode('pelightboxgallery','pelightboxgallery_shortcode');
endif;
