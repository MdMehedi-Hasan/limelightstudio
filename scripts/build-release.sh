#!/usr/bin/env bash
# Builds a ready-to-upload ZIP for cPanel (includes vendor/, so the server doesn't need Composer).
#   bash scripts/build-release.sh   →  release/limelight-YYYYMMDD-HHMM.zip
set -euo pipefail
cd "$(dirname "$0")/.."
OUT="release/limelight-$(date +%Y%m%d-%H%M).zip"
TMP="$(mktemp -d)"
git archive HEAD | tar -x -C "$TMP"
( cd "$TMP" && composer install --no-dev --optimize-autoloader --no-interaction --quiet && rm -rf tests legacy-static apps-script release )
mkdir -p release
( cd "$TMP" && zip -qr - . ) > "$OUT"
rm -rf "$TMP"
echo "Built $OUT"
