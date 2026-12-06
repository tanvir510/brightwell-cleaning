#!/usr/bin/env node
/**
 * Screenshot helper, used from Phase 1 onwards to check our own work against
 * the Figma frames.
 *
 *   node scripts/shot.mjs <url-or-path> [--out name] [--viewport desktop|mobile|tablet]
 *                                       [--full] [--wait ms] [--admin]
 *
 *   node scripts/shot.mjs /                 --out home-desktop --viewport desktop --full
 *   node scripts/shot.mjs /services/ironing --out ironing     --viewport mobile  --full
 *   node scripts/shot.mjs / --out prices --viewport mobile --at '.bw-pricegrid'
 *
 * Desktop is 1440px wide and mobile 390px, matching the Figma frames
 * (1440 desktop frame, 768 and 1024 breakpoints).
 *
 * Images land in docs/screenshots/.
 */

import { chromium } from 'playwright';
import { mkdir } from 'node:fs/promises';
import path from 'node:path';

/**
 * Playwright context options. The width and height must sit inside `viewport`
 * — passing them at the top level is silently ignored and every shot comes out
 * at Playwright's 1280x720 default.
 */
const VIEWPORTS = {
	desktop: { viewport: { width: 1440, height: 1024 }, deviceScaleFactor: 1 },
	tablet: { viewport: { width: 1024, height: 900 }, deviceScaleFactor: 1 },
	mobile: {
		viewport: { width: 390, height: 844 },
		deviceScaleFactor: 2,
		isMobile: true,
		hasTouch: true,
	},
};

const BASE = process.env.BRIGHTWELL_URL ?? 'http://localhost:8888';
const OUT_DIR = path.resolve(import.meta.dirname, '..', 'docs', 'screenshots');

function parseArgs(argv) {
	const opts = { viewport: 'desktop', full: false, wait: 400, admin: false };
	const rest = [];
	for (let i = 0; i < argv.length; i += 1) {
		const a = argv[i];
		if (a === '--full') opts.full = true;
		else if (a === '--admin') opts.admin = true;
		else if (a === '--out') opts.out = argv[++i];
		else if (a === '--viewport') opts.viewport = argv[++i];
		else if (a === '--wait') opts.wait = Number(argv[++i]);
		else if (a === '--at') opts.at = argv[++i];
		else if (a === '--expect') opts.expect = Number(argv[++i]);
		else rest.push(a);
	}
	opts.target = rest[0] ?? '/';
	return opts;
}

const opts = parseArgs(process.argv.slice(2));

if (!VIEWPORTS[opts.viewport]) {
	console.error(`Unknown viewport '${opts.viewport}'. Use: ${Object.keys(VIEWPORTS).join(', ')}`);
	process.exit(1);
}

const url = /^https?:\/\//.test(opts.target) ? opts.target : BASE + opts.target;
const name = opts.out ?? (opts.target.replace(/^https?:\/\//, '').replace(/[^a-z0-9]+/gi, '-').replace(/^-|-$/g, '') || 'home');
const file = path.join(OUT_DIR, `${name}-${opts.viewport}.png`);

await mkdir(OUT_DIR, { recursive: true });

const browser = await chromium.launch();
const context = await browser.newContext({
	...VIEWPORTS[opts.viewport],
	// The copy is UK English, so render with a UK locale and timezone.
	locale: 'en-GB',
	timezoneId: 'Europe/London',
	// Honour the design's reduced-motion support rather than catching
	// mid-animation frames.
	reducedMotion: 'reduce',
});

const page = await context.newPage();

// Surface page problems instead of silently shooting a broken page.
const problems = [];
// A 404 page is meant to answer 404, and the browser logs that as an error.
const expectStatus = opts.expect ?? 200;
page.on('console', (m) => {
	if (m.type() !== 'error') return;
	if (expectStatus !== 200 && /Failed to load resource/.test(m.text())) return;
	problems.push(`console: ${m.text()}`);
});
page.on('pageerror', (e) => problems.push(`pageerror: ${e.message}`));
page.on('response', (r) => {
	if (r.status() < 400) return;
	if (r.url() === url && r.status() === expectStatus) return;
	problems.push(`${r.status()} ${r.url()}`);
});

if (opts.admin) {
	await page.goto(`${BASE}/wp-login.php`, { waitUntil: 'domcontentloaded' });
	await page.fill('#user_login', process.env.WP_USER ?? 'admin');
	await page.fill('#user_pass', process.env.WP_PASS ?? 'password');
	await page.click('#wp-submit');
	await page.waitForLoadState('domcontentloaded');
}

const response = await page.goto(url, { waitUntil: 'networkidle', timeout: 60_000 });

// Fonts are hosted locally; wait for them so text is never measured unstyled.
await page.evaluate(() => document.fonts.ready);

// Images below the fold are lazy-loaded, so a full-page screenshot taken
// without scrolling captures empty boxes. Walk down the page, then back to the
// top, and wait for every image to finish.
if (opts.full) {
	await page.evaluate(async () => {
		const step = window.innerHeight;
		for (let y = 0; y < document.body.scrollHeight; y += step) {
			window.scrollTo(0, y);
			await new Promise((r) => setTimeout(r, 60));
		}
		window.scrollTo(0, 0);
	});
	await page.waitForFunction(
		() => [...document.images].every((i) => i.complete),
		null,
		{ timeout: 15_000 }
	).catch(() => console.warn('note: some images did not finish loading'));
}

// --at scrolls a section into view and shoots the viewport, which is how a
// tall page is reviewed on a phone without a 38,000px image.
if (opts.at) {
	const found = await page.evaluate((sel) => {
		const el = document.querySelector(sel);
		if (!el) return false;
		el.scrollIntoView({ block: 'start', behavior: 'instant' });
		return true;
	}, opts.at);
	if (!found) {
		console.error(`nothing matches '${opts.at}' on this page`);
		await browser.close();
		process.exit(1);
	}
	await page.waitForFunction(() => [...document.images].every((i) => i.complete), null, { timeout: 10_000 }).catch(() => {});
}

await page.waitForTimeout(opts.wait);

await page.screenshot({ path: file, fullPage: opts.full });

console.log(`${response?.status() ?? '???'}  ${url}`);
const { width, height } = VIEWPORTS[opts.viewport].viewport;
console.log(`saved ${file}  (${opts.viewport} ${width}x${height}${opts.full ? ', full page' : ''})`);
if (problems.length) {
	console.log('\nproblems on the page:');
	for (const p of [...new Set(problems)].slice(0, 20)) console.log(`  - ${p}`);
}

await browser.close();
