#!/bin/bash
# Update Terrawood di cPanel. Jalankan dari Terminal cPanel:
#   cd ~/public_html/terrawood.co.id && bash deploy.sh
set -e

echo "==> Tarik update dari GitHub"
git pull origin main

echo "==> Install dependency PHP"
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Jalankan migrasi database"
php artisan migrate --force

echo "==> Refresh cache"
php artisan optimize:clear
php artisan config:cache
php artisan route:cache
php artisan view:cache

echo "==> Selesai! Website sudah terupdate."
