<?php
declare(strict_types=1);

/**
 * Minimal Footer Component
 */
?>
<footer class="site-footer">
    <div class="container footer-inner">
        <div class="footer-identity">
            <p class="footer-name"><?= e(SITE_NAME) ?></p>
            <p class="footer-role">Computer Science &amp; Engineering Student</p>
        </div>

        <nav class="footer-links" aria-label="Social Links">
            <a href="<?= e(GITHUB_URL) ?>" target="_blank" rel="noopener noreferrer">GitHub</a>
            <span aria-hidden="true">&middot;</span>
            <a href="<?= e(LINKEDIN_URL) ?>" target="_blank" rel="noopener noreferrer">LinkedIn</a>
            <span aria-hidden="true">&middot;</span>
            <a href="mailto:<?= e(CONTACT_EMAIL) ?>">Email</a>
        </nav>

        <p class="footer-copy">&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
    </div>
</footer>

<button type="button" class="back-to-top" id="back-to-top" aria-label="Back to top" title="Back to top">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m18 15-6-6-6 6"/></svg>
</button>

<div class="lightbox" id="image-lightbox" role="dialog" aria-modal="true" aria-labelledby="lightbox-caption" hidden>
    <button type="button" class="lightbox-close" id="lightbox-close" aria-label="Close full image">&times;</button>
    <div class="lightbox-content">
        <img src="" alt="" id="lightbox-img">
        <p class="lightbox-caption" id="lightbox-caption"></p>
    </div>
</div>

<script src="/assets/js/main.js" defer></script>
</body>
</html>

