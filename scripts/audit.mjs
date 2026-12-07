#!/usr/bin/env node
/**
 * Page audit, run against the local site.
 *
 *   node scripts/audit.mjs /style-guide/ [--viewport desktop|mobile] [--type]
 *
 * Checks the things that are easy to get wrong and hard to see:
 *
 *   - external requests  — the site must load no third-party asset, because
 *                          a request to Google Fonts would send the visitor's
 *                          IP address to Google without consent (UK GDPR).
 *   - heading order      — exactly one H1, and no skipped levels.
 *   - images             — every image needs alt text (empty alt is allowed
 *                          only on decorative images).
 *   - links              — no link whose only text is "click here" or similar,
 *                          and no empty link.
 *   - forms              — every control has a label.
 *   - console and HTTP   — errors, and any response of 400 or worse.
 *
 * --type additionally dumps the computed size of every type preset, which is
 * how the type scale is checked against the Figma text styles.
 */

import { chromium } from 'playwright';

// Width and height must sit inside `viewport`; at the top level Playwright
// ignores them and falls back to its 1280x720 default.
const VIEWPORTS = {
	desktop: { viewport: { width: 1440, height: 1024 } },
	tablet: { viewport: { width: 1024, height: 900 } },
	mobile: {
		viewport: { width: 390, height: 844 },
		deviceScaleFactor: 2,
		isMobile: true,
		hasTouch: true,
	},
};

const argv = process.argv.slice(2);
const target = argv.find((a) => !a.startsWith('--')) ?? '/';
const viewport = VIEWPORTS[argv[argv.indexOf('--viewport') + 1]] ?? VIEWPORTS.desktop;
const wantType = argv.includes('--type');
/*
 * A 404 page is supposed to answer 404, and a browser logs that as a console
 * error. Without this the only correct not-found page on the site is the one
 * that fails the audit.
 */
const expectStatus = argv.includes('--expect') ? Number(argv[argv.indexOf('--expect') + 1]) : 200;

const BASE = process.env.BRIGHTWELL_URL ?? 'http://localhost:8888';
const url = /^https?:\/\//.test(target) ? target : BASE + target;

const browser = await chromium.launch();
const context = await browser.newContext({ ...viewport, locale: 'en-GB', timezoneId: 'Europe/London' });
const page = await context.newPage();

const consoleErrors = [];
const badResponses = [];
page.on('console', (m) => {
	if (m.type() !== 'error') return;
	// Chromium logs the main document's own non-200 as a console error too.
	if (expectStatus !== 200 && /Failed to load resource.*\b405|404|410\b/.test(m.text())) return;
	consoleErrors.push(m.text());
});
page.on('pageerror', (e) => consoleErrors.push(`pageerror: ${e.message}`));
page.on('response', (r) => {
	if (r.status() < 400) return;
	// The page we asked for is allowed to answer with the status we expected.
	if (r.url() === url && r.status() === expectStatus) return;
	badResponses.push(`${r.status()} ${r.url()}`);
});

const response = await page.goto(url, { waitUntil: 'networkidle', timeout: 60_000 });
await page.evaluate(() => document.fonts.ready);

