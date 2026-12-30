#!/usr/bin/env bash
# Build an installable theme package: dist/nkora-<version>.zip and dist/nkora.zip.
# The zip contains a single top-level "nkora/" folder, as WordPress expects.
# Usage: scripts/build-zip.sh
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

VERSION="$(sed -n 's/^Version:[[:space:]]*//p' nkora/style.css | tr -d '\r')"
if [ -z "$VERSION" ]; then
	echo "Could not read Version from nkora/style.css" >&2
	exit 1
fi

mkdir -p dist
OUT="dist/nkora-${VERSION}.zip"
rm -f "$OUT" dist/nkora.zip

zip -rq "$OUT" nkora \
	-x '*.DS_Store' -x '*/.git*' -x '*/node_modules/*' -x '*.log'
cp "$OUT" dist/nkora.zip

echo "Built $OUT ($(du -h "$OUT" | cut -f1))"
