<?php
/**
 * Template Name: Elementor Full Width
 * Template Post Type: page
 */
get_header(); ?>

<main id="main" role="main">
  <?php while ( have_posts() ) : the_post(); ?>
    <?php the_content(); ?>
  <?php endwhile; ?>
</main>

<?php get_footer(); ?>
