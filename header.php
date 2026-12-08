<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>
<header class="navbar navbar-expand-lg border-bottom bg-body">
  <div class="container">
    <a class="navbar-brand fw-bold" href="<?php echo esc_url( home_url( '/' ) ); ?>">
      <span><?php bloginfo( 'name' ); ?></span>
    </a>
    <nav aria-label="Primary Navigation">
      <?php
      wp_nav_menu( array(
          'theme_location' => 'primary',
          'container'      => false,
          'menu_class'     => 'navbar-nav ms-auto',
          'walker'         => new Boodoo_Nav_Walker(),
          'fallback_cb'    => false,
      ) );
      ?>
    </nav>
  </div>
</header>
