</main>

  <?php if ( ! is_page( [ 'contact', 'policies' ] ) ) : ?>
  <!-- Shared Bottom CTA (hidden on Contact & Policies, same as the template) -->
  <section class="cta-banner" id="globalCta">
    <div class="cta-glass">
      <h2>Ready to restore your skin?</h2>
      <p>Book your treatment online in minutes. We look forward to welcoming you into our calm studio space.</p>
      <a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>" class="btn btn--brand">Book Your Treatment</a>
    </div>
  </section>
  <?php endif; ?>

  <!-- Footer -->
  <footer class="site-footer">
    <div class="container">
      <div class="footer-grid">
        <div>
          <div class="footer-title">Evolve Health &amp; Beauty</div>
          <p style="font-size: 0.88rem; color: var(--muted);">
            Evolve Health &amp; Beauty is an organic dermal studio in Perth, Western Australia. Focused on unhurried rituals, barrier repair, and pure Australian botanical skincare.
          </p>
         <img src="<?php echo esc_url( get_template_directory_uri() . '/assets/images/footer-mark.jpg' ); ?>" alt="Evolve mark" class="footer-mark" width="155" height="160" loading="lazy" />
        </div>

        <div>
          <div class="footer-title">Quick Links</div>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( home_url( '/' ) ); ?>">Home</a></li>
            <li><a href="<?php echo esc_url( home_url( '/about/' ) ); ?>">About Us</a></li>
            <li><a href="<?php echo esc_url( home_url( '/treatments/' ) ); ?>">Treatments Menu</a></li>
            <li><a href="<?php echo esc_url( home_url( '/contact/' ) ); ?>">Bookings &amp; Contact</a></li>
            <li><a href="<?php echo esc_url( home_url( '/faqs/' ) ); ?>">Frequently Asked Questions</a></li>
          </ul>
        </div>

        <div>
          <div class="footer-title">Policies</div>
          <ul class="footer-links">
            <li><a href="<?php echo esc_url( home_url( '/policies/' ) ); ?>">Cancellation Policy</a></li>
            <li><a href="<?php echo esc_url( home_url( '/policies/' ) ); ?>">Privacy Policy</a></li>
          </ul>
        </div>

        <div>
          <div class="footer-title">Stay Connected</div>
          <p style="font-size: 0.88rem; color: var(--muted);">
            Follow our daily rituals and treatment insights on Instagram:<br />
            <strong style="color: var(--deep); font-weight: 400;">@evolvehealthandbeauty</strong>
          </p>
        </div>
      </div>

      <div class="footer-bottom">
        <span>&copy; <?php echo esc_html( gmdate( 'Y' ) ); ?> Evolve Health &amp; Beauty. Handcrafted in Perth, WA. Powered by WooCommerce.</span>
      </div>
    </div>
  </footer>

<?php wp_footer(); ?>
</body>
</html>