
  </div><!-- #content -->

  <footer id="colophon" class="site-footer">
    <div class="footer-content container-lg">
      <div class="footer-logo">
        <?php
        $logo_path = get_template_directory() . '/assets/images/logo.svg';
        if ( file_exists( $logo_path ) ) :
          ?>
          <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.svg' ); ?>" alt="">
        <?php endif; ?>
        <span class="site-branding__text"><?php esc_html_e( 'Graz, city of noises', 'textdomaintomodify' ); ?></span>
      </div>
      <div class="footer-meta">
        <?php
        wp_nav_menu(
          array(
            'theme_location'  => 'menu-footer',
            'menu_id'         => 'menu-footer',
            'container_class' => 'menu-footer-container',
          )
        );
        ?>
        <div class="footer-text">
          <p> &copy; Sonja Göbl</p>
        </div>
      </div>
    </div>
  </footer><!-- #colophon -->
</div><!-- #page -->

<?php wp_footer(); ?>

</body>
</html>
