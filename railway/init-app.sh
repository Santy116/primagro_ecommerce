#!/bin/bash

set -e

echo "Running Laravel deployment setup..."

php artisan migrate --force

php artisan optimize:clear

php artisan storage:link || true

php artisan config:cache
php artisan event:cache
php artisan route:cache
php artisan view:cache

echo "Laravel deployment setup completed."
