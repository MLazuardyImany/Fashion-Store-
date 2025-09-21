#!/usr/bin/env bash
set -e

# Create laravel project into 'backend' folder if not exists
if [ ! -d "backend" ]; then
  composer create-project laravel/laravel backend
fi

# Require packages
cd backend
composer require laravel/sanctum spatie/laravel-permission guzzlehttp/guzzle
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider" --force
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider" --force
cd ..

# Copy templates into laravel project
rsync -a template/app/ backend/app/
rsync -a template/database/ backend/database/
rsync -a template/routes/ backend/routes/
rsync -a template/config/ backend/config/

echo "=== Done. Next steps ==="
echo "1) cp backend/.env.example backend/.env"
echo "2) Edit backend/.env (DB, SANCTUM_STATEFUL_DOMAINS, SESSION_DOMAIN)"
echo "3) cd backend && php artisan key:generate && php artisan migrate --seed && php artisan serve"
