<?php
/**
 * @package Elina
 */

// Prevent direct access
if ( ! defined( 'ABSPATH' ) ) exit;

// Load core features
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella-portfolio-one-page/extras.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-general.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-cta.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/features/ello-about.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-service.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-slider.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-team.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-testimonials.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/more-sections.php';
// Optional extras
// require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-design.php';
// require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/features/ella-pricing.php';
// require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/elina/features/elina-typography.php';

// Load section renderers (each section file registers its own action)
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella-portfolio-one-page/sections/section-slider.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/sections/section-cta.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/sections/section-about.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/sections/section-service.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/sections/section-team.php';
require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/sections/section-testimonial.php';
// require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/sections/section-design.php'; // Optional

// Optional fallback to render all sections like before
if ( ! function_exists( 'elina_render_all_sections' ) ) :
	function elina_render_all_sections() {
		do_action( 'elina_section_slider' );
		do_action( 'elina_section_cta' );
		do_action( 'elina_section_about' );
		do_action( 'elina_section_service' );
		do_action( 'elina_section_team' );
		do_action( 'elina_section_testimonial' );
		// do_action( 'elina_section_design' ); // Optional
	}
	add_action( 'elina_sections', 'elina_render_all_sections' );
endif;
