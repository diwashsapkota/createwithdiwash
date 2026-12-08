# Create with Diwash

The live site at [createwithdiwash.com](https://createwithdiwash.com) — a plain PHP + htmx site with no build-time or runtime Node.js dependency, hosted on shared PHP hosting.

This replaced an earlier Next.js version after the account's Hostinger plan hit its Node.js app limit (it already ran five other Node apps for client sites). A static PHP site doesn't count against that limit.

## Structure

- `index.php`, `about/`, `services/`, `portfolio/`, `contact/` — pages, one per route (`/about/` → `about/index.php`, etc.)
- `services/<slug>/` — the 10 service detail pages, each a thin wrapper around `includes/service-page-template.php`
- `includes/` — shared header/footer/nav, the service page template, the contact form partial, the WhatsApp link helper (`whatsapp.php`, the one place for the number), and inline SVG icon helpers
- `data/services.php` — the five goals and their services (the home page, `/services/` and the contact form's Service list all read this), portfolio projects, and image URLs (all Unsplash, free to use)
- `data/services-detail.php` — per-service copy, offerings, and pricing plans
- `assets/js/enquiry.js` — the contact form builds a WhatsApp message in the browser and opens it. The server sends and stores nothing
- `assets/js/services.js` — goal tabs, accordions and search on `/services/`
- `tests/check.php` — small checks for the WhatsApp links and the services data. Run `php tests/check.php`
- `assets/css/styles.css` — compiled Tailwind output, checked in since the live server has no Node runtime to build it
- `assets/js/htmx.min.js` — vendored htmx build (no CDN dependency)

## Editing styles

Tailwind classes are scanned from the `.php` files themselves. After changing markup or `input.css`:

```bash
npm install       # once
npm run build:css # rebuilds assets/css/styles.css
```

## Local preview

No build step needed for the pages themselves — PHP's built-in server is enough:

```bash
php -S localhost:8899
```

## Deploying

The live site is hosted on Hostinger as a plain PHP website (not a Node.js app). Deploys are a zip of this directory (excluding `tailwind.config.js`, `input.css`, `node_modules`, `tests/`, and dotfiles other than the `.htaccess` files) uploaded via Hostinger's static-site deploy, which extracts it straight to the document root.
