# Before this site goes live

Everything below is a placeholder put in to build against. The site must not be
launched until each line is done. Items are added to this list as each phase
lands.

## Read this first: the nine that are not negotiable

The rest of this file matters, but these nine are the ones where launching
anyway is either against the law or quietly broken in a way that costs money.
Each links to its full entry below.

1. **The phone number is an Ofcom drama number** — `020 7946 0321` is reserved
   for fiction. It is in the top bar, the sticky mobile bar, the footer and the
   structured data.
2. **The three reviews are samples.** Publishing a fake review is illegal under
   the UK DMCC Act 2024, with penalties up to 10% of worldwide turnover.
3. **The statistics are samples** — 68%, 350+, 4.9★ and "312 reviews". Same Act,
   same problem.
4. **A solicitor has not seen the four legal pages.** They are developer drafts
   and still carry loud on-page draft notices.
5. **The company number and registered address are missing.** UK law requires
   both on the site.
6. **Every photograph is generated imagery, not a record of real work.** The
   site no longer *looks* unfinished, which makes this more dangerous than the
   captioned placeholders it replaced: nothing on the page now tells a visitor
   these are illustrations. The team photograph shows four people who do not
   exist, and the before/after slider shows a cleaning that never happened.
   Neither may stay on a trading site.
7. **SMTP is not configured for a real host.** Every enquiry depends on it, and
   it is the thing that most often breaks on a new server.
8. **Test enquiries are still in the entries list**, addressed to
   `@example.test`.
9. **`WP_DEBUG` and the Mailpit SMTP host are local-only settings** that must
   not reach production.

Nothing on that list is a surprise and nothing is half-finished — they are the
decisions and facts that were never the developer's to make.

## Brand and identity

- [ ] **Brand name and logo.** "Brightwell Home Cleaning" is a sample brand.
      Replace the name, the logo and the favicon.
- [ ] **Company number.** The footer reads "Registered in England and Wales ·
      Company no. TODO". UK law requires the real number on the site.
- [ ] **Registered address.** Needed in the footer and the legal pages.

## Contact details

- [ ] **Phone number.** `020 7946 0321` is an **Ofcom drama number**, reserved
      for fiction. It must be replaced before launch. It appears in the top bar,
      the sticky mobile bar, the footer and the schema markup.
- [ ] **Enquiry email.** Currently `hello@brightwellcleaning.co.uk`. Confirm the
      real inbox, and that someone watches it every working day.
- [ ] **Opening hours.** Currently Mon–Fri 8am–6pm. Confirm.

## Prices and coverage

- [ ] **Prices.** Every figure on the site is a guide price from the design, and
      every one is shown as "from" and VAT included. Confirm the real numbers.
- [ ] **Postcodes.** The checker covers KT1–KT8, KT10, SW19, SW20, TW1, TW2 and
      TW9–TW12 — 17 prefixes. Confirm that is really the area.
      This list is now stated in exactly two places, the checker block's
      default and `inc/business.php`, and `node scripts/check-coverage.mjs`
      fails if they ever disagree. Earlier they did: the structured data was
      missing KT7, KT8 and KT10, so the site had an Esher page, told a KT10
      visitor it covered them, and told Google it did not.
- [ ] **Minimum visit** lengths and the eco kit surcharge.

## Content that cannot ship as-is

- [ ] **Reviews.** The sample reviews are placeholders, marked in the markup with
      `<!-- SAMPLE REVIEWS – replace with Google reviews before launch -->`.
      Replace them with real Google reviews. **Under the UK DMCC Act 2024, fake
      reviews are illegal** — do not launch with invented ones.
- [ ] **Stats.** 68%, 350+, 4.9★ and "312 reviews" are samples from the design.
      Replace with real figures or remove them.
- [ ] **Photos.** Every photo is an AI-generated stand-in, named `standin-*.webp`
      so they are easy to find. Replace with real photographs of the team,
      the vans and actual work — especially the team photo on /about/ and the
      before/after images.

## Cookies and consent

- [ ] **Decided: no cookie banner.** The site sets no cookies and loads no
      third-party assets, so none is required. Complianz is installed, active
      and deliberately unconfigured. See the "Cookies and consent" section of
      the README.
