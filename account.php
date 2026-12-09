<?php
/**
 * The template for displaying the user account / settings page
 */

if ( ! is_user_logged_in() ) {
    wp_redirect( wp_login_url( home_url( '/account/' ) ) );
    exit;
}

get_header();

$current_user = wp_get_current_user();
$user_id      = $current_user->ID;
$message      = '';
$message_type = 'success';

if ( isset( $_POST['gc_update_profile'] ) && check_admin_referer( 'gc_profile_action' ) ) {
    $display_name = sanitize_text_field( $_POST['display_name'] ?? '' );
    $email        = sanitize_email( $_POST['email'] ?? '' );
    $bio          = sanitize_textarea_field( $_POST['description'] ?? '' );

    $updated = wp_update_user( array(
        'ID'            => $user_id,
        'display_name'  => $display_name,
        'user_email'    => $email,
        'description'   => $bio,
    ) );

    if ( is_wp_error( $updated ) ) {
        $message      = $updated->get_error_message();
        $message_type = 'error';
    } else {
        $message      = 'Profile updated successfully.';
        $message_type = 'success';
    }
}

if ( isset( $_POST['gc_change_password'] ) && check_admin_referer( 'gc_password_action' ) ) {
    $old_password = $_POST['old_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';

    if ( ! wp_check_password( $old_password, $current_user->user_pass ) ) {
        $message      = 'Current password is incorrect.';
        $message_type = 'error';
    } else {
        $updated = wp_update_user( array(
            'ID'       => $user_id,
            'user_pass' => $new_password,
        ) );
        if ( is_wp_error( $updated ) ) {
            $message      = $updated->get_error_message();
            $message_type = 'error';
        } else {
            $message      = 'Password changed successfully.';
            $message_type = 'success';
            wp_set_auth_cookie( $user_id, true );
        }
    }
}
?>

<div id="primary" class="content-area">
    <main id="main" class="site-main">
        <div class="account-page">
            <article class="account-card">
                <?php if ( $message ) : ?>
                    <div class="account-message account-message--<?php echo esc_attr( $message_type ); ?>">
                        <?php echo esc_html( $message ); ?>
                    </div>
                <?php endif; ?>

                <h1 class="account-title">Account Settings</h1>
                <p class="account-subtitle">Manage your profile and account preferences.</p>

                <form method="post" class="account-form">
                    <?php wp_nonce_field( 'gc_profile_action' ); ?>

                    <div class="account-field">
                        <label for="display_name">Display Name</label>
                        <input type="text" id="display_name" name="display_name" value="<?php echo esc_attr( $current_user->display_name ); ?>" />
                    </div>

                    <div class="account-field">
                        <label for="email">Email Address</label>
                        <input type="email" id="email" name="email" value="<?php echo esc_attr( $current_user->user_email ); ?>" />
                    </div>

                    <div class="account-field">
                        <label for="description">Bio</label>
                        <textarea id="description" name="description" rows="3"><?php echo esc_textarea( $current_user->description ); ?></textarea>
                    </div>

                    <input type="hidden" name="gc_update_profile" value="1" />
                    <button type="submit" class="account-btn account-btn-primary">Update Profile</button>
                </form>

                <form method="post" class="account-form" style="margin-top:28px;">
                    <?php wp_nonce_field( 'gc_password_action' ); ?>

                    <div class="account-field">
                        <label for="old_password">Current Password</label>
                        <input type="password" id="old_password" name="old_password" />
                    </div>

                    <div class="account-field">
                        <label for="new_password">New Password</label>
                        <input type="password" id="new_password" name="new_password" />
                    </div>

                    <div class="account-field">
                        <label for="confirm_password">Confirm New Password</label>
                        <input type="password" id="confirm_password" name="confirm_password" />
                    </div>

                    <input type="hidden" name="gc_change_password" value="1" />
                    <button type="submit" class="account-btn account-btn-secondary">Change Password</button>
                </form>

                <div class="account-actions" style="margin-top:28px; justify-content: flex-start;">
                    <a href="<?php echo esc_url( wp_logout_url( home_url( '/' ) ) ); ?>" class="account-btn account-btn-secondary">Logout</a>
                </div>
            </article>
        </div>
    </main>
</div>

<?php
get_sidebar();
get_footer();
