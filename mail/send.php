<?php

/**
 * Shared mailer helper for the website forms (contact + booking).
 * Sends a plain-text email through Google SMTP using PHPMailer and
 * responds with JSON so the pages can show in-page success/error banners.
 */

require_once __DIR__ . '/lib/Exception.php';
require_once __DIR__ . '/lib/PHPMailer.php';
require_once __DIR__ . '/lib/SMTP.php';

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

/**
 * Trim a form value, collapse newlines (header-injection safety),
 * strip URLs (link-heavy content is a spam trigger) and cap length.
 */
function clean_input($value, $max = 500)
{
    $value = trim((string) $value);
    $value = preg_replace('/[\r\n\t]+/', ' ', $value);
    $value = preg_replace('#https?://\S+#i', '[link removed]', $value);
    return function_exists('mb_substr') ? mb_substr($value, 0, $max) : substr($value, 0, $max);
}

/**
 * True when the hidden honeypot field has a value (i.e. a bot filled it).
 */
function honeypot_filled()
{
    return clean_input(isset($_POST['website']) ? $_POST['website'] : '', 255) !== '';
}

/**
 * True when the hidden timestamp field is missing, too recent or stale.
 * The field is set by JS on page load; bots submit instantly (or reuse old
 * field values) and never refresh it.
 */
function time_trap_triggered()
{
    $ts = isset($_POST['form_ts']) ? $_POST['form_ts'] : '';
    if (!ctype_digit((string) $ts)) {
        return true;
    }
    $ageSeconds = (time() * 1000 - (int) $ts) / 1000;
    return $ageSeconds < 3 || $ageSeconds > 7200;
}

/**
 * Simple per-IP file-based rate limit (5 emails/hour by default) so abuse
 * cannot flood the Gmail sender account and hurt its reputation.
 */
function rate_limit_exceeded($maxPerHour = 5)
{
    $dir = __DIR__ . '/.rate';
    if (!is_dir($dir)) {
        @mkdir($dir, 0700, true);
    }

    $ip   = isset($_SERVER['REMOTE_ADDR']) ? (string) $_SERVER['REMOTE_ADDR'] : 'unknown';
    $file = $dir . '/' . md5($ip) . '.json';
    $now  = time();

    $data = [];
    if (is_file($file)) {
        $data = json_decode((string) @file_get_contents($file), true);
        if (!is_array($data)) {
            $data = [];
        }
    }
    $data = array_values(array_filter($data, function ($t) use ($now) {
        return is_numeric($t) && ($now - (int) $t) < 3600;
    }));

    if (count($data) >= $maxPerHour) {
        return true;
    }

    $data[] = $now;
    @file_put_contents($file, json_encode($data), LOCK_EX);
    return false;
}

/**
 * Print a JSON response and stop.
 */
function mail_json($ok, $code, $status = null)
{
    http_response_code($status !== null ? (int) $status : ($ok ? 200 : 500));
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(['ok' => (bool) $ok, 'code' => $code]);
    exit;
}

/**
 * Send a plain-text email via Gmail SMTP, then respond with JSON.
 */
function mail_send($subject, $body, $replyTo = '')
{
    $config = require __DIR__ . '/config.php';

    $mail = new PHPMailer(true);
    try {
        $mail->isSMTP();
        $mail->Host       = $config['smtp_host'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $config['smtp_username'];
        $mail->Password   = $config['smtp_password'];
        $mail->Port       = (int) $config['smtp_port'];
        $mail->SMTPSecure = strtolower($config['smtp_secure']) === 'ssl'
            ? PHPMailer::ENCRYPTION_SMTPS
            : PHPMailer::ENCRYPTION_STARTTLS;
        $mail->CharSet    = 'UTF-8';

        $mail->setFrom($config['from_email'], $config['from_name']);
        $mail->addAddress($config['to_email'], $config['to_name']);
        if ($replyTo !== '') {
            $mail->addReplyTo($replyTo);
        }

        $mail->isHTML(false);
        $mail->Subject = $subject;
        $mail->Body    = $body;

        $mail->send();
        mail_json(true, 'sent');
    } catch (Exception $e) {
        error_log('Rohini website mailer error: ' . $mail->ErrorInfo);
        mail_json(false, 'mail_failed', 500);
    }
}
