<?php get_header(); ?>

<section class="hero">
  <div class="hero-bg"></div>
  <div class="hero-inner">
    <div class="hero-copy">
      <div class="eyebrow"><?php echo bewell_v2_text('hero_eyebrow', 'Advanced Aesthetic Medicine & Skincare'); ?></div>
      <h1><?php echo nl2br(esc_html(get_theme_mod('bewell_hero_title', "TIMELESS\nBEAUTY IN MEDICAL\nHANDS"))); ?></h1>
      <p><?php echo bewell_v2_text('hero_text', 'Exclusive treatments performed by expert physicians to rejuvenate, revitalise and enhance your natural beauty'); ?></p>
      <div class="hero-actions">
        <a class="btn btn-primary" href="#contact">Book Now</a>
        <a class="btn btn-secondary" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>">Treatments</a>
      </div>
    </div>
    <div class="hero-logo-wrap">
      <div class="hero-logo-card">
        <img src="https://static.wixstatic.com/media/9ab635_b8e37fac75eb420896a2844217d43fce~mv2.png/v1/fill/w_980%2Ch_653%2Cal_c%2Cq_90%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Be%20Well%20Clinic_edited.png" alt="Be Well Clinic Group logo">
      </div>
    </div>
  </div>
</section>

<section id="treatments" class="section">
  <?php $homepage_treatments = bewell_get_treatments(6); ?>
  <div class="container grid-2">
    <div class="card card-pad">
      <div class="kicker">Treatments</div>
      <h2 class="h2">Safety, Science &amp; Artistry in every treatment</h2>
      <p class="lead">It is a pleasure to welcome you to Be Well Clinic Group, a space created to care for, enhance and balance the beauty of each person from a medical and human approach.</p>
      <p class="lead">Our goal is for each patient to feel heard, understood, and supported at all times. We offer personalized treatments that respect naturalness and enhance self-confidence. For us, aesthetic medicine is an art form where science meets art. We here to help you discover your best self, with safety, professionalism, and a personal touch.</p>
      <div class="pill-grid">
        <?php if ($homepage_treatments->have_posts()) : while ($homepage_treatments->have_posts()) : $homepage_treatments->the_post(); ?>
          <div class="pill"><?php the_title(); ?></div>
        <?php endwhile; wp_reset_postdata(); else : ?>
          <div class="pill">Aesthetics</div>
          <div class="pill">Advanced Skincare Treatments</div>
          <div class="pill">Hair Restoration &amp; Surgery</div>
          <div class="pill">Medicine</div>
          <div class="pill">Physiotherapy</div>
          <div class="pill">Nutrition Unit</div>
        <?php endif; ?>
      </div>
      <div style="margin-top:22px;"><a class="btn btn-primary" href="<?php echo esc_url(get_post_type_archive_link('treatment')); ?>">View all treatments</a></div>
    </div>
    <div class="image-stack">
      <div class="image-card"><img src="https://static.wixstatic.com/media/9ab635_3cffb7bdda6643dfbb7f847877c10c69~mv2.jpg/v1/fill/w_980%2Ch_1150%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Be%20Well%20Treatment.jpg" alt="Treatment"></div>
      <div class="image-card offset"><img src="https://static.wixstatic.com/media/11062b_23f82671460e48c49f047a7b9ce8e3bd~mv2.jpg/v1/fill/w_980%2Ch_653%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Closed%20Eyes.jpg" alt="Closed eyes"></div>
    </div>
  </div>
</section>

<section id="aesthetics" class="section section-dark">
  <div class="container grid-2">
    <div class="card card-dark card-pad">
      <div class="kicker">Aesthetics</div>
      <p class="lead">Individual aesthetic treatment is a medical or cosmetic procedure designed in a personalized way to respond to the specific needs, characteristics and objectives of each patient.</p>
      <h2 class="h2">At BeWell Clinic Group,<br>We believe in Timeless Beauty</h2>
      <div class="pill-grid" style="grid-template-columns:1fr;">
        <div class="pill">Botuliniumtoxin</div>
        <div class="pill">Dermal Fillers</div>
        <div class="pill">Exosomes &amp; Collagen Stimulation</div>
      </div>
    </div>
    <div class="image-card"><img src="https://static.wixstatic.com/media/11062b_23f82671460e48c49f047a7b9ce8e3bd~mv2.jpg/v1/fill/w_980%2Ch_653%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Closed%20Eyes.jpg" alt="Aesthetics"></div>
  </div>
</section>

<section class="section section-cream">
  <div class="container grid-2 reverse">
    <div class="image-card"><img src="https://static.wixstatic.com/media/11062b_3fb7f73ade6244bba960195bd61ed091~mv2.jpg/v1/fill/w_980%2Ch_1301%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Man%20In%20White%20Shirt.jpg" alt="Hair restoration"></div>
    <div class="card card-pad">
      <div class="kicker">Hair Restoration</div>
      <p class="lead">Platelet-rich plasma (PRP) treatment is a regenerative aesthetic medicine technique that uses the patient's own plasma to stimulate cell renewal, improve skin quality, and promote the natural production of collagen and elastin which stimulates hair growth</p>
      <div class="pill-grid" style="grid-template-columns:1fr;">
        <div class="pill">Hair Platelet-Rich Plasma (PRP)</div>
        <div class="pill">Strengthen Hair Follicles</div>
        <div class="pill">Restore Thickness</div>
        <div class="pill">Stimulate Hair Growth Naturally</div>
      </div>
    </div>
  </div>
