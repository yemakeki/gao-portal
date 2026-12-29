# GAO Adventist Church website

A single-page PHP 8+ website with no database, no framework, and no build step.
Content lives in plain PHP files in `data/`.

Point the printed QR code at the site root (for example `https://example.org/`).
There is no QR image on the website itself.

## Run locally

With XAMPP PHP on Windows:

```powershell
& C:\xampp\php\php.exe -S 127.0.0.1:8080 -t public
```

Then open `http://127.0.0.1:8080`. Any PHP 8+ CLI works the same way.
For live hosting, point the web server document root at the `public/` folder.

## Deploy on Vercel

`api/index.php` is the entry router; `vercel.json` uses the community
`vercel-php@0.9.0` runtime (PHP 8.5) and routes `/assets/*` straight to
`public/assets/*` as static files. Everything else renders `public/index.php`.

- Push this folder to GitHub and import the repo in Vercel (Framework Preset:
  **Other**, Root Directory: project root, Build Command and Output Directory:
  leave blank). Vercel picks up `vercel.json` automatically.
- Vercel's filesystem is read-only/ephemeral, so do not write to `data/` there.
  There is currently no form on the site, so nothing writes to disk. If a form is
  added later, use a free form endpoint such as **Formspree** or **Resend** (via a
  server-side fetch with an environment variable) instead of `requests.jsonl`.
- `vercel-php` is a community runtime, not an official Vercel runtime; Vercel's
  own recommendation for new PHP projects is a Docker/FrankenPHP container.

## Edit content (volunteers)

- `config.php` — church name, address, phone, email, social links.
- `data/site.php` — hero text, scripture quote, mission, vision.
- `data/services.php` — weekly service times shown in two places.
- `data/livestreams.php` — live link and past recordings.
- `data/directory.php` — 12 pastoral staff cards plus 8 Associate Elders and 12
  Church Board Members revealed by the "See other church board members:" toggle.
  Each entry supports `name`, `role`, `image`, and `description`; a non-empty
  description enables the card's flip.

Each file returns a PHP array with short comments. Save the file and refresh the
page; no publish step is needed.

## Design notes

- Layout: open editorial canvas with full-bleed bands, asymmetric split columns,
  hairline dividers, offset display type, and no bordered cards or filled boxes.
  The scripture quote lives in `data/site.php` and appears inside Mission & Vision.
- Palette (light): `#0e2848`, `#843694`, `#53459b`, `#3e5d9f`, `#498f96`, `#cc86b9`.
  Mauve (`#cc86b9`) is used as text only on navy (`#0e2848`) for contrast.
- Palette (dark): `#031429`, `#52235b`, `#312762`, `#1a2e59`, `#1c5157`, `#84326d`
  (navy, purple, indigo, steel, teal, mauve). Overrides live in `html[data-theme="dark"]`.
- Light / dark mode: one press of the sun/moon button in the header switches
  themes; the choice is saved in the visitor's browser (`gao-theme`).
- Font: Montserrat 400/500/600/700, self-hosted in `public/assets/fonts/`.
- `public/index.php` includes the partials in page order.
