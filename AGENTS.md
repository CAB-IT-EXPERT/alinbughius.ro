# Alin Bughiuș website

## Structure

- PHP 8.2+ project. `public/` is the only web document root. Application code and content live in `app/`; hosting uses the sibling private directory `/alinbughius-private/`.
- `app/catalog.php` contains service IDs and prices. `app/service-copy.php` overlays the owner's approved public descriptions, headings and URL slugs. Keep booking IDs unchanged.
- `public/index.php` is the homepage. Dedicated service routes are `public/servicii/<slug>/index.php`, rendered with `app/service-page.php`. Shared booking markup is `app/sections/booking-dialog.php`.
- `app/seo.php` renders metadata and JSON-LD from the same public catalog. Visible FAQs and structured FAQs share `app/faqs.php`.
- The requested public AI guide is `public/agents.md`; it is separate from this development guide. Regenerate discovery files with `php tools/generate-discovery.php YYYY-MM-DD`, using the actual date of a substantive content change.

## Working rules

- Preserve the established cream/botanical visual style, the mobile contact bar, the translucent price panel and the desktop hero fitting within a normal laptop viewport.
- Preserve live booking validation, calendar locking, CRM access and existing Ads destinations unless the user specifically requests changes.
- Track only public pages. GA4 contact events are `phone_click`, `whatsapp_click`, `booking_click`; the last means opening the booking form, not a confirmed appointment. Never include contact/form fields or private tokens in analytics.
- Use one Google tag loader. `?measurement_debug=1` enables GA4 diagnostics and suppresses Ads click conversions for QA.
- Crawl public pages freely, including AI crawlers, while keeping API, admin, storage and confirmation links private. Never expose runtime files, credentials, backups or CRM data.
- Keep public prices, visible copy, metadata, structured data and discovery files consistent. Do not invent a street address, qualifications, reviews, review totals, therapeutic guarantees or ranking promises. Do not add self-serving review markup.
- Preserve HTTPS, non-www canonical URLs, real 404 statuses, and one main H1 per page. Service titles use their own canonical pages rather than extra H1s on the homepage.
- Public styles are generated from the existing ordered CSS sources. After editing any included stylesheet, run `php tools/build-public-css.php` and commit the bundles plus `app/asset-manifest.php`; the content hash invalidates browser caches. Do not edit the bundles directly.
- Public WOFF2 fonts are encoded from the original licensed TTF files. Regenerate with `python tools/build-fonts.py` when a source font changes; this build step needs `fonttools[woff]`, not a production dependency.

## Verification

- Preview: `./tools/run-local.ps1` on `http://127.0.0.1:8077/`.
- Relevant checks: `node tests/measurement-test.mjs`, `node tests/seo-test.mjs`, `node --check public/assets/site.js`, `node --check public/assets/measurement.js`, PHP lint for changed PHP files, and `git diff --check`.
- Check the new service CTA, the service detail page and booking dialog on mobile and laptop. Test tracking with controlled diagnostics and do not submit real bookings or create Ads conversions for QA.
- Public discovery checks: sitemap XML, canonical page status/title/H1, JSON-LD parse, internal links, robots permissions, and denied private files.
- For hosting changes, back up only affected files and verify remote contents before replacing them. Do not replace private configuration or touch other domains.
