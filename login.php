<?php
/**
 * Template Name: Login
 * The template for displaying the user login page
 */

if ( is_user_logged_in() ) {
    wp_redirect( home_url( '/' ) );
    exit;
}

get_header();
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <div class="login-page">
            <div class="login-card">
                <h1 class="login-title">Login</h1>
                <p class="login-subtitle">Welcome back to Gamer Central</p>

                <form method="post" action="<?php echo esc_url( wp_login_url( home_url( '/' ) ) ); ?>">
                    <?php wp_nonce_field( 'gc_login_action' ); ?>

                    <div class="login-field">
                        <label for="user_login">Username or Email</label>
                        <input type="text" id="user_login" name="log" required />
                    </div>

                    <div class="login-field">
                        <label for="user_pass">Password</label>
                        <input type="password" id="user_pass" name="pwd" required />
                    </div>

                    <div class="login-actions">
                        <input type="hidden" name="redirect_to" value="<?php echo esc_attr( home_url( '/' ) ); ?>" />
                        <button type="submit" class="btn btn-primary login-submit">Login</button>
                    </div>
                </form>

                <div class="login-footer">
                    <a href="<?php echo esc_url( wp_lostpassword_url( home_url( '/login' ) ) ); ?>" class="login-link">Forgot your password?</a>
                </div>
            </div>
        </div>
    </main>
</div>

<?php
get_sidebar();
get_footer();
