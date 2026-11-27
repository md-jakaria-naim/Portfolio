# MD. Jakaria Naim — Developer Portfolio

A clean, recruiter-focused personal portfolio built with **HTML5, CSS3, JavaScript, and PHP**.

## Structure

- `index.php` — Main portfolio page (Hero, About, Skills, Featured Projects, More Projects, Education, Achievements, GitHub, Contact).
- `project.php` — Reusable dynamic case-study page (`project.php?id=cricketiq`).
- `contact.php` — Server-side contact form handler (CSRF protection, honeypot spam guard, rate limiting, validation, and local log fallback).
- `download-cv.php` — CV PDF download endpoint.
- `config/config.php` — Site constants, social URLs, and escaping/CSRF helpers.
- `data/` — Structured PHP arrays for profile, education, achievements, skills, and projects.
- `includes/` — Reusable layout partials (`head.php`, `navbar.php`, `project-card.php`, `footer.php`).
- `assets/` — Stylesheets (`style.css`, `responsive.css`), `js/main.js`, SVG previews, and `cv/`.

## Setup & Customization

1. **Add your CV PDF**: Place your resume at `assets/cv/MD_Jakaria_Naim_CV.pdf`.
2. **Add Live Demo / Repo Links**: Update `demo` and `github` URLs in `data/projects.php`. Replace `[ADD LIVE DEMO LINK]` when ready.
3. **Swap Project Screenshots**: Replace `assets/images/projects/nityobazar.svg`, `cricketiq.svg`, and `vitaguard.svg` with your own PNG/WebP screenshots and update the paths in `data/projects.php`.
4. **Run Locally**:
   ```bash
   php -S localhost:8000
   ```
   Then open `http://localhost:8000` in your browser.

