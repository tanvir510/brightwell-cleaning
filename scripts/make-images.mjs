#!/usr/bin/env node
/**
 * Build every image the site serves: WebP at five widths, plus a manifest.
 *
 *   node scripts/make-images.mjs            # build what has changed
 *   node scripts/make-images.mjs --force    # rebuild everything
 *
 * ## Where the sources come from
 *
 * Two places, and a real photograph always wins:
 *
 *   1. assets/source-images/<name>.{jpg,jpeg,png,webp} — real photographs.
 *      This folder is the drop box. Put a licensed photo in here named after
 *      the slot it fills and it replaces the placeholder with no other change
 *      anywhere.
 *   2. theme/brightwell/assets/img/placeholder-<name>.svg — the captioned
 *      placeholders, used for any slot with no photograph yet.
 *
 * ## Why it is built this way
 *
 * No new dependency. Chromium rasterises the SVG (Playwright is already here
 * for the screenshots and tests) and ffmpeg encodes the WebP with libwebp,
 * which is the same encoder cwebp uses. Adding sharp would have meant asking
 * to install something, and it would buy nothing this does not already do.
 *
 * Output goes to theme/brightwell/assets/img/built/, which is generated and
 * disposable — delete it and run this again.
 */

import { chromium } from 'playwright';
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';
import { readdir, readFile, writeFile, mkdir, stat, rm } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const run = promisify(execFile);
const ROOT = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const PHOTO_DIR = path.join(ROOT, 'assets/source-images');
const IMG_DIR = path.join(ROOT, 'theme/brightwell/assets/img');
const OUT_DIR = path.join(IMG_DIR, 'built');
const MANIFEST = path.join(IMG_DIR, 'manifest.json');

/** The widths the brief asks for. A rendition wider than the source is never
 *  made from a photograph — upscaling a JPEG only costs bytes. */
const WIDTHS = [400, 800, 1200, 1600, 2000];

const FORCE = process.argv.includes('--force');
const PHOTO_EXT = new Set(['.jpg', '.jpeg', '.png', '.webp']);

/**
 * Alt text, per image slot.
 *
 * It lives here rather than in the patterns so that every use of an image
 * describes it the same way, and so that one file can be handed to whoever
 * writes the final copy. An empty string is a deliberate choice, not an
 * oversight: it marks an image that is decorative because the text beside it
 * already says the same thing, and a screen reader should skip it.
 */
const ALT = {
	// Written against the photograph that is actually in the slot, not against
	// what the slot is for. Alt text that describes an imagined picture is
	// worse than none: a screen-reader user is told something untrue and has
	// no way to check it. Several of these were rewritten when the real
	// photographs arrived and turned out not to match the placeholder captions
	// — the team shot has four people indoors, not three outside, and the
	// before/after pair is two different sinks.
	'hero': 'A cleaner in a teal polo shirt wiping a coffee table in a bright, tidy living room',
	'regular': '',
	'regular-hero': 'A cleaner wiping down a kitchen worktop during a regular weekly visit',
	'deep': '',
	'deep-hero': 'A cleaner reaching behind an oven door during a deep clean',
	'end-of-tenancy': '',
	'end-of-tenancy-hero': 'An empty flat with bare wooden floors and a few packing boxes stacked by the front door',
	'carpet': '',
	'carpet-hero': 'A carpet being cleaned by hot water extraction, with a clean stripe showing',
	'after-builders': '',
	'after-builders-hero': 'A room being cleared of fine building dust after the trades have finished',
	'ironing': '',
	'ironing-hero': 'Freshly ironed shirts hanging on a rail beside an ironing board and folded bed linen',
	'windows': '',
	'windows-hero': 'Windows being cleaned from outside with a water-fed pole',
	'garden': '',
	'garden-hero': 'A tidy back garden with a striped mown lawn, while a gardener trims the hedge at the far end',
	'map': 'A map of south-west London and north Surrey showing the areas Brightwell covers, centred on Kingston upon Thames',
	'team': 'Four cleaners in teal polo shirts standing in a hallway, each holding a caddy of cleaning supplies',
	// The pair must be the same room from the same position, or the slider
	// claims a transformation that did not happen. The design file had no
	// such pair — two unrelated sinks, different tiles, different worktop,
	// different tap — so these were made to match.
	'before': 'A small kitchen before cleaning: dishes piled in the sink, crumbs and spills across the worktop, grease on the hob',
	'after': 'The same kitchen after cleaning: the worktop clear and wiped, the sink empty and dry, the hob and floor clean',
};

