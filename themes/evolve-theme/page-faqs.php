
<?php
/**
 * FAQs page.
 * FAQ content is managed through ACF fields.
 */

get_header();

// Get banner fields
$banner_image = get_field('faqs_banner_image_url');
$banner_heading = get_field('faqs_banner_heading');

// Fallback values
$banner_image = $banner_image ?: 'https://images.unsplash.com/photo-1515377905703-c4788e51af15?w=1800&q=80';
$banner_heading = $banner_heading ?: 'Frequently Asked Questions';

// Prepare FAQ data from ACF
$faqs = array();

for ($i = 1; $i <= 7; $i++) {
    $question = get_field('faq_' . $i . '_question');
    $answer = get_field('faq_' . $i . '_answer');

    // Only display FAQs that have both question and answer
    if (!empty($question) && !empty($answer)) {
        $faqs[] = array(
            'question' => $question,
            'answer'   => $answer,
        );
    }
}
?>

<main id="main">

    <div class="inner-banner"
         style="background-image: url('<?php echo esc_url($banner_image); ?>');">
        <h1><?php echo esc_html($banner_heading); ?></h1>
    </div>

    <div class="container">
        <div class="faq-list" id="faqList">

            <?php foreach ($faqs as $faq) : ?>

                <details class="faq-item">
                    <summary>
                        <?php echo esc_html($faq['question']); ?>
                        <span>+</span>
                    </summary>

                    <p><?php echo esc_html($faq['answer']); ?></p>
                </details>

            <?php endforeach; ?>

        </div>
    </div>

</main>

<?php get_footer(); ?>
