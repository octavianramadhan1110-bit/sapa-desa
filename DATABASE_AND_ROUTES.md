# DATABASE_AND_ROUTES.md — Skema 12 Tabel MySQL & Endpoint Web

> **Catatan Arsitektur:** Karena proyek menggunakan Laravel MVC (Blade), seluruh interaksi berjalan melalui **Web Routes (`routes/web.php`)** dengan sesi & CSRF, bukan REST API stateless.

---

## 1. Skema Database (12 Tabel)

### 1. `users`

* `id` (PK), `name`, `email` (unique), `password` (hashed), `phone` (nullable), `rw_address` (nullable), `role` (`enum: admin, warga`, default `warga`), `is_active` (`boolean`, default `true`), `timestamps`.

### 2. `categories`

* `id` (PK), `name`, `slug` (unique), `type` (`enum: post, complaint, umkm, gallery`), `timestamps`.

### 3. `posts` (Info Bansos, Berita & Agenda)

* `id` (PK), `user_id` (FK → `users`), `category_id` (FK → `categories`), `title`, `slug` (unique), `excerpt`, `content`, `event_date` (nullable), `location` (nullable), `rw_session` (nullable), `thumbnail_path` (nullable), `status` (`enum: draft, published`), `timestamps`.

### 4. `public_services` (Panduan Jenis Surat)

* `id` (PK), `title`, `slug` (unique), `requirements` (text), `procedure` (text), `estimated_time`, `fee_info` (default `Rp0 (Gratis)`), `status` (`enum: draft, published`), `timestamps`.

### 5. `letter_requests` (Pengajuan Surat Pengantar Online)

* `id` (PK), `request_code` (unique, misal `SRT-2026-001`), `user_id` (FK → `users`), `public_service_id` (FK → `public_services`), `purpose` (keperluan surat), `attachment_path` (nullable, foto berkas pendukung, **disk privat**), `status` (`enum: pending, processing, ready, rejected`), `admin_note` (nullable), `timestamps`.

### 6. `complaints` (Aduan Warga Berprioritas)

* `id` (PK), `ticket_code` (unique, misal `ADU-2026-001`), `user_id` (FK → `users`), `category_id` (FK → `categories`), `title`, `priority` (`enum: normal, darurat`), `location`, `description`, `photo_path` (nullable), `status` (`enum: pending, in_progress, resolved, rejected`), `admin_response` (nullable), `timestamps`.

### 7. `ambulance_requests` (Ambulans Terjadwal)

* `id` (PK), `request_code` (unique, misal `AMB-2026-001`), `user_id` (FK → `users`), `patient_name`, `pickup_address`, `destination_hospital`, `pickup_datetime` (`datetime`), `notes` (nullable), `status` (`enum: pending, approved, completed, rejected`), `admin_note` (nullable), `timestamps`.

### 8. `budgets` (Transparansi APBDes)

* `id` (PK), `fiscal_year` (`year`, misal `2026`), `type` (`enum: pendapatan, belanja`), `sector_name` (misal `Pembangunan Desa`), `budget_amount` (`bigint`), `realized_amount` (`bigint`), `notes` (nullable), `timestamps`.

### 9. `umkms` (Direktori UMKM Warga)

* `id` (PK), `category_id` (FK → `categories`), `business_name`, `slug` (unique), `owner_name`, `dusun_address`, `whatsapp_number`, `price_range`, `description`, `photo_path` (nullable), `status` (`enum: draft, published`), `timestamps`.

### 10. `officials` (Struktur Perangkat Desa)

* `id` (PK), `name`, `position` (jabatan), `division` (bidang), `photo_path` (nullable), `display_order` (`integer`, default `0`), `timestamps`.

### 11. `galleries` (Galeri & Bukti Pengerjaan)

* `id` (PK), `category_id` (FK → `categories`), `title`, `description` (nullable), `image_path`, `status` (`enum: draft, published`), `timestamps`.

### 12. `village_settings` (Pengaturan Dinamis Key-Value)

* `id` (PK), `key` (unique: `village_name`, `hero_headline`, `hero_subtitle`, `address`, `emergency_phone`, `driver_name`, `ambulance_status`, `total_population`, `total_families`, `total_rw`, `total_hamlets`, `history`, `vision`, `mission`, `hero_image_path`). Nilai `ambulance_status`: `siaga`, `bertugas`, `tidak_tersedia`, `value` (text), `timestamps`.

---

**Catatan migration:** sesuaikan migration `users` bawaan Laravel (jangan buat ganda). Tabel bawaan lain yang tidak dipakai boleh dihapus. Kode `SRT`/`ADU`/`AMB` dibuat di dalam transaksi database agar tidak ganda.

---

## 2. Akun Demo (`DatabaseSeeder`)

* **Admin:** `admin@cendanaasri.desa.id` / `password123` (`role: admin`)
* **Warga:** `budi@warga.cendanaasri.id` / `password123` (`role: warga`, `RW 03 / RT 02`)

---

## 3. Peta Endpoint Web (`routes/web.php`)

### Publik

* `GET /` — Beranda
* `GET /profil`, `GET /perangkat-desa`, `GET /apbdes` — Profil & Transparansi
* `GET /info-bansos`, `GET /info-bansos/{slug}` — Info & Bansos (`404` jika draft)
* `GET /layanan-surat`, `GET /aduan`, `GET /ambulans` — Layanan Publik
* `GET /umkm`, `GET /galeri` — UMKM & Galeri
* `GET|POST /login`, `GET|POST /register` — Autentikasi Manual

### Warga Login (`middleware: auth.manual`)

* `POST /logout` — Keluar sesi
* `GET /warga/aktivitas` — Dashboard Aktivitas Saya
* `POST /layanan-surat/ajukan` — Kirim pengajuan surat
* `POST /aduan` — Kirim aduan baru
* `POST /ambulans/ajukan` — Kirim jadwal ambulans
* `GET /berkas-surat/{letterRequest}` — Unduh berkas (hanya pemilik atau Admin)

### Admin (`prefix: admin`, `middleware: ['auth.manual', 'role.admin']`)

* `GET /admin/dashboard` & `PATCH /admin/ambulans-status`
* `GET /admin/letter-requests` & `PATCH /admin/letter-requests/{letterRequest}`
* `GET /admin/complaints` & `PATCH /admin/complaints/{complaint}`
* `GET /admin/ambulance-requests` & `PATCH /admin/ambulance-requests/{ambulanceRequest}`
* `Route::resource`: `posts`, `services`, `budgets`, `umkms`, `officials`, `categories`, `galleries` (semua dengan `->except(['show'])`)
* `GET|PUT /admin/settings` & `GET /admin/users` + `PATCH /admin/users/{user}/toggle`
