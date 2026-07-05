# NOTES

## What was finished
- **Task 1** — `speaker` CPT (title + portrait featured image) with native meta boxes for Job Title and Organization (nonce-verified, sanitized save); responsive 3/2/1-column card grid on `front-page.php` via `WP_Query`; af.net design language extracted from the live site (Lexend, navy `#000b33`, crimson `#e21e51`, asymmetric 20px portrait corners, scale/lift hover); edge cases handled (initials placeholder for missing portraits, fields skipped when empty, "coming soon" empty state); all assets via `wp_enqueue_scripts`, all output escaped, everything `aifod_`-prefixed.
- **Task 2A** — "Filter by Organization" dropdown built dynamically (`SELECT DISTINCT` on postmeta, prepared query); selection re-queries the DB server-side through `admin-ajax.php` and swaps in server-rendered card HTML — no page reload, no front-end hiding.
- **Task 2B** — "Book a Meeting" button on every card opens a modal (Name + Email); submissions saved as `aifod_booking` posts linked to the speaker; admin list shows Speaker (linked), Visitor Name, Email, Date.

## Architectural choices
- **admin-ajax over REST API**: both endpoints are simple form-style POSTs returning rendered HTML/messages; `check_ajax_referer` gives nonce verification in one line and avoids the REST cookie-auth nonce subtleties for logged-out visitors. With more endpoints or a JS framework I would switch to `register_rest_route`.
- **CPT over custom table for bookings**: bookings are low-volume and need an admin list UI — a non-public CPT (`create_posts` disabled, so records only come from the form) gives the list table, search and trash for free. A custom table only wins at high write volume or for reporting queries.
- **Security**: nonces verified server-side on both endpoints; `sanitize_text_field`/`sanitize_email`/`absint` on all input; `is_email()` server-side; speaker existence/status validated; every output escaped (`esc_html`, `esc_attr`, `esc_url`), including admin columns.
- One card partial (`template-parts/speaker-card.php`) is shared by the initial render and the AJAX response, so markup/escaping can never drift.

## With more time
- Pagination / `posts_per_page` cap instead of `-1` once the directory grows.
- Rate-limiting + honeypot on the booking endpoint; email notification to the admin.
- Real portrait art direction (`srcset`), focus trap inside the modal, and prefers-reduced-motion handling for the hover/transition effects.
- PHPCS (WordPress-Extra) run in CI and a couple of integration tests for the AJAX handlers.
