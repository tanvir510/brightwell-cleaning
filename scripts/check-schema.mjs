#!/usr/bin/env node
/**
 * Structured data check, against the local site.
 *
 *   node scripts/check-schema.mjs [path ...]
 *
 * Google's Rich Results Test is the authority, but it needs a public URL and
 * a round trip. This catches the faults that are worth catching before then,
 * and two of them it catches better than any external validator because they
 * are specific to this site:
 *
 *   - The BreadcrumbList must match the trail the reader can see. Both come
 *     from inc/breadcrumbs.php, and this proves they still do.
 *   - There must be no review, aggregateRating or ratingValue anywhere. The
 *     only reviews on this site are the three samples that shipped with the
 *     design. Publishing those as structured data would be publishing fake
 *     reviews in the form search engines treat as fact, which the UK DMCC Act
 *     2024 makes illegal. This check is the backstop for that, and it should
 *     stay even after real reviews arrive — at which point it needs a
 *     deliberate edit by someone who has read this paragraph.
 */

const BASE = process.env.BRIGHTWELL_URL ?? 'http://localhost:8888';

const PATHS = process.argv.slice(2).filter((a) => !a.startsWith('--'));
const targets = PATHS.length
	? PATHS
	: [
			'/',
			'/services/',
			'/services/regular-cleaning/',
			'/services/end-of-tenancy-cleaning/',
			'/areas/',
			'/areas/richmond/',
			'/faq/',
			'/prices/',
			'/contact/',
			'/blog/',
			'/oven-cleaning-what-works/',
			'/category/moving-and-renting/',
			'/privacy-policy/',
		];

// Properties that must never appear. See the note above.
const FORBIDDEN = ['review', 'aggregateRating', 'ratingValue', 'reviewCount'];

const REQUIRED = {
	HouseCleaning: ['name', 'url', 'telephone', 'address', 'areaServed'],
	WebSite: ['url', 'name'],
	WebPage: ['url', 'name', 'isPartOf'],
	BreadcrumbList: ['itemListElement'],
	Service: ['name', 'provider', 'serviceType'],
	BlogPosting: ['headline', 'datePublished', 'author', 'publisher'],
	FAQPage: ['mainEntity'],
};

const fail = [];
const line = (s = '') => console.log(s);

/** Every nested key in an object, flattened. */
function* walk(node, path = '') {
	if (Array.isArray(node)) {
		for (const [i, v] of node.entries()) yield* walk(v, `${path}[${i}]`);
		return;
	}
	if (node && typeof node === 'object') {
		for (const [k, v] of Object.entries(node)) {
			yield [k, v, path ? `${path}.${k}` : k];
			yield* walk(v, path ? `${path}.${k}` : k);
		}
	}
}

/** The visible breadcrumb trail, from the HTML. */
function visibleTrail(html) {
	const nav = html.match(/<nav class="bw-crumbs"[^>]*>([\s\S]*?)<\/nav>/);
	if (!nav) return null;
	return [...nav[1].matchAll(/<(?:a|span)\b[^>]*>([^<]+)<\/(?:a|span)>/g)]
		.map((m) => m[1].trim())
		.filter((t) => t && t !== '/');
}

const decode = (s) =>
	s
		.replace(/&amp;/g, '&')
		.replace(/&#8211;/g, '–')
		.replace(/&#8217;/g, '’')
		.replace(/&middot;/g, '·')
		.replace(/&lt;/g, '<')
		.replace(/&gt;/g, '>')
		.replace(/&quot;/g, '"');

for (const path of targets) {
	const res = await fetch(BASE + path);
	const html = await res.text();

	if (res.status !== 200) {
		fail.push(`${path}: HTTP ${res.status}`);
		line(`  FAIL ${path} — HTTP ${res.status}`);
		continue;
	}

	const blocks = [...html.matchAll(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/g)];

	if (blocks.length === 0) {
		fail.push(`${path}: no structured data`);
		line(`  FAIL ${path} — no structured data`);
		continue;
	}

	/*
	 * More than one JSON-LD block means two things are describing the page.
	 * That is what switching Rank Math's schema module off prevents, and if
	 * it ever comes back on this is the check that notices.
	 */
	if (blocks.length > 1) {
		fail.push(`${path}: ${blocks.length} JSON-LD blocks — something else is emitting schema too`);
		line(`  FAIL ${path} — ${blocks.length} JSON-LD blocks`);
		continue;
	}

	let graph;
	try {
		graph = JSON.parse(blocks[0][1]);
	} catch (e) {
		fail.push(`${path}: invalid JSON — ${e.message}`);
		line(`  FAIL ${path} — invalid JSON: ${e.message}`);
		continue;
	}

	const nodes = graph['@graph'] ?? [graph];
	const types = nodes.map((n) => n['@type']);
	const problems = [];

	if (!graph['@context']) problems.push('no @context');

	// Required properties.
	for (const node of nodes) {
		const need = REQUIRED[node['@type']];
		if (!need) continue;
		for (const prop of need) {
			if (node[prop] === undefined || node[prop] === '' || (Array.isArray(node[prop]) && !node[prop].length)) {
				problems.push(`${node['@type']} is missing ${prop}`);
			}
		}
	}

	// Forbidden properties, anywhere in the tree.
	for (const [key, , where] of walk(graph)) {
		if (FORBIDDEN.includes(key)) problems.push(`forbidden property "${key}" at ${where}`);
	}

	// Every internal @id reference must resolve to a node that exists.
	const ids = new Set(nodes.map((n) => n['@id']).filter(Boolean));
	for (const [key, value, where] of walk(graph)) {
		if (key !== '@id' || typeof value !== 'string') continue;
		if (where.endsWith('@id') && where.includes('.') && !ids.has(value)) {
			problems.push(`@id reference goes nowhere: ${value} (at ${where})`);
		}
	}

	// The trail must match what the reader sees.
	const crumbs = nodes.find((n) => n['@type'] === 'BreadcrumbList');
	const visible = visibleTrail(html);

	if (crumbs && visible) {
		const inSchema = crumbs.itemListElement.map((i) => i.name);
		const onPage = visible.map(decode);
		if (JSON.stringify(inSchema) !== JSON.stringify(onPage)) {
			problems.push(`trail mismatch — schema [${inSchema.join(' / ')}] vs page [${onPage.join(' / ')}]`);
		}
	} else if (crumbs && !visible) {
		problems.push('BreadcrumbList in the markup but no trail on the page');
	} else if (!crumbs && visible) {
		problems.push('a trail on the page but no BreadcrumbList');
	}

	if (problems.length) {
		fail.push(...problems.map((p) => `${path}: ${p}`));
		line(`  FAIL ${path}`);
		problems.forEach((p) => line(`       ${p}`));
	} else {
		line(`  ok   ${path.padEnd(42)} ${types.join(', ')}`);
	}
}

line();
if (fail.length) {
	line(`FAILED — ${fail.length} problem${fail.length === 1 ? '' : 's'}`);
	process.exitCode = 1;
} else {
	line(`PASSED — ${targets.length} pages`);
}
