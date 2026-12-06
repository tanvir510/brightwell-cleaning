#!/usr/bin/env node
/**
 * End-to-end checks for the enquiry forms.
 *
 *   node scripts/test-forms.mjs
 *
 * A form that renders is not a form that works. This fills each one in a real
 * browser, submits it, and then checks the two things that actually matter:
 * that the office and the customer both got an email, and that the enquiry is
 * stored where the office will look for it.
 *
 * Mail is read from Mailpit's API, so these are the real emails WordPress
 * sent, not a mock.
 */

import { chromium } from 'playwright';
import { execFile } from 'node:child_process';
import { promisify } from 'node:util';

const run = promisify(execFile);

const BASE = process.env.BRIGHTWELL_URL ?? 'http://localhost:8888';
const MAIL = process.env.BRIGHTWELL_MAIL_URL ?? 'http://localhost:8026';
const OFFICE = 'hello@brightwellcleaning.co.uk';

const results = [];
const check = (name, pass, detail = '') => {
	results.push({ name, pass });
	console.log(`  ${pass ? 'ok  ' : 'FAIL'} ${name}${detail ? ` — ${detail}` : ''}`);
};

const clearMail = () => fetch(`${MAIL}/api/v1/messages`, { method: 'DELETE' });

async function mail() {
	const r = await fetch(`${MAIL}/api/v1/messages?limit=50`);
	const { messages = [] } = await r.json();
	return messages;
}

/** Wait for n messages rather than sleeping and hoping. */
async function waitForMail(n, timeoutMs = 20_000) {
	const until = Date.now() + timeoutMs;
	let seen = [];
	while (Date.now() < until) {
		seen = await mail();
		if (seen.length >= n) return seen;
		await new Promise((r) => setTimeout(r, 400));
	}
	return seen;
}

async function body(id) {
	const r = await fetch(`${MAIL}/api/v1/message/${id}`);
	const m = await r.json();
	return `${m.HTML ?? ''}${m.Text ?? ''}`;
}

/** Count stored entries for a form, straight from WP-CLI. */
async function entryCount(formKey) {
	const { stdout } = await run('npx', [
		'--no-install', 'wp-env', 'run', 'cli', 'wp', 'eval',
		`$ids = get_option('brightwell_form_ids', []); $id = (int) ($ids['${formKey}'] ?? 0);` +
		` global $wpdb; echo (int) $wpdb->get_var($wpdb->prepare("SELECT COUNT(*) FROM {$wpdb->prefix}fluentform_submissions WHERE form_id = %d", $id));`,
	], { cwd: process.cwd() });
	return parseInt(stdout.replace(/\D/g, ''), 10) || 0;
}

const browser = await chromium.launch();

/* ---------------------------------------------------------------------- */

console.log('\nshort quote form (home hero)');
await clearMail();
const before = await entryCount('quote-short');

let page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
await page.goto(`${BASE}/`, { waitUntil: 'networkidle' });

const form = page.locator('.bw-quote-card .frm-fluent-form').first();
await form.locator('input[name="postcode"]').fill('KT1 2AB');
await form.locator('select[name="service"]').selectOption('Regular cleaning');
await form.locator('select[name="bedrooms"]').selectOption('3');
await form.locator('select[name="bathrooms"]').selectOption('2');
await form.locator('input[name="email"]').fill('customer@example.test');
await form.locator('input[name="phone"]').fill('07700 900123');
await form.locator('button[type="submit"]').click();

await page.waitForURL(/thank-you/, { timeout: 20_000 }).catch(() => {});
check('redirects to the thank-you page', /thank-you/.test(page.url()), page.url());

const msgs = await waitForMail(2);
check('sends exactly two emails', msgs.length === 2, `${msgs.length} sent`);

const toOffice = msgs.find((m) => m.To.some((t) => t.Address === OFFICE));
const toCustomer = msgs.find((m) => m.To.some((t) => t.Address === 'customer@example.test'));
check('one goes to the office', Boolean(toOffice), toOffice ? toOffice.Subject : 'missing');
check('one goes to the customer', Boolean(toCustomer), toCustomer ? toCustomer.Subject : 'missing');

if (toOffice) {
	check('office subject names the service and postcode',
		/Regular cleaning/.test(toOffice.Subject) && /KT1 2AB/.test(toOffice.Subject), toOffice.Subject);
	const b = await body(toOffice.ID);
	check('office email carries the answers', /KT1 2AB/.test(b) && /customer@example\.test/.test(b));
	check('office email can be replied to directly',
		(toOffice.ReplyTo ?? []).some((r) => r.Address === 'customer@example.test'),
		JSON.stringify(toOffice.ReplyTo ?? []));
}

