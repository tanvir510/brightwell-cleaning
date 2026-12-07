#!/usr/bin/env node
/**
 * Performance measurement, against the local site.
 *
 *   node scripts/perf.mjs [path ...] [--viewport desktop|mobile] [--json]
 *
 * This is not Lighthouse. Lighthouse is not a dependency of this project and
 * installing one was not agreed, so the numbers that matter are measured here
 * with Playwright, which is already here for the screenshots and the form
 * tests. What it gives up is the single headline score; what it keeps is every
 * metric that score is built from, measured in a real Chromium against the
 * real site.
 *
 * Measured per page:
 *
 *   LCP            Largest Contentful Paint, and which element it was. The
 *                  element matters more than the number — a hero image that is
 *                  the LCP is normal, a web font or a cookie banner is a bug.
 *   CLS            Cumulative Layout Shift, with the worst-shifting element
 *                  named, because "0.12" tells you nothing about what to fix.
 *   long tasks     Anything over 50ms on the main thread. This site runs a few
 *                  hundred lines of plain JavaScript, so the answer should be
 *                  none, and any entry here is worth reading.
 *   transfer       Bytes over the wire, split by type, and the request count.
 *   blocking       Stylesheets and synchronous scripts in <head>, which hold
 *                  up the first paint. Each one has to earn its place.
 *
 * Thresholds below are Google's "good" bands, except the budgets, which are
 * this project's own and are deliberately tight for a brochure site.
 */

import { chromium } from 'playwright';

/*
 * Two kinds of number here, and it matters which is which.
 *
 * The first three are quality gates: Google's "good" bands for LCP and CLS,
 * and zero long tasks because this site runs a few hundred lines of plain
 * JavaScript and has no excuse for blocking the main thread. If one of these
 * fails, the page is worse for the reader.
 *
 * The last three are regression guards, set just above where the site
 * currently sits. They are not aspirations — they are a tripwire. The stack
 * has a fixed cost (Fluent Forms brings three stylesheets and jQuery; core
 * ships a stylesheet per block used) and the point of the number is that it
 * should go down over time and must never quietly go up. Lower one whenever
 * the real figure drops below it.
 */
const BUDGET = {
	// Quality gates.
	lcp: 2500,       // ms, Google's "good"
	cls: 0.1,        // Google's "good"
	longTasks: 0,

	// Regression guards.
	requests: 32,    // home page, before scrolling
	transferKb: 600,
	blocking: 8,     // theme CSS + core block CSS + Fluent Forms' three
};

const VIEWPORTS = {
	desktop: { viewport: { width: 1440, height: 1024 } },
	mobile: { viewport: { width: 390, height: 844 }, deviceScaleFactor: 2, isMobile: true, hasTouch: true },
};

const argv = process.argv.slice(2);
const asJson = argv.includes('--json');
const vpName = argv[argv.indexOf('--viewport') + 1] ?? 'desktop';
const viewport = VIEWPORTS[vpName] ?? VIEWPORTS.desktop;
const paths = argv.filter((a) => !a.startsWith('--') && a !== vpName);
const targets = paths.length ? paths : ['/'];

const BASE = process.env.BRIGHTWELL_URL ?? 'http://localhost:8888';

const browser = await chromium.launch();
const results = [];

