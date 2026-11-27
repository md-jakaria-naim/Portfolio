
<?php
declare(strict_types=1);
echo '<!-- PROJECT CARD FILE LOADED -->';

/**
 * Reusable Project Card Renderer
 * Supports:
 * - XAMPP root: /Portfolio/
 * - XAMPP API:  /Portfolio/api/
 * - Production root: /
 */

function render_project_card(array $project, bool $isFeatured = true): void
{
    $id = (string) ($project['id'] ?? '');
    $title = (string) ($project['title'] ?? '');
    $subtitle = (string) ($project['subtitle'] ?? '');
    $category = (string) ($project['category'] ?? '');
    $description = (string) ($project['description'] ?? '');

    $github = (string) ($project['github'] ?? '');
    $demo = (string) ($project['demo'] ?? '');

    $hasDemo = has_valid_url($demo);

    /*
     * Determine application base URL.
     */
    $scriptPath = str_replace(
        '\\',
        '/',
        (string) ($_SERVER['SCRIPT_NAME'] ?? '/index.php')
    );

    $scriptDirectory = rtrim(dirname($scriptPath), '/');

    if (basename($scriptDirectory) === 'api') {
        $basePath = rtrim(dirname($scriptDirectory), '/');
    } else {
        $basePath = $scriptDirectory;
    }

    if ($basePath === '/' || $basePath === '.') {
        $basePath = '';
    }

    /*
     * Resolve project image URL.
     */
    $rawImage = trim((string) ($project['image'] ?? ''));

    $imagePath = '';

    if ($rawImage !== '') {
        if (preg_match('~^(https?://|data:)~i', $rawImage)) {
            $imagePath = $rawImage;
        } elseif (str_starts_with($rawImage, '/')) {
            $imagePath = $rawImage;
        } else {
            $imagePath = $basePath . '/' . ltrim($rawImage, '/');
        }
    }

    /*
     * Case study URL.
     */
    $caseStudyUrl = $basePath . '/project.php?id=' . rawurlencode($id);

    /*
     * Escape output.
     */
    $safeId = e($id);
    $safeTitle = e($title);
    $safeSubtitle = e($subtitle);
    $safeCategory = e($category);
    $safeDescription = e($description);

    $safeImage = e($imagePath);
    echo '<!-- DEBUG IMAGE PATH: ' . htmlspecialchars($imagePath, ENT_QUOTES, 'UTF-8') . ' -->';
    $safeImageAlt = e((string) ($project['image_alt'] ?? $title));

    $safeGithub = e($github);
    $safeDemo = e($demo);
    $safeCaseStudy = e($caseStudyUrl);
    ?>

    <?php if ($isFeatured): ?>

    <article class="project-card project-card--featured reveal">

        <div class="project-media">

            <?php if ($imagePath !== ''): ?>

                <button
                    type="button"
                    class="project-media-btn"
                    data-lightbox-src="<?= $safeImage ?>"
                    data-lightbox-alt="<?= $safeImageAlt ?>"
                    aria-label="View full screenshot of <?= $safeTitle ?>"
                >
                    <img
                        src="<?= $safeImage ?>"
                        alt="<?= $safeImageAlt ?>"
                        loading="lazy"
                        width="640"
                        height="360"
                    >

                    <span class="project-zoom-hint" aria-hidden="true">
                        View full image
                    </span>
                </button>

            <?php else: ?>

                <div class="project-media-placeholder">
                    <span><?= $safeTitle ?></span>
                </div>

            <?php endif; ?>

            <span class="project-category-badge">
                <?= $safeCategory ?>
            </span>

        </div>

        <div class="project-body">

            <div class="project-header">
                <h3 class="project-title"><?= $safeTitle ?></h3>
                <p class="project-subtitle"><?= $safeSubtitle ?></p>
            </div>

            <p class="project-description">
                <?= $safeDescription ?>
            </p>

            <?php if (!empty($project['features'])): ?>

                <ul class="project-features">

                    <?php foreach ($project['features'] as $feature): ?>
                        <li><?= e((string) $feature) ?></li>
                    <?php endforeach; ?>

                </ul>

            <?php endif; ?>

            <div class="tech-tags" aria-label="Technologies used">

                <?php foreach (($project['technologies'] ?? []) as $tech): ?>
                    <span class="tech-tag"><?= e((string) $tech) ?></span>
                <?php endforeach; ?>

            </div>

            <div class="project-actions">

                <?php if (has_valid_url($github)): ?>

                    <a
                        href="<?= $safeGithub ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-secondary btn-sm"
                    >
                        GitHub
                    </a>

                <?php endif; ?>

                <?php if ($hasDemo): ?>

                    <a
                        href="<?= $safeDemo ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary btn-sm"
                    >
                        Live Demo
                    </a>

                <?php endif; ?>

                <a
                    href="<?= $safeCaseStudy ?>"
                    class="btn btn-ghost btn-sm"
                >
                    Case Study
                </a>

            </div>

        </div>

    </article>

    <?php else: ?>

    <article class="project-card project-card--compact reveal">

        <div class="project-body">

            <div class="project-compact-top">

                <span class="project-category-inline">
                    <?= $safeCategory ?>
                </span>

                <h3 class="project-title"><?= $safeTitle ?></h3>

                <p class="project-subtitle"><?= $safeSubtitle ?></p>

            </div>

            <p class="project-description">
                <?= $safeDescription ?>
            </p>

            <div class="tech-tags" aria-label="Technologies used">

                <?php foreach (($project['technologies'] ?? []) as $tech): ?>
                    <span class="tech-tag"><?= e((string) $tech) ?></span>
                <?php endforeach; ?>

            </div>

            <div class="project-actions">

                <?php if (has_valid_url($github)): ?>

                    <a
                        href="<?= $safeGithub ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-secondary btn-sm"
                    >
                        GitHub
                    </a>

                <?php endif; ?>

                <?php if ($hasDemo): ?>

                    <a
                        href="<?= $safeDemo ?>"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="btn btn-primary btn-sm"
                    >
                        Live Demo
                    </a>

                <?php endif; ?>

                <a
                    href="<?= $safeCaseStudy ?>"
                    class="btn btn-ghost btn-sm"
                >
                    Details
                </a>

            </div>

        </div>

    </article>

    <?php endif;
}
