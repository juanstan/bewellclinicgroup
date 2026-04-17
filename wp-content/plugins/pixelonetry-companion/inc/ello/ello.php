<?php
/**
 * @package  Elina
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/extras.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-general.php';
//require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-cta.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-about.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-service.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-design.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-slider.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-testimonials.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-team.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-pricing.php';

// require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/elina/features/elina-typography.php';

if ( ! function_exists( 'pixelonetry_companion_elina_frontpage_sections' ) ) :
	function pixelonetry_companion_elina_frontpage_sections() {    
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/sections/section-slider.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/sections/section-about.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/sections/section-design.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/sections/section-service.php';
	    //require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/sections/section-cta.php';
    }
    add_action( 'elina_sections', 'pixelonetry_companion_elina_frontpage_sections' );
endif;
