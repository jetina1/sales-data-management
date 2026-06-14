#!/usr/bin/env bash
#
# Run locally before uploading to DirectAdmin.
# Creates a production-ready tarball excluding dev artifacts.
#
set -euo pipefail

warn() { echo "!!> $*"; }

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

APP_NAME="$(basename "$ROOT")"
STAMP="$(date +%Y%m%d-%H%M%S)"
ARCHIVE="${ROOT}/deploy/minu-arcaneplcs-${STAMP}.tar.gz"

echo "==> Installing production Composer dependencies"
if ! composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction 2>/dev/null; then
    warn "Composer install skipped (using existing vendor/). Run on PHP 8.2–8.4 if you need a fresh vendor."
fi

echo "==> Clearing and rebuilding Laravel caches"
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear 2>/dev/null || true
rm -f bootstrap/cache/config.php bootstrap/cache/routes-v7.php

echo "==> Creating upload archive: $ARCHIVE"
tar -czf "$ARCHIVE" \
    --exclude='.git' \
    --exclude='.env' \
    --exclude='.env.backup' \
    --exclude='bootstrap/cache/config.php' \
    --exclude='bootstrap/cache/routes-v7.php' \
    --exclude='node_modules' \
    --exclude='client/node_modules' \
    --exclude='frontend/node_modules' \
    --exclude='storage/logs/*' \
    --exclude='storage/framework/cache/data/*' \
    --exclude='storage/framework/sessions/*' \
    --exclude='storage/framework/views/*' \
    --exclude='.phpunit.cache' \
    --exclude='.phpunit.result.cache' \
    --exclude='deploy/minu-arcaneplcs-*.tar.gz' \
    --exclude='deploy/minu-directadmin-*.tar.gz' \
    --exclude='frontend' \
    --exclude='client' \
    -C "$(dirname "$ROOT")" \
    "$(basename "$ROOT")"

echo "==> Done"
echo "Upload and extract on the server, then run:"
echo "  bash deploy/directadmin-setup.sh"
