<?php
/**
 * Title: Style guide
 * Slug: brightwell/style-guide
 * Categories: brightwell-page
 * Description: Every design token and component in one place, for checking the build against the Figma components frame (2:2). Not a public page — delete it before launch.
 * Inserter: true
 *
 * @package Brightwell
 */

if ( ! function_exists( 'brightwell_relative_luminance' ) ) {
	/**
	 * Relative luminance of a hex colour, per WCAG 2.
	 *
	 * @param string $hex Colour as #RRGGBB.
	 */
	function brightwell_relative_luminance( string $hex ): float {
		$hex = ltrim( $hex, '#' );
		$out = 0.0;
		foreach ( array( 0.2126, 0.7152, 0.0722 ) as $i => $weight ) {
			$channel = hexdec( substr( $hex, $i * 2, 2 ) ) / 255;
			$channel = $channel <= 0.04045
				? $channel / 12.92
				: pow( ( $channel + 0.055 ) / 1.055, 2.4 );
			$out    += $weight * $channel;
		}
		return $out;
	}
}

if ( ! function_exists( 'brightwell_contrast_ratio' ) ) {
	/**
	 * Contrast ratio between two hex colours, 1 to 21.
	 *
	 * @param string $a Colour as #RRGGBB.
	 * @param string $b Colour as #RRGGBB.
	 */
	function brightwell_contrast_ratio( string $a, string $b ): float {
		$la = brightwell_relative_luminance( $a );
		$lb = brightwell_relative_luminance( $b );
		return ( max( $la, $lb ) + 0.05 ) / ( min( $la, $lb ) + 0.05 );
	}
}

$bw_colours = array(
	'ink'             => array( '#13201C', 'Ink' ),
	'muted'           => array( '#4A5852', 'Muted text' ),
	'ground'          => array( '#F6F7F4', 'Ground' ),
	'surface'         => array( '#FFFFFF', 'Surface' ),
	'border'          => array( '#DCE3DF', 'Border' ),
	'border-strong'   => array( '#B9C6C0', 'Border strong' ),
	'field-border'    => array( '#748E82', 'Field border' ),
	'accent'          => array( '#0B6B5A', 'Accent' ),
	'accent-hover'    => array( '#084D41', 'Accent hover' ),
	'accent-tint'     => array( '#E3F1EC', 'Accent tint' ),
	'on-accent-muted' => array( '#D3E9E2', 'On accent, muted' ),
	'highlight'       => array( '#F5C451', 'Highlight' ),
	'warning-text'    => array( '#9A3B12', 'Warning text' ),
	'warning-bg'      => array( '#FCE9DE', 'Warning background' ),
	'dark-muted'      => array( '#C9D6D1', 'Dark muted' ),
);

// Text-on-background pairs the design actually uses. 4.5:1 is the AA bar for
// body text, 3:1 for large text and for non-text parts like borders.
$bw_pairs = array(
	array( 'Body text on surface',        '#13201C', '#FFFFFF', 4.5 ),
	array( 'Body text on ground',         '#13201C', '#F6F7F4', 4.5 ),
	array( 'Muted text on surface',       '#4A5852', '#FFFFFF', 4.5 ),
	array( 'Muted text on ground',        '#4A5852', '#F6F7F4', 4.5 ),
	array( 'Accent link on surface',      '#0B6B5A', '#FFFFFF', 4.5 ),
	array( 'Accent link on ground',       '#0B6B5A', '#F6F7F4', 4.5 ),
	array( 'Accent link on accent tint',  '#0B6B5A', '#E3F1EC', 4.5 ),
	array( 'White on accent (button)',    '#FFFFFF', '#0B6B5A', 4.5 ),
	array( 'White on accent hover',       '#FFFFFF', '#084D41', 4.5 ),
	array( 'Ink on highlight (badge)',    '#13201C', '#F5C451', 4.5 ),
	array( 'Warning text on warning bg',  '#9A3B12', '#FCE9DE', 4.5 ),
	array( 'Dark muted on ink (footer)',  '#C9D6D1', '#13201C', 4.5 ),
	array( 'Surface on ink (footer)',     '#FFFFFF', '#13201C', 4.5 ),
	array( 'Field border on surface',     '#748E82', '#FFFFFF', 3.0 ),
	array( 'Field border on ground',      '#748E82', '#F6F7F4', 3.0 ),
	array( 'Field border on accent tint', '#748E82', '#E3F1EC', 3.0 ),
	array( 'Border on surface (decorative only)',       '#DCE3DF', '#FFFFFF', 3.0 ),
	array( 'Border strong on surface (decorative only)','#B9C6C0', '#FFFFFF', 3.0 ),
);

