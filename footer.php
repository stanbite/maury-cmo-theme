<?php
$footer_cols = [
    'footer_1' => 'Quick Links',
    'footer_2' => 'Services',
    'footer_3' => 'Connect',
    'footer_4' => 'Legal',
];
?>

<!-- Trusted-by scrolling bar -->
<div class="mcmo-trust-bar" aria-label="Trusted by">
  <div class="mcmo-trust-track">
    <span>Cisco</span><span>Accenture</span><span>Deloitte</span>
    <span>Stanford</span><span>Kaiser Permanente</span><span>LexisNexis</span>
    <span>Biogen</span><span>Danaher</span><span>Forbes</span>
    <span>PGA</span><span>LinkedIn Learning</span>
    <!-- Duplicate for seamless loop -->
    <span>Cisco</span><span>Accenture</span><span>Deloitte</span>
    <span>Stanford</span><span>Kaiser Permanente</span><span>LexisNexis</span>
    <span>Biogen</span><span>Danaher</span><span>Forbes</span>
    <span>PGA</span><span>LinkedIn Learning</span>
  </div>
</div>

<footer class="mcmo-footer" role="contentinfo">

  <div class="mcmo-footer-grid">
    <?php foreach ( $footer_cols as $location => $title ) : ?>
    <div class="mcmo-footer-col">
      <p class="mcmo-footer-col-title"><?php echo esc_html( $title ); ?></p>
      <?php
      if ( has_nav_menu( $location ) ) :
        wp_nav_menu( [
          'theme_location' => $location,
          'container'      => false,
          'menu_class'     => '',
          'fallback_cb'    => false,
          'depth'          => 1,
          'items_wrap'     => '<ul>%3$s</ul>',
        ] );
      else :
        mcmo_footer_fallback( $location );
      endif;
      ?>
    </div>
    <?php endforeach; ?>
  </div>

  <div class="mcmo-footer-bar">
    <p class="mcmo-footer-bar-copy">
      &copy; <?php echo esc_html( date( 'Y' ) ); ?> Rip Media Group. Hollywood, CA.
    </p>
    <p class="mcmo-footer-bar-tagline">
      <em>You&rsquo;re not losing to competitors. You&rsquo;re losing to confusion.</em>
    </p>
  </div>

</footer>

<?php wp_footer(); ?>
</body>
</html>
