<?php get_header(); ?>
<main class="container py-5">
  <?php while ( have_posts() ) : the_post(); ?>
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <h1 class="display-5 fw-bold mb-3"><?php the_title(); ?></h1>
      <div class="mb-4">
        <p class="text-muted"><?php echo esc_html( get_the_date() ); ?></p>
      </div>
      <div><?php the_content(); ?></div>
    </article>
  <?php endwhile; ?>
</main>
<?php get_footer(); ?>
