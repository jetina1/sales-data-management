#!/bin/bash
# Use PHP 8.4 to avoid deprecation warnings breaking JSON API responses
export PATH="/usr/local/opt/php@8.4/bin:/opt/homebrew/opt/php@8.4/bin:$PATH"
cd "$(dirname "$0")"
php artisan serve "$@"