const log = (s) => process.stdout.write(`${s}\n`);

/** Read an SVG's intrinsic size, so renditions keep its aspect ratio. */
function svgSize(svg) {
	const vb = svg.match(/viewBox="([\d.\s-]+)"/);
	if (vb) {
		const [, , w, h] = vb[1].trim().split(/\s+/).map(Number);
		if (w > 0 && h > 0) return { w, h };
	}
	const w = Number(svg.match(/\swidth="(\d+)"/)?.[1]);
	const h = Number(svg.match(/\sheight="(\d+)"/)?.[1]);
	if (w > 0 && h > 0) return { w, h };
	throw new Error('cannot read the SVG size');
}

/** The source for each slot: a real photograph if there is one, else the SVG. */
async function collectSources() {
	const sources = new Map();

	for (const f of await readdir(IMG_DIR)) {
		const m = f.match(/^placeholder-(.+)\.svg$/);
		if (m) sources.set(m[1], { kind: 'svg', file: path.join(IMG_DIR, f) });
	}

	let photos = [];
	try {
		photos = await readdir(PHOTO_DIR);
	} catch { /* the drop folder need not exist yet */ }

	for (const f of photos) {
		const ext = path.extname(f).toLowerCase();
		if (!PHOTO_EXT.has(ext)) continue;
		const name = path.basename(f, ext);
		// A real photograph always beats the placeholder of the same name.
		sources.set(name, { kind: 'photo', file: path.join(PHOTO_DIR, f) });
	}

	return [...sources.entries()].sort(([a], [b]) => a.localeCompare(b));
}

/**
 * Rasterise an SVG to PNG at the given width, through Chromium.
 *
 * The SVG is inlined into an HTML wrapper rather than opened directly:
 * navigating to a .svg gives an SVG document, which has no <head> to style,
 * and loading it through an <img> would rasterise at its intrinsic size and
 * then scale the bitmap. Inline, the vector is drawn at the target size.
 */
async function rasterise(browser, file, width, height) {
	const svg = await readFile(file, 'utf8');
	const page = await browser.newPage({
		viewport: { width, height },
		deviceScaleFactor: 1,
	});
	await page.setContent(
		`<!doctype html><meta charset="utf-8">` +
		`<style>html,body{margin:0;padding:0;overflow:hidden;background:transparent}` +
		`svg{display:block;width:${width}px;height:${height}px}</style>` +
		svg,
		{ waitUntil: 'load' },
	);
	// Webfonts are not used by the placeholders, but a font that has not
	// finished loading would rasterise as a fallback and never be noticed.
	await page.evaluate(() => document.fonts.ready);
	const buf = await page.screenshot({ type: 'png' });
	await page.close();
	return buf;
}

/** Probe a photograph's pixel size with ffprobe. */
async function photoSize(file) {
	const { stdout } = await run('ffprobe', [
		'-v', 'error', '-select_streams', 'v:0',
		'-show_entries', 'stream=width,height',
		'-of', 'csv=p=0:s=x', file,
	]);
	const [w, h] = stdout.trim().split('x').map(Number);
	return { w, h };
}

/**
 * Encode one rendition.
 *
 * -quality 76 for photographic WebP. 82 is the usual starting point and was
 * used while every image was a flat placeholder, where the number barely
 * mattered. With real photographs it did: the gardening page carries a dense
 * foliage shot that cost 264KB at 1200px, pushing that page's Lighthouse
 * Performance to 83 against a target of 90 and its LCP to 4.2s. At 76 the
 * same image is 197KB with no artefact visible at the size actually served.
 * Detail-dense photographs are what move this number; flat ones barely
 * notice. Check a foliage or carpet-texture shot before lowering it further.
 *
 * Lanczos is used
 * for the downscale because bilinear softens edges, and these images carry
 * text in the placeholder captions.
 */
async function encode(input, out, width, height) {
	await run('ffmpeg', [
		'-hide_banner', '-loglevel', 'error', '-y',
		'-i', input,
		'-vf', `scale=${width}:${height}:flags=lanczos`,
		'-c:v', 'libwebp', '-quality', '76', '-compression_level', '6',
		'-preset', 'photo', '-an',
		out,
	]);
}

