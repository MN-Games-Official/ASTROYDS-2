# Astroyds Production-Ready Website

Welcome to the Astroyds parent-brand website codebase. This repository contains the full production-ready, animation-forward, accessible, and performant web presence built strictly with PHP, HTML5, TailwindCSS (via CDN), and Vanilla JS.

## Architectural Constraints Met
- **Structure:** All public-facing files and scripts are strictly contained within `public_html/`. No executables or helpers exist outside this directory.
- **Backend:** Powered exclusively by PHP (7.4+/8.x). No Node/NPM dependencies required.
- **Security:** No `.htaccess` files are used. Security is handled via server configuration (see `public_html/docs/deploy_vps.md`) and PHP headers (`public_html/src/php/headers.php`).
- **Data Storage:** The contact form stores submissions locally in a secure SQLite database (or flat JSON file) under `public_html/data/`, keeping secrets out of the repository.

## Local Setup & Preview

To preview the website locally, you only need PHP installed on your machine.

1. **Clone the repository:**
   ```bash
   git clone <repository-url>
   cd astroyds
   ```

2. **Configure Environment:**
   Copy the example config to active config:
   ```bash
   cp .env.example .env
   ```
   *Note: Edit `.env` to switch `HERO_CONCEPT` (immersive or serif), set `CLARITY_ID`, or modify the `ADMIN_TOKEN`.*

3. **Start the PHP Built-in Server:**
   The document root *must* be set to `public_html/`.
   ```bash
   php -S localhost:8000 -t public_html
   ```

4. **View Site:**
   Open your browser and navigate to `http://localhost:8000`.

## Testing & CI

All tests and CI scripts are contained within `public_html/`.

- **Run Basic Checks:**
  ```bash
  cd public_html
  ./scripts/run_basic_checks.sh
  ```
- **Run Smoke Tests (against a running server):**
  ```bash
  cd public_html
  ./tests/smoke/smoke-tests.sh http://localhost:8000
  ```

## Admin Dashboard

To view contact form submissions:
1. Navigate to `/admin/view-submissions.php?token=YOUR_ADMIN_TOKEN`
2. Replace `YOUR_ADMIN_TOKEN` with the value set in your `.env` file (or `public_html/config.example.php`).

## Deployment

For deploying to a VPS (e.g., Ubuntu/Debian with Nginx), refer to the detailed instructions in:
`public_html/docs/deploy_vps.md`

**Crucial Deployment Notes:**
- Ensure your web server configuration points its `root` directive directly to the `public_html/` folder.
- Ensure the `public_html/data/` directory is writable by the web server user (e.g., `www-data`).
- Protect the `public_html/data/` directory from direct web access via your server block configuration.

## Features Included
- **Two Hero Concepts:** Toggle between `immersive` (particles) and `serif` (minimal) via config.
- **Accessible & Performant:** Semantic HTML, ARIA considerations, responsive images, and deferred animations respecting `prefers-reduced-motion`.
- **Privacy First:** Cookie consent banner gating Microsoft Clarity analytics, with GDPR-friendly privacy policies pre-filled.
- **Secure Endpoint:** CSRF-protected contact form with IP rate limiting and robust server-side sanitization.
- **PWA Ready:** Manifest and Service Worker included.
- **SEO Ready:** Sitemap generator, robots.txt, dynamic meta tags, and schema.org JSON-LD structured data.