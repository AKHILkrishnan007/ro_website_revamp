<?php

/**
 * Mailer configuration — Hotel Rohini International website.
 *
 * The site forms send email through Google SMTP (smtp.gmail.com).
 * Google blocks normal passwords for SMTP, so this file needs an
 * "App Password" instead:
 *
 *   1. Enable 2-Step Verification on rohinivithura@gmail.com
 *      (Google Account -> Security -> 2-Step Verification).
 *   2. Create an App Password:
 *      Google Account -> Security -> 2-Step Verification -> App passwords.
 *   3. Copy the 16-character password and paste it below
 *      (replacing YOUR_GMAIL_APP_PASSWORD, without the spaces).
 *
 * NOTE: the value below is a placeholder. Emails will NOT send until it
 * is replaced with a real app password.
 */

return [
    'smtp_host'     => 'smtp.gmail.com',
    'smtp_port'     => 587,
    'smtp_secure'   => 'tls',            // 'tls' (STARTTLS) or 'ssl'
    'smtp_username' => 'rohinivithura@gmail.com',
    'smtp_password' => 'YOUR_GMAIL_APP_PASSWORD',

    'from_email' => 'rohinivithura@gmail.com',
    'from_name'  => 'Hotel Rohini International Website',

    // Where form submissions are delivered.
    'to_email' => 'rohinivithura@gmail.com',
    'to_name'  => 'Hotel Rohini International',
];
