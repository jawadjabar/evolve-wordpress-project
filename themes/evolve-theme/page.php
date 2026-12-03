<?php
/**
 * Default page template (Cart, Checkout, My Account and any other page).
 */
get_header();
?>

<?php while ( have_posts() ) : the_post(); ?>
  <div class="inner-banner" style="background-image: url('https://images.unsplash.com/photo-1506126613408-eca07ce68773?w=1800&amp;q=80');">
    <h1><?php the_title(); ?></h1>
  </div>

  <div class="container evolve-wc">
    <?php the_content(); ?>
  </div>
<?php endwhile; ?>

<?php get_footer(); ?>