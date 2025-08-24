<?php get_header(); ?>
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article <?php post_class(); ?>>
      <h1><?php the_title(); ?></h1>
      <div class="entry-meta"><?php echo get_the_date(); ?></div>
      <?php if ( has_post_thumbnail() ) the_post_thumbnail('large'); ?>
      <div class="entry-content"><?php the_content(); ?></div>
    </article>
  <?php endwhile; endif; ?>
<?php get_footer(); ?>
