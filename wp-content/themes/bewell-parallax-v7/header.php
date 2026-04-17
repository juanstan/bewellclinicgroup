<?php if (!defined('ABSPATH')) exit; ?>
<!doctype html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo('charset'); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="site-header">
  <div class="header-shell">
    <a href="<?php echo esc_url(home_url('/')); ?>" class="site-brand"><?php bloginfo('name'); ?></a>
    <button class="nav-toggle" aria-expanded="false" aria-controls="site-nav">Menu</button>
    <nav id="site-nav" class="site-nav">
      <?php
      wp_nav_menu(array(
        'theme_location' => 'primary',
        'container' => false,
        'fallback_cb' => function() {
          echo '<ul>';
          echo '<li><a href="#about">About Us</a></li>';
          echo '<li><a href="#aesthetics">Aesthetics</a></li>';
          echo '<li><a href="#contact">Contact Us</a></li>';
          echo '</ul>';
        }
      ));
      ?>
    </nav>
  </div>
</header>
