<?php
/**
 * @package  Elina
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) exit; // Exit if accessed directly

require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/extras.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-general.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-cta.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-about.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-service.php';
//require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-design.php';
//require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-slider.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-team.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-testimonials.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/more-sections.php';
//require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-pricing.php';

// require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/elina/features/elina-typography.php';

if ( ! function_exists( 'pixelonetry_companion_elina_frontpage_sections' ) ) :
	function pixelonetry_companion_elina_frontpage_sections() {    
      //  require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral-creative-agency/sections/section-slider.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral-creative-agency/sections/section-cta.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral-creative-agency/sections/section-about.php';
      //  require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/sections/section-design.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral-creative-agency/sections/section-service.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral-creative-agency/sections/section-team.php';
        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral-creative-agency/sections/section-testimonial.php';
    }
    add_action( 'elina_sections', 'pixelonetry_companion_elina_frontpage_sections' );
endif;
