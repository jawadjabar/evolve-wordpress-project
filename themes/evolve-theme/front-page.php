<?php
/**
 * Home page (used automatically when Settings → Reading → static page = Home).
 */
get_header();

// Existing page links
$treatments_url = esc_url( home_url( '/treatments/' ) );
$contact_url    = esc_url( home_url( '/contact/' ) );
$about_url      = esc_url( home_url( '/about/' ) );

// Hero ACF fields
$hero_image       = get_field('hero_bg_image');
$hero_tag         = get_field('hero_tag');
$hero_heading     = get_field('hero_heading');
$hero_description = get_field('hero_description');

$hero_primary_text = get_field('hero_primary_text');
$hero_primary_link = get_field('hero_primary_link');

$hero_secondary_text = get_field('hero_secondary_text');
$hero_secondary_link = get_field('hero_secondary_link');



// Default image if no image is selected
$hero_image_url = !empty($hero_image['url'])
    ? $hero_image['url']
    : 'https://images.unsplash.com/photo-1600334089648-b0d9d3028eb2?w=2000&q=80';

$hero_image_alt = !empty($hero_image['alt'])
    ? $hero_image['alt']
    : 'Evolve Health and Beauty Perth Studio';
?>

 <div class="hero">

    <img
        src="<?php echo esc_url($hero_image_url); ?>"
        alt="<?php echo esc_attr($hero_image_alt); ?>"
        class="hero-bg"
    />

    <div class="container hero-inner">

        <span class="hero-tag">
            <?php echo esc_html($hero_tag); ?>
        </span>

        <h1>
            <?php echo esc_html($hero_heading); ?>
        </h1>

        <p class="hero-sub">
            <?php echo esc_html($hero_description); ?>
        </p>

        <div class="hero-actions">

            <a
                href="<?php echo esc_url($hero_primary_link); ?>"
                class="btn btn--brand"
            >
                <?php echo esc_html($hero_primary_text); ?>
            </a>

            <a
                href="<?php echo esc_url($hero_secondary_link); ?>"
                class="btn btn--outline-light"
            >
                <?php echo esc_html($hero_secondary_text); ?>
            </a>

        </div>

    </div>

</div>
<?php
// Brand Introduction ACF Fields

$brand_image_url = get_field('brand_image_url');

$brand_tag = get_field('brand_tag');

$brand_heading = get_field('brand_heading');

$brand_description = get_field('brand_description');
?>
<!-- Brand Introduction -->

<div class="section">
    <div class="container split-2">

        <div class="split-media">
            <img
                src="<?php echo esc_url($brand_image_url); ?>"
                alt="<?php echo esc_attr($brand_tag); ?>"
                loading="lazy"
            />
        </div>

        <div>

            <span class="eyebrow">
                <?php echo esc_html($brand_tag); ?>
            </span>

            <h2 style="font-size: clamp(2rem, 3.4vw, 2.8rem); margin: 0.6rem 0 1.2rem;">
                <?php echo esc_html($brand_heading); ?>
            </h2>

            <div style="color: var(--muted);">
                <?php echo wp_kses_post($brand_description); ?>
            </div>

        </div>

    </div>
</div>

<?php
// Core Pillars ACF Fields

$pillar_1_title = get_field('pillar_1_title');
$pillar_1_description = get_field('pillar_1_description');

$pillar_2_title = get_field('pillar_2_title');
$pillar_2_description = get_field('pillar_2_description');

$pillar_3_title = get_field('pillar_3_title');
$pillar_3_description = get_field('pillar_3_description');
?>


