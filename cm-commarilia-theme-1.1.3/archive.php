<?php get_header(); ?>
  <h1><?php the_archive_title(); ?></h1>
  <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
    <article class="post-card">
      <a href="<?php the_permalink(); ?>"><?php the_title(); ?></a>
    </article>
  <?php endwhile; the_posts_pagination(); else: ?>
    <p>Nenhum conteúdo encontrado.</p>
  <?php endif; ?>
<?php get_footer(); ?>
