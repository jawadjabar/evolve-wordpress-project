<?php get_header(); ?>
<main class="ap-wrap">
    <div class="ap-card">
        <h1>Login</h1>
        <?php ap_notice(); ?>

        <form method="post" action="<?php echo esc_url(admin_url('admin-post.php')); ?>">
            <input type="hidden" name="action" value="ap_login">
            <?php wp_nonce_field('ap_login', 'ap_nonce'); ?>

            <label for="log">Username or Email</label>
            <input type="text" id="log" name="log" required>

            <label for="pwd">Password</label>
            <input type="password" id="pwd" name="pwd" required>

            <div class="ap-row">
                <label class="ap-check">
                    <input type="checkbox" name="remember" value="1"> Remember me
                </label>
                <a href="<?php echo esc_url(wp_lostpassword_url()); ?>">Forgot password?</a>
            </div>

            <button type="submit" class="ap-btn">Login</button>
        </form>

        <p class="ap-alt">Don't have an account?
            <a href="<?php echo esc_url(ap_url('register')); ?>">Register</a>
        </p>
    </div>
</main>
<?php get_footer(); ?>
