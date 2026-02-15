<?php
// Google Maps API Key
// IMPORTANT: Replace with your actual API key
// If you don't have one, map features will not load properly.
if (!defined('GOOGLE_MAPS_API_KEY')) {
    define('GOOGLE_MAPS_API_KEY', 'YOUR_GOOGLE_MAPS_API_KEY_HERE');
}

// SMTP Settings
if (!defined('SMTP_HOST')) {
    define('SMTP_HOST', 'smtp.gmail.com');
    define('SMTP_USER', 'your_email@gmail.com');
    define('SMTP_PASS', 'your_app_password'); // Use App Password
    define('SMTP_PORT', 587);
    define('SMTP_FROM', 'your_email@gmail.com');
}
?>