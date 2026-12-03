
<?php
/**
 * About page
 * Dynamic content managed through ACF.
 */

get_header();

// Treatments page URL
$treatments_url = home_url('/treatments/');

// =====================================
// INNER BANNER
// =====================================

$about_banner_image_url = get_field('about_banner_image_url');
$about_banner_heading = get_field('about_banner_heading');
$about_banner_subtitle = get_field('about_banner_subtitle');

// =====================================
// ORIGIN OF EVOLVE
// =====================================

$origin_heading = get_field('origin_heading');
$origin_description = get_field('origin_description');

// =====================================
// CORE PRINCIPLES
// =====================================

$principles_tag = get_field('principles_tag');
$principles_heading = get_field('principles_heading');

$principles = array(
    array(
        'title' => get_field('principle_1_title'),
        'description' => get_field('principle_1_description'),
    ),
    array(
        'title' => get_field('principle_2_title'),
        'description' => get_field('principle_2_description'),
    ),
    array(
        'title' => get_field('principle_3_title'),
        'description' => get_field('principle_3_description'),
    ),
    array(
        'title' => get_field('principle_4_title'),
        'description' => get_field('principle_4_description'),
    ),
);

// =====================================
// COLLECTION SECTION
// =====================================

$collection_tag = get_field('collection_tag');
$collection_heading = get_field('collection_heading');
$collection_description = get_field('collection_description');
$collection_button_text = get_field('collection_button_text');
$collection_button_link = get_field('collection_button_link');

// =====================================
// FALLBACK VALUES
// =====================================

$about_banner_image_url = $about_banner_image_url
    ?: 'https://images.unsplash.com/photo-1544161515-4ab6ce6db874?w=1800&q=80';

$about_banner_heading = $about_banner_heading
    ?: 'Our Story & Philosophy';

$about_banner_subtitle = $about_banner_subtitle
    ?: 'Dedicated to conscious skincare, intentional touch, and barrier health.';

$origin_heading = $origin_heading ?: 'The Origin of Evolve';

$principles_tag = $principles_tag ?: 'How We Work';

$principles_heading = $principles_heading ?: 'Our Core Principles';

$collection_tag = $collection_tag ?: 'Coming March 2027';

$collection_heading = $collection_heading
    ?: 'A Glimpse into Tomorrow: The Evolve Skincare Collection';

$collection_button_text = $collection_button_text
    ?: 'View Treatment Offerings';

$collection_button_link = $collection_button_link
    ?: $treatments_url;

?>

<main id="main">

    <!-- Inner Banner -->

    <div
        class="inner-banner"
        style="background-image: url('<?php echo esc_url($about_banner_image_url); ?>');"
    >
        <h1>
            <?php echo esc_html($about_banner_heading); ?>
        </h1>
    </div>

    <p class="inner-sub">
        <?php echo esc_html($about_banner_subtitle); ?>
    </p>


    <!-- Origin of Evolve -->

    <div class="container">

        <div style="max-width: 780px; margin: 0 auto 4.5rem;">

            <h2 style="font-size: 2.1rem; margin-bottom: 1.2rem;">
                <?php echo esc_html($origin_heading); ?>
            </h2>

            <div class="origin-description">
                <?php echo wp_kses_post($origin_description); ?>
            </div>

        </div>

    </div>


    <!-- Core Principles -->

    <div class="section--linen">

        <div class="container">

            <div class="section-head">

                <span class="eyebrow">
                    <?php echo esc_html($principles_tag); ?>
                </span>

                <h2>
                    <?php echo esc_html($principles_heading); ?>
                </h2>

            </div>

            <div class="grid-2">

                <?php foreach ($principles as $index => $principle) : ?>

                    <div class="pillar-card">

                        <h3>
                            <?php
                            echo esc_html(
                                ($index + 1) . '. ' . $principle['title']
                            );
                            ?>
                        </h3>

                        <p>
                            <?php echo esc_html($principle['description']); ?>
                        </p>

                    </div>

                <?php endforeach; ?>

            </div>

        </div>

    </div>


    <!-- Coming Soon Collection -->

    <div class="section" style="text-align: center;">

        <div class="container" style="max-width: 760px;">

            <span class="eyebrow">
                <?php echo esc_html($collection_tag); ?>
            </span>

            <h2 style="font-size: 2.2rem; margin: 0.7rem 0 1.1rem;">
                <?php echo esc_html($collection_heading); ?>
            </h2>

            <div style="color: var(--muted); margin-bottom: 2rem;">
                <?php echo wp_kses_post($collection_description); ?>
            </div>

            <a
                href="<?php echo esc_url($collection_button_link); ?>"
                class="btn btn--brand"
            >
                <?php echo esc_html($collection_button_text); ?>
            </a>

        </div>

    </div>

</main>

<?php get_footer(); ?>
