<?php
/**
 * ============================================================================
 * File Name: config.php
 * Ye file website ki tamam buniyadi settings aur email (Gmail SMTP) ke
 * placeholders rakhti hai.
 * Ye file db.php mein include hoti hai aur checkout.php is ki SMTP settings
 * use karke naye order ki email bhejta hai.
 * ============================================================================
 */

// Database ki settings (XAMPP default ke mutabiq localhost aur root)
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'libaas_lane');

// Website ka naam aur currency settings
define('SITE_NAME', 'SS E-Commerce');
define('BRAND_SUBNAME', 'Libaas Lane');
define('CURRENCY_SYMBOL', 'Rs.');

// ============================================================================
// GMAIL SMTP SETTINGS (PHPMailer ke liye)
// Apna asal Gmail address aur Google Account ka 16-digit App Password neeche likhein.
// Jab tak aap apna asal email aur password nahi dalte, email fail hogi lekin
// order phir bhi database mein 100% save ho jayega!
// ============================================================================
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587);
define('SMTP_USERNAME', 'your-email@gmail.com');       // Yahan apna Gmail likhein
define('SMTP_APP_PASSWORD', 'your-16-char-app-password'); // Yahan Gmail App Password likhein
define('ADMIN_ORDER_EMAIL', 'your-email@gmail.com');   // Jis email par order ki report chahiye
define('MAIL_FROM_NAME', 'SS E-Commerce - Libaas Lane');
?>
