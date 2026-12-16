<?php

/**
 * Contact form endpoint (index.html #contact section).
 * Accepts POST with fields: name, email, phone, message (+ honeypot "website").
 */

require_once __DIR__ . '/send.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Allow: POST');
    mail_json(false, 'method_not_allowed', 405);
}

// Honeypot filled by a bot — pretend success but send nothing.
if (honeypot_filled()) {
    mail_json(true, 'sent');
}

// Submitted too quickly after page load — treat as a bot, send nothing.
if (time_trap_triggered()) {
    mail_json(true, 'sent');
}

// Protect the sender account from flooding.
if (rate_limit_exceeded(5)) {
    mail_json(false, 'rate_limited', 429);
}

$name    = clean_input(isset($_POST['name']) ? $_POST['name'] : '', 100);
$email   = clean_input(isset($_POST['email']) ? $_POST['email'] : '', 254);
$phone   = clean_input(isset($_POST['phone']) ? $_POST['phone'] : '', 40);
$message = clean_input(isset($_POST['message']) ? $_POST['message'] : '', 3000);

if ($name === '' || $message === '') {
    mail_json(false, 'validation_failed', 422);
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    mail_json(false, 'validation_failed', 422);
}

$body  = "New message from the website contact form\n";
$body .= "--------------------------------------------\n\n";
$body .= "Name:    {$name}\n";
$body .= "Email:   {$email}\n";
$body .= "Phone:   " . ($phone !== '' ? $phone : 'Not provided') . "\n";
$body .= "\nMessage:\n{$message}\n";

mail_send('[Rohini Website] New contact message', $body, $email);
