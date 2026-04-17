<?php
/*
 * @link              https://pixelonetry.com/
 * @since             1.0.0
 * @package           PeLightbox Gallery Slider wordpress plugin
 *
 * @wordpress-plugin
 * Plugin Name:       peLightbox Gallery Slider – Responsive Lightbox, Slideshow, Carousel, Image & Video Gallery
 * Plugin URI:        https://pixelonetry.com/pelightbox/
 * Description:       PeLightbox gallery awesome elegant and beautuful WordPress Lightbox gallery and slider plugin.
 * Version:           1.0.3
 * Author:            pixelonetry
 * Author URI:        https://pixelonetry.com/
 * License:           GPL-2.0-or-later
 * License URI:       https://www.gnu.org/licenses/gpl-2.0.html
 * Text Domain:       pelightbox-gallery-slider-responsive-lightbox-slideshow-carousel-image-video-gallery
 * Domain Path:       /languages
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly.
}

if (in_array('pelightbox-gallery-slider-pro/pelightbox-gallery-slider-pro.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    add_action('admin_notices', function () {
        echo '<div class="notice notice-error"><p><strong>PeLightbox Gallery Slider</strong> cannot be activated while the <strong>Pro version</strong> is active. Please deactivate the Pro version first.</p></div>';
    });
    return;
}

//if (in_array('pelightbox-gallery-slider-pro/pelightbox-gallery-slider-pro.php', apply_filters('active_plugins', get_option('active_plugins')))) return;


define('PELIGHTBOX_GALLERY_URL', plugin_dir_url(__FILE__));
define('PELIGHTBOX_GALLERY_PATH', plugin_dir_path(__FILE__));
define( 'PELIGHTBOXGALLERY_VERSION', '1.0.0' ); 

/**
 * 
 * admin specific file includes
 */
if (is_admin()) {

    // We are in admin mode
    if (file_exists(dirname(__FILE__) . '/cmb2/init.php')) {
       
    } elseif (file_exists(dirname(__FILE__) . '/admin/src/CMB2/init.php')) {
        require_once dirname(__FILE__) . '/admin/src/CMB2/init.php';
    }
    //require_once( PELIGHTBOX_GALLERY_PATH.'/admin/src/cmb2/init.php' );
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/pelightboxgallery-post-type.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/pelightboxgallery-options.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/pelightboxgallery-meta.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/add-button-tinymce.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/pelightboxgallery-tabjs.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/src/cmb2-slider/slider-field.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/src/cmb2-tabs/cmb2-tabs.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/src/cmb2-switch-button.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/src/cmb2-select2/select2.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/src/cmb2-radio-image.php');
    require_once(PELIGHTBOX_GALLERY_PATH . '/admin/pelightboxgallery-visual-composer.php');
}

/**
 * public specific file includes
 * 
 */
require_once(PELIGHTBOX_GALLERY_PATH . '/includes/extra-function.php');
require_once(PELIGHTBOX_GALLERY_PATH . '/includes/pelightboxgallery-shortcode.php');
require_once(PELIGHTBOX_GALLERY_PATH . '/includes/other-shortcode.php');
require_once(PELIGHTBOX_GALLERY_PATH . '/includes/woocommerce-integration.php');


//all gallery of pelightbox gallery slider
require_once(PELIGHTBOX_GALLERY_PATH . '/includes/all-gallery/pegall-global-hook.php');
require_once(PELIGHTBOX_GALLERY_PATH . '/includes/all-gallery/simple-image/simple-img-gallery.php');
require_once(PELIGHTBOX_GALLERY_PATH . '/includes/all-gallery/slider/image-gallery.php');
require_once PELIGHTBOX_GALLERY_PATH . '/includes/all-gallery/inline-video/inline-video-gallery.php';


/**
 * Load the plugin all style and script.
 *
 * @since    1.0.0
 */

