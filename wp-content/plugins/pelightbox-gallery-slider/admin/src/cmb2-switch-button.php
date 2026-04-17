<?php
/*
Plugin Name: CMB2 Switch Button
Description: Adds a switch/toggle field type to CMB2. Based on https://github.com/themevan/CMB2-Switch-Button/
Version: 1.1
Author: ThemeVan
Author URI: https://www.themevan.com
License: GPL-2.0+
License URI: https://www.gnu.org/licenses/gpl-2.0.html
*/

// Exit if accessed directly
if ( ! defined( 'ABSPATH' ) ) {
	exit;
}

if ( ! class_exists( 'CMB2_Switch_Button' ) ) {

	class CMB2_Switch_Button {

		public function __construct() {
			add_action( 'cmb2_render_switch', array( $this, 'callback' ), 10, 5 );
			add_action( 'admin_enqueue_scripts', array( $this, 'enqueue_styles' ) );
		}

		/**
		 * Render the switch button field
		 */
		public function callback( $field, $escaped_value, $object_id, $object_type, $field_type_object ) {
			$field_name = $field->_name();

			$args = array(
				'type'  => 'checkbox',
				'id'    => $field_name,
				'name'  => $field_name,
				'desc'  => '',
				'value' => 'on',
			);

			if ( $escaped_value === 'on' ) {
				$args['checked'] = 'checked';
			}

			echo '<label class="cmb2-switch">';
			echo $field_type_object->input( $args );
			echo '<span class="cmb2-slider round"></span>';
			echo '</label>';

			$field_type_object->_desc( true, true );
		}

		/**
		 * Enqueue admin CSS
		 */
		public function enqueue_styles() {
			wp_enqueue_style(
				'cmb2-switch-button',
				plugin_dir_url( __FILE__ ) . 'css/cmb2-switch-button.css',
				array(),
				'1.1'
			);
		}
	}

	new CMB2_Switch_Button();
}
