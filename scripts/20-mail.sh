#!/usr/bin/env bash
# Phase 1/5 — local mail catcher.
#
# Every form sends two emails (office + a copy to the customer), so local work
# needs a mail trap rather than a real SMTP server.
#
# This machine already runs a native Mailpit on 127.0.0.1:1025 and :8025, but it
# is bound to loopback only, so the WordPress container cannot reach it, and it
# belongs to the user — we do not take it over. Instead this starts a separate
# Mailpit container that publishes no SMTP port at all: it is joined to the
# wp-env network under the hostname 'mailpit', and only WordPress talks to it.
# Its web UI is published on the first free port from 8026 upwards, so the
# native Mailpit on 8025 keeps working.
#
# Nothing ever leaves the machine.

source "$(dirname "${BASH_SOURCE[0]}")/lib/common.sh"
require_cmd docker
require_cmd node

CONTAINER="brightwell-mailpit"
IMAGE="axllent/mailpit:latest"

# wp-env names its compose project after a hash of the project path, not after
# the directory, so the network name cannot be guessed. Find it by asking Docker
# which network the container publishing our WordPress port is attached to.
# Filtering on the port also keeps us off any other WordPress project here.
PORT="$(node -e "process.stdout.write(String(require('$PROJECT_ROOT/.wp-env.json').port ?? 8888))")"
WP_CONTAINER="$(docker ps --filter "publish=$PORT" --filter "name=wordpress" --format '{{.Names}}' | head -1)"
[ -n "$WP_CONTAINER" ] || die "No WordPress container publishing port $PORT. Start it first: npm start"
NETWORK="$(docker inspect "$WP_CONTAINER" \
	--format '{{range $k,$v := .NetworkSettings.Networks}}{{$k}}{{"\n"}}{{end}}' | head -1)"
[ -n "$NETWORK" ] || die "Could not read the docker network of $WP_CONTAINER."
log "WordPress container: $WP_CONTAINER"
log "wp-env network: $NETWORK"

port_free() {
	! ss -lnt "sport = :$1" 2>/dev/null | grep -q LISTEN
}

if [ "$(docker inspect -f '{{.State.Running}}' "$CONTAINER" 2>/dev/null || echo false)" = "true" ]; then
	UI_PORT="$(docker port "$CONTAINER" 8025/tcp 2>/dev/null | head -1 | sed 's/.*://')"
	ok "$CONTAINER already running (UI on ${UI_PORT:-unknown})"
else
	docker rm -f "$CONTAINER" >/dev/null 2>&1 || true

	UI_PORT=""
	for candidate in 8026 8027 8028 8029 8030; do
		if port_free "$candidate"; then UI_PORT="$candidate"; break; fi
	done
	[ -n "$UI_PORT" ] || die "No free port for the Mailpit UI between 8026 and 8030."

	log "Starting Mailpit (UI on $UI_PORT, SMTP reachable only inside Docker)"
	docker run -d --name "$CONTAINER" \
		--restart unless-stopped \
		-p "127.0.0.1:$UI_PORT:8025" \
		"$IMAGE" >/dev/null
	ok "Mailpit started"
fi

# Join the wp-env network so the WordPress container can resolve 'mailpit'.
if docker network inspect "$NETWORK" --format '{{range .Containers}}{{.Name}} {{end}}' | grep -q "$CONTAINER"; then
	ok "already joined to $NETWORK"
else
	docker network connect --alias mailpit "$NETWORK" "$CONTAINER"
	ok "joined $NETWORK as 'mailpit'"
fi

# Prove WordPress can actually reach it, rather than assuming.
log "Checking that WordPress can reach mailpit:1025"
if wp eval '$c = @fsockopen( "mailpit", 1025, $e, $s, 5 ); echo $c ? "reachable" : "unreachable"; if ( $c ) { fclose( $c ); }' \
	2>/dev/null | grep -q reachable; then
	ok "WordPress -> mailpit:1025 reachable"
else
	warn "WordPress cannot reach mailpit:1025 — check the network connect above"
fi

# setup.sh reads this back so it can print the real port rather than a guess.
printf '%s' "$UI_PORT" > "$PROJECT_ROOT/.mailpit-port"

printf '\n'
log "Mailpit UI: http://localhost:$UI_PORT   (this project)"
log "Note: the native Mailpit on http://localhost:8025 is yours and untouched."
