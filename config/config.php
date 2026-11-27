<?php
declare(strict_types=1);

/**
 * Application Configuration
 *
 * Centralizes site metadata, social links, contact settings, and helper functions.
 * Keep sensitive mail/SMTP credentials in environment variables in production.
 */

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

define('SITE_NAME', 'MD. Jakaria Naim');
define('SITE_TITLE', 'MD. Jakaria Naim | CSE Student & Junior Full-Stack Developer');
define('SITE_DESCRIPTION', 'Portfolio of MD. Jakaria Naim, Computer Science & Engineering student at AIUB building web applications, database-driven software, and AI/ML projects. Open to internships.');
define('SITE_URL', ''); // Optional: Set to your production URL, e.g., 'https://jakarianaim.dev'

// Contact & Social Configuration
define('CONTACT_EMAIL', 'jakarianaim12@gmail.com');
define('GITHUB_URL', 'https://github.com/md-jakaria-naim');
define('LINKEDIN_URL', 'https://www.linkedin.com/in/md-jakaria-naim/');
define('LOCATION_TEXT', 'Dhaka, Bangladesh');

// CV File Path (relative to project root)
define('CV_FILE_PATH', __DIR__ . '/../assets/cv/MD_Jakaria_Naim_CV.pdf');
define('CV_DOWNLOAD_NAME', 'MD_Jakaria_Naim_CV.pdf');

// Contact Form Storage Fallback (used when PHP mail() is unavailable locally)
define('CONTACT_LOG_FILE', __DIR__ . '/../data/messages.log');

/**
 * Escape HTML output safely.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/**
 * Generate or retrieve a session CSRF token.
 */
function get_csrf_token(): string
{
    if (empty($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

/**
 * Verify a submitted CSRF token.
 */
function verify_csrf_token(?string $token): bool
{
    if (empty($_SESSION['csrf_token']) || empty($token)) {
        return false;
    }
    return hash_equals($_SESSION['csrf_token'], $token);
}

/**
 * Check whether a URL is a real link (not empty or a placeholder).
 */
function has_valid_url(?string $url): bool
{
    if ($url === null) {
        return false;
    }
    $trimmed = trim($url);
    return $trimmed !== '' && !str_starts_with($trimmed, '[ADD');
}

