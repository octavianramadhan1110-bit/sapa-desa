# AGENTS.md — Aturan Tetap & Standar Pengembangan SAPA DESA

Dokumen ini adalah **sumber kebenaran utama (single source of truth)** bagi AI coding agent. Baca dan patuhi seluruh aturan di bawah ini sebelum membuat atau mengubah kode apa pun.

**Dokumen pendukung:** `PRD.md` (kebutuhan), `DESIGN_GUIDE.md` (visual), `SITEMAP.md` (halaman), `TECHNICAL_DOC.md` (setup), `DATABASE_AND_ROUTES.md` (data & route), `TASK_LIST.md` (urutan kerja). Jika ada yang bertentangan, ikuti `AGENTS.md` lalu tanyakan kepada pengguna.

---

## 1. Identitas & Konteks Proyek

* **Nama Aplikasi:** SAPA DESA (Portal Digital & Sistem Informasi Desa)
* **Entitas Simulasi:** Desa Cendana Asri, Kecamatan Mandiri *(data dummy untuk UAS Pemrograman Berbasis Web — tema Government Web)*.
* **Bahasa Antarmuka (UI):** 100% **Bahasa Indonesia** yang sopan, formal-modern, dan mudah dipahami warga.
* **Bahasa Kode:** Penamaan tabel, kolom database, Model, Controller, route name, dan variabel wajib menggunakan **Bahasa Inggris** standar Laravel (contoh: `ComplaintController`, `letter_requests`, `is_active`).

---

## 2. Tech Stack Wajib (DILARANG DIUBAH)

* **Framework:** Laravel 10 (pola MVC murni).
* **Database:** MySQL dengan Eloquent ORM & Migrations.
* **Front-End:** Laravel Blade Template + Tailwind CSS (via Vite). **Dilarang** menggunakan React, Vue, Inertia, atau Livewire.
* **Autentikasi:** **Auth Manual** (`AuthController`, `Hash::make`, `Hash::check`, `session()`, dan custom Middleware). **Dilarang** menginstal Laravel Breeze, Jetstream, atau Fortify.
* **Upload File:** Laravel Storage (`storage/app/public` + `php artisan storage:link`) untuk gambar publik. **Pengecualian:** berkas pendukung surat (bisa berisi KTP/KK) disimpan di disk privat `local` dan hanya diunduh lewat route yang memeriksa pemilik atau Admin.

---

## 3. Aturan Arsitektur & Standar Kode

1. **Strict MVC:** Dilarang menulis query database di dalam file `.blade.php`. Semua query harus berada di Controller atau Model (gunakan *Query Scope* seperti `scopePublished()`).
2. **Pemisahan Controller:** Pisahkan `App\Http\Controllers\Front\*` (Publik & Warga) dan `App\Http\Controllers\Admin\*` (Back-End).
3. **Proteksi Draft/Published:** Konten berstatus `draft` pada `posts`, `public_services`, `umkms`, dan `galleries` **wajib** tersembunyi dari halaman publik. Jika konten punya halaman detail (saat ini hanya `posts`), akses langsung lewat URL mengembalikan `abort(404)`.
4. **Validasi & Keamanan:**
   * Semua form `POST`, `PUT`, `PATCH`, `DELETE` wajib menggunakan `@csrf` dan validasi Laravel (`$request->validate(...)`).
   * Upload gambar wajib divalidasi (`image|mimes:jpg,jpeg,png,webp|max:2048`) dan file lama wajib dihapus dari disk tempatnya disimpan saat diganti atau datanya dihapus.
   * Warga hanya boleh melihat data miliknya sendiri (filter `user_id`). `role` dan `is_active` tidak boleh diisi dari input warga.
   * Login wajib `session()->regenerate()` dan dibatasi (`throttle:5,1`); logout wajib `invalidate()` dan `regenerateToken()`.
   * Middleware `auth.manual` memeriksa `is_active` di setiap request.
   * Proteksi route warga dengan middleware `auth.manual` dan route `/admin/*` dengan `['auth.manual', 'role.admin']`.
5. **Bebas Hardcode:** Teks Hero Beranda, profil desa, statistik demografi, nomor darurat, dan status ambulans wajib diambil dari tabel `village_settings`.

---

## 4. Batasan Privasi & Scope (Hal yang Tidak Boleh Ditambahkan)

* **Privasi Data:** Dilarang menampilkan NIK, nomor KK, atau daftar nama pribadi penerima bansos di halaman publik. Pada rekap publik aduan, samarkan nama pelapor (misal: *Warga RW 03*) dan tampilkan hanya kode tiket, kategori, prioritas, status, dan tanggal (tanpa deskripsi, lokasi detail, atau foto).
* **Bukan E-Commerce / Rental:** Direktori UMKM tidak boleh memiliki keranjang belanja atau *payment gateway* (cukup etalase + tombol WhatsApp). Ambulans tidak boleh memiliki tarif sewa atau sistem inventaris.
* **Galeri Wajib:** Kategori **"Bukti Pengerjaan"** wajib tersedia di database untuk dokumentasi pengerjaan proyek UAS mandiri.
* **Responsif:** Seluruh tampilan wajib rapi mulai layar `360px` (mobile) hingga desktop. Semua tabel Admin wajib dibungkus `overflow-x-auto`.
