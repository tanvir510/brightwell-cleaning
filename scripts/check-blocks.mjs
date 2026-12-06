#!/usr/bin/env node
/**
 * Catch block markup whose attributes and HTML disagree.
 *
 *   node scripts/check-blocks.mjs
 *
 * A WordPress block stores its styling twice: once as JSON in the opening
 * comment, and again as an inline style on the element the comment wraps.
 * Editing one and not the other produces markup that looks right in the file
 * and renders with the old value — a bug with no error message anywhere.
 *
 * This compares the spacing presets named in each block's JSON against those
 * in the element that follows it, in both directions.
 */

import { readFile, readdir } from 'node:fs/promises';
import path from 'node:path';

const ROOTS = [
	path.resolve(import.meta.dirname, '..', 'theme', 'brightwell', 'templates'),
	path.resolve(import.meta.dirname, '..', 'theme', 'brightwell', 'patterns'),
	path.resolve(import.meta.dirname, '..', 'theme', 'brightwell', 'parts'),
	path.resolve(import.meta.dirname, 'content'),
];

/**
 * Every `var:preset|spacing|md` token in a block's JSON attributes, except
 * those WordPress renders itself rather than writing into the saved HTML:
 * blockGap becomes a layout rule, and a dynamic block has no saved HTML at
 * all. Flagging those would bury the real mismatches in noise.
 */
const fromJson = (s) => {
	const withoutBlockGap = s.replace(/"blockGap":\s*(\{[^}]*\}|"[^"]*")/g, '');
	return [...withoutBlockGap.matchAll(/var:preset\|(\w+)\|([\w-]+)/g)].map((m) => `${m[1]}.${m[2]}`);
};

/* Blocks that render their own markup, so the file holds no element to carry
   an inline style. */
const DYNAMIC = /<!--\s*wp:(query-pagination|post-content|post-title|post-excerpt|post-date|post-terms|post-featured-image|search|query-title|term-description|navigation|site-title|pattern|template-part|brightwell\/)/;
/** Every `var(--wp--preset--spacing--md)` token in an inline style. */
const fromCss = (s) => [...s.matchAll(/var\(--wp--preset--([a-z-]+?)--([\w-]+)\)/g)].map((m) => `${m[1]}.${m[2]}`);

const files = [];
for (const root of ROOTS) {
	const walk = async (dir) => {
		for (const e of await readdir(dir, { withFileTypes: true })) {
			const full = path.join(dir, e.name);
			if (e.isDirectory()) await walk(full);
			else if (/\.(html|php)$/.test(e.name)) files.push(full);
		}
	};
	await walk(root).catch(() => {});
}

let problems = 0;

for (const file of files.sort()) {
	const text = await readFile(file, 'utf8');
	const lines = text.split('\n');

	for (let i = 0; i < lines.length; i++) {
		const open = lines[i].match(/<!--\s*wp:[a-z0-9/-]+\s+(\{.*\})\s*(\/?)-->/);
		if (!open) continue;
		if (open[2] === '/') continue; // self-closing: it has no HTML of its own
		if (DYNAMIC.test(lines[i])) continue;

		const wanted = fromJson(open[1]);
		if (!wanted.length) continue;

		// The element the comment wraps is the next line that opens a tag.
		let j = i + 1;
		while (j < lines.length && !/^\s*<[a-z]/.test(lines[j])) j++;
		if (j >= lines.length) continue;

		const styleAttr = lines[j].match(/style="([^"]*)"/);
		const got = styleAttr ? fromCss(styleAttr[1]) : [];

		const missing = wanted.filter((w) => !got.includes(w));
		const extra = got.filter((g) => !wanted.includes(g));

		if (missing.length || extra.length) {
			problems++;
			console.log(`\n${path.relative(process.cwd(), file)}:${i + 1}`);
			if (missing.length) console.log(`  in attributes but not in the HTML: ${[...new Set(missing)].join(', ')}`);
			if (extra.length) console.log(`  in the HTML but not in attributes: ${[...new Set(extra)].join(', ')}`);
		}
	}
}

console.log(
	problems
		? `\n${problems} block(s) whose attributes and HTML disagree`
		: `\n${files.length} files checked, no block attribute/HTML mismatches`
);
process.exitCode = problems ? 1 : 0;
