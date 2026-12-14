<?php
/**
 * Site logo component.
 *
 */

$logo_url  = get_template_directory_uri() . '/assets/images/logo.svg';
?>
  <a class="site-branding__link" href="<?php echo esc_url( home_url( '/' ) ); ?>" rel="home">
    <img
      class="site-logo"
      src="<?php echo esc_url( $logo_url ); ?>"
      alt=""
      width="49"
      height="49"
    >
    <span class="site-branding__text"><?php esc_html_e( 'Graz, city of noises', 'textdomaintomodify' ); ?></span>
  </a>
