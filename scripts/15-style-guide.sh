#!/usr/bin/env bash
# Phase 2 — the style guide page.
#
# The page holds nothing but a reference to the brightwell/style-guide pattern,
# so the guide itself stays in the theme (in Git) and the page cannot drift
# from it. Delete the page before launch; the TODO list says so.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

SLUG="style-guide"

existing="$(wp post list --post_type=page --post_status=any --name="$SLUG" --format=ids 2>/dev/null | tr -d '\r')"
if [ -n "$existing" ]; then
	# shellcheck disable=SC2086
	wp post delete $existing --force >/dev/null
	log "replaced the existing style guide page"
fi

id="$(wp post create \
	--post_type=page \
	--post_status=publish \
	--post_title="Style guide" \
	--post_name="$SLUG" \
	--post_content='<!-- wp:pattern {"slug":"brightwell/style-guide"} /-->' \
	--porcelain | tr -d '\r')"

# The pattern supplies its own H1, so the template must not add a second one.
wp post meta update "$id" _wp_page_template page-no-title >/dev/null

ok "style guide at /$SLUG/ (#$id)"