if (!function_exists('pegall_style_scripts')) :
    function pegall_style_scripts()
    {
        //style enqueue
       wp_enqueue_style('pegall-plugins', plugins_url('/assets/css/plugins.css', __FILE__), array(), '1.0.0', 'all');
       wp_enqueue_style('font-entype', plugins_url('/assets/css/entypo-icon-font.css', __FILE__), array(), '1.0', 'all');
    

        //scripts enqueue
        wp_enqueue_script('imagesloaded');
        wp_enqueue_script('pegall-main', plugins_url('/assets/js/main.js', __FILE__), array('jquery'), '1.0.0', true);
        wp_enqueue_script('pegall-flare', plugins_url('/assets/js/flare.min.js', __FILE__), array('jquery'), '1.0.0', true);
        wp_enqueue_script('pegall-volo', plugins_url('/assets/js/volo.min.js', __FILE__), array('jquery'), '1.0.0', true);

    }
    add_action('wp_enqueue_scripts', 'pegall_style_scripts', 999);
endif;

/**
 * Admin style enqueue.
 *
 * @since 1.0.0
 */
if (!function_exists('pegall_admin_scripts')) :
    function pegall_admin_scripts()
    {
        global $pagenow;

        if (in_array($pagenow, array('post-new.php', 'post.php'))) {

            wp_enqueue_style('pelightboxgallery-admin', plugins_url('/assets/css/pelightboxgallery-admin.css', __FILE__), array(), '1.7.22', 'all');

            wp_enqueue_script('cmb2-conditional-logic', plugins_url('/assets/js/cmb2-conditional-logic.js', __FILE__), array('jquery'), '2.5.1', true);
            wp_enqueue_script('pelightboxgallery-main-admin', plugins_url('/assets/js/main-admin.js', __FILE__), array('jquery'), '1.7.21', true);
        }
     wp_enqueue_script('pelightboxgallery-notice', plugins_url('/assets/js/notice.js', __FILE__), array('jquery'), '1.6.5', true);
    }
    add_action('admin_enqueue_scripts', 'pegall_admin_scripts');
endif;


function pelightboxgallery_activation_setup()
{
    // Register the custom post type (ensure this function does not output anything)
    pelightboxgallery_post_type();

    // Clear the permalinks to add the new post type
    flush_rewrite_rules();

    // Add a custom role (ensure this function does not output anything)
    pelightboxgallery_admin_role();
}
register_activation_hook(__FILE__, 'pelightboxgallery_activation_setup');




if (!function_exists('pelightboxgallery_deactivation_setup')) :
    function pelightboxgallery_deactivation_setup()
    {

        // Clear the permalinks to remove our post type's rules
        flush_rewrite_rules();

        // gets the administrator role remove
        pelightboxgallery_admin_role_remove();
    }
endif;
register_deactivation_hook(__FILE__, 'pelightboxgallery_deactivation_setup');

/**
 * Load plugin textdomain.
 *
 * @since 1.0.0
 */


/**
 * PeLightbox Gallery Slider image size
 */
if (!function_exists('pegall_image_size')) :
    function pegall_image_size()
    {
        //Add custom image size
        add_image_size('pegall-medium', 450, 450, true);
        add_image_size('pegall-large', 600, 600, true);
        add_image_size('pegall-vertical', 600, 900, true);
        add_image_size('pegall-horizontal', 1000, 500, true);
        add_image_size('pegall-hlarge', 1400, 600, true);
    }
    add_action('plugins_loaded', 'pegall_image_size');
endif;

function pegall_adminpro_link($links)
{
    $newlink = sprintf("<a target='_blank' href='%s'><span style='color:green;font-weight:bold'>%s</span></a>", esc_url('https://pixelonetry.com/downloads/pelightbox-gallery-slider-slideshow-carousel-image-and-video-gallery-wordpress-plugin/'), __('Go Premium', 'pelightbox-gallery-slider'));
    $links[] = $newlink;
    return $links;
}
add_filter('plugin_action_links_' . plugin_basename(__FILE__), 'pegall_adminpro_link');



if (in_array('elementor/elementor.php', apply_filters('active_plugins', get_option('active_plugins')))) {


    function pegall_ewidget_init($widgets_manager)
    {

        // Include Widget files
        require_once(PELIGHTBOX_GALLERY_PATH . '/includes/elementor-addon.php');

        $widgets_manager->register(new \pegallEWidget());
    }
    add_action('elementor/widgets/register', 'pegall_ewidget_init');
}

