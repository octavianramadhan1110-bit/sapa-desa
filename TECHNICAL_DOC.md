# TECHNICAL_DOC.md — Spesifikasi Teknis & Panduan Setup

## 1. Lingkungan & Tech Stack

* **PHP:** `>= 8.1`
* **Framework:** Laravel `10.x`

> **Peringatan:** Laravel 10 sudah tidak mendapat pembaruan keamanan. Composer 2.9+ secara bawaan dapat menolak memasangnya karena advisory keamanan. Pakai versi ini hanya jika diwajibkan dosen, dan jangan dipakai untuk data warga asli.
* **Database:** MySQL `8.0` / MariaDB `10.4+`
* **CSS & Build Tool:** Tailwind CSS `3.x` + Vite (`npm`)
* **Server Lokal:** Laragon / XAMPP / Herd

---

## 2. Struktur Folder Proyek

```text
app/
├── Http/
│   ├── Controllers/
│   │   ├── AuthController.php
│   │   ├── Front/
│   │   │   ├── HomeController.php
│   │   │   ├── ProfileController.php       # Profil, Perangkat Desa, APBDes
│   │   │   ├── PostController.php          # Info Bansos & Agenda
│   │   │   ├── LetterController.php        # Panduan & Ajukan Surat
│   │   │   ├── ComplaintController.php     # Aduan Warga
│   │   │   ├── AmbulanceController.php     # Ambulans 2 Jalur
│   │   │   ├── UmkmController.php          # Direktori UMKM
│   │   │   ├── GalleryController.php       # Galeri & Bukti Pengerjaan
│   │   │   └── CitizenDashboardController.php # Halaman Aktivitas Saya
│   │   └── Admin/
│   │       ├── DashboardController.php
│   │       ├── LetterRequestController.php
│   │       ├── ComplaintController.php
│   │       ├── AmbulanceRequestController.php
│   │       ├── PostController.php
│   │       ├── PublicServiceController.php
│   │       ├── BudgetController.php
│   │       ├── UmkmController.php
│   │       ├── OfficialController.php
│   │       ├── CategoryController.php
│   │       ├── GalleryController.php
│   │       ├── SettingController.php
│   │       └── UserController.php
│   └── Middleware/
│       ├── ManualAuth.php                  # Alias: auth.manual
│       └── AdminOnly.php                   # Alias: role.admin
├── Models/                                 # 12 Model Eloquent sesuai skema DB
resources/views/
├── layouts/
│   ├── public.blade.php
│   └── admin.blade.php
├── auth/                                   # login.blade.php, register.blade.php
├── front/                                  # Seluruh view publik & aktivitas warga
└── admin/                                  # Seluruh view Back-End
```

---

## 3. Panduan Instalasi Lokal

```bash
# 1. Buat proyek Laravel 10
composer create-project laravel/laravel:^10.0 sapa-desa
# Jika ditolak karena security advisory (khusus proyek simulasi UAS):
#   set environment variable COMPOSER_NO_SECURITY_BLOCKING=1, lalu ulangi
cd sapa-desa

# 2. Instal Tailwind CSS
npm install
npm install -D tailwindcss@3 postcss autoprefixer
npx tailwindcss init -p

# 3. Konfigurasi .env (sesuaikan nama database MySQL: sapa_desa)
# DB_DATABASE=sapa_desa
# DB_USERNAME=root
# DB_PASSWORD=

# Tambahkan di resources/css/app.css:
#   @tailwind base; @tailwind components; @tailwind utilities;
# Panggil di layout: @vite(['resources/css/app.css', 'resources/js/app.js'])
# Buat database sapa_desa di MySQL sebelum migrasi

# 4. Jalankan migrasi, seeder data dummy, dan storage link
php artisan migrate:fresh --seed
php artisan storage:link

# 5. Jalankan server pengembangan (di dua terminal terpisah)
npm run dev
php artisan serve
```

---

## 4. Panduan Deploy Produksi (Shared Hosting / VPS)

1. `composer install --no-dev --optimize-autoloader`, lalu `npm run build`.
2. Arahkan document root ke folder `public/`, pastikan `APP_KEY` terisi, dan set `.env` produksi: `APP_ENV=production`, `APP_DEBUG=false`, dan `APP_URL=https://domain-anda.com`.
3. Jalankan `php artisan migrate --force` (**jangan** `migrate:fresh`, data akan terhapus), ganti semua password demo, lalu optimasi cache:

   ```bash
   php artisan config:cache
   php artisan route:cache
   php artisan view:cache
   ```
4. Pastikan folder `storage/` dan `bootstrap/cache/` memiliki izin tulis (`chmod -R 775`), serta symlink `public/storage` aktif.
