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

bw_page() {
	local slug="$1" title="$2" excerpt="$3" body="$4" template="${5:-}" ids id
	ids="$(wp post list --post_type=page --post_status=any --name="$slug" --format=ids 2>/dev/null | tr -d '\r')"
	if [ -n "$ids" ]; then
		# shellcheck disable=SC2086
		wp post delete $ids --force >/dev/null
	fi
	id="$(wp post create \
		--post_type=page \
		--post_status=publish \
		--post_title="$title" \
		--post_name="$slug" \
		--post_excerpt="$excerpt" \
		--post_content="$(cat "$body")" \
		--porcelain | tr -d '\r')"
	[ -n "$template" ] && wp post meta update "$id" _wp_page_template "$template" >/dev/null
	ok "/$slug/  $title (#$id)"
	printf '%s' "$id"
}

log "Form pages"

bw_page contact "Contact" \
	"Tell us about your home and we will send a fixed price by email within 1 working day. No payment online and no card details." \
	"$CONTENT_DIR/contact.html" page-no-title >/dev/null

thanks_id="$(bw_page thank-you "Thank you" \
	"Your enquiry has reached us. A fixed price follows by email within 1 working day." \
	"$CONTENT_DIR/thank-you.html" page-no-title)"

bw_page cleaning-jobs "Cleaning jobs" \
	"We take people on carefully rather than often. Regular hours in the same homes, around Kingston upon Thames." \
	"$CONTENT_DIR/cleaning-jobs.html" page-no-title >/dev/null

# The thank-you page must never be indexed, and must never be the thing a
# search engine offers somebody looking for a quote.
wp post meta update "$thanks_id" rank_math_robots '["noindex"]' >/dev/null 2>&1 || true

wp rewrite flush --hard >/dev/null
ok "permalinks flushed"
