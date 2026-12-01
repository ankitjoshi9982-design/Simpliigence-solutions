<?php defined( 'ABSPATH' ) || exit; get_header(); ?>
<?php if ( simpliigence_is_elementor_page() ) : while ( have_posts() ) : the_post(); the_content(); endwhile; else : ?>
<?php while ( have_posts() ) : the_post(); ?>
<section class="page-hero">
  <div class="wrap legal">
    <h1 class="display" style="font-size:clamp(2.25rem,4vw + .5rem,3.5rem)"><?php the_title(); ?></h1>
    <?php if ( '' !== trim( get_the_content() ) ) : ?>
    <div class="prose entry-content" style="margin-top:28px"><?php the_content(); ?></div>
    <?php endif; ?>
  </div>
</section>
<?php endwhile; ?>
<?php endif; ?>
<?php get_footer();
