<?php get_header(); ?>
<main class="ap-wrap">
    <div class="ap-card">
        <h1>Create Account</h1>
        <?php ap_notice(); ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="ap_register">
            <?php wp_nonce_field('ap_register', 'ap_nonce'); ?>

            <div class="ap-grid">
                <div>
                    <label for="first_name">First Name</label>
                    <input type="text" id="first_name" name="first_name" required>
                </div>
                <div>
                    <label for="last_name">Last Name</label>
                    <input type="text" id="last_name" name="last_name" required>
                </div>
            </div>

            <label for="email">Email</label>
            <input type="email" id="email" name="email" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone" required>

            <label for="password">Password</label>
            <input type="password" id="password" name="password" minlength="8" required>

            <label for="confirm_password">Confirm Password</label>
            <input type="password" id="confirm_password" name="confirm_password" minlength="8" required>

            <button type="submit" class="ap-btn">Register</button>
        </form>

        <p class="ap-alt">Already have an account?
            <a href="<?php echo esc_url(ap_url('login')); ?>">Login</a>
        </p>
    </div>
</main>
<?php get_footer(); ?>