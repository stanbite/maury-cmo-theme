<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

<nav class="mcmo-nav" role="navigation" aria-label="Main navigation">
  <div class="mcmo-nav-inner">

    <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="mcmo-nav-logo">
      <?php
      if ( has_custom_logo() ) :
        the_custom_logo();
      else :
      ?>
        Maury <span>CMO</span>
      <?php endif; ?>
    </a>

    <div class="mcmo-nav-right">

      <button class="mcmo-hamburger" id="mcmoBurger" aria-label="Toggle menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>

      <?php
      if ( has_nav_menu( 'primary' ) ) :
        wp_nav_menu( [
          'theme_location' => 'primary',
          'menu_class'     => 'mcmo-nav-ul',
          'menu_id'        => 'mcmoUl',
          'container'      => false,
          'walker'         => new MCMO_Nav_Walker(),
          'fallback_cb'    => false,
          'items_wrap'     => '<ul id="%1$s" class="%2$s">%3$s</ul>',
        ] );
      else :
        mcmo_fallback_nav();
      endif;
      ?>

      <!-- FREE DIAGNOSIS — always hardcoded, never inside wp_nav_menu -->
      <a href="<?php echo esc_url( home_url( '/audit/' ) ); ?>" class="mcmo-nav-cta">
        Free Diagnosis
      </a>

    </div>
  </div>
</nav>

<!-- Offset for fixed nav -->
<div style="height:68px;" aria-hidden="true"></div>