if (toCustomer) {
	const b = await body(toCustomer.ID);
	check('customer email explains the next step', /fixed price by email/i.test(b));
	check('customer email says nothing is paid now', /nothing to pay now/i.test(b));
	// The whole site promises this. An email that broke it would be the one
	// place nobody would look.
	const banned = ['book online', 'pay online', 'checkout', 'card details by'];
	const found = banned.filter((w) => new RegExp(w.replace(/ /g, '\\s+'), 'i').test(b.replace(/never ask you for bank or card details by email/gi, '')));
	check('customer email offers no online booking or payment', found.length === 0, found.join(', '));
	check('customer email carries the privacy policy link', /privacy-policy/.test(b));
}

check('the enquiry is stored', (await entryCount('quote-short')) === before + 1);
await page.close();

/* ---------------------------------------------------------------------- */

console.log('\nvalidation');
await clearMail();
page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
await page.goto(`${BASE}/`, { waitUntil: 'networkidle' });
const empty = page.locator('.bw-quote-card .frm-fluent-form').first();
await empty.locator('button[type="submit"]').click();
await page.waitForTimeout(1200);

const errors = await empty.locator('.error-text, .text-danger').allTextContents();
check('an empty form is refused', errors.length > 0, `${errors.length} messages`);
check('the refusal says what is wrong', errors.some((e) => /postcode/i.test(e)), errors.join(' | ').slice(0, 90));
check('nothing is emailed when it is refused', (await mail()).length === 0);
check('it stays on the page', !/thank-you/.test(page.url()));
await page.close();

/* ---------------------------------------------------------------------- */

console.log('\nservice preselection');
page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
await page.goto(`${BASE}/services/gardening/`, { waitUntil: 'networkidle' });
const heroService = await page.locator('.bw-quote-card select[name="service"]').first().inputValue();
check('a service page preselects its own service', heroService === 'Gardening', heroService);

await page.goto(`${BASE}/contact/?service=${encodeURIComponent('End of tenancy cleaning')}`, { waitUntil: 'networkidle' });
const linked = await page.locator('.frm-fluent-form select[name="service"]').first().inputValue();
check('a ?service= link preselects it on the contact page', linked === 'End of tenancy cleaning', linked);
await page.close();

/* ---------------------------------------------------------------------- */

console.log('\nconditional fields');
page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
await page.goto(`${BASE}/contact/`, { waitUntil: 'networkidle' });
const full = page.locator('.frm-fluent-form').first();

// A radio group is several inputs sharing a name, so ask about the group
// that wraps them rather than the inputs themselves.
const group = (name) => full.locator(`.ff-el-group:has([data-name="${name}"])`).first();
const freqVisible = () => group('frequency').isVisible();
await full.locator('select[name="service"]').selectOption('Ironing');
await page.waitForTimeout(400);
check('"how often" is hidden for a one-off service', !(await freqVisible()));

await full.locator('select[name="service"]').selectOption('Regular cleaning');
await page.waitForTimeout(400);
check('"how often" appears for a regular clean', await freqVisible());

await full.locator('select[name="service"]').selectOption('End of tenancy cleaning');
await page.waitForTimeout(400);
check('the end-of-tenancy question appears only for that service',
	await group('property_empty').isVisible());

await full.locator('input[name="pets"][value="Yes"]').check();
await page.waitForTimeout(400);
check('"tell us about them" appears when there are pets',
	await group('pets_notes').isVisible());
await page.close();

/* ---------------------------------------------------------------------- */

console.log('\nfull quote form (contact page)');
await clearMail();
const beforeFull = await entryCount('quote-full');
page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
await page.goto(`${BASE}/contact/`, { waitUntil: 'networkidle' });
const big = page.locator('.frm-fluent-form').first();

