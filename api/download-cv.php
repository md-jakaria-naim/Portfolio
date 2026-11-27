<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';

/**
 * CV Download Endpoint
 * Streams the PDF if available; otherwise renders a clean notice.
 */

if (is_file(CV_FILE_PATH) && is_readable(CV_FILE_PATH)) {
    header('Content-Description: File Transfer');
    header('Content-Type: application/pdf');
    header('Content-Disposition: attachment; filename="' . CV_DOWNLOAD_NAME . '"');
    header('Content-Length: ' . filesize(CV_FILE_PATH));
    header('Cache-Control: private, max-age=0, must-revalidate');
    readfile(CV_FILE_PATH);
    exit;
}

$isHome = false;
$pageTitle = 'CV Not Uploaded Yet | ' . SITE_NAME;
$pageDescription = 'CV download endpoint for MD. Jakaria Naim.';
require dirname(__DIR__) . '/includes/head.php';
require dirname(__DIR__) . '/includes/navbar.php';
?>

<main id="main-content" class="case-study-page">
    <div class="container">
        <section class="not-found-card">
            <h1>CV File Pending</h1>
            <p>
                Place your latest CV PDF at <code>assets/cv/MD_Jakaria_Naim_CV.pdf</code> to enable instant one-click downloads.
            </p>
            <a href="index.php" class="btn btn-primary">Return to Portfolio</a>
        </section>
    </div>
</main>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>

