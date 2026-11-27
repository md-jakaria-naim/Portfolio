<?php
declare(strict_types=1);

/**
 * Sticky Responsive Navbar Component
 * Uses $isHome (bool) to keep anchor links working from both index.php and subpages.
 */

$navPrefix = (!empty($isHome)) ? '' : 'index.php';
?>
<header class="site-header" id="top">
    <div class="container nav-container">
        <a href="index.php" class="nav-brand" aria-label="<?= e(SITE_NAME) ?> Home">
            <span class="brand-mark" aria-hidden="true">&lt;/&gt;</span>
            <span class="brand-name">MD. JAKARIA NAIM</span>
        </a>

        <nav class="nav-menu" id="nav-menu" aria-label="Primary Navigation">
            <ul class="nav-links">
                <li><a href="<?= $navPrefix ?>#about" class="nav-link">About</a></li>
                <li><a href="<?= $navPrefix ?>#skills" class="nav-link">Skills</a></li>
                <li><a href="<?= $navPrefix ?>#projects" class="nav-link">Projects</a></li>
                <li><a href="<?= $navPrefix ?>#education" class="nav-link">Education</a></li>
                <li><a href="<?= $navPrefix ?>#achievements" class="nav-link">Achievements</a></li>
                <li><a href="<?= $navPrefix ?>#contact" class="nav-link">Contact</a></li>
            </ul>

            <div class="nav-actions">
                <a href="<?= e(GITHUB_URL) ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" aria-label="GitHub Profile" title="GitHub">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/><path d="M9 18c-4.51 2-5-2-7-2"/></svg>
                </a>
                <a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer" class="icon-btn" aria-label="LinkedIn Profile" title="LinkedIn">
                    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 8a6 6 0 0 1 6 6v7h-4v-7a2 2 0 0 0-2-2 2 2 0 0 0-2 2v7h-4v-7a6 6 0 0 1 6-6z"/><rect width="4" height="12" x="2" y="9"/><circle cx="4" cy="4" r="2"/></svg>
                </a>
                <button type="button" class="icon-btn theme-toggle" id="theme-toggle" aria-label="Toggle color theme" title="Toggle Dark/Light Theme">
                    <svg class="icon-sun" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>
                    <svg class="icon-moon" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>
                </button>
                <a href="download-cv.php" class="btn btn-primary btn-sm">Download CV</a>
            </div>
        </nav>

        <button type="button" class="nav-toggle" id="nav-toggle" aria-label="Toggle navigation menu" aria-expanded="false" aria-controls="nav-menu">
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
            <span class="hamburger-line"></span>
        </button>
    </div>
</header>