</section>

<section id="about" class="section" style="background:#fff;">
  <div class="container">
    <div class="section-title">
      <div class="eyebrow" style="color:#8b6b3f">Clinic Team</div>
      <h2>About Us</h2>
    </div>
    <div class="team-grid">
      <?php
      $team_query = bewell_get_team_members();
      if ($team_query->have_posts()) :
        while ($team_query->have_posts()) : $team_query->the_post();
          $role = get_post_meta(get_the_ID(), '_bewell_team_role', true);
          $description = get_the_content();
      ?>
        <article class="card team-card">
          <?php $image_url = get_post_meta(get_the_ID(), '_bewell_team_image_url', true); ?>
          <?php if (has_post_thumbnail()) : ?>
            <?php the_post_thumbnail('large', array('alt' => get_the_title())); ?>
          <?php elseif (!empty($image_url)) : ?>
            <img src="<?php echo esc_url($image_url); ?>" alt="<?php echo esc_attr(get_the_title()); ?>">
          <?php else : ?>
            <div class="team-image-placeholder"></div>
          <?php endif; ?>
          <div class="team-content">
            <h3><?php the_title(); ?></h3>
            <?php if (!empty($role)) : ?>
              <div class="badge"><?php echo esc_html($role); ?></div>
            <?php endif; ?>
            <?php if (!empty($description)) : ?>
              <div class="lead"><?php echo wp_kses_post(wpautop($description)); ?></div>
            <?php endif; ?>
          </div>
        </article>
      <?php
        endwhile;
        wp_reset_postdata();
      else :
      ?>
        <article class="card team-card">
          <img src="https://static.wixstatic.com/media/9ab635_b43751f636f347acbe1fcd59f3dde9d7~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Dr%20Marieta%20Piqueras.jpg" alt="Dra. Marieta Piqueras">
          <div class="team-content">
            <h3>Dra. Marieta Piqueras</h3>
            <div class="badge">General Practitioner</div>
            <div class="lead">Specialises in Hair Restoration, Psychiatry &amp; Aesthetic Medicine</div>
          </div>
        </article>
        <article class="card team-card">
          <img src="https://static.wixstatic.com/media/9ab635_5ca7bd6bc914491d9252d8575a125ef6~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Daniel%20Dickmanns.jpg" alt="Daniel Fdez Dickmanns">
          <div class="team-content">
            <h3>Daniel Fdez Dickmanns</h3>
            <div class="badge">Physiotherapist</div>
            <div class="lead">Movement restored: guiding you to recovery</div>
          </div>
        </article>
        <article class="card team-card">
          <img src="https://static.wixstatic.com/media/9ab635_243ee8e04a2c4e42ab74ae03251915e6~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Kellie%20Smith.jpg" alt="Kellie Smith">
          <div class="team-content">
            <h3>Kellie Smith</h3>
            <div class="badge">Cosmetologist</div>
            <div class="lead">Advanced Aesthetic Consultant &amp; Skincare Professional</div>
          </div>
        </article>
      <?php endif; ?>
    </div>
  </div>
</section>

<section class="section section-dark">
  <div class="container">
    <div class="section-title">
      <div class="eyebrow">Services</div>
      <h2>Be Well Clinic Group Services</h2>
    </div>
    <div class="services-banner">
      <img src="https://static.wixstatic.com/media/9ab635_0f1e7f8035ae4c098422ceb6788eb1f7~mv2.jpg/v1/fill/w_980%2Ch_1470%2Cal_c%2Cq_85%2Cusm_0.66_1.00_0.01%2Cenc_avif%2Cquality_auto/Treatments.jpg" alt="Services banner">
    </div>
  </div>
</section>

<section id="contact" class="section">
  <div class="container contact-grid">
    <div class="card card-pad">
      <div class="kicker">Contact Us</div>
      <h2 class="h2">Visit or message the clinic</h2>
      <div class="info-block">
        <div class="info-label">Our Address :</div>
        <div><?php echo bewell_v2_text('address', "Calle Maestro Torralba 29,\nLa Zenia, Orihuela Costa, 03189"); ?></div>
      </div>
      <div class="info-block">
        <div class="info-label">Call or WhatApp</div>
        <div><?php echo bewell_v2_text('phone', '+34 623 72 39 77'); ?></div>
      </div>
      <div class="info-block">
        <div class="info-label">Opening Hours</div>
        <div><?php echo bewell_v2_text('hours', "Mon to Fri: 10am to 3pm\nSaturday & Sunday: Closed"); ?></div>
      </div>
      <div class="info-block">
        <div class="info-label">Follow Us</div>
        <div class="social-pills"><span>INSTAGRAM</span><span>FACEBOOK</span><span>X</span></div>
      </div>
    </div>
    <div class="card card-pad">
      <div class="kicker">Leave your message here</div>
      <form>
        <div class="form-grid">
          <label><div class="info-label">First name*</div><input type="text"></label>
          <label><div class="info-label">Last name*</div><input type="text"></label>
          <label class="full"><div class="info-label">Email*</div><input type="email"></label>
          <label class="full"><div class="info-label">Message</div><textarea></textarea></label>
        </div>
        <button type="button" class="btn submit-btn">Submit</button>
      </form>
    </div>
  </div>
</section>

<?php get_footer(); ?>
