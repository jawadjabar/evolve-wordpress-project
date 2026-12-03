<!DOCTYPE html>
<html <?php language_attributes(); ?>>
<head>
  <meta charset="<?php bloginfo( 'charset' ); ?>" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <link rel="preconnect" href="https://fonts.googleapis.com" />
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
  <?php wp_head(); ?>
</head>
<body <?php body_class(); ?>>
<?php wp_body_open(); ?>

  <!-- Announcement Bar (ACF will make this editable in the ACF step) -->
  <div class="announcement-bar">
    <span>Welcome to Evolve. Book your bespoke organic facial online and receive a complimentary skin assessment.</span>
    <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Book Treatment</a>
  </div>

  <!-- Crisp White Header -->
  <header class="site-header">
    <div class="container header-inner">
      <a href="<?php echo esc_url( home_url( '/' ) ); ?>" class="logo-link" aria-label="Evolve Health &amp; Beauty home">
        <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/logo.jpg' ); ?>" alt="Evolve Health &amp; Beauty" class="logo-lockup" />
      </a>

      <nav aria-label="Primary navigation">
        <?php
        wp_nav_menu( [
            'theme_location' => 'primary',
            'container'      => false,
            'menu_class'     => 'nav-list',
            'link_class'     => 'nav-link',
            'fallback_cb'    => false,
        ] );
        ?>
      </nav>

      <button class="menu-toggle" id="menuToggle" aria-label="Open menu" aria-expanded="false">
        <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
          <line x1="3" y1="7" x2="21" y2="7" />
          <line x1="3" y1="12" x2="21" y2="12" />
          <line x1="3" y1="17" x2="21" y2="17" />
        </svg>
      </button>
    </div>
  </header>

  <nav class="mobile-nav" id="mobileNav" aria-hidden="true" aria-label="Mobile navigation">
    <?php
    wp_nav_menu( [
        'theme_location' => 'primary',
        'container'      => false,
        'menu_class'     => '',
        'menu_id'        => 'mobile-menu',
        'link_class'     => 'mobile-link',
        'fallback_cb'    => false,
    ] );
    ?>
  </nav>

  <main>