<?php
/**
 * Enquiry form handler – validate, sanitize, send mail
 */
declare(strict_types=1);

require_once dirname(__DIR__) . '/includes/config.php';

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . page_url('contact.php'));
    exit;
}

function redirect_with(string $status, string $message): void
{
    $_SESSION['form_status'] = $status;
    $_SESSION['form_message'] = $message;
    header('Location: ' . page_url('contact.php') . '#enquiry-form');
    exit;
}

// Honeypot
$honeypot = trim((string) ($_POST['website_url'] ?? ''));
if ($honeypot !== '') {
    // Silent success-looking redirect without sending mail
    redirect_with('error', 'Unable to send your enquiry. Please try again or contact us on WhatsApp.');
}

$fullName = trim((string) ($_POST['full_name'] ?? ''));
$mobile = preg_replace('/\s+/', '', (string) ($_POST['mobile'] ?? ''));
$email = trim((string) ($_POST['email'] ?? ''));
$service = trim((string) ($_POST['service'] ?? ''));
$location = trim((string) ($_POST['location'] ?? ''));
$message = trim((string) ($_POST['message'] ?? ''));

$errors = [];

if ($fullName === '' || mb_strlen($fullName) < 2) {
    $errors[] = 'Please enter your full name.';
}
if (!preg_match('/^[6-9]\d{9}$/', (string) $mobile)) {
    $errors[] = 'Enter a valid 10-digit Indian mobile number.';
}
if ($email !== '' && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = 'Enter a valid email address.';
}
if ($service === '') {
    $errors[] = 'Please select a service.';
}
if ($location === '') {
    $errors[] = 'Please enter your location.';
}
if ($message === '' || mb_strlen($message) < 10) {
    $errors[] = 'Please share a short message (at least 10 characters).';
}

if ($errors) {
    redirect_with('error', implode(' ', $errors));
}

$fullName = strip_tags($fullName);
$service = strip_tags($service);
$location = strip_tags($location);
$message = strip_tags($message);
$emailSafe = $email !== '' ? filter_var($email, FILTER_SANITIZE_EMAIL) : 'Not provided';

$subject = 'New Enquiry – ' . SITE_NAME . ' – ' . $service;
$body = "New website enquiry\n\n"
    . "Name: {$fullName}\n"
    . "Mobile: {$mobile}\n"
    . "Email: {$emailSafe}\n"
    . "Service: {$service}\n"
    . "Location: {$location}\n\n"
    . "Message:\n{$message}\n\n"
    . "Submitted: " . date('Y-m-d H:i:s') . "\n";

$headers = [];
$headers[] = 'From: ' . SITE_NAME . ' <' . MAIL_FROM . '>';
$headers[] = 'Reply-To: ' . ($email !== '' ? $email : MAIL_FROM);
$headers[] = 'MIME-Version: 1.0';
$headers[] = 'Content-Type: text/plain; charset=UTF-8';
$headers[] = 'X-Mailer: PHP/' . phpversion();

$sent = @mail(MAIL_TO, '=?UTF-8?B?' . base64_encode($subject) . '?=', $body, implode("\r\n", $headers));

if ($sent) {
    redirect_with('success', 'Thank you. Your enquiry has been sent. We will get back to you during working hours.');
}

redirect_with(
    'error',
    'We could not send your enquiry by email right now. Please call ' . BUSINESS_PHONE . ' or message us on WhatsApp.'
);
