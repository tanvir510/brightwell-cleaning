#!/usr/bin/env bash
# Phase 6 — the remaining content pages.
#
# About, Prices, Reviews, FAQ and the four legal pages. Bodies live in
# scripts/content/pages so Phase 6 edits prose in HTML files rather than in
# shell, and the repository stays the source of truth until the client starts
# editing in the admin.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

CONTENT_DIR="$PROJECT_ROOT/scripts/content/pages"

# slug | title | excerpt
PAGES=$(cat <<'LIST'
about|About us|Family-run since 2014, cleaning homes around Kingston upon Thames. A fixed price in writing, the same cleaner each visit, and no contract to sign.
prices|Prices|Guide prices for every service, VAT included, and an honest account of what makes a quote go up or down. Nothing is paid on this website.
reviews|Reviews|What customers say about us, and exactly how we handle reviews — we do not write them, pay for them or take the bad ones down.
faq|Frequently asked questions|How quickly you get a quote, whether you need to be home, who holds your key, how paying works, and what happens if a clean is not good enough.
privacy-policy|Privacy policy|What we collect, why we are allowed to hold it, who else sees it, how long we keep it, and how to make us delete it.
cookie-policy|Cookie policy|This site sets no analytics, advertising or tracking cookies. Here is the short list of what it does set, and why there is no banner.
terms|Terms of service|How a booking is made, what a quote covers, your right to cancel, and what happens if we get something wrong.
complaints|Complaints procedure|How to tell us something went wrong, what we do about it, how long it takes, and your rights whatever we decide.
LIST
)

log "Content pages"

while IFS='|' read -r slug title excerpt <&3; do
	[ -n "$slug" ] || continue
	body="$CONTENT_DIR/$slug.html"
	if [ ! -f "$body" ]; then
		warn "no body file for $slug — skipped"
		continue
	fi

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

	# Every one of these pages opens with its own heading section, so the
	# template must not add a second <h1> above it.
	wp post meta update "$id" _wp_page_template page-no-title >/dev/null
	ok "/$slug/  $title (#$id)"
done 3<<< "$PAGES"

wp rewrite flush --hard >/dev/null
ok "permalinks flushed"
