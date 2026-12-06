# Brightwell Home Cleaning — website

A custom WordPress block theme and blocks plugin for a UK home-cleaning company
in Kingston upon Thames.

**The site is enquiry-only.** There is no online booking, no payment, no cart,
no customer login and no WooCommerce. Every call to action leads to a quote
form. The customer journey is:

> form → fixed price by email within 1 working day → reply to agree a day →
> pay the cleaner directly

Please keep it that way. Words like "book online", "pay online", "card" and
"checkout" must not appear anywhere on the site.

---

## What is in this repository

| Path | What it is |
|---|---|
| `theme/brightwell/` | The custom block theme. All design tokens live in `theme.json`. |
| `plugin/brightwell-blocks/` | The custom blocks plugin, built with `@wordpress/scripts`. |
| `patterns/` (in the theme) | Every page section, as an editable block pattern. |
| `scripts/` | Rebuilds the whole site from nothing. See below. |
| `mu-plugins/` | Must-use plugins, mapped into `wp-content/mu-plugins`. |
| `assets/figma/` | Images exported from the Figma file. |
| `exports/` | Database and uploads exports for moving to staging. |
| `docs/` | Working notes, decisions and design references. |

No page builder is used — no Elementor, Divi or WPBakery. Sections are block
patterns so the client can edit them in the block editor.

## Running the site locally

You need **Docker** (running), **Node 20+** and **Git**.

```bash
npm install
./scripts/setup.sh
```

That starts WordPress, applies every setting and brings up the local mail
catcher. When it finishes:

| | |
|---|---|
| Site | http://localhost:8888 |
| Admin | http://localhost:8888/wp-admin — `admin` / `password` |
| Email | http://localhost:8026 (Mailpit — catches every email this site sends) |

This machine already runs its own Mailpit on port 8025. That one is left alone;
this project starts a separate Mailpit container on **8026**, publishing no SMTP
port at all — only the WordPress container talks to it, over the Docker network
as `mailpit:1025`.

Day to day:

```bash
npm start            # start WordPress
npm stop             # stop it
npm run wp -- <args> # run WP-CLI, e.g. npm run wp -- plugin list
npm run logs         # tail the container logs
npm run clean        # reset the database
```

### Screenshots

Every phase is checked against the Figma frames with Playwright, not by eye:

```bash
node scripts/shot.mjs /services/ironing --out ironing --viewport desktop --full
```

Viewports are `desktop` (1440px, the Figma desktop frame), `tablet` (1024px) and
`mobile` (390px). Images land in `docs/screenshots/`. The script also reports
console errors and any request that returned 400 or worse, so a broken page
cannot pass as a clean screenshot.

### Rebuilding from scratch

`./scripts/setup.sh --fresh` destroys the local database and uploads, then
rebuilds everything from the scripts. Nothing about the site is hand-made in
the admin — if a step cannot be scripted, it is written down here.

### A note on this machine's network

This machine resolves `wordpress.org` to both IPv4 and IPv6 but has no IPv6
route, and the IPv4 handshake is slower than Node's 250 ms happy-eyeballs
window — so `wp-env start` fails with `ETIMEDOUT` while `curl` works fine.
`.npmrc` widens that window, which fixes it. It is harmless on a machine with
working IPv6, so it is committed rather than kept local.

## Deploying

_Filled in at Phase 10._

## How the client edits the site

_Filled in at Phase 10: text, prices, FAQs, reviews, enquiry statuses._

## Email and SMTP

Forms are built with Fluent Forms. Every submission sends **two** emails — one
to the office and one automatic copy to the customer — and is also stored in
the WordPress admin under Fluent Forms → Entries.

Locally, no email leaves the machine: Mailpit catches everything at
http://localhost:8026.

SPF, DKIM and DMARC records are documented at Phase 10. Credentials are never
committed — they go in `.env` (see `.env.example`) or as `wp-config.php`
constants.

## Backups

UpdraftPlus is installed. Schedule and destination are set at Phase 10.

---

Before the site goes live, work through **[TODO-before-launch.md](TODO-before-launch.md)**.
Everything in it is a placeholder that must be replaced.
