#!/usr/bin/env bash
# Run on server from Laravel root to fix common 500 errors.
# Usage: bash deploy/fix-500.sh
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

if [[ "$(uname -s)" == "Darwin" ]] && [[ ! "$ROOT" =~ ^/home/ ]]; then
    echo ""
    echo "WARNING: You appear to be on your Mac, NOT the production server."
    echo "This script must run on arcaneplcs.com via DirectAdmin Command Line or SSH."
    echo "See deploy/FIX-500-NO-SSH.txt for File Manager steps."
    echo ""
    read -r -p "Continue anyway on this machine? [y/N] " reply
    [[ "${reply,,}" == "y" ]] || exit 1
fi

echo "==> PHP version"
php -v | head -1

echo "==> Generate APP_KEY if missing"
if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    php artisan key:generate --force
else
    echo "APP_KEY already set"
fi

echo "==> Clear bad caches"
php artisan config:clear
php artisan route:clear
php artisan view:clear
php artisan cache:clear 2>/dev/null || true

echo "==> Run migrations"
php artisan migrate --force

echo "==> Fix permissions"
mkdir -p storage/logs storage/framework/{cache,sessions,views} bootstrap/cache
chmod -R 775 storage bootstrap/cache

echo "==> Storage link"
php artisan storage:link 2>/dev/null || true

echo "==> Rebuild caches"
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Done. Test: https://arcaneplcs.com/up"
