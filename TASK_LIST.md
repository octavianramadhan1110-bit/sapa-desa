# TASK_LIST.md — Daftar Tugas Bertahap untuk AI Coding Agent

Kerjakan **satu fase dalam satu waktu**. Setelah menyelesaikan satu fase, berhenti dan minta konfirmasi hasil pengecekan sebelum lanjut ke fase berikutnya.

---

## Fase 1 — Pondasi Proyek, Database & Seeder

* \[ \] Buat proyek Laravel 10 sesuai `TECHNICAL_DOC.md`.
* \[ \] Setup Tailwind CSS sesuai `DESIGN_GUIDE.md` (palet *Slate Civic & Emerald*, font *Plus Jakarta Sans* & *JetBrains Mono*).
* \[ \] Buat 12 file migration MySQL sesuai `DATABASE_AND_ROUTES.md`.
* \[ \] Buat 12 Model Eloquent lengkap dengan relasi, `scopePublished()`, dan helper `VillageSetting::getValue($key)`.
* \[ \] Buat `DatabaseSeeder` berisi akun demo Admin & Warga, kategori default (termasuk **Bukti Pengerjaan**), dan data dummy realistis Desa Cendana Asri.
* \[ \] **Titik Cek:** Jalankan `php artisan migrate:fresh --seed` dan `php artisan storage:link` tanpa error.

---

## Fase 2 — Autentikasi Manual & Middleware Role

* \[ \] Buat `AuthController` (`showLogin`, `login`, `showRegister`, `register`, `logout`) memakai `Hash` dan `Session`. Tolak login jika `is_active === false`, regenerasi session, dan batasi percobaan login.
* \[ \] Buat middleware `ManualAuth` (`auth.manual`) dan `AdminOnly` (`role.admin`), lalu daftarkan di `app/Http/Kernel.php`.
* \[ \] Buat view `auth/login.blade.php` dan `auth/register.blade.php` dengan layout **Split-Screen** (`#0F172A` di kiri, form bersih di kanan).
* \[ \] **Titik Cek:** Uji daftar akun warga baru, login warga, coba buka `/admin/dashboard` (wajib ditolak), lalu login sebagai Admin.

---

## Fase 3 — Layout Publik & Halaman Informasi Desa

* \[ \] Buat `layouts/public.blade.php` (Top Utility Bar status ambulans, Navbar 4 menu dropdown + tombol akun, Footer dinamis).
* \[ \] Bangun Controller & View untuk: **Beranda** (Bento Grid 4 kartu), **Profil & Demografi**, **Perangkat Desa**, **Transparansi APBDes** (filter tahun + progress bar), **Info & Bansos** (search, filter, `404` untuk draft), **Direktori UMKM** (search, filter, tombol WA), dan **Galeri** (filter termasuk *Bukti Pengerjaan*).
* \[ \] **Titik Cek:** Pastikan seluruh halaman responsif di mobile, search/filter bekerja dari MySQL, dan URL artikel `draft` mengembalikan `404`.

---

## Fase 4 — Fitur Interaktif Warga (Surat, Aduan, Ambulans)

* \[ \] Bangun halaman publik **Layanan Surat**, **Aduan Warga** (rekap publik dengan nama disamarkan), dan **Ambulans Desa** (Jalur Darurat tanpa login + form Jalur Terjadwal).
* \[ \] Implementasikan `store` untuk pengajuan surat (`SRT-YYYY-XXX`), aduan (`ADU-YYYY-XXX` + upload foto ke Laravel Storage), dan ambulans terjadwal (`AMB-YYYY-XXX`).
* \[ \] Bangun halaman **Aktivitas Saya** (`/warga/aktivitas`) dengan 3 tab riwayat milik warga yang login.
* \[ \] **Titik Cek:** Login sebagai Budi, kirim 1 pengajuan surat, 1 aduan `darurat` dengan foto, dan 1 jadwal ambulans; pastikan semuanya muncul di tab Aktivitas Saya. Pastikan warga lain dan tamu tidak bisa mengunduh berkas surat Budi.

---

## Fase 5 — Panel Admin: Dashboard & Tindak Lanjut Layanan

* \[ \] Buat `layouts/admin.blade.php` dengan **Sidebar Gelap Midnight Slate (`#0F172A`)**.
* \[ \] Bangun `Admin\DashboardController` (KPI dinamis + kontrol cepat ubah status siaga ambulans).
* \[ \] Bangun halaman kelola **Pengajuan Surat**, **Aduan Warga** (urutkan `darurat` + `pending` paling atas), dan **Ambulans Terjadwal** (ubah status + isi catatan balasan).
* \[ \] **Titik Cek:** Ubah status ambulans di Dashboard Admin dan pastikan Top Bar Front-End langsung berubah; balas aduan & surat warga lalu cek di akun warga.

---

## Fase 6 — Panel Admin: CRUD Konten, Settings & Finalisasi UAS

* \[ \] Bangun CRUD lengkap (termasuk upload/hapus gambar Laravel Storage & toggle `draft`/`published`) untuk: **Info & Bansos**, **Layanan Surat**, **APBDes**, **UMKM**, **Perangkat Desa**, **Kategori**, dan **Galeri**.
* \[ \] Bangun halaman **Pengaturan Profil Desa** (`village_settings`) dan **Kelola Akun Warga** (toggle `is_active`).
* \[ \] Unggah minimal 2 foto dokumentasi pengerjaan kode ke Galeri kategori **Bukti Pengerjaan**.
* \[ \] **Titik Cek:** Uji nonaktifkan 1 akun warga (pastikan gagal login), uji seluruh alur CRUD, dan pastikan tidak ada error di console maupun log Laravel.
