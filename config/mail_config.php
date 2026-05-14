<?php
/**
 * SMTP Mailer Configuration
 * Update these settings with your actual SMTP provider details.
 */

return [
    'smtp_host'     => 'smtp.gmail.com', // e.g., smtp.gmail.com
    'smtp_auth'     => true,
    'smtp_username' => 'hello@rasanchita.com',
    'smtp_password' => 'YOUR_APP_PASSWORD_HERE',
    'smtp_secure'   => 'tls', // 'tls' or 'ssl'
    'smtp_port'     => 587,   // 587 for tls, 465 for ssl
    
    // Default Sender
    'from_email'    => 'hello@rasanchita.com',
    'from_name'     => 'R. S. Sanchita Platform',
    
    // Notification recipient
    'admin_email'   => 'hello@rasanchita.com'
];
