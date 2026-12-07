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

## Status

**Built, not launched.** All ten phases are complete and every check
passes. The site has never been deployed, no DNS has been touched, and it
still carries placeholder imagery, sample reviews and an Ofcom drama phone
number. Read **[TODO-before-launch.md](TODO-before-launch.md)** before doing
anything with it — its first section lists the nine items where launching
anyway would be unlawful or commercially broken.

### The checks

Run them all against a running local site; every one also takes
`BRIGHTWELL_URL` to run against staging.

| Command | What it proves |
|---|---|
| `node scripts/check-links.mjs` | every internal link and `#anchor` resolves |
| `node scripts/check-schema.mjs` | valid JSON-LD, one graph per page, the trail matches the visible one, no review markup |
| `node scripts/check-coverage.mjs` | the postcode checker, the structured data and the area pages claim the same area |
| `node scripts/check-blocks.mjs` | no block attribute disagrees with its own HTML |
| `node scripts/test-blocks.mjs` | the four custom blocks behave in a browser |
| `node scripts/test-forms.mjs` | all four forms send both emails and store the entry, read back from the real mailbox |
| `node scripts/audit.mjs <path>` | no third-party request, heading order, alt text, labels, overflow, image sizing |
| `node scripts/perf.mjs <path>` | LCP, CLS, long tasks, weight, render-blocking resources |
| `node scripts/lighthouse.mjs [path ...]` | the four Lighthouse scores, against the brief's thresholds |

---

## What is in this repository

| Path | What it is |
|---|---|
| `theme/brightwell/` | The custom block theme. All design tokens live in `theme.json`. |
| `plugin/brightwell-blocks/` | The custom blocks plugin. **No build step** — see below. |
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

### Checking the work

Six tools, all of which exit non-zero on failure so they can gate a commit:

```bash
node scripts/shot.mjs /services/ironing --out ironing --viewport desktop --full
node scripts/audit.mjs /services/ironing --viewport mobile
node scripts/check-blocks.mjs
node scripts/test-blocks.mjs
node scripts/test-forms.mjs
node scripts/check-links.mjs
```

**`shot.mjs`** takes screenshots. Viewports are `desktop` (1440px), `tablet`
(1024px) and `mobile` (390px); images land in `docs/screenshots/`. `--full`
scrolls the page first, so lazy-loaded images are actually in the picture
rather than photographed as empty boxes. `--at '<selector>'` shoots one section
instead of a 38,000px page. `--expect 404` says what status the page should
answer with, so the 404 page can be photographed without being reported broken.

**`audit.mjs`** checks one page: third-party requests, heading order, missing
alt text, **image sizing**, vague links, unlabelled form controls, sideways
scroll, console errors and any response of 400 or worse. Same `--expect` flag.

The image check is worth a note. It fails an image with no `width`/`height`,
and one whose file is more than 1.6× the slot it is drawn in. Both faults are
invisible by eye: the page looks perfect once it has loaded, having shifted
under the reader's thumb on the way, and a wrong `sizes` attribute means a
phone quietly downloading the desktop rendition. It found two real ones the
moment it existed.

**`check-blocks.mjs`** compares every block's JSON attributes against the HTML
it wraps. WordPress stores styling twice — once in the comment, once as an
inline style — so editing one and not the other gives you markup that looks
right in the file and renders with the old value, with no error anywhere. This
catches that.

**`test-blocks.mjs`** drives the four custom blocks the way a visitor would,
keyboard included.

**`test-forms.mjs`** submits all four enquiry forms and reads the emails they
actually sent out of Mailpit. See *Forms and email* below.

**`check-links.mjs`** crawls the site and follows every internal link. `audit.mjs`
checks the requests one page makes; this checks where its links go, which is the
only way to catch a hand-written `href` in a template part pointing at a page
that was never created. The footer linked `/careers/` for three phases and
nothing noticed, because a footer renders perfectly whether or not the page
behind it exists. It checks `#anchor` targets too.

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

Four things core blocks cannot do, in `plugin/brightwell-blocks/blocks`:

| Block | What it does |
|---|---|
| `brightwell/before-after` | Wipe between two photographs. The control is a native range input, so keyboard, touch and screen-reader support come from the browser. |
| `brightwell/postcode-checker` | Checks a postcode against an editable prefix list, in the browser. Nobody is turned away — an uncovered postcode is invited to enquire anyway. |
| `brightwell/breadcrumbs` | The trail from the home page to this one, built from the page hierarchy or the post's category. See [Breadcrumbs](#breadcrumbs). |
| `brightwell/sticky-bar` | Call and Get a quote, fixed to the bottom of the screen at 768px and below. |