- [ ] **Configure Complianz before adding anything that tracks.** Analytics, an
      embedded map or video, a chat widget, a social feed, a tracking pixel, or
      any asset served from another domain. The wizard must be completed by
      someone who can answer its legal questions — do not script it.
- [ ] **Check the cookie policy still tells the truth** on the day of launch.
      `/cookie-policy/` states that the site sets no tracking or advertising
      cookies and loads nothing from a third party. If that stops being true
      and the page is not updated, the page becomes a false statement.

## The blog

- [ ] **Read the ten posts before launch.** They are written from general
      cleaning knowledge and the local geology, not from the client's own
      practice. Anything that describes how *we* work — the two-pass after
      builders clean, how keys are labelled and stored, what is and is not in a
      deep clean, the no-contract line, charging part of a visit for a failed
      entry — must match what the business actually does, or be cut.
- [ ] **Check the claims that touch the law.** The deposit-scheme and
      professional-carpet-cleaning-clause passages in
      `end-of-tenancy-what-inventory-clerks-check` are written cautiously and
      deliberately avoid saying such a clause is unenforceable. Have someone
      confirm them rather than sharpening them.
- [ ] **Blog images reuse the service placeholders.** Each post points at one of
      the existing slots in `scripts/php/50-media.php`, so when real photographs
      land the posts inherit them. If you would rather each post had its own
      picture, add new slots to `assets/source-images/` and the `ALT` table in
      `scripts/make-images.mjs`, then repoint the map.
- [ ] **Dates are spread across 2026** so the archive sorts sensibly. Decide
      whether to keep them, re-date them to the real publication days, or
      publish the backlog gradually.

## Images

- [ ] **Every photograph is generated imagery.** Twelve came from the Figma
      design file; the before/after pair was generated to match. Replacing them
      is one step: drop licensed photographs into `assets/source-images/`, named
      after the slot they fill, and run `./scripts/50-media.sh`. The slot names
      and shapes are listed in `assets/source-images/README.md`.
- [ ] **The team photograph shows four people who do not exist.** It sits on the
      home page under copy about a family-run company and its cleaners. Showing
      invented staff as your team is a misrepresentation to customers, and a
      promise to anyone who books expecting to meet them. Replace it with your
      own people, with their written permission, or remove the section.
- [ ] **Establish who owns the generated images** before trading on them.
      Authorship and copyright in AI-generated images are unsettled in the UK,
      and the design file's twelve came from a third party whose terms nobody
      here has read. Get this in writing from the designer.
- [ ] **Keep the licence for each photograph**, and record what was used where.
      Check that it covers commercial use on a website.
- [ ] **The hero shows Westminster through the window.** The Palace of
      Westminster and Elizabeth Tower are visible behind the cleaner, about
      twelve miles from Kingston upon Thames and not a view any home here has.
      Anyone local will notice.
- [ ] **Get written permission** from anyone recognisable in a photograph, and
      from the homeowner for any interior. Someone's kitchen is personal data
      about them.
- [ ] **Write the alt text** for each new photograph in the `ALT` table at the
      top of `scripts/make-images.mjs`. The build fails if a slot has none.
- [ ] **The before/after slider shows a cleaning that never took place.** It is
      at least now one kitchen rather than two: the design file's pair was two
      unrelated sinks with different tiles, worktop and tap, which a wipe
      slider presented as a single room transformed. The replacement pair was
      generated to match, framing and all. But a before/after is a claim about
      work performed, and this one makes that claim about an invented kitchen.
      Under the DMCC Act a misleading before/after is a problem in its own
      right. Photograph a real job, with the customer's written permission,
      from one spot and with the camera unmoved between the two shots.

## Legal pages

- [ ] **Have a solicitor review all four.** `/privacy-policy/`, `/terms/`,
      `/cookie-policy/` and `/complaints/` are developer drafts. They describe
      what the site really does, but consumer contract law and UK GDPR are not
      things to take a developer's word for.
- [ ] **Fill in every highlighted value.** Search the pages for `bw-todo`:
      company number, registered office, ICO registration number, the hosting
      and email providers and their countries, retention periods, notice
      periods, the no-access charge, the insurance excess and liability cap,
      and the "last updated" dates.
