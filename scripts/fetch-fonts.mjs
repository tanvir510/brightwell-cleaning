#!/usr/bin/env node
/**
 * Download the theme's webfonts and store them inside the theme.
 *
 * UK GDPR: the site must never call fonts.googleapis.com or fonts.gstatic.com
 * at render time, because that would send every visitor's IP address to Google
 * without consent. So we fetch the files once, here, and serve them ourselves
 * from theme/brightwell/assets/fonts.
 *
 * Both families are licensed under the SIL Open Font License 1.1, which allows
 * redistribution with the theme. The licences are written out alongside them.
 *
 *   node scripts/fetch-fonts.mjs
 *
 * Only the 'latin' and 'latin-ext' subsets are kept. Latin covers the pound
 * sign and Western European accents; latin-ext adds Central and Eastern
 * European letters, which matter for staff and customer names.
 */

import { mkdir, writeFile } from 'node:fs/promises';
import path from 'node:path';

const OUT_DIR = path.resolve(import.meta.dirname, '..', 'theme', 'brightwell', 'assets', 'fonts');
const WANTED_SUBSETS = new Set(['latin', 'latin-ext']);

// A browser UA is required or Google serves ttf instead of the much smaller woff2.
const UA =
	'Mozilla/5.0 (X11; Linux x86_64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/131.0.0.0 Safari/537.36';

const CSS_URL =
	'https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Space+Grotesk:wght@500;700&display=swap';

const SLUG = { Inter: 'inter', 'Space Grotesk': 'space-grotesk' };

/** Parse the Google Fonts CSS into one record per @font-face block. */
function parseFaces(css) {
	const faces = [];
	// Each block is preceded by a `/* subset */` comment.
	const re = /\/\*\s*([a-z-]+)\s*\*\/\s*@font-face\s*\{([^}]+)\}/g;
	let m;
	while ((m = re.exec(css)) !== null) {
		const [, subset, body] = m;
		const pick = (name) => body.match(new RegExp(`${name}:\\s*([^;]+);`))?.[1].trim();
		faces.push({
			subset,
			family: pick('font-family')?.replace(/['"]/g, ''),
			style: pick('font-style'),
			weight: pick('font-weight'),
			url: body.match(/url\(([^)]+)\)/)?.[1],
			unicodeRange: pick('unicode-range'),
		});
	}
	return faces;
}

async function get(url, as = 'text') {
	const res = await fetch(url, { headers: { 'User-Agent': UA } });
	if (!res.ok) throw new Error(`${res.status} ${res.statusText} for ${url}`);
	return as === 'text' ? res.text() : Buffer.from(await res.arrayBuffer());
}

await mkdir(OUT_DIR, { recursive: true });

console.log('Fetching the font stylesheet…');
const css = await get(CSS_URL);
const faces = parseFaces(css).filter((f) => WANTED_SUBSETS.has(f.subset));

if (faces.length === 0) throw new Error('No matching @font-face blocks — has the CSS format changed?');

const manifest = [];
for (const face of faces) {
	const slug = SLUG[face.family] ?? face.family.toLowerCase().replace(/\s+/g, '-');
	const file = `${slug}-${face.weight}-${face.subset}.woff2`;
	const bytes = await get(face.url, 'bin');
	await writeFile(path.join(OUT_DIR, file), bytes);
	manifest.push({ ...face, file, bytes: bytes.length });
	console.log(`  ${file}  ${(bytes.length / 1024).toFixed(1)} KiB`);
}

// theme.json needs the unicode ranges, so write them out rather than retyping.
await writeFile(
	path.join(OUT_DIR, 'manifest.json'),
	JSON.stringify(
		manifest.map(({ family, weight, style, subset, file, unicodeRange }) => ({
			family, weight, style, subset, file, unicodeRange,
		})),
		null,
		2
	) + '\n'
);

const total = manifest.reduce((n, f) => n + f.bytes, 0);
console.log(`\n${manifest.length} files, ${(total / 1024).toFixed(1)} KiB total, in ${OUT_DIR}`);
console.log('manifest.json written — copy the unicode ranges into theme.json fontFace entries.');