Four, and no more, on purpose. A block earns its place when a page cannot
express the thing on its own: state the visitor changes (the checker, the
slider), a position outside the content (the sticky bar), or output that
depends on where in the site you are (breadcrumbs). The site's other fifteen
or so sections are **theme patterns** — arrangements of core blocks the client
can edit in place. Making those into blocks would have put ordinary copy
behind a developer.

They are **dynamic blocks with no build step**: `block.json` plus `render.php`,
a plain-JavaScript editor script and a hand-written `index.asset.php` listing
its dependencies. There is nothing to compile before the plugin works, which
keeps the repository honest — what is in Git is what runs. That is also why
there is no `@wordpress/scripts` dependency and no `build/` directory.

`node scripts/test-blocks.mjs` drives all four the way a visitor would,
including with the keyboard.

## Templates

| Template | Used for |
|---|---|
| `front-page.html` | The home page. |
| `page.html` | Ordinary pages. Adds a title header and a closing call to action. |
| `page-no-title.html` | A page that brings its own opening section, so the template adds nothing but header and footer. |
| `service.html` | The eight service pages. |
| `area.html` | The eight area pages. |
| `single.html` | A blog post. |
| `home.html` | The posts page at `/blog/`. |
| `archive.html` | Category, tag and date archives. |
| `search.html` | Search results. |
| `404.html` | Not found: search box, two calls to action and every service linked. |
| `index.html` | The fallback. Mirrors `archive.html`. |

`service.html` and `area.html` are **custom templates** — they appear in the
page editor's Template panel, so moving a page onto one is a dropdown rather
than a developer job.

### How a service page is put together

