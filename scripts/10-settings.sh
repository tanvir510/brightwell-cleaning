#!/usr/bin/env bash
# Phase 1 — WordPress options: permalinks, locale, timezone, formats,
# default content cleanup, theme and plugin activation.
# Safe to re-run.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

SITE_NAME="Brightwell Home Cleaning"
SITE_TAGLINE="Family-run home cleaning in Kingston upon Thames"

log "Identity"
wp option update blogname "$SITE_NAME"
wp option update blogdescription "$SITE_TAGLINE"
ok "name and tagline set"

log "Locale, timezone and formats"
# en_GB so WordPress itself speaks UK English, matching the copy.
wp language core install en_GB --activate >/dev/null 2>&1 || warn "en_GB already installed"
wp option update WPLANG en_GB
wp option update timezone_string "Europe/London"
wp option update gmt_offset 0
wp option update date_format "j F Y"
wp option update time_format "H:i"
wp option update start_of_week 1
ok "en_GB, Europe/London, date format 'j F Y'"

log "Permalinks"
wp rewrite structure '/%postname%/' --hard
wp rewrite flush --hard
ok "/%postname%/"

log "Discussion — the site is enquiry-only, so comments stay shut"
wp option update default_comment_status closed
wp option update default_ping_status closed
wp option update comment_moderation 1
wp option update comments_notify 0
wp option update default_pingback_flag 0
ok "comments closed by default"

log "Search engines"
# Kept at 1 so the Phase 9 Lighthouse SEO audit is not skewed by a
# site-wide noindex. The local site is only reachable on localhost.
wp option update blog_public 1
ok "indexable (local only)"

log "Removing WordPress default content"
for slug in hello-world sample-page privacy-policy; do
	ids="$(wp post list --post_type=post,page --post_status=any --name="$slug" --format=ids 2>/dev/null | tr -d '\r')"
	if [ -n "$ids" ]; then
		# shellcheck disable=SC2086
		wp post delete $ids --force >/dev/null
		ok "deleted default '$slug'"
	fi
done
# Hello Dolly ships with WordPress and is not wanted on a client site.
for junk in hello akismet; do
	if wp plugin is-installed "$junk" >/dev/null 2>&1; then
		wp plugin delete "$junk" >/dev/null 2>&1 && ok "deleted bundled plugin '$junk'"
	fi
done

comment_ids="$(wp comment list --format=ids 2>/dev/null | tr -d '\r')"
if [ -n "$comment_ids" ]; then
	# shellcheck disable=SC2086
	wp comment delete $comment_ids --force >/dev/null
	ok "deleted default comment"
fi

log "Theme"
wp theme activate brightwell
ok "brightwell active"

log "Plugins"
# Fluent Forms ships its directory as 'fluentform'; the rest match their slugs.
for p in fluentform wp-mail-smtp seo-by-rank-math complianz-gdpr safe-svg webp-converter-for-media updraftplus wordfence brightwell-blocks; do
	if wp plugin is-installed "$p" >/dev/null 2>&1; then
		wp plugin activate "$p" >/dev/null 2>&1 && ok "activated $p" || ok "$p already active"
	else
		warn "$p is not installed — check .wp-env.json"
	fi
done

log "Media"
wp option update uploads_use_yearmonth_folders 1
ok "done"

printf '\n'
log "Settings summary"
wp option get blogname
wp option get WPLANG
wp option get timezone_string
wp option get date_format
wp option get permalink_structure
