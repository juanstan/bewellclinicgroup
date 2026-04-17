<?php if (!defined('ABSPATH')) exit; get_header(); ?>
<section class="archive-hero">
  <div class="archive-hero-inner">
    <div class="eyebrow">Be Well Clinic Group</div>
    <h1>Treatments</h1>
    <p>Explore the clinic treatments in a dedicated page more in line with the original Wix site structure. Each treatment can be edited from WordPress admin and new ones can be added at any time.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="<?php echo esc_url(home_url('/#contact')); ?>">Book Now</a>
      <a class="btn btn-secondary" href="<?php echo esc_url(home_url('/#about')); ?>">Meet the Team</a>
    </div>
  </div>
</section>
<section class="section">
  <div class="container">
    <div class="section-title">
      <div class="eyebrow" style="color:#8b6b3f">Editable from WordPress</div>
      <h2>Clinic Treatments</h2>
    </div>
    <?php $treatments = bewell_get_treatments(-1); ?>
    <?php if ($treatments->have_posts()) : ?>
      <div class="treatments-list">
        <?php while ($treatments->have_posts()) : $treatments->the_post();
          $tagline = get_post_meta(get_the_ID(), '_bewell_treatment_tagline', true);
          $button = get_post_meta(get_the_ID(), '_bewell_treatment_button', true) ?: 'Book consultation';
          $fallback = get_post_meta(get_the_ID(), '_bewell_treatment_image_url', true);
        ?>
          <article class="treatment-row">
            <div class="card treatment-copy">
              <?php if ($tagline) : ?><div class="small-kicker"><?php echo esc_html($tagline); ?></div><?php endif; ?>
              <h2><?php the_title(); ?></h2>
              <div class="lead"><?php echo wp_kses_post(wpautop(get_the_content())); ?></div>
              <div class="treatment-actions">
                <a class="btn" href="<?php echo esc_url(home_url('/#contact')); ?>"><?php echo esc_html($button); ?></a>
              </div>
            </div>
            <div class="treatment-media">
              <?php if (has_post_thumbnail()) : ?>
                <?php the_post_thumbnail('large', array('alt' => get_the_title())); ?>
              <?php elseif (!empty($fallback)) : ?>
                <img src="<?php echo esc_url($fallback); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
              <?php else : ?>
                <div class="treatment-placeholder"></div>
              <?php endif; ?>
            </div>
          </article>
        <?php endwhile; wp_reset_postdata(); ?>
      </div>
    <?php else : ?>
      <div class="empty-state">
        <h3>No treatments added yet</h3>
        <p>Add treatments in WordPress admin and they will appear here automatically.</p>
      </div>
    <?php endif; ?>
  </div>
</section>
<?php get_footer(); ?>