The template supplies the furniture that is the same on all eight: the hero
(built from the page's own featured image, title and excerpt), the short quote
card, how it works, the areas strip, reviews and the closing call to action.

Everything specific to one service — what is included, its guide price, its
FAQs — is in **that page's own content**, so the client edits it in the normal
block editor. The checklists are ordinary list blocks with a `bw-checklist`
class, and the FAQs are core details blocks; neither needs anybody to touch
HTML to add a line.

Area pages work the same way, with the local copy and the postcodes in the page
and everything else in the template.

### Where the page copy lives

`scripts/content/services/*.html` and `scripts/content/areas/*.html` hold the
body of each page as block markup. `./scripts/32-services-areas.sh` creates all
eighteen pages from those files, sets each page's parent, template, excerpt and
featured image, and is safe to run again.

That makes the repository the source of truth until the client starts editing
in the admin — **after which re-running the script would overwrite their work**,
so stop running it once the site is handed over.

## Images

```bash
node scripts/make-images.mjs          # build what has changed
node scripts/make-images.mjs --force  # rebuild everything
./scripts/50-media.sh                 # build, then import into WordPress
```

### Where images come from

Two places, and a real photograph always wins:

1. **`assets/source-images/`** — the drop folder for licensed photographs. See
   the README in it for the slot names and the licensing checklist.
2. **`theme/brightwell/assets/img/placeholder-*.svg`** — the captioned
   placeholders, used for any slot with no photograph yet.

**Every image on the site is currently a placeholder.** Replacing one is a
single step: drop a file named after its slot into `assets/source-images/` and
run `./scripts/50-media.sh`. Nothing in the theme, the patterns or the database
names a placeholder.

### How they are built

`make-images.mjs` produces WebP at 400, 800, 1200, 1600 and 2000 and writes
`theme/brightwell/assets/img/manifest.json`. A photograph is never enlarged
past the pixels it has; an SVG is vector, so every width is drawn sharp.

It uses **no new dependency**. Chromium rasterises the SVG — Playwright is
already here for the screenshots — and ffmpeg encodes the WebP with libwebp,
the same encoder `cwebp` uses. Adding sharp would have meant asking to install
something that bought nothing this does not already do.

`theme/brightwell/assets/img/built/` is generated. It is committed, so the
theme is self-contained when it is uploaded to a server that has no Node, but
deleting it and running the script again is always safe.

### How they are rendered

Theme images go through **`brightwell_image()`** in `inc/images.php`, which is
the only thing that knows which widths exist. It emits the `srcset`, the
`width` and `height` that stop the page jumping, and the alt text — which
lives in the `ALT` table in `make-images.mjs` so that every use of an image
describes it the same way. A slot with no entry fails the build: an image with
no alt text is an accident, and a decorative one gets an explicit empty string.

`sizes` has to be passed per context. The default of `100vw` is only right for
a full-width image, and getting it wrong is how a phone ends up downloading a
desktop file.

The hero is the one image marked `priority`: it loads eagerly with
`fetchpriority="high"` and is preloaded in `<head>` with a matching
`imagesrcset`, because it is the Largest Contentful Paint on the home page and
on all eight service pages.

Featured images come from the media library instead, so the client can change
one in the admin. `scripts/php/50-media.php` imports them and is **the only
place any featured image is set** — it used to be done in two other scripts,
which meant the answer to "where did this image come from?" depended on which
ran last.

Uploads are converted to WebP (`image_editor_output_format`), and core's
`medium_large`, `1536x1536` and `2048x2048` sizes are switched off. They are
three extra files per upload and, worse, three extra candidates in every
srcset — which is exactly how a 1536px file ended up painting a 384px card.

## Why the scripts update rather than recreate

`bw_upsert_page` in `scripts/lib/common.sh` creates a page or updates the one
already there. It never deletes and recreates, and that is load-bearing.

Recreating a page gives it a new id, and ids are referenced from places that
do not announce themselves: the quote forms redirect to `/thank-you/` by id,
featured images attach by id, menu items point at ids. Re-running one page
script on its own used to leave both quote forms redirecting to a page that no
longer existed. The forms still accepted the enquiry and still sent both
emails, so nothing looked broken — until somebody submitted one and landed on
the home page wondering whether it had worked.

`node scripts/test-forms.mjs` catches it, which is how it was found.

## The home page's quote band

The section at `#quote` leads to the quote form; it does not contain one.

It used to embed `[brightwell_form key="quote-full"]` — all twenty-nine
fields, about 2,800px tall — in a card beside a column of explanation roughly
400px tall. A quarter of the home page was one enormous form with two
thousand pixels of empty gutter beside it, and anyone who scrolled got a
second copy of the whole contact page. Removing it took the home page from
11,965px to 9,464px and lifted its Lighthouse Performance from 91 to a
consistent 93, because the form's CSS and JavaScript stopped loading there
at all.

The short form in the hero is the home page's capture. The short form cannot
be reused in the band either: it is already on the page, and two instances of
one form mean duplicate input ids, which is an accessibility failure before
it is anything else.

**On `/contact/` the long form is correct** — that is the page for it, and it
has the width to lay fields out in pairs. What was wrong there was the column
beside it: about 770px of cards against 2,800px of form, so two thirds of the
way down there was nothing in the right-hand column but empty page. The
column is now `position: sticky`, so "what happens next" stays in view for
the whole scroll.

Sticky goes on the **column**, not on a card. The first attempt stuck the
first card alone and the second card scrolled up over the top of it, white
background and all. A column is also a flex child and stretches to the row's
height by default, which leaves sticky nothing to travel through, so it needs
`align-self: flex-start`.

## Prices

Every price on the site comes from **`theme/brightwell/inc/prices.php`** —
`brightwell_rate_cards()` for the three hourly rates and
`brightwell_price_rows()` for everything priced per job. The home page's price
section and the `/prices/` page both read it.

They used to carry a copy each, and they had already drifted: a three-seat sofa
was £70 on one page and £65 on another. One array means they cannot disagree
again, and the client changes a price in one place.

A row's third value is a **service page title, spelled exactly** — it becomes
`/contact/?service=…` and the quote form preselects on that label. Change a
service page's title and this file has to change with it.

## Pages

| Page | Built by | Body |
|---|---|---|
| Home | `30-pages.sh` | Pattern references only |
| 8 service pages, 8 area pages | `32-services-areas.sh` | `scripts/content/services`, `…/areas` |
| Blog posts | `34-posts.sh` | `scripts/content/posts` |
| About, Prices, Reviews, FAQ, 4 legal | `38-content-pages.sh` | `scripts/content/pages` |
| Contact, Thank you, Cleaning jobs | `36-form-pages.sh` | `scripts/content/pages` |

All of them use the `page-no-title` template, because each page's body opens
with its own heading section and the default template would add a second `<h1>`
above it.

### The legal pages

`/privacy-policy/`, `/cookie-policy/`, `/terms/` and `/complaints/` are
**drafts written by a developer, not by a solicitor**. They describe what the
site and the business actually do, which makes them a sound starting point and
better than a generic template, but they have not been checked by anyone
qualified.

Each one carries a loud `.bw-draft-notice` box saying so, and every value that
must be supplied — company number, registered office, ICO registration, the
hosting and email providers, retention periods, the insurance excess — is
wrapped in `<span class="bw-todo">`, which renders highlighted. **Leaving one
in is meant to be impossible to miss on the page, not just in a file.**
Removing the notices is a line in `TODO-before-launch.md`.

The cookie policy in particular describes the site *as built*. Adding
analytics, a chat widget, an embedded map or a social pixel changes what is
true and, under PECR, usually means a consent banner is required.

### Reviews

The three reviews on the site are the **samples that came with the design**,
and they are labelled as samples on the page. No review has been invented.
Under the Digital Markets, Competition and Consumers Act 2024 publishing a fake
review is illegal in the UK, so these must be replaced with real ones or
removed before launch. `/reviews/` sets out the review policy — we do not
write, pay for, edit or remove reviews — which is content that stands on its
own and does not depend on the samples.

## The blog

`single.html` renders a post; `home.html` is the listing at `/blog/`;
`archive.html` covers categories, tags and dates.

Related posts at the foot of an article are a **pattern, not a query loop**,
because a core query loop cannot exclude the post you are currently reading —
it would offer the reader a link back to the page they are on. The pattern also
prefers posts in the same category, and renders nothing at all when there is
nothing else to show, rather than leaving a heading above an empty row.

Post bodies live in `scripts/content/posts/`, one HTML file per post, named
after the slug. `./scripts/34-posts.sh` creates them from a pipe-delimited list
of `slug | title | category slug | date | excerpt`.

Two things about that list are easy to trip over. It is a **quoted** heredoc, so
the dashes and apostrophes in the excerpts survive and **no variable expands in
it** — which is why the category is a slug the loop resolves rather than a term
id. And every post carries an explicit **date**: without one they would all
share a single timestamp and the listing, the archives and the related-posts row
would have nothing meaningful to sort by.

Ten posts, 900–1,300 words each, in three categories: Cleaning tips, Moving and
renting, Working with a cleaner. The voice is deliberately not promotional — each
one explains the mechanism before the fix and says plainly when a job is easy
enough to do yourself. Several of them end by advising against buying something,
which is the point.

**Every post needs a featured image.** The listing, the archives, the home page's
latest-posts row and the related-posts row all render one, and a post without it
leaves a hole in the grid rather than a smaller card; `single.html` uses it as
the banner. The post-to-image map lives in `scripts/php/50-media.php`, which owns
the media library — `34-posts.sh` deliberately does not set featured images, so
that only one script decides what a page shows. Use a card slot there, not a
`-hero` variant: the hero variants are the dark, subdued treatment meant to sit
under a scrim, and one of them in a light grid looks like a mistake.

## SEO and structured data

Rank Math owns `<title>`, the meta description, canonicals, Open Graph and
Twitter tags, the XML sitemap and the robots directives. The **theme** owns all
structured data (`inc/schema.php`) and the breadcrumb trail
(`inc/breadcrumbs.php`), and Rank Math's schema module is switched off.

That split is deliberate. A plugin UI cannot keep markup in step with the
things this site already holds in one place — the prices in `inc/prices.php`,
the coverage in `inc/business.php`, the trail in `inc/breadcrumbs.php` — so
with both on, those facts would exist twice and drift apart. Two `@graph`
blocks describing the same page with different ids is also the commonest way a
site ends up with invalid markup nobody notices;
`node scripts/check-schema.mjs` fails if a second one ever appears.

`./scripts/70-seo.sh` applies the whole configuration. Two things in it are
not obvious:

- **Rank Math does nothing until it believes its setup wizard has run.**
  Unconfigured, it loads on every request and emits no title, no description
  and no sitemap — which looks exactly like a plugin that is working. The
  script sets the two flags the wizard sets.
- **Turning a module on by writing the option does not create its database
  tables.** Redirections and the 404 monitor then query tables that do not
  exist on every request. With `WP_DEBUG` display on that printed SQL errors
  into the top of every response, `robots.txt` included, so search engines
  could not parse it. The script creates the tables.

### What is deliberately not in the markup

No `review`, `aggregateRating` or `ratingValue`, anywhere. The only reviews on
this site are the three samples that shipped with the design. Publishing those
as structured data would be publishing fake reviews in the form search engines
treat as fact, and under the **UK DMCC Act 2024** that is illegal.
`check-schema.mjs` enforces it, and the check should stay after real reviews
arrive — at which point removing it is a deliberate act by someone who has
read this paragraph.

### Breadcrumbs

One function, `brightwell_breadcrumb_trail()`, feeds both the visible trail and
the `BreadcrumbList`. Google treats a trail in the markup that does not match
the page as misleading, and `check-schema.mjs` compares the two on every page.

It is rendered by a **dynamic block**, `brightwell/breadcrumbs`, placed in the
templates and at the top of the page-header group in the content pages. It was
briefly a block pattern instead, which was wrong: WordPress executes a
pattern's PHP file when it *registers* patterns — on every request, whether
the pattern is used or not — so the file ran everywhere and the trail went
missing from the pages that actually asked for it.

**Both halves live in the plugin** — the block in
`plugin/brightwell-blocks/blocks/breadcrumbs/`, the trail in
`plugin/brightwell-blocks/inc/breadcrumbs.php`. The trail was in the theme at
first, which left the block depending on whichever theme happened to be
active: switch the theme and the block quietly rendered nothing. Now the only
thing a theme decides about breadcrumbs is how they look.

The dependency therefore runs **theme → plugin**, which is the right way
round. `inc/schema.php` guards with `function_exists` and emits no
`BreadcrumbList` when the plugin is inactive, so the markup and the page go on
agreeing even then — verified by deactivating the plugin: no trail, no
`BreadcrumbList`, no fatal.

The block ships its own stylesheet with literal fallbacks behind every custom
property, so it stays readable under a theme that does not define the
Brightwell presets. The theme keeps exactly one rule — the light-on-dark
colour for the trail inside the dark service hero, which is the only part that
is genuinely about this theme.

## Performance

`node scripts/perf.mjs [path ...] [--viewport mobile]` measures LCP, CLS, long
tasks, transfer size and render-blocking resources in a real Chromium.

It is not Lighthouse. Lighthouse is not a dependency here and installing one
was not agreed, so the metrics the score is built from are measured directly
instead. Run it before and after touching `theme/brightwell/inc/performance.php`.

The script separates **bytes before scrolling** from the whole page scrolled.
Counting lazy images a visitor never reached against a page-weight budget
punishes a long page for being long.

Its budgets are two different kinds of number, and the file says which is
which: LCP, CLS and long tasks are quality gates; requests, transfer and
render-blocking count are regression guards set just above where the site
currently sits, so they can only go down.

The one change that mattered: **jQuery was loading synchronously in `<head>`**
on every page with an enquiry form, which is nearly all of them — 92KB in front
of the first paint. It is now a footer script and `jquery-migrate` is gone
altogether. Largest Contentful Paint on the home page went from 2.9s to under
0.5s. Deregistering `jquery-migrate` means the `jquery` handle has to be
re-registered, or every script depending on it silently stops loading — which
looks like a speed win right up until someone tries to send an enquiry.

## Lighthouse

`node scripts/lighthouse.mjs [path ...] [--desktop]` runs Lighthouse against
the brief's four thresholds and writes the full HTML reports to
`docs/lighthouse/`. Mobile by default, because that is what the brief asks for
and because the desktop run on localhost flatters everything.

Measured on a production-like local build — `SCRIPT_DEBUG` and `WP_DEBUG` off,
which is what `.wp-env.override.json` is for:

| Page | Perf | A11y | Best practices | SEO |
|---|---|---|---|---|
| `/` | 88–91 | 100 | 100 | 100 |
| `/contact/` | 94 | 100 | 100 | 100 |
| `/oven-cleaning-what-works/` | 97 | 100 | 100 | 100 |

**Measure with the debug flags off.** The development container runs with
`SCRIPT_DEBUG` on, which makes WordPress serve unminified core scripts and
styles, and Lighthouse scores it accordingly — about 3 points of Performance
and a handful of misleading "minify this" audits that describe the container
rather than the site.

**The home page sits on the line, 88–91 run to run.** The cause is visible in
the LCP breakdown rather than guessable: TTFB on this Docker container is
~2.2s of a ~3.5s LCP, and the hero image's *load delay* — the time it waits
before it may start downloading — is most of the rest. Both are artefacts of
a local container with no opcache tuning, no compression and no cache headers.
The same page measures an LCP under 0.5s unthrottled (`perf.mjs`). Re-run
against staging before drawing any conclusion.

Two real faults were found by running it, neither of which any other check
would have caught:

- **The breadcrumb trail was 1.39:1 against its background**, where 4.5:1 is
  required. `dark-muted` was the default colour for the trail and the page
  header is light; every template used to carry an inline override, so the
  broken default was invisible until Phase 9 replaced that markup with one
  block. Accessibility went 96 → 100.
- **Complianz's stylesheet was still loading** on every page — 301ms of
  render-blocking for a banner that is never shown. The dequeue added in
  Phase 9 guarded on `function_exists( 'cmplz_get_cookiebanner_id' )`, a
  function that does not exist, so it returned early every time.

flatpickr's stylesheet is now deferred with the `media="print"` swap and a
`<noscript>` fallback: it styles a calendar that appears only after somebody
clicks a date field, and it was blocking the first paint of every page
carrying any form.

### Still on the table

`fluentform-public-default.css` costs ~300ms of render-blocking on every page
with a form. The theme restyles forms heavily in section 8 of `style.css`, so
it may be removable — but it was not worth risking the enquiry forms, which
are the commercial point of the site, for a point or two on a dev container.
Test it on staging with `node scripts/test-forms.mjs` as the safety net.

## Cookies and consent

**This site shows no cookie banner, and that is deliberate.**

It sets no cookies and loads nothing from a third party. Both are verified
rather than assumed: a real browser session across several pages produces an
empty cookie jar and empty local and session storage, and `scripts/audit.mjs`
fails the build if any asset is ever requested from another origin. Fonts are
self-hosted for the same reason — a request to Google Fonts would send the
visitor's IP address to Google without consent.

Under UK GDPR and PECR, consent is needed for non-essential cookies. There are
none. A banner asking permission for something that is not happening trains
people to dismiss consent notices without reading them, so it makes the web
slightly worse and this site no more lawful.

Complianz is installed, active and **not configured**, which is the agreed
state. Two consequences:

- The theme suppresses its `cmplz-general` stylesheet
  (`inc/performance.php`). An unconfigured Complianz ships a render-blocking
  stylesheet on every page to style a banner it never shows. The check is a
  live one — the moment the wizard is completed, the suppression stops and the
  banner gets its CSS.
- The wizard must be completed **by a person**, not a script. It asks 211
  questions about what the site does with personal data, and a wrong answer
  produces a confidently incorrect legal position.

### When this changes

Adding any of the following means the banner becomes necessary, and Complianz
must be configured before that change goes live:

- analytics of any kind, including Google Analytics or a self-hosted tracker
- an embedded Google Map, YouTube or Vimeo video
- a chat widget, a social feed, or a tracking pixel
- any font, script or image served from another domain

`audit.mjs` will fail the moment the last of those appears, which is the
tripwire for the rest.

## Deploying

`./scripts/90-export.sh` builds `exports/brightwell-<date>/` and a checksummed
tarball beside it. Nothing in this repository deploys itself, and nothing here
has ever talked to a live server.

### What the host needs

PHP 8.2 or newer, MySQL 8 / MariaDB 10.6 or newer, and WordPress 6.7+. HTTPS,
with HTTP redirected to it. That is all — the site uses no caching layer, no
CDN and no build step.

### What is in the export, and where it goes

| In the export | Goes to |
|---|---|
| `code/theme-brightwell/` | `wp-content/themes/brightwell/` |
| `code/plugin-brightwell-blocks/` | `wp-content/plugins/brightwell-blocks/` |
| `code/mu-plugins/` | `wp-content/mu-plugins/` |
| `uploads/` | `wp-content/uploads/` |
| `database.sql` | imported whole, for a first launch |
| `content.xml` | pages and posts only, if importing into an existing site |
| `forms.json` | the four enquiry forms, restorable on their own |

`database.sql` is the right choice for a first launch. The WXR file drops the
Fluent Forms tables, the Rank Math settings and the per-page SEO meta, so
importing `content.xml` alone gives a site that looks right and has no working
forms.

### What is deliberately not in it

**`wp-config.php`, any `.env`, and the wordpress.org plugins.** The first two
hold secrets and must never be in an export or in Git. The plugins are 40MB of
other people's code the host should install itself; the list is under
"Running the site locally".

### Secrets go in wp-config.php, never in the repository

Four constants. Add them above the `/* That's all, stop editing! */` line:

```php
define( 'BRIGHTWELL_ENQUIRY_EMAIL', 'hello@brightwellcleaning.co.uk' );

// Cloudflare Turnstile. Leave both undefined and the forms still work —
// see "Forms and email" for why that is deliberate rather than lax.
define( 'BRIGHTWELL_TURNSTILE_SITE_KEY',   '' );
define( 'BRIGHTWELL_TURNSTILE_SECRET_KEY', '' );
```

SMTP is configured through WP Mail SMTP, which reads `WPMS_*` constants from
`wp-config.php`. Put the password there, not in the plugin's settings screen,
so it is never in the database and never in a backup you email someone.

### Steps

1. Install WordPress. Install the wordpress.org plugins from the list.
2. Copy the three code directories into place. Activate the theme, the blocks
   plugin and the listed plugins.
3. Import `database.sql`, then run a search-and-replace for the domain:
   `wp search-replace 'https://staging.example.com' 'https://realdomain.co.uk' --all-tables --precise`
4. Copy `uploads/` in and fix ownership so PHP can write to it.
5. `wp rewrite flush --hard`. Permalinks are post name; without this every
   page except the home page answers 404.
6. Add the constants above to `wp-config.php`.
7. **Send a test enquiry through every one of the four forms** and confirm two
   emails arrive each time — one to the office, one to the address given. This
   is the only check that matters commercially, and it is the one that breaks
   on a new host, because shared hosts block outbound SMTP more often than
   they admit.
8. Confirm `/sitemap_index.xml` answers 200 and `robots.txt` has no PHP
   warnings in it.
9. Work through **TODO-before-launch.md**. The site must not go live with the
   drama phone number or the sample reviews on it.

### Before pointing DNS at it

Run the checks against the real host, not localhost:

```bash
BRIGHTWELL_URL=https://realdomain.co.uk node scripts/check-links.mjs
BRIGHTWELL_URL=https://realdomain.co.uk node scripts/check-schema.mjs
BRIGHTWELL_URL=https://realdomain.co.uk node scripts/audit.mjs / --viewport mobile
BRIGHTWELL_URL=https://realdomain.co.uk node scripts/perf.mjs / --viewport mobile
```

Every script takes `BRIGHTWELL_URL`. `audit.mjs` fails on any third-party
request, which on a live host is the quickest way to catch a plugin that has
started phoning home.

Changing DNS and deploying to a live server were explicitly out of scope for
this build, and neither has been done.

## How the client edits the site

Written for whoever runs the business, not for a developer. Nothing below
needs code.

### Reading enquiries

**Fluent Forms → Entries.** Every enquiry is saved here as well as emailed, so
nothing is lost if an email goes astray.

Each one can be marked **New → Quoted → Agreed → Done**, or **Not proceeding**.
These are the real stages of the job rather than Fluent Forms' defaults, and
they exist so the list answers "who is still waiting on a price from us?" at a
glance. Filter by **New** each morning; anything still there is someone who has
not heard back.

Entries can be exported to CSV from the same screen.

### Changing the words on a page

**Pages → the page → Edit.** It is the normal WordPress editor. Click any text
and type.

Two things to leave alone:

- **Do not delete a whole section** unless you mean to. Sections are blocks;
  removing one removes it from that page only, but there is no undo once the
  page is updated. Use the editor's preview first.
- **Headings have levels.** If you add a heading, keep the order — a page goes
  H1, then H2s, then H3s under them. Skipping a level breaks the page for
  anyone using a screen reader. The editor shows the level in the toolbar.

### Changing prices

**Prices appear in several places** — the home page cards, the prices table,
the service pages — and they all read from one file so they can never disagree.
That file is `theme/brightwell/inc/prices.php` and changing it needs a
developer. It is five minutes of work.

This was done on purpose. An earlier version let prices be edited per page, and
a three-seater sofa was £70 on one page and £65 on another within a week.

### Adding or editing a question in the FAQ

**Pages → Frequently asked questions.** Each question is a collapsible block:
click the question to open it, edit either part.

To add one, click the **+** below an existing question and choose **Details**.
The structured data that puts these questions into Google reads the page
itself, so a new question appears there automatically with nothing else to do.

### Reviews

**Do not write reviews.** The three on the site are samples that came with the
design and are marked as such in the code. They must be replaced with real
Google reviews before launch.

Under the **UK DMCC Act 2024 it is illegal** to publish a fake or incentivised
review, and the penalties reach 10% of worldwide turnover. That applies to
writing one yourself, paying for one, and editing a real one to sound better.

When real reviews arrive, paste them exactly as written, with the reviewer's
first name and the month. If a review needs trimming for length, cut from the
end — never reword the middle.

### Writing a blog post

**Posts → Add New.** Pick one category: Cleaning tips, Moving and renting, or
Working with a cleaner.

Three things each post needs:

1. **A featured image.** Without one the post leaves a hole in the blog grid
   rather than a smaller card.
2. **An excerpt** — two sentences, in the Excerpt box in the sidebar. It is
   what shows in the listing and often in Google.
3. **A length of around 900 to 1,300 words.** Shorter tends not to be worth
   publishing; much longer does not get read.

The ten existing posts are the house style: explain why something happens
before saying what to do about it, be specific about south-west London, and
say plainly when a job is easy enough to do yourself. That last one is what
makes the rest believable.

### Changing the phone number, email or opening hours

These appear in the top bar, the footer, the contact page, the enquiry emails
and the structured data. They all read from `theme/brightwell/inc/business.php`
— one file, one change, a developer job.

### Photographs

Drop licensed photographs into `assets/source-images/`, named after the slot
they fill, and run `./scripts/50-media.sh`. The slot names are listed in
`assets/source-images/README.md`.

Before using any photograph: check the licence covers commercial use on a
website, and get **written permission from anyone recognisable in it** and from
the homeowner for any interior. Someone's kitchen is personal data about them.

### What not to touch

- **Appearance → Editor.** This edits the templates themselves. A wrong move
  here breaks every page of a type at once, not one page.
- **Plugins.** Adding one that loads anything from another domain — a map, a
  video, a chat widget, analytics — means the site needs a cookie banner that
  it currently, correctly, does not have. See "Cookies and consent".
- **The Permalinks setting.** Changing it breaks every link anyone has ever
  shared and every link Google holds.

### Backups

Covered under "Backups" below. Check once a month that one actually restores —
an untested backup is a hope, not a backup.

## Forms and email

Four forms, all built with Fluent Forms by `./scripts/40-forms.sh`:

| Key | Form | Where it appears |
|---|---|---|
| `quote-short` | Quote request (short) | The home hero and every service page |
| `quote-full` | Quote request (full) | `/contact/` and the home page's quote section |
| `newsletter` | Newsletter sign-up | The home page |
| `jobs` | Cleaning jobs application | `/cleaning-jobs/` |

Every submission sends **two** emails — one to the office and one automatic
copy to the sender — and is also stored under Fluent Forms → Entries. The
office email's Reply-To is the customer, so replying goes straight to them.

Pages reference a form by **key, not id**: `[brightwell_form key="quote-full"]`.
Rebuilding the forms therefore cannot leave a blank space on a page, and if a
key ever goes missing the visitor still sees an email address and a phone
number rather than nothing.

### Preselecting the service

The service dropdown fills itself in from two Fluent Forms smartcodes:

- the short form uses `{embed_post.post_title}`, so a service page preselects
  its own service;
- the full form uses `{get.service}`, so every "ask for a price" link carries
  `?service=<the option's exact label>`.

Both match on the option's label, so **the option labels and the service page
titles have to stay identical**. A value that matches nothing just leaves the
placeholder showing, so a mismatch is silent — `node scripts/test-forms.mjs`
is what catches it.

### Entry statuses

`New → Read → Quoted → Accepted → Booked → Done → Closed`, set in
`mu-plugins/brightwell-enquiries.php`. The office works down the list in the
admin; nothing on the public site shows a status.

### Spam protection

Cloudflare Turnstile, chosen over reCAPTCHA because it sets no cookies and
profiles nobody, which keeps the site inside UK GDPR and PECR without a
consent banner for it.

**It is off until keys exist, deliberately, and it fails open.** Fluent Forms
validates a Turnstile field whenever a form has one, and with no secret key
that check can only fail — with an error attached to a field name no visitor
can see. The form would take the enquiry, answer 422 and show nothing at all.
Two filters prevent that: the widget is taken out of the form while there are
no keys, and the check is skipped rather than failed. Add
`BRIGHTWELL_TURNSTILE_SITE_KEY` and `BRIGHTWELL_TURNSTILE_SECRET_KEY` and
Turnstile starts working everywhere — no rebuild, no redeploy. Until then an
admin notice on the Fluent Forms screens says so.

### Testing it

```bash
node scripts/test-forms.mjs
node scripts/check-links.mjs
```

34 checks: it fills each form in a real browser, submits it, then reads the
**actual emails** out of Mailpit's API — both recipients, the Reply-To, the
subject, the privacy link, and that no email anywhere offers online booking or
payment. It also checks that conditional fields appear and disappear, that
hidden fields are left out of the office email, that an empty form is refused
without sending anything, and that every enquiry is stored.

Locally no email leaves the machine: Mailpit catches everything at
http://localhost:8026.

SPF, DKIM and DMARC records are documented at Phase 10. Credentials are never
committed — they go in `.env` (see `.env.example`) or as `wp-config.php`
constants.

## Backups

UpdraftPlus is installed and **not scheduled**, because a schedule without a
destination is theatre: it writes backups into `wp-content`, on the same disk
as the site, where a server failure takes both.

Set it up on the live host, not here, and in this order:

1. **Pick a destination first.** Anywhere off the server — Dropbox, Google
   Drive, S3, or SFTP to another machine. Do this before setting a schedule.
2. **Files weekly, database daily.** The database changes every time an
   enquiry arrives; the files change when someone edits a page.
3. **Keep at least 4 of each.** Enough to go back a month, which is roughly
   how long a problem can go unnoticed on a brochure site.
4. **Then restore one, onto a staging site.** An untested backup is a hope.
   Do it once at launch and once a month afterwards.

Two things UpdraftPlus will not save you from, both worth knowing:

- **It does not back up `wp-config.php`** by default, which is where this
  site's secrets live. Keep a copy of those constants somewhere safe and
  separate — a password manager, not an email to yourself.
- **A backup containing the enquiry entries contains customers' names,
  addresses, emails and phone numbers.** That is personal data under UK GDPR,
  so the destination needs to be somewhere you would be comfortable defending:
  access-controlled, and not a shared folder. The retention period in the
  privacy policy applies to backups too.

---

Before the site goes live, work through **[TODO-before-launch.md](TODO-before-launch.md)**.
Everything in it is a placeholder that must be replaced.
