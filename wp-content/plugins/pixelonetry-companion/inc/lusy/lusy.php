<?php
/**
 * @package  Elina
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/lusy/extras.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-general.php';
//require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-cta.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/lusy/features/lusy-portrait-slider.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-service.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/lusy/features/lusy-about.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-design.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/lusy/features/more-sections.php';

// require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/elina/features/elina-typography.php';

if ( ! function_exists( 'pixelonetry_companion_elina_frontpage_sections' ) ) :
	function pixelonetry_companion_elina_frontpage_sections() {    
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/lusy/sections/section-portrait-slier.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/lusy/sections/section-about.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/lusy/sections/section-design.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/lusy/sections/section-service.php';
    }
    add_action( 'elina_sections', 'pixelonetry_companion_elina_frontpage_sections' );
endif;
