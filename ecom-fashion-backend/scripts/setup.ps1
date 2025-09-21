Param()

$ErrorActionPreference = "Stop"

# Create Laravel project
if (!(Test-Path -Path "backend")) {
  & composer create-project laravel/laravel backend
}

# Require packages
Push-Location backend
& composer require laravel/sanctum spatie/laravel-permission guzzlehttp/guzzle
php artisan vendor:publish --provider="Laravel\Sanctum\SanctumServiceProvider" --force
php artisan vendor:publish --provider="Spatie\Permission\PermissionServiceProvider" --force
Pop-Location

# Copy templates
robocopy template\app backend\app /E
robocopy template\database backend\database /E
robocopy template\routes backend\routes /E
robocopy template\config backend\config /E

Write-Host "=== Done. Next steps ==="
Write-Host "1) Copy backend\.env.example to backend\.env"
Write-Host "2) Edit backend\.env (DB, SANCTUM_STATEFUL_DOMAINS, SESSION_DOMAIN)"
Write-Host "3) cd backend; php artisan key:generate; php artisan migrate --seed; php artisan serve"
