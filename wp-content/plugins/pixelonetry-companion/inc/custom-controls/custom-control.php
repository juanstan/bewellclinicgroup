<?php
if( ! function_exists( 'elinalite_register_custom_controls' ) ) :

function elinalite_register_custom_controls( $wp_customize ){
    
    // Load our custom control.
    require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/custom-controls/note/class-note-control.php' );
    require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/custom-controls/radioimg/class-radio-image-control.php' );	

    // Register the control type.
    $wp_customize->register_control_type( 'Elinalite_Radio_Image_Control' );
}
endif;
add_action( 'customize_register', 'elinalite_register_custom_controls' );