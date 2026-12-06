#!/usr/bin/env node
/**
 * Functional checks for the interactive blocks.
 *
 *   node scripts/test-blocks.mjs
 *
 * Rendering correctly is not the same as working. This drives the postcode
 * checker and the before-and-after slider the way a visitor would, including
 * with the keyboard.
 */

import { chromium } from 'playwright';

const BASE = process.env.BRIGHTWELL_URL ?? 'http://localhost:8888';
const results = [];

function check(name, pass, detail = '') {
	results.push({ name, pass, detail });
	console.log(`  ${pass ? 'ok  ' : 'FAIL'} ${name}${detail ? ` — ${detail}` : ''}`);
}

const browser = await chromium.launch();
const page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
await page.goto(BASE + '/', { waitUntil: 'networkidle' });

console.log('\npostcode checker');

const field = page.locator('[data-bw-postcode] input[name="postcode"]');
const submit = page.locator('[data-bw-postcode] button[type="submit"]');
const result = page.locator('[data-bw-postcode] .bw-postcode__result');

for (const [input, expectState, expectText] of [
	['KT1 2AB', 'yes', 'Yes, we cover KT1'],
	['kt1 2ab', 'yes', 'Yes, we cover KT1'],
	['SW19 3AA', 'yes', 'Yes, we cover SW19'],
	['M1 1AA', 'no', 'Not yet'],
	['not a postcode', 'error', 'does not look like a UK postcode'],
	['', 'error', 'Please enter your postcode'],
]) {
	await field.fill(input);
	await submit.click();
	await page.waitForTimeout(80);
	const state = await result.getAttribute('data-state');
	const text = (await result.textContent()).trim();
	check(
		`"${input || '(empty)'}" -> ${expectState}`,
		state === expectState && text.includes(expectText),
		state === expectState && text.includes(expectText) ? '' : `got state=${state} text="${text}"`
	);
}

// The result must be announced, not just shown.
const live = await page.locator('[data-bw-postcode] .bw-postcode__result').getAttribute('aria-live');
check('result region is announced to screen readers', live === 'polite', `aria-live=${live}`);

// Nothing must navigate away — the answer appears in place.
check('stays on the page', page.url().replace(/\/$/, '') === BASE.replace(/\/$/, ''), page.url());

console.log('\nbefore and after slider');

const range = page.locator('[data-bw-before-after] .bw-ba__range');
const root = page.locator('[data-bw-before-after]');

await range.scrollIntoViewIfNeeded();
const posAt = async () => (await root.evaluate((el) => getComputedStyle(el).getPropertyValue('--bw-ba-pos'))).trim();

check('starts at the configured position', (await posAt()) === '50%', await posAt());

await range.focus();
check('slider can take keyboard focus', await range.evaluate((el) => el === document.activeElement));

await page.keyboard.press('ArrowRight');
await page.keyboard.press('ArrowRight');
await page.waitForTimeout(60);
check('arrow keys move it', (await posAt()) === '52%', await posAt());

await range.fill('0');
await page.waitForTimeout(60);
check('can reach 0%', (await posAt()) === '0%', await posAt());

await range.fill('100');
await page.waitForTimeout(60);
check('can reach 100%', (await posAt()) === '100%', await posAt());

const valueText = await range.getAttribute('aria-valuetext');
check('announces a value, not just a number', /100% of the cleaned photograph/.test(valueText ?? ''), valueText ?? '');

// The before image must stay at full frame width, not squash as it is clipped.
const widths = await root.evaluate((el) => ({
	frame: Math.round(el.querySelector('.bw-ba__frame').getBoundingClientRect().width),
	before: Math.round(el.querySelector('.bw-ba__img--before').getBoundingClientRect().width),
}));
check('before image is not squashed by the clip', widths.frame === widths.before, JSON.stringify(widths));

console.log('\nsticky mobile bar');
const mobile = await browser.newPage({ viewport: { width: 390, height: 844 }, isMobile: true, hasTouch: true });
await mobile.goto(BASE + '/', { waitUntil: 'networkidle' });
const barVisibleMobile = await mobile.locator('.bw-sticky-bar').first().isVisible();
check('shows on a phone', barVisibleMobile);
const callHref = await mobile.locator('.bw-sticky-bar__call').getAttribute('href');
check('call button dials the number', callHref === 'tel:+442079460321', callHref ?? '');
await mobile.close();

const barVisibleDesktop = await page.locator('.bw-sticky-bar').first().isVisible();
check('hidden on desktop', !barVisibleDesktop);

await browser.close();

const failed = results.filter((r) => !r.pass);
console.log(`\n${results.length - failed.length}/${results.length} checks passed`);
if (failed.length) {
	process.exitCode = 1;
}
