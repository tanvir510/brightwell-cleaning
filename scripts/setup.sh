#!/usr/bin/env bash
# Brightwell Home Cleaning — rebuild the whole local site from nothing.
#
#   ./scripts/setup.sh            full rebuild (keeps the existing database)
#   ./scripts/setup.sh --fresh    destroy the database first, then rebuild
#
# Each numbered script is idempotent and can also be run on its own.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"

FRESH=0
for arg in "$@"; do
	case "$arg" in
		--fresh) FRESH=1 ;;
		-h|--help) sed -n '2,8p' "$0"; exit 0 ;;
		*) die "Unknown option: $arg" ;;
	esac
done

require_cmd docker
require_cmd npx
cd "$PROJECT_ROOT"

if [ ! -d node_modules ]; then
	log "Installing node dependencies"
	npm install
fi

if [ "$FRESH" = "1" ]; then
	warn "--fresh: destroying the local database and uploads"
	npx wp-env destroy || true
fi

log "Starting WordPress (wp-env)"
npx wp-env start

log "Applying WordPress settings"
"$SCRIPT_DIR/10-settings.sh"

log "Starting the local mail catcher"
"$SCRIPT_DIR/20-mail.sh"

log "Building the style guide"
"$SCRIPT_DIR/15-style-guide.sh"

log "Building the pages"
"$SCRIPT_DIR/30-pages.sh"

log "Building the service and area pages"
"$SCRIPT_DIR/32-services-areas.sh"

log "Building the blog posts"
"$SCRIPT_DIR/34-posts.sh"

log "Building the remaining content pages"
"$SCRIPT_DIR/38-content-pages.sh"

log "Building the pages that carry a form"
"$SCRIPT_DIR/36-form-pages.sh"

log "Building the enquiry forms"
"$SCRIPT_DIR/40-forms.sh"

log "Building the images and the media library"
"$SCRIPT_DIR/50-media.sh"

# Later phases append their scripts here:
#   70-seo.sh       Rank Math and schema         (Phase 9)

WP_PORT="$(node -e "process.stdout.write(String(require('$PROJECT_ROOT/.wp-env.json').port ?? 8888))")"
MAIL_PORT="$(cat "$PROJECT_ROOT/.mailpit-port" 2>/dev/null || echo 8026)"

printf '\n'
ok "Site ready:  http://localhost:$WP_PORT"
ok "Admin:       http://localhost:$WP_PORT/wp-admin  (admin / password)"
ok "Mail:        http://localhost:$MAIL_PORT"