<!-- Core Pillars -->
<div class="section--linen">
    <div class="container">
        <div class="grid-3">

            <!-- Pillar 1 -->
            <div class="pillar-card">
                <span class="eyebrow" style="margin-bottom: 0.6rem;">01</span>

                <h3>
                    <?php echo esc_html($pillar_1_title); ?>
                </h3>

                <p>
                    <?php echo esc_html($pillar_1_description); ?>
                </p>
            </div>

            <!-- Pillar 2 -->
            <div class="pillar-card">
                <span class="eyebrow" style="margin-bottom: 0.6rem;">02</span>

                <h3>
                    <?php echo esc_html($pillar_2_title); ?>
                </h3>

                <p>
                    <?php echo esc_html($pillar_2_description); ?>
                </p>
            </div>

            <!-- Pillar 3 -->
            <div class="pillar-card">
                <span class="eyebrow" style="margin-bottom: 0.6rem;">03</span>

                <h3>
                    <?php echo esc_html($pillar_3_title); ?>
                </h3>

                <p>
                    <?php echo esc_html($pillar_3_description); ?>
                </p>
            </div>

        </div>
    </div>
</div>


  <!-- Featured Products Slider -->
  <div class="section">
    <div class="container">
      <div class="section-head">
        <span class="eyebrow">Featured Rituals</span>
        <h2>Curated Organic Facials</h2>
      </div>

      <?php echo do_shortcode( '[evolve_product_slider limit="8"]' ); ?>

      <div style="text-align: center; margin-top: 1rem;">
        <a href="<?php echo esc_url( wc_get_page_permalink( 'shop' ) ); ?>" class="btn btn--dark">View All Treatments</a>
      </div>
    </div>
  </div>

  <?php
// Philosophy & Formulation ACF Fields

$philosophy_tag = get_field('philosophy_tag');

$philosophy_heading = get_field('philosophy_heading');

$philosophy_description = get_field('philosophy_description');

$philosophy_image_url = get_field('philosophy_image_url');

$philosophy_button_text = get_field('philosophy_button_text');

$philosophy_button_link = get_field('philosophy_button_link');
?>


<!-- Philosophy & Formulation -->

<div class="section--linen">
    <div class="container split-2">

        <div>

            <span class="eyebrow">
                <?php echo esc_html($philosophy_tag); ?>
            </span>

            <h2 style="font-size: clamp(2rem, 3.4vw, 2.8rem); margin: 0.6rem 0 1rem;">
                <?php echo esc_html($philosophy_heading); ?>
            </h2>

            <div style="color: var(--muted); margin-bottom: 1rem;">
                <?php echo wp_kses_post($philosophy_description); ?>
            </div>

            <a
                href="<?php echo esc_url($philosophy_button_link); ?>"
                class="btn btn--dark"
            >
                <?php echo esc_html($philosophy_button_text); ?>
            </a>

        </div>

        <div class="split-media">

            <img
                src="<?php echo esc_url($philosophy_image_url); ?>"
                alt="<?php echo esc_attr($philosophy_heading); ?>"
                loading="lazy"
            />

        </div>

    </div>
</div>

<?php
// Testimonials ACF Fields

$testimonials_tag = get_field('testimonials_tag');

$testimonials_heading = get_field('testimonials_heading');

$testimonial_1_text = get_field('testimonial_1_text');
$testimonial_1_author = get_field('testimonial_1_author');

$testimonial_2_text = get_field('testimonial_2_text');
$testimonial_2_author = get_field('testimonial_2_author');
?>

 
<!-- Testimonials -->

<div class="section">
    <div class="container">

        <div class="section-head">

            <span class="eyebrow">
                <?php echo esc_html($testimonials_tag); ?>
            </span>

            <h2>
                <?php echo esc_html($testimonials_heading); ?>
            </h2>

        </div>

        <div class="grid-2">

            <!-- Testimonial 1 -->
            <div class="testimonial-box">

                <blockquote>
                    <?php echo esc_html($testimonial_1_text); ?>
                </blockquote>

                <cite>
                    <?php echo esc_html($testimonial_1_author); ?>
                </cite>

            </div>

            <!-- Testimonial 2 -->
            <div class="testimonial-box">

                <blockquote>
                    <?php echo esc_html($testimonial_2_text); ?>
                </blockquote>

                <cite>
                    <?php echo esc_html($testimonial_2_author); ?>
                </cite>

            </div>

        </div>

    </div>
</div>


<?php get_footer(); ?>