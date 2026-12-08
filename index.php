<?php get_header(); ?>
<main class="container py-5">
  <div class="row g-4">
    <?php if ( have_posts() ) : while ( have_posts() ) : the_post(); ?>
      <article id="post-<?php the_ID(); ?>" <?php post_class( 'col-md-6' ); ?>>
        <div class="card h-100">
          <div class="card-body">
            <h2 class="h4 card-title">
              <a href="<?php the_permalink(); ?>"><span><?php the_title(); ?></span></a>
            </h2>
            <p class="card-text text-muted"><?php echo esc_html( get_the_excerpt() ); ?></p>
          </div>
        </div>
      </article>
    <?php endwhile; else : ?>
      <div class="col-12">
        <p class="text-muted">No posts found.</p>
      </div>
    <?php endif; ?>
  </div>
</main>
<?php get_footer(); ?>
