<?php get_header(); ?>
<div class="inner-page-shell">
  <div class="inner-page-container">
    <?php if (have_posts()) : while (have_posts()) : the_post(); ?>
      <article <?php post_class(); ?>>
        <?php the_content(); ?>
      </article>
    <?php endwhile; else : ?>
      <div class="panel"><p>No content found.</p></div>
    <?php endif; ?>
  </div>
</div>
<?php get_footer(); ?>