const report = await page.evaluate(() => {
	const origin = location.origin;

	const external = [
		...new Set(
			performance
				.getEntriesByType('resource')
				.map((r) => r.name)
				.filter((n) => !n.startsWith(origin) && !n.startsWith('data:') && !n.startsWith('blob:'))
		),
	];

	const headings = [...document.querySelectorAll('main h1, main h2, main h3, main h4, main h5, main h6')]
		.map((h) => ({ level: Number(h.tagName[1]), text: h.textContent.trim().slice(0, 60) }));

	const headingProblems = [];
	const h1s = headings.filter((h) => h.level === 1);
	if (h1s.length !== 1) headingProblems.push(`${h1s.length} H1 elements in <main> (expected exactly 1)`);
	let prev = 0;
	for (const h of headings) {
		if (prev && h.level > prev + 1) {
			headingProblems.push(`H${prev} jumps straight to H${h.level}: "${h.text}"`);
		}
		prev = h.level;
	}

	const images = [...document.querySelectorAll('img')]
		.filter((i) => i.getAttribute('alt') === null)
		.map((i) => i.currentSrc || i.src);

	/*
	 * Images that are much bigger than the space they are drawn in, and
	 * images with no intrinsic size.
	 *
	 * A wrong `sizes` attribute is invisible: the picture looks perfect and
	 * the phone quietly downloads the desktop rendition. Missing width and
	 * height are just as quiet — the page looks right once it has loaded,
	 * having shifted under the reader's thumb on the way.
	 */
	const dpr = window.devicePixelRatio || 1;
	const oversized = [];
	const unsized = [];

	for (const i of document.querySelectorAll('img')) {
		const box = i.getBoundingClientRect();
		const drawn = Math.round(box.width * dpr);
		const name = (i.currentSrc || i.src || '').split('/').pop();

		if (!i.getAttribute('width') || !i.getAttribute('height')) {
			unsized.push(name);
		}

		// Nothing useful to say about an image that is hidden or not laid out.
		if (!i.complete || drawn < 8 || !i.naturalWidth) continue;

		// 1.6x leaves room for the gap between the widths that exist: a 500px
		// slot has to take the 800 rendition, and that is correct.
		if (i.naturalWidth > drawn * 1.6) {
			oversized.push(`${name} is ${i.naturalWidth}px for a ${drawn}px slot`);
		}
	}

	const vagueLink = /^(click here|here|read more|more|link|this)$/i;
	const links = [...document.querySelectorAll('a[href]')]
		.map((a) => ({
			text: (a.textContent || '').trim(),
			label: a.getAttribute('aria-label'),
			href: a.getAttribute('href'),
			hasImg: !!a.querySelector('img, svg'),
		}))
		.filter((a) => (!a.text && !a.label && !a.hasImg) || vagueLink.test(a.text));

	const controls = [...document.querySelectorAll('input, select, textarea')]
		.filter((el) => !['hidden', 'submit', 'button', 'reset'].includes(el.type))
		.filter((el) => {
			if (el.getAttribute('aria-label') || el.getAttribute('aria-labelledby')) return false;
			if (el.id && document.querySelector(`label[for="${CSS.escape(el.id)}"]`)) return false;
			return !el.closest('label');
		})
		.map((el) => `${el.tagName.toLowerCase()}${el.type ? `[type=${el.type}]` : ''}${el.name ? ` name=${el.name}` : ''}`);

	// Horizontal overflow: the page must never scroll sideways, least of all on
	// a phone. Only a real document overflow counts — an element that sticks out
	// inside its own scroll container (a wide table in an overflow-x box, say)
	// is deliberate, so ancestors with a scrolling or clipping overflow-x are
	// treated as boundaries.
	const vw = document.documentElement.clientWidth;
	const docOverflow = document.documentElement.scrollWidth - vw;

	const inScroller = (el) => {
		for (let n = el.parentElement; n && n !== document.body; n = n.parentElement) {
			if (['auto', 'scroll', 'hidden'].includes(getComputedStyle(n).overflowX)) return true;
		}
		return false;
	};

	const overflow =
		docOverflow <= 1
			? []
			: [...document.querySelectorAll('body *')]
					.filter((el) => !inScroller(el))
					.map((el) => {
						const r = el.getBoundingClientRect();
						return { el, right: r.right + window.scrollX, width: r.width };
					})
					.filter((x) => x.right > vw + 1)
					.sort((a, b) => b.right - a.right)
					.slice(0, 6)
					.map((x) => {
						const el = x.el;
						const id = el.id ? `#${el.id}` : '';
						const cls =
							typeof el.className === 'string' && el.className
								? `.${el.className.trim().split(/\s+/).slice(0, 3).join('.')}`
								: '';
						return `${el.tagName.toLowerCase()}${id}${cls} — right edge ${Math.round(x.right)}px, width ${Math.round(x.width)}px`;
					});

	const fonts = [...new Set([...document.fonts].map((f) => `${f.family} ${f.weight} ${f.status}`))];

	return { external, headings, headingProblems, images, oversized, unsized, links, controls, fonts, overflow, docOverflow, viewportWidth: vw, title: document.title };
});

