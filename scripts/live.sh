#!/usr/bin/env bash
# Run on the server: puts one exact commit on the LIVE site. Test it on new.limelightstudio.studio first.
#   curl -sL https://raw.githubusercontent.com/MdMehedi-Hasan/limelightstudio/<commit>/scripts/live.sh | bash -s <commit now live> <new commit>
# Stops before changing anything if a file on the server was edited by hand or a database migration is needed.
# Puts the old files back if the site does not answer properly afterwards.
set -euo pipefail
main() {
  local base="$1" new="$2" site="$HOME/limelight" url="https://limelightstudio.studio"
  local repo="https://codeload.github.com/MdMehedi-Hasan/limelightstudio/tar.gz" f bad=0 n=0 ok=1
  grep -q "^APP_URL=$url\$" "$site/.env" || { echo "STOP: $site is not the live site"; exit 1; }
  local tmp; tmp="$(mktemp -d)"; trap "rm -rf '$tmp'" EXIT
  mkdir "$tmp/new" "$tmp/base"
  curl -fsSL "$repo/$new" | tar -xz -C "$tmp/new" --strip-components=1
  curl -fsSL "$repo/$base" | tar -xz -C "$tmp/base" --strip-components=1
  cd "$tmp/new"
  find app config resources routes database/migrations -type f > "$tmp/all"
  : > "$tmp/files"
  while IFS= read -r f; do cmp -s "$f" "$site/$f" || echo "$f" >> "$tmp/files"; done < "$tmp/all"
  while IFS= read -r f; do
    case "$f" in database/*) echo "STOP: migration needed: $f"; bad=1;; esac
    if [ -e "$site/$f" ] && ! cmp -s "$tmp/base/$f" "$site/$f"; then echo "STOP: edited on the server: $f"; bad=1; fi
  done < "$tmp/files"
  [ "$bad" = 0 ] || { echo "Nothing was changed."; exit 1; }

  local backup="$HOME/live-backup-$(date +%Y%m%d-%H%M%S)"; mkdir "$backup"; : > "$backup/.new-files"
  while IFS= read -r f; do
    if [ -e "$site/$f" ]; then mkdir -p "$backup/$(dirname "$f")"; cp -p "$site/$f" "$backup/$f"; else echo "$f" >> "$backup/.new-files"; fi
  done < "$tmp/files"
  while IFS= read -r f; do
    mkdir -p "$site/$(dirname "$f")"; cp "$f" "$site/$f.tmp"; mv "$site/$f.tmp" "$site/$f"; echo "updated $f"; n=$((n+1))
  done < "$tmp/files"
  cd "$site"
  { php artisan config:cache && php artisan route:cache && php artisan view:cache; } > "$tmp/log" 2>&1 || ok=0
  sleep 3
  for f in / /presets.html /admin/login; do curl -fsS -o "$tmp/page" "$url$f?check=$(date +%s)" && echo "ok $f" || ok=0; done
  if [ "$ok" = 0 ]; then
    cat "$tmp/log"
    while IFS= read -r f; do if [ -e "$backup/$f" ]; then cp -p "$backup/$f" "$site/$f"; else rm -f "$site/$f"; fi; done < "$tmp/files"
    php artisan config:cache; php artisan route:cache; php artisan view:cache
    echo "FAILED: old version put back."; exit 1
  fi
  echo "DONE: $n files updated. Backup: $backup"
}
main "$@"
