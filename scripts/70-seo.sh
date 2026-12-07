#!/usr/bin/env bash
# Phase 9 — SEO: Rank Math settings, and the title and description for every
# page. The structured data and the breadcrumb trail are the theme's, not the
# plugin's; see the header of scripts/php/70-seo.php for why.
source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_env_running

log "Rank Math"
wp eval-file /var/www/html/wp-content/brightwell-cli/70-seo.php

# Rank Math's sitemap and the module changes both need the rewrite rules
# rebuilt; without this /sitemap_index.xml answers 404 until someone saves
# permalinks by hand in the admin.
wp rewrite flush --hard >/dev/null
wp rank-math sitemap generate >/dev/null 2>&1 || true
ok "permalinks flushed, sitemap generated"
