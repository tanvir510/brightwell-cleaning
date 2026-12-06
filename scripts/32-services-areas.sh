#!/usr/bin/env bash
# Phase 4 — the service and area pages, and the templates they use.
#
# The page bodies are files in scripts/content, not strings in this script, so
# Phase 6 edits prose in HTML files and nobody has to read shell to find a
# sentence. Running this again replaces the pages from those files, which means
# the repository, not the database, is the source of truth until the client
# starts editing in the admin.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

CONTENT_DIR="$PROJECT_ROOT/scripts/content"
# The path WP-CLI sees, inside the container, not the one on this machine.
IMG_DIR="/var/www/html/wp-content/themes/brightwell/assets/img"

# Create or replace a page. $1 slug, $2 title, $3 excerpt, $4 content,
# $5 parent id (0 for none), $6 template slug ('' for the default).
bw_page() {
	local slug="$1" title="$2" excerpt="$3" content="$4" parent="${5:-0}" template="${6:-}" ids id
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
		--post_parent="$parent" \
		--post_content="$content" \
		--porcelain | tr -d '\r')"
	if [ -n "$template" ]; then
		wp post meta update "$id" _wp_page_template "$template" >/dev/null
	fi
	printf '%s' "$id"
}

# Import an image into the media library once and return its attachment id.
# Re-running the script must not fill the library with copies of the same file.
bw_media() {
	local file="$1" title="$2" alt="$3" existing id
	existing="$(wp post list --post_type=attachment --post_status=any \
		--name="$(basename "${file%.*}")" --format=ids 2>/dev/null | tr -d '\r' | awk '{print $1}')"
	if [ -n "$existing" ]; then
		printf '%s' "$existing"
		return
	fi
	# Two traps here. WP-CLI runs inside the container, so the path has to be
	# the container's, not ours. And Safe SVG only lets administrators upload
	# SVGs, so without --user the import fails and says nothing.
	id="$(wp media import "$file" --title="$title" --user=admin --porcelain 2>/dev/null | tr -d '\r')"
	if [ -n "$id" ]; then
		wp post meta update "$id" _wp_attachment_image_alt "$alt" >/dev/null
	fi
	printf '%s' "$id"
}

# ---------------------------------------------------------------------------

log "Services"

services_id="$(bw_page services "Services" \
	"Eight services, all run by the same small team. Every price below is a guide; we confirm a fixed price in writing before anything is agreed." \
	"$(cat "$CONTENT_DIR/pages/services.html")" \
	0 "")"
ok "/services/  Services (#$services_id)"

# slug | title | image | excerpt
SERVICES=$(cat <<'LIST'
regular-cleaning|Regular cleaning|regular|Weekly or fortnightly visits from the same cleaner, working to a checklist you agree at the start. From £24 an hour, VAT included, with no contract and no minimum term.
deep-cleaning|Deep and one-off cleaning|deep|The clean that gets behind things: inside the oven, on top of the cupboards, under what moves. Usually a team of two, quoted as a fixed total rather than an hourly rate.
end-of-tenancy-cleaning|End of tenancy cleaning|end-of-tenancy|Built around what letting agents and inventory clerks actually check. Oven, extractor, window tracks, inside every cupboard. Quoted as a fixed total from £160.
carpet-upholstery-cleaning|Carpet and upholstery cleaning|carpet|Hot water extraction for carpets, rugs, sofas and mattresses. Colour tested first, dry in three to five hours, from £35 for a single room.
after-builders-cleaning|After builders cleaning|after-builders|Fine building dust settles twice before it stops, so this is a staged clean with two passes. Filtered vacuums, and we come once the trades have finished.
ironing|Ironing|ironing|Charged by the hour rather than by the item, because a school shirt and a linen dress are not the same job. In your home, or collected free and returned the next day.
window-cleaning|Window cleaning|windows|Purified water through a pole outside, by hand inside, frames and sills included. Priced per property rather than per pane, so there are no doorstep surprises.
gardening|Gardening|garden|Lawns, hedges, beds and the general tidy-up that stops a garden getting away from you. Clippings taken away, minimum visit one hour, no contract.
LIST
)

while IFS='|' read -r slug title img excerpt <&3; do
	[ -n "$slug" ] || continue
	body="$CONTENT_DIR/services/$slug.html"
	if [ ! -f "$body" ]; then
		warn "no body file for $slug — skipped"
		continue
	fi
	id="$(bw_page "$slug" "$title" "$excerpt" "$(cat "$body")" "$services_id" "service")"
	att="$(bw_media "$IMG_DIR/placeholder-$img-hero.svg" "$title" "$title — placeholder image, to be replaced before launch")"
	[ -n "$att" ] && wp post meta update "$id" _thumbnail_id "$att" >/dev/null
	ok "/services/$slug/  $title (#$id)"
done 3<<< "$SERVICES"

# ---------------------------------------------------------------------------

log "Areas"

areas_id="$(bw_page areas "Areas we cover" \
	"We work within about half an hour of Kingston upon Thames, so cleaners are not stuck in traffic instead of in your home. Check your postcode below." \
	"$(cat "$CONTENT_DIR/pages/areas.html")" \
	0 "page-no-title")"
ok "/areas/  Areas we cover (#$areas_id)"

AREAS=$(cat <<'LIST'
kingston-upon-thames|Cleaners in Kingston upon Thames|Covering KT1 and KT2, from the town centre and Canbury to Norbiton, Coombe and the riverside streets towards Hampton Wick. This is where we started and where most of our cleaners live.
surbiton|Cleaners in Surbiton|Covering KT5 and KT6, including Berrylands, Tolworth and Seething Wells. Mostly regular cleaning done while the house is empty, with the access agreed once at the start.
new-malden|Cleaners in New Malden|Covering the whole of KT3, from the High Street across to Motspur Park and Beverley Park. Family housing, which means more floors, more bathrooms and a longer visit.
wimbledon|Cleaners in Wimbledon|Covering SW19 and SW20: the Village, Raynes Park, South Wimbledon and the streets either side of the common. Period houses and newer flats, priced very differently.
richmond|Cleaners in Richmond|Covering TW9 and TW10, including Kew, Richmond Hill and the river towards Petersham. Much of it is conservation area, and old glass and old floors need the gentler end of what we do.
twickenham|Cleaners in Twickenham|Covering TW1 and TW2, including St Margarets, Whitton and Strawberry Hill. We watch the fixture list, because match days turn a ten-minute journey into forty.
teddington|Cleaners in Teddington|Covering TW11, from the town to Bushy Park and down to the lock. A small area covered by the same two or three cleaners, so short-notice work is usually possible.
esher|Cleaners in Esher|Covering KT10, including Claygate and Hinchley Wood. Larger houses and larger gardens, which means longer visits quoted honestly rather than a two-hour clean that looks rushed.
LIST
)

while IFS='|' read -r slug title excerpt <&3; do
	[ -n "$slug" ] || continue
	body="$CONTENT_DIR/areas/$slug.html"
	if [ ! -f "$body" ]; then
		warn "no body file for $slug — skipped"
		continue
	fi
	id="$(bw_page "$slug" "$title" "$excerpt" "$(cat "$body")" "$areas_id" "area")"
	ok "/areas/$slug/  $title (#$id)"
done 3<<< "$AREAS"

wp rewrite flush --hard >/dev/null
ok "permalinks flushed"