let typeRows = null;
if (wantType) {
	typeRows = await page.evaluate(() => {
		const slugs = ['display','heading-xl','heading-lg','price','heading-md','card','body-large','body','body-small','label','eyebrow'];
		return slugs.map((s) => {
			const el = document.querySelector(`.has-${s}-font-size`);
			if (!el) return { slug: s, found: false };
			const cs = getComputedStyle(el);
			return { slug: s, found: true, px: cs.fontSize, lh: cs.lineHeight, weight: cs.fontWeight, family: cs.fontFamily.split(',')[0].replace(/"/g, '') };
		});
	});
}

await browser.close();

const fail = [];
const line = (s = '') => console.log(s);

line(`${response?.status()} ${url}`);
line(`title: ${report.title}`);
line();

line('— third-party requests (must be none) —');
if (report.external.length) {
	fail.push('loads third-party assets');
	report.external.forEach((u) => line(`  FAIL ${u}`));
} else line('  ok  every asset is served from this origin');
line();

line('— headings —');
report.headings.forEach((h) => line(`  H${h.level} ${'  '.repeat(h.level - 1)}${h.text}`));
if (report.headingProblems.length) {
	fail.push('heading order');
	report.headingProblems.forEach((p) => line(`  FAIL ${p}`));
} else line('  ok  one H1, no skipped levels');
line();

line('— images without an alt attribute —');
if (report.images.length) {
	fail.push('images missing alt');
	report.images.forEach((s) => line(`  FAIL ${s}`));
} else line('  ok  every image has alt');
line();

line('— image sizing —');
if (report.unsized.length) {
	fail.push('images with no width/height');
	report.unsized.forEach((s) => line(`  FAIL no width/height: ${s}`));
}
if (report.oversized.length) {
	fail.push('oversized images');
	report.oversized.forEach((s) => line(`  FAIL ${s}`));
}
if (!report.unsized.length && !report.oversized.length) {
	line('  ok  every image is sized and none is oversized for its slot');
}
line();

line('— unclear or empty links —');
if (report.links.length) {
	fail.push('link text');
	report.links.forEach((l) => line(`  FAIL "${l.text}" -> ${l.href}`));
} else line('  ok  all links have meaningful text');
line();

line('— form controls without a label —');
if (report.controls.length) {
	fail.push('unlabelled controls');
	report.controls.forEach((c) => line(`  FAIL ${c}`));
} else line('  ok  every control is labelled');
line();

line(`— horizontal overflow at ${report.viewportWidth}px —`);
if (report.docOverflow > 1) {
	fail.push('horizontal overflow');
	line(`  FAIL the document scrolls ${report.docOverflow}px sideways`);
	report.overflow.forEach((o) => line(`       ${o}`));
} else line('  ok  no sideways scroll');
line();

line('— console errors —');
if (consoleErrors.length) {
	fail.push('console errors');
	[...new Set(consoleErrors)].forEach((e) => line(`  FAIL ${e}`));
} else line('  ok  none');
line();

line('— responses of 400 or worse —');
if (badResponses.length) {
	fail.push('bad responses');
	[...new Set(badResponses)].forEach((r) => line(`  FAIL ${r}`));
} else line('  ok  none');
line();

line('— fonts —');
report.fonts.forEach((f) => line(`  ${f}`));

if (typeRows) {
	line();
	line(`— computed type scale at ${viewport.viewport.width}px —`);
	for (const r of typeRows) {
		line(
			r.found
				? `  ${r.slug.padEnd(11)} ${r.px.padStart(8)}  line-height ${r.lh.padEnd(9)} weight ${String(r.weight).padEnd(4)} ${r.family}`
				: `  ${r.slug.padEnd(11)} NOT FOUND on this page`
		);
	}
}

line();
if (fail.length) {
	line(`FAILED: ${fail.join(', ')}`);
	process.exitCode = 1;
} else {
	line('PASSED');
}
