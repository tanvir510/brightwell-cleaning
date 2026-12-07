#!/usr/bin/env bash
# Shared helpers for the Brightwell rebuild scripts.
# Source this, do not run it.

set -euo pipefail

SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")/.." && pwd)"
PROJECT_ROOT="$(cd "$SCRIPT_DIR/.." && pwd)"
export PROJECT_ROOT

# Colours only when attached to a terminal.
if [ -t 1 ]; then
	C_OK=$'\033[32m'; C_INFO=$'\033[36m'; C_WARN=$'\033[33m'; C_ERR=$'\033[31m'; C_OFF=$'\033[0m'
else
	C_OK=''; C_INFO=''; C_WARN=''; C_ERR=''; C_OFF=''
fi

# Progress messages go to stderr, never stdout. A helper that both reports
# progress and returns a value is otherwise impossible to call: $(...) would
# capture the progress line along with the value, and the caller would quietly
# use "  ok /thank-you/ (#86)86" as an id.
log()  { printf '%s==>%s %s\n' "$C_INFO" "$C_OFF" "$*" >&2; }
ok()   { printf '%s  ok%s %s\n' "$C_OK" "$C_OFF" "$*" >&2; }
warn() { printf '%swarn%s %s\n' "$C_WARN" "$C_OFF" "$*" >&2; }
die()  { printf '%sfail%s %s\n' "$C_ERR" "$C_OFF" "$*" >&2; exit 1; }

# Run WP-CLI inside the wp-env cli container.
#
# wp-env has no --quiet flag, and writes its own progress chrome to stderr
# around every call. WP-CLI's real output goes to stdout, so stdout is safe to
# capture; we only strip wp-env's two chrome lines from stderr so genuine
# WP-CLI warnings still surface.
# `wp-env run` passes our stdin straight through to the container, so a WP-CLI
# call inside a `while read` loop eats the rest of the list and the loop stops
# after one item. Nothing here ever pipes data into WP-CLI, so stdin is closed.
wp() {
	( cd "$PROJECT_ROOT" \
		&& npx --no-install wp-env run cli wp "$@" \
			< /dev/null \
			2> >(grep -vE '^(ℹ|✔) ' >&2) )
}

# Run WP-CLI and keep going if it fails (for idempotent checks).
wp_try() {
	wp "$@" 2>/dev/null || true
}

# True when the named plugin directory is present in WordPress.
plugin_present() {
	wp plugin is-installed "$1" >/dev/null 2>&1
}

require_cmd() {
	command -v "$1" >/dev/null 2>&1 || die "'$1' is required but not installed."
}

require_env_running() {
	( cd "$PROJECT_ROOT" && npx --no-install wp-env run cli wp core is-installed ) >/dev/null 2>&1 \
		|| die "WordPress is not running. Start it with: npm start"
}

# Create a page, or update the one that is already there.
#
#   bw_upsert_page <slug> <title> <excerpt> <body-file> [template]
#
# Prints the page id on stdout.
#
# Deliberately not delete-then-create, which is what these scripts used to do.
# Recreating a page gives it a new id, and ids are referenced from places that
# do not announce themselves: the quote forms redirect to /thank-you/ by id,
# featured images are attached by id, menu items point at ids. Re-running one
# page script on its own would silently leave both quote forms redirecting to a
# page that no longer existed — the forms still took the enquiry and still sent
# both emails, so nothing looked wrong until somebody submitted one and landed
# on the home page.
bw_upsert_page() {
	local slug="$1" title="$2" excerpt="$3" body="$4" template="${5:-}" id

	id="$(wp post list --post_type=page --post_status=any --name="$slug" --field=ID --posts_per_page=1 2>/dev/null | tr -d '\r' | head -1)"

	if [ -n "$id" ]; then
		wp post update "$id" \
			--post_title="$title" \
			--post_name="$slug" \
			--post_excerpt="$excerpt" \
			--post_status=publish \
			--post_content="$(cat "$body")" >/dev/null
	else
		id="$(wp post create \
			--post_type=page \
			--post_status=publish \
			--post_title="$title" \
			--post_name="$slug" \
			--post_excerpt="$excerpt" \
			--post_content="$(cat "$body")" \
			--porcelain | tr -d '\r')"
	fi

	[ -n "$template" ] && wp post meta update "$id" _wp_page_template "$template" >/dev/null

	ok "/$slug/  $title (#$id)"
	printf '%s' "$id"
}