- [ ] **Delete the four draft notices** (`bw-draft-notice`) once the pages have
      been reviewed. They are deliberately loud so they cannot go live unnoticed.
- [ ] **Re-check the cookie policy against the finished site.** It describes the
      site as built — no analytics, no pixels, self-hosted fonts. Adding any of
      those makes the page untrue and, under PECR, usually requires a consent
      banner.
- [ ] **Confirm the complaints time limits** (48 hours to report, 5 working days
      to resolve) are the client's actual policy and not just sensible defaults.
- [ ] **Confirm the ICO registration** (the data protection fee) is in place.
      The privacy policy names the ICO as the complaint route.
- [ ] **Confirm the insurance** before it is mentioned anywhere. "Vetted and
      insured" appears in the hero, the footer and three service pages.

## Reviews

- [ ] **Replace or remove the three sample reviews.** They came with the design
      and are labelled as samples on the page. Publishing a fake review is
      illegal under the DMCC Act 2024. No review has been invented — these three
      are the only ones on the site, and `/reviews/` works without them.
- [ ] **Check the "4.9 from 312 reviews" figure**, which appears in the hero and
      beside every review. It is a sample number and must match reality or go.

## Enquiries

- [ ] **Clear the test entries.** Submitting the forms during Phase 5 left
      sample enquiries under Fluent Forms → Entries, addressed to
      `@example.test`. Delete them before handover so the client's first real
      enquiry is the first thing in the list.
- [ ] **Check the office address.** Every form emails
      `hello@brightwellcleaning.co.uk`, set by `BRIGHTWELL_ENQUIRY_EMAIL`.
      Confirm that is the inbox somebody actually reads.

## Keys and services

- [ ] **Cloudflare Turnstile.** Site key and secret key are empty, so the only
      spam protection running is the honeypot and the field validation. Set
      `BRIGHTWELL_TURNSTILE_SITE_KEY` and `BRIGHTWELL_TURNSTILE_SECRET_KEY` in
      `wp-config.php` and the widget appears on all four forms by itself —
      there is nothing to rebuild. While the keys are missing the check is
      skipped rather than failed, so no enquiry is ever lost to it; an admin
      notice on the Fluent Forms screens says the keys are needed.
- [ ] **SMTP.** WP Mail SMTP is set up with placeholders for Brevo or Postmark.
      Add the real API key, then publish the SPF, DKIM and DMARC DNS records.
- [ ] **Google reviews.** The reviews block is editable cards for now. Wiring it
      to the Google Places API needs an API key — none is committed.
- [ ] **Google Search Console and Analytics.** Not set up.

## Design system

- [ ] **Reconcile the type scale and spacing scale with Figma.** Both were
      assumed, because the Figma MCP server was not authorised during the
      build. See "Two deviations" in the README. One edit to `theme.json`.
- [ ] **Decide on `field-border` `#748E82`.** It was added so form fields meet
      WCAG 2.2 SC 1.4.11; the design's own border tokens reach only 1.30:1 and
      1.76:1 against white. If the client prefers their original colour, the
      site cannot claim WCAG 2.2 AA.
- [ ] **Delete the `/style-guide/` page.** It is a build tool, not a page for
      visitors.
- [ ] Dismiss the Wordfence "get a licence" prompt in the admin.

## Home page

- [ ] **The order of the 15 sections is an assumption.** Figma frame 11:275 was
      never readable, so the running order was inferred from the widget list in
      Section 7 of the brief. Check it against the design and reorder in the
      page editor — each section is a separate pattern, so reordering is drag
      and drop.
- [ ] **Every image on the site is still a captioned placeholder.** Phase 7
      built the pipeline around them; it did not supply photographs. See the
      "Images" section below for how to swap them in — it is one command.
- [x] ~~The hero, quote and newsletter forms are not yet wired to Fluent
      Forms.~~ Done in Phase 5. All four forms are live and send both emails;
      `node scripts/test-forms.mjs` proves it against real sent mail.

## Service and area pages

- [ ] **The eight service photographs are placeholders**, as is every other
      image. Each page's featured image is a captioned SVG, so every service
      hero is a flat colour with a caption on it until real files arrive.
