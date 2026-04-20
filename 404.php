<?php get_header(); ?>

<main id="main" role="main">
  <section class="section-dark" style="min-height:60vh;display:flex;align-items:center;justify-content:center;text-align:center;position:relative;overflow:hidden;">
    <div class="mcmo-orb mcmo-orb-gold" style="width:400px;height:400px;top:-100px;left:-100px;"></div>
    <div class="mcmo-container" style="position:relative;z-index:1;">
      <p class="mcmo-overline">404 Error</p>
      <h1 style="color:#fff;margin-bottom:20px;">Page Not Found</h1>
      <div class="mcmo-divider"></div>
      <p style="color:rgba(255,255,255,0.65);max-width:480px;margin:0 auto 40px;">
        This page doesn&rsquo;t exist or has been moved. Let&rsquo;s get you back on track.
      </p>
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="btn-red">
        Back to Home <span class="btn-arrow">&#8594;</span>
      </a>
    </div>
  </section>
</main>

<?php get_footer(); ?>
