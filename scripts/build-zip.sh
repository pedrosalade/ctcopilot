#!/usr/bin/env bash
set -euo pipefail
ROOT="$(git rev-parse --show-toplevel 2>/dev/null || pwd)"
NAME="wp-copilot-cleaner"
DIST="$ROOT/dist"
ZIP="$DIST/${NAME}.zip"
rm -f "$ZIP"; mkdir -p "$DIST"
cd "$ROOT"
if [ ! -d "$NAME" ]; then
  echo "Falta carpeta $NAME (plugin)."; exit 1
fi
composer lint || true
composer stan || true
zip -r "$ZIP" "$NAME"   -x "*/.DS_Store" "*/.git/*" "*/vendor/*" "*/node_modules/*" "*/tests/*" "*/.gitignore" "*/phpstan.neon*" "*/phpcs.xml"   >/dev/null
echo "ZIP listo: $ZIP"
