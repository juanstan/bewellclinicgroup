<?php if (!defined('ABSPATH')) exit; get_header(); ?>
<?php $tagline = get_post_meta(get_the_ID(), '_bewell_treatment_tagline', true) ?: 'Treatment'; ?>
<?php $duration = get_post_meta(get_the_ID(), '_bewell_treatment_duration', true) ?: '1 hr'; ?>
<?php $price = get_post_meta(get_the_ID(), '_bewell_treatment_price', true) ?: '50 €'; ?>
<section class="archive-hero">
  <div class="archive-hero-inner">
    <div class="eyebrow"><?php echo esc_html($tagline); ?></div>
    <h1><?php the_title(); ?></h1>
    <p><?php echo esc_html(get_the_excerpt() ?: wp_trim_words(strip_tags(get_the_content()), 28)); ?></p>
  </div>
</section>
<section class="section">
  <div class="container grid-2">
    <div class="card card-pad">
      <div class="service-inline-meta"><span><?php echo esc_html($duration); ?></span><span><?php echo esc_html($price); ?></span></div>
      <div class="lead"><?php the_content(); ?></div>
      <div style="margin-top:22px"><a class="btn btn-primary" href="<?php echo esc_url(home_url('/#contact')); ?>">Book Now</a></div>
    </div>
    <div class="treatment-media">
      <?php $fallback = get_post_meta(get_the_ID(), '_bewell_treatment_image_url', true); ?>
      <?php if (has_post_thumbnail()) : ?>
        <?php the_post_thumbnail('large', array('alt' => get_the_title())); ?>
      <?php elseif (!empty($fallback)) : ?>
        <img src="<?php echo esc_url($fallback); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
      <?php else : ?>
        <div class="treatment-placeholder"></div>
      <?php endif; ?>
    </div>
  </div>
</section>
<?php get_footer(); ?>
