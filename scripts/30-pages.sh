#!/usr/bin/env bash
# Phase 3 (extended in Phase 6) — create the pages and set the front page.
#
# Page content is a list of pattern references, so the sections themselves stay
# in the theme (in Git) while the client can still reorder, remove or detach
# them in the normal page editor.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

# Create or replace a page. $1 slug, $2 title, $3 content.
bw_page() {
	local slug="$1" title="$2" content="$3" ids
	ids="$(wp post list --post_type=page --post_status=any --name="$slug" --format=ids 2>/dev/null | tr -d '\r')"
	if [ -n "$ids" ]; then
		# shellcheck disable=SC2086
		wp post delete $ids --force >/dev/null
	fi
	wp post create \
		--post_type=page \
		--post_status=publish \
		--post_title="$title" \
		--post_name="$slug" \
		--post_content="$content" >/dev/null
	ok "/$slug/  $title"
}

log "Home page"
HOME_CONTENT='<!-- wp:pattern {"slug":"brightwell/home-hero"} /-->
<!-- wp:pattern {"slug":"brightwell/home-promise"} /-->
<!-- wp:pattern {"slug":"brightwell/home-services"} /-->
<!-- wp:pattern {"slug":"brightwell/home-trust"} /-->
<!-- wp:pattern {"slug":"brightwell/section-how"} /-->
<!-- wp:pattern {"slug":"brightwell/home-prices"} /-->
<!-- wp:pattern {"slug":"brightwell/home-before-after"} /-->
<!-- wp:pattern {"slug":"brightwell/section-reviews"} /-->
<!-- wp:pattern {"slug":"brightwell/home-areas"} /-->
<!-- wp:pattern {"slug":"brightwell/home-quote"} /-->
<!-- wp:pattern {"slug":"brightwell/home-faq"} /-->
<!-- wp:pattern {"slug":"brightwell/home-blog"} /-->
<!-- wp:pattern {"slug":"brightwell/home-newsletter"} /-->
<!-- wp:pattern {"slug":"brightwell/section-cta"} /-->'

bw_page home "Home" "$HOME_CONTENT"

log "Blog page (filled in at Phase 6)"
bw_page blog "Blog" '<!-- wp:paragraph --><p>Posts are listed here.</p><!-- /wp:paragraph -->'

log "Front page settings"
home_id="$(wp post list --post_type=page --name=home --field=ID | tr -d '\r')"
blog_id="$(wp post list --post_type=page --name=blog --field=ID | tr -d '\r')"
wp option update show_on_front page
wp option update page_on_front "$home_id"
wp option update page_for_posts "$blog_id"
ok "front page -> Home (#$home_id), posts page -> Blog (#$blog_id)"

wp rewrite flush --hard >/dev/null
ok "permalinks flushed"
