
<?php
/**
 * Contact & Book page.
 * Content is managed through ACF fields.
 */

get_header();

// ------------------------------------
// 1. Banner fields
// ------------------------------------

$banner_image = get_field('contact_banner_image_url');
$banner_heading = get_field('contact_banner_heading');
$banner_subtitle = get_field('contact_banner_subtitle');

// ------------------------------------
// 2. Booking fields
// ------------------------------------

$booking_tag = get_field('booking_tag');
$booking_heading = get_field('booking_heading');
$booking_description = get_field('booking_description');
$booking_confirmation = get_field('booking_confirmation_text');
$booking_payment = get_field('booking_payment_text');
$booking_button_text = get_field('booking_button_text');
$square_booking_url = get_field('square_booking_url');

// ------------------------------------
// 3. Enquiry form fields
// ------------------------------------

$enquiry_heading = get_field('enquiry_heading');
$enquiry_description = get_field('enquiry_description');

// ------------------------------------
// 4. Studio details
// ------------------------------------

$studio_heading = get_field('studio_heading');
$studio_address = get_field('studio_address');
$studio_telephone = get_field('studio_telephone');
$studio_email = get_field('studio_email');

// ------------------------------------
// 5. Opening hours
// ------------------------------------

$opening_hours = array(
    array(
        'day'  => get_field('hours_tuesday_day'),
        'time' => get_field('hours_tuesday_time'),
    ),
    array(
        'day'  => get_field('hours_wednesday_day'),
        'time' => get_field('hours_wednesday_time'),
    ),
    array(
        'day'  => get_field('hours_thursday_day'),
        'time' => get_field('hours_thursday_time'),
    ),
    array(
        'day'  => get_field('hours_friday_day'),
        'time' => get_field('hours_friday_time'),
    ),
    array(
        'day'  => get_field('hours_saturday_day'),
        'time' => get_field('hours_saturday_time'),
    ),
    array(
        'day'  => get_field('hours_closed_day'),
        'time' => get_field('hours_closed_time'),
    ),
);

// ------------------------------------
// 6. Fallback values
// ------------------------------------

$banner_image = $banner_image ?: 'https://images.unsplash.com/photo-1540555700478-4be289fbecef?w=1800&q=80';
$banner_heading = $banner_heading ?: 'Visit Our Perth Studio';
$banner_subtitle = $banner_subtitle ?: 'Dedicated to conscious care. Reserve your appointment online or reach out with any questions.';

$booking_tag = $booking_tag ?: 'How Booking Works';
$booking_heading = $booking_heading ?: 'Square Online Scheduling';

$enquiry_heading = $enquiry_heading ?: 'Have a question before your visit?';
$enquiry_description = $enquiry_description ?: 'Fill out the details below and we will get back to you within one business day.';

$studio_heading = $studio_heading ?: 'Studio Details & Opening Hours';

?>

