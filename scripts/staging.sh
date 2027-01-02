#!/usr/bin/env bash
# Run on the server: puts the "staging" branch on new.limelightstudio.studio. Never touches the live site.
#   curl -sL https://raw.githubusercontent.com/MdMehedi-Hasan/limelightstudio/staging/scripts/staging.sh | bash
set -euo pipefail
main() {
  local site="$HOME/limelight-staging" repo="https://codeload.github.com/MdMehedi-Hasan/limelightstudio/tar.gz/refs/heads"
  grep -q '^APP_URL=https://new\.limelightstudio\.studio' "$site/.env" || { echo "STOP: $site is not the test site"; exit 1; }
  local tmp; tmp="$(mktemp -d)"; trap "rm -rf '$tmp'" EXIT
  mkdir "$tmp/new" "$tmp/base"
  curl -fsSL "$repo/staging" | tar -xz -C "$tmp/new" --strip-components=1
  curl -fsSL "$repo/laravel" | tar -xz -C "$tmp/base" --strip-components=1
  local backup="$HOME/staging-backup-$(date +%Y%m%d-%H%M%S)" f n=0
  cd "$tmp/new"
  find app config resources routes database/migrations -type f > "$tmp/files"   # no <(...): this host has no /dev/fd
  while IFS= read -r f; do
    cmp -s "$f" "$site/$f" && continue
    if [ -e "$site/$f" ]; then
      cmp -s "$tmp/base/$f" "$site/$f" || echo "note: server copy differed from git: $f"
      mkdir -p "$backup/$(dirname "$f")"; cp -p "$site/$f" "$backup/$f"
    fi
    mkdir -p "$site/$(dirname "$f")"; cp "$f" "$site/$f"; echo "updated $f"; n=$((n+1))
  done < "$tmp/files"
  cd "$site"
  php artisan migrate --force
  php artisan config:cache; php artisan route:cache; php artisan view:cache
  grep '^MAIL_MAILER' .env || true
  echo "DONE: $n files updated. Backup: $backup"
}
main