// slug, label, the size in px at 1440, and the line height the theme applies
// to that role. Headings get theirs from styles.elements in theme.json; the
// rest inherit the root 1.6.
$bw_type = array(
	array( 'display',    'Display / Hero',  '60px', '1.08' ),
	array( 'heading-xl', 'H1 heading',      '48px', '1.08' ),
	array( 'heading-lg', 'H2 heading',      '36px', '1.15' ),
	array( 'price',      'Price, large',    '32px', '1.2' ),
	array( 'heading-md', 'H3 heading',      '24px', '1.25' ),
	array( 'card',       'Card title',      '20px', '1.3' ),
	array( 'body-large', 'Body large',      '18px', '1.6' ),
	array( 'body',       'Body default',    '16px', '1.6' ),
	array( 'body-small', 'Body small',      '14px', '1.5' ),
	array( 'label',      'Label',           '14px', '1.4' ),
	array( 'eyebrow',    'Eyebrow',         '13px', '1.4' ),
);

$bw_spacing = array(
	'xxxs' => '4', 'xxs' => '8', 'xs' => '12', 'sm' => '16', 'md' => '24',
	'lg'  => '32', 'xl' => '48', 'xxl' => '64', 'xxxl' => '96', 'xxxxl' => '128',
);
?>

<!-- wp:html -->
<style>
/* Scoped to the style guide. This page is a build tool, not part of the site. */
.bw-sg-scroll { overflow-x: auto; -webkit-overflow-scrolling: touch; }
.bw-sg-scroll table { min-width: 44rem; }

.bw-sg-typerow {
	display: grid;
	grid-template-columns: 7rem minmax(0, 1fr) 9rem;
	gap: 1rem;
	align-items: baseline;
	padding: .75rem 0;
	border-bottom: 1px solid var(--wp--preset--color--border);
}
.bw-sg-typerow > .bw-sg-sample { min-width: 0; overflow-wrap: anywhere; }
.bw-sg-typerow > code { font-size: .75rem; color: var(--wp--preset--color--muted); }
.bw-sg-typerow > code:last-child { text-align: right; }

@media (max-width: 768px) {
	/* The big samples cannot shrink, so give them their own row. */
	.bw-sg-typerow { grid-template-columns: 1fr auto; gap: .25rem 1rem; }
	.bw-sg-typerow > .bw-sg-sample { grid-column: 1 / -1; }
}

.bw-sg-grid { display: grid; gap: 1rem; margin-block: 1.5rem; }
.bw-sg-grid--swatch { grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); }
.bw-sg-grid--cards  { grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 1.5rem; }
.bw-sg-grid--fields { grid-template-columns: repeat(auto-fit, minmax(min(260px, 100%), 1fr)); gap: 1.25rem; max-width: 760px; }
</style>
<!-- /wp:html -->