- [ ] **Check the guide prices on each service page against the real ones.**
      They match the home page's table, but every figure on this site is a
      sample until somebody confirms it.
- [ ] **Postcodes** are covered under "Prices and coverage" above. The eight
      town pages and the structured data are checked against the checker by
      `node scripts/check-coverage.mjs`.
- [ ] Area pages are 260&ndash;290 words each. The brief asks for 250&ndash;400,
      so they are in range, but they are worth a read by somebody who knows the
      area before launch.

## Deploying and handover

- [ ] **Run `./scripts/90-export.sh`** on the final build. It produces
      `exports/brightwell-<date>/` and a checksummed tarball: the theme, the
      blocks plugin, the mu-plugin, a full database dump, a WXR content export,
      the four forms on their own, and the uploads.
- [ ] **Import `database.sql`, not `content.xml`,** for a first launch. The WXR
      file drops the Fluent Forms tables, the Rank Math settings and the
      per-page SEO meta — importing it alone gives a site that looks right and
      has no working forms.
- [ ] **Search-and-replace the domain after importing**, then
      `wp rewrite flush --hard`. Without the flush every page except the home
      page answers 404.
- [ ] **Put the secrets in `wp-config.php`, never in the database or Git** —
      `BRIGHTWELL_ENQUIRY_EMAIL`, the two Turnstile keys, and the `WPMS_*` SMTP
      constants. Keep a copy somewhere safe: UpdraftPlus does not back up
      `wp-config.php`.
- [ ] **Set up UpdraftPlus on the live host**: an off-server destination first,
      then database daily and files weekly, then **restore one onto staging to
      prove it works**. A backup contains customers' names, addresses and phone
      numbers, so the destination is somewhere you would be happy to defend.
- [ ] **Re-run every check against the real host**, not localhost. All of them
      take `BRIGHTWELL_URL`. `audit.mjs` fails on any third-party request,
      which is the quickest way to catch a plugin phoning home.
- [ ] **Hand over the README.** Its "How the client edits the site" section is
      written for whoever runs the business, not for a developer.

## Checks

- [x] ~~Lighthouse mobile: Performance ≥ 90, Accessibility ≥ 95, Best
      practices ≥ 95, SEO ≥ 95.~~ Met on all three pages against a
      production-like local build: Accessibility, Best practices and SEO are
      100 across the board; Performance is 94 and 97 on Contact and a post,
      and 88–91 on the home page.
- [ ] **Re-run Lighthouse against staging** and confirm the home page clears
      90 there. It oscillates either side of the line locally because this
      Docker container's TTFB is ~2.2s of a ~3.5s LCP — unthrottled, the same
      page has an LCP under 0.5s. Run it on the real host before deciding
      whether anything needs doing.
- [ ] **Set cache headers on the live host.** Lighthouse flags the static
      assets; the local container sends none. Nothing in the site can fix it.
- [ ] **Consider dropping `fluentform-public-default.css`** (~300ms of
      render-blocking on every page with a form). The theme restyles forms
      itself, so it may be redundant — but test with
      `node scripts/test-forms.mjs` and look at all four forms before
      shipping it.
- [ ] Submit every form on staging and confirm both emails arrive and the entry
      is stored.
- [ ] **Remove the local-only settings**: the Mailpit SMTP host, `WP_DEBUG`
      and `WP_DEBUG_LOG`. Leaving debug display on is how SQL errors ended up
      printed into `robots.txt` during Phase 9.
- [ ] **After re-running any page script on its own, run
      `./scripts/40-forms.sh` too** — or just `./scripts/setup.sh`, which runs
      everything in the right order. Page ids are referenced by the form
      redirects. The scripts now update in place rather than recreate, so this
      should no longer bite, but `node scripts/test-forms.mjs` is the proof.
- [ ] `node scripts/check-coverage.mjs` — the checker, the structured data and
      the area pages all claim the same coverage.
- [ ] `node scripts/check-schema.mjs` — and confirm it still refuses review and
      rating markup. When real reviews arrive, removing that guard is a
      deliberate act by someone who has read why it is there.
- [ ] **Delete `exports/` from the handover copy** if it is going anywhere
      public. A database dump contains every enquiry.
