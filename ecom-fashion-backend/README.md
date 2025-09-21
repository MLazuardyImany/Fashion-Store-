# E‑Commerce Fashion Backend (Laravel 11 + Sanctum)

Repo ini berisi **template & bootstrap scripts** untuk men-setup Laravel 11 dengan Sanctum, Spatie Permission, serta file inti (migrations, models, controllers minimal, routes, seeder).

## Cara Pakai (Windows PowerShell / macOS/Linux)
1) Pastikan **PHP 8.3+, Composer, MySQL** terpasang.
2) Jalankan:
```bash
git clone <this-repo-url> ecom-fashion-backend
cd ecom-fashion-backend
# Buat proyek Laravel & injeksikan template
./scripts/setup.sh    # macOS/Linux
# atau
pwsh -File scripts/setup.ps1   # Windows PowerShell
```
3) Buat DB `ecom_fashion`, lalu:
```bash
cp backend/.env.example backend/.env   # atau copy manual di Windows
php artisan -d backend key:generate     # lihat catatan di bawah
```
> **Catatan penting:** semua perintah `php artisan` dijalankan dari folder `backend/` (hasil generate).

4) Sesuaikan `.env` (DB, SANCTUM_STATEFUL_DOMAINS). Lalu:
```bash
cd backend
php artisan migrate --seed
php artisan serve
```

## Struktur
- `scripts/` → bootstrap untuk membuat proyek Laravel dan menyalin file template
- `template/` → isi file yang akan disalin ke proyek Laravel yang baru dibuat (migrations, models, seeders, routes, controllers).
- `docs/` → snippet konfigurasi CORS & contoh .env.

## Catatan artisan
Gunakan:
```bash
cd backend
php artisan key:generate
php artisan migrate --seed
php artisan serve
```
