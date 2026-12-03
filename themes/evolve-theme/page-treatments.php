<?php
/**
 * Treatments page (loads automatically for the page with slug "treatments").
 * The 8 treatment cards come from inc/data.php.
 */
require_once get_template_directory() . '/inc/data.php';
get_header();
$contact_url = esc_url( home_url( '/contact/' ) );
?>
<main id="main">

  <div class="inner-banner" style="background-image: url('https://images.unsplash.com/photo-1570172619644-dfd03ed5d881?w=1800&amp;q=80');">
    <h1>Our Treatment Rituals</h1>
  </div>
  <p class="inner-sub">Bespoke organic facials and therapeutic wellness treatments. Each session includes an in-depth skin consultation and post-treatment barrier protection.</p>

  <div class="container">
    <div class="menu-grid" id="fullTreatmentsGrid">
      <?php foreach ( evolve_get_treatments() as $t ) : ?>
        <article class="menu-card">
          <img src="<?php echo esc_url( $t['image'] ); ?>" alt="<?php echo esc_attr( $t['name'] ); ?>" loading="lazy" />
          <div class="menu-card-body">
            <h2><?php echo esc_html( $t['name'] ); ?></h2>
            <div class="menu-sub"><?php echo esc_html( $t['meta'] ); ?></div>
            <p><strong>Suitable For:</strong> <?php echo esc_html( $t['suitable'] ); ?></p>
            <p><?php echo esc_html( $t['desc'] ); ?></p>
            <div class="menu-benefits"><strong>Key Benefits:</strong> <?php echo esc_html( $t['benefits'] ); ?></div>
            <a href="<?php echo $contact_url; ?>" class="btn btn--brand" style="margin-top:auto;">Book Treatment</a>
          </div>
        </article>
      <?php endforeach; ?>
    </div>
  </div>

</main>
<?php get_footer(); ?>