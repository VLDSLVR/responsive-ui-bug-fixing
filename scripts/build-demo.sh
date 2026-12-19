#!/usr/bin/env bash
set -euo pipefail

cd "$(dirname "$0")/.."

html=$(php -d display_errors=stderr index.php)
mkdir -p docs/assets/css docs/assets/js
cp assets/css/styles.css docs/assets/css/
cp assets/js/inventory.js docs/assets/js/
cp favicon.ico docs/
touch docs/.nojekyll

# Resolve the icon relative to the project directory on GitHub Pages.
printf '%s\n' "$html" | sed '/<\/head>/i\    <link rel="icon" href="favicon.ico">' > docs/index.html
