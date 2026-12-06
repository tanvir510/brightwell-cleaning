#!/usr/bin/env node
/**
 * Generate placeholder images for the slots that will hold photographs.
 *
 *   node scripts/make-placeholders.mjs
 *
 * There are no photographs yet. Rather than leave empty boxes — which hide
 * layout problems — this writes a labelled SVG per slot at the right aspect
 * ratio, in the theme's own colours. They are deliberately flat and captioned
 * so nobody mistakes one for a finished image.
 *
 * Phase 7 replaces these with real files named standin-*.webp. The launch TODO
 * then requires the client to replace those with real photographs.
 */

import { mkdir, writeFile } from 'node:fs/promises';
import path from 'node:path';

const OUT = path.resolve(import.meta.dirname, '..', 'theme', 'brightwell', 'assets', 'img');

const INK = '#13201C';
const TINT = '#E3F1EC';
const MUTED = '#4A5852';
const ACCENT = '#0B6B5A';

/** slug, label, width, height */
// Slots that are also used full-bleed behind a page heading.
const HERO_VARIANTS = new Set([
	'regular', 'deep', 'end-of-tenancy', 'carpet',
	'after-builders', 'ironing', 'windows', 'garden',
]);

const SLOTS = [
	['hero',            'Hero — a cleaner in a bright living room', 1600, 1200],
	['regular',         'Regular cleaning — kitchen',                1200,  800],
	['deep',            'Deep and one-off cleaning',                 1200,  800],
	['end-of-tenancy',  'End of tenancy cleaning',                   1200,  800],
	['carpet',          'Carpet and upholstery cleaning',            1200,  800],
	['after-builders',  'After builders cleaning',                   1200,  800],
	['ironing',         'Ironing',                                   1200,  800],
	['windows',         'Window cleaning',                           1200,  800],
	['garden',          'Gardening',                                 1200,  800],
	['team',            'The Brightwell team',                       1600, 1000],
	['before',          'Before — kitchen, uncleaned',               1200,  800],
	['after',           'After — the same kitchen, cleaned',         1200,  800],
	['map',             'Coverage map — south-west London and north Surrey', 1200, 900],
];

const esc = (s) => s.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');

/**
 * The hero placeholder sits behind the headline and the quote card, so its
 * caption is tucked into a corner instead of across the middle where it would
 * collide with real text. It is kept clear of the very edge because a cover
 * block crops the image to fit, and anything flush to the edge is the first
 * thing cropped away.
 */
function heroSvg(label, w, h) {
	const size = Math.round(h * 0.028);
	return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${w} ${h}" width="${w}" height="${h}" role="img" aria-label="${esc(label)}">
  <title>${esc(label)}</title>
  <defs>
    <linearGradient id="g" x1="0" y1="0" x2="1" y2="1">
      <stop offset="0%" stop-color="#2F4A41"/>
      <stop offset="55%" stop-color="#1B3029"/>
      <stop offset="100%" stop-color="#13201C"/>
    </linearGradient>
    <pattern id="hh" width="32" height="32" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
      <line x1="0" y1="0" x2="0" y2="32" stroke="#FFFFFF" stroke-opacity="0.04" stroke-width="10"/>
    </pattern>
  </defs>
  <rect width="${w}" height="${h}" fill="url(#g)"/>
  <rect width="${w}" height="${h}" fill="url(#hh)"/>
  <text x="${Math.round(w - h * 0.05)}" y="${Math.round(h * 0.86)}" text-anchor="end"
        font-family="Inter, system-ui, sans-serif" font-size="${size}" fill="#FFFFFF" fill-opacity="0.55">${esc(label)} — placeholder</text>
</svg>
`;
}

/**
 * Break a label into lines short enough to fit the viewBox. Without this a
 * long caption runs past the edge of the SVG and is clipped, which looks like
 * a layout bug when it is only the placeholder's own text.
 */
function wrap(label, maxChars) {
	const lines = [];
	let line = '';
	for (const word of label.split(' ')) {
		if (line && (line + ' ' + word).length > maxChars) {
			lines.push(line);
			line = word;
		} else {
			line = line ? line + ' ' + word : word;
		}
	}
	if (line) lines.push(line);
	return lines;
}

function svg(slug, label, w, h) {
	const titleSize = Math.round(Math.min(w, h) * 0.055);
	const noteSize = Math.round(titleSize * 0.62);
	// Roughly 0.55em per character for Inter at this weight.
	const maxChars = Math.floor(w * 0.92 / (titleSize * 0.55));
	const lines = wrap(label, maxChars);
	return `<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 ${w} ${h}" width="${w}" height="${h}" role="img" aria-label="${esc(label)}">
  <title>${esc(label)}</title>
  <defs>
    <pattern id="h" width="24" height="24" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
      <line x1="0" y1="0" x2="0" y2="24" stroke="${ACCENT}" stroke-opacity="0.10" stroke-width="8"/>
    </pattern>
  </defs>
  <rect width="${w}" height="${h}" fill="${TINT}"/>
  <rect width="${w}" height="${h}" fill="url(#h)"/>
  <g transform="translate(${w / 2} ${h / 2 - titleSize})" fill="none" stroke="${ACCENT}" stroke-width="3" stroke-linecap="round" stroke-linejoin="round">
    <rect x="-28" y="-22" width="56" height="44" rx="6"/>
    <circle cx="0" cy="2" r="11"/>
    <path d="M-10 -22l6-8h8l6 8"/>
  </g>
  <text text-anchor="middle" font-family="Inter, system-ui, sans-serif" font-size="${titleSize}" font-weight="600" fill="${INK}">
${lines
	.map(
		(l, i) =>
			`    <tspan x="${w / 2}" y="${Math.round(h / 2 + titleSize * (1.4 + i * 1.25))}">${esc(l)}</tspan>`
	)
	.join('\n')}
  </text>
  <text x="${w / 2}" y="${Math.round(h / 2 + titleSize * (1.4 + lines.length * 1.25) + noteSize * 0.4)}" text-anchor="middle"
        font-family="Inter, system-ui, sans-serif" font-size="${noteSize}" fill="${MUTED}">Placeholder — replace with a real photograph</text>
</svg>
`;
}

await mkdir(OUT, { recursive: true });
for (const [slug, label, w, h] of SLOTS) {
	const file = path.join(OUT, `placeholder-${slug}.svg`);
	await writeFile(file, slug === 'hero' ? heroSvg(label, w, h) : svg(slug, label, w, h));

	// Service images are also used full-bleed behind a page heading. Scaled up
	// to that size, a centred caption is as big as the headline and lands on
	// top of it, so those slots get a second, subdued file.
	if (HERO_VARIANTS.has(slug)) {
		const heroFile = path.join(OUT, `placeholder-${slug}-hero.svg`);
		await writeFile(heroFile, heroSvg(label, 1600, 900));
		console.log(`  placeholder-${slug}-hero.svg  1600x900  ${label}`);
	}
	console.log(`  placeholder-${slug}.svg  ${w}x${h}  ${label}`);
}
console.log(`\n${SLOTS.length} placeholders written to ${OUT}`);
