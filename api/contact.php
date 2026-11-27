<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';

/**
 * Contact Form Handler
 * Supports both AJAX (JSON) and standard POST redirect flows.
 * Implements CSRF verification, honeypot anti-spam, rate limiting, and server-side validation.
 */

$isAjax = (
    (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
    || (!empty($_SERVER['HTTP_ACCEPT']) && str_contains($_SERVER['HTTP_ACCEPT'], 'application/json'))
);

function respond_contact(bool $success, string $message, int $statusCode, bool $isAjax, array $old = []): void
{
    if ($isAjax) {
        http_response_code($statusCode);
        header('Content-Type: application/json; charset=UTF-8');
        echo json_encode([
            'success' => $success,
            'message' => $message,
        ]);
        exit;
    }

    $_SESSION['contact_flash'] = [
        'type' => $success ? 'success' : 'error',
        'message' => $message,
    ];
    if (!$success) {
        $_SESSION['contact_old'] = $old;
    }
    header('Location: index.php#contact');
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: index.php#contact');
    exit;
}

// 1. CSRF Protection
$csrf = $_POST['csrf_token'] ?? null;
if (!verify_csrf_token(is_string($csrf) ? $csrf : null)) {
    respond_contact(false, 'Your session expired. Please refresh the page and try again.', 403, $isAjax);
}

// 2. Honeypot Spam Check (must be empty)
$honeypot = trim((string) ($_POST['website'] ?? ''));
if ($honeypot !== '') {
    // Silently pretend success to avoid tipping off bots
    respond_contact(true, 'Thank you! Your message has been received.', 200, $isAjax);
}

// 3. Basic Session Rate Limit (15 seconds between submissions)
$now = time();
$lastSent = $_SESSION['last_contact_time'] ?? 0;
if (($now - (int) $lastSent) < 15) {
    respond_contact(false, 'Please wait a moment before sending another message.', 429, $isAjax);
}

// 4. Sanitize & Validate Inputs
$name = trim(strip_tags((string) ($_POST['name'] ?? '')));
$email = trim((string) ($_POST['email'] ?? ''));
$message = trim(strip_tags((string) ($_POST['message'] ?? '')));

$oldInput = [
    'name' => $name,
    'email' => $email,
    'message' => $message,
];

if ($name === '' || mb_strlen($name) < 2 || mb_strlen($name) > 100) {
    respond_contact(false, 'Please enter your name (2–100 characters).', 422, $isAjax, $oldInput);
}

if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || mb_strlen($email) > 150) {
    respond_contact(false, 'Please enter a valid email address.', 422, $isAjax, $oldInput);
}

// Prevent header injection in email/name
if (preg_match('/[\r\n]/', $name) || preg_match('/[\r\n]/', $email)) {
    respond_contact(false, 'Invalid characters detected in input.', 422, $isAjax, $oldInput);
}

if ($message === '' || mb_strlen($message) < 10 || mb_strlen($message) > 2000) {
    respond_contact(false, 'Please enter a message between 10 and 2000 characters.', 422, $isAjax, $oldInput);
}

// 5. Deliver via PHP mail() if configured, and log safely locally
$subject = 'Portfolio Inquiry from ' . $name;
$body = "Name: {$name}\nEmail: {$email}\n\nMessage:\n{$message}\n";
$headers = [
    'From: Portfolio Contact <noreply@localhost>',
    'Reply-To: ' . $name . ' <' . $email . '>',
    'Content-Type: text/plain; charset=UTF-8',
];

$mailSent = @mail(CONTACT_EMAIL, $subject, $body, implode("\r\n", $headers));

// Fallback local log so messages are never silently lost on local/dev servers without an MTA
$logEntry = sprintf(
    "[%s] Name: %s | Email: %s | MailSent: %s\nMessage: %s\n---\n",
    date('Y-m-d H:i:s'),
    $name,
    $email,
    $mailSent ? 'yes' : 'no',
    str_replace(["\r", "\n"], ' ', $message)
);
@file_put_contents(CONTACT_LOG_FILE, $logEntry, FILE_APPEND | LOCK_EX);

$_SESSION['last_contact_time'] = $now;

respond_contact(
    true,
    'Thank you, ' . $name . '! Your message has been received. I will get back to you soon.',
    200,
    $isAjax
);