for (const path of targets) {
	const context = await browser.newContext({ ...viewport, locale: 'en-GB', timezoneId: 'Europe/London' });
	const page = await context.newPage();

	const transfers = [];
	page.on('response', async (r) => {
		const h = r.headers();
		transfers.push({
			url: r.url(),
			type: (h['content-type'] ?? '').split(';')[0],
			// encodedBodySize is not on the response object; the resource
			// timing entries below are authoritative. This is the fallback.
			size: Number(h['content-length'] ?? 0),
		});
	});

	/*
	 * The observers have to be installed before any of the page's own markup
	 * runs, or the first paint is missed. addInitScript runs in every new
	 * document before anything else does.
	 */
	await page.addInitScript(() => {
		window.__perf = { lcp: 0, lcpEl: '', cls: 0, clsEl: '', longTasks: [] };

		const describe = (node) => {
			if (!node || !node.tagName) return '(anonymous)';
			const id = node.id ? `#${node.id}` : '';
			const cls = typeof node.className === 'string' && node.className
				? `.${node.className.trim().split(/\s+/).slice(0, 2).join('.')}`
				: '';
			return `${node.tagName.toLowerCase()}${id}${cls}`;
		};

		new PerformanceObserver((list) => {
			for (const e of list.getEntries()) {
				if (e.startTime > window.__perf.lcp) {
					window.__perf.lcp = e.startTime;
					window.__perf.lcpEl = e.url || describe(e.element);
				}
			}
		}).observe({ type: 'largest-contentful-paint', buffered: true });

		let worst = 0;
		new PerformanceObserver((list) => {
			for (const e of list.getEntries()) {
				// Shifts the user caused by interacting are not penalised.
				if (e.hadRecentInput) continue;
				window.__perf.cls += e.value;
				if (e.value > worst) {
					worst = e.value;
					const src = e.sources && e.sources[0];
					window.__perf.clsEl = src ? describe(src.node) : '(unknown)';
				}
			}
		}).observe({ type: 'layout-shift', buffered: true });

		new PerformanceObserver((list) => {
			for (const e of list.getEntries()) {
				window.__perf.longTasks.push(Math.round(e.duration));
			}
		}).observe({ type: 'longtask', buffered: true });
	});

	await page.goto(BASE + path, { waitUntil: 'load', timeout: 60_000 });
	await page.evaluate(() => document.fonts.ready);

	/*
	 * Snapshot the resources now, before scrolling. Everything loaded up to
	 * this point is what a visitor pays for to see the page; the lazy images
	 * further down are paid for only if they scroll, and counting those
	 * against a page-weight budget punishes a long page for being long.
	 */
	const initial = await page.evaluate(() => {
		const nav = performance.getEntriesByType('navigation')[0];
		return {
			bytes: performance.getEntriesByType('resource')
				.reduce((t, r) => t + (r.encodedBodySize || r.transferSize || 0), 0)
				+ (nav ? nav.encodedBodySize || nav.transferSize || 0 : 0),
			count: performance.getEntriesByType('resource').length + 1,
		};
	});

	/*
	 * LCP is only final once the page stops changing. Scrolling settles lazy
	 * images and any late shift, which is what a reader would cause anyway,
	 * then we come back to the top and let it go quiet.
	 */
	await page.evaluate(async () => {
		await new Promise((r) => setTimeout(r, 400));
		window.scrollTo(0, document.body.scrollHeight);
		await new Promise((r) => setTimeout(r, 600));
		window.scrollTo(0, 0);
		await new Promise((r) => setTimeout(r, 400));
	});

	const data = await page.evaluate(() => {
		const res = performance.getEntriesByType('resource').map((r) => ({
			name: r.name,
			kind: r.initiatorType,
			bytes: r.encodedBodySize || r.transferSize || 0,
		}));

		const nav = performance.getEntriesByType('navigation')[0];

		const blocking = [
			...document.querySelectorAll('head link[rel="stylesheet"], head script[src]:not([defer]):not([async]):not([type="module"])'),
		].map((el) => el.getAttribute('href') || el.getAttribute('src'));

		return {
			...window.__perf,
			resources: res,
			blocking,
			docBytes: nav ? nav.encodedBodySize || nav.transferSize || 0 : 0,
			ttfb: nav ? Math.round(nav.responseStart) : 0,
			domContentLoaded: nav ? Math.round(nav.domContentLoaded) : 0,
		};
	});

	await context.close();

	const byKind = {};
	let total = data.docBytes;

	for (const r of data.resources) {
		const kind = r.kind === 'link' ? 'css' : r.kind === 'script' ? 'js' : r.kind === 'img' ? 'img' : r.kind === 'css' ? 'font' : r.kind;
		byKind[kind] = (byKind[kind] ?? 0) + r.bytes;
		total += r.bytes;
	}

	results.push({
		path,
		initialKb: Math.round(initial.bytes / 1024),
		initialRequests: initial.count,
		lcp: Math.round(data.lcp),
		lcpEl: String(data.lcpEl).replace(BASE, ''),
		cls: Number(data.cls.toFixed(4)),
		clsEl: data.clsEl,
		longTasks: data.longTasks,
		ttfb: data.ttfb,
		requests: data.resources.length + 1,
		transferKb: Math.round(total / 1024),
		byKind: Object.fromEntries(Object.entries(byKind).map(([k, v]) => [k, Math.round(v / 1024)])),
		blocking: data.blocking.map((b) => String(b).replace(BASE, '').replace(/\?ver=.*$/, '')),
	});
}

await browser.close();

if (asJson) {
	console.log(JSON.stringify(results, null, 2));
	process.exit(0);
}

const fail = [];
const line = (s = '') => console.log(s);
const verdict = (ok) => (ok ? 'ok  ' : 'FAIL');

line(`performance — ${vpName} ${viewport.viewport.width}x${viewport.viewport.height}`);
line();

for (const r of results) {
	line(`${r.path}`);

	const checks = [
		[`LCP ${r.lcp}ms`, r.lcp <= BUDGET.lcp, `  (${r.lcpEl})`],
		[`CLS ${r.cls}`, r.cls <= BUDGET.cls, r.cls > 0 ? `  (worst: ${r.clsEl})` : ''],
		[`long tasks ${r.longTasks.length}`, r.longTasks.length <= BUDGET.longTasks, r.longTasks.length ? `  (${r.longTasks.join('ms, ')}ms)` : ''],
		[`${r.initialRequests} requests before scrolling`, r.initialRequests <= BUDGET.requests, ''],
		[`${r.initialKb} KB before scrolling`, r.initialKb <= BUDGET.transferKb, `  (whole page scrolled: ${r.transferKb} KB — ${Object.entries(r.byKind).map(([k, v]) => `${k} ${v}KB`).join(', ')})`],
		[`${r.blocking.length} render-blocking in head`, r.blocking.length <= BUDGET.blocking, r.blocking.length ? `\n       ${r.blocking.join('\n       ')}` : ''],
	];

	for (const [label, ok, extra] of checks) {
		line(`  ${verdict(ok)} ${label}${extra}`);
		if (!ok) fail.push(`${r.path}: ${label}`);
	}

	line(`       TTFB ${r.ttfb}ms`);
	line();
}

if (fail.length) {
	line(`FAILED (${fail.length}):`);
	fail.forEach((f) => line(`  ${f}`));
	process.exitCode = 1;
} else {
	line('PASSED');
}
