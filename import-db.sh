#!/bin/bash
# Import database_terrawood.sql ke database hosting tanpa ketik password.
# Kredensial dibaca otomatis dari file .env
#   cd ~/public_html/terrawood.co.id && bash import-db.sh
#
# PERHATIAN: semua data di database hosting akan DITIMPA dengan isi file SQL.
set -e
cd "$(dirname "$0")"

getenv() { grep -E "^$1=" .env | head -n1 | cut -d= -f2- | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//" | tr -d '\r'; }

DB_HOST=$(getenv DB_HOST)
DB_DATABASE=$(getenv DB_DATABASE)
DB_USERNAME=$(getenv DB_USERNAME)
export MYSQL_PWD=$(getenv DB_PASSWORD)

read -p "Timpa database '$DB_DATABASE' dengan database_terrawood.sql? (y/n) " jawab
[ "$jawab" = "y" ] || { echo "Dibatalkan."; exit 0; }

echo "==> Import database..."
mysql -h "${DB_HOST:-localhost}" -u "$DB_USERNAME" "$DB_DATABASE" < database_terrawood.sql

echo "==> Bersihkan cache"
php artisan optimize:clear

echo "==> Selesai! Database hosting sudah sama dengan lokal."
