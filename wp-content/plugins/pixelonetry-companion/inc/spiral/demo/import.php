<?php 
add_filter( 'pt-ocdi/disable_pt_branding', '__return_true' );
add_filter( 'pt-ocdi/regenerate_thumbnails_in_content_import', '__return_false' );

function spiral_lite_one_page_import_files(){
  return apply_filters(
    'spiral_lite_one_page_demo_site', array(
    array(
        'import_file_name' => esc_html__('Spiral Lite One Page','spiral-lite-one-page'),
        'import_file_url'=> esc_url('https://pixelonetry.com/demo-data/spiral-lite-one-page/spiral-lite-one-page.xml'),
        'import_customizer_file_url'=> esc_url('https://pixelonetry.com/demo-data/spiral-lite-one-page/spiral-lite-one-page.dat'),
        'import_widget_file_url'=> esc_url('https://pixelonetry.com/demo-data/spiral-lite-one-page/spiral-lite-one-page.wie'), 
       /* 'import_file_url' => esc_url( plugin_dir_url( __FILE__ ) . 'demo-data/spiral-lite-one-page.xml' ),
        'import_customizer_file_url' => esc_url( plugin_dir_url( __FILE__ ) . 'demo-data/spiral-lite-one-page.dat' ),
        'import_widget_file_url' => esc_url( plugin_dir_url( __FILE__ ) . 'demo-data/spiral-lite-one-page.wie' ),
        */
        'preview_url'=> esc_url('https://demo.pixelonetry.com/spirallite/'),
        'import_notice' => __( 'Before importing the demo data, Install & Activate the recommended plugins.', 'spiral-lite-one-page' ),
       )
     )
  );
}
add_filter( 'pt-ocdi/import_files', 'spiral_lite_one_page_import_files');

/**
 * OCDI after import.
 *
 * @since 1.0.0
 */
function spiral_lite_one_page_after_import(){

  // Assign front page and posts page (blog page).
  $front_page_id = null;
  $blog_page_id  = null;

  $front_page = get_page_by_title( 'home' );

  if ( $front_page ) {
    if ( is_array( $front_page ) ){
      $first_page = array_shift( $front_page );
      $front_page_id = $first_page->ID;
    } else {
      $front_page_id = $front_page->ID;
    }
  }

  $blog_page = get_page_by_title( 'blog' );

  if ( $blog_page ) {
    if ( is_array( $blog_page ) ) {
      $first_page = array_shift( $blog_page );
      $blog_page_id = $first_page->ID;
    } else {
      $blog_page_id = $blog_page->ID;
    }
  }

  if ( $front_page_id && $blog_page_id ) {
    update_option( 'show_on_front', 'page' );
    update_option( 'page_on_front', $front_page_id );
    update_option( 'page_for_posts', $blog_page_id );
  }

  // Assign navigation menu locations.
  $menu_location_details = array(
    'garden-elementor-above-menu'    => 'frontpage',
    'garden-elementor-main-menu'     => 'frontpage',
    'garden-elementor-footer-menu'   => 'footer',
    );

  if ( ! empty( $menu_location_details ) ){
    $navigation_settings = array();
    $current_navigation_menus = wp_get_nav_menus();
    if ( ! empty( $current_navigation_menus ) && ! is_wp_error( $current_navigation_menus ) ) {
      foreach ( $current_navigation_menus as $menu ) {
        foreach ( $menu_location_details as $location => $menu_slug ) {
          if ( $menu->slug === $menu_slug ) {
            $navigation_settings[ $location ] = $menu->term_id;
          }
        }
      }
    }
    set_theme_mod( 'nav_menu_locations', $navigation_settings );
  }
}

add_action( 'pt-ocdi/after_import', 'spiral_lite_one_page_after_import' );