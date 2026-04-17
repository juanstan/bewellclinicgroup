<?php if (!defined('ABSPATH')) exit; get_header(); ?>
<section class="archive-hero">
  <div class="archive-hero-inner">
    <div class="eyebrow">Signature Treatments</div>
    <h1>Treatments</h1>
    <p>Discover a curated menu of aesthetic, skin rejuvenation and wellness treatments, with each service editable from WordPress admin.</p>
    <div class="hero-actions">
      <a class="btn btn-primary" href="<?php echo esc_url(home_url('/#contact')); ?>">Book a Treatment</a>
      <a class="btn btn-secondary" href="<?php echo esc_url(home_url('/contact')); ?>">Contact Us</a>
    </div>
  </div>
</section>
<section class="section section-cream">
  <div class="container">
    <div class="breadcrumb-row"><a href="<?php echo esc_url(home_url('/')); ?>">Home</a><span>/</span><span>Services</span></div>
    <div class="section-title treatments-title-left">
      <div class="eyebrow" style="color:#8b6b3f">Book a Treatment</div>
      <h2>Service Information</h2>
    </div>
    <div class="treatment-filters" aria-label="Treatment filters">
      <button class="filter-chip is-active" data-filter="all">All Services</button>
      <button class="filter-chip" data-filter="Skin Rejuvenation">Skin Rejuvenation</button>
      <button class="filter-chip" data-filter="Aesthetics">Aesthetics</button>
      <button class="filter-chip" data-filter="Wellness">Wellness</button>
    </div>
    <?php $treatments = bewell_get_treatments(-1); ?>
    <?php if ($treatments->have_posts()) : ?>
      <div class="service-grid">
        <?php while ($treatments->have_posts()) : $treatments->the_post();
          $tagline = get_post_meta(get_the_ID(), '_bewell_treatment_tagline', true) ?: 'All Services';
          $button = get_post_meta(get_the_ID(), '_bewell_treatment_button', true) ?: 'Book Now';
          $duration = get_post_meta(get_the_ID(), '_bewell_treatment_duration', true) ?: '1 hr';
          $price = get_post_meta(get_the_ID(), '_bewell_treatment_price', true) ?: '50 €';
        ?>
          <article class="service-card card" data-category="<?php echo esc_attr($tagline); ?>">
            <div class="service-card-body">
              <div class="service-category"><?php echo esc_html($tagline); ?></div>
              <h3><?php the_title(); ?></h3>
              <div class="service-readmore"><a href="<?php the_permalink(); ?>">Read More</a></div>
              <div class="service-divider"></div>
              <div class="service-meta"><?php echo esc_html($duration); ?></div>
              <div class="service-meta service-price"><?php echo esc_html($price); ?></div>
              <a class="btn service-book-btn" href="<?php echo esc_url(home_url('/#contact')); ?>"><?php echo esc_html($button); ?></a>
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