<main id="main">

    <!-- Contact Banner -->
    <div class="inner-banner"
         style="background-image: url('<?php echo esc_url($banner_image); ?>');">

        <h1><?php echo esc_html($banner_heading); ?></h1>

    </div>

    <p class="inner-sub">
        <?php echo esc_html($banner_subtitle); ?>
    </p>

    <div class="container">

        <!-- Booking Section -->
        <div class="booking-box">

            <div>

                <span class="eyebrow">
                    <?php echo esc_html($booking_tag); ?>
                </span>

                <h2 style="font-size: 2rem; margin: 0.5rem 0 1rem;">
                    <?php echo esc_html($booking_heading); ?>
                </h2>

                <p style="color: var(--muted); margin-bottom: 1rem;">
                    <?php echo esc_html($booking_description); ?>
                </p>

                <p style="font-size: 0.92rem; margin-bottom: 0.6rem;">
                    <strong>Instant Confirmation:</strong>
                    <?php echo esc_html($booking_confirmation); ?>
                </p>

                <p style="font-size: 0.92rem;">
                    <strong>Pay in Studio:</strong>
                    <?php echo esc_html($booking_payment); ?>
                </p>

            </div>

            <div style="text-align: right;">

                <a
                    href="<?php echo esc_url($square_booking_url ?: '#enquiryForm'); ?>"
                    class="btn btn--brand"
                    <?php if ($square_booking_url) : ?>
                        target="_blank" rel="noopener noreferrer"
                    <?php endif; ?>
                >
                    <?php echo esc_html($booking_button_text ?: 'Open Square Booking Portal'); ?>
                </a>

            </div>

        </div>

        <!-- Form and Studio Details -->
        <div class="split-2" style="align-items: start; padding-bottom: 5rem;">

            <!-- Enquiry Form -->
            <div>

                <h2 style="font-size: 2rem; margin-bottom: 0.5rem;">
                    <?php echo esc_html($enquiry_heading); ?>
                </h2>

                <p style="color: var(--muted); margin-bottom: 1.8rem;">
                    <?php echo esc_html($enquiry_description); ?>
                </p>

                <form class="booking-form" id="enquiryForm" novalidate>

                    <div class="form-row">

                        <div class="field">
                            <label for="name">Your Full Name</label>
                            <input type="text" id="name" name="name"
                                   autocomplete="name" required
                                   placeholder="Your full name" />
                        </div>

                        <div class="field">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email"
                                   autocomplete="email" required
                                   placeholder="you@example.com" />
                        </div>

                    </div>

                    <div class="form-row">

                        <div class="field">
                            <label for="phone">Contact Phone Number</label>
                            <input type="tel" id="phone" name="phone"
                                   autocomplete="tel"
                                   placeholder="(08) 9200 0000" />
                        </div>

                        <div class="field">
                            <label for="reason">Enquiry Reason</label>
                            <select id="reason" name="reason" required>
                                <option value="">Select a reason</option>
                                <option value="Treatment Advice">Treatment Advice</option>
                                <option value="Booking Question">Booking Question</option>
                                <option value="Product Sourcing">Product Sourcing</option>
                                <option value="General Question">General Question</option>
                            </select>
                        </div>

                    </div>

                    <div class="field">
                        <label for="message">Your Message</label>
                        <textarea id="message" name="message" rows="4"
                                  required
                                  placeholder="How can we help?"></textarea>
                    </div>

                    <button type="submit" class="btn btn--brand">
                        Send Enquiry
                    </button>

                    <div class="form-success" id="formSuccess"
                         role="status" aria-live="polite">
                        Thank you for your enquiry. We will be in touch within one business day.
                    </div>

                </form>

            </div>

            <!-- Studio Details -->
            <div>

                <h2 style="font-size: 2rem; margin-bottom: 1rem;">
                    <?php echo esc_html($studio_heading); ?>
                </h2>

                <p style="color: var(--muted); margin-bottom: 0.6rem;">
                    <strong>Address:</strong>
                    <?php echo esc_html($studio_address); ?>
                </p>

                <p style="color: var(--muted); margin-bottom: 0.6rem;">
                    <strong>Telephone:</strong>
                    <?php echo esc_html($studio_telephone); ?>
                </p>

                <p style="color: var(--muted); margin-bottom: 1.5rem;">
                    <strong>Email:</strong>
                    <?php echo esc_html($studio_email); ?>
                </p>

                <ul class="hours-list">

                    <?php foreach ($opening_hours as $hour) : ?>

                        <?php if (!empty($hour['day']) && !empty($hour['time'])) : ?>

                            <li>
                                <span>
                                    <?php echo esc_html($hour['day']); ?>
                                </span>

                                <span>
                                    <?php echo esc_html($hour['time']); ?>
                                </span>
                            </li>

                        <?php endif; ?>

                    <?php endforeach; ?>

                </ul>

            </div>

        </div>

    </div>

</main>

<script>
(function () {

    var form = document.getElementById('enquiryForm');
    var success = document.getElementById('formSuccess');

    if (!form) {
        return;
    }

    form.addEventListener('submit', function (e) {

        e.preventDefault();

        if (!form.checkValidity()) {
            form.reportValidity();
            return;
        }

        success.classList.add('visible');
        form.reset();

    });

})();
</script>

<?php get_footer(); ?>
