#!/bin/sh
set -e

# اجرای مایگریشن‌ها و سیدرها
php artisan migrate --force
php artisan db:seed --force

# کش کردن برای پرفورمنس
php artisan config:cache
php artisan route:cache
php artisan view:cache

# استارت Apache
exec apache2-foreground
