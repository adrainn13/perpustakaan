#!/usr/bin/env bash
#
# Dipakai DI SERVER untuk menerapkan perubahan terbaru.
# Pemakaian: cd /var/www/perpustakaan && ./deploy.sh
#
set -euo pipefail
cd "$(dirname "$0")"

PHP_FPM_SERVICE="${PHP_FPM_SERVICE:-php8.4-fpm}"
QUEUE_SERVICE="${QUEUE_SERVICE:-perpustakaan-worker}"

echo "==> Mengambil perubahan dari GitHub"
git pull --ff-only

echo "==> Dependensi PHP"
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Build aset frontend"
npm ci
npm run build

echo "==> Migrasi database"
php artisan migrate --force

echo "==> Menyegarkan cache"
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Memperbaiki izin folder"
sudo chown -R www-data:www-data storage bootstrap/cache
sudo chmod -R 775 storage bootstrap/cache

echo "==> Restart worker dan PHP-FPM"
sudo systemctl restart "$QUEUE_SERVICE"
sudo systemctl reload "$PHP_FPM_SERVICE"

echo "==> Selesai"
