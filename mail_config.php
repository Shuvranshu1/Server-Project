<?php
// SMTP & Email Configuration
// Set SMTP_ENABLED to true and add your 16-character Gmail App Password to SMTP_PASS for live inbox delivery.
define('SMTP_ENABLED', true);
define('SMTP_HOST', 'smtp.gmail.com');
define('SMTP_PORT', 587); // 587 for TLS
define('SMTP_USER', 'admin.servermonitoring@gmail.com');
define('SMTP_PASS', 'dikm grii zyku hexx'); // Insert your 16-character Gmail App Password here
define('SMTP_SECURE', 'tls'); // 'tls' or 'ssl'
define('FROM_EMAIL', 'admin.servermonitoring@gmail.com');
define('FROM_NAME', 'Server Health Monitoring System');
?>
