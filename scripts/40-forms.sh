#!/usr/bin/env bash
# Phase 5 — the four enquiry forms, and the emails they send.
#
# The forms themselves are built by scripts/php/40-forms.php, which runs inside
# the container through WP-CLI: Fluent Forms stores a form as a JSON blob in its
# own tables, and building that in PHP against the plugin's own structures is
# honest, where poking JSON in from shell would not be.
#
# Safe to run again. Each form is matched on its own meta key, so re-running
# updates the four forms rather than making four more.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

log "Forms"

# The pages the forms live on and redirect to have to exist first.
for slug in contact thank-you cleaning-jobs; do
	if [ -z "$(wp post list --post_type=page --name="$slug" --format=ids 2>/dev/null | tr -d '\r')" ]; then
		die "No /$slug/ page. Run ./scripts/36-form-pages.sh first."
	fi
done

wp eval-file /var/www/html/wp-content/brightwell-cli/40-forms.php

if ! wp eval 'echo brightwell_turnstile_ready() ? "yes" : "no";' 2>/dev/null | grep -q yes; then
	warn "Turnstile has no keys, so the forms carry no CAPTCHA yet."
	warn "Add BRIGHTWELL_TURNSTILE_SITE_KEY and BRIGHTWELL_TURNSTILE_SECRET_KEY"
	warn "to .wp-env.json (local) or wp-config.php (server). Nothing else to do:"
	warn "the widget appears by itself once the keys are there."
fi
