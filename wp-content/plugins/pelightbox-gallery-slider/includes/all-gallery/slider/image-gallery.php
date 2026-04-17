<?php 
/*
 * @link              https://pixelonetry.com/
 * @since             1.5.6
 * @package           PeLightbox Gallery Slider wordpress plugin    
 * description        Slider output
 *
 * @ PeLightbox Gallery Slider
 */


// Add image gallery script style
require_once( PELIGHTBOX_GALLERY_PATH. '/includes/all-gallery/slider/advance-image-script.php');
require_once( PELIGHTBOX_GALLERY_PATH. '/includes/all-gallery/slider/advance-image-style.php');

function pelightbox_gallery_image_gallery($id){
	$img_group = get_post_meta($id, 'img_main', true);
      
		//setting options
		 if($gimage = get_option('img_style')){
		$gimage = get_option('img_style');
		}
		$default_img_column = ( isset( $gimage['img_column'] ) ) ? $gimage['img_column'] : 3;
        $default_img_load_button = isset( $gimage['img_load_button'] ) ? $gimage['img_load_button'] :'enable';
        $img_item_number = isset( $gimage['img_item_number'] ) ? $gimage['img_item_number'] :10;

		
		$default_img_animation = ( isset( $gimage['img_animation'] ) ) ? $gimage['img_animation'] : 'ehover1'; //end setting options



//unique setting value start

$settings_main = get_post_meta($id, 'settings_main', true);
$pegall_layout_type =  !empty( $settings_main[0]['layout_type'])  ? $settings_main[0]['layout_type'] : 'volo-swipe';
$pegall_adimg_img_size =  !empty( $settings_main[0]['adimg_img_size'])  ? $settings_main[0]['adimg_img_size'] : 'full';

//unique setting value end     

// galery script and style
 do_action( 'pegall_advance_img_style', $id );
 do_action( 'pegall_advance_img_script', $id );
 
?>
<?php
/*-----------------------------------------------------------------------------------*/
/*	Swipper Slider
/*-----------------------------------------------------------------------------------*/
?>
<?php if ( $pegall_layout_type == 'volo-swipe' ) : ?>

        <div class="pe-container pe-block">

<div 
	class="peSlider peVolo peNeedResize pe-block" 
		data-autopause="enabled"
		data-plugin="peVolo" 
	data-controls-arrows="edges-full" 
	data-controls-bullets="disabled" 
	data-icon-font="enabled" 
		>
	<div class="peWrap">

	<?php	$pegall_count = 0;     
foreach ( (array) $img_group as  $key =>$img_main ):

    //image size for masonry
if( $pegall_layout_type == 'masonry_two' ){
    $pegall_count++;
    if ( $pegall_count % 3 == 0 ){
        $pegall_adimg_size = 'pegall-horizontal';
    }elseif( $pegall_count % 2 == 0 ){
        $pegall_adimg_size = 'pegall-vertical';
    }else{
        $pegall_adimg_size = 'pegall-medium';
    }

}elseif( $pegall_layout_type == 'masonry_three' ){
    $pegall_count++;
    if ( $pegall_count % 3 == 0 ){
        $pegall_adimg_size = 'pegall-hlarge';
    }elseif( $pegall_count % 2 == 0 ){
        $pegall_adimg_size = 'pegall-large';
    }else{
        $pegall_adimg_size = 'pegall-medium';
    }

}else{
    $pegall_adimg_size = $pegall_adimg_img_size;
}


		//$image_title =  !empty( $img_main['image_title'])  ? $img_main['image_title'] : __('Image gallery','pelightbox-gallery-slider');
		$image_title = ! empty( $img_main['image_title'] ) ? $img_main['image_title'] : '';
        $img_caption =  !empty( $img_main['img_caption'])  ? $img_main['img_caption'] : $image_title ;
		$link_url =  !empty( $img_main['link_url'])  ? $img_main['link_url'] : '#' ;
        $image_small = isset($img_main['image_small_id']) ? wp_get_attachment_image_src($img_main['image_small_id'], $pegall_adimg_size ):''; 
		$image_light_default = isset($img_main['image_small_id']) ? wp_get_attachment_image_src($img_main['image_small_id'], 'large' ):''; 
		$image_light = isset($img_main['image_light_id']) ? wp_get_attachment_image_src($img_main['image_light_id'], 'large' ):'';
		$img_btn_text =  !empty( $img_main['img_btn_text'])   ? $img_main['img_btn_text'] :__('View large','pelightbox-gallery-slider');
        
            if($image_small){
            $gallery_image = $image_small[0];
            }
            else{
            $gallery_image = $pegall_default_img;
            }
// Light image default		
			/*if(empty($image_light)){
			$gallery_image_def = $image_light_default[0];
			}else{
			$gallery_image_def = $pegall_default_img;
			}*/

            //lightbox caption set
            if($img_caption){
                $caption_title = $img_caption;
            }else{
                $caption_title = $image_title;
            }

		?>
			
	<div 
		data-delay="7" 
		class="visible "
		>
	<?php if ( $image_title ) { ?>
    <div class="peCaption">
        <p><?php echo esc_html( $image_title ); ?></p>
    </div>
<?php } ?>

<?php if ( $link_url ) { ?>

<a href="<?php if($image_light){echo esc_url($image_light[0]);}else{echo esc_url($link_url);} ?>" data-flare-gallery="fsGallery<?php echo esc_attr($id); ?>">

<?php } ?>

		<img alt="<?php echo esc_attr($img_caption); ?>" width="<?php if(!empty($image_small[1])){ echo esc_attr( $image_small[1]); } ?>" height="<?php if(!empty($image_small[2])){echo esc_attr( $image_small[2]);} ?>" src="<?php echo esc_url($gallery_image); ?>"/>	
    </div>
		<?php endforeach; ?>

	</div>
</div>

</div>

<?php endif; ?>
        
<?php  
}
add_action( 'pelightbox_gallery_image', 'pelightbox_gallery_image_gallery' );
