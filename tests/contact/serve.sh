#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/../.." && pwd)"
PORT="${1:-4173}"
RUNTIME="$(mktemp -d)"
php "$ROOT/tests/contact/write-config.php" "$RUNTIME" "http://127.0.0.1:${PORT}"
export PORTFOLIO_CONTACT_CONFIG="$RUNTIME/config.php"
export PORTFOLIO_CONTACT_ALLOW_SIMULATED=1
cd "$ROOT"
exec php -S "127.0.0.1:${PORT}" -t "$ROOT"
