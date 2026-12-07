#!/usr/bin/env node
/**
 * Crawl the site and report every internal link that does not work.
 *
 *   node scripts/check-links.mjs
 *   node scripts/check-links.mjs --start /prices/
 *
 * The audit script checks one page's own requests. This follows the links
 * instead, which is the only way to catch a hand-written href in a template
 * part pointing at a page that was never created — the footer linked
 * /careers/ for three phases and nothing noticed, because the footer renders
 * perfectly whether or not the page behind it exists.
 *
 * Anchors are checked too: a link to #section on a page with no such id is
 * broken in a way nobody sees until they click it.
 */

const BASE = process.env.BRIGHTWELL_URL ?? 'http://localhost:8888';
const startArg = process.argv.indexOf('--start');
const START = startArg > -1 ? process.argv[startArg + 1] : '/';

/** Pages reachable only by knowing the URL still need checking. */
const EXTRA = ['/thank-you/', '/style-guide/'];

const seen = new Map();   // path -> status
const ids = new Map();    // path -> Set of element ids
const links = [];         // { from, to, text }
const queue = [new URL(START, BASE).pathname, ...EXTRA];

const isInternal = (href) => {
	if (!href) return false;
	if (/^(mailto:|tel:|javascript:|data:)/i.test(href)) return false;
	try {
		return new URL(href, BASE).origin === new URL(BASE).origin;
	} catch {
		return false;
	}
};

while (queue.length) {
	const path = queue.shift();
	if (seen.has(path)) continue;

	let res;
	try {
		res = await fetch(new URL(path, BASE), { redirect: 'follow' });
	} catch (err) {
		seen.set(path, `ERR ${err.message}`);
		continue;
	}
	seen.set(path, res.status);

	if (res.status !== 200 || !(res.headers.get('content-type') ?? '').includes('text/html')) continue;
	const html = await res.text();

	ids.set(path, new Set([...html.matchAll(/\sid="([^"]+)"/g)].map((m) => m[1])));

	for (const m of html.matchAll(/<a\b[^>]*\shref="([^"]*)"[^>]*>(.*?)<\/a>/gis)) {
		const href = m[1].replace(/&amp;/g, '&');
		if (!isInternal(href)) continue;
		const url = new URL(href, new URL(path, BASE));
		const to = url.pathname + url.hash;
		links.push({ from: path, to, text: m[2].replace(/<[^>]*>/g, '').trim().slice(0, 50) });
		if (!seen.has(url.pathname) && !queue.includes(url.pathname)) queue.push(url.pathname);
	}
}

const broken = [];
const missingAnchors = [];

for (const { from, to, text } of links) {
	const [path, hash] = to.split('#');
	const status = seen.get(path);
	if (status !== 200) {
		broken.push({ from, to, text, status });
	} else if (hash && !(ids.get(path) ?? new Set()).has(hash)) {
		missingAnchors.push({ from, to, text });
	}
}

const dedupe = (rows) => [...new Map(rows.map((r) => [`${r.from}|${r.to}`, r])).values()];

console.log(`\ncrawled ${seen.size} pages, ${links.length} internal links\n`);

const bad = dedupe(broken);
if (bad.length) {
	console.log('— broken links —');
	for (const b of bad) console.log(`  FAIL ${b.status}  ${b.to}\n        on ${b.from}  ("${b.text}")`);
} else {
	console.log('  ok  every internal link resolves');
}

const anchors = dedupe(missingAnchors);
if (anchors.length) {
	console.log('\n— links to an id that is not on the page —');
	for (const a of anchors) console.log(`  FAIL ${a.to}\n        on ${a.from}  ("${a.text}")`);
}

const failedPages = [...seen].filter(([, s]) => s !== 200);
if (failedPages.length) {
	console.log('\n— pages that did not return 200 —');
	for (const [p, s] of failedPages) console.log(`  ${s}  ${p}`);
}

const total = bad.length + anchors.length;
console.log(total ? `\nFAILED: ${total} broken` : '\nPASSED');
if (total) process.exitCode = 1;
