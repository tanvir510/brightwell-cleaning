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

## The design system

All tokens live in `theme/brightwell/theme.json`. Nothing is hard-coded: if a
colour, size or spacing value needs to change, it changes there and the whole
site follows. `style.css` holds only what `theme.json` cannot express — focus
states, form controls, responsive rules and a few component classes.

See the **style guide at `/style-guide/`** for every token and component
rendered together, with a computed contrast table. It is generated from the
`brightwell/style-guide` pattern, so it cannot drift from the theme. Delete the
page before launch.

### Fonts

Space Grotesk (500, 700) for headings and prices, Inter (400, 500, 600) for
body text, both **self-hosted** in `theme/brightwell/assets/fonts`. The site
makes no request to Google at render time, which is what UK GDPR requires —
a webfont request would hand Google every visitor's IP address without consent.
`node scripts/fetch-fonts.mjs` re-downloads them; both are OFL licensed and the
licences sit beside the files.

### Two deviations from the supplied design

**1. `field-border`, a fourteenth colour.** The palette's two border tokens do
not meet WCAG 2.2 AA for form fields: `#DCE3DF` gives 1.30:1 against white and
`#B9C6C0` gives 1.76:1, where SC 1.4.11 asks for 3:1 — a field's outline is a
user interface component, not decoration. Rather than change the client's
palette, a `field-border` token `#748E82` was added for form controls only. It
keeps the same hue (152°) and clears 3:1 on white, `ground` and `accent-tint`
alike. `border` and `border-strong` are untouched and still used for cards and
dividers, where no minimum applies.

**2. The type scale and spacing scale are assumed.** Section 4 of the brief
gave every colour, font, radius and width, but said to read the type sizes and
space tokens from Figma — and the Figma MCP server was not authorised. The
scale in `theme.json` is a reasonable one (60 / 48 / 36 / 32 / 24 / 20 / 18 /
16 / 14 / 14 / 13) and the spacing ladder is a 4px base. Both are flagged on
the style guide and both are a single edit to `theme.json` once Figma is
readable.

### A WordPress trap worth knowing

WordPress kebab-cases preset slugs, so a slug of `2xl` becomes the CSS variable
`--wp--preset--spacing--2-xl`, and `h1` becomes `--wp--preset--font-size--h-1`.
Any reference to the slug you wrote then resolves to nothing and the value
silently falls back to inherited text. The slugs here avoid letter-digit
boundaries for that reason: spacing runs `xxxs … xxxxl`, and the heading sizes
are `heading-md`, `heading-lg`, `heading-xl`.

## The home page

Fifteen sections. Fourteen are block patterns in `theme/brightwell/patterns`,
and the fifteenth — the sticky mobile bar — is a block in the template, since
it is fixed to the viewport rather than part of the flow.

The sections live in the **Home page's own content**, not in the template, so
the client reorders, removes or edits them in the ordinary page editor. The
page content is nothing but a list of pattern references, so the markup itself
stays in the theme and in Git until somebody deliberately detaches a section.

Rebuild the page with `./scripts/30-pages.sh`.

### Custom blocks

Three things core blocks cannot do, in `plugin/brightwell-blocks/blocks`:

| Block | What it does |
|---|---|
| `brightwell/before-after` | Wipe between two photographs. The control is a native range input, so keyboard, touch and screen-reader support come from the browser. |
| `brightwell/postcode-checker` | Checks a postcode against an editable prefix list, in the browser. Nobody is turned away — an uncovered postcode is invited to enquire anyway. |
| `brightwell/sticky-bar` | Call and Get a quote, fixed to the bottom of the screen at 768px and below. |

They are **dynamic blocks with no build step**: `block.json` plus `render.php`,
a plain-JavaScript editor script and a hand-written `index.asset.php` listing
its dependencies. There is nothing to compile before the plugin works, which
keeps the repository honest — what is in Git is what runs.

`node scripts/test-blocks.mjs` drives all three the way a visitor would,
including with the keyboard.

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