/** Has anything changed since the manifest was written? */
async function isStale(sourceFile, manifestEntry) {
	if (FORCE || !manifestEntry) return true;
	const s = await stat(sourceFile);
	return Math.floor(s.mtimeMs) !== manifestEntry.mtime;
}

// ---------------------------------------------------------------------------

const sources = await collectSources();
if (!sources.length) {
	log('No sources found. Nothing to do.');
	process.exit(0);
}

await mkdir(OUT_DIR, { recursive: true });

let previous = {};
try {
	previous = JSON.parse(await readFile(MANIFEST, 'utf8')).images ?? {};
} catch { /* first run */ }

const browser = await chromium.launch();
const manifest = {};
const missingAlt = [];
let built = 0;
let skipped = 0;

for (const [name, src] of sources) {
	const entry = previous[name];

	if (!(await isStale(src.file, entry))) {
		manifest[name] = entry;
		skipped += 1;
		continue;
	}

	const raw = src.kind === 'svg'
		? svgSize(await readFile(src.file, 'utf8'))
		: await photoSize(src.file);

	const ratio = raw.h / raw.w;

	// An SVG is vector, so any width is sharp. A photograph is not, so it is
	// never enlarged past the pixels it actually has.
	const widths = WIDTHS.filter((w) => src.kind === 'svg' || w <= raw.w);
	if (!widths.length) widths.push(raw.w);

	// Rasterise once, at the largest width, then downscale from that.
	const largest = Math.max(...widths);
	let master = src.file;
	let temp = null;

	if (src.kind === 'svg') {
		temp = path.join(OUT_DIR, `.${name}-master.png`);
		await writeFile(temp, await rasterise(browser, src.file, largest, Math.round(largest * ratio)));
		master = temp;
	}

	const renditions = [];
	for (const w of widths) {
		const h = Math.round(w * ratio);
		const out = path.join(OUT_DIR, `${name}-${w}.webp`);
		await encode(master, out, w, h);
		renditions.push({ w, h, file: `built/${name}-${w}.webp` });
	}

	if (temp) await rm(temp, { force: true });

	const alt = ALT[name];
	if (alt === undefined) missingAlt.push(name);

	manifest[name] = {
		source: path.relative(ROOT, src.file),
		kind: src.kind,
		alt: alt ?? '',
		width: raw.w,
		height: raw.h,
		ratio: Number(ratio.toFixed(4)),
		mtime: Math.floor((await stat(src.file)).mtimeMs),
		renditions,
	};

	built += 1;
	log(`  built   ${name.padEnd(20)} ${src.kind === 'photo' ? 'photo' : 'placeholder'}  ${renditions.map((r) => r.w).join(' ')}`);
}

await browser.close();

/*
 * Delete renditions the manifest no longer claims.
 *
 * A photograph usually needs fewer rungs than the placeholder it replaces: a
 * placeholder is an SVG and scales to all five widths, while a 1536px photo
 * stops at 1200 because this script refuses to upscale. Without this step the
 * old 1600 and 2000 files survive — 2MB of flat green graphics sitting in the
 * repository beside the photographs, with names that look exactly like the
 * real renditions. Nothing serves them, which is precisely what makes them
 * dangerous to leave lying about.
 */
const claimed = new Set(
	Object.values( manifest ).flatMap( ( e ) => ( e.renditions || [] ).map( ( r ) => path.basename( r.file ) ) )
);
let pruned = 0;
for ( const file of await readdir( OUT_DIR ) ) {
	if ( ! file.endsWith( '.webp' ) || claimed.has( file ) ) continue;
	await rm( path.join( OUT_DIR, file ), { force: true } );
	pruned++;
}
if ( pruned ) log( `  pruned ${ pruned } rendition${ pruned === 1 ? '' : 's' } no longer in the manifest` );

await writeFile(
	MANIFEST,
	`${JSON.stringify({ generated: new Date().toISOString(), widths: WIDTHS, images: manifest }, null, '\t')}\n`,
);

log(`\n${built} built, ${skipped} unchanged, ${Object.keys(manifest).length} in the manifest`);

if (missingAlt.length) {
	log(`\nFAILED: no alt text written for: ${missingAlt.join(', ')}`);
	log('Add each to the ALT table at the top of this script. An image with no');
	log('entry is an accident; a decorative image gets an explicit empty string.');
	process.exitCode = 1;
}
