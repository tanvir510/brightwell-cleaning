#!/usr/bin/env bash
# Phase 8 — the blog.
#
# Ten posts, bodies in scripts/content/posts so the prose is editable without
# reading shell. Each is dated so the archive, the listing and the "related
# posts" ordering have something real to sort by; without dates they would all
# share one timestamp and the order would be arbitrary.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

CONTENT_DIR="$PROJECT_ROOT/scripts/content/posts"

bw_term() {
	local name="$1" slug="$2"
	wp term get category "$slug" --by=slug --field=term_id 2>/dev/null | tr -d '\r' && return
	wp term create category "$name" --slug="$slug" --porcelain 2>/dev/null | tr -d '\r'
}

log "Categories"
bw_term "Cleaning tips" cleaning-tips >/dev/null
bw_term "Moving and renting" moving-and-renting >/dev/null
bw_term "Working with a cleaner" working-with-a-cleaner >/dev/null
ok "3 categories"

log "Posts"

# slug | title | category slug | date | excerpt
#
# The list is quoted below, so the dashes and apostrophes in the excerpts
# survive. That means no variable expands in it either, which is why the
# category is a slug the loop resolves rather than an id.
POSTS=$(cat <<'LIST'
limescale-kingston-hard-water|Limescale in a hard-water area: what actually works|cleaning-tips|2026-02-11 09:30:00|South-west London sits on chalk, so most bathroom cleaning here is really limescale removal. What shifts it, what does not, and the one surface where acid will cost you a worktop.
how-often-should-you-have-a-cleaner|How often should you have a cleaner?|working-with-a-cleaner|2026-03-18 09:30:00|Most homes need less cleaning than people assume. What actually sets the interval, why weekly costs less per visit than fortnightly, and why we suggest starting less often than you think.
oven-cleaning-what-works|Oven cleaning: what works, and the three things to leave alone|cleaning-tips|2026-04-22 09:30:00|The work is in the waiting, not the scrubbing. How a professional does an oven, including taking the door glass apart — and the three surfaces where oven cleaner causes a repair bill.
end-of-tenancy-what-inventory-clerks-check|End of tenancy: what inventory clerks actually check|moving-and-renting|2026-05-20 09:30:00|Six places deposits are usually lost, four things people worry about that do not matter, and why dated photographs on the day are the best ten minutes you will spend.
giving-your-cleaner-access|Giving your cleaner access when you are out|working-with-a-cleaner|2026-06-17 09:30:00|Key safes, keys, concierges and smart locks, with the practical catch in each. How we label and store a key, and the thing that actually goes wrong — which is almost never the key.
pet-hair-what-actually-works|Pet hair: what removes it and what just moves it around|cleaning-tips|2026-07-15 09:30:00|Why pet hair clings, the rubber-glove trick that beats every gadget, the right order for hard floors, and an honest note on what cleaning can do about allergies.
cleaning-a-victorian-house|Cleaning a Victorian house without damaging it|cleaning-tips|2026-08-19 09:30:00|Encaustic tiles, original floorboards, sash windows and lime plaster. Most of the damage we are asked to put right was done by somebody cleaning — usually with something sensible.
after-builders-dust-comes-back|Why the dust comes back after builders leave|moving-and-renting|2026-09-16 09:30:00|Building dust settles in waves for days, so one clean cannot be the last one. Why we quote two passes, the order that works, and what not to scrub on new paint.
what-a-deep-clean-includes|What a deep clean includes, and when you actually need one|cleaning-tips|2026-10-21 09:30:00|The full list of what is in ours and what is not, plus the honest answer: if you already have a cleaner every week or fortnight, you probably do not need one.
less-plastic-cleaning-cupboard|Four products, a dozen cloths: cutting the plastic in your cleaning cupboard|cleaning-tips|2026-11-18 09:30:00|Most cleaning cupboards hold nine bottles and two of them do the work. What you actually need, why the cloths matter more than the sprays, and what to be sceptical about.
LIST
)

while IFS='|' read -r slug title cat_slug post_date excerpt <&3; do
	[ -n "$slug" ] || continue

	cat_id="$(wp term get category "$cat_slug" --by=slug --field=term_id 2>/dev/null | tr -d '\r')"
	if [ -z "$cat_id" ]; then
		warn "no category $cat_slug — skipped $slug"
		continue
	fi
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
		--post_date="$post_date" \
		--post_content="$(cat "$body")" \
		--porcelain | tr -d '\r')"

	# The featured image is set by 50-media.sh, which owns the media
	# library. Doing it here as well meant two scripts importing images
	# and the last one to run deciding what the page showed.
	ok "/$slug/  $title (#$id)"
done 3<<< "$POSTS"

wp rewrite flush --hard >/dev/null
ok "permalinks flushed"
