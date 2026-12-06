#!/usr/bin/env bash
# Phase 4 (extended in Phase 8) — blog posts.
#
# One post for now, which is what Phase 4 needs to prove the single-post
# template. Phase 8 adds the rest. Bodies live in scripts/content/posts so the
# prose is editable without reading shell.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

CONTENT_DIR="$PROJECT_ROOT/scripts/content/posts"
IMG_DIR="/var/www/html/wp-content/themes/brightwell/assets/img"

bw_term() {
	local name="$1" slug="$2"
	wp term get category "$slug" --by=slug --field=term_id 2>/dev/null | tr -d '\r' && return
	wp term create category "$name" --slug="$slug" --porcelain 2>/dev/null | tr -d '\r'
}

bw_media() {
	local file="$1" title="$2" alt="$3" existing id
	existing="$(wp post list --post_type=attachment --post_status=any \
		--name="$(basename "${file%.*}")" --format=ids 2>/dev/null | tr -d '\r' | awk '{print $1}')"
	if [ -n "$existing" ]; then printf '%s' "$existing"; return; fi
	id="$(wp media import "$file" --title="$title" --user=admin --porcelain 2>/dev/null | tr -d '\r')"
	[ -n "$id" ] && wp post meta update "$id" _wp_attachment_image_alt "$alt" >/dev/null
	printf '%s' "$id"
}

log "Categories"
cat_id="$(bw_term "Cleaning tips" cleaning-tips)"
ok "Cleaning tips (#$cat_id)"

log "Posts"

# slug | title | image | excerpt
POSTS=$(cat <<'LIST'
limescale-kingston-hard-water|Limescale in a hard-water area: what actually works|deep|South-west London sits on chalk, so most bathroom cleaning here is really limescale removal. What shifts it, what does not, and the one surface where acid will cost you a worktop.
LIST
)

while IFS='|' read -r slug title img excerpt <&3; do
	[ -n "$slug" ] || continue
	body="$CONTENT_DIR/$slug.html"
	if [ ! -f "$body" ]; then warn "no body file for $slug — skipped"; continue; fi

	ids="$(wp post list --post_type=post --post_status=any --name="$slug" --format=ids 2>/dev/null | tr -d '\r')"
	# shellcheck disable=SC2086
	[ -n "$ids" ] && wp post delete $ids --force >/dev/null

	id="$(wp post create \
		--post_type=post \
		--post_status=publish \
		--post_title="$title" \
		--post_name="$slug" \
		--post_excerpt="$excerpt" \
		--post_author=1 \
		--post_category="$cat_id" \
		--post_content="$(cat "$body")" \
		--porcelain | tr -d '\r')"

	att="$(bw_media "$IMG_DIR/placeholder-$img.svg" "$title" "$title — placeholder image, to be replaced before launch")"
	[ -n "$att" ] && wp post meta update "$id" _thumbnail_id "$att" >/dev/null
	ok "/$slug/  $title (#$id)"
done 3<<< "$POSTS"

wp rewrite flush --hard >/dev/null
ok "permalinks flushed"
