<?php
declare(strict_types=1);

/**
 * Reusable <head> component with SEO, Open Graph, Fonts, and Theme initialization.
 * Expects optional $pageTitle and $pageDescription variables.
 */

$metaTitle = $pageTitle ?? SITE_TITLE;
$metaDescription = $pageDescription ?? SITE_DESCRIPTION;
?>
<!DOCTYPE html>
<html lang="en" data-theme="dark">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($metaTitle) ?></title>
    <meta name="description" content="<?= e($metaDescription) ?>">
    <meta name="author" content="<?= e(SITE_NAME) ?>">

    <!-- Open Graph Metadata -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="<?= e($metaTitle) ?>">
    <meta property="og:description" content="<?= e($metaDescription) ?>">
    <?php if (SITE_URL !== ''): ?>
    <meta property="og:url" content="<?= e(SITE_URL) ?>">
    <?php endif; ?>

    <!-- Twitter Card -->
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="<?= e($metaTitle) ?>">
    <meta name="twitter:description" content="<?= e($metaDescription) ?>">

    <!-- Favicon -->
    <link rel="icon" type="image/svg+xml" href="assets/images/favicon.svg">

    <!-- Typography: Inter & JetBrains Mono -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&family=JetBrains+Mono:wght@400;500&display=swap" rel="stylesheet">

    <!-- Prevent theme flicker before CSS renders -->
    <script>
        (function () {
            try {
                var saved = localStorage.getItem('portfolio-theme');
                if (saved === 'light' || saved === 'dark') {
                    document.documentElement.setAttribute('data-theme', saved);
                }
            } catch (e) {}
        })();
    </script>

    <!-- Stylesheets -->
<link rel="stylesheet" href="/Portfolio/assets/css/style.css">
<link rel="stylesheet" href="/Portfolio/assets/css/responsive.css">
</head>
<body>
    <a class="skip-link" href="#main-content">Skip to main content</a>