await big.locator('select[name="service"]').selectOption('Regular cleaning');
await page.waitForTimeout(400);
await big.locator('input[name="frequency"][value="Fortnightly"]').check();
await big.locator('select[name="bedrooms"]').selectOption('3');
await big.locator('select[name="bathrooms"]').selectOption('2');
await big.locator('input[name="access"]').first().check();
await big.locator('input[name="parking"]').first().check();
await big.locator('input[name="pets"][value="No"]').check();
await big.locator('input[name="first_name"]').fill('Jo');
await big.locator('input[name="last_name"]').fill('Bennett');
await big.locator('input[name="email"]').fill('full@example.test');
await big.locator('input[name="phone"]').fill('07700 900789');
await big.locator('input[name="address"]').fill('14 Canbury Park Road');
await big.locator('input[name="postcode"]').fill('KT2 6JX');
await big.locator('input[name="consent[]"], input[name="consent"]').first().check();
await big.locator('button[type="submit"]').click();

await page.waitForURL(/thank-you/, { timeout: 20_000 }).catch(() => {});
check('the full form redirects to the thank-you page', /thank-you/.test(page.url()), page.url());

const fullMail = await waitForMail(2);
check('the full form sends two emails', fullMail.length === 2, `${fullMail.length} sent`);
const fullOffice = fullMail.find((m) => m.To.some((t) => t.Address === OFFICE));
if (fullOffice) {
	const b = await body(fullOffice.ID);
	check('the office email carries the address and frequency',
		/Canbury Park Road/.test(b) && /Fortnightly/.test(b));
	// A field hidden by conditional logic must not be emailed as blank — the
	// office should see the questions that were actually asked.
	check('fields the visitor never saw are left out', !/Will the property be empty/i.test(b));
}
check('the full enquiry is stored', (await entryCount('quote-full')) === beforeFull + 1);
await page.close();

/* ---------------------------------------------------------------------- */

console.log('\nnewsletter');
await clearMail();
const beforeNews = await entryCount('newsletter');
page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
await page.goto(`${BASE}/`, { waitUntil: 'networkidle' });
const news = page.locator('.bw-newsletter .frm-fluent-form').first();
await news.scrollIntoViewIfNeeded();
await news.locator('input[name="first_name"]').fill('Sam');
await news.locator('input[name="email"]').fill('subscriber@example.test');

const consent = news.locator('input[name="consent[]"], input[name="consent"]').first();
check('the consent box starts unticked', !(await consent.isChecked()));
await consent.check();
await news.locator('button[type="submit"]').click();
await page.waitForTimeout(2500);

const newsMail = await waitForMail(2);
check('newsletter sends two emails', newsMail.length === 2, `${newsMail.length} sent`);
check('the subscriber is stored', (await entryCount('newsletter')) === beforeNews + 1);
await page.close();

/* ---------------------------------------------------------------------- */

console.log('\njobs application');
await clearMail();
const beforeJobs = await entryCount('jobs');
page = await browser.newPage({ viewport: { width: 1440, height: 1000 } });
await page.goto(`${BASE}/cleaning-jobs/`, { waitUntil: 'networkidle' });
const job = page.locator('.frm-fluent-form').first();
await job.locator('input[name="first_name"]').fill('Alex');
await job.locator('input[name="last_name"]').fill('Taylor');
await job.locator('input[name="email"]').fill('applicant@example.test');
await job.locator('input[name="phone"]').fill('07700 900456');
await job.locator('select[name="area"]').selectOption({ index: 1 });
await job.locator('input[name="transport"][value="Own car"]').check();
await job.locator('input[value="Monday"]').first().check();
await job.locator('input[value="Tuesday"]').first().check();
await job.locator('input[name="hours"][value="10 to 20"]').check();
await job.locator('textarea[name="experience"]').fill('Three years of domestic cleaning in Surbiton.');
await job.locator('input[name="right_to_work"][value="Yes"]').check();
await job.locator('input[name="consent[]"], input[name="consent"]').first().check();
await job.locator('button[type="submit"]').click();
await page.waitForTimeout(3000);

const jobMail = await waitForMail(2);
check('a job application sends two emails', jobMail.length === 2, `${jobMail.length} sent`);
const applicantMail = jobMail.find((m) => m.To.some((t) => t.Address === 'applicant@example.test'));
check('the applicant gets a copy', Boolean(applicantMail));
if (applicantMail) {
	const b = await body(applicantMail.ID);
	// Recruitment fraud works by asking applicants for money. Saying plainly
	// that we never will is the cheapest protection we can give them.
	check('the applicant is told we never ask for payment', /never ask you (to pay|for)/i.test(b));
}
check('the application is stored', (await entryCount('jobs')) === beforeJobs + 1);
await page.close();

await browser.close();

const failed = results.filter((r) => !r.pass);
console.log(`\n${results.length - failed.length}/${results.length} checks passed`);
if (failed.length) process.exitCode = 1;
