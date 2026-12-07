#!/usr/bin/env bash
# Phase 7 — build the images and put them in the media library.
#
# Two steps. make-images.mjs produces WebP renditions from the sources (a real
# photograph where there is one, the captioned placeholder otherwise) and
# writes a manifest. 50-media.php then imports the largest rendition of each
# into WordPress and sets every featured image.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

log "Images"
( cd "$PROJECT_ROOT" && node scripts/make-images.mjs ) || die "image build failed"

log "Media library"
wp eval-file /var/www/html/wp-content/brightwell-cli/50-media.php

photos="$(find "$PROJECT_ROOT/assets/source-images" -type f \
	\( -iname '*.jpg' -o -iname '*.jpeg' -o -iname '*.png' -o -iname '*.webp' \) 2>/dev/null | wc -l)"

if [ "$photos" -eq 0 ]; then
	warn "No real photographs yet — every image on the site is a captioned"
	warn "placeholder. Drop licensed photos into assets/source-images/ named"
	warn "after the slot they fill (hero.jpg, regular-hero.jpg, map.png …) and"
	warn "run this again. Nothing else needs to change."
fi
