<?php

/**
 * Booking enquiry endpoint (booking.html).
 * Accepts POST with fields: name, phone, email, guests, check-in, check-out,
 * room-type, preferences (+ honeypot "website").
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

$name        = clean_input(isset($_POST['name']) ? $_POST['name'] : '', 100);
$phone       = clean_input(isset($_POST['phone']) ? $_POST['phone'] : '', 40);
$email       = clean_input(isset($_POST['email']) ? $_POST['email'] : '', 254);
$guests      = clean_input(isset($_POST['guests']) ? $_POST['guests'] : '', 10);
$checkIn     = clean_input(isset($_POST['check-in']) ? $_POST['check-in'] : '', 20);
$checkOut    = clean_input(isset($_POST['check-out']) ? $_POST['check-out'] : '', 20);
$roomType    = clean_input(isset($_POST['room-type']) ? $_POST['room-type'] : '', 60);
$preferences = clean_input(isset($_POST['preferences']) ? $_POST['preferences'] : '', 3000);

$errors = [];

if ($name === '' || $phone === '') {
    $errors[] = 'name/phone';
}
if (filter_var($guests, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 20]]) === false) {
    $errors[] = 'guests';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'email';
}

$dateIn  = DateTime::createFromFormat('Y-m-d', $checkIn);
$dateOut = DateTime::createFromFormat('Y-m-d', $checkOut);
if (!$dateIn || $dateIn->format('Y-m-d') !== $checkIn) {
    $errors[] = 'check-in';
}
if (!$dateOut || $dateOut->format('Y-m-d') !== $checkOut) {
    $errors[] = 'check-out';
}
if (!$errors && $dateOut < $dateIn) {
    $errors[] = 'dates';
}

if ($errors) {
    mail_json(false, 'validation_failed', 422);
}

$body  = "New booking enquiry from the website\n";
$body .= "--------------------------------------------\n\n";
$body .= "Name:       {$name}\n";
$body .= "Phone:      {$phone}\n";
$body .= "Email:      " . ($email !== '' ? $email : 'Not provided') . "\n";
$body .= "Guests:     {$guests}\n";
$body .= "Check-in:   {$checkIn}\n";
$body .= "Check-out:  {$checkOut}\n";
$body .= "Room type:  " . ($roomType !== '' ? $roomType : 'Not specified') . "\n";
$body .= "\nPreferences:\n" . ($preferences !== '' ? $preferences : 'None') . "\n";

mail_send(
    '[Rohini Website] New booking enquiry',
    $body,
    $email !== '' ? $email : ''
);
