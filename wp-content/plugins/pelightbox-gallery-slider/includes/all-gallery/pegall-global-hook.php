<?php 
/*
 * @link              https://pixelonetry.com/
 * @since             1.5.6
 * @package           PeLightbox Gallery Slider wordpress plugin    
 * description        Global hook for pelightbox gallery slider
 *
 * @ PeLightbox Gallery Slider
 */

// PeLightbox Gallery Slider Lightbox 

function pegall_lightbox_active_script($id){
	//All lightbox options
//javascript code so the function need to call in script tag
if(get_option('Lightbox_settings')){
$pegall_lightbox = get_option('Lightbox_settings');
}
$pegall_loader_style = isset( $pegall_lightbox['loader_style'] ) ? $pegall_lightbox['loader_style'] : 'double-bounce'; 	
$pegall_light_border = isset( $pegall_lightbox['light_border'] ) ? $pegall_lightbox['light_border'] : '0'; 	
$pegall_light_bcolor = isset( $pegall_lightbox['light_bcolor'] ) ? $pegall_lightbox['light_bcolor'] : '#d2d2d2'; 	
$pegall_loader_color = isset( $pegall_lightbox['loader_color'] ) ? $pegall_lightbox['loader_color'] : '#b6b6b6'; 	

?>
   //lightbox opions
         $('.gb-light').venobox({
        border: '<?php echo esc_attr($pegall_light_border); ?>px',
        bgcolor: '<?php echo esc_attr($pegall_light_bcolor); ?>',
        spinColor: '<?php echo esc_attr($pegall_loader_color); ?>',  
        spinner: '<?php echo esc_attr($pegall_loader_style); ?>',   
        titlePosition: 'bottom'   
        }); 

<?php

}
add_action( 'pegall_lightbox_active', 'pegall_lightbox_active_script' );
