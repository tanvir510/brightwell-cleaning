# Before this site goes live

Everything below is a placeholder put in to build against. The site must not be
launched until each line is done. Items are added to this list as each phase
lands.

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
- [ ] **Postcodes.** The checker covers KT1–KT6, SW19, SW20, TW1, TW2, TW9–TW12.
      Confirm the real coverage area.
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

- [ ] **Every image on the site is a captioned placeholder.** Replacing them is
      one step: drop licensed photographs into `assets/source-images/`, named
      after the slot they fill, and run `./scripts/50-media.sh`. The slot names
      and shapes are listed in `assets/source-images/README.md`.
- [ ] **Keep the licence for each photograph**, and record what was used where.
      Check that it covers commercial use on a website.
- [ ] **Get written permission** from anyone recognisable in a photograph, and
      from the homeowner for any interior. Someone's kitchen is personal data
      about them.
- [ ] **Write the alt text** for each new photograph in the `ALT` table at the
      top of `scripts/make-images.mjs`. The build fails if a slot has none.
- [ ] **The before/after slider needs the same view of the same room**, taken
      from the same spot. Two different kitchens would be misleading, and
      under the DMCC Act a misleading before/after is a problem in itself.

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

## Legal

- [ ] **A solicitor must review the legal pages.** The privacy policy, cookie
      policy, terms and conditions and complaints pages are drafts written to
      cover the form data and the ICO complaint route. They are a starting
      point, not legal advice.
- [ ] Confirm the ICO registration (data protection fee) is in place.
- [ ] Confirm insurance details before they are mentioned anywhere.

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
- [ ] **Replace the 13 placeholder images.** They are flat SVGs in
      `theme/brightwell/assets/img/placeholder-*.svg`, captioned so nobody
      mistakes one for a finished image. Phase 7 swaps in real files.
- [x] ~~The hero, quote and newsletter forms are not yet wired to Fluent
      Forms.~~ Done in Phase 5. All four forms are live and send both emails;
      `node scripts/test-forms.mjs` proves it against real sent mail.

## Service and area pages

- [ ] **The eight service photographs are placeholders.** Each page's featured
      image is a captioned SVG. Phase 7 replaces them; until then every service
      hero is a flat colour with a caption on it.
- [ ] **Check the guide prices on each service page against the real ones.**
      They match the home page's table, but every figure on this site is a
      sample until somebody confirms it.
- [ ] **Postcodes.** The checker covers KT1&ndash;KT8, KT10, SW19, SW20, TW1,
      TW2, TW9&ndash;TW12. Confirm that is really the area, and that the eight
      town pages match it.
- [ ] Area pages are 260&ndash;290 words each. The brief asks for 250&ndash;400,
      so they are in range, but they are worth a read by somebody who knows the
      area before launch.

## Checks

- [ ] Lighthouse mobile: Performance ≥ 90, Accessibility ≥ 95, Best practices
      ≥ 95, SEO ≥ 95 on Home, Contact and a blog post.
- [ ] Submit every form on staging and confirm both emails arrive and the entry
      is stored.
- [ ] Remove the local-only settings: Mailpit SMTP host, `WP_DEBUG`.
