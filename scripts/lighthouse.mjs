#!/usr/bin/env node
/**
 * Lighthouse, against the four thresholds the brief sets.
 *
 *   node scripts/lighthouse.mjs [path ...] [--desktop] [--open]
 *
 * Targets, mobile: Performance >= 90, Accessibility >= 95,
 * Best practices >= 95, SEO >= 95.
 *
 * Mobile by default, because that is what the brief asks for and because
 * Lighthouse's mobile run throttles the CPU and the network — a desktop run
 * on localhost flatters everything and proves very little.
 *
 * This complements scripts/perf.mjs rather than replacing it. Lighthouse
 * gives the four headline numbers; perf.mjs names the element that was the
 * LCP and the element that shifted, which is what you need to fix anything.
 * Lighthouse is also slow and a little noisy run to run, so perf.mjs is the
 * one to use while iterating.
 */

import { writeFileSync, mkdirSync } from 'node:fs';
import lighthouse from 'lighthouse';
import { chromium } from 'playwright';

const TARGETS = {
	performance: 90,
	accessibility: 95,
	'best-practices': 95,
	seo: 95,
};

const argv = process.argv.slice(2);
const desktop = argv.includes('--desktop');
const paths = argv.filter((a) => !a.startsWith('--'));
const targets = paths.length ? paths : ['/', '/contact/', '/oven-cleaning-what-works/'];

const BASE = process.env.BRIGHTWELL_URL ?? 'http://localhost:8888';
const OUT = 'docs/lighthouse';
mkdirSync(OUT, { recursive: true });

/*
 * Lighthouse drives Chrome over the DevTools protocol and needs a browser
 * with remote debugging on. Playwright is already a dependency and already
 * ships a Chromium, so it launches that rather than requiring a system Chrome
 * that may not exist on a build machine.
 */
const browser = await chromium.launch({ args: ['--remote-debugging-port=9222'] });
const port = 9222;

const rows = [];
const fail = [];

for (const path of targets) {
	const url = BASE + path;
	process.stderr.write(`  running ${path} …\n`);

	const result = await lighthouse(
		url,
		{
			port,
			output: ['json', 'html'],
			logLevel: 'error',
			screenEmulation: desktop ? { disabled: true } : undefined,
			formFactor: desktop ? 'desktop' : 'mobile',
			throttlingMethod: 'simulate',
			...(desktop ? { throttling: { rttMs: 40, throughputKbps: 10240, cpuSlowdownMultiplier: 1 } } : {}),
		},
		undefined
	);

	const lhr = result.lhr;
	const slug = path.replace(/\W+/g, '-').replace(/^-|-$/g, '') || 'home';
	writeFileSync(`${OUT}/${slug}-${desktop ? 'desktop' : 'mobile'}.html`, result.report[1]);

	const scores = {};
	for (const key of Object.keys(TARGETS)) {
		scores[key] = Math.round((lhr.categories[key]?.score ?? 0) * 100);
		if (scores[key] < TARGETS[key]) {
			fail.push(`${path}: ${lhr.categories[key].title} ${scores[key]} (needs ${TARGETS[key]})`);
		}
	}

	rows.push({
		path,
		...scores,
		lcp: lhr.audits['largest-contentful-paint']?.displayValue ?? '—',
		cls: lhr.audits['cumulative-layout-shift']?.displayValue ?? '—',
		tbt: lhr.audits['total-blocking-time']?.displayValue ?? '—',
		/* Anything that cost a category points, worth naming in the output. */
		failed: Object.values(lhr.audits)
			.filter((a) => a.score !== null && a.score < 0.9 && a.scoreDisplayMode !== 'informative')
			.map((a) => a.title),
	});
}

await browser.close();

const pad = (s, n) => String(s).padEnd(n);
console.log();
console.log(`Lighthouse ${desktop ? 'desktop' : 'mobile'} — targets: Perf ${TARGETS.performance}, A11y ${TARGETS.accessibility}, BP ${TARGETS['best-practices']}, SEO ${TARGETS.seo}`);
console.log();
console.log(`  ${pad('page', 34)} ${pad('Perf', 6)}${pad('A11y', 6)}${pad('BP', 6)}${pad('SEO', 6)}  LCP / CLS / TBT`);
console.log(`  ${'-'.repeat(34)} ${'-'.repeat(24)}  ${'-'.repeat(26)}`);

for (const r of rows) {
	const mark = (v, t) => `${v}${v < t ? '!' : ' '}`;
	console.log(
		`  ${pad(r.path, 34)} ` +
			`${pad(mark(r.performance, TARGETS.performance), 6)}` +
			`${pad(mark(r.accessibility, TARGETS.accessibility), 6)}` +
			`${pad(mark(r['best-practices'], TARGETS['best-practices']), 6)}` +
			`${pad(mark(r.seo, TARGETS.seo), 6)}  ` +
			`${r.lcp} / ${r.cls} / ${r.tbt}`
	);
}

const everyFailure = [...new Set(rows.flatMap((r) => r.failed))];
if (everyFailure.length) {
	console.log();
	console.log('  audits that cost points:');
	everyFailure.forEach((t) => console.log(`    - ${t}`));
}

console.log();
console.log(`  reports written to ${OUT}/`);
console.log();

if (fail.length) {
	console.log(`FAILED — ${fail.length} below target:`);
	fail.forEach((f) => console.log(`  ${f}`));
	process.exitCode = 1;
} else {
	console.log('PASSED — every score meets the brief');
}
