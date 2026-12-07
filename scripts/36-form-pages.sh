#!/usr/bin/env bash
# Phase 5 — the pages that carry a form.
#
# Runs before 40-forms.sh, because the quote forms redirect to /thank-you/ and
# need its page id. The pages themselves never name a form id: they use
# [brightwell_form key="…"], which the mu-plugin resolves, so rebuilding the
# forms cannot leave a blank space on a page.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

CONTENT_DIR="$PROJECT_ROOT/scripts/content/pages"


log "Form pages"

bw_upsert_page contact "Contact" \
	"Tell us about your home and we will send a fixed price by email within 1 working day. No payment online and no card details." \
	"$CONTENT_DIR/contact.html" page-no-title >/dev/null

thanks_id="$(bw_upsert_page thank-you "Thank you" \
	"Your enquiry has reached us. A fixed price follows by email within 1 working day." \
	"$CONTENT_DIR/thank-you.html" page-no-title)"

bw_upsert_page cleaning-jobs "Cleaning jobs" \
	"We take people on carefully rather than often. Regular hours in the same homes, around Kingston upon Thames." \
	"$CONTENT_DIR/cleaning-jobs.html" page-no-title >/dev/null

# The thank-you page must never be indexed, and must never be the thing a
# search engine offers somebody looking for a quote.
wp post meta update "$thanks_id" rank_math_robots '["noindex"]' >/dev/null 2>&1 || true

wp rewrite flush --hard >/dev/null
ok "permalinks flushed"
