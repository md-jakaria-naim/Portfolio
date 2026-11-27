<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/data/projects.php';

$projectId = isset($_GET['id']) ? trim((string) $_GET['id']) : '';
$project = $projectId !== '' ? find_project_by_id($projects, $projectId) : null;

$isHome = false;

if ($project === null) {
    http_response_code(404);
    $pageTitle = 'Project Not Found | ' . SITE_NAME;
    $pageDescription = 'The requested project case study could not be found.';
} else {
    $pageTitle = $project['title'] . ' — Case Study | ' . SITE_NAME;
    $pageDescription = $project['description'];
}

require dirname(__DIR__) . '/includes/head.php';
require dirname(__DIR__) . '/includes/navbar.php';
?>

<main id="main-content" class="case-study-page">
    <div class="container">
        <nav class="breadcrumb" aria-label="Breadcrumb">
            <a href="index.php#projects" class="text-link">&larr; Back to Projects</a>
        </nav>

        <?php if ($project === null): ?>
            <section class="not-found-card">
                <h1>Project Not Found</h1>
                <p>The requested project could not be located. Please return to the portfolio to browse all available projects.</p>
                <a href="index.php#projects" class="btn btn-primary">View All Projects</a>
            </section>
        <?php else: ?>
            <?php
            $cs = $project['case_study'] ?? [];
            $hasDemo = has_valid_url($project['demo'] ?? '');
            ?>
            <article class="case-study">
                <header class="case-study-header">
                    <span class="section-eyebrow"><?= e($project['category']) ?></span>
                    <h1 class="case-study-title"><?= e($project['title']) ?></h1>
                    <p class="case-study-subtitle"><?= e($project['subtitle']) ?></p>

                    <div class="case-study-actions">
                        <?php if (has_valid_url($project['github'] ?? '')): ?>
                            <a href="<?= e($project['github']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-secondary">
                                View on GitHub
                            </a>
                        <?php endif; ?>

                        <?php if ($hasDemo): ?>
                            <a href="<?= e($project['demo']) ?>" target="_blank" rel="noopener noreferrer" class="btn btn-primary">
                                Live Demo
                            </a>
                        <?php endif; ?>
                    </div>
                </header>

                <?php if (!empty($project['image'])): ?>
                    <figure class="case-study-media">
                        <button
                            type="button"
                            class="project-media-btn"
                            data-lightbox-src="<?= e($project['image']) ?>"
                            data-lightbox-alt="<?= e($project['image_alt'] ?? $project['title']) ?>"
                            aria-label="View full screenshot of <?= e($project['title']) ?>"
                        >
                            <img
                                src="<?= e($project['image']) ?>"
                                alt="<?= e($project['image_alt'] ?? $project['title']) ?>"
                                width="960"
                                height="540"
                            >
                            <span class="project-zoom-hint" aria-hidden="true">View full image</span>
                        </button>
                    </figure>
                <?php endif; ?>

                <div class="case-study-grid">
                    <div class="case-study-main">
                        <?php if (!empty($cs['overview'])): ?>
                            <section class="case-section">
                                <h2>Project Overview</h2>
                                <p><?= e($cs['overview']) ?></p>
                            </section>
                        <?php endif; ?>

                        <?php if (!empty($cs['problem'])): ?>
                            <section class="case-section">
                                <h2>Problem</h2>
                                <p><?= e($cs['problem']) ?></p>
                            </section>
                        <?php endif; ?>

                        <?php if (!empty($cs['solution'])): ?>
                            <section class="case-section">
                                <h2>Solution</h2>
                                <p><?= e($cs['solution']) ?></p>
                            </section>
                        <?php endif; ?>

                        <?php if (!empty($project['features'])): ?>
                            <section class="case-section">
                                <h2>Key Features</h2>
                                <ul class="case-feature-list">
                                    <?php foreach ($project['features'] as $feature): ?>
                                        <li><?= e($feature) ?></li>
                                    <?php endforeach; ?>
                                </ul>
                            </section>
                        <?php endif; ?>

                        <?php if (!empty($cs['architecture'])): ?>
                            <section class="case-section">
                                <h2>Architecture</h2>
                                <p><?= e($cs['architecture']) ?></p>
                            </section>
                        <?php endif; ?>

                        <?php if (!empty($cs['challenges'])): ?>
                            <section class="case-section">
                                <h2>Technical Challenges</h2>
                                <p><?= e($cs['challenges']) ?></p>
                            </section>
                        <?php endif; ?>
                    </div>

                    <aside class="case-study-sidebar">
                        <div class="sidebar-card">
                            <h3>Technologies Used</h3>
                            <div class="tech-tags">
                                <?php foreach ($project['technologies'] as $tech): ?>
                                    <span class="tech-tag"><?= e($tech) ?></span>
                                <?php endforeach; ?>
                            </div>
                        </div>

                        <div class="sidebar-card">
                            <h3>Interested in my work?</h3>
                            <p>I am open to Software, Web, and AI/ML internship roles.</p>
                            <a href="index.php#contact" class="btn btn-primary btn-full">Get in Touch</a>
                        </div>
                    </aside>
                </div>
            </article>
        <?php endif; ?>
    </div>
</main>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>