<!-- wp:group {"tagName":"section","className":"bw-section","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"backgroundColor":"ground","layout":{"type":"constrained"}} -->
<section class="wp-block-group bw-section has-ground-background-color has-background" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">
	<!-- wp:heading {"level":1,"fontSize":"heading-xl"} -->
	<h1 class="wp-block-heading has-heading-xl-font-size">Brightwell style guide</h1>
	<!-- /wp:heading -->

	<!-- wp:paragraph {"fontSize":"body-large","textColor":"muted"} -->
	<p class="has-muted-color has-text-color has-body-large-font-size">Every design token and component, rendered from <code>theme.json</code>. Check this against the Figma components frame (2:2). This page is for the build only — it is deleted before launch.</p>
	<!-- /wp:paragraph -->
</section>
<!-- /wp:group -->

<!-- wp:group {"tagName":"section","style":{"spacing":{"padding":{"top":"var:preset|spacing|xl","bottom":"var:preset|spacing|xl"}}},"layout":{"type":"constrained"}} -->
<section class="wp-block-group" style="padding-top:var(--wp--preset--spacing--xl);padding-bottom:var(--wp--preset--spacing--xl)">

	<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Colour</h2><!-- /wp:heading -->

	<!-- wp:html -->
	<div class="bw-sg-grid bw-sg-grid--swatch">
		<?php foreach ( $bw_colours as $bw_slug => $bw_colour ) : ?>
			<div style="border:1px solid var(--wp--preset--color--border);border-radius:var(--wp--custom--radius--md);overflow:hidden;background:#fff">
				<div style="height:72px;background:<?php echo esc_attr( $bw_colour[0] ); ?>"></div>
				<div style="padding:.75rem">
					<strong style="display:block;font-size:.875rem"><?php echo esc_html( $bw_colour[1] ); ?></strong>
					<code style="font-size:.75rem;color:var(--wp--preset--color--muted)"><?php echo esc_html( $bw_colour[0] ); ?></code><br>
					<code style="font-size:.6875rem;color:var(--wp--preset--color--muted)">--<?php echo esc_html( $bw_slug ); ?></code>
				</div>
			</div>
		<?php endforeach; ?>
	</div>
	<!-- /wp:html -->

	<!-- wp:heading {"level":3} --><h3 class="wp-block-heading">Contrast, checked</h3><!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"muted","fontSize":"body-small"} -->
	<p class="has-muted-color has-text-color has-body-small-font-size">Computed with the WCAG 2 formula. Body text needs 4.5:1, large text and non-text parts 3:1.</p>
	<!-- /wp:paragraph -->

	<!-- wp:paragraph {"textColor":"warning-text","backgroundColor":"warning-bg","fontSize":"body-small","style":{"spacing":{"padding":{"top":"var:preset|spacing|xs","bottom":"var:preset|spacing|xs","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}},"border":{"radius":"10px"}}} -->
	<p class="has-warning-text-color has-warning-bg-background-color has-text-color has-background has-body-small-font-size" style="border-radius:10px;padding-top:var(--wp--preset--spacing--xs);padding-right:var(--wp--preset--spacing--sm);padding-bottom:var(--wp--preset--spacing--xs);padding-left:var(--wp--preset--spacing--sm)">The last two rows are expected to fail and are left failing on purpose. <code>border</code> and <code>border-strong</code> are used only to separate decorative surfaces such as cards, where WCAG asks for no minimum. They are <strong>not</strong> used on form fields: a field's outline is a user interface component, so SC 1.4.11 wants 3:1, which is why <code>field-border</code> exists.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<div class="bw-sg-scroll">
	<table style="width:100%;border-collapse:collapse;font-size:.875rem;margin-block:1rem">
		<thead>
			<tr style="text-align:left;border-bottom:2px solid var(--wp--preset--color--border)">
				<th style="padding:.5rem">Pair</th>
				<th style="padding:.5rem">Sample</th>
				<th style="padding:.5rem">Ratio</th>
				<th style="padding:.5rem">Needs</th>
				<th style="padding:.5rem">Result</th>
			</tr>
		</thead>
		<tbody>
		<?php foreach ( $bw_pairs as $bw_pair ) : ?>
			<?php
			list( $bw_label, $bw_fg, $bw_bg, $bw_need ) = $bw_pair;
			$bw_ratio = brightwell_contrast_ratio( $bw_fg, $bw_bg );
			$bw_pass  = $bw_ratio >= $bw_need;
			?>
			<tr style="border-bottom:1px solid var(--wp--preset--color--border)">
				<td style="padding:.5rem"><?php echo esc_html( $bw_label ); ?></td>
				<td style="padding:.5rem">
					<span style="display:inline-block;padding:.25rem .75rem;border-radius:999px;background:<?php echo esc_attr( $bw_bg ); ?>;color:<?php echo esc_attr( $bw_fg ); ?>">Example text</span>
				</td>
				<td style="padding:.5rem"><code><?php echo esc_html( number_format( $bw_ratio, 2 ) ); ?>:1</code></td>
				<td style="padding:.5rem"><code><?php echo esc_html( number_format( $bw_need, 1 ) ); ?>:1</code></td>
				<td style="padding:.5rem;font-weight:600;color:<?php echo $bw_pass ? '#0B6B5A' : '#9A3B12'; ?>">
					<?php echo $bw_pass ? 'PASS' : 'FAIL'; ?>
				</td>
			</tr>
		<?php endforeach; ?>
		</tbody>
	</table>
	</div>
	<!-- /wp:html -->

	<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Type scale</h2><!-- /wp:heading -->

	<!-- wp:paragraph {"textColor":"warning-text","backgroundColor":"warning-bg","fontSize":"body-small","style":{"spacing":{"padding":{"top":"var:preset|spacing|xs","bottom":"var:preset|spacing|xs","left":"var:preset|spacing|sm","right":"var:preset|spacing|sm"}},"border":{"radius":"10px"}}} -->
	<p class="has-warning-text-color has-warning-bg-background-color has-text-color has-background has-body-small-font-size" style="border-radius:10px;padding:var(--wp--preset--spacing--xs) var(--wp--preset--spacing--sm)"><strong>Assumed, not read from Figma.</strong> The Figma MCP server was not authorised when this was built, so these sizes and line heights are a reasonable scale rather than the real text styles. Reconcile against the Figma text styles — it is a single edit to <code>theme.json</code>.</p>
	<!-- /wp:paragraph -->

	<!-- wp:html -->
	<div style="margin-block:1.5rem">
		<?php foreach ( $bw_type as $bw_row ) : ?>
			<div class="bw-sg-typerow">
				<code><?php echo esc_html( $bw_row[0] ); ?></code>
				<span class="bw-sg-sample has-<?php echo esc_attr( $bw_row[0] ); ?>-font-size<?php echo in_array( $bw_row[0], array( 'display', 'heading-xl', 'heading-lg', 'heading-md', 'card', 'price' ), true ) ? ' has-heading-font-family' : ''; ?>" style="line-height:<?php echo esc_attr( $bw_row[3] ); ?>;<?php echo 'eyebrow' === $bw_row[0] ? 'text-transform:uppercase;letter-spacing:.08em;font-weight:600;' : ''; ?><?php echo 'label' === $bw_row[0] ? 'font-weight:500;' : ''; ?><?php echo in_array( $bw_row[0], array( 'display', 'heading-xl', 'heading-lg', 'heading-md' ), true ) ? 'font-weight:700;' : ''; ?>flex:1">
					<?php echo esc_html( $bw_row[1] ); ?>
				</span>
				<code><?php echo esc_html( $bw_row[2] . ' / ' . $bw_row[3] ); ?></code>
			</div>
		<?php endforeach; ?>
	</div>
	<!-- /wp:html -->

	<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Spacing and radius</h2><!-- /wp:heading -->

	<!-- wp:html -->
	<div style="margin-block:1.5rem">
		<?php foreach ( $bw_spacing as $bw_slug => $bw_px ) : ?>
			<div style="display:flex;gap:1rem;align-items:center;padding:.375rem 0">
				<code style="flex:0 0 5rem;font-size:.75rem;color:var(--wp--preset--color--muted)"><?php echo esc_html( $bw_slug ); ?></code>
				<div style="height:16px;width:var(--wp--preset--spacing--<?php echo esc_attr( $bw_slug ); ?>);background:var(--wp--preset--color--accent);border-radius:4px"></div>
				<code style="font-size:.75rem;color:var(--wp--preset--color--muted)"><?php echo esc_html( $bw_px ); ?>px</code>
			</div>
		<?php endforeach; ?>
	</div>

	<div style="display:flex;gap:1.5rem;flex-wrap:wrap;margin-block:1.5rem">
		<?php foreach ( array( 'sm' => '10px', 'md' => '16px', 'lg' => '24px', 'pill' => '999px' ) as $bw_slug => $bw_px ) : ?>
			<div style="text-align:center">
				<div style="width:96px;height:96px;background:var(--wp--preset--color--accent-tint);border:1px solid var(--wp--preset--color--border-strong);border-radius:<?php echo esc_attr( $bw_px ); ?>"></div>
				<code style="font-size:.75rem;color:var(--wp--preset--color--muted)"><?php echo esc_html( $bw_slug . ' · ' . $bw_px ); ?></code>
			</div>
		<?php endforeach; ?>
	</div>

	<div style="display:flex;gap:1.5rem;flex-wrap:wrap;margin-block:1.5rem">
		<?php foreach ( array( 'sm', 'card', 'lift' ) as $bw_slug ) : ?>
			<div style="text-align:center">
				<div style="width:140px;height:84px;background:#fff;border-radius:var(--wp--custom--radius--md);box-shadow:var(--wp--preset--shadow--<?php echo esc_attr( $bw_slug ); ?>)"></div>
				<code style="font-size:.75rem;color:var(--wp--preset--color--muted)">shadow <?php echo esc_html( $bw_slug ); ?></code>
			</div>
		<?php endforeach; ?>
	</div>
	<!-- /wp:html -->

	<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Buttons</h2><!-- /wp:heading -->

	<!-- wp:buttons {"style":{"spacing":{"blockGap":"var:preset|spacing|sm"}},"layout":{"type":"flex","flexWrap":"wrap"}} -->
	<div class="wp-block-buttons">
		<!-- wp:button --><div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="/contact/">Get a free quote</a></div><!-- /wp:button -->
		<!-- wp:button {"className":"is-style-outline"} --><div class="wp-block-button is-style-outline"><a class="wp-block-button__link wp-element-button" href="/prices/">See our prices</a></div><!-- /wp:button -->
		<!-- wp:button {"backgroundColor":"highlight","textColor":"ink"} --><div class="wp-block-button"><a class="wp-block-button__link has-ink-color has-highlight-background-color has-text-color has-background wp-element-button" href="/contact/">Ask for a regular clean quote</a></div><!-- /wp:button -->
	</div>
	<!-- /wp:buttons -->

	<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Form controls</h2><!-- /wp:heading -->

	<!-- wp:html -->
	<div class="bw-sg-grid bw-sg-grid--fields">
		<div>
			<label class="bw-label" for="sg-postcode">Postcode</label>
			<input class="bw-field" id="sg-postcode" type="text" value="KT1 2AB" autocomplete="postal-code">
			<span class="bw-hint">We cover KT1–KT8, KT10, SW19, SW20, TW1, TW2 and TW9–TW12.</span>
		</div>
		<div>
			<label class="bw-label" for="sg-service">Service</label>
			<select class="bw-field bw-field--select" id="sg-service">
				<option>Regular cleaning</option>
				<option>End of tenancy cleaning</option>
				<option>Carpet and upholstery cleaning</option>
			</select>
		</div>
		<div>
			<label class="bw-label" for="sg-email">Email address</label>
			<input class="bw-field" id="sg-email" type="email" value="not-an-email" aria-invalid="true" aria-describedby="sg-email-error">
			<span class="bw-field-error" id="sg-email-error">Please enter a valid email address.</span>
		</div>
		<div>
			<label class="bw-label" for="sg-notes">Anything else we should know?</label>
			<textarea class="bw-field" id="sg-notes" rows="3">Two cats, key safe by the back door.</textarea>
		</div>
		<div>
			<label class="bw-check" for="sg-privacy">
				<input type="checkbox" id="sg-privacy" checked>
				<span>I agree to the <a href="/privacy-policy/">privacy policy</a>. <strong>(required)</strong></span>
			</label>
			<label class="bw-check" for="sg-marketing">
				<input type="checkbox" id="sg-marketing">
				<span>Send me occasional cleaning tips and offers. <em>(optional)</em></span>
			</label>
		</div>
	</div>
	<!-- /wp:html -->

	<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Chips, badges and eyebrow</h2><!-- /wp:heading -->

	<!-- wp:html -->
	<div style="display:flex;gap:.75rem;flex-wrap:wrap;align-items:center;margin-block:1.5rem">
		<span class="bw-chip">Kingston upon Thames</span>
		<a class="bw-chip" href="/areas/surbiton/">Surbiton</a>
		<span class="bw-chip">★ 4.9 · 312 reviews</span>
		<span class="bw-badge">Most popular</span>
	</div>
	<span class="bw-eyebrow">Why Brightwell</span>
	<!-- /wp:html -->

	<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">Cards</h2><!-- /wp:heading -->

	<!-- wp:html -->
	<div class="bw-sg-grid bw-sg-grid--cards">
		<article class="bw-card bw-card--hover">
			<div style="aspect-ratio:3/2;background:var(--wp--preset--color--accent-tint)"></div>
			<div class="bw-card__body">
				<h3 style="margin:0;font-size:var(--wp--preset--font-size--card);font-family:var(--wp--preset--font-family--heading)">Regular cleaning</h3>
				<p style="margin:0;color:var(--wp--preset--color--muted);font-size:.875rem">The same cleaner every visit, weekly or fortnightly, with a checklist you choose.</p>
				<p style="margin:.5rem 0 0;font-family:var(--wp--preset--font-family--heading);font-size:var(--wp--preset--font-size--price);font-weight:700">from £24<span style="font-size:1rem;font-weight:500;color:var(--wp--preset--color--muted)">/hr</span></p>
				<a href="/services/regular-cleaning/">Regular cleaning details</a>
			</div>
		</article>

		<article class="bw-card" style="border-color:var(--wp--preset--color--accent);position:relative">
			<div class="bw-card__body">
				<span class="bw-badge" style="align-self:flex-start">Most popular</span>
				<h3 style="margin:.5rem 0 0;font-size:var(--wp--preset--font-size--card);font-family:var(--wp--preset--font-family--heading)">Fortnightly</h3>
				<p style="margin:0;font-family:var(--wp--preset--font-family--heading);font-size:var(--wp--preset--font-size--price);font-weight:700">from £26<span style="font-size:1rem;font-weight:500;color:var(--wp--preset--color--muted)">/hr</span></p>
				<p style="margin:0;color:var(--wp--preset--color--muted);font-size:.875rem">Minimum visit 2 hours. Prices include VAT.</p>
			</div>
		</article>

		<article class="bw-card">
			<div class="bw-card__body">
				<p style="margin:0;color:var(--wp--preset--color--highlight);letter-spacing:.1em">★★★★★</p>
				<p style="margin:0">“They turn up when they say they will, and the kitchen has never looked better.”</p>
				<p style="margin:0;font-size:.875rem;color:var(--wp--preset--color--muted)">Sample review — replaced with a real Google review before launch.</p>
			</div>
		</article>
	</div>
	<!-- /wp:html -->

	<!-- wp:heading {"level":2} --><h2 class="wp-block-heading">FAQ accordion</h2><!-- /wp:heading -->

	<!-- wp:details {"summary":"Do I need to be home while you clean?"} -->
	<details class="wp-block-details"><summary>Do I need to be home while you clean?</summary>
		<!-- wp:paragraph -->
		<p>No. Most of our customers are out at work. You can leave a key with us, fit a key safe, or let us in and pop out — whatever suits you.</p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

	<!-- wp:details {"summary":"What if I am not happy with the clean?"} -->
	<details class="wp-block-details"><summary>What if I am not happy with the clean?</summary>
		<!-- wp:paragraph -->
		<p>Tell us within 24 hours and we will come back and put it right. There is no charge for that visit.</p>
		<!-- /wp:paragraph -->
	</details>
	<!-- /wp:details -->

</section>
<!-- /wp:group -->
