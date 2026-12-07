#!/usr/bin/env node
/**
 * Does the site tell everyone the same thing about where it works?
 *
 *   node scripts/check-coverage.mjs
 *
 * Three places make a claim about the coverage area, and they are written in
 * three different languages:
 *
 *   - the postcode checker block, in `data-prefixes`, which is what a visitor
 *     typing their postcode is actually tested against;
 *   - the LocalBusiness `areaServed` in the structured data, which is what a
 *     search engine is told;
 *   - the area pages themselves, one per town.
 *
 * They had drifted. The structured data was missing KT7, KT8 and KT10, so the
 * site had a page for Esher, told a visitor typing a KT10 postcode that it
 * covered them, and told Google it did not. Nothing on the page looked wrong,
 * and no other check could have caught it, because each claim was correct in
 * isolation.
 */

const BASE = process.env.BRIGHTWELL_URL ?? 'http://localhost:8888';

const fail = [];
const line = (s = '') => console.log(s);

const home = await (await fetch(BASE + '/')).text();

/* The checker, as a visitor is tested against it. */
const checker = home.match(/data-prefixes="([^"]+)"/);
if (!checker) {
	line('  FAIL no postcode checker found on the home page');
	process.exit(1);
}
const checkerPrefixes = checker[1].split(',').map((s) => s.trim()).filter(Boolean).sort();

/* The structured data, as a search engine is told it. */
const ld = home.match(/<script type="application\/ld\+json">([\s\S]*?)<\/script>/);
const graph = JSON.parse(ld[1]);
const business = (graph['@graph'] ?? []).find((n) => n['@type'] === 'HouseCleaning');

const schemaPrefixes = (business?.areaServed ?? [])
	.filter((a) => a['@type'] === 'PostalCodeRangeSpecification')
	.map((a) => a.name)
	.sort();

const schemaTowns = (business?.areaServed ?? [])
	.filter((a) => a['@type'] === 'City')
	.map((a) => a.name)
	.sort();

line('— postcode prefixes —');
line(`  checker:  ${checkerPrefixes.join(', ')}`);
line(`  schema:   ${schemaPrefixes.join(', ')}`);

const missingFromSchema = checkerPrefixes.filter((p) => !schemaPrefixes.includes(p));
const missingFromChecker = schemaPrefixes.filter((p) => !checkerPrefixes.includes(p));

if (missingFromSchema.length) {
	fail.push(`the checker accepts ${missingFromSchema.join(', ')} but the structured data does not claim them`);
}
if (missingFromChecker.length) {
	fail.push(`the structured data claims ${missingFromChecker.join(', ')} but the checker rejects them`);
}
if (!missingFromSchema.length && !missingFromChecker.length) {
	line('  ok   both agree');
}
line();

/* The area pages. */
const areas = await (await fetch(BASE + '/areas/')).text();
const areaSlugs = [...new Set([...areas.matchAll(/\/areas\/([a-z0-9-]+)\//g)].map((m) => m[1]))].sort();

line('— area pages —');
line(`  pages:    ${areaSlugs.join(', ')}`);
line(`  schema:   ${schemaTowns.join(', ')}`);

const slugify = (s) => s.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/^-|-$/g, '');
const schemaSlugs = schemaTowns.map(slugify).sort();

const pagesNotClaimed = areaSlugs.filter((s) => !schemaSlugs.includes(s));
const claimedWithoutPage = schemaSlugs.filter((s) => !areaSlugs.includes(s));

if (pagesNotClaimed.length) {
	fail.push(`there are pages for ${pagesNotClaimed.join(', ')} that the structured data does not claim`);
}
if (claimedWithoutPage.length) {
	fail.push(`the structured data claims ${claimedWithoutPage.join(', ')} with no page for them`);
}
if (!pagesNotClaimed.length && !claimedWithoutPage.length) {
	line('  ok   every town with a page is claimed, and every claim has a page');
}
line();

if (fail.length) {
	line(`FAILED — ${fail.length} disagreement${fail.length === 1 ? '' : 's'}:`);
	fail.forEach((f) => line(`  ${f}`));
	process.exitCode = 1;
} else {
	line('PASSED — the checker, the structured data and the area pages agree');
}
