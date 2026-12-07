#!/usr/bin/env node
/**
 * Prove that the pictures a visitor actually receives are photographs.
 *
 *   node scripts/check-images.mjs
 *   BRIGHTWELL_URL=https://staging.example.com node scripts/check-images.mjs
 *
 * ## Why this exists
 *
 * The site gets its images from two places, and for a while they disagreed
 * without anything noticing.
 *
 *   - Patterns and templates that hard-code a path read the theme's
 *     built/ folder, which `make-images.mjs` rewrites.
 *   - Every featured image — each service hero, each post thumbnail — reads
 *     the WordPress media library, which `50-media.sh` fills.
 *
 * The media importer used to skip any slot already in the library, updating
 * its alt text and nothing else. So dropping real photographs in and
 * rebuilding converted the first group and left the second serving captioned
 * placeholders. Both scripts reported success. The home page looked finished
 * and every service page still said "replace with a real photograph".
 *
 * Checking the manifest would not have caught it: the manifest was correct.
 * The only honest test is to fetch what a visitor fetches and look at the
 * bytes, which is what this does — any served image whose bytes match a
 * known placeholder rendition is a failure.
 */

import { createHash } from 'node:crypto';
import { readFile } from 'node:fs/promises';
import path from 'node:path';
import { fileURLToPath } from 'node:url';

const ROOT = path.resolve( path.dirname( fileURLToPath( import.meta.url ) ), '..' );
const BASE = ( process.env.BRIGHTWELL_URL || 'http://localhost:8888' ).replace( /\/$/, '' );

/** Slots that are allowed to stay a placeholder, and why. */
const ALLOWED_PLACEHOLDERS = {
	map: 'the areas map is a drawing, not a photograph',
};

const PAGES = [
	'/', '/about/', '/services/', '/prices/', '/areas/', '/contact/', '/blog/', '/faq/',
	'/services/regular-cleaning/', '/services/deep-cleaning/',
	'/services/end-of-tenancy-cleaning/', '/services/carpet-upholstery-cleaning/',
	'/services/after-builders-cleaning/', '/services/ironing/',
	'/services/window-cleaning/', '/services/gardening/',
	'/oven-cleaning-what-works/', '/giving-your-cleaner-access/',
];

const md5 = ( buf ) => createHash( 'md5' ).update( buf ).digest( 'hex' );

const manifest = JSON.parse(
	await readFile( path.join( ROOT, 'theme/brightwell/assets/img/manifest.json' ), 'utf8' )
);

const failures = [];

// 1. Every slot should be a photograph, bar the documented exceptions.
for ( const [ slot, entry ] of Object.entries( manifest.images ) ) {
	if ( entry.kind === 'photo' ) continue;
	if ( slot in ALLOWED_PLACEHOLDERS ) continue;
	failures.push( `${ slot }: still built from ${ entry.kind }, not a photograph` );
}

// 2. Collect the bytes of every placeholder rendition, so a served copy of one
//    can be recognised wherever it is served from.
const placeholderHashes = new Map();
for ( const [ slot, entry ] of Object.entries( manifest.images ) ) {
	if ( entry.kind === 'photo' ) continue;
	for ( const r of entry.renditions || [] ) {
		const buf = await readFile( path.join( ROOT, 'theme/brightwell/assets/img', r.file ) );
		placeholderHashes.set( md5( buf ), slot );
	}
}

// 3. Fetch what a visitor fetches.
const seen = new Map();
for ( const page of PAGES ) {
	const res = await fetch( BASE + page );
	if ( ! res.ok ) { failures.push( `${ page }: HTTP ${ res.status }` ); continue; }
	const html = await res.text();
	for ( const m of html.matchAll( /<img\b[^>]*?\bsrc="([^"]+)"/g ) ) {
		const url = new URL( m[ 1 ], BASE ).href;
		if ( ! /\.(webp|jpe?g|png)$/i.test( url ) ) continue;
		if ( ! seen.has( url ) ) seen.set( url, [] );
		seen.get( url ).push( page );
	}
}

if ( ! seen.size ) failures.push( 'no images found on any page at all' );

let photos = 0;
for ( const [ url, pages ] of seen ) {
	const res = await fetch( url );
	if ( ! res.ok ) { failures.push( `${ url }: HTTP ${ res.status }` ); continue; }
	const hash = md5( Buffer.from( await res.arrayBuffer() ) );
	const slot = placeholderHashes.get( hash );
	if ( slot && ! ( slot in ALLOWED_PLACEHOLDERS ) ) {
		failures.push( `${ url } is the "${ slot }" placeholder, on ${ pages.join( ', ' ) }` );
	} else {
		photos++;
	}
}

console.log( `  ${ seen.size } distinct images fetched from ${ PAGES.length } pages` );
console.log( `  ${ photos } are photographs or allowed placeholders` );
for ( const [ slot, why ] of Object.entries( ALLOWED_PLACEHOLDERS ) ) {
	console.log( `  allowed placeholder: ${ slot } — ${ why }` );
}

if ( failures.length ) {
	console.error( '\nFAILED' );
	for ( const f of failures ) console.error( `  ${ f }` );
	process.exit( 1 );
}
console.log( 'PASSED — every served image is a photograph' );
