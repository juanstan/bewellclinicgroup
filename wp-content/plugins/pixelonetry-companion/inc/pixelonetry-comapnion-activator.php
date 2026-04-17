<?php

/**
 * Fired during plugin activation
 *
 * @package   Pixelonetry Companion
 */

/**
 * This class defines all code necessary to run during the plugin's activation.
 *
 */
class Pixelonetry_Companion_Activator {

    public static function activate() {
        // Get the current theme
        $theme = wp_get_theme();
        
        // Check for existing option
        $item_details_page = get_option('pixelonetry_companion_item_details_page'); 

        // If option doesn't exist, set it
        if (!$item_details_page) {

            if ( 'EllaPress' == $theme->name || 'Spiral Creative Agency' == $theme->name || 'Ella Corporate' == $theme->name || 'Lusy Photography Portfolio' == $theme->name  || 'SpinSoft' == $theme->name || 'Maxtech' == $theme->name){
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-pages/upload-media.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-pages/home-page.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-widgets/default-widget.php';
			}

            if ( 'Ello Lite Photography' == $theme->name  || 'Ello Photographer Services' == $theme->name){
				//require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-pages/upload-media.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-pages/home-page.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-widgets/default-widget.php';
			}

             if ( 'Spiral Lite One Page' == $theme->name || 'Spiral Landing Page' == $theme->name || 'Lora Lite One Page' == $theme->name || 'Lora Business One Page' == $theme->name) {
				//require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-pages/upload-media.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral/default-pages/upload-media.php';
                require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-pages/home-page.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-widgets/default-widget.php';
                require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral/default-pages/blog-page.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral/default-pages/default-post.php';
            }

            // Singel and Multi
            if ( 'Ella Portfolio One Page' == $theme->name || 'Ella Parallax One Page' == $theme->name){
		        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella-portfolio-one-page/default-pages/upload-media.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-pages/home-page.php';
		        require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-widgets/default-widget.php';
                require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella-portfolio-one-page/default-pages/default-post.php';
			}

			// Singel
           /* if ( 'EllaPress' == $theme->name){
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-pages/upload-media.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-pages/home-page.php';
				require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/ella/default-widgets/default-widget.php';
			}*/

            // Uncomment and modify the following code if needed
            /*
            if ('Spiral Lite One Page' == $theme->name || 'Lora One Page' == $theme->name) {
                require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral/default-pages/upload-media.php';
                require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral/default-pages/home-page.php';
                require PIXELONETRY_COMPANION_PLUGIN_DIR . 'inc/spiral/default-widgets/default-widget.php';
            }
            */

            // Set the option with the common prefix
            update_option('pixelonetry_companion_item_details_page', 'Done');
        }
    }
}
