<?php
/**
 * Plugin Name: Auto Welcome Email Sender
 * Plugin URI: https://github.com/sarfrajae/welcome-email-sender
 * Description: Sends a welcome email automatically when a new user registers.
 * Version: 1.0
 * Author: Sarfrajae Ansari
 * Author URI: https://github.com/sarfrajae
 */

// Hook into user registration
add_action('user_register', 'send_custom_welcome_email', 10, 1);

/**
 * Sends a welcome email to the newly registered user.
 *
 * @param int $user_id The ID of the newly registered user.
 */
function send_custom_welcome_email($user_id) {
    $user_info = get_userdata($user_id);
    $to = $user_info->user_email;
    $subject = "🎉 Welcome to Our WordPress Site!";
    
    $message = "Hi " . $user_info->user_login . ",\n\n";
    $message .= "Thanks for registering on our site. We're excited to have you on board!\n\n";
    $message .= "👉 You can now log in and explore your dashboard.\n\n";
    $message .= "Best regards,\n";
    $message .= "The Team";

    wp_mail($to, $subject, $message);
}
