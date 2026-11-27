
<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config/config.php';
require_once dirname(__DIR__) . '/data/profile.php';
require_once dirname(__DIR__) . '/data/skills.php';
require_once dirname(__DIR__) . '/data/projects.php';
require_once dirname(__DIR__) . '/includes/project-card.php';

$isHome = true;

$featuredProjects = array_filter(
    $projects,
    static fn(array $p): bool => !empty($p['featured'])
);

$moreProjects = array_filter(
    $projects,
    static fn(array $p): bool => empty($p['featured'])
);

require dirname(__DIR__) . '/includes/head.php';
require dirname(__DIR__) . '/includes/navbar.php';
?>

<main id="main-content">

    <!-- 1. HERO SECTION -->
    <section class="hero section" aria-labelledby="hero-heading">
        <div class="container hero-grid">

            <div class="hero-content">
                <div class="status-badge">
                    <span class="status-dot" aria-hidden="true"></span>
                    <span><?= e($profile['status']) ?></span>
                </div>

                <h1 id="hero-heading" class="hero-title">
                    <?= e($profile['name']) ?>
                </h1>

                <p class="hero-role"><?= e($profile['headline']) ?></p>
                <p class="hero-statement"><?= e($profile['hero_statement']) ?></p>
                <p class="hero-summary"><?= e($profile['hero_summary']) ?></p>

                <div class="hero-cta">
                    <a href="#projects" class="btn btn-primary">
                        View Projects
                        <svg width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M5 12h14"/>
                            <path d="m12 5 7 7-7 7"/>
                        </svg>
                    </a>

                    <a href="download-cv.php" class="btn btn-secondary">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/>
                            <polyline points="7 10 12 15 17 10"/>
                            <line x1="12" x2="12" y1="15" y2="3"/>
                        </svg>
                        Download CV
                    </a>
                </div>

                <div class="hero-links">
                    <a href="<?= e(GITHUB_URL) ?>" target="_blank"
                       rel="noopener noreferrer" class="text-link">
                        <svg width="16" height="16" viewBox="0 0 24 24"
                             fill="none" stroke="currentColor" stroke-width="2"
                             stroke-linecap="round" stroke-linejoin="round"
                             aria-hidden="true">
                            <path d="M15 22v-4a4.8 4.8 0 0 0-1-3.5c3 0 6-2 6-5.5.08-1.25-.27-2.48-1-3.5.28-1.15.28-2.35 0-3.5 0 0-1 0-3 1.5-2.64-.5-5.36-.5-8 0C6 2 5 2 5 2c-.3 1.15-.3 2.35 0 3.5A5.403 5.403 0 0 0 4 9c0 3.5 3 5.5 6 5.5-.39.49-.68 1.05-.85 1.65-.17.6-.22 1.23-.15 1.85v4"/>
                            <path d="M9 18c-4.51 2-5-2-7-2"/>
                        </svg>
                        GitHub
                    </a>

                    <span class="link-sep" aria-hidden="true">/</span>

                    <a href="<?= e(LINKEDIN_URL) ?>" target="_blank"
                       rel="noopener noreferrer" class="text-link">
                        LinkedIn
                    </a>

                    <span class="link-sep" aria-hidden="true">/</span>

                    <a href="mailto:<?= e(CONTACT_EMAIL) ?>" class="text-link">
                        <?= e(CONTACT_EMAIL) ?>
                    </a>
                </div>
            </div>

            <!-- Developer Profile Card -->
            <aside class="hero-visual" aria-label="Developer Summary Card">
                <div class="code-card">

                    <div class="code-card-header">
                        <div class="window-dots" aria-hidden="true">
                            <span></span><span></span><span></span>
                        </div>
                        <span class="code-filename">developer.json</span>
                    </div>

                    <pre class="code-card-body"><code>{
  <span class="tok-key">"name"</span>: <span class="tok-str">"MD. Jakaria Naim"</span>,
  <span class="tok-key">"degree"</span>: <span class="tok-str">"B.Sc. in CSE (AIUB)"</span>,
  <span class="tok-key">"focus"</span>: [
    <span class="tok-str">"Full-Stack Web Apps"</span>,
    <span class="tok-str">"Database Systems"</span>,
    <span class="tok-str">"Applied AI / ML"</span>
  ],
  <span class="tok-key">"stack"</span>: [<span class="tok-str">"PHP"</span>, <span class="tok-str">"Python"</span>, <span class="tok-str">"FastAPI"</span>, <span class="tok-str">"PostgreSQL"</span>, <span class="tok-str">"MySQL"</span>],
  <span class="tok-key">"seeking"</span>: <span class="tok-str">"Software / Web / AI-ML Internship"</span>
}</code></pre>

                </div>
            </aside>

        </div>
    </section>

    <!-- 2. ABOUT SECTION -->
    <section id="about" class="section section-alt"
             aria-labelledby="about-heading">
        <div class="container">

            <div class="section-header reveal">
                <span class="section-eyebrow">About</span>
                <h2 id="about-heading" class="section-title">
                    Background &amp; Engineering Focus
                </h2>
            </div>

            <div class="about-grid">

                <div class="about-text reveal">
                    <?php foreach ($profile['about_paragraphs'] as $paragraph): ?>
                        <p><?= e($paragraph) ?></p>
                    <?php endforeach; ?>
                </div>

                <div class="quick-info-grid reveal">
                    <?php foreach ($profile['quick_info'] as $info): ?>
                        <div class="info-card">
                            <span class="info-label"><?= e($info['label']) ?></span>
                            <strong class="info-value"><?= e($info['value']) ?></strong>
                            <span class="info-sub"><?= e($info['sub']) ?></span>
                        </div>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- 3. SKILLS SECTION -->
    <section id="skills" class="section" aria-labelledby="skills-heading">
        <div class="container">

            <div class="section-header reveal">
                <span class="section-eyebrow">Skills</span>
                <h2 id="skills-heading" class="section-title">Technical Toolkit</h2>
                <p class="section-subtitle">
                    Languages, frameworks, databases, and CS fundamentals.
                </p>
            </div>

            <div class="skills-grid">
                <?php foreach ($skillCategories as $group): ?>
                    <div class="skill-card reveal">
                        <h3 class="skill-category"><?= e($group['category']) ?></h3>

                        <ul class="skill-list">
                            <?php foreach ($group['items'] as $skill): ?>
                                <li class="skill-badge"><?= e($skill) ?></li>
                            <?php endforeach; ?>
                        </ul>
                    </div>
                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- 4. FEATURED PROJECTS SECTION -->
    <section id="projects" class="section section-alt"
             aria-labelledby="projects-heading">
        <div class="container">

            <div class="section-header reveal">
                <span class="section-eyebrow">Featured Work</span>
                <h2 id="projects-heading" class="section-title">Featured Projects</h2>
                <p class="section-subtitle">
                    Full-stack web, database, and machine learning applications.
                </p>
            </div>

            <div class="featured-projects-grid">
                <?php foreach ($featuredProjects as $project): ?>
                    <?php render_project_card($project, true); ?>
                <?php endforeach; ?>
            </div>

            <!-- More Projects -->
            <div class="more-projects-block">

                <div class="subsection-header reveal">
                    <h3 class="subsection-title">More Projects</h3>
                    <p class="subsection-subtitle">
                        REST API and OOP software projects.
                    </p>
                </div>

                <div class="more-projects-grid">
                    <?php foreach ($moreProjects as $project): ?>
                        <?php render_project_card($project, false); ?>
                    <?php endforeach; ?>
                </div>

            </div>
        </div>
    </section>

    <!-- 5. EDUCATION SECTION -->
    <section id="education" class="section"
             aria-labelledby="education-heading">
        <div class="container">

            <div class="section-header reveal">
                <span class="section-eyebrow">Education</span>
                <h2 id="education-heading" class="section-title">
                    Academic Background
                </h2>
            </div>

            <div class="education-timeline">
                <?php foreach ($education as $edu): ?>

                    <article class="edu-card <?= !empty($edu['is_primary']) ? 'edu-card--primary' : '' ?> reveal">

                        <div class="edu-top">
                            <div>
                                <h3 class="edu-institution">
                                    <?= e($edu['institution']) ?>
                                </h3>
                                <p class="edu-degree"><?= e($edu['degree']) ?></p>
                            </div>

                            <div class="edu-meta">
                                <span class="edu-period"><?= e($edu['period']) ?></span>
                                <span class="edu-grade"><?= e($edu['grade']) ?></span>
                            </div>
                        </div>

                        <?php if (!empty($edu['highlights'])): ?>
                            <ul class="edu-highlights">
                                <?php foreach ($edu['highlights'] as $item): ?>
                                    <li><?= e($item) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>

                    </article>

                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- 6. ACHIEVEMENTS & ACTIVITIES SECTION -->
    <section id="achievements" class="section section-alt"
             aria-labelledby="achievements-heading">
        <div class="container">

            <div class="section-header reveal">
                <span class="section-eyebrow">Recognition</span>
                <h2 id="achievements-heading" class="section-title">
                    Achievements &amp; Activities
                </h2>
            </div>

            <div class="achievements-layout">

                <div class="achievements-group">
                    <h3 class="group-label reveal">Academic Honors</h3>

                    <div class="achievements-grid">
                        <?php foreach ($achievements as $ach): ?>

                            <article class="achievement-card reveal">
                                <div class="achievement-header">
                                    <span class="achievement-type"><?= e($ach['type']) ?></span>
                                    <span class="achievement-period"><?= e($ach['period']) ?></span>
                                </div>

                                <h4 class="achievement-title"><?= e($ach['title']) ?></h4>
                                <p class="achievement-org"><?= e($ach['organization']) ?></p>
                                <p class="achievement-detail"><?= e($ach['detail']) ?></p>
                            </article>

                        <?php endforeach; ?>
                    </div>
                </div>

                <div class="activities-group">
                    <h3 class="group-label reveal">
                        Certifications &amp; Campus Activities
                    </h3>

                    <div class="activities-grid">
                        <?php foreach ($activities as $act): ?>

                            <article class="achievement-card achievement-card--compact reveal">
                                <div class="achievement-header">
                                    <span class="achievement-type"><?= e($act['type']) ?></span>
                                </div>

                                <h4 class="achievement-title"><?= e($act['title']) ?></h4>
                                <p class="achievement-org"><?= e($act['organization']) ?></p>
                                <p class="achievement-detail"><?= e($act['detail']) ?></p>
                            </article>

                        <?php endforeach; ?>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- 7. GITHUB / CODING SECTION -->
    <section id="github" class="section" aria-labelledby="github-heading">
        <div class="container">

            <div class="github-header-row reveal">
                <div>
                    <span class="section-eyebrow">Open Source &amp; Practice</span>

                    <h2 id="github-heading" class="section-title">
                        Building, Learning &amp; Experimenting Through Code
                    </h2>

                    <p class="section-subtitle">
                        I use GitHub to build projects, experiment with technologies,
                        and continuously improve my development skills.
                    </p>
                </div>

                <a href="<?= e(GITHUB_URL) ?>" target="_blank"
                   rel="noopener noreferrer" class="btn btn-secondary">
                    View GitHub Profile
                </a>
            </div>

            <div class="repo-grid">
                <?php foreach ($selectedRepositories as $repo): ?>

                    <article class="repo-card reveal">

                        <div class="repo-top">
                            <h3 class="repo-name">
                                <?= e($repo['name']) ?>
                            </h3>

                            <a href="<?= e($repo['url']) ?>" target="_blank"
                               rel="noopener noreferrer" class="repo-link"
                               aria-label="Open <?= e($repo['name']) ?> on GitHub">
                                Code &rarr;
                            </a>
                        </div>

                        <p class="repo-desc">
                            <?= e($repo['description']) ?>
                        </p>

                        <div class="tech-tags">
                            <?php foreach ($repo['technologies'] as $tech): ?>
                                <span class="tech-tag"><?= e($tech) ?></span>
                            <?php endforeach; ?>
                        </div>

                    </article>

                <?php endforeach; ?>
            </div>

        </div>
    </section>

    <!-- 8. CONTACT SECTION -->
    <section id="contact" class="section section-alt"
             aria-labelledby="contact-heading">
        <div class="container">

            <div class="contact-grid">

                <div class="contact-info reveal">
                    <span class="section-eyebrow">Contact</span>

                    <h2 id="contact-heading" class="section-title">
                        Let's Build Something Together
                    </h2>

                    <p class="contact-lead">
                        Open to Web Development, Software Development,
                        and AI/ML internships.
                    </p>

                    <ul class="contact-details">

                        <li>
                            <span class="contact-label">Email</span>
                            <a href="mailto:<?= e(CONTACT_EMAIL) ?>"
                               class="contact-value">
                                <?= e(CONTACT_EMAIL) ?>
                            </a>
                        </li>

                        <li>
                            <span class="contact-label">GitHub</span>
                            <a href="<?= e(GITHUB_URL) ?>" target="_blank"
                               rel="noopener noreferrer" class="contact-value">
                                github.com/md-jakaria-naim
                            </a>
                        </li>

                        <li>
                            <span class="contact-label">LinkedIn</span>
                            <a href="<?= e(LINKEDIN_URL) ?>" target="_blank"
                               rel="noopener noreferrer" class="contact-value">
                                linkedin.com/in/md-jakaria-naim
                            </a>
                        </li>

                        <li>
                            <span class="contact-label">Location</span>
                            <span class="contact-value">
                                <?= e(LOCATION_TEXT) ?>
                            </span>
                        </li>

                    </ul>
                </div>

                <!-- Web3Forms Contact Form -->
                <div class="contact-form-wrapper reveal">

                    <form id="contact-form"
                          class="contact-form"
                          action="https://api.web3forms.com/submit"
                          method="POST"
                          novalidate>

                        <!-- Replace with your NEW Web3Forms Access Key -->
                        <input type="hidden"
                               name="access_key"
                               value="YOUR_NEW_ACCESS_KEY">

                        <input type="hidden"
                               name="subject"
                               value="New Portfolio Inquiry">

                        <input type="hidden"
                               name="from_name"
                               value="Jakaria's Portfolio">

                        <!-- Web3Forms Honeypot -->
                        <input type="checkbox"
                               name="botcheck"
                               style="display:none;">

                        <div id="form-feedback"
                             class="form-alert"
                             role="status"
                             aria-live="polite"
                             hidden>
                        </div>

                        <div class="form-group">
                            <label for="contact-name">
                                Name <span aria-hidden="true">*</span>
                            </label>

                            <input
                                type="text"
                                id="contact-name"
                                name="name"
                                required
                                maxlength="100"
                                placeholder="Your name"
                            >
                        </div>

                        <div class="form-group">
                            <label for="contact-email">
                                Email <span aria-hidden="true">*</span>
                            </label>

                            <input
                                type="email"
                                id="contact-email"
                                name="email"
                                required
                                maxlength="150"
                                placeholder="you@company.com"
                            >
                        </div>

                        <div class="form-group">
                            <label for="contact-message">
                                Message <span aria-hidden="true">*</span>
                            </label>

                            <textarea
                                id="contact-message"
                                name="message"
                                rows="5"
                                required
                                maxlength="2000"
                                placeholder="Tell me about the role, team, or project..."
                            ></textarea>
                        </div>

                        <button type="submit"
                                class="btn btn-primary btn-full"
                                id="contact-submit">
                            Send Message
                        </button>

                    </form>

                </div>
            </div>
        </div>
    </section>

</main>

<?php require dirname(__DIR__) . '/includes/footer.php'; ?>
