<?php
/*
Plugin Name: pixelonetry Companion
Plugin URI: https://wordpress.org/plugins/pixelonetry-companion/
Description: The pixelonetry Companion plugin adds sections functionality to the pixelonetry Themes.
Version: 1.1.9
Author: pixelonetry
Author URI: https://pixelonetry.com
Text Domain: pixelonetry-companion
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.en.html
*/

if ( ! defined( 'ABSPATH' ) ) exit; // Prevent direct access

define( 'PIXELONETRY_COMPANION_PLUGIN_URL', plugin_dir_url( __FILE__ ) );
define( 'PIXELONETRY_COMPANION_PLUGIN_DIR', plugin_dir_path( __FILE__ ) );

/**
 * Enqueue admin CSS.
 */
function pixelonetry_companion_enqueue_admin_styles() {
    wp_enqueue_style( 'pixelonetry-companion-admin-css', PIXELONETRY_COMPANION_PLUGIN_URL . 'inc/customizer/assets/css/admin.css' );
}
add_action( 'admin_enqueue_scripts', 'pixelonetry_companion_enqueue_admin_styles' );


function pixelonetry_companion_activate() {
	/**
	 * Load Custom control in Customizer
	 */
	if ( class_exists( 'WP_Customize_Control' ) ) {
		require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/custom-controls/range-validator/range-control.php' );		
	}
	
	require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/custom-controls/customizer-repeater/functions.php' );
//	require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/custom-controls/note/class-note-control.php' );
//	require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/custom-controls/radioimg/class-radio-image-control.php' );	
    require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/custom-controls/custom-control.php' );			
	require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/customizer/controls/font-control.php' );
	require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/customizer/sanitization.php' );	

	$theme = wp_get_theme(); // gets the current theme
	
	if ( 'Elina Lite Portfolio Gallery' === $theme->name ) {
		require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/elina/elina.php' );
	}

	if ( 'Ello Lite Photography' === $theme->name ) {
		require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/ello.php' );
	}

	if ( 'Ello Photographer Services' === $theme->name ) {
		require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ello/ello.php' );
	}

	if ( 'Lusy Photography Portfolio' === $theme->name ) {
		require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/lusy/lusy.php' );
	}

	if ( 'EllaPress' === $theme->name ) {
		//require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/ella.php' );
		require_once('inc/ella/ella.php');
	}

	if ( 'Ella Corporate' === $theme->name ) {
		//require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/ella.php' );
		require_once('inc/ella/ella.php');
	}

	if ( 'Ella Portfolio One Page' === $theme->name ) {
		//require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/ella.php' );
		require_once('inc/ella-portfolio-one-page/ella-portfolio-one-page.php');
	}

	if ( 'Ella Parallax One Page' === $theme->name ) {
		//require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/ella.php' );
		require_once('inc/ella-portfolio-one-page/ella-portfolio-one-page.php');
	}

	if ( 'Spiral Creative Agency' === $theme->name ) {
		//require_once( PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/ella.php' );
		require_once('inc/spiral-creative-agency/spiral-creative-agency.php');
	}

}
add_action( 'init', 'pixelonetry_companion_activate' );

$theme = wp_get_theme();

/**
 * The code during plugin activation.
 */
function pixelonetry_companion_activated() {
	require_once plugin_dir_path( __FILE__ ) . 'inc/pixelonetry-comapnion-activator.php';
	Pixelonetry_Companion_Activator::activate();
}
register_activation_hook( __FILE__, 'pixelonetry_companion_activated' );

/**
 * Demo Importer
 */
function pixelonetry_companion_customizer_text_domain(){
	$theme = wp_get_theme();
	$themeArr=array();
	$themeArr[] = $theme->get( 'TextDomain' );
	$themeArr[] = $theme->get( 'Template' );
	return $themeArr;
}

/*$theme = pixelonetry_companion_customizer_text_domain(); 
if(in_array("ello-lite-photography", $theme)) {
	require_once( plugin_dir_path(__FILE__) . 'inc/garden-elementor/demo/import.php' );
}*/

$theme = pixelonetry_companion_customizer_text_domain(); 
if(in_array("spiral-lite-one-page", $theme)) {
	require_once( plugin_dir_path(__FILE__) . 'inc/spiral/demo/import.php' );
}

/*$theme = pixelonetry_companion_customizer_text_domain(); 
if(in_array("lora-lite-one-page", $theme)) {
	require_once( plugin_dir_path(__FILE__) . 'inc/lora/demo/import.php' );
}
*/

$theme = pixelonetry_companion_customizer_text_domain(); 
if(in_array("ello-lite-photography", $theme)) {
	require_once( plugin_dir_path(__FILE__) . 'inc/ello/demo/import.php' );
}

$theme = pixelonetry_companion_customizer_text_domain(); 
if(in_array("ellapress", $theme)) {
	require_once( plugin_dir_path(__FILE__) . 'inc/ella/demo/import.php' );
}