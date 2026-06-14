#!/usr/bin/env bash
#
# Run this script on the DirectAdmin server after uploading the application.
# Usage (from the Laravel project root):
#   bash deploy/directadmin-setup.sh
#
set -euo pipefail

ROOT="$(cd "$(dirname "$0")/.." && pwd)"
cd "$ROOT"

RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

info() { echo -e "${GREEN}==>${NC} $*"; }
warn() { echo -e "${YELLOW}!!>${NC} $*"; }
fail() { echo -e "${RED}ERROR:${NC} $*" >&2; exit 1; }

require_command() {
    command -v "$1" >/dev/null 2>&1 || fail "Missing required command: $1"
}

info "DirectAdmin setup for $(basename "$ROOT")"
info "Project root: $ROOT"

require_command php
require_command composer

PHP_VERSION="$(php -r 'echo PHP_MAJOR_VERSION.".".PHP_MINOR_VERSION;')"
PHP_MAJOR="$(php -r 'echo PHP_MAJOR_VERSION;')"
PHP_MINOR="$(php -r 'echo PHP_MINOR_VERSION;')"
if [ "$PHP_MAJOR" -lt 8 ] || { [ "$PHP_MAJOR" -eq 8 ] && [ "$PHP_MINOR" -lt 2 ]; }; then
    fail "PHP 8.2+ is required (found $PHP_VERSION). Select PHP 8.2 or 8.3 in DirectAdmin -> PHP Settings."
fi
info "PHP version: $PHP_VERSION"

REQUIRED_EXTENSIONS=(pdo_mysql mbstring openssl tokenizer xml ctype json bcmath fileinfo)
for ext in "${REQUIRED_EXTENSIONS[@]}"; do
    php -m | grep -qi "^${ext}$" || fail "Missing PHP extension: $ext"
done
info "Required PHP extensions are present"

if [ ! -f .env ]; then
    if [ -f deploy/.env.production.example ]; then
        cp deploy/.env.production.example .env
        warn "Created .env from deploy/.env.production.example — edit DB credentials and APP_URL before continuing."
    else
        cp .env.example .env
        warn "Created .env from .env.example — edit production values before continuing."
    fi
fi

if ! grep -q '^APP_KEY=base64:' .env 2>/dev/null; then
    info "Generating application key"
    php artisan key:generate --force
fi

info "Installing Composer dependencies (production)"
composer install --no-dev --prefer-dist --optimize-autoloader --no-interaction

info "Running database migrations"
php artisan migrate --force

if [ "${PREPARE_PRODUCTION:-0}" = "1" ]; then
    warn "Preparing production database (keep EYERUSALEMTA only)"
    php artisan db:reset-keep-admins --super-admin=EYERUSALEMTA --force
elif [ "${RUN_SEEDERS:-0}" = "1" ]; then
    warn "Seeding production database (geography + EYERUSALEMTA admin only)"
    php artisan db:seed --class=ProductionSeeder --force
else
    warn "Skipping seeders. First deploy: RUN_SEEDERS=1 bash deploy/directadmin-setup.sh"
    warn "Clean existing data: PREPARE_PRODUCTION=1 bash deploy/directadmin-setup.sh"
fi

info "Linking public storage"
php artisan storage:link 2>/dev/null || true

info "Creating storage directories"
mkdir -p storage/app/public storage/app/private storage/app/documents
mkdir -p storage/framework/{cache,sessions,views} storage/logs
mkdir -p bootstrap/cache

info "Setting directory permissions"
chmod -R ug+rwx storage bootstrap/cache

info "Caching configuration for production"
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo
info "Setup complete."
echo
warn "DirectAdmin checklist:"
echo "  1. Domain Setup -> set document root to: ${ROOT}/public"
echo "     (or symlink public_html -> public)"
echo "  2. Edit .env with your domain, database, and mail settings"
echo "  3. Add cron job from deploy/cron.example (Laravel scheduler)"
echo "  4. Visit ${APP_URL:-https://your-domain.com}/up to verify the app is healthy"
echo "  5. Ensure SSL is enabled in DirectAdmin -> SSL Certificates"
